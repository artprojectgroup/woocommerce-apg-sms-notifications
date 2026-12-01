<?php
// Igual no deberías poder abrirme
defined( 'ABSPATH' ) || exit;

/**
 * Normaliza el texto del mensaje eliminando caracteres especiales.
 *
 * @param string $mensaje Mensaje original.
 * @return string Mensaje normalizado.
 */
function apg_sms_normaliza_mensaje( $mensaje ) {
    if ( ! apply_filters( 'apg_sms_normalize_message', true, $mensaje ) ) {
        return $mensaje;
    }
    
	$reemplazo = [ 
		'Š'			=> 'S', 
		'š'			=> 's', 
		'Đ'			=> 'Dj', 
		'đ'			=> 'dj', 
		'Ž'			=> 'Z', 
		'ž'			=> 'z', 
		'Č'			=> 'C', 
		'č'			=> 'c', 
		'Ć'			=> 'C', 
		'ć'			=> 'c', 
		'À'			=> 'A', 
		'Á'			=> 'A', 
		'Â'			=> 'A', 
		'Ã'			=> 'A', 
		'Ä'			=> 'A', 
		'Å'			=> 'A', 
		'Æ'			=> 'A', 
		'Ç'			=> 'C', 
		'È'			=> 'E', 
		'É'			=> 'E', 
		'Ê'			=> 'E', 
		'Ë'			=> 'E', 
		'Ì'			=> 'I', 
		'Í'			=> 'I', 
		'Î'			=> 'I', 
		'Ï'			=> 'I', 
		'Ñ'			=> 'N', 
		'Ò'			=> 'O', 
		'Ó'			=> 'O', 
		'Ô'			=> 'O', 
		'Õ'			=> 'O', 
		'Ö'			=> 'O', 
		'Ø'			=> 'O', 
		'Ù'			=> 'U', 
		'Ú'			=> 'U', 
		'Û'			=> 'U', 
		'Ü'			=> 'U', 
		'Ý'			=> 'Y', 
		'Þ'			=> 'B', 
		'ß'			=> 'Ss', 
		'à'			=> 'a', 
		'á'			=> 'a', 
		'â'			=> 'a', 
		'ã'			=> 'a', 
		'ä'			=> 'a', 
		'å'			=> 'a', 
		'æ'			=> 'a', 
		'ç'			=> 'c', 
		'è'			=> 'e', 
		'é'			=> 'e', 
		'ê'			=> 'e',  
		'ë'			=> 'e', 
		'ì'			=> 'i', 
		'í'			=> 'i', 
		'î'			=> 'i', 
		'ï'			=> 'i', 
		'ð'			=> 'o', 
		'ñ'			=> 'n', 
		'ò'			=> 'o', 
		'ó'			=> 'o', 
		'ô'			=> 'o', 
		'õ'			=> 'o', 
		'ö'			=> 'o', 
		'ø'			=> 'o', 
		'ù'			=> 'u', 
		'ú'			=> 'u', 
		'û'			=> 'u', 
		'ý'			=> 'y',
		'þ'			=> 'b',
		'ÿ'			=> 'y', 
		'Ŕ'			=> 'R', 
		'ŕ'			=> 'r', 
		"`"			=> "'",
		"´"			=> "'",
		"„"			=> ",",
		"“"			=> "\"",
		"”"			=> "\"",
		"&acirc;€™"	=> "'",
		"{"			=> "", 
		"~"			=> "", 
		"–"			=> "-", 
		"’"			=> "'", 
		"!"			=> ".", 
		"¡"			=> "", 
		"?"			=> ".", 
		"¿"			=> "" 
    ];

	$mensaje = str_replace( array_keys( $reemplazo ), array_values( $reemplazo ), $mensaje );

	return $mensaje;
}

/**
 * Codifica el mensaje segun el proveedor configurado.
 *
 * @param string $mensaje Mensaje original.
 * @return string Mensaje codificado.
 */
function apg_sms_codifica_el_mensaje( $mensaje ) {
	global $apg_sms_settings;
	
	$no_urlencode	= [  // Proveedores que NO requieren urlencode
		'msg91',
	];
	$proveedor		= isset( $apg_sms_settings[ 'servicio' ] ) ? $apg_sms_settings[ 'servicio' ] : '';
	$mensaje_final	= ( in_array( $proveedor, $no_urlencode, true ) ) ? $mensaje : urlencode( $mensaje ); // Ya llega decodificado de apg_sms_envia_por()

	return apply_filters( 'apg_sms_message_return', $mensaje_final, $mensaje );
}

/**
 * Procesa el telefono y lo deja en el formato que pide la pasarela.
 *
 * Hasta la 3.5.1 se quitaba el + antes de mirar nada y se decidia si el numero ya traia prefijo
 * buscando el codigo del pais entre sus cuatro primeras cifras. Asi, el +407... de un cliente con
 * facturacion en Francia acababa en +33407..., y un movil espanol 634... se quedaba sin prefijo
 * porque «6341» contiene «34». Ahora se normaliza a E.164 (apg_sms_normaliza_e164) y despues se
 * adapta al formato de la pasarela. El ajuste «prefijo» permite desactivarlo.
 *
 * @param WC_Order|object $pedido      Pedido de WooCommerce.
 * @param string          $telefono    Numero de telefono original.
 * @param string          $servicio    Identificador del proveedor.
 * @param bool            $propietario Si es telefono del propietario.
 * @param bool            $envio       Si es telefono de envio.
 * @return string Numero procesado.
 */
