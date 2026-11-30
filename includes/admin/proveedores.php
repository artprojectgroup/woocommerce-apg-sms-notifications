<?php
// Igual no deberías poder abrirme
defined( 'ABSPATH' ) || exit;

/**
 * Oculta las credenciales de un informe de depuracion.
 *
 * El informe se envia por correo sin cifrar, asi que las claves, contrasenas y
 * cabeceras de autorizacion no pueden viajar en claro. Recorre el array en
 * profundidad y sustituye el valor de todo campo cuyo nombre delate una
 * credencial, conservando el resto para que el informe siga sirviendo.
 *
 * @param mixed $datos Datos del informe.
 * @return mixed Datos con las credenciales sustituidas.
 */
function apg_sms_oculta_credenciales( $datos ) {
	$sensibles = [ 'pass', 'passwd', 'password', 'contrasena', 'authkey', 'auth_key', 'apikey', 'api_key', 'apisecret', 'api_secret', 'secret', 'token', 'authorization', 'clave', 'client_pass', 'clientid', 'application_token', 'authtoken' ];

	if ( is_string( $datos ) && 0 === strpos( ltrim( $datos ), '{' ) ) { // Cuerpo JSON (SMS Lane lleva ahí sus credenciales)
		$json = json_decode( $datos, true );

		return is_array( $json ) ? wp_json_encode( apg_sms_oculta_credenciales( $json ) ) : $datos;
	}
	if ( ! is_array( $datos ) ) {
		return $datos;
	}

	foreach ( $datos as $clave => $valor ) {
		if ( is_array( $valor ) || ( is_string( $valor ) && 0 === strpos( ltrim( $valor ), '{' ) ) ) { // Un cuerpo JSON también se recorre
			$datos[ $clave ] = apg_sms_oculta_credenciales( $valor );

			continue;
		}

		$normalizada = strtolower( (string) $clave );
		foreach ( $sensibles as $sensible ) {
			if ( false !== strpos( $normalizada, $sensible ) ) {
				$datos[ $clave ] = '***';

				break;
			}
		}
	}

	return $datos;
}

/**
 * Clave del mensaje que corresponde a un estado: mensaje_recibido, mensaje_pedido (el del dueño),
 * mensaje_nota o, en los estados personalizados, el propio estado.
 *
 * @param string $estado      Estado del pedido o clave del mensaje.
 * @param bool   $propietario Si es mensaje al propietario.
 * @return string
 */
function apg_sms_clave_de_mensaje( $estado, $propietario = false ) {
	switch ( $estado ) {
		case "on-hold":
            $estado    = ( $propietario ) ? "mensaje_pedido" : "mensaje_recibido";
            
            break;
		case "pending":
            $estado    = "mensaje_pendiente";
            
            break;
		case "failed":
            $estado    = "mensaje_fallido";
            
            break;
		case "processing":
            $estado    = ( $propietario ) ? "mensaje_pedido" : "mensaje_procesando";
            
            break;
		case "completed":
            $estado    = "mensaje_completado";
            
            break;
		case "refunded":
            $estado    = "mensaje_devuelto";
            
            break;
		case "cancelled":
            $estado    = "mensaje_cancelado";
            
            break;
    }

	return (string) $estado;
}

/**
 * Envia un SMS segun el proveedor configurado.
 *
 * @param array<string,mixed> $apg_sms_settings Ajustes del plugin.
 * @param string              $telefono         Numero de destino.
 * @param string              $mensaje          Mensaje a enviar.
 * @param string              $estado           Estado del pedido.
 * @param bool                $propietario      Si es mensaje al propietario.
 * @param array<string,mixed> $contexto         Datos del envio para las pasarelas del contrato (desde 4.0.0).
 * @return true|WP_Error|null True si la pasarela lo acepta, WP_Error normalizado si no, null si no hay pasarela.
 */
function apg_sms_envia_sms( $apg_sms_settings, $telefono, $mensaje, $estado, $propietario = false, $contexto = [] ) {
    $apg_sms_settings   = apg_sms_completa_ajustes( $apg_sms_settings ); // Cada proveedor lee sus propias claves: evita avisos si aun no estan configuradas
	$estado             = apg_sms_clave_de_mensaje( $estado, $propietario );
	$contexto           = wp_parse_args( (array) $contexto, [ 'order' => null, 'message_key' => $estado, 'owner' => (bool) $propietario ] );

	return apg_sms_envia_por( $apg_sms_settings[ 'servicio' ], $apg_sms_settings, $telefono, $mensaje, $estado, $contexto );
}

/**
 * Envia un mensaje por una pasarela concreta: las del contrato por su metodo send() y las antiguas
 * por su caso del switch. Deja el resultado normalizado, lo registra si falla y manda el informe
 * de depuracion.
 *
 * @param string              $servicio         Identificador de la pasarela.
 * @param array<string,mixed> $apg_sms_settings Ajustes completos.
 * @param string              $telefono         Destinatario.
 * @param string              $mensaje          Mensaje.
 * @param string              $estado           Clave del mensaje.
 * @param array<string,mixed> $contexto         Datos del envio.
 * @return true|WP_Error|null
 */
