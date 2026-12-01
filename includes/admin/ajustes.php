<?php
/**
 * Definicion y saneado de los ajustes del plugin.
 *
 * Centraliza el listado de pasarelas, sus campos y las opciones validas de cada
 * uno para poder validarlos por lista blanca al guardar. El formulario consume
 * estas mismas listas, de forma que lo que se pinta y lo que se acepta al
 * guardar no pueden separarse.
 *
 * @package WC_APG_SMS_Notifications
 */

// Igual no deberias poder abrirme.
defined( 'ABSPATH' ) || exit;

/**
 * Listado de pasarelas SMS disponibles.
 *
 * @return array<string,string> Mapa identificador => nombre comercial.
 */
function apg_sms_proveedores_disponibles() {
	$proveedores = [
		'adlinks'          => 'Adlinks Labs',
		'bulkgate'         => 'BulkGate',
		'bulksms'          => 'BulkSMS',
		'clickatell'       => 'Clickatell',
		'clockwork'        => 'TextAnywhere (Clockwork)',
		'isms'             => 'iSMS Malaysia',
		'labsmobile'       => 'LabsMobile',
		'moplet'           => 'Moplet',
		'msg91'            => 'MSG91',
		'nexmo'            => 'Vonage (Nexmo)',
		'plivo'            => 'Plivo',
		'routee'           => 'Routee',
		'sendsms'          => 'sendSMS.ro',
		'sipdiscount'      => 'SIP Discount',
		'smscx'            => 'SMS.CX (SMS Connexion)',
		'smscountry'       => 'SMS Country',
		'smsdiscount'      => 'SMS Discount',
		'smslane'          => 'SMS Lane ( Transactional SMS only )',
		'solutions_infini' => 'Kaleyra (Solutions Infini)',
		'springedge'       => 'Spring Edge',
		'twizo'            => 'Silverstreet (Twizo)',
		'voipbuster'       => 'VoipBuster',
		'voipbusterpro'    => 'VoipBusterPro',
		'voipstunt'        => 'VoipStunt',
	];

	// Las pasarelas que cumplen el contrato APG_SMS_Gateway (las migradas y las de terceros).
	foreach ( APG_SMS_Gateways::by_channel( 'sms' ) as $id => $pasarela ) {
		$proveedores[ $id ] = $pasarela->get_name();
	}

	return $proveedores;
}

/**
 * Pasarelas de un canal que no es SMS, para su selector.
 *
 * @param string $canal whatsapp o telegram.
 * @return array<string,string> Mapa identificador => nombre.
 */
function apg_sms_pasarelas_del_canal( $canal ) {
	$pasarelas = [];
	foreach ( APG_SMS_Gateways::by_channel( $canal ) as $id => $pasarela ) {
		$pasarelas[ $id ] = $pasarela->get_name();
	}

	return $pasarelas;
}

/**
 * Campos declarados por las pasarelas del contrato, de todos los canales.
 *
 * @return array<string,array<string,array<string,mixed>>> Mapa pasarela => campo => definicion.
 */
function apg_sms_campos_del_contrato() {
	$campos = [];
	foreach ( APG_SMS_Gateways::all() as $id => $pasarela ) {
		foreach ( (array) $pasarela->get_fields() as $clave => $campo ) {
			if ( ! is_string( $clave ) || ! preg_match( '/^[a-z0-9_]+$/', $clave ) || ! is_array( $campo ) || empty( $campo['label'] ) ) { // Campo mal declarado: se ignora.
				continue;
			}
			$campos[ $id ][ $clave ] = wp_parse_args( $campo, [ 'type' => 'text', 'options' => [], 'description' => '' ] );
		}
	}

	return $campos;
}

/**
 * Campos de configuracion que necesita cada pasarela.
 *
 * @return array<string,array<string,string>> Mapa proveedor => campos.
 */