function apg_sms_procesa_el_telefono( $pedido, $telefono, $servicio, $propietario = false, $envio = false ) {
	global $apg_sms_settings;

	$telefono_procesado = $telefono;

	if ( empty( $telefono_procesado ) ) { // Control
		return apply_filters( 'apg_sms_phone_return', $telefono_procesado, $pedido, $telefono, $servicio, $propietario, $envio );
	}

	// Permite que otros plugins impidan que se procese el número de teléfono
	if ( apply_filters( 'apg_sms_phone_process', true, $pedido, $telefono, $servicio, $propietario, $envio ) ) {
		$pais_tienda = WC()->countries->get_base_country();
		if ( $propietario ) { // El del dueño se escribe en los ajustes: su país es el de la tienda.
			$pais = $pais_tienda;
		} else {
			$shipping_country	= $pedido->get_shipping_country();
			$pais				= ( $envio && $shipping_country ) ? $shipping_country : $pedido->get_billing_country();
			$pais				= $pais ? $pais : $pais_tienda; // Sin país de facturación, el de la tienda.
		}

		$modo = ( isset( $apg_sms_settings[ 'prefijo' ] ) && 'no' === $apg_sms_settings[ 'prefijo' ] ) ? 'no' : 'e164';
		if ( 'no' === $modo ) { // Tal como lo escribió el cliente: sólo cifras, y el + inicial si lo puso.
			$telefono_procesado = ( 0 === strpos( ltrim( (string) $telefono ), '+' ) ? '+' : '' ) . preg_replace( '/\D/', '', (string) $telefono );
		} else {
			$e164 = apg_sms_normaliza_e164( $telefono, $pais );
			if ( '' === $e164 ) { // No es un número válido: no se gasta saldo en él.
				return apply_filters( 'apg_sms_phone_return', '', $pedido, $telefono, $servicio, $propietario, $envio );
			}
			$telefono_procesado = apg_sms_formatea_telefono( $e164, apg_sms_formato_de_telefono( $servicio ) );
		}
	}

	// Permitir que otros plugins modifiquen el teléfono devuelto
	return apply_filters( 'apg_sms_phone_return', $telefono_procesado, $pedido, $telefono, $servicio, $propietario, $envio );
}

/**
 * Mensajes elegidos en «Send only these messages». Sin nada elegido se envian todos, que es lo que
 * muestra el formulario en ese caso.
 *
 * @param array<string,mixed> $ajustes Ajustes.
 * @return array<int,string>
 */
function apg_sms_mensajes_elegidos( $ajustes ) {
	$elegidos = ( isset( $ajustes['mensajes'] ) && is_array( $ajustes['mensajes'] ) ) ? $ajustes['mensajes'] : [];

	return $elegidos ? $elegidos : [ 'todos' ];
}

/**
 * Texto guardado de un mensaje, escapado con esc_textarea(): apg_sms_envia_por() lo decodifica antes
 * de enviarlo. Los ajustes tienen que llegar ya traducidos con apg_sms_ajustes_traducidos().
 *
 * @param array<string,mixed> $ajustes Ajustes traducidos.
 * @param string              $clave   Clave del mensaje (mensaje_recibido, un estado personalizado...).
 * @return string
 */
function apg_sms_texto_del_mensaje( $ajustes, $clave ) {
	return esc_textarea( isset( $ajustes[ $clave ] ) ? (string) $ajustes[ $clave ] : '' );
}

/**
 * Si hay un plugin de traduccion que entienda la API de cadenas de WPML: WPML con String Translation
 * o Polylang, que la implementa tal cual. Se mira la propia API y en el momento, no el plugin al
 * cargar: Polylang la carga despues que nosotros y solo cuando ya tiene idiomas, y WPML sin String
 * Translation no la tiene. Asi las cadenas se registran cuando de verdad se pueden registrar.
 *
 * @return bool
 */
function apg_sms_hay_traductor() {
	return has_action( 'wpml_register_single_string' ) || has_filter( 'wpml_translate_single_string' ) || apg_sms_wpml_cadenas_antiguas();
}

/**
 * Claves de los ajustes que se traducen y que tienen texto: los mensajes (los fijos y los de los
 * estados personalizados), su plantilla DLT y su plantilla de WhatsApp (nombre, idioma y
 * parametros). Cada idioma puede tener su propia plantilla aprobada en Meta o en el registro DLT.
 *
 * @param array<string,mixed> $ajustes Ajustes.
 * @return array<int,string>
 */
function apg_sms_claves_traducibles( $ajustes ) {
	$claves = [];
	foreach ( apg_sms_claves_de_mensajes() as $mensaje ) {
		foreach ( [ $mensaje, 'dlt_' . $mensaje, 'whatsapp_plantilla_' . $mensaje, 'whatsapp_idioma_' . $mensaje, 'whatsapp_parametros_' . $mensaje ] as $clave ) {
			if ( isset( $ajustes[ $clave ] ) && is_string( $ajustes[ $clave ] ) && '' !== trim( $ajustes[ $clave ] ) ) {
				$claves[] = $clave;
			}
		}
	}

	return $claves;
}

/**
 * Traduce un ajuste a un idioma.
 *
 * Las cadenas se registran escapadas con esc_textarea() (asi lo hacen todas las versiones, y
 * cambiarlo dejaria huerfanas las traducciones ya hechas), de modo que se buscan escapadas y se
 * devuelven decodificadas. Sin idioma, WPML y Polylang usan el actual.
 *
 * @param string $texto  Texto guardado.
 * @param string $clave  Clave del ajuste, que es el nombre de la cadena en el contexto apg_sms.
 * @param string $idioma Codigo de idioma, o cadena vacia para el actual.
 * @return string
 */
