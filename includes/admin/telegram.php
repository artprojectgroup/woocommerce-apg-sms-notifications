<?php
/**
 * Telegram: alta de clientes por el bot.
 *
 * Un bot solo puede escribir a quien le haya hablado antes. En la pagina de pedido recibido y en el
 * pedido de Mi cuenta se muestra el enlace t.me/<bot>?start=<codigo>; al pulsar «Iniciar», Telegram
 * manda «/start <codigo>» al webhook de este sitio, que guarda el chat en el pedido (y en el cliente,
 * para sus pedidos siguientes). El codigo es el numero del pedido firmado con HMAC: no se puede
 * apuntar a un pedido ajeno cambiando el numero, y un pedido ya apuntado no cambia de chat.
 *
 * Telegram solo admite un webhook por bot, asi que el alta de clientes es de cada tienda con su bot.
 *
 * @package WC_APG_SMS_Notifications
 */

// Igual no deberias poder abrirme.
defined( 'ABSPATH' ) || exit;

/**
 * Estado del bot en este sitio: usuario del bot, si el webhook esta conectado y el secreto.
 *
 * @return array<string,mixed>
 */
function apg_sms_estado_telegram() {
	$estado = get_option( 'apg_sms_telegram', [] );

	return wp_parse_args( is_array( $estado ) ? $estado : [], [ 'bot' => '', 'webhook' => false, 'secreto' => '' ] );
}

/**
 * Conecta el webhook cada vez que se guardan los ajustes.
 *
 * Va en pre_update_option y no en update_option porque esta ultima no se dispara si el valor no
 * cambia: guardar otra vez sin tocar nada no reconectaria el bot.
 *
 * @param mixed $ajustes Ajustes nuevos.
 * @return mixed Los mismos ajustes, sin tocar.
 */
function apg_sms_conecta_telegram_al_guardar( $ajustes ) {
	$red = is_multisite() ? get_site_option( 'apg_sms_settings_red' ) : false;
	if ( is_array( $red ) && $red && ( ! is_array( $ajustes ) || ! $ajustes || ! empty( $ajustes['red'] ) ) ) { // Los que de verdad usara el sitio
		apg_sms_conecta_telegram( [] ); // Hereda de la red: el alta de clientes es de cada tienda con su bot.
	} else {
		apg_sms_conecta_telegram( $ajustes );
	}

	return $ajustes;
}
add_filter( 'pre_update_option_apg_sms_settings', 'apg_sms_conecta_telegram_al_guardar', 20 ); // También en el primer guardado: update_option() lo aplica antes de pasar a add_option()

/**
 * Conecta o desconecta el webhook segun los ajustes.
 *
 * @param mixed $ajustes Ajustes que usara el sitio.
 * @return void
 */
function apg_sms_conecta_telegram( $ajustes ) {
	$pasarela = APG_SMS_Gateways::get( 'telegram' );
	if ( ! $pasarela instanceof APG_SMS_Gateway_Telegram || ! is_array( $ajustes ) ) { // call() es de esta clase: un tercero puede haber registrado otra con el mismo identificador
		return;
	}

	$estado = apg_sms_estado_telegram();
	$token  = isset( $ajustes['token_telegram'] ) ? (string) $ajustes['token_telegram'] : '';
	$activo = ! empty( $ajustes['telegram'] ) && ! empty( $ajustes['clientes_telegram'] ) && '' !== $token;

	if ( ! $activo ) {
		if ( $estado['webhook'] ) { // Ya no hay alta de clientes: se suelta el webhook.
			if ( '' !== $token ) {
				$pasarela->call( $token, 'deleteWebhook' );
			}
			$estado['webhook'] = false;
			update_option( 'apg_sms_telegram', $estado, false );
		}

		return;
	}

	$bot = $pasarela->call( $token, 'getMe' );
	if ( is_wp_error( $bot ) || empty( $bot['username'] ) ) {
		$estado['webhook'] = false;
		update_option( 'apg_sms_telegram', $estado, false );
		add_settings_error( 'apg_sms_settings', 'apg_sms_telegram', is_wp_error( $bot ) ? 'Telegram: ' . esc_html( $bot->get_error_message() ) : __( 'Telegram: the bot token is not valid.', 'woocommerce-apg-sms-notifications' ) );

		return;
	}

	if ( '' === $estado['secreto'] ) {
		$estado['secreto'] = wp_generate_password( 48, false ); // Solo letras y numeros: lo que admite Telegram
	}
	$estado['bot'] = sanitize_user( $bot['username'], true );

	$webhook = $pasarela->call(
		$token,
		'setWebhook',
		[
			'url'             => rest_url( 'apg-sms/v1/telegram' ),
			'secret_token'    => $estado['secreto'],
			'allowed_updates' => [ 'message' ],
		]
	);
	$estado['webhook'] = ! is_wp_error( $webhook );
	update_option( 'apg_sms_telegram', $estado, false );

	if ( is_wp_error( $webhook ) ) {
		add_settings_error( 'apg_sms_settings', 'apg_sms_telegram', 'Telegram: ' . esc_html( $webhook->get_error_message() ) ); // settings_errors() pinta el mensaje sin escapar
	}
}

/**
 * Codigo del enlace de alta de un pedido: o<numero>_<firma>.
 *
 * @param int $numero_de_pedido ID del pedido.
 * @return string
 */
function apg_sms_codigo_telegram( $numero_de_pedido ) {
	$numero_de_pedido = absint( $numero_de_pedido );

	return 'o' . $numero_de_pedido . '_' . substr( hash_hmac( 'sha256', 'apg_sms_telegram|' . $numero_de_pedido, wp_salt( 'auth' ) ), 0, 20 );
}

