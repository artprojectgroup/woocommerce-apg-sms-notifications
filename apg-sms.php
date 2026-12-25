<?php
/*
Plugin Name: WC - APG SMS Notifications
Requires Plugins: woocommerce
Version: 4.0.3
Plugin URI: https://wordpress.org/plugins/woocommerce-apg-sms-notifications/
Description: Add to WooCommerce SMS notifications to your clients for order status changes. Also you can receive an SMS message when the shop get a new order and select if you want to send international SMS. The plugin add the international dial code automatically to the client phone number.
Author URI: https://artprojectgroup.es/
Author: Art Project Group
License: GNU General Public License v3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html
Requires at least: 5.0
Requires PHP: 7.4
WC requires at least: 5.6
WC tested up to: 11.3.1
Text Domain: woocommerce-apg-sms-notifications
Domain Path: /languages

@package WC_APG_SMS_Notifications
@category Core
@author Art Project Group
*/

// Igual no deberías poder abrirme
defined( 'ABSPATH' ) || exit;

// Definimos constantes
define( 'DIRECCION_apg_sms', plugin_basename( __FILE__ ) );

/**
 * Constante con la version actual del plugin.
 *
 * @var string
 */
define( 'VERSION_apg_sms', '4.0.3' );

// Funciones generales de APG
include_once __DIR__ . '/includes/admin/funciones-apg.php';