function apg_sms_envia_por( $servicio, $apg_sms_settings, $telefono, $mensaje, $estado, $contexto ) {
    $respuesta  = null; // Queda a null si el servicio configurado ya no existe
	$resultado  = null;

	$pasarela = APG_SMS_Gateways::get( $servicio );
	if ( $pasarela ) { // Pasarela que cumple el contrato
		$resultado = $pasarela->send( $telefono, $mensaje, $apg_sms_settings, $contexto );
		if ( ! is_wp_error( $resultado ) && true !== $resultado ) { // Una pasarela de terceros que no cumple con lo que devuelve
			$resultado = new WP_Error( APG_SMS_Gateway::ERROR_REJECTED, __( 'The gateway did not accept the message.', 'woocommerce-apg-sms-notifications' ), [ 'gateway' => $servicio ] );
		}
		$respuesta = $resultado;
		$servicio  = ''; // No entra en el switch
	} else { // Las del contrato lo decodifican en plain_text()
		$mensaje = html_entity_decode( (string) $mensaje, ENT_QUOTES, 'UTF-8' ); // Los textos se guardan y se traducen escapados: al móvil llega el texto, no «&#039;» ni «&amp;»
	}

	switch ( $servicio ) {
		case "adlinks":
 			$url						= add_query_arg( [
 				'authkey'					=> rawurlencode( $apg_sms_settings[ 'usuario_adlinks' ] ),
 				'mobiles'					=> rawurlencode( $telefono ),
 				'message'					=> apg_sms_codifica_el_mensaje( $mensaje ),
 				'sender'					=> rawurlencode( $apg_sms_settings[ 'identificador_adlinks' ] ),
 				'route'						=> rawurlencode( $apg_sms_settings[ 'ruta_adlinks' ] ),
 				'country'					=> 0,
 			], 'http://adlinks.websmsc.com/api/sendhttp.php' ); // No es HTTPS a proposito: el certificado del host esta caducado desde 2021-01-09 (y es de otro dominio, CN=www.walkover.in), asi que wp_remote_get() lo rechazaria. Comprobado el 2026-09-17.
            
 			$respuesta					= wp_remote_get( $url );
            
			break;
		case "bulkgate":
 			$url						= add_query_arg( [
 				'application_id'			=> rawurlencode( $apg_sms_settings[ 'usuario_bulkgate' ] ),
 				'application_token'			=> rawurlencode( $apg_sms_settings[ 'clave_bulkgate' ] ),
 				'number'					=> rawurlencode( $telefono ),
 				'text'						=> apg_sms_codifica_el_mensaje( $mensaje ),
 				'unicode'					=> intval( $apg_sms_settings[ 'unicode_bulkgate' ] ),
 				'sender_id'					=> 'gText',
 				'sender_id_value'			=> rawurlencode( $apg_sms_settings[ 'identificador_bulkgate' ] ),
 			], 'https://portal.bulkgate.com/api/1.0/simple/transactional' );
            
 			$respuesta					= wp_remote_get( $url );
            
 			break;
		case "bulksms":
			$argumentos[ 'body' ]		= [ 
				'username' 					=> $apg_sms_settings[ 'usuario_bulksms' ],
				'password' 					=> $apg_sms_settings[ 'contrasena_bulksms' ],
				'message' 					=> $mensaje,
				'msisdn' 					=> $telefono,
				'allow_concat_text_sms'		=> 1,
                'concat_text_sms_max_parts'	=> 6,
            ];
            
			$respuesta					= wp_remote_post( "https://" . $apg_sms_settings[ 'servidor_bulksms' ] . "/eapi/submission/send_sms/2/2.0", $argumentos );
            
			break;
		case "clickatell":
 			$url						= add_query_arg( [
 				'apiKey'					=> rawurlencode( $apg_sms_settings[ 'identificador_clickatell' ] ),
 				'to'						=> rawurlencode( $telefono ),
 				'content'					=> apg_sms_codifica_el_mensaje( $mensaje ),
 			], 'https://platform.clickatell.com/messages/http/send' );
            
 			$respuesta					= wp_remote_get( $url );
            
			break;
		case "clockwork": // Migrado a TextAnywhere (HTTP SendSMSEx) tras el rebrand de Clockwork. Las credenciales son de una cuenta TextAnywhere.
			$argumentos[ 'body' ]		= [
				'Client_ID'					=> $apg_sms_settings[ 'usuario_clockwork' ],
				'Client_Pass'				=> $apg_sms_settings[ 'contrasena_clockwork' ],
				'Connection'				=> 2, // Enterprise
				'OType'						=> 1, // Originator alfanumérico
				'Originator'				=> $apg_sms_settings[ 'identificador_clockwork' ],
				'DestinationEx'				=> '+' . ltrim( $telefono, '+' ), // Formato internacional con prefijo +
				'Body'						=> apg_sms_normaliza_mensaje( $mensaje ),
				'SMS_Type'					=> 0,
				'Reply_Type'				=> 0, // Sin gestión de respuestas
			];

 			$respuesta					= wp_remote_post( "https://ws.textanywhere.net/HTTPRX/SendSMSEx.aspx", $argumentos );

			break;
		case "isms":
 			$url						= add_query_arg( [
 				'un'						=> rawurlencode( $apg_sms_settings[ 'usuario_isms' ] ),
 				'pwd'						=> rawurlencode( $apg_sms_settings[ 'contrasena_isms' ] ),
 				'dstno'						=> rawurlencode( $telefono ),
 				'msg'						=> apg_sms_codifica_el_mensaje( $mensaje ),
 				'type'						=> 2,
 				'sendid'					=> rawurlencode( $apg_sms_settings[ 'telefono_isms' ] ),
 			], 'https://www.isms.com.my/isms_send.php' );
            
 			$respuesta					= wp_remote_get( $url );
            
			break;
		case "labsmobile":
 			$url						= add_query_arg( [
 				'username'					=> rawurlencode( $apg_sms_settings[ 'usuario_labsmobile' ] ),
 				'password'					=> rawurlencode( $apg_sms_settings[ 'contrasena_labsmobile' ] ),
 				'msisdn'					=> rawurlencode( $telefono ),
 				'message'					=> apg_sms_codifica_el_mensaje( apg_sms_normaliza_mensaje( $mensaje ) ),
 				'sender'					=> rawurlencode( $apg_sms_settings[ 'sid_labsmobile' ] ),
 			], 'https://api.labsmobile.com/get/send.php' );
            
 			$respuesta					= wp_remote_get( $url );
            
			break;			
		case "moplet":
            $argumentos                 = [
 				'authkey'					=> rawurlencode( $apg_sms_settings[ 'clave_moplet' ] ),
 				'mobiles'					=> rawurlencode( $telefono ),
 				'message'					=> apg_sms_codifica_el_mensaje( $mensaje ),
 				'sender'					=> rawurlencode( $apg_sms_settings[ 'identificador_moplet' ] ),
 				'route'						=> rawurlencode( $apg_sms_settings[ 'ruta_moplet' ] ),
 				'country'					=> rawurlencode( $apg_sms_settings[ 'servidor_moplet' ] ),
            ];
            // DLT
            if ( ! empty( $apg_sms_settings[ 'dlt_moplet' ] ) && isset( $apg_sms_settings[ 'dlt_' . $estado ] ) ) { // Sólo si existe el valor
 				$argumentos[ 'DLT_TE_ID' ] = rawurlencode( $apg_sms_settings[ 'dlt_' . $estado ] );
            }
            $url						= add_query_arg( $argumentos, 'http://sms.moplet.com/api/sendhttp.php' ); // Mismo caso que Adlinks Labs: certificado caducado desde 2021-01-09 y emitido para otro dominio. Comprobado el 2026-09-17.
            
 			$respuesta					= wp_remote_get( $url );
            
			break;
		case "msg91":
            $argumentos[ 'body' ]		= [ 
                'authkey' 					=> $apg_sms_settings[ 'clave_msg91' ],
                'mobiles' 					=> $telefono,
                'message' 					=> apg_sms_codifica_el_mensaje( apg_sms_normaliza_mensaje( $mensaje ) ),
                'sender' 					=> $apg_sms_settings[ 'identificador_msg91' ],
                'route' 					=> $apg_sms_settings[ 'ruta_msg91' ],
            ];
            // DLT
            if ( ! empty( $apg_sms_settings[ 'dlt_msg91' ] ) && isset( $apg_sms_settings[ 'dlt_' . $estado ] ) ) { // Sólo si existe el valor
 				$argumentos[ 'body' ][ 'DLT_TE_ID' ] = $apg_sms_settings[ 'dlt_' . $estado ];
            }
            
			$respuesta					= wp_remote_post( "https://api.msg91.com/api/sendhttp.php", $argumentos );
            
			break;
		case "nexmo":
 			$url						= add_query_arg( [
 				'api_key'					=> rawurlencode( $apg_sms_settings[ 'clave_nexmo' ] ),
 				'api_secret'				=> rawurlencode( $apg_sms_settings[ 'identificador_nexmo' ] ),
 				'from'						=> 'NEXMO',
 				'to'						=> rawurlencode( $telefono ),
 				'text'						=> apg_sms_codifica_el_mensaje( $mensaje ),
 			], 'https://rest.nexmo.com/sms/json' );
            
 			$respuesta					= wp_remote_get( $url );
            
			break;
		case "plivo":
			$argumentos[ 'headers' ]	= [
				'Authorization'				=> 'Basic ' . base64_encode( $apg_sms_settings[ 'usuario_plivo' ] . ":" . $apg_sms_settings[ 'clave_plivo' ] ),
				'Connection'				=> 'close',
				'Content-Type'				=> 'application/json',
			];
			$argumentos[ 'body' ]		= wp_json_encode( [
				'src'						=> ( trim( $apg_sms_settings[ 'identificador_plivo' ] ) != '' ? $apg_sms_settings[ 'identificador_plivo' ] : $apg_sms_settings[ 'telefono' ] ),
				'dst'						=> $telefono,
				'text'						=> $mensaje,
				'type'						=> 'sms',
			] );
            
			$respuesta					= wp_remote_post( "https://api.plivo.com/v1/Account/" . rawurlencode( $apg_sms_settings[ 'usuario_plivo' ] ) . "/Message/", $argumentos );
            
			break;
		case "routee":
			$argumentos[ 'headers' ] 	= [
				'Authorization'				=> 'Basic ' . base64_encode( $apg_sms_settings[ 'usuario_routee' ] . ":" . $apg_sms_settings[ 'contrasena_routee' ] ),
				'Content-Type'				=> 'application/x-www-form-urlencoded',
			];
			$argumentos[ 'body' ] 		= [
				'grant_type'				=> 'client_credentials',
			];
            
			$respuesta					= wp_remote_post( "https://auth.routee.net/oauth/token", $argumentos );
			$routee						= is_wp_error( $respuesta ) ? null : json_decode( wp_remote_retrieve_body( $respuesta ) ); // Un fallo de red devuelve WP_Error, no un array

            if ( isset( $routee->access_token ) ) {
                $argumentos[ 'headers' ]	= [
                    'Authorization'				=> 'Bearer ' . $routee->access_token,
                    'Content-Type'				=> 'application/json',
                ];
                $argumentos[ 'body' ]		= wp_json_encode( [
                    'body'						=> $mensaje,
                    'to'						=> $telefono,
                    'from'						=> $apg_sms_settings[ 'identificador_routee' ],
                ] );

                $respuesta 					= wp_remote_post( "https://connect.routee.net/sms", $argumentos );
            } elseif ( ! is_wp_error( $respuesta ) ) { // Sin token no se ha enviado nada
                $resultado = new WP_Error( APG_SMS_Gateway::ERROR_AUTH, __( 'The gateway rejected the credentials.', 'woocommerce-apg-sms-notifications' ), [ 'gateway' => $servicio ] );
            }
            
			break;
		case "sendsms":
            $url						= add_query_arg( [
                'action'                    => ( $apg_sms_settings[ 'gdpr_sendsms' ] == 1 ) ? 'message_send_gdpr' : 'message_send',
                'username'					=> rawurlencode( $apg_sms_settings[ 'usuario_sendsms' ] ),
                'password'					=> rawurlencode( $apg_sms_settings[ 'contrasena_sendsms' ] ),
                'to'                        => rawurlencode( $telefono ),
                'text'                      => apg_sms_codifica_el_mensaje( $mensaje ),
                'short'                     => ( $apg_sms_settings[ 'short_sendsms' ] == 1 ) ? 'true' : 'false',
            ], 'https://api.sendsms.ro/json' );
            
 			$respuesta					= wp_remote_get( $url );
            
            break;
		case "sipdiscount":
 			$url						= add_query_arg( [
 				'username'					=> rawurlencode( $apg_sms_settings[ 'usuario_sipdiscount' ] ),
 				'password'					=> rawurlencode( $apg_sms_settings[ 'contrasena_sipdiscount' ] ),
 				'from'						=> rawurlencode( $apg_sms_settings[ 'telefono' ] ),
				'to'						=> rawurlencode( $telefono ),
 				'text'						=> apg_sms_codifica_el_mensaje( $mensaje ),
 			], 'https://www.sipdiscount.com/myaccount/sendsms.php' );
            
 			$respuesta					= wp_remote_get( $url );
            
			break;
		case "smscx":
			$argumentos[ 'headers' ] 	= [
				'Authorization'				=> 'Basic ' . base64_encode( $apg_sms_settings[ 'usuario_smscx' ] . ":" . $apg_sms_settings[ 'contrasena_smscx' ] ),
				'Content-Type'				=> 'application/x-www-form-urlencoded',
			];
			$argumentos[ 'body' ] 		= [
				'grant_type'				=> 'client_credentials',
			];
            
			$respuesta					= wp_remote_post( "https://api.sms.cx/oauth/token", $argumentos );
			$smscx						= is_wp_error( $respuesta ) ? null : json_decode( wp_remote_retrieve_body( $respuesta ) ); // Un fallo de red devuelve WP_Error, no un array
            
            if ( isset( $smscx->access_token ) ) {
                $pais                       = explode ( ":", get_option( 'woocommerce_default_country' ) );

                $argumentos[ 'headers' ]    = [
                    'Authorization'				=> 'Bearer ' . $smscx->access_token,
                    'Content-Type'				=> 'application/json',
                ];
                $argumentos[ 'body' ]		= wp_json_encode( [
                    'text'						=> $mensaje,
                    'to'						=> $telefono,
                    'from'						=> $apg_sms_settings[ 'identificador_smscx' ],
                    'countryIso'                => $pais[ 0 ],
                ] );

                $respuesta 					= wp_remote_post( "https://api.sms.cx/sms", $argumentos );
            } elseif ( ! is_wp_error( $respuesta ) ) { // Sin token no se ha enviado nada
                $resultado = new WP_Error( APG_SMS_Gateway::ERROR_AUTH, __( 'The gateway rejected the credentials.', 'woocommerce-apg-sms-notifications' ), [ 'gateway' => $servicio ] );
            }
            
			break;
        case "smscountry":
			$argumentos[ 'body' ]		= [ 
				'User' 						=> $apg_sms_settings[ 'usuario_smscountry' ],
				'passwd' 					=> $apg_sms_settings[ 'contrasena_smscountry' ],
				'mobilenumber' 				=> $telefono,
				'sid' 						=> $apg_sms_settings[ 'sid_smscountry' ],
				'message' 					=> $mensaje,
				'mtype' 					=> "N",
				'DR' 						=> "Y",
			];
            
			$respuesta					= wp_remote_post( "https://api.smscountry.com/SMSCwebservice_bulk.aspx", $argumentos );
            
			break;
		case "smsdiscount":
 			$url						= add_query_arg( [
 				'username'					=> rawurlencode( $apg_sms_settings[ 'usuario_smsdiscount' ] ),
 				'password'					=> rawurlencode( $apg_sms_settings[ 'contrasena_smsdiscount' ] ),
 				'from'						=> rawurlencode( $apg_sms_settings[ 'telefono' ] ),
				'to'						=> rawurlencode( $telefono ),
 				'text'						=> apg_sms_codifica_el_mensaje( $mensaje ),
 			], 'https://www.smsdiscount.com/myaccount/sendsms.php' );
            
 			$respuesta					= wp_remote_get( $url );
            
			break;
		case "smslane":
			$argumentos[ 'body' ] 		= wp_json_encode( [ 
				'ApiKey' 					=> $apg_sms_settings[ 'usuario_smslane' ],
				'ClientId' 					=> $apg_sms_settings[ 'contrasena_smslane' ],
				'SenderId' 					=> $apg_sms_settings[ 'sid_smslane' ],
				'Message'					=> $mensaje,
				'MobileNumbers'				=> $telefono,
            ] );
            
			$respuesta 					= wp_remote_post( "https://api.smslane.com/api/v3/SendSMS", $argumentos );
            
            break;
		case "solutions_infini": // Migrado a Kaleyra (API HTTP v4) tras el rebrand de Solutions Infini. Verificar 'api_key' y host de pod en el panel de Kaleyra.
 			$url						= add_query_arg( [
 				'api_key'					=> rawurlencode( $apg_sms_settings[ 'clave_solutions_infini' ] ),
 				'method'					=> 'sms',
				'to'						=> rawurlencode( $telefono ),
 				'sender'					=> rawurlencode( $apg_sms_settings[ 'identificador_solutions_infini' ] ),
 				'message'					=> apg_sms_codifica_el_mensaje( $mensaje ),
 			], 'https://api-alerts.kaleyra.com/v4/' );

 			$respuesta					= wp_remote_get( $url );

			break;
		case "springedge":
 			$url						= add_query_arg( [
 				'apikey'					=> rawurlencode( $apg_sms_settings[ 'clave_springedge' ] ),
 				'sender'					=> rawurlencode( $apg_sms_settings[ 'identificador_springedge' ] ),
				'to'						=> rawurlencode( $telefono ),
 				'message'					=> apg_sms_codifica_el_mensaje( $mensaje ),
				'format'					=> 'json',
 			], 'https://instantalerts.co/api/web/send/' );
            
 			$respuesta					= wp_remote_get( $url );
            
			break;			
		case "twizo":
			$contenido					= wp_json_encode( [
				'recipients'				=> [ $telefono ],
				'body'						=> $mensaje,
				'sender'					=> $apg_sms_settings[ 'identificador_twizo' ],
				'tag'						=> 'APG SMS Notifications',
			] );
			$argumentos[ 'headers' ]	= [
				'Authorization'				=> "Basic " . base64_encode( "silverstreet:" . $apg_sms_settings[ 'clave_twizo' ] ), // Migrado a Silverstreet (antes Twizo). El API key debe ser de Silverstreet.
				'Accept'					=> 'application/json',
				'Content-Type'				=> 'application/json; charset=utf8',
			];
			$argumentos[ 'body' ]		= $contenido;
            
			$respuesta					= wp_remote_post( "https://" . $apg_sms_settings[ 'servidor_twizo' ] . "/v1/sms/submitsimple", $argumentos );
            
			break;
		case "voipbuster":
 			$url						= add_query_arg( [
 				'username'					=> rawurlencode( $apg_sms_settings[ 'usuario_voipbuster' ] ),
 				'password'					=> rawurlencode( $apg_sms_settings[ 'contrasena_voipbuster' ] ),
				'from'						=> rawurlencode( $apg_sms_settings[ 'telefono' ] ),
				'to'						=> rawurlencode( $telefono ),
 				'text'						=> apg_sms_codifica_el_mensaje( $mensaje ),
 			], 'https://www.voipbuster.com/myaccount/sendsms.php' );
            
 			$respuesta					= wp_remote_get( $url );
            
			break;
		case "voipbusterpro":
 			$url						= add_query_arg( [
 				'username'					=> rawurlencode( $apg_sms_settings[ 'usuario_voipbusterpro' ] ),
 				'password'					=> rawurlencode( $apg_sms_settings[ 'contrasena_voipbusterpro' ] ),
				'from'						=> rawurlencode( $apg_sms_settings[ 'telefono' ] ),
				'to'						=> rawurlencode( $telefono ),
 				'text'						=> apg_sms_codifica_el_mensaje( $mensaje ),
 			], 'https://www.voipbusterpro.com/myaccount/sendsms.php' );
            
 			$respuesta					= wp_remote_get( $url );
            
			break;
		case "voipstunt":
 			$url						= add_query_arg( [
 				'username'					=> rawurlencode( $apg_sms_settings[ 'usuario_voipstunt' ] ),
 				'password'					=> rawurlencode( $apg_sms_settings[ 'contrasena_voipstunt' ] ),
				'from'						=> rawurlencode( $apg_sms_settings[ 'telefono' ] ),
				'to'						=> rawurlencode( $telefono ),
 				'text'						=> apg_sms_codifica_el_mensaje( $mensaje ),
 			], 'https://www.voipstunt.com/myaccount/sendsms.php' );
            
 			$respuesta					= wp_remote_get( $url );
            
			break;
	}

	if ( null === $resultado && null !== $respuesta ) { // Pasarela antigua: solo se sabe si hubo respuesta.
		$resultado = is_wp_error( $respuesta ) ? new WP_Error( APG_SMS_Gateway::ERROR_HTTP, $respuesta->get_error_message(), [ 'gateway' => $servicio ] ) : true;
	}

	apg_sms_registra_resultado( $resultado, $telefono, $pasarela ? $pasarela->get_id() : $servicio, $contexto );

    // Envía el correo con el informe
	$destinatario   = isset( $apg_sms_settings[ 'campo_debug' ] ) ? sanitize_email( $apg_sms_settings[ 'campo_debug' ] ) : '';
	if ( isset( $apg_sms_settings[ 'debug' ] ) && $apg_sms_settings[ 'debug' ] == "1" && is_email( $destinatario ) ) {
		$correo	= __( 'Mobile number:', 'woocommerce-apg-sms-notifications' ) . "\r\n" . $telefono . "\r\n\r\n";
		$reservado = ! empty( $contexto['sensitive'] ); // apg_sms_send() con 'sensitive': un código de un solo uso no viaja por correo
		$correo	.= __( 'Message: ', 'woocommerce-apg-sms-notifications' ) . "\r\n" . ( $reservado ? '[' . __( 'hidden', 'woocommerce-apg-sms-notifications' ) . ']' : $mensaje ) . "\r\n\r\n"; 
        if ( ! empty( $contexto['template'] ) ) {
            $plantilla_informe = $contexto['template'];
            if ( $reservado && isset( $plantilla_informe['parameters'] ) ) {
                $plantilla_informe['parameters'] = '[' . __( 'hidden', 'woocommerce-apg-sms-notifications' ) . ']';
            }
            $correo	.= __( 'WhatsApp template: ', 'woocommerce-apg-sms-notifications' ) . "\r\n" . wp_json_encode( $plantilla_informe, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE ) . "\r\n\r\n";
        }
        if ( isset( $argumentos ) && ! $reservado ) { // Algunas pasarelas antiguas llevan el texto dentro de los argumentos
            $correo	.= __( 'Arguments: ', 'woocommerce-apg-sms-notifications' ) . "\r\n" . wp_json_encode( apg_sms_oculta_credenciales( $argumentos ), JSON_PRETTY_PRINT );
        }
		$respuesta_informe = wp_json_encode( is_wp_error( $respuesta ) ? $respuesta->get_error_message() : $respuesta, JSON_PRETTY_PRINT );
		if ( $reservado && '' !== (string) $mensaje ) { // Por si la pasarela devuelve el texto en su respuesta
			$respuesta_informe = str_replace( array_unique( [ $mensaje, trim( (string) wp_json_encode( $mensaje ), '"' ), rawurlencode( $mensaje ), urlencode( $mensaje ) ] ), '[' . __( 'hidden', 'woocommerce-apg-sms-notifications' ) . ']', (string) $respuesta_informe );
		}
		$correo	.= __( 'Gateway answer: ', 'woocommerce-apg-sms-notifications' ) . "\r\n" . $respuesta_informe;
		if ( is_wp_error( $resultado ) ) {
			$correo	.= "\r\n\r\n" . __( 'Result: ', 'woocommerce-apg-sms-notifications' ) . "\r\n" . $resultado->get_error_code() . ': ' . $resultado->get_error_message();
		}
		wp_mail( $destinatario, 'WC - APG SMS Notifications', $correo, [ 'Content-Type: text/plain; charset=UTF-8' ] ); 
	}

	return $resultado;
}