function apg_sms_traduce( $texto, $clave, $idioma = '' ) {
	$texto     = (string) $texto;
	$traducido = esc_textarea( $texto );
	if ( apg_sms_hay_traductor() ) {
		$lengua = ( '' === (string) $idioma ) ? null : (string) $idioma;
		if ( has_filter( 'wpml_translate_single_string' ) ) { // WPML 3.2 o superior y Polylang
			$traducido = apply_filters( 'wpml_translate_single_string', $traducido, 'apg_sms', $clave, $lengua );
		} elseif ( apg_sms_wpml_cadenas_antiguas() ) { // API antigua de String Translation
			$tiene_traduccion = null;
			$traducido        = icl_translate( 'apg_sms', $clave, $traducido, false, $tiene_traduccion, $lengua );
		}
	}
	$traducido = htmlspecialchars_decode( (string) $traducido, ENT_QUOTES );

	/**
	 * Permite traducir los textos del plugin con cualquier otro plugin de traduccion.
	 *
	 * @since 4.0.2
	 *
	 * @param string $traducido Texto ya traducido por WPML o Polylang, o el original.
	 * @param string $clave     Clave del ajuste (mensaje_recibido, dlt_mensaje_recibido, whatsapp_plantilla_mensaje_recibido...).
	 * @param string $idioma    Idioma pedido: el del pedido, el principal del sitio o vacio.
	 * @param string $texto     Texto original guardado en los ajustes.
	 */
	$traducido = (string) apply_filters( 'apg_sms_translate_setting', $traducido, $clave, (string) $idioma, $texto );

	return apg_sms_sanea_texto( $clave, $traducido ); // La traduccion pasa por la misma regla que el original al guardarlo.
}

/**
 * Los ajustes con todos sus textos traducidos a un idioma.
 *
 * @param array<string,mixed> $ajustes Ajustes.
 * @param string              $idioma  Codigo de idioma, o cadena vacia para el actual.
 * @return array<string,mixed>
 */
function apg_sms_ajustes_traducidos( $ajustes, $idioma ) {
	$ajustes = (array) $ajustes;
	foreach ( apg_sms_claves_traducibles( $ajustes ) as $clave ) {
		$ajustes[ $clave ] = apg_sms_traduce( $ajustes[ $clave ], $clave, $idioma );
	}

	return $ajustes;
}

/**
 * Idioma en el que se hizo un pedido: el que guarda WooCommerce Multilingual (WPML) o Polylang for
 * WooCommerce. Vacio si no lo sabe ninguno, y entonces se usa el idioma actual.
 *
 * @param WC_Order $pedido Pedido.
 * @return string
 */
function apg_sms_idioma_del_pedido( $pedido ) {
	$idioma = '';
	if ( $pedido instanceof WC_Order ) {
		$idioma = (string) $pedido->get_meta( 'wpml_language', true ); // WooCommerce Multilingual
		if ( '' === $idioma && class_exists( 'PLLWC_Data_Store' ) ) { // Polylang for WooCommerce, tambien con HPOS
			try {
				$idioma = (string) PLLWC_Data_Store::load( 'order_language' )->get_language( $pedido->get_id() );
			} catch ( Exception $error ) {
				$idioma = '';
			}
		}
	}

	/**
	 * Permite indicar el idioma del pedido cuando lo guarda otro plugin de traduccion.
	 *
	 * @since 4.0.2
	 *
	 * @param string        $idioma Codigo de idioma, o cadena vacia si no se sabe.
	 * @param WC_Order|null $pedido Pedido.
	 */
	return (string) apply_filters( 'apg_sms_order_language', $idioma, $pedido );
}

/**
 * Idioma de los mensajes al propietario: el principal del sitio, sea cual sea el del cliente.
 *
 * @return string
 */
function apg_sms_idioma_del_propietario() {
	$idioma = apg_sms_hay_traductor() ? (string) apply_filters( 'wpml_default_language', null ) : '';

	/**
	 * Permite cambiar el idioma de los mensajes al propietario.
	 *
	 * @since 4.0.2
	 *
	 * @param string $idioma Codigo de idioma, o cadena vacia para el actual.
	 */
	return (string) apply_filters( 'apg_sms_owner_language', $idioma );
}

/**
 * Telefonos del propietario, separados por | en los ajustes, ya en el formato de la pasarela.
 *
 * @param WC_Order            $pedido  Pedido.
 * @param array<string,mixed> $ajustes Ajustes.
 * @return array<int,string>
 */
function apg_sms_telefonos_del_propietario( $pedido, $ajustes ) {
	$telefonos = [];
	foreach ( explode( '|', (string) $ajustes['telefono'] ) as $telefono ) {
		$telefonos = array_merge( $telefonos, (array) apg_sms_procesa_el_telefono( $pedido, $telefono, $ajustes['servicio'], true ) ); // apg_sms_phone_return puede devolver varios
	}

	return array_values( array_filter( $telefonos ) );
}

/**
 * Valor del campo elegido como movil de envio.
 *
 * Los campos de WooCommerce se leen con su getter (shipping_phone es una propiedad del pedido, no
 * un metadato). Los que anaden otros plugins al checkout los guarda WooCommerce como metadato con
 * guion bajo delante; algunos plugins los guardan sin el.
 *
 * @param WC_Order $pedido Pedido.
 * @param string   $campo  Campo elegido en los ajustes.
 * @return string
 */
function apg_sms_campo_de_envio( $pedido, $campo ) {
	$campo = (string) $campo;
	if ( '' === $campo ) {
		return '';
	}
	if ( 0 === strpos( $campo, 'shipping_' ) && is_callable( [ $pedido, 'get_' . $campo ] ) ) {
		return (string) $pedido->{ 'get_' . $campo }();
	}
	$valor = $pedido->get_meta( '_' . $campo, true );
	if ( '' === $valor || null === $valor ) {
		$valor = $pedido->get_meta( $campo, true );
	}

	return is_scalar( $valor ) ? (string) $valor : '';
}