// ¿Está activo WooCommerce?
include_once ABSPATH . 'wp-admin/includes/plugin.php';
if ( is_plugin_active( 'woocommerce/woocommerce.php' ) ) { // También cuando está activado en la red
    // Añade compatibilidad con HPOS
    add_action( 'before_woocommerce_init', function () {
        if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
            \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
        }
    } );

    // Cargamos funciones necesarias
	include_once __DIR__ . '/includes/admin/funciones.php';
	include_once __DIR__ . '/includes/admin/ajustes.php';

	// Contrato de pasarelas, su registro y las pasarelas que ya lo cumplen
	include_once __DIR__ . '/includes/clases/class-apg-sms-gateway.php';
	include_once __DIR__ . '/includes/clases/class-apg-sms-gateways.php';
	include_once __DIR__ . '/includes/pasarelas/class-apg-sms-gateway-altiria.php';
	include_once __DIR__ . '/includes/pasarelas/class-apg-sms-gateway-farazsms.php';
	include_once __DIR__ . '/includes/pasarelas/class-apg-sms-gateway-twilio.php';
	include_once __DIR__ . '/includes/pasarelas/class-apg-sms-gateway-whatsapp-cloud.php';
	include_once __DIR__ . '/includes/pasarelas/class-apg-sms-gateway-telegram.php';

	// API pública: apg_sms_send() y apg_sms_channel_ready() para otros plugins
	include_once __DIR__ . '/includes/api.php';

	// Telegram: alta de clientes por el bot. Multisitio: ajustes de la red.
	include_once __DIR__ . '/includes/admin/telegram.php';
	include_once __DIR__ . '/includes/admin/multisitio.php';

	// $wpml_activo se conserva para quien la lea desde otro plugin, pero el plugin ya no la usa: con
	// Polylang valia false, porque su API de WPML se carga despues que este fichero. La deteccion
	// buena es apg_sms_hay_traductor(), que mira la API en el momento de usarla.
	// Se declaran globales porque WP-CLI carga los plugins dentro de una funcion: sin esto, un cambio
	// de estado hecho por WP-CLI (o por Action Scheduler ejecutado con WP-CLI) enviaba mensajes vacios.
	global $wpml_activo, $mensajes;
	$wpml_activo = defined( 'ICL_SITEPRESS_VERSION' ) || function_exists( 'icl_object_id' );

	/**
	 * Comprueba si estan disponibles las funciones antiguas de cadenas de WPML.
	 *
	 * icl_register_string() e icl_translate() las trae el complemento String Translation,
	 * no el nucleo de WPML. Se exigen las dos porque la rama que se elige comprobando la
	 * primera llama luego a la segunda: si una version futura quitase solo una, seria un
	 * error fatal. Sin ellas se usa la API moderna de filtros.
	 *
	 * @return bool True si se puede usar la API antigua de cadenas.
	 */
	function apg_sms_wpml_cadenas_antiguas() {
		return function_exists( 'icl_register_string' ) && function_exists( 'icl_translate' );
	}
    
    // Mensajes
    $mensajes   = [
        'propietario'   => 'mensaje_pedido',
        'pending'       => 'mensaje_pendiente',
        'failed'        => 'mensaje_fallido',
        'on-hold'       => 'mensaje_recibido',
        'processing'    => 'mensaje_procesando',
        'completed'     => 'mensaje_completado',
        'refunded'      => 'mensaje_devuelto',
        'cancelled'     => 'mensaje_cancelado',
        'nota'          => 'mensaje_nota',
    ];

	/**
	 * Registra los textos del plugin para traducirlos con WPML, Polylang o cualquier plugin que use la API de cadenas de WPML.
	 *
	 * @param array<string,mixed> $apg_sms_settings Ajustes del plugin.
	 * @return void
	 */
	function apg_registra_wpml( $apg_sms_settings ) {
		if ( ! is_array( $apg_sms_settings ) || ! apg_sms_hay_traductor() ) {
			return;
		}

		// Todos los textos: mensajes, estados personalizados, plantillas DLT y plantillas de WhatsApp.
		// Escapados como siempre, para que las traducciones ya hechas sigan valiendo.
		foreach ( apg_sms_claves_traducibles( $apg_sms_settings ) as $clave ) {
			$texto = esc_textarea( $apg_sms_settings[ $clave ] );
			if ( function_exists( 'icl_register_string' ) ) { // API de cadenas de String Translation y de Polylang
				icl_register_string( 'apg_sms', $clave, $texto );
			} else { // Versión 3.2 o superior
				do_action( 'wpml_register_single_string', 'apg_sms', $clave, $texto );
			}
		}
	}

	/**
	 * Registra las cadenas cuando cambian los textos: al guardar los ajustes del sitio o los de la
	 * red, al actualizar el plugin y al activar WPML o Polylang. Se compara una huella de los textos,
	 * así que no se registra nada en cada carga (https://wordpress.org/support/topic/wpml-registration-of-strings-on-all-page-loads/).
	 *
	 * @return void
	 */
	function apg_sms_registra_cadenas() {
		if ( wp_doing_ajax() || ! current_user_can( apg_sms_capacidad_de_ajustes() ) || ! apg_sms_hay_traductor() ) { // Sólo quien gestiona la tienda, y no en cada petición AJAX
			return;
		}
		$ajustes = apg_sms_dame_ajustes();
		if ( ! is_array( $ajustes ) ) {
			return;
		}
		$textos = array_intersect_key( $ajustes, array_flip( apg_sms_claves_traducibles( $ajustes ) ) );
		$huella = md5( (string) wp_json_encode( $textos ) );
		if ( get_option( 'apg_sms_cadenas_registradas' ) === $huella ) {
			return;
		}
		apg_registra_wpml( $ajustes );
		update_option( 'apg_sms_cadenas_registradas', $huella, true );
	}
	add_action( 'admin_init', 'apg_sms_registra_cadenas', 20 );
	

	/**
	 * Renderiza la pagina de ajustes del plugin.
	 *
	 * @return void
	 */
	function apg_sms_tab() {
		global $apg_sms_settings, $apg_sms_contexto;

		// El formulario edita los ajustes propios del sitio, aunque herede los de la red.
		$apg_sms_settings = get_option( 'apg_sms_settings' );
		$apg_sms_contexto = 'sitio';
		include __DIR__ . '/includes/admin/funciones-formulario.php';
		include __DIR__ . '/includes/formulario.php';
	}

	/**
	 * Anade el submenu del plugin en WooCommerce.
	 *
	 * @return void
	 */
	function apg_sms_admin_menu() {
		$apg_sms_pantalla = add_submenu_page( 'woocommerce', __( 'APG SMS Notifications', 'woocommerce-apg-sms-notifications' ),  __( 'SMS Notifications', 'woocommerce-apg-sms-notifications' ) , 'manage_woocommerce', 'apg_sms', 'apg_sms_tab' );

		// Ayuda contextual. Se engancha al hook que devuelve add_submenu_page() para que sólo se
		// cargue en esta pantalla y no en el resto del escritorio.
		if ( $apg_sms_pantalla ) {
			include_once plugin_dir_path( __FILE__ ) . 'includes/clases/class-apg-sms-help.php';
			add_action( 'load-' . $apg_sms_pantalla, [ 'APG_SMS_Help', 'add_tabs' ] );
		}
	}
	add_action( 'admin_menu', 'apg_sms_admin_menu', 15 );

	/**
	 * Registra el screen id del plugin para WooCommerce.
	 *
	 * @param array<int,string> $woocommerce_screen_ids Lista de screen IDs.
	 * @return array<int,string> Lista actualizada.
	 */
	function apg_sms_screen_id( $woocommerce_screen_ids ) {
		$woocommerce_screen_ids[] = 'woocommerce_page_apg_sms';

		return $woocommerce_screen_ids;
	}
	add_filter( 'woocommerce_screen_ids', 'apg_sms_screen_id' );

	/**
	 * Registra las opciones del plugin.
	 *
	 * @return void
	 */
	function apg_sms_registra_opciones() {
		global $apg_sms_settings;
	
		register_setting( 'apg_sms_settings_group', 'apg_sms_settings', [
			'type'              => 'array',
			'sanitize_callback' => 'apg_sms_update',
			'default'           => [],
		] );
		$apg_sms_settings = apg_sms_dame_ajustes();
	}
	add_action( 'admin_init', 'apg_sms_registra_opciones' );

	/**
	 * Capacidad necesaria para guardar los ajustes.
	 *
	 * La pagina se muestra a quien puede gestionar WooCommerce, pero options.php
	 * exige manage_options por defecto: sin esto, un gestor de tienda ve el
	 * formulario y recibe un error de permisos al guardarlo.
	 *
	 * @return string Capacidad requerida.
	 */
	function apg_sms_capacidad_de_ajustes() {
		return 'manage_woocommerce';
	}
	add_filter( 'option_page_capability_apg_sms_settings_group', 'apg_sms_capacidad_de_ajustes' );
	
	/**
	 * Callback de guardado para ajustes del plugin.
	 *
	 * @param array<string,mixed> $apg_sms_settings Ajustes enviados.
	 * @return array<string,mixed> Ajustes normalizados.
	 */
	function apg_sms_update( $apg_sms_settings ) {
		return apg_sms_sanea_ajustes( $apg_sms_settings ); // Nada se guarda sin validar: la pasarela y los campos de seleccion contra su lista blanca, el resto saneado segun su tipo. Las cadenas las registra apg_sms_registra_cadenas() al volver a la pantalla.
	}

	/**
	 * Procesa el envio de SMS cuando cambia el estado del pedido.
	 *
	 * @param int  $numero_de_pedido ID del pedido.
	 * @param bool $temporizador     True desde el temporizador y desde el retardo: el aviso al propietario ya salio al entrar el pedido y no se repite.
	 * @return void
	 */
	function apg_sms_procesa_estados( $numero_de_pedido, $temporizador = false ) {
		global $apg_sms_settings, $mensajes;

		$pedido = wc_get_order( $numero_de_pedido );
		if ( ! $pedido ) { // El pedido puede haberse borrado entre el evento programado y su ejecucion
			return;
		}
		$apg_sms_settings = apg_sms_completa_ajustes( $apg_sms_settings );
		$estado           = $pedido->get_status();
		$elegidos         = apg_sms_mensajes_elegidos( $apg_sms_settings );
		$todos            = in_array( 'todos', $elegidos, true );

		// Los estados de WooCommerce se eligen en «Send only these messages»; los personalizados, en su propio selector.
		if ( isset( $mensajes[ $estado ] ) ) {
			$clave_cliente = $mensajes[ $estado ];
			$al_cliente    = $todos || in_array( $clave_cliente, $elegidos, true );
		} else {
			$clave_cliente = $estado;
			$al_cliente    = in_array( $estado, (array) $apg_sms_settings['estados_personalizados'], true );
		}
		$al_propietario = ! $temporizador && in_array( $estado, [ 'on-hold', 'processing' ], true ) && '1' === (string) $apg_sms_settings['notificacion'] && ( $todos || in_array( 'mensaje_pedido', $elegidos, true ) );
		if ( ! $al_cliente && ! $al_propietario ) {
			return;
		}

		// Permitir que otros plugins impidan que se envíe el SMS
		if ( ! apply_filters( 'apg_sms_send_message', true, $pedido ) ) {
			return;
		}

		include_once __DIR__ . '/includes/admin/proveedores.php';
		$variables = esc_textarea( $apg_sms_settings['variables'] );
		$contexto  = [ 'order' => $pedido, 'variables' => $variables, 'note' => '' ];

		// Mensaje para el/los propietarios, en el idioma principal del sitio
		if ( $al_propietario ) {
			$ajustes_propietario = apg_sms_ajustes_traducidos( $apg_sms_settings, apg_sms_idioma_del_propietario() );
			$mensaje_propietario = apg_sms_procesa_variables( apg_sms_texto_del_mensaje( $ajustes_propietario, 'mensaje_pedido' ), $pedido, $variables );
			if ( '' !== trim( $mensaje_propietario ) ) { // Sin texto no se gasta saldo
				foreach ( apg_sms_telefonos_del_propietario( $pedido, $ajustes_propietario ) as $administrador ) {
					apg_sms_envia( $ajustes_propietario, $administrador, $mensaje_propietario, $estado, true, $contexto );
				}
				apg_sms_envia_telegram( $ajustes_propietario, $mensaje_propietario, $estado, true, $pedido );
			}
		}
		if ( ! $al_cliente ) {
			return;
		}

		if ( 'on-hold' === $estado ) { // Pedido en espera: temporizador y retardo
			wp_clear_scheduled_hook( 'apg_sms_ejecuta_el_temporizador' );
			if ( absint( $apg_sms_settings['temporizador'] ) > 0 ) {
				wp_schedule_single_event( time() + ( absint( $apg_sms_settings['temporizador'] ) * HOUR_IN_SECONDS ), 'apg_sms_ejecuta_el_temporizador' );
			}

			$retardo            = absint( $apg_sms_settings['retardo'] );
			$estado_del_retardo = (int) $pedido->get_meta( 'apg_sms_retardo_enviado', true ); // 0: sin programar, -1: programado, 1: ya enviado
			if ( -1 === $estado_del_retardo && ! wp_next_scheduled( 'apg_sms_ejecuta_el_retraso', [ $pedido->get_id() ] ) ) { // Programado, pero el evento se perdió: se vuelve a programar
				$estado_del_retardo = 0;
			}
			if ( $retardo > 0 && 0 === $estado_del_retardo ) {
				wp_schedule_single_event( time() + ( $retardo * MINUTE_IN_SECONDS ), 'apg_sms_ejecuta_el_retraso', [ $pedido->get_id() ] );
				$pedido->update_meta_data( 'apg_sms_retardo_enviado', -1 );
				$pedido->save();

				return;
			}
			if ( $retardo > 0 && -1 === $estado_del_retardo ) { // Ya programado: lo envía apg_sms_retardo()
				return;
			}
		}

		// Mensaje para el cliente, en el idioma de su pedido: también desde el escritorio, el retardo y el temporizador
		$ajustes_cliente = apg_sms_ajustes_traducidos( $apg_sms_settings, apg_sms_idioma_del_pedido( $pedido ) );
		$mensaje         = apg_sms_procesa_variables( apg_sms_texto_del_mensaje( $ajustes_cliente, $clave_cliente ), $pedido, $variables );
		if ( '' !== trim( $mensaje ) ) { // Sin texto no se gasta saldo
			apg_sms_envia_al_cliente( $ajustes_cliente, $pedido, $mensaje, $estado, $contexto );
		}
	}
	add_action( 'woocommerce_order_status_changed', 'apg_sms_procesa_estados', 10 ); // Funciona cuando el pedido cambia de estado

	/**
	 * Ejecuta el envio con retraso para pedidos en espera.
	 *
	 * @param int $numero_de_pedido ID del pedido.
	 * @return void
	 */
	function apg_sms_retardo( $numero_de_pedido ) {
		$pedido = wc_get_order( absint( $numero_de_pedido ) );
		if ( ! $pedido || -1 !== (int) $pedido->get_meta( 'apg_sms_retardo_enviado', true ) ) { // Sólo el envío que sigue pendiente
			return;
		}

		$pedido->update_meta_data( 'apg_sms_retardo_enviado', 1 );
		$pedido->save(); // Antes de enviar: apg_sms_procesa_estados() vuelve a leer el pedido
		if ( 'on-hold' === $pedido->get_status() ) { // Sólo si no ha cambiado de estado
			apg_sms_procesa_estados( $pedido->get_id(), true );
		}
	}
	add_action( 'apg_sms_ejecuta_el_retraso', 'apg_sms_retardo' );

	/**
	 * Ejecuta el temporizador para pedidos en espera.
	 *
	 * @return void
	 */
	function apg_sms_temporizador() {
		global $apg_sms_settings;

		$horas = isset( $apg_sms_settings['temporizador'] ) ? absint( $apg_sms_settings['temporizador'] ) : 0;
		if ( ! $horas ) { // Control
			return;
		}

		$pedidos = wc_get_orders( [
			'limit'        => -1,
			'date_created' => '<' . ( time() - ( $horas * HOUR_IN_SECONDS ) - 1 ),
			'status'       => 'on-hold',
		] );
		foreach ( $pedidos as $pedido ) {
			apg_sms_procesa_estados( $pedido->get_id(), true );
		}
	}
	add_action( 'apg_sms_ejecuta_el_temporizador', 'apg_sms_temporizador' );

	/**
	 * Envia notas de cliente por SMS.
	 *
	 * @param array<string,mixed> $datos Datos de la nota.
	 * @return void
	 */
	function apg_sms_procesa_notas( $datos ) {
		global $apg_sms_settings;

		$pedido = wc_get_order( isset( $datos['order_id'] ) ? $datos['order_id'] : 0 );
		if ( ! $pedido ) { // Control
			return;
		}
		$apg_sms_settings = apg_sms_completa_ajustes( $apg_sms_settings );
		if ( ! array_intersect( [ 'todos', 'mensaje_nota' ], apg_sms_mensajes_elegidos( $apg_sms_settings ) ) ) {
			return;
		}

		// Permitir que otros plugins impidan que se envíe el SMS
		if ( ! apply_filters( 'apg_sms_send_message', true, $pedido ) ) {
			return;
		}

		include_once __DIR__ . '/includes/admin/proveedores.php';
		$variables     = esc_textarea( $apg_sms_settings['variables'] );
		$nota_cliente  = wptexturize( isset( $datos['customer_note'] ) ? $datos['customer_note'] : '' );
		$ajustes_cliente = apg_sms_ajustes_traducidos( $apg_sms_settings, apg_sms_idioma_del_pedido( $pedido ) ); // En el idioma del pedido
		$texto_de_nota   = apg_sms_procesa_variables( apg_sms_texto_del_mensaje( $ajustes_cliente, 'mensaje_nota' ), $pedido, $variables, $nota_cliente );
		if ( '' !== trim( $texto_de_nota ) ) { // Sin texto no se gasta saldo
			apg_sms_envia_al_cliente( $ajustes_cliente, $pedido, $texto_de_nota, 'mensaje_nota', [ 'order' => $pedido, 'variables' => $variables, 'note' => $nota_cliente ] );
		}
	}
	add_action( 'woocommerce_new_customer_note', 'apg_sms_procesa_notas', 10 );
} else {
	add_action( 'admin_notices', 'apg_sms_requiere_wc' );
}