/**
 * Chat de Telegram de un pedido: el que se vinculo al pedido o, si no, el de su cliente.
 *
 * @param WC_Order $pedido Pedido.
 * @return string Identificador del chat o cadena vacia.
 */
function apg_sms_chat_telegram_del_pedido( $pedido ) {
	if ( ! is_a( $pedido, 'WC_Order' ) ) {
		return '';
	}
	$chat = (string) $pedido->get_meta( '_apg_sms_telegram_chat', true );
	if ( '' === $chat && $pedido->get_customer_id() ) {
		$chat = (string) get_user_meta( $pedido->get_customer_id(), '_apg_sms_telegram_chat', true );
	}

	return preg_match( '/^-?\d+$/', $chat ) ? $chat : '';
}

/**
 * Registra el webhook en la API REST.
 *
 * @return void
 */
function apg_sms_ruta_telegram() {
	register_rest_route(
		'apg-sms/v1',
		'/telegram',
		[
			'methods'             => 'POST',
			'callback'            => 'apg_sms_webhook_telegram',
			'permission_callback' => 'apg_sms_permiso_telegram',
		]
	);
}
add_action( 'rest_api_init', 'apg_sms_ruta_telegram' );

/**
 * Solo Telegram conoce el secreto: lo manda en la cabecera X-Telegram-Bot-Api-Secret-Token.
 *
 * @param WP_REST_Request $peticion Peticion.
 * @return bool
 */
function apg_sms_permiso_telegram( $peticion ) {
	$estado = apg_sms_estado_telegram();
	$enviado = (string) $peticion->get_header( 'x_telegram_bot_api_secret_token' );

	return $estado['webhook'] && '' !== $estado['secreto'] && '' !== $enviado && hash_equals( $estado['secreto'], $enviado );
}

/**
 * Recibe los mensajes del bot y vincula el chat al pedido.
 *
 * Siempre contesta 200: con cualquier otro codigo Telegram repite el envio una y otra vez.
 *
 * @param WP_REST_Request $peticion Peticion.
 * @return WP_REST_Response
 */
function apg_sms_webhook_telegram( $peticion ) {
	$datos = $peticion->get_json_params();
	$texto = isset( $datos['message']['text'] ) ? (string) $datos['message']['text'] : '';
	$chat  = isset( $datos['message']['chat']['id'] ) ? (string) $datos['message']['chat']['id'] : '';

	if ( ! preg_match( '/^-?\d{1,20}$/', $chat ) || ! preg_match( '/^\/start o(\d{1,20})_([a-f0-9]{20})$/', trim( $texto ), $codigo ) ) {
		return new WP_REST_Response( [ 'ok' => true ], 200 );
	}

	$pedido = wc_get_order( absint( $codigo[1] ) );
	if ( ! $pedido || ! hash_equals( apg_sms_codigo_telegram( $codigo[1] ), 'o' . $codigo[1] . '_' . $codigo[2] ) ) {
		return new WP_REST_Response( [ 'ok' => true ], 200 );
	}

	$vinculado = apg_sms_chat_telegram_del_pedido( $pedido );
	if ( '' !== $vinculado && $vinculado !== $chat ) { // Ya apuntado a otro chat: el enlace no sirve para desviar los avisos del cliente a otro
		return new WP_REST_Response( [ 'ok' => true ], 200 );
	}
	if ( '' === $vinculado ) {
		$pedido->update_meta_data( '_apg_sms_telegram_chat', $chat );
		$pedido->save();
		if ( $pedido->get_customer_id() ) { // Sus pedidos siguientes llegan al mismo chat
			update_user_meta( $pedido->get_customer_id(), '_apg_sms_telegram_chat', $chat );
		}
	}

	$ajustes  = apg_sms_completa_ajustes( apg_sms_dame_ajustes() );
	$pasarela = APG_SMS_Gateways::get( 'telegram' );
	if ( $pasarela ) {
		// translators: %s: Order number.
		$pasarela->send( $chat, sprintf( __( 'Done. You will receive the updates of order %s here.', 'woocommerce-apg-sms-notifications' ), $pedido->get_order_number() ), $ajustes );
	}

	return new WP_REST_Response( [ 'ok' => true ], 200 );
}

/**
 * Muestra el enlace de alta en la pagina de pedido recibido y en el pedido de Mi cuenta.
 *
 * @param int $numero_de_pedido ID del pedido.
 * @return void
 */
function apg_sms_enlace_telegram( $numero_de_pedido ) {
	$ajustes = apg_sms_dame_ajustes();
	$estado  = apg_sms_estado_telegram();
	if ( empty( $ajustes['telegram'] ) || empty( $ajustes['clientes_telegram'] ) || ! $estado['webhook'] || '' === $estado['bot'] ) {
		return;
	}

	$pedido = wc_get_order( $numero_de_pedido );
	if ( ! $pedido || '' !== apg_sms_chat_telegram_del_pedido( $pedido ) ) { // Ya apuntado
		return;
	}

	$enlace = 'https://t.me/' . rawurlencode( $estado['bot'] ) . '?start=' . apg_sms_codigo_telegram( $pedido->get_id() );
	echo '<p class="apg-sms-telegram"><a href="' . esc_url( $enlace ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Get the updates of this order on Telegram', 'woocommerce-apg-sms-notifications' ) . '</a></p>';
}
add_action( 'woocommerce_thankyou', 'apg_sms_enlace_telegram', 20 );
add_action( 'woocommerce_view_order', 'apg_sms_enlace_telegram', 20 );