function apg_sms_campos_de_cada_proveedor() {
	$campos = [
		'adlinks'          => [
			'usuario_adlinks'       => __( 'authentication key', 'woocommerce-apg-sms-notifications' ),
			'ruta_adlinks'          => __( 'route', 'woocommerce-apg-sms-notifications' ),
			'identificador_adlinks' => __( 'sender ID', 'woocommerce-apg-sms-notifications' ),
		],
		'bulkgate'         => [
			'usuario_bulkgate'       => __( 'application ID', 'woocommerce-apg-sms-notifications' ),
			'clave_bulkgate'         => __( 'authentication Token', 'woocommerce-apg-sms-notifications' ),
			'identificador_bulkgate' => __( 'sender ID', 'woocommerce-apg-sms-notifications' ),
			'unicode_bulkgate'       => __( 'unicode', 'woocommerce-apg-sms-notifications' ),
		],
		'bulksms'          => [
			'usuario_bulksms'    => __( 'username', 'woocommerce-apg-sms-notifications' ),
			'contrasena_bulksms' => __( 'password', 'woocommerce-apg-sms-notifications' ),
			'servidor_bulksms'   => __( 'host', 'woocommerce-apg-sms-notifications' ),
		],
		'clickatell'       => [
			'identificador_clickatell' => __( 'key', 'woocommerce-apg-sms-notifications' ),
		],
		'clockwork'        => [
			'usuario_clockwork'       => __( 'client ID', 'woocommerce-apg-sms-notifications' ),
			'contrasena_clockwork'    => __( 'client password', 'woocommerce-apg-sms-notifications' ),
			'identificador_clockwork' => __( 'sender ID', 'woocommerce-apg-sms-notifications' ),
		],
		'isms'             => [
			'usuario_isms'    => __( 'username', 'woocommerce-apg-sms-notifications' ),
			'contrasena_isms' => __( 'password', 'woocommerce-apg-sms-notifications' ),
			'telefono_isms'   => __( 'mobile number', 'woocommerce-apg-sms-notifications' ),
		],
		'labsmobile'       => [
			'usuario_labsmobile'    => __( 'username', 'woocommerce-apg-sms-notifications' ),
			'contrasena_labsmobile' => __( 'password', 'woocommerce-apg-sms-notifications' ),
			'sid_labsmobile'        => __( 'sender ID', 'woocommerce-apg-sms-notifications' ),
		],
		'moplet'           => [
			'clave_moplet'         => __( 'authentication key', 'woocommerce-apg-sms-notifications' ),
			'identificador_moplet' => __( 'sender ID', 'woocommerce-apg-sms-notifications' ),
			'ruta_moplet'          => __( 'route', 'woocommerce-apg-sms-notifications' ),
			'servidor_moplet'      => __( 'host', 'woocommerce-apg-sms-notifications' ),
			'dlt_moplet'           => __( 'template ID', 'woocommerce-apg-sms-notifications' ),
		],
		'msg91'            => [
			'clave_msg91'         => __( 'authentication key', 'woocommerce-apg-sms-notifications' ),
			'identificador_msg91' => __( 'sender ID', 'woocommerce-apg-sms-notifications' ),
			'ruta_msg91'          => __( 'route', 'woocommerce-apg-sms-notifications' ),
			'dlt_msg91'           => __( 'template ID', 'woocommerce-apg-sms-notifications' ),
		],
		'nexmo'            => [
			'clave_nexmo'         => __( 'key', 'woocommerce-apg-sms-notifications' ),
			'identificador_nexmo' => __( 'authentication Token', 'woocommerce-apg-sms-notifications' ),
		],
		'plivo'            => [
			'usuario_plivo'       => __( 'authentication ID', 'woocommerce-apg-sms-notifications' ),
			'clave_plivo'         => __( 'authentication Token', 'woocommerce-apg-sms-notifications' ),
			'identificador_plivo' => __( 'sender ID', 'woocommerce-apg-sms-notifications' ),
		],
		'routee'           => [
			'usuario_routee'       => __( 'application ID', 'woocommerce-apg-sms-notifications' ),
			'contrasena_routee'    => __( 'application secret', 'woocommerce-apg-sms-notifications' ),
			'identificador_routee' => __( 'sender ID', 'woocommerce-apg-sms-notifications' ),
		],
		'sendsms'          => [
			'usuario_sendsms'    => __( 'username', 'woocommerce-apg-sms-notifications' ),
			'contrasena_sendsms' => __( 'password', 'woocommerce-apg-sms-notifications' ),
			'short_sendsms'      => __( 'short URL', 'woocommerce-apg-sms-notifications' ),
			'gdpr_sendsms'       => __( 'unsubscribe link', 'woocommerce-apg-sms-notifications' ),
		],
		'sipdiscount'      => [
			'usuario_sipdiscount'    => __( 'username', 'woocommerce-apg-sms-notifications' ),
			'contrasena_sipdiscount' => __( 'password', 'woocommerce-apg-sms-notifications' ),
		],
		'smscx'            => [
			'usuario_smscx'       => __( 'application ID', 'woocommerce-apg-sms-notifications' ),
			'contrasena_smscx'    => __( 'application secret', 'woocommerce-apg-sms-notifications' ),
			'identificador_smscx' => __( 'sender ID', 'woocommerce-apg-sms-notifications' ),
		],
		'smscountry'       => [
			'usuario_smscountry'    => __( 'username', 'woocommerce-apg-sms-notifications' ),
			'contrasena_smscountry' => __( 'password', 'woocommerce-apg-sms-notifications' ),
			'sid_smscountry'        => __( 'sender ID', 'woocommerce-apg-sms-notifications' ),
		],
		'smsdiscount'      => [
			'usuario_smsdiscount'    => __( 'username', 'woocommerce-apg-sms-notifications' ),
			'contrasena_smsdiscount' => __( 'password', 'woocommerce-apg-sms-notifications' ),
		],
		'smslane'          => [
			'usuario_smslane'    => __( 'key', 'woocommerce-apg-sms-notifications' ),
			'contrasena_smslane' => __( 'client ID', 'woocommerce-apg-sms-notifications' ),
			'sid_smslane'        => __( 'sender ID', 'woocommerce-apg-sms-notifications' ),
		],
		'solutions_infini' => [
			'clave_solutions_infini'         => __( 'key', 'woocommerce-apg-sms-notifications' ),
			'identificador_solutions_infini' => __( 'sender ID', 'woocommerce-apg-sms-notifications' ),
		],
		'springedge'       => [
			'clave_springedge'         => __( 'key', 'woocommerce-apg-sms-notifications' ),
			'identificador_springedge' => __( 'sender ID', 'woocommerce-apg-sms-notifications' ),
		],
		'twizo'            => [
			'clave_twizo'         => __( 'key', 'woocommerce-apg-sms-notifications' ),
			'identificador_twizo' => __( 'sender ID', 'woocommerce-apg-sms-notifications' ),
			'servidor_twizo'      => __( 'host', 'woocommerce-apg-sms-notifications' ),
		],
		'voipbuster'       => [
			'usuario_voipbuster'    => __( 'username', 'woocommerce-apg-sms-notifications' ),
			'contrasena_voipbuster' => __( 'password', 'woocommerce-apg-sms-notifications' ),
		],
		'voipbusterpro'    => [
			'usuario_voipbusterpro'    => __( 'username', 'woocommerce-apg-sms-notifications' ),
			'contrasena_voipbusterpro' => __( 'password', 'woocommerce-apg-sms-notifications' ),
		],
		'voipstunt'        => [
			'usuario_voipstunt'    => __( 'username', 'woocommerce-apg-sms-notifications' ),
			'contrasena_voipstunt' => __( 'password', 'woocommerce-apg-sms-notifications' ),
		],
	];

	foreach ( apg_sms_campos_del_contrato() as $id => $campos_de_pasarela ) {
		$campos[ $id ] = wp_list_pluck( $campos_de_pasarela, 'label' );
	}

	return $campos;
}