/**
 * Envia un mensaje al cliente: a sus telefonos de facturacion y de envio (si no es internacional o
 * se permite) y a su chat de Telegram, que no depende del pais.
 *
 * @param array<string,mixed> $ajustes  Ajustes completos.
 * @param WC_Order            $pedido   Pedido.
 * @param string              $mensaje  Mensaje ya con las variables sustituidas.
 * @param string              $estado   Estado del pedido o mensaje_nota.
 * @param array<string,mixed> $contexto Datos del envio.
 * @return void
 */
function apg_sms_envia_al_cliente( $ajustes, $pedido, $mensaje, $estado, $contexto ) {
	$pais          = $pedido->get_billing_country();
	$internacional = $pais && WC()->countries->get_base_country() !== $pais; // Sin pais de facturacion se toma por nacional
	if ( ! $internacional || '1' === (string) $ajustes['internacional'] ) {
		$telefonos = array_filter( (array) apg_sms_procesa_el_telefono( $pedido, $pedido->get_billing_phone(), $ajustes['servicio'] ) );
		foreach ( $telefonos as $telefono ) {
			apg_sms_envia( $ajustes, $telefono, $mensaje, $estado, false, $contexto ); // Telefono(s) de facturacion
		}
		if ( '1' === (string) $ajustes['envio'] ) {
			$telefono_envio = apg_sms_procesa_el_telefono( $pedido, apg_sms_campo_de_envio( $pedido, $ajustes['campo_envio'] ), $ajustes['servicio'], false, true );
			if ( ! empty( $telefono_envio ) && is_string( $telefono_envio ) && ! in_array( $telefono_envio, $telefonos, true ) ) {
				apg_sms_envia( $ajustes, $telefono_envio, $mensaje, $estado, false, $contexto ); // Telefono de envio
			}
		}
	}
	apg_sms_envia_telegram( $ajustes, $mensaje, $estado, false, $pedido );
}

/**
 * Normaliza un número a E.164 (+ código de país + número nacional, de 8 a 15 cifras).
 *
 * - Si el cliente lo escribió con + o con 00 delante, ya es internacional y se respeta tal cual,
 *   sea del país que sea: un cliente con facturación en Francia puede tener un móvil rumano.
 * - Si no, es un número nacional del país de la pista (el de facturación, o el de la tienda): se
 *   quita el prefijo troncal (el 0 inicial, el 8 ruso, el 06 húngaro...) y se pone el código.
 * - Si empieza por el código del país y es más largo de lo que puede medir un número nacional de
 *   ese país, es que el cliente puso el código sin el +: no se duplica.
 *
 * @param string $telefono Número tal como se escribió.
 * @param string $pais     Código ISO del país que sirve de pista.
 * @return string Número en E.164 o cadena vacía si no es válido.
 */
function apg_sms_normaliza_e164( $telefono, $pais = '' ) {
	$texto	= str_replace( '(0)', '', (string) $telefono ); // +44 (0)7911...: ese 0 no se marca desde fuera.
	$texto	= preg_replace( '/[^\d+]/', '', $texto );
	$pais	= strtoupper( (string) $pais );

	$internacional	= ( 0 === strpos( $texto, '+' ) );
	$digitos		= preg_replace( '/\D/', '', $texto );
	if ( ! $internacional && 0 === strpos( $digitos, '00' ) ) {
		$internacional	= true;
		$digitos		= substr( $digitos, 2 );
	}

	if ( $internacional ) {
		$resultado = apg_sms_e164_valido( $digitos ) ? '+' . $digitos : '';

		return (string) apply_filters( 'apg_sms_phone_e164', $resultado, $telefono, $pais );
	}

	$prefijo = apg_sms_dame_prefijo_pais( $pais );
	if ( '' === $prefijo || '' === $digitos ) { // Sin país conocido no hay forma de completarlo.
		return (string) apply_filters( 'apg_sms_phone_e164', '', $telefono, $pais );
	}

	if ( '1' === $prefijo[0] ) { // Plan de numeración norteamericano: el código es 1 y el resto es prefijo de zona.
		if ( 11 === strlen( $digitos ) && '1' === $digitos[0] ) {
			$digitos = substr( $digitos, 1 ); // 1 de larga distancia.
		} elseif ( 7 === strlen( $digitos ) && 4 === strlen( $prefijo ) ) {
			$digitos = substr( $prefijo, 1 ) . $digitos; // Número local de un territorio: se le pone su prefijo de zona.
		}
		$resultado = ( 10 === strlen( $digitos ) ) ? '+1' . $digitos : '';

		return (string) apply_filters( 'apg_sms_phone_e164', $resultado, $telefono, $pais );
	}

	$longitudes = apg_sms_longitudes_nacionales( $pais );
	if ( 0 === strpos( $digitos, $prefijo ) ) { // ¿Lo escribió con el código pero sin el +?
		$resto = substr( $digitos, strlen( $prefijo ) );
		if ( $longitudes ) {
			$ya_lo_lleva = strlen( $digitos ) > $longitudes[1] && strlen( $resto ) >= $longitudes[0] && strlen( $resto ) <= $longitudes[1];
		} else {
			$ya_lo_lleva = strlen( $digitos ) >= 11; // País sin tabla: ningún número nacional suele llegar a 11 cifras.
		}
		if ( $ya_lo_lleva ) {
			$resultado = apg_sms_e164_valido( $digitos ) ? '+' . $digitos : '';

			return (string) apply_filters( 'apg_sms_phone_e164', $resultado, $telefono, $pais );
		}
	}

	$nacional	= apg_sms_quita_prefijo_troncal( $digitos, $pais );
	$resultado	= ( '' !== $nacional && apg_sms_e164_valido( $prefijo . $nacional ) ) ? '+' . $prefijo . $nacional : '';

	/**
	 * Permite corregir la normalización de un número.
	 *
	 * @param string $resultado Número en E.164, o cadena vacía si no se considera válido.
	 * @param string $telefono  Número tal como se escribió.
	 * @param string $pais      País usado como pista.
	 */
	return (string) apply_filters( 'apg_sms_phone_e164', $resultado, $telefono, $pais );
}

