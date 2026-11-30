<?php
/**
 * Telegram (Bot API).
 *
 * Un bot de Telegram no puede escribir a un numero de telefono: solo a un chat que antes le haya
 * hablado. Por eso el destinatario no es el telefono sino el identificador del chat: el del dueno
 * de la tienda (se pone en los ajustes) o el del cliente que se apunta desde su pedido con el enlace
 * t.me/<bot>?start=<codigo> (lo recoge el webhook de includes/admin/telegram.php).
 *
 * @package WC_APG_SMS_Notifications
 */

// Igual no deberias poder abrirme.
defined( 'ABSPATH' ) || exit;

/**
 * Pasarela Telegram.
 */
class APG_SMS_Gateway_Telegram extends APG_SMS_Gateway {

	/**
	 * {@inheritDoc}
	 */
	public function get_id() {
		return 'telegram';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_name() {
		return 'Telegram Bot API';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_channel() {
		return 'telegram';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields() {
		return [
			'token_telegram' => [
				'label'       => __( 'bot token', 'woocommerce-apg-sms-notifications' ),
				'type'        => 'password',
				'description' => __( 'The token @BotFather gives you when you create the bot.', 'woocommerce-apg-sms-notifications' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public function send( $recipient, $message, $settings, $context = [] ) {
		$configurada = $this->require_settings( $settings, [ 'token_telegram' ] );
		if ( is_wp_error( $configurada ) ) {
			return $configurada;
		}
		if ( ! preg_match( '/^-?\d+$/', (string) $recipient ) ) {
			return $this->error( self::ERROR_CONFIG, __( 'The Telegram chat ID is not valid.', 'woocommerce-apg-sms-notifications' ) );
		}

		// Texto plano, sin parse_mode: un nombre de producto con * o _ romperia el formato.
		$resultado = $this->call(
			$settings['token_telegram'],
			'sendMessage',
			[
				'chat_id' => (string) $recipient,
				'text'    => $this->plain_text( $message ),
			]
		);

		return is_wp_error( $resultado ) ? $resultado : true; // El contrato pide true, no el mensaje creado
	}

	/**
	 * Llama a un metodo de la Bot API.
	 *
	 * @param string              $token  Token del bot.
	 * @param string              $metodo Metodo (sendMessage, setWebhook, getMe...).
	 * @param array<string,mixed> $datos  Parametros.
	 * @return true|array<string,mixed>|WP_Error True (o el campo result si es un array) o error normalizado.
	 */
	public function call( $token, $metodo, $datos = [] ) {
		if ( ! preg_match( '/^\d+:[A-Za-z0-9_-]+$/', (string) $token ) ) {
			return $this->error( self::ERROR_CONFIG, __( 'The Telegram bot token is not valid.', 'woocommerce-apg-sms-notifications' ) );
		}

		$respuesta = wp_remote_post(
			'https://api.telegram.org/bot' . $token . '/' . $metodo,
			[
				'timeout' => 20,
				'headers' => [ 'Content-Type' => 'application/json' ],
				'body'    => wp_json_encode( $datos ),
			]
		);
		if ( is_wp_error( $respuesta ) ) {
			return $this->error( self::ERROR_HTTP, $respuesta->get_error_message() );
		}

		$codigo = (int) wp_remote_retrieve_response_code( $respuesta );
		$cuerpo = json_decode( wp_remote_retrieve_body( $respuesta ), true );
		if ( is_array( $cuerpo ) && ! empty( $cuerpo['ok'] ) ) {
			return ( isset( $cuerpo['result'] ) && is_array( $cuerpo['result'] ) ) ? $cuerpo['result'] : true;
		}

		$texto = ( is_array( $cuerpo ) && ! empty( $cuerpo['description'] ) ) ? (string) $cuerpo['description'] : __( 'The gateway did not accept the message.', 'woocommerce-apg-sms-notifications' );
		// 401/404: token incorrecto. 403 en Telegram no es de credenciales: el usuario ha bloqueado el bot.
		if ( 401 === $codigo || 404 === $codigo ) {
			$tipo = self::ERROR_AUTH;
		} elseif ( $codigo >= 500 ) {
			$tipo = self::ERROR_SERVER;
		} else {
			$tipo = self::ERROR_REJECTED;
		}

		return $this->error( $tipo, $texto, $this->response_data( $respuesta ) );
	}
}