/**
 * Valores admitidos por los campos de tipo seleccion.
 *
 * Son lista blanca en los dos sentidos: se pintan como <option> y son los
 * unicos valores que se aceptan al guardar. Los campos 'servidor_*' acaban
 * formando la URL a la que se envian las credenciales de la pasarela, asi que
 * su validacion es lo que impide apuntar el envio a un host arbitrario.
 *
 * @return array<string,array<string|int,string>> Mapa campo => opciones.
 */
function apg_sms_opciones_de_cada_campo() {
	$opciones = [
		'ruta_adlinks'     => [
			1 => 1,
			4 => 4,
		],
		'servidor_bulksms' => [
			'bulksms.vsms.net'    => __( 'International', 'woocommerce-apg-sms-notifications' ),
			'www.bulksms.co.uk'   => __( 'UK', 'woocommerce-apg-sms-notifications' ),
			'usa.bulksms.com'     => __( 'USA', 'woocommerce-apg-sms-notifications' ),
			'bulksms.2way.co.za'  => __( 'South Africa', 'woocommerce-apg-sms-notifications' ),
			'bulksms.com.es'      => __( 'Spain', 'woocommerce-apg-sms-notifications' ),
		],
		'servidor_moplet'  => [
			'0'  => __( 'International', 'woocommerce-apg-sms-notifications' ),
			'1'  => __( 'USA', 'woocommerce-apg-sms-notifications' ),
			'91' => __( 'India', 'woocommerce-apg-sms-notifications' ),
		],
		'ruta_moplet'      => [
			1 => 1,
			4 => 4,
		],
		'ruta_msg91'       => [
			'default' => __( 'Default', 'woocommerce-apg-sms-notifications' ),
			1         => 1,
			4         => 4,
		],
		'servidor_twizo'   => [
			'api-asia-01.silverstreet.com' => __( 'Singapore', 'woocommerce-apg-sms-notifications' ),
			'api-eu-01.silverstreet.com'   => __( 'Germany', 'woocommerce-apg-sms-notifications' ),
		],
		'unicode_bulkgate' => [
			1 => __( 'Yes', 'woocommerce-apg-sms-notifications' ),
			0 => __( 'No', 'woocommerce-apg-sms-notifications' ),
		],
		'prefijo'          => [
			'e164' => __( 'Normalize to international format (E.164)', 'woocommerce-apg-sms-notifications' ),
			'no'   => __( 'Send the number as the customer typed it', 'woocommerce-apg-sms-notifications' ),
		],
		'servicio_whatsapp' => apg_sms_pasarelas_del_canal( 'whatsapp' ),
		'modo_whatsapp'     => [
			'ademas'    => __( 'In addition to the SMS', 'woocommerce-apg-sms-notifications' ),
			'sustituye' => __( 'Instead of the SMS, falling back to SMS if WhatsApp fails', 'woocommerce-apg-sms-notifications' ),
		],
		'servicio_telegram' => apg_sms_pasarelas_del_canal( 'telegram' ),
	];

	foreach ( apg_sms_campos_del_contrato() as $campos_de_pasarela ) {
		foreach ( $campos_de_pasarela as $clave => $campo ) {
			if ( 'select' === $campo['type'] && is_array( $campo['options'] ) && $campo['options'] ) {
				$opciones[ $clave ] = $campo['options'];
			}
		}
	}

	return $opciones;
}