/**
 * Comprueba la forma de un número E.164 sin el +: de 8 a 15 cifras y sin empezar por 0.
 *
 * @param string $digitos Cifras.
 * @return bool
 */
function apg_sms_e164_valido( $digitos ) {
	return (bool) preg_match( '/^[1-9]\d{7,14}$/', (string) $digitos );
}

/**
 * Quita el prefijo troncal: lo que se marca delante dentro del país y no desde fuera.
 *
 * @param string $digitos Número nacional.
 * @param string $pais    Código ISO del país.
 * @return string Número nacional significativo.
 */
function apg_sms_quita_prefijo_troncal( $digitos, $pais ) {
	if ( in_array( $pais, [ 'IT', 'SM', 'VA' ], true ) ) { // En Italia el 0 de los fijos forma parte del número.
		return $digitos;
	}
	if ( in_array( $pais, [ 'RU', 'KZ', 'BY' ], true ) && 11 === strlen( $digitos ) && '8' === $digitos[0] ) {
		return substr( $digitos, 1 );
	}
	if ( 'LT' === $pais && 9 === strlen( $digitos ) && '8' === $digitos[0] ) {
		return substr( $digitos, 1 );
	}
	if ( 'HU' === $pais && 0 === strpos( $digitos, '06' ) ) {
		return substr( $digitos, 2 );
	}

	return ltrim( $digitos, '0' );
}

/**
 * Longitud mínima y máxima del número nacional significativo (sin prefijo troncal) de los países
 * en los que el plugin tiene más uso. Sirve para saber si un número que empieza por el código del
 * país ya lo incluye. Ampliable con el filtro apg_sms_national_lengths.
 *
 * @param string $pais Código ISO del país.
 * @return array<int,int>|null [ mínima, máxima ] o null si no se conoce.
 */
function apg_sms_longitudes_nacionales( $pais ) {
	$longitudes = apply_filters( 'apg_sms_national_lengths', [
		'AE' => [ 8, 9 ], 'AR' => [ 10, 11 ], 'AT' => [ 6, 12 ], 'AU' => [ 9, 9 ], 'BE' => [ 8, 9 ],
		'BG' => [ 8, 9 ], 'BO' => [ 8, 8 ], 'BR' => [ 10, 11 ], 'CH' => [ 9, 9 ], 'CL' => [ 9, 9 ],
		'CN' => [ 11, 11 ], 'CO' => [ 10, 10 ], 'CR' => [ 8, 8 ], 'CY' => [ 8, 8 ], 'CZ' => [ 9, 9 ],
		'DE' => [ 6, 11 ], 'DK' => [ 8, 8 ], 'EC' => [ 8, 9 ], 'EE' => [ 7, 8 ], 'EG' => [ 9, 10 ],
		'ES' => [ 9, 9 ], 'FI' => [ 6, 10 ], 'FR' => [ 9, 9 ], 'GB' => [ 9, 10 ], 'GR' => [ 10, 10 ],
		'GT' => [ 8, 8 ], 'HK' => [ 8, 8 ], 'HR' => [ 8, 9 ], 'HU' => [ 8, 9 ], 'ID' => [ 9, 12 ],
		'IE' => [ 7, 9 ], 'IL' => [ 8, 9 ], 'IN' => [ 10, 10 ], 'IT' => [ 6, 11 ], 'JP' => [ 9, 10 ],
		'KE' => [ 9, 9 ], 'KR' => [ 8, 10 ], 'LT' => [ 8, 8 ], 'LU' => [ 6, 11 ], 'LV' => [ 8, 8 ],
		'MA' => [ 9, 9 ], 'MT' => [ 8, 8 ], 'MX' => [ 10, 10 ], 'MY' => [ 9, 10 ], 'NG' => [ 8, 10 ],
		'NL' => [ 9, 9 ], 'NO' => [ 8, 8 ], 'NZ' => [ 8, 10 ], 'PA' => [ 7, 8 ], 'PE' => [ 8, 9 ],
		'PH' => [ 10, 10 ], 'PK' => [ 9, 10 ], 'PL' => [ 9, 9 ], 'PT' => [ 9, 9 ], 'PY' => [ 9, 9 ],
		'RO' => [ 9, 9 ], 'RS' => [ 8, 9 ], 'RU' => [ 10, 10 ], 'SA' => [ 9, 9 ], 'SE' => [ 7, 10 ],
		'SG' => [ 8, 8 ], 'SI' => [ 8, 8 ], 'SK' => [ 9, 9 ], 'SV' => [ 8, 8 ], 'TH' => [ 8, 9 ],
		'TR' => [ 10, 10 ], 'UA' => [ 9, 9 ], 'UY' => [ 8, 8 ], 'VE' => [ 10, 10 ], 'VN' => [ 9, 10 ],
		'ZA' => [ 9, 9 ],
	] );

	return ( isset( $longitudes[ $pais ] ) && is_array( $longitudes[ $pais ] ) && 2 === count( $longitudes[ $pais ] ) ) ? array_map( 'intval', array_values( $longitudes[ $pais ] ) ) : null;
}

