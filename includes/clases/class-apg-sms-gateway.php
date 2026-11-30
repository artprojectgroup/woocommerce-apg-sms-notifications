<?php
/**
 * Contrato publico de pasarela: lo que tiene que cumplir cualquier pasarela de SMS, WhatsApp o
 * Telegram para que el plugin la ofrezca en los ajustes y le entregue los mensajes.
 *
 * Una pasarela se registra con el filtro apg_sms_gateways (identificador => nombre de la clase o
 * instancia) y declara sus campos con get_fields(): el plugin los pinta, los valida por lista blanca
 * al guardar y se los pasa ya guardados a send(). send() devuelve true o un WP_Error con uno de los
 * codigos normalizados de abajo, de forma que el informe de depuracion, el registro de WooCommerce y
 * el reenvio por SMS cuando falla WhatsApp funcionan igual para todas.
 *
 * Los nombres van en ingles porque es una API para terceros, igual que los filtros apg_sms_*.
 * La pasarela de ejemplo documentada esta en ejemplos/apg-sms-pasarela-de-ejemplo.php.
 *
 * @package WC_APG_SMS_Notifications
 */

// Igual no deberias poder abrirme.
defined( 'ABSPATH' ) || exit;

/**
 * Clase base de todas las pasarelas.
 */
abstract class APG_SMS_Gateway {

	/** Faltan credenciales o un ajuste obligatorio: no se ha llegado a llamar a la pasarela. */
	const ERROR_CONFIG = 'apg_sms_config';

	/** No hubo respuesta: DNS, conexion, tiempo de espera, certificado. */
	const ERROR_HTTP = 'apg_sms_http';

	/** La pasarela rechaza las credenciales (HTTP 401/403 o su equivalente en el cuerpo). */
	const ERROR_AUTH = 'apg_sms_auth';

	/** La pasarela ha recibido el mensaje y lo rechaza: numero no valido, sin saldo, plantilla no aprobada. */
	const ERROR_REJECTED = 'apg_sms_rejected';

	/** La pasarela ha fallado por su lado (HTTP 5xx). */
	const ERROR_SERVER = 'apg_sms_server';

	/**
	 * Identificador unico: minusculas, numeros y guion bajo. Es la clave con la que se guarda en los
	 * ajustes, asi que no debe cambiar nunca una vez publicada.
	 *
	 * @return string
	 */
	abstract public function get_id();

	/**
	 * Nombre comercial que se muestra en el selector.
	 *
	 * @return string
	 */
	abstract public function get_name();

	/**
	 * Envia un mensaje.
	 *
	 * @param string              $recipient Destinatario ya formateado segun get_phone_format() (o
	 *                                       el chat de Telegram en las pasarelas de ese canal).
	 * @param string              $message   Texto del mensaje, con las variables ya sustituidas.
	 * @param array<string,mixed> $settings  Ajustes del plugin, con los campos de get_fields() incluidos.
	 * @param array<string,mixed> $context   Datos del envio: 'order' (WC_Order|null), 'message_key'
	 *                                       (mensaje_recibido, mensaje_pedido, un estado personalizado...),
	 *                                       'owner' (bool) y, en las pasarelas con plantillas, 'template'
	 *                                       => [ 'name', 'language', 'parameters' => string[] ].
	 * @return true|WP_Error True si la pasarela ha aceptado el mensaje; WP_Error con un codigo ERROR_*.
	 */
	abstract public function send( $recipient, $message, $settings, $context = [] );

	/**
	 * Canal de la pasarela: 'sms', 'whatsapp' o 'telegram'. Decide en que selector aparece.
	 *
	 * @return string
	 */
	public function get_channel() {
		return 'sms';
	}

	/**
	 * Campos de configuracion. La clave es la que se guarda en los ajustes, asi que conviene que
	 * acabe en el identificador de la pasarela para no chocar con otras (usuario_mipasarela).
	 *
	 * Cada campo: 'label' (obligatorio), 'type' (text, password, select o checkbox; text por defecto),
	 * 'options' (valor => etiqueta, solo en select: es tambien la lista blanca al guardar) y
	 * 'description' (ayuda del campo).
	 *
	 * @return array<string,array<string,mixed>>
	 */
	public function get_fields() {
		return [];
	}

	/**
	 * Formato en que la pasarela quiere el numero:
	 * - 'e164':          +34600000000
	 * - 'international': 34600000000 (el de casi todas las pasarelas antiguas)
	 * - 'zeros':         0034600000000
	 *
	 * @return string
	 */
	public function get_phone_format() {
		return 'international';
	}

	/**
	 * Si la pasarela envia plantillas aprobadas en lugar de texto libre (WhatsApp Business). Cuando
	 * es true, cada mensaje tiene en los ajustes su plantilla, su idioma y sus parametros posicionales,
	 * y send() los recibe en $context['template'].
	 *
	 * @return bool
	 */
	public function uses_templates() {
		return false;
	}

	/**
	 * Comprueba que estan rellenos los campos indicados.
	 *
	 * @param array<string,mixed> $settings Ajustes.
	 * @param array<int,string>   $keys     Claves obligatorias.
	 * @return true|WP_Error
	 */
	protected function require_settings( $settings, $keys ) {
		$faltan = [];
		foreach ( $keys as $key ) {
			if ( ! isset( $settings[ $key ] ) || '' === trim( (string) $settings[ $key ] ) ) {
				$faltan[] = $key;
			}
		}

		if ( $faltan ) {
			return $this->error( self::ERROR_CONFIG, __( 'The gateway is not configured: some required settings are empty.', 'woocommerce-apg-sms-notifications' ), [ 'missing' => $faltan ] );
		}

		return true;
	}

	/**
	 * Hace la peticion HTTP y normaliza los fallos que no dependen de la pasarela: sin respuesta,
	 * credenciales rechazadas y error del servidor. Lo demas lo interpreta cada pasarela.
	 *
	 * @param string              $url    Direccion.
	 * @param array<string,mixed> $args   Argumentos de wp_remote_request().
	 * @return array<string,mixed>|WP_Error Respuesta de WordPress o error normalizado.
	 */
	protected function request( $url, $args = [] ) {
		$args      = wp_parse_args( $args, [ 'method' => 'POST', 'timeout' => 20 ] );
		$respuesta = wp_remote_request( $url, $args );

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

		return $respuesta;
	}

	/**
	 * Crea un error normalizado. Lleva siempre la pasarela y, si la hay, la respuesta HTTP.
	 *
	 * @param string              $code    Uno de los ERROR_*.
	 * @param string              $message Texto legible.
	 * @param array<string,mixed> $data    Datos adicionales ('status', 'response'...).
	 * @return WP_Error
	 */
	protected function error( $code, $message, $data = [] ) {
		return new WP_Error( $code, $message, array_merge( [ 'gateway' => $this->get_id() ], (array) $data ) );
	}

	/**
	 * Datos de una respuesta HTTP para adjuntarlos a un error.
	 *
	 * @param array<string,mixed> $respuesta Respuesta de WordPress.
	 * @return array<string,mixed>
	 */
	protected function response_data( $respuesta ) {
		return [
			'status'   => (int) wp_remote_retrieve_response_code( $respuesta ),
			'response' => wp_remote_retrieve_body( $respuesta ),
		];
	}

	/**
	 * Texto plano: los mensajes guardados llevan entidades HTML (&amp;, &#039;) que no deben llegar
	 * al telefono del cliente.
	 *
	 * @param string $message Mensaje.
	 * @return string
	 */
	protected function plain_text( $message ) {
		return html_entity_decode( (string) $message, ENT_QUOTES, 'UTF-8' );
	}
}
