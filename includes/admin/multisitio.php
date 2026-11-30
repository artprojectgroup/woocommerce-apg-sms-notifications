<?php
/**
 * Multisitio: ajustes de la red.
 *
 * Cada sitio guarda sus ajustes en su propia opcion apg_sms_settings, como siempre. La red tiene
 * ademas los suyos en la opcion de red apg_sms_settings_red, que se editan en Administracion de la
 * red > Ajustes > SMS Notifications con el mismo formulario. Un sitio los usa si marca «Use the
 * network settings» o si no tiene ajustes propios (apg_sms_dame_ajustes() en funciones-apg.php).
 *
 * @package WC_APG_SMS_Notifications
 */

// Igual no deberias poder abrirme.
defined( 'ABSPATH' ) || exit;

/**
 * Anade la pagina de ajustes de la red.
 *
 * @return void
 */
function apg_sms_menu_de_red() {
	$pantalla = add_submenu_page( 'settings.php', __( 'APG SMS Notifications', 'woocommerce-apg-sms-notifications' ), __( 'SMS Notifications', 'woocommerce-apg-sms-notifications' ), 'manage_network_options', 'apg_sms_red', 'apg_sms_pagina_de_red' );

	if ( $pantalla ) { // La misma ayuda contextual que en cada sitio
		include_once __DIR__ . '/../clases/class-apg-sms-help.php';
		add_action( 'load-' . $pantalla, [ 'APG_SMS_Help', 'add_tabs' ] );
	}
}
add_action( 'network_admin_menu', 'apg_sms_menu_de_red' );

/**
 * Pinta la pagina de ajustes de la red con el formulario de siempre.
 *
 * @return void
 */
function apg_sms_pagina_de_red() {
	global $apg_sms_settings, $apg_sms_contexto;

	if ( ! current_user_can( 'manage_network_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to access this page.', 'woocommerce-apg-sms-notifications' ) );
	}

	$apg_sms_settings = get_site_option( 'apg_sms_settings_red', [] );
	$apg_sms_contexto = 'red';

	if ( isset( $_GET['_wpnonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'apg_sms_red_guardada' ) ) { // Lo pone la redireccion de apg_sms_guarda_ajustes_de_red()
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Settings saved.', 'woocommerce-apg-sms-notifications' ) . '</p></div>';
	}

	include __DIR__ . '/funciones-formulario.php';
	include __DIR__ . '/../formulario.php';
}

/**
 * Guarda los ajustes de la red. La administracion de la red no tiene options.php: el formulario
 * llega a edit.php?action=apg_sms_red y pasa por el mismo saneado que los de cada sitio.
 *
 * @return void
 */
function apg_sms_guarda_ajustes_de_red() {
	if ( ! current_user_can( 'manage_network_options' ) ) {
		wp_die( esc_html__( 'Sorry, you are not allowed to access this page.', 'woocommerce-apg-sms-notifications' ), 403 );
	}
	check_admin_referer( 'apg_sms_red' );

	$recibidos = isset( $_POST['apg_sms_settings'] ) && is_array( $_POST['apg_sms_settings'] ) ? map_deep( wp_unslash( $_POST['apg_sms_settings'] ), 'wp_strip_all_tags' ) : []; // Despues, campo a campo y por lista blanca, en apg_sms_sanea_ajustes(); sanitize_textarea_field() aqui borraria los % de las variables
	$ajustes   = apg_sms_sanea_ajustes( $recibidos );
	unset( $ajustes['red'], $ajustes['clientes_telegram'] ); // La red no hereda de nadie, y el alta de clientes de Telegram es de cada tienda.

	update_site_option( 'apg_sms_settings_red', $ajustes );

	$pestana = isset( $_POST['apg_sms_pestana'] ) ? sanitize_key( wp_unslash( $_POST['apg_sms_pestana'] ) ) : ''; // Vuelve a la pestaña en la que se guardó.
	$pestana = in_array( $pestana, [ 'whatsapp', 'telegram' ], true ) ? '#apg-sms-pestana-' . $pestana : '';

	wp_safe_redirect(
		add_query_arg(
			[
				'page'     => 'apg_sms_red',
				'_wpnonce' => wp_create_nonce( 'apg_sms_red_guardada' ),
			],
			network_admin_url( 'settings.php' )
		) . $pestana
	);
	exit;
}
add_action( 'network_admin_edit_apg_sms_red', 'apg_sms_guarda_ajustes_de_red' );

/**
 * La pantalla de la red tambien es de WooCommerce: asi carga sus estilos, la ayuda de los campos
 * y el selector con buscador.
 *
 * @param array<int,string> $pantallas Pantallas de WooCommerce.
 * @return array<int,string>
 */
function apg_sms_pantalla_de_red( $pantallas ) {
	$pantallas[] = 'settings_page_apg_sms_red-network';

	return $pantallas;
}
add_filter( 'woocommerce_screen_ids', 'apg_sms_pantalla_de_red' );