/**
 * Formato de número que pide cada pasarela.
 *
 * @param string $servicio Identificador de la pasarela.
 * @return string e164, international o zeros.
 */
function apg_sms_formato_de_telefono( $servicio ) {
	$pasarela = APG_SMS_Gateways::get( $servicio );
	if ( $pasarela ) {
		return $pasarela->get_phone_format();
	}
	if ( 'smscx' === $servicio ) { // Necesita el símbolo +
		return 'e164';
	}
	if ( 'isms' === $servicio ) { // Necesita 00
		return 'zeros';
	}

	return 'international';
}

/**
 * Escribe un número E.164 en el formato que pide la pasarela.
 *
 * @param string $e164    Número con +.
 * @param string $formato e164, international o zeros.
 * @return string
 */
function apg_sms_formatea_telefono( $e164, $formato ) {
	$digitos = ltrim( (string) $e164, '+' );
	if ( 'e164' === $formato ) {
		return '+' . $digitos;
	}
	if ( 'zeros' === $formato ) {
		return '00' . $digitos;
	}

	return $digitos;
}

/**
 * Procesa variables personalizadas en el mensaje.
 *
 * @param string          $mensaje   Mensaje base.
 * @param WC_Order|object $pedido    Pedido de WooCommerce.
 * @param string          $variables Variables personalizadas definidas.
 * @param string          $nota      Nota del cliente.
 * @return string Mensaje con variables sustituidas.
 */
function apg_sms_procesa_variables( $mensaje, $pedido, $variables, $nota = '' ) {
	// Permitir que otros plugins modifiquen el mensaje devuelto
	return apply_filters( 'apg_sms_message' , apg_sms_sustituye_variables( $mensaje, $pedido, $variables, $nota ) , $pedido->get_id() );
}

/**
 * Sustituye las variables de un texto sin pasar por el filtro apg_sms_message: lo usan tambien los
 * parametros de las plantillas de WhatsApp, que son fragmentos y no el mensaje entero.
 *
 * @param string          $mensaje   Texto con variables.
 * @param WC_Order|object $pedido    Pedido de WooCommerce.
 * @param string          $variables Variables personalizadas definidas.
 * @param string          $nota      Nota del cliente.
 * @return string Texto con las variables sustituidas.
 */