/**
 * Campos de proveedor que se pintan como casilla de verificacion.
 *
 * @return array<int,string> Lista de campos.
 */
function apg_sms_campos_de_verificacion() {
	$campos = [
		'short_sendsms',
		'gdpr_sendsms',
		'dlt_moplet',
		'dlt_msg91',
	];

	foreach ( apg_sms_campos_del_contrato() as $campos_de_pasarela ) {
		foreach ( $campos_de_pasarela as $clave => $campo ) {
			if ( 'checkbox' === $campo['type'] ) {
				$campos[] = $clave;
			}
		}
	}

	return $campos;
}

/**
 * Campos de pasarela que se pintan como contrasena.
 *
 * @return array<int,string> Lista de campos.
 */
function apg_sms_campos_de_contrasena() {
	$campos = [];
	foreach ( apg_sms_campos_del_contrato() as $campos_de_pasarela ) {
		foreach ( $campos_de_pasarela as $clave => $campo ) {
			if ( 'password' === $campo['type'] ) {
				$campos[] = $clave;
			}
		}
	}

	return $campos;
}

/**
 * Descripcion de un campo de pasarela del contrato, si la declara.
 *
 * @param string $clave Clave del campo.
 * @return string Descripcion o cadena vacia.
 */
function apg_sms_descripcion_de_campo( $clave ) {
	foreach ( apg_sms_campos_del_contrato() as $campos_de_pasarela ) {
		if ( isset( $campos_de_pasarela[ $clave ] ) ) {
			return (string) $campos_de_pasarela[ $clave ]['description'];
		}
	}

	return '';
}

