<?php
/**
 * API pública: enviar un mensaje suelto, fuera de los avisos de pedido, por la pasarela que el dueño
 * de la tienda tenga configurada. Pensada para otros plugins (la verificación en dos pasos, por
 * ejemplo), que así no dependen de ninguna función interna.
 *
 * Usa el mismo camino que los avisos de pedido: la normalización del número, el registro de
 * WooCommerce, la acción apg_sms_message_sent y el correo de depuración. Con 'sensitive' el texto no
 * sale en ese correo (un código de un solo uso no debe viajar por correo).
 *
 * @package WC_APG_SMS_Notifications
 */

// Igual no deberias poder abrirme.
defined( 'ABSPATH' ) || exit;

/**
 * Envía un mensaje suelto por la pasarela configurada.
 *
 * Ejemplo:
 *     $resultado = apg_sms_send( '600000000', 'Tu código es 123456', [ 'country' => 'ES', 'sensitive' => true ] );
 *     if ( is_wp_error( $resultado ) ) { ... $resultado->get_error_code() ... }
 *
 * @since 4.0.0
 *
 * @param string              $recipient Teléfono del destinatario (o identificador del chat con el canal telegram).
 * @param string              $message   Texto plano.
 * @param array<string,mixed> $args {
 *     Opcional.
 *
 *     @type string $channel   sms (por defecto), whatsapp o telegram.
 *     @type string $country   Código ISO del país para completar los números nacionales. Por defecto, el de la tienda.
 *     @type array  $template  Sólo WhatsApp: [ 'name' => ..., 'language' => ..., 'parameters' => [ ... ] ]. Obligatoria.
 *     @type string $key       Clave del mensaje para el registro y la acción apg_sms_message_sent. Por defecto 'api'.
 *     @type bool   $sensitive Si es true, el texto no aparece en el correo de depuración. Por defecto false.
 * }
 * @return true|WP_Error True si la pasarela lo acepta; WP_Error con uno de los códigos de APG_SMS_Gateway si no.
 */
function apg_sms_send( $recipient, $message, $args = [] ) {
	include_once __DIR__ . '/admin/proveedores.php';

	$args    = wp_parse_args(
		(array) $args,
		[
			'channel'   => 'sms',
			'country'   => '',
			'template'  => null,
			'key'       => 'api',
			'sensitive' => false,
		]
	);
	$canal   = sanitize_key( (string) $args['channel'] );
	$mensaje = trim( wp_strip_all_tags( (string) $message ) );
	$clave   = sanitize_key( (string) $args['key'] );
	$clave   = '' !== $clave ? $clave : 'api';

	if ( ! in_array( $canal, [ 'sms', 'whatsapp', 'telegram' ], true ) ) {
		return new WP_Error( APG_SMS_Gateway::ERROR_CONFIG, __( 'Unknown channel.', 'woocommerce-apg-sms-notifications' ) );
	}
	if ( '' === $mensaje && 'whatsapp' !== $canal ) { // WhatsApp envía la plantilla, no el texto.
		return new WP_Error( APG_SMS_Gateway::ERROR_CONFIG, __( 'The message is empty.', 'woocommerce-apg-sms-notifications' ) );
	}

	$ajustes  = apg_sms_completa_ajustes( apg_sms_dame_ajustes() );
	$contexto = [
		'order'       => null,
		'message_key' => $clave,
		'owner'       => false,
		'source'      => 'api',
		'sensitive'   => (bool) $args['sensitive'],
	];

	// La pasarela del canal.
	if ( 'sms' === $canal ) {
		$servicio = (string) $ajustes['servicio'];
	} else {
		$pasarela = empty( $ajustes[ $canal ] ) ? null : apg_sms_pasarela_del_canal( $ajustes, $canal ); // El dueño decide qué canales se usan.
		$servicio = $pasarela ? $pasarela->get_id() : '';
	}
	if ( '' === $servicio ) {
		return new WP_Error( APG_SMS_Gateway::ERROR_CONFIG, __( 'There is no gateway configured for this channel.', 'woocommerce-apg-sms-notifications' ) );
	}

	// El destinatario.
	if ( 'telegram' === $canal ) {
		$destino = trim( (string) $recipient );
		if ( ! preg_match( '/^-?\d{1,20}$/', $destino ) ) {
			return new WP_Error( APG_SMS_Gateway::ERROR_CONFIG, __( 'The Telegram chat ID is not valid.', 'woocommerce-apg-sms-notifications' ) );
		}
	} else {
		$destino = apg_sms_telefono_de_la_api( $recipient, (string) $args['country'], $servicio, $ajustes );
		if ( '' === $destino ) {
			return new WP_Error( APG_SMS_Gateway::ERROR_CONFIG, __( 'The phone number is not valid.', 'woocommerce-apg-sms-notifications' ) );
		}
	}

	// WhatsApp sólo admite plantillas aprobadas.
	if ( 'whatsapp' === $canal ) {
		$plantilla = is_array( $args['template'] ) ? $args['template'] : [];
		if ( empty( $plantilla['name'] ) || empty( $plantilla['language'] ) ) {
			return new WP_Error( APG_SMS_Gateway::ERROR_CONFIG, __( 'WhatsApp needs an approved template: pass its name and language.', 'woocommerce-apg-sms-notifications' ) );
		}
		$contexto['template'] = [
			'name'       => sanitize_text_field( (string) $plantilla['name'] ),
			'language'   => sanitize_text_field( (string) $plantilla['language'] ),
			'parameters' => array_map( 'sanitize_text_field', array_map( 'strval', array_values( (array) ( isset( $plantilla['parameters'] ) ? $plantilla['parameters'] : [] ) ) ) ),
		];
	}

	$resultado = apg_sms_envia_por( $servicio, $ajustes, $destino, $mensaje, $clave, $contexto );
	if ( null === $resultado ) { // La pasarela configurada ya no existe.
		return new WP_Error( APG_SMS_Gateway::ERROR_CONFIG, __( 'The configured gateway is not available.', 'woocommerce-apg-sms-notifications' ) );
	}

	return $resultado;
}