/**
 * Deja constancia de un envio: accion apg_sms_message_sent para terceros y, si falla, una linea en
 * el registro de WooCommerce (Estado > Registros, origen woocommerce-apg-sms-notifications). El
 * numero va enmascarado: el registro no es sitio para datos personales.
 *
 * @param true|WP_Error|null  $resultado Resultado normalizado.
 * @param string              $telefono  Destinatario.
 * @param string              $servicio  Pasarela.
 * @param array<string,mixed> $contexto  Datos del envio.
 * @return void
 */
function apg_sms_registra_resultado( $resultado, $telefono, $servicio, $contexto ) {
	/**
	 * Se dispara despues de cada envio.
	 *
	 * @param true|WP_Error|null  $resultado True si la pasarela lo acepto, WP_Error normalizado si no.
	 * @param string              $telefono  Destinatario.
	 * @param string              $servicio  Pasarela.
	 * @param array<string,mixed> $contexto  Datos del envio (order, message_key, owner, template).
	 */
	do_action( 'apg_sms_message_sent', $resultado, $telefono, $servicio, $contexto );

	if ( ! is_wp_error( $resultado ) || ! function_exists( 'wc_get_logger' ) ) {
		return;
	}

	$destino = (string) $telefono;
	$destino = ( strlen( $destino ) > 4 ) ? str_repeat( '*', strlen( $destino ) - 4 ) . substr( $destino, -4 ) : '****';
	$pedido  = ( isset( $contexto['order'] ) && is_a( $contexto['order'], 'WC_Order' ) ) ? '[WC Order #' . $contexto['order']->get_order_number() . '] ' : '';

	wc_get_logger()->error(
		$pedido . sprintf( '%s → %s: %s (%s)', $servicio, $destino, $resultado->get_error_message(), $resultado->get_error_code() ),
		[ 'source' => 'woocommerce-apg-sms-notifications' ]
	);
}