/**
 * Muestra un aviso si WooCommerce no esta activo y desactiva el plugin.
 *
 * @return void
 */
function apg_sms_requiere_wc() {
	global $apg_sms;

	if ( ! current_user_can( 'activate_plugins' ) ) { // Desactivar un plugin no es cosa de cualquiera que entre al escritorio
		return;
	}
	if ( is_multisite() && is_plugin_active_for_network( DIRECCION_apg_sms ) ) { // Activado en la red: un sitio sin WooCommerce no puede desactivarlo, y el plugin no hace nada en él
		return;
	}

	echo '<div class="notice notice-error is-dismissible" id="woocommerce-apg-sms-notifications"><h3>' . esc_html( $apg_sms['plugin'] ) . '</h3><h4>' . esc_html__( 'This plugin requires WooCommerce to be active to run!', 'woocommerce-apg-sms-notifications' ) . '</h4></div>';
	deactivate_plugins( DIRECCION_apg_sms );
}

/**
 * Elimina opciones del plugin al desinstalarlo.
 *
 * @return void
 */
function apg_sms_desinstalar() {
	if ( is_multisite() ) { // Cada sitio guarda sus propios ajustes, y la red los suyos
		foreach ( get_sites( [ 'fields' => 'ids', 'number' => 0 ] ) as $sitio ) {
			switch_to_blog( $sitio );
			apg_sms_desinstalar_sitio();
			restore_current_blog();
		}
		delete_site_option( 'apg_sms_settings_red' );
	} else {
		apg_sms_desinstalar_sitio();
	}
	delete_metadata( 'user', 0, '_apg_sms_telegram_chat', '', true ); // Los usuarios son de toda la red
}

/**
 * Elimina las opciones del plugin en el sitio actual.
 *
 * @return void
 */
function apg_sms_desinstalar_sitio() {
	delete_option( 'apg_sms_settings' );
	delete_option( 'apg_sms_aviso_proveedores' );
	delete_option( 'apg_sms_telegram' );
	delete_option( 'apg_sms_cadenas_registradas' );
	wp_unschedule_hook( 'apg_sms_ejecuta_el_temporizador' );
	wp_unschedule_hook( 'apg_sms_ejecuta_el_retraso' );
	delete_transient( 'apg_sms_plugin' ); // Transitorio de versiones anteriores a la 3.3.0
	delete_transient( 'apg_sms_valoracion' );
}
register_uninstall_hook( __FILE__, 'apg_sms_desinstalar' );