/**
 * Mensajes personalizados que ofrece el plugin.
 *
 * @return array<string,string> Mapa identificador => etiqueta.
 */
function apg_sms_listado_de_mensajes_disponibles() {
	return [
		'todos'              => __( 'All messages', 'woocommerce-apg-sms-notifications' ),
		'mensaje_pedido'     => __( 'Owner custom message', 'woocommerce-apg-sms-notifications' ),
		'mensaje_pendiente'  => __( 'Order pending custom message', 'woocommerce-apg-sms-notifications' ),
		'mensaje_fallido'    => __( 'Order failed custom message', 'woocommerce-apg-sms-notifications' ),
		'mensaje_recibido'   => __( 'Order on-hold custom message', 'woocommerce-apg-sms-notifications' ),
		'mensaje_procesando' => __( 'Order processing custom message', 'woocommerce-apg-sms-notifications' ),
		'mensaje_completado' => __( 'Order completed custom message', 'woocommerce-apg-sms-notifications' ),
		'mensaje_devuelto'   => __( 'Order refunded custom message', 'woocommerce-apg-sms-notifications' ),
		'mensaje_cancelado'  => __( 'Order cancelled custom message', 'woocommerce-apg-sms-notifications' ),
		'mensaje_nota'       => __( 'Notes custom message', 'woocommerce-apg-sms-notifications' ),
	];
}

/**
 * Claves de todos los mensajes que se pueden guardar: los fijos (mensaje_pedido, mensaje_nota...) y
 * uno por cada estado de pedido, sin el prefijo wc-, que es como los usa el formulario para los
 * estados personalizados. De cada una cuelgan su plantilla DLT (dlt_<clave>) y su plantilla de
 * WhatsApp (whatsapp_plantilla_<clave>, whatsapp_idioma_<clave> y whatsapp_parametros_<clave>).
 *
 * @return array<int,string>
 */
function apg_sms_claves_de_mensajes() {
	$estados = array_map(
		function ( $estado ) {
			return ( 0 === strpos( $estado, 'wc-' ) ) ? substr( $estado, 3 ) : $estado;
		},
		array_keys( wc_get_order_statuses() )
	);

	return array_values( array_unique( array_merge( array_diff( array_keys( apg_sms_listado_de_mensajes_disponibles() ), [ 'todos' ] ), $estados ) ) );
}

/**
 * Devuelve todas las claves de ajuste de proveedor conocidas.
 *
 * @return array<int,string> Lista de claves.
 */
function apg_sms_claves_de_proveedores() {
	$claves = [];
	foreach ( apg_sms_campos_de_cada_proveedor() as $campos ) {
		$claves = array_merge( $claves, array_keys( $campos ) );
	}

	return array_values( array_unique( $claves ) );
}

/**
 * Rellena con cadena vacia los ajustes que falten.
 *
 * Los proveedores leen sus claves directamente, y quien no ha configurado nunca
 * una pasarela no tiene esas claves guardadas: sin esto cada envio genera
 * avisos de indice indefinido.
 *
 * @param array<string,mixed> $ajustes Ajustes guardados.
 * @return array<string,mixed> Ajustes completos.
 */
