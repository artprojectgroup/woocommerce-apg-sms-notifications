<?php
/**
 * Twilio, migrada al contrato APG_SMS_Gateway. Mismas claves de ajuste que antes
 * (clave_twilio, identificador_twilio, telefono_twilio).
 *
 * @package WC_APG_SMS_Notifications
 */

// Igual no deberias poder abrirme.
defined( 'ABSPATH' ) || exit;

/**
 * Pasarela Twilio (API REST de mensajes).
 */
class APG_SMS_Gateway_Twilio extends APG_SMS_Gateway {

	/**
	 * {@inheritDoc}
	 */
	public function get_id() {
		return 'twilio';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_name() {
		return 'Twilio';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields() {
		return [
			'clave_twilio'         => [
				'label' => __( 'account Sid', 'woocommerce-apg-sms-notifications' ),
			],
			'identificador_twilio' => [
				'label' => __( 'authentication Token', 'woocommerce-apg-sms-notifications' ),
				'type'  => 'password',
			],
			'telefono_twilio'      => [
				'label' => __( 'mobile number', 'woocommerce-apg-sms-notifications' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_phone_format() {
		return 'e164';
	}

	/**
	 * {@inheritDoc}
	 */
	public function send( $recipient, $message, $settings, $context = [] ) {
		$configurada = $this->require_settings( $settings, [ 'clave_twilio', 'identificador_twilio', 'telefono_twilio' ] );
		if ( is_wp_error( $configurada ) ) {
			return $configurada;
		}

		$respuesta = $this->request(
			'https://api.twilio.com/2010-04-01/Accounts/' . rawurlencode( $settings['clave_twilio'] ) . '/Messages.json',
			[
				'headers' => [
					'Accept-Charset' => 'utf-8',
					// En la cabecera y no en la URL: asi el token no acaba en registros de acceso.
					'Authorization'  => 'Basic ' . base64_encode( $settings['clave_twilio'] . ':' . $settings['identificador_twilio'] ), // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- Autenticacion HTTP basica.
				],
				'body'    => [
					'To'   => $recipient,
					'From' => $settings['telefono_twilio'],
					'Body' => $this->plain_text( $message ),
				],
			]
		);
		if ( is_wp_error( $respuesta ) ) {
			return $respuesta;
		}

		// 201 Created si lo acepta; 400 con {"code":21211,"message":"..."} si lo rechaza.
		if ( 201 !== (int) wp_remote_retrieve_response_code( $respuesta ) ) {
			$cuerpo = json_decode( wp_remote_retrieve_body( $respuesta ), true );
			$texto  = ( is_array( $cuerpo ) && ! empty( $cuerpo['message'] ) ) ? (string) $cuerpo['message'] : __( 'The gateway did not accept the message.', 'woocommerce-apg-sms-notifications' );

			return $this->error( self::ERROR_REJECTED, $texto, $this->response_data( $respuesta ) );
		}

		return true;
	}
}