/**
 * Dice si un canal está listo para enviar: activado y con su pasarela elegida. No comprueba las
 * credenciales; eso lo dice el primer envío.
 *
 * @since 4.0.0
 *
 * @param string $channel sms, whatsapp o telegram.
 * @return bool
 */
function apg_sms_channel_ready( $channel = 'sms' ) {
	include_once __DIR__ . '/admin/proveedores.php';

	$ajustes = apg_sms_completa_ajustes( apg_sms_dame_ajustes() );
	if ( 'sms' === $channel ) {
		$afectadas = apg_sms_proveedores_afectados(); // Una pasarela retirada sigue guardada hasta que se cambia

		return '' !== (string) $ajustes['servicio'] && ! ( isset( $afectadas[ $ajustes['servicio'] ] ) && 'descatalogada' === $afectadas[ $ajustes['servicio'] ]['tipo'] );
	}
	if ( ! in_array( $channel, [ 'whatsapp', 'telegram' ], true ) || empty( $ajustes[ $channel ] ) ) {
		return false;
	}

	return null !== apg_sms_pasarela_del_canal( $ajustes, $channel );
}

/**
 * Prepara el teléfono de un envío de la API con el mismo ajuste de formato que los avisos de pedido.
 *
 * @param string              $telefono Número tal como llega.
 * @param string              $pais     País de pista; si no, el de la tienda.
 * @param string              $servicio Pasarela por la que va a salir.
 * @param array<string,mixed> $ajustes  Ajustes.
 * @return string Número listo para la pasarela, o cadena vacía si no es válido.
 */
function apg_sms_telefono_de_la_api( $telefono, $pais, $servicio, $ajustes ) {
	$telefono = trim( (string) $telefono );
	if ( '' === $telefono ) {
		return '';
	}
	if ( isset( $ajustes['prefijo'] ) && 'no' === $ajustes['prefijo'] ) { // Tal cual: sólo cifras, y el + si lo llevaba.
		$digitos = preg_replace( '/\D/', '', $telefono );

		return '' === $digitos ? '' : ( 0 === strpos( $telefono, '+' ) ? '+' : '' ) . $digitos;
	}

	$pais = strtoupper( preg_replace( '/[^A-Za-z]/', '', (string) $pais ) );
	if ( '' === $pais && function_exists( 'WC' ) && WC()->countries ) {
		$pais = WC()->countries->get_base_country();
	}
	$e164 = apg_sms_normaliza_e164( $telefono, $pais );

	return '' === $e164 ? '' : apg_sms_formatea_telefono( $e164, apg_sms_formato_de_telefono( $servicio ) );
}