function apg_sms_sustituye_variables( $mensaje, $pedido, $variables, $nota = '' ) {
	global $apg_sms_settings;

	$apg_sms = [ 
		"id", 
		"status", 
		"prices_include_tax", 
		"tax_display_cart", 
		"display_totals_ex_tax", 
		"display_cart_ex_tax", 
		"order_date", 
		"modified_date", 
		"customer_message", 
		"customer_note", 
		"post_status", 
		"shop_name", 
		"note", 
		"order_product",
		"shipping_method", 
    ];
	$apg_sms_variables = [ // Hay que añadirles un guión
		"order_key", 
		"billing_first_name", 
		"billing_last_name", 
		"billing_company", 
		"billing_address_1", 
		"billing_address_2", 
		"billing_city", 
		"billing_postcode", 
		"billing_country", 
		"billing_state", 
		"billing_email", 
		"billing_phone", 
		"shipping_first_name", 
		"shipping_last_name", 
		"shipping_company", 
		"shipping_address_1", 
		"shipping_address_2", 
		"shipping_city", 
		"shipping_postcode", 
		"shipping_country", 
		"shipping_state", 
		"shipping_method_title", 
		"payment_method", 
		"payment_method_title", 
		"order_discount", 
		"cart_discount", 
		"order_tax", 
		"order_shipping", 
		"order_shipping_tax", 
		"order_total" 
    ];
	$variables_personalizadas = explode( "\n", str_replace( [ 
		"\r\n", 
		"\r" 
    ], "\n", $variables ) );

	// Variables sin getter en el pedido: se calculan como lo hacia WooCommerce con las propiedades antiguas, sin pasar por ellas.
	$tax_display_cart = get_option( 'woocommerce_tax_display_cart' );
	$sin_getter       = [
		"tax_display_cart"		=> $tax_display_cart,
		"display_totals_ex_tax"	=> 'excl' === $tax_display_cart,
		"display_cart_ex_tax"	=> 'excl' === $tax_display_cart,
		"customer_message"		=> $pedido->get_customer_note(),
		"post_status"			=> 'wc-' . $pedido->get_status(),
	];

    preg_match_all( "/%(.*?)%/", $mensaje, $busqueda );

	foreach ( array_unique( $busqueda[ 1 ] ) as $variable_original ) {
		$variable = strtolower( $variable_original ); // Las estandar, sin distinguir mayusculas

		if ( ! in_array( $variable, $apg_sms, true ) && ! in_array( $variable, $apg_sms_variables, true ) ) {
			if ( in_array( $variable_original, $variables_personalizadas, true ) ) { // Las personalizadas son metadatos del pedido: se respetan sus mayusculas
				$valor   = $pedido->get_meta( $variable_original, true );
				$mensaje = str_replace( "%" . $variable_original . "%", is_scalar( $valor ) ? (string) $valor : '', $mensaje );
			}

			continue;
		}

		$especiales = [  // Variables especiales (no éstandar y no personalizadas)
			"order_date", 
			"modified_date", 
			"shop_name", 
			"note", 
			"id", 
			"order_product",
			"order_discount", 
			"shipping_method_title", 
        ];
		
		if ( ! in_array( $variable, $especiales, true ) ) {
			if ( in_array( $variable, $apg_sms, true ) ) {
				$valor   = array_key_exists( $variable, $sin_getter ) ? $sin_getter[ $variable ] : ( is_callable( [ $pedido, 'get_' . $variable ] ) ? $pedido->{'get_' . $variable}() : '' );
				$mensaje = str_replace( "%" . $variable_original . "%", is_scalar( $valor ) ? (string) $valor : '', $mensaje ); // Variables estándar - Objeto
			} elseif ( in_array( $variable, $apg_sms_variables, true ) ) {
				// Getters del objeto pedido (compatibles con HPOS). Algunas variables no siguen el patrón get_{variable}.
				$mapa_getters	= [
					"order_total"			=> "get_total",
					"order_tax"				=> "get_total_tax",
					"order_shipping"		=> "get_shipping_total",
					"order_shipping_tax"	=> "get_shipping_tax",
					"cart_discount"			=> "get_discount_total",
				];
				if ( isset( $mapa_getters[ $variable ] ) && is_callable( [ $pedido, $mapa_getters[ $variable ] ] ) ) {
					$valor = $pedido->{ $mapa_getters[ $variable ] }(); // order_total, order_tax, etc.
				} elseif ( is_callable( [ $pedido, 'get_' . $variable ] ) ) {
					$valor = $pedido->{ 'get_' . $variable }(); // billing_*, shipping_*, order_key, payment_method...
				} else {
					$valor = '';
				}
				$mensaje = str_replace( "%" . $variable_original . "%", is_scalar( $valor ) ? (string) $valor : '', $mensaje ); // Variables estándar - Objeto
			}
		} elseif ( $variable == "order_date" || $variable == "modified_date" ) {
			// Con HPOS el pedido ya no es una entrada: las fechas se piden por su getter.
			$getter	= ( "order_date" === $variable ) ? 'get_date_created' : 'get_date_modified';
			$fecha	= $pedido->{ $getter }();
			$mensaje = str_replace( "%" . $variable_original . "%", ( $fecha instanceof WC_DateTime ) ? date_i18n( wc_date_format(), $fecha->getTimestamp() ) : '', $mensaje );
		} elseif ( $variable == "shop_name" ) {
			$mensaje = str_replace( "%" . $variable_original . "%", get_bloginfo( 'name' ), $mensaje );
		} elseif ( $variable == "note" ) {
			$mensaje = str_replace( "%" . $variable_original . "%", $nota, $mensaje );
		} elseif ( $variable == "id" ) {
			$mensaje = str_replace( "%" . $variable_original . "%", $pedido->get_order_number(), $mensaje );
		} elseif ( $variable == "order_discount" ) {
			$mensaje = str_replace( "%" . $variable_original . "%", $pedido->get_discount_total(), $mensaje );
		} elseif ( $variable == "shipping_method_title" ) {
			$mensaje = str_replace( "%" . $variable_original . "%", $pedido->get_shipping_method(), $mensaje );
		} elseif ( $variable == "order_product" ) {
			$nombre		= ''; // Pedido sin lineas: nada que nombrar
			$productos	= $pedido->get_items();
			if ( $productos && ( ! isset( $apg_sms_settings[ 'productos' ] ) || '1' !== (string) $apg_sms_settings[ 'productos' ] ) ) {
				$nombre = $productos[ key( $productos ) ][ 'name' ];
				if ( mb_strlen( $nombre ) > 10 ) { // Por caracteres: cortar por bytes parte las letras con tilde
					$nombre = mb_substr( $nombre, 0, 10 ) . "...";
				}
				if ( count( $productos ) > 1 ) {
					$nombre .= " (+" .  ( count( $productos ) - 1 ) .")";
				}
			} elseif ( $productos ) {
				foreach ( $productos as $producto ) {
					$nombre .= $producto[ 'quantity' ] . " x " . $producto[ 'name' ] . "\r\n";
				}
			}
			$mensaje = str_replace( "%" . $variable_original . "%", $nombre, $mensaje );
		}
	}
	
	return $mensaje;
}

/**
 * Devuelve el prefijo telefonico internacional del pais.
 *
 * @param string $pais Codigo de pais ISO2.
 * @return string Prefijo telefonico.
 */