/**
 * Pasarela elegida para un canal que no es SMS: la de los ajustes o, si no, la primera registrada.
 *
 * @param array<string,mixed> $ajustes Ajustes.
 * @param string              $canal   whatsapp o telegram.
 * @return APG_SMS_Gateway|null
 */
function apg_sms_pasarela_del_canal( $ajustes, $canal ) {
	$pasarelas = APG_SMS_Gateways::by_channel( $canal );
	$elegida   = isset( $ajustes[ 'servicio_' . $canal ] ) ? $ajustes[ 'servicio_' . $canal ] : '';

	return isset( $pasarelas[ $elegida ] ) ? $pasarelas[ $elegida ] : ( $pasarelas ? reset( $pasarelas ) : null );
}

/**
 * Plantilla de WhatsApp de un mensaje, con los parametros ya resueltos.
 *
 * @param array<string,mixed> $ajustes Ajustes.
 * @param string              $clave   Clave del mensaje.
 * @param array<string,mixed> $contexto Datos del envio (order, variables, note).
 * @return array<string,mixed>|null [ name, language, parameters ] o null si el mensaje no tiene plantilla.
 */
function apg_sms_plantilla_whatsapp( $ajustes, $clave, $contexto ) {
	$nombre = isset( $ajustes[ 'whatsapp_plantilla_' . $clave ] ) ? (string) $ajustes[ 'whatsapp_plantilla_' . $clave ] : '';
	$idioma = isset( $ajustes[ 'whatsapp_idioma_' . $clave ] ) ? (string) $ajustes[ 'whatsapp_idioma_' . $clave ] : '';
	if ( '' === $nombre || '' === $idioma ) {
		return null;
	}

	$lineas     = isset( $ajustes[ 'whatsapp_parametros_' . $clave ] ) ? preg_split( '/\r\n|\r|\n/', (string) $ajustes[ 'whatsapp_parametros_' . $clave ] ) : [];
	$parametros = [];
	foreach ( $lineas as $linea ) {
		if ( '' === trim( $linea ) ) { // Las lineas vacias no son parametros: {{1}}, {{2}}... van seguidos.
			continue;
		}
		$parametros[] = ( isset( $contexto['order'] ) && $contexto['order'] ) ? apg_sms_sustituye_variables( $linea, $contexto['order'], isset( $contexto['variables'] ) ? $contexto['variables'] : '', isset( $contexto['note'] ) ? $contexto['note'] : '' ) : $linea;
	}

	/**
	 * Permite ajustar la plantilla de WhatsApp antes de enviarla.
	 *
	 * @param array<string,mixed> $plantilla [ name, language, parameters ].
	 * @param string              $clave     Clave del mensaje.
	 * @param array<string,mixed> $contexto  Datos del envio.
	 */
	return apply_filters( 'apg_sms_whatsapp_template', [ 'name' => $nombre, 'language' => $idioma, 'parameters' => $parametros ], $clave, $contexto );
}

