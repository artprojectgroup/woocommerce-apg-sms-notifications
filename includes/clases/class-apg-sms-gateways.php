<?php
/**
 * Registro de pasarelas que cumplen el contrato APG_SMS_Gateway.
 *
 * Las del plugin se dan de alta aqui y las de terceros con el filtro apg_sms_gateways. Lo que no
 * cumple el contrato (clase inexistente, no hereda de APG_SMS_Gateway, identificador distinto de su
 * clave o con caracteres no admitidos) se descarta sin romper la pantalla de ajustes ni los envios.
 *
 * @package WC_APG_SMS_Notifications
 */

// Igual no deberias poder abrirme.
defined( 'ABSPATH' ) || exit;

/**
 * Registro de pasarelas.
 */
class APG_SMS_Gateways {

	/**
	 * Pasarelas ya instanciadas, por identificador.
	 *
	 * @var array<string,APG_SMS_Gateway>|null
	 */
	private static $pasarelas = null;

	/**
	 * Todas las pasarelas validas.
	 *
	 * @return array<string,APG_SMS_Gateway>
	 */
	public static function all() {
		if ( null !== self::$pasarelas ) {
			return self::$pasarelas;
		}

		$propias = [
			'altiria'        => 'APG_SMS_Gateway_Altiria',
			'farazsms'       => 'APG_SMS_Gateway_Farazsms',
			'twilio'         => 'APG_SMS_Gateway_Twilio',
			'whatsapp_cloud' => 'APG_SMS_Gateway_WhatsApp_Cloud',
			'telegram'       => 'APG_SMS_Gateway_Telegram',
		];

		/**
		 * Registra pasarelas de terceros.
		 *
		 * @param array<string,string|APG_SMS_Gateway> $gateways Identificador => nombre de la clase o instancia.
		 */
		$registradas = apply_filters( 'apg_sms_gateways', $propias );

		$validas = [];
		foreach ( (array) $registradas as $id => $pasarela ) {
			if ( is_string( $pasarela ) && class_exists( $pasarela ) && is_subclass_of( $pasarela, 'APG_SMS_Gateway' ) ) {
				$pasarela = new $pasarela();
			}
			if ( ! $pasarela instanceof APG_SMS_Gateway ) {
				continue;
			}
			if ( ! is_string( $id ) || $id !== $pasarela->get_id() || ! preg_match( '/^[a-z0-9_]+$/', $id ) ) {
				continue;
			}
			if ( ! in_array( $pasarela->get_channel(), [ 'sms', 'whatsapp', 'telegram' ], true ) ) {
				continue;
			}
			$validas[ $id ] = $pasarela;
		}

		self::$pasarelas = $validas;

		return self::$pasarelas;
	}

	/**
	 * Una pasarela por su identificador.
	 *
	 * @param string $id Identificador.
	 * @return APG_SMS_Gateway|null
	 */
	public static function get( $id ) {
		$todas = self::all();

		return ( is_string( $id ) && isset( $todas[ $id ] ) ) ? $todas[ $id ] : null;
	}

	/**
	 * Pasarelas de un canal.
	 *
	 * @param string $canal sms, whatsapp o telegram.
	 * @return array<string,APG_SMS_Gateway>
	 */
	public static function by_channel( $canal ) {
		return array_filter(
			self::all(),
			function ( $pasarela ) use ( $canal ) {
				return $canal === $pasarela->get_channel();
			}
		);
	}

	/**
	 * Vacia la cache: solo para pruebas o para quien registre pasarelas tarde.
	 *
	 * @return void
	 */
	public static function reset() {
		self::$pasarelas = null;
	}
}
