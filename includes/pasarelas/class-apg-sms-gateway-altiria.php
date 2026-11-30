<?php
/**
 * Altiria, migrada al contrato APG_SMS_Gateway. Mismas claves de ajuste que antes
 * (usuario_altiria, contrasena_altiria): quien ya la tenia configurada no tiene que tocar nada.
 *
 * @package WC_APG_SMS_Notifications
 */

// Igual no deberias poder abrirme.
defined( 'ABSPATH' ) || exit;

/**
 * Pasarela Altiria (API HTTP).
 */
class APG_SMS_Gateway_Altiria extends APG_SMS_Gateway {

	/**
	 * {@inheritDoc}
	 */
	public function get_id() {
		return 'altiria';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_name() {
		return 'Altiria';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields() {
		return [
			'usuario_altiria'    => [
				'label' => __( 'username', 'woocommerce-apg-sms-notifications' ),
			],
			'contrasena_altiria' => [
				'label' => __( 'password', 'woocommerce-apg-sms-notifications' ),
				'type'  => 'password',
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public function send( $recipient, $message, $settings, $context = [] ) {
		$configurada = $this->require_settings( $settings, [ 'usuario_altiria', 'contrasena_altiria' ] );
		if ( is_wp_error( $configurada ) ) {
			return $configurada;
		}

		// Los valores se codifican antes de add_query_arg(), que no lo hace. El mensaje pasa por
		// apg_sms_codifica_el_mensaje() para que el filtro apg_sms_message_return siga actuando.
		$url = add_query_arg(
			[
				'cmd'    => 'sendsms',
				'login'  => rawurlencode( $settings['usuario_altiria'] ),
				'passwd' => rawurlencode( $settings['contrasena_altiria'] ),
				'dest'   => rawurlencode( $recipient ),
				'msg'    => apg_sms_codifica_el_mensaje( $message ),
			],
			'https://www.altiria.net/api/http'
		);

		$respuesta = $this->request( $url );
		if ( is_wp_error( $respuesta ) ) {
			return $respuesta;
		}

		// Altiria contesta en texto: "OK dest:34600000000" por destinatario o "ERROR errNum:NNN".
		$cuerpo = trim( (string) wp_remote_retrieve_body( $respuesta ) );
		if ( 0 !== strpos( $cuerpo, 'OK' ) ) {
			return $this->error( self::ERROR_REJECTED, '' !== $cuerpo ? $cuerpo : __( 'The gateway did not accept the message.', 'woocommerce-apg-sms-notifications' ), $this->response_data( $respuesta ) );
		}

		return true;
	}
}