/**
 * Pasa un numero ya formateado para una pasarela al formato de otra.
 *
 * @param string $telefono Numero.
 * @param string $servicio Pasarela de destino.
 * @return string
 */
function apg_sms_telefono_para( $telefono, $servicio ) {
	$telefono = trim( (string) $telefono );
	$digitos  = preg_replace( '/\D/', '', $telefono );
	if ( 0 !== strpos( $telefono, '+' ) && 0 === strpos( $digitos, '00' ) ) {
		$digitos = substr( $digitos, 2 );
	}

	return apg_sms_formatea_telefono( '+' . $digitos, apg_sms_formato_de_telefono( $servicio ) );
}

/**
 * Envia un mensaje por todos los canales activos a un telefono: WhatsApp (ademas del SMS, o en su
 * lugar con el SMS como respaldo si falla o si ese mensaje no tiene plantilla) y SMS.
 *
 * @param array<string,mixed> $ajustes     Ajustes.
 * @param string              $telefono    Destinatario, formateado para la pasarela SMS.
 * @param string              $mensaje     Mensaje.
 * @param string              $estado      Estado del pedido o clave del mensaje.
 * @param bool                $propietario Si es mensaje al propietario.
 * @param array<string,mixed> $contexto    order, variables, note.
 * @return void
 */