function apg_sms_completa_ajustes( $ajustes ) {
	$claves = array_merge(
		apg_sms_claves_de_proveedores(),
		[ 'servicio', 'telefono', 'campo_envio', 'variables', 'retardo', 'temporizador', 'campo_debug', 'prefijo', 'servicio_whatsapp', 'modo_whatsapp', 'servicio_telegram', 'chat_telegram', 'notificacion', 'internacional', 'envio', 'estados_personalizados' ]
	);

	return array_merge( array_fill_keys( $claves, '' ), (array) $ajustes );
}

/**
 * Sanea un texto como sanitize_text_field() o sanitize_textarea_field(), pero sin perder los %.
 *
 * Esas dos funciones quitan cualquier % seguido de dos caracteres hexadecimales, por si es un octeto
 * codificado: %cart_discount% se guardaba como rt_discount% y una contrasena con %ab perdia esos tres
 * caracteres. Los % se apartan con un caracter de uso privado de Unicode y se devuelven despues.
 *
 * @param string $texto      Texto recibido.
 * @param bool   $multilinea Si conserva los saltos de linea (mensajes, parametros de WhatsApp).
 * @return string
 */
function apg_sms_sanea_con_porcentajes( $texto, $multilinea = false ) {
	$marca  = "\u{E000}";
	$texto  = str_replace( '%', $marca, (string) $texto );
	$limpio = $multilinea ? sanitize_textarea_field( $texto ) : sanitize_text_field( $texto );

	return str_replace( $marca, '%', $limpio );
}

/**
 * Sanea un texto traducible (un mensaje, su plantilla DLT o un campo de su plantilla de WhatsApp)
 * con la misma regla al guardarlo y al traducirlo: la traduccion llega de WPML, de Polylang o de un
 * filtro, y en WPML la pueden escribir traductores que no son administradores.
 *
 * @param string $clave Clave del ajuste.
 * @param string $valor Texto.
 * @return string
 */
function apg_sms_sanea_texto( $clave, $valor ) {
	$valor = (string) $valor;
	if ( 0 === strpos( $clave, 'whatsapp_plantilla_' ) ) { // Meta solo admite minusculas, numeros y guion bajo.
		return substr( (string) preg_replace( '/[^a-z0-9_]/', '', strtolower( $valor ) ), 0, 512 );
	}
	if ( 0 === strpos( $clave, 'whatsapp_idioma_' ) ) { // es, en_US, pt_BR...
		$valor = trim( $valor );

		return preg_match( '/^[a-z]{2,3}(_[A-Za-z]{2,4})?$/', $valor ) ? $valor : '';
	}

	return apg_sms_sanea_con_porcentajes( $valor, true ); // Mensajes, plantillas DLT y parametros de WhatsApp, con sus variables.
}

/**
 * Sanea y valida los ajustes antes de guardarlos.
 *
 * Todo lo que llega del formulario pasa por aqui: los campos de seleccion y la
 * pasarela contra su lista blanca, los numericos a entero, el correo de
 * depuracion validado como tal y el resto saneado como texto. Las claves que no
 * conoce el plugin (las que pueda anadir un tercero mediante filtros) se
 * conservan saneadas como texto en lugar de descartarse.
 *
 * @param mixed $ajustes Ajustes recibidos del formulario.
 * @return array<string,mixed> Ajustes saneados.
 */
