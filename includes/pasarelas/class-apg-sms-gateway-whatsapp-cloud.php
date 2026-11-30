<?php
/**
 * WhatsApp Business Cloud API (Meta).
 *
 * Fuera de las 24 horas siguientes a un mensaje del cliente, WhatsApp solo deja escribirle con
 * plantillas aprobadas en el administrador de WhatsApp Business, y el texto variable va en
 * parametros posicionales ({{1}}, {{2}}...). Por eso esta pasarela no envia el texto del SMS: cada
 * mensaje tiene en los ajustes su plantilla, su idioma y una linea por parametro, que el plugin
 * resuelve con las mismas variables (%id%, %billing_first_name%...) y entrega en $context['template'].
 * Las plantillas de avisos de pedido son de la categoria «utilidad».
 *
 * @package WC_APG_SMS_Notifications
 */

// Igual no deberias poder abrirme.
defined( 'ABSPATH' ) || exit;

/**
 * Pasarela WhatsApp Business Cloud API.
 */
class APG_SMS_Gateway_WhatsApp_Cloud extends APG_SMS_Gateway {

	/**
	 * Version de la Graph API. Meta retira cada version unos dos anos despues de publicarla: el
	 * filtro apg_sms_whatsapp_api_version permite adelantarse sin esperar a una version del plugin.
	 */
	const API_VERSION = 'v26.0';

	/**
	 * {@inheritDoc}
	 */
	public function get_id() {
		return 'whatsapp_cloud';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_name() {
		return 'WhatsApp Business Cloud API (Meta)';
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_channel() {
		return 'whatsapp';
	}

	/**
	 * {@inheritDoc}
	 */
	public function uses_templates() {
		return true;
	}

	/**
	 * {@inheritDoc}
	 */
	public function get_fields() {
		return [
			'telefono_id_whatsapp_cloud' => [
				'label'       => __( 'phone number ID', 'woocommerce-apg-sms-notifications' ),
				'description' => __( 'The Phone number ID shown in WhatsApp Manager, not the phone number itself.', 'woocommerce-apg-sms-notifications' ),
			],
			'token_whatsapp_cloud'       => [
				'label'       => __( 'access token', 'woocommerce-apg-sms-notifications' ),
				'type'        => 'password',
				'description' => __( 'A permanent System User access token with the whatsapp_business_messaging permission.', 'woocommerce-apg-sms-notifications' ),
			],
		];
	}

	/**
	 * {@inheritDoc}
	 */
	public function send( $recipient, $message, $settings, $context = [] ) {
		$configurada = $this->require_settings( $settings, [ 'telefono_id_whatsapp_cloud', 'token_whatsapp_cloud' ] );
		if ( is_wp_error( $configurada ) ) {
			return $configurada;
		}

		$plantilla = isset( $context['template'] ) && is_array( $context['template'] ) ? $context['template'] : [];
		if ( empty( $plantilla['name'] ) || empty( $plantilla['language'] ) ) {
			return $this->error( self::ERROR_CONFIG, __( 'This message has no WhatsApp template assigned.', 'woocommerce-apg-sms-notifications' ) );
		}

		$cuerpo = [
			'messaging_product' => 'whatsapp',
			'recipient_type'    => 'individual',
			'to'                => $recipient,
			'type'              => 'template',
			'template'          => [
				'name'     => $plantilla['name'],
				'language' => [ 'code' => $plantilla['language'] ],
			],
		];

		$parametros = [];
		foreach ( (array) ( isset( $plantilla['parameters'] ) ? $plantilla['parameters'] : [] ) as $parametro ) {
			$parametros[] = [
				'type' => 'text',
				'text' => $this->parameter( $parametro ),
			];
		}
		if ( $parametros ) {
			$cuerpo['template']['components'] = [
				[
					'type'       => 'body',
					'parameters' => $parametros,
				],
			];
		}

		$version = (string) apply_filters( 'apg_sms_whatsapp_api_version', self::API_VERSION );
		if ( ! preg_match( '/^v\d+\.\d+$/', $version ) ) {
			$version = self::API_VERSION;
		}

		$respuesta = $this->request(
			'https://graph.facebook.com/' . $version . '/' . rawurlencode( $settings['telefono_id_whatsapp_cloud'] ) . '/messages',
			[
				'headers' => [
					'Authorization' => 'Bearer ' . $settings['token_whatsapp_cloud'],
					'Content-Type'  => 'application/json',
				],
				'body'    => wp_json_encode( $cuerpo ),
			]
		);
		if ( is_wp_error( $respuesta ) ) {
			return $respuesta;
		}

		// 200 con {"messages":[{"id":"wamid..."}]} si lo acepta; {"error":{"message","code"}} si no.
		$datos = json_decode( wp_remote_retrieve_body( $respuesta ), true );
		if ( 200 !== (int) wp_remote_retrieve_response_code( $respuesta ) || empty( $datos['messages'][0]['id'] ) ) {
			$texto = ( is_array( $datos ) && ! empty( $datos['error']['message'] ) ) ? (string) $datos['error']['message'] : __( 'The gateway did not accept the message.', 'woocommerce-apg-sms-notifications' );
			$tipo  = ( is_array( $datos ) && isset( $datos['error']['code'] ) && 190 === (int) $datos['error']['code'] ) ? self::ERROR_AUTH : self::ERROR_REJECTED; // 190: token caducado o revocado.

			return $this->error( $tipo, $texto, $this->response_data( $respuesta ) );
		}

		return true;
	}

	/**
	 * Adapta un parametro a lo que admite WhatsApp: sin saltos de linea ni tabuladores, sin mas de
	 * cuatro espacios seguidos y nunca vacio (la API rechaza la plantilla entera si lo esta).
	 *
	 * @param string $parametro Valor ya resuelto.
	 * @return string
	 */
	private function parameter( $parametro ) {
		$texto = $this->plain_text( $parametro );
		$texto = trim( (string) preg_replace( '/\s+/u', ' ', $texto ) ); // Con UTF-8 no válido devuelve null

		return ( '' === $texto ) ? '-' : $texto;
	}
}