function apg_sms_envia( $ajustes, $telefono, $mensaje, $estado, $propietario = false, $contexto = [] ) {
	$ajustes  = apg_sms_completa_ajustes( $ajustes );
	$clave    = apg_sms_clave_de_mensaje( $estado, $propietario );
	$contexto = wp_parse_args( (array) $contexto, [ 'order' => null, 'message_key' => $clave, 'owner' => (bool) $propietario ] );
	$sms      = true;

	if ( ! empty( $ajustes[ 'whatsapp' ] ) && '' !== (string) $telefono ) {
		$pasarela = apg_sms_pasarela_del_canal( $ajustes, 'whatsapp' );
		if ( $pasarela ) {
			$plantilla = $pasarela->uses_templates() ? apg_sms_plantilla_whatsapp( $ajustes, $clave, $contexto ) : null;
			if ( $plantilla || ! $pasarela->uses_templates() ) {
				$resultado = apg_sms_envia_por( $pasarela->get_id(), $ajustes, apg_sms_telefono_para( $telefono, $pasarela->get_id() ), $mensaje, $clave, array_merge( $contexto, [ 'template' => $plantilla ] ) );
				$sms       = ( 'sustituye' !== $ajustes[ 'modo_whatsapp' ] ) || is_wp_error( $resultado ); // Respaldo por SMS si WhatsApp falla
			}
		}
	}

	if ( $sms && '' !== (string) $ajustes[ 'servicio' ] ) {
		apg_sms_envia_sms( $ajustes, $telefono, $mensaje, $estado, $propietario, $contexto );
	}
}