function apg_sms_sanea_ajustes( $ajustes ) {
	if ( ! is_array( $ajustes ) ) {
		return [];
	}

	$proveedores  = apg_sms_proveedores_disponibles();
	$opciones     = apg_sms_opciones_de_cada_campo();
	$verificacion = apg_sms_campos_de_verificacion();
	$mensajes     = apg_sms_listado_de_mensajes_disponibles();
	$estados      = array_map(
		function ( $estado ) {
			return ( 0 === strpos( $estado, 'wc-' ) ) ? substr( $estado, 3 ) : $estado;
		},
		array_keys( wc_get_order_statuses() )
	); // Sin el prefijo wc-, como los usa el formulario
	$claves       = apg_sms_claves_de_mensajes();
	$textos       = array_merge(
		$claves,
		array_map(
			function ( $clave ) {
				return 'dlt_' . $clave;
			},
			$claves
		)
	);
	$saneados     = [];

	foreach ( $ajustes as $clave => $valor ) {
		if ( ! is_string( $clave ) || ! preg_match( '/^[A-Za-z0-9_\-]+$/', $clave ) ) { // Clave con forma inesperada: se descarta entera.
			continue;
		}

		if ( 'mensajes' === $clave ) { // Lista blanca de mensajes.
			$saneados[ $clave ] = array_values( array_intersect( array_map( 'sanitize_key', (array) $valor ), array_keys( $mensajes ) ) );

			continue;
		}

		if ( 'estados_personalizados' === $clave ) { // Lista blanca de estados existentes.
			$saneados[ $clave ] = array_values( array_intersect( array_map( 'sanitize_text_field', (array) $valor ), $estados ) );

			continue;
		}

		if ( is_array( $valor ) ) { // Ningun otro ajuste es un array.
			continue;
		}

		$valor = (string) $valor;

		if ( 'servicio' === $clave ) { // Solo pasarelas que existen.
			$saneados[ $clave ] = isset( $proveedores[ $valor ] ) ? $valor : '';
		} elseif ( isset( $opciones[ $clave ] ) ) { // Solo valores ofrecidos en el desplegable.
			$validos            = array_map( 'strval', array_keys( $opciones[ $clave ] ) );
			$saneados[ $clave ] = in_array( $valor, $validos, true ) ? $valor : (string) reset( $validos );
		} elseif ( preg_match( '/^whatsapp_(plantilla|idioma|parametros)_(.+)$/', $clave, $whatsapp ) ) { // Plantilla de WhatsApp de cada mensaje.
			if ( ! in_array( $whatsapp[2], $textos, true ) ) { // Solo mensajes y estados que existen.
				continue;
			}
			$saneados[ $clave ] = apg_sms_sanea_texto( $clave, $valor );
		} elseif ( 'chat_telegram' === $clave ) { // Identificadores de chat separados por |.
			$chats              = array_filter(
				array_map( 'trim', explode( '|', $valor ) ),
				function ( $chat ) {
					return (bool) preg_match( '/^-?\d{1,20}$/', $chat );
				}
			);
			$saneados[ $clave ] = implode( '|', $chats );
		} elseif ( in_array( $clave, $verificacion, true ) || in_array( $clave, [ 'notificacion', 'internacional', 'envio', 'productos', 'debug', 'red', 'whatsapp', 'telegram', 'clientes_telegram' ], true ) ) { // Casillas.
			$saneados[ $clave ] = ( '1' === $valor ) ? '1' : '';
		} elseif ( in_array( $clave, [ 'retardo', 'temporizador' ], true ) ) { // Minutos y horas.
			$saneados[ $clave ] = ( '' === trim( $valor ) ) ? '' : (string) absint( $valor );
		} elseif ( 'campo_debug' === $clave ) { // Destinatario del informe de depuracion.
			$correo             = sanitize_email( $valor );
			$saneados[ $clave ] = is_email( $correo ) ? $correo : '';
		} elseif ( in_array( $clave, $textos, true ) ) { // Mensajes y sus plantillas DLT.
			$saneados[ $clave ] = apg_sms_sanea_texto( $clave, $valor );
		} elseif ( 'variables' === $clave ) { // Variables personalizadas, una por linea.
			$saneados[ $clave ] = apg_sms_sanea_con_porcentajes( $valor, true );
		} else { // Credenciales, telefonos y cualquier clave anadida por terceros.
			$saneados[ $clave ] = apg_sms_sanea_con_porcentajes( $valor );
		}
	}

	return $saneados;
}
