<?php
/**
 * Faraz SMS. Claves de ajuste: clave_farazsms, remitente_farazsms.
 *
 * @package WC_APG_SMS_Notifications
 */

// Igual no deberias poder abrirme.
defined( 'ABSPATH' ) || exit;

/**
 * Pasarela Faraz SMS (API REST).
 */
class APG_SMS_Gateway_Farazsms extends APG_SMS_Gateway {

	/**
	 * {@inheritDoc}
	 */
	public function get_id() {
		return 'farazsms';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_name() {
		return 'Faraz SMS';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_channel() {
		return 'sms';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields() {
		return [
			'clave_farazsms'     => [
				'label'       => __( 'API key', 'woocommerce-apg-sms-notifications' ),
				'type'        => 'password',
				'description' => sprintf(
					/* translators: 1: Faraz SMS website URL, 2: Faraz SMS documentation URL */
					__( 'The API key of your Faraz SMS account. Create it at %1$s. Documentation: %2$s.', 'woocommerce-apg-sms-notifications' ),
					'https://farazsms.com',
					'https://docs.farazsms.com'
				),
			],
			'remitente_farazsms' => [
				'label'       => __( 'line number', 'woocommerce-apg-sms-notifications' ),
				'description' => __( 'The sender line number of your Faraz SMS account.', 'woocommerce-apg-sms-notifications' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public function send( $recipient, $message, $settings, $context = [] ) {
		$configurada = $this->require_settings( $settings, [ 'clave_farazsms', 'remitente_farazsms' ] );
		if ( is_wp_error( $configurada ) ) {
			return $configurada;
		}

		$respuesta = wp_remote_post(
			'https://api.farazsms.com/ws/v1/sms/simple',
			[
				'timeout' => 20,
				'headers' => [
					'Api-Key'      => $settings['clave_farazsms'],
					'Content-Type' => 'application/json',
					'Accept'       => 'application/json',
				],
				'body'    => wp_json_encode(
					[
						'text'          => $this->plain_text( $message ),
						'recipients'    => [ $this->local_recipient( $recipient ) ],
						'line_number'   => $settings['remitente_farazsms'],
						'number_format' => 'english',
					]
				),
			]
		);

		if ( is_wp_error( $respuesta ) ) {
			return $this->error( self::ERROR_HTTP, $respuesta->get_error_message() );
		}

		$codigo = (int) wp_remote_retrieve_response_code( $respuesta );
		if ( 401 === $codigo || 403 === $codigo ) {
			return $this->error( self::ERROR_AUTH, __( 'The gateway rejected the credentials.', 'woocommerce-apg-sms-notifications' ), $this->response_data( $respuesta ) );
		}
		if ( $codigo >= 500 ) {
			return $this->error( self::ERROR_SERVER, __( 'The gateway failed on its side. Try again later.', 'woocommerce-apg-sms-notifications' ), $this->response_data( $respuesta ) );
		}

		// 200/201 con {"status":"success",...} si lo acepta; {"status":"error","message":"..."} si lo rechaza.
		$cuerpo = json_decode( wp_remote_retrieve_body( $respuesta ), true );
		if ( ( 200 !== $codigo && 201 !== $codigo ) || ! is_array( $cuerpo ) || empty( $cuerpo['status'] ) || 'success' !== $cuerpo['status'] ) {
			$texto = ( is_array( $cuerpo ) && ! empty( $cuerpo['message'] ) ) ? ( is_array( $cuerpo['message'] ) ? implode( ' ', $cuerpo['message'] ) : (string) $cuerpo['message'] ) : __( 'The gateway did not accept the message.', 'woocommerce-apg-sms-notifications' );

			return $this->error( self::ERROR_REJECTED, $texto, $this->response_data( $respuesta ) );
		}

		return true;
	}

	/**
	 * Faraz SMS espera el destinatario en formato local 09XXXXXXXXX.
	 *
	 * @param string $recipient Numero ya formateado por el plugin.
	 * @return string
	 */
	private function local_recipient( $recipient ) {
		$digitos = preg_replace( '/\D/', '', (string) $recipient );
		if ( 0 === strpos( $digitos, '0098' ) ) {
			$digitos = substr( $digitos, 4 );
		} elseif ( 0 === strpos( $digitos, '98' ) && strlen( $digitos ) >= 12 ) {
			$digitos = substr( $digitos, 2 );
		}
		if ( 10 === strlen( $digitos ) && '9' === $digitos[0] ) {
			$digitos = '0' . $digitos;
		}

		return $digitos;
	}
}