/**
 * Envia un mensaje por Telegram: al dueño (los chats de los ajustes) o al cliente (el chat que
 * vinculo a su pedido o a su cuenta).
 *
 * @param array<string,mixed> $ajustes     Ajustes.
 * @param string              $mensaje     Mensaje.
 * @param string              $estado      Estado del pedido o clave del mensaje.
 * @param bool                $propietario Si es mensaje al propietario.
 * @param WC_Order|null       $pedido      Pedido.
 * @return void
 */
function apg_sms_envia_telegram( $ajustes, $mensaje, $estado, $propietario, $pedido ) {
	$ajustes = apg_sms_completa_ajustes( $ajustes );
	if ( empty( $ajustes[ 'telegram' ] ) || '' === trim( (string) $mensaje ) ) {
		return;
	}
	$pasarela = apg_sms_pasarela_del_canal( $ajustes, 'telegram' );
	if ( ! $pasarela ) {
		return;
	}

	$chats = [];
	if ( $propietario ) {
		$chats = array_filter( explode( '|', (string) $ajustes[ 'chat_telegram' ] ) );
	} elseif ( $pedido && ! empty( $ajustes[ 'clientes_telegram' ] ) ) {
		$chat = apg_sms_chat_telegram_del_pedido( $pedido );
		if ( $chat ) {
			$chats = [ $chat ];
		}
	}

	$clave = apg_sms_clave_de_mensaje( $estado, $propietario );
	foreach ( $chats as $chat ) {
		apg_sms_envia_por( $pasarela->get_id(), $ajustes, $chat, $mensaje, $clave, [ 'order' => $pedido, 'message_key' => $clave, 'owner' => (bool) $propietario ] );
	}
}