function apg_sms_dame_prefijo_pais( $pais = '' ) {
	$paises = [ 
		'AC' => '247', 
		'AD' => '376', 
		'AE' => '971', 
		'AF' => '93', 
		'AG' => '1268', 
		'AI' => '1264', 
		'AL' => '355', 
		'AM' => '374', 
		'AO' => '244', 
		'AQ' => '672', 
		'AR' => '54', 
		'AS' => '1684', 
		'AT' => '43', 
		'AU' => '61', 
		'AW' => '297', 
		'AX' => '358', 
		'AZ' => '994', 
		'BA' => '387', 
		'BB' => '1246', 
		'BD' => '880', 
		'BE' => '32', 
		'BF' => '226', 
		'BG' => '359', 
		'BH' => '973', 
		'BI' => '257', 
		'BJ' => '229', 
		'BL' => '590', 
		'BM' => '1441', 
		'BN' => '673', 
		'BO' => '591', 
		'BQ' => '599', 
		'BR' => '55', 
		'BS' => '1242', 
		'BT' => '975', 
		'BW' => '267', 
		'BY' => '375', 
		'BZ' => '501', 
		'CA' => '1', 
		'CC' => '61', 
		'CD' => '243', 
		'CF' => '236', 
		'CG' => '242', 
		'CH' => '41', 
		'CI' => '225', 
		'CK' => '682', 
		'CL' => '56', 
		'CM' => '237', 
		'CN' => '86', 
		'CO' => '57', 
		'CR' => '506', 
		'CU' => '53', 
		'CV' => '238', 
		'CW' => '599', 
		'CX' => '61', 
		'CY' => '357', 
		'CZ' => '420', 
		'DE' => '49', 
		'DJ' => '253', 
		'DK' => '45', 
		'DM' => '1767', 
		'DO' => '1809',
		'DZ' => '213', 
		'EC' => '593', 
		'EE' => '372', 
		'EG' => '20', 
		'EH' => '212', 
		'ER' => '291', 
		'ES' => '34', 
		'ET' => '251', 
		'EU' => '388', 
		'FI' => '358', 
		'FJ' => '679', 
		'FK' => '500', 
		'FM' => '691', 
		'FO' => '298', 
		'FR' => '33', 
		'GA' => '241', 
		'GB' => '44', 
		'GD' => '1473', 
		'GE' => '995', 
		'GF' => '594', 
		'GG' => '44', 
		'GH' => '233', 
		'GI' => '350', 
		'GL' => '299', 
		'GM' => '220', 
		'GN' => '224', 
		'GP' => '590', 
		'GQ' => '240', 
		'GR' => '30', 
		'GT' => '502', 
		'GU' => '1671', 
		'GW' => '245', 
		'GY' => '592', 
		'HK' => '852', 
		'HN' => '504', 
		'HR' => '385', 
		'HT' => '509', 
		'HU' => '36', 
		'ID' => '62', 
		'IE' => '353', 
		'IL' => '972', 
		'IM' => '44', 
		'IN' => '91', 
		'IO' => '246', 
		'IQ' => '964', 
		'IR' => '98', 
		'IS' => '354', 
		'IT' => '39', 
		'JE' => '44', 
		'JM' => '1876', 
		'JO' => '962', 
		'JP' => '81', 
		'KE' => '254', 
		'KG' => '996', 
		'KH' => '855', 
		'KI' => '686', 
		'KM' => '269', 
		'KN' => '1869', 
		'KP' => '850', 
		'KR' => '82', 
		'KW' => '965', 
		'KY' => '1345', 
		'KZ' => '7', 
		'LA' => '856', 
		'LB' => '961', 
		'LC' => '1758', 
		'LI' => '423', 
		'LK' => '94', 
		'LR' => '231', 
		'LS' => '266', 
		'LT' => '370', 
		'LU' => '352', 
		'LV' => '371', 
		'LY' => '218', 
		'MA' => '212', 
		'MC' => '377', 
		'MD' => '373', 
		'ME' => '382', 
		'MF' => '590', 
		'MG' => '261', 
		'MH' => '692', 
		'MK' => '389', 
		'ML' => '223', 
		'MM' => '95', 
		'MN' => '976', 
		'MO' => '853', 
		'MP' => '1670', 
		'MQ' => '596', 
		'MR' => '222', 
		'MS' => '1664', 
		'MT' => '356', 
		'MU' => '230', 
		'MV' => '960', 
		'MW' => '265', 
		'MX' => '52', 
		'MY' => '60', 
		'MZ' => '258', 
		'NA' => '264', 
		'NC' => '687', 
		'NE' => '227', 
		'NF' => '672', 
		'NG' => '234', 
		'NI' => '505', 
		'NL' => '31', 
		'NO' => '47', 
		'NP' => '977', 
		'NR' => '674', 
		'NU' => '683', 
		'NZ' => '64', 
		'OM' => '968', 
		'PA' => '507', 
		'PE' => '51', 
		'PF' => '689', 
		'PG' => '675', 
		'PH' => '63', 
		'PK' => '92', 
		'PL' => '48', 
		'PM' => '508', 
		'PR' => '1787',
		'PS' => '970', 
		'PT' => '351', 
		'PW' => '680', 
		'PY' => '595', 
		'QA' => '974', 
		'QN' => '374', 
		'QS' => '252', 
		'QY' => '90', 
		'RE' => '262', 
		'RO' => '40', 
		'RS' => '381', 
		'RU' => '7', 
		'RW' => '250', 
		'SA' => '966', 
		'SB' => '677', 
		'SC' => '248', 
		'SD' => '249', 
		'SE' => '46', 
		'SG' => '65', 
		'SH' => '290', 
		'SI' => '386', 
		'SJ' => '47', 
		'SK' => '421', 
		'SL' => '232', 
		'SM' => '378', 
		'SN' => '221', 
		'SO' => '252', 
		'SR' => '597', 
		'SS' => '211', 
		'ST' => '239', 
		'SV' => '503', 
		'SX' => '1721', 
		'SY' => '963', 
		'SZ' => '268', 
		'TA' => '290', 
		'TC' => '1649', 
		'TD' => '235', 
		'TG' => '228', 
		'TH' => '66', 
		'TJ' => '992', 
		'TK' => '690', 
		'TL' => '670', 
		'TM' => '993', 
		'TN' => '216', 
		'TO' => '676', 
		'TR' => '90', 
		'TT' => '1868', 
		'TV' => '688', 
		'TW' => '886', 
		'TZ' => '255', 
		'UA' => '380', 
		'UG' => '256', 
		'UK' => '44', 
		'US' => '1', 
		'UY' => '598', 
		'UZ' => '998', 
		'VA' => '379',
		'VC' => '1784', 
		'VE' => '58', 
		'VG' => '1284', 
		'VI' => '1340', 
		'VN' => '84', 
		'VU' => '678', 
		'WF' => '681', 
		'WS' => '685', 
		'XC' => '991', 
		'XD' => '888', 
		'XG' => '881', 
		'XL' => '883', 
		'XN' => '870',
		'XP' => '878', 
		'XR' => '979', 
		'XS' => '808', 
		'XT' => '800', 
		'XV' => '882', 
		'YE' => '967', 
		'YT' => '262', 
		'ZA' => '27', 
		'ZM' => '260', 
		'ZW' => '263' 
    ];

	return ( '' === $pais ) ? '' : ( isset( $paises[ $pais ] ) ? $paises[ $pais ] : '' );
}
