<?php
/**
 * Ayuda contextual de la página de ajustes: la pestaña «Ayuda» nativa de WordPress, con un panel
 * por cada bloque de la pantalla y una entrada por cada ajuste. La versión completa vive en la web
 * y se enlaza desde el lateral.
 *
 * @package WC-APG-SMS-Notifications
 */

defined( 'ABSPATH' ) || exit;

/**
 * Añade los paneles de ayuda a la pantalla de ajustes.
 */
class APG_SMS_Help {

	/**
	 * Sustituye la ayuda de la pantalla de ajustes por los paneles del plugin.
	 *
	 * Las pestañas SMS, WhatsApp y Telegram son de un mismo formulario, así que se añaden todos los
	 * paneles de una vez, uno por bloque y en el orden en que aparecen. Se engancha en
	 * load-{hook de la página de ajustes}.
	 *
	 * @return void
	 */
	public static function add_tabs() {
		$screen = get_current_screen();
		if ( ! $screen ) {
			return;
		}

		// La pantalla cuelga del menú de WooCommerce y WooCommerce ya ha añadido sus propios
		// paneles y su lateral (en current_screen, antes que este load-): sólo queda la ayuda de
		// este plugin.
		$screen->remove_help_tabs();

		foreach ( self::get_panels() as $id => $panel ) {
			if ( 'network' === $id && ! is_multisite() ) { // Fuera de una red no hay nada que heredar.
				continue;
			}
			$screen->add_help_tab(
				array(
					'id'      => 'apg_sms_help_' . $id,
					'title'   => $panel['title'],
					'content' => self::render( $panel['items'] ),
				)
			);
		}

		$screen->set_help_sidebar(
			'<p><strong>' . esc_html__( 'More help', 'woocommerce-apg-sms-notifications' ) . '</strong></p>' .
			'<p><a href="' . esc_url( self::documentacion() ) . '" target="_blank">' . esc_html__( 'Full documentation', 'woocommerce-apg-sms-notifications' ) . '</a></p>'
		);
	}

	/**
	 * Dirección de la documentación en el idioma de quien lee la pantalla.
	 *
	 * @return string
	 */
	private static function documentacion() {
		//El idioma lo decide apg_sms_enlace(), que es quien guarda las dos direcciones.
		return apg_sms_enlace( 'documentacion' );
	}

	/**
	 * Pinta un panel: un párrafo de entrada y una lista de término => explicación.
	 *
	 * @param array $items Primer elemento: texto de entrada (cadena). Después, término => explicación.
	 * @return string
	 */
	private static function render( array $items ) {
		$html = '';
		$list = '';

		foreach ( $items as $term => $text ) {
			if ( is_int( $term ) ) {
				$html .= '<p>' . esc_html( $text ) . '</p>';
			} else {
				$list .= '<li><strong>' . esc_html( $term ) . '</strong>: ' . esc_html( $text ) . '</li>';
			}
		}

		return $html . ( '' !== $list ? '<ul>' . $list . '</ul>' : '' );
	}

	/**
	 * Paneles de la pantalla de ajustes, en el orden de sus bloques.
	 *
	 * @return array ID del panel => array( title, items ).
	 */
	private static function get_panels() {
		return array(
			'gateway'   => array(
				'title' => __( 'The gateway', 'woocommerce-apg-sms-notifications' ),
				'items' => array(
					__( 'The plugin does not send the messages itself: it hands them to the SMS gateway you hire, and that gateway charges you for them. Nothing goes out until this part is filled in.', 'woocommerce-apg-sms-notifications' ),
					__( 'SMS gateway', 'woocommerce-apg-sms-notifications' )       => __( 'which company sends your messages. Pick it and the screen asks for exactly what that one needs, which is usually a user and a password, or a key. No two gateways ask for the same thing. Choose None to send only by WhatsApp or Telegram.', 'woocommerce-apg-sms-notifications' ),
					__( 'Gateways without encryption', 'woocommerce-apg-sms-notifications' ) => __( 'Adlinks Labs and Moplet only accept connections without encryption, because their security certificates expired years ago: the key, the phone numbers and the messages travel unencrypted. The screen warns about it when you pick one of them. Choose another gateway if you can.', 'woocommerce-apg-sms-notifications' ),
					__( 'Your mobile number', 'woocommerce-apg-sms-notifications' ) => __( 'the number where you want to be told about the shop, the one registered with your gateway. You can put several, separated by a vertical bar: 600000000|611111111.', 'woocommerce-apg-sms-notifications' ),
					__( 'Your own gateway', 'woocommerce-apg-sms-notifications' )   => __( 'if yours is not on the list, a developer can add it without touching the plugin: the plugin folder includes a documented example gateway in ejemplos/apg-sms-pasarela-de-ejemplo.php.', 'woocommerce-apg-sms-notifications' ),
				),
			),

			'network'   => array(
				'title' => __( 'Network', 'woocommerce-apg-sms-notifications' ),
				'items' => array(
					__( 'Only in a multisite network. Each site keeps its own settings, and the network can have a set of its own in Network Admin > Settings > SMS Notifications.', 'woocommerce-apg-sms-notifications' ),
					__( 'Use the network settings', 'woocommerce-apg-sms-notifications' ) => __( 'this site sends with the network settings and its own are kept aside, untouched. A site with no settings of its own uses the network ones until you save it with this box unticked.', 'woocommerce-apg-sms-notifications' ),
				),
			),

			'who'       => array(
				'title' => __( 'Who gets a message', 'woocommerce-apg-sms-notifications' ),
				'items' => array(
					__( 'Whether you are told about the shop, and which of your customer\'s numbers is used.', 'woocommerce-apg-sms-notifications' ),
					__( 'New order notification', 'woocommerce-apg-sms-notifications' )  => __( 'sends you an SMS the moment an order comes in, to the number above.', 'woocommerce-apg-sms-notifications' ),
					__( 'Send international SMS?', 'woocommerce-apg-sms-notifications' ) => __( 'writes also to customers whose billing country is not the one of your shop. Leave it unticked and they get no message, which keeps international rates off your bill.', 'woocommerce-apg-sms-notifications' ),
					__( 'Phone number format', 'woocommerce-apg-sms-notifications' )     => __( 'the international format adds the country code of the billing country, or of your shop, to national numbers, takes away the leading 0 and leaves alone the numbers already written with + or 00. Choose to send the number as it was typed only if your gateway asks for it that way.', 'woocommerce-apg-sms-notifications' ),
					__( 'Send SMS to shipping mobile?', 'woocommerce-apg-sms-notifications' ) => __( 'writes to the number on the shipping address as well, and only when it is not the same as the billing one, so nobody gets the message twice. Useful for presents and for deliveries to a third party.', 'woocommerce-apg-sms-notifications' ),
					__( 'Shipping mobile field', 'woocommerce-apg-sms-notifications' )   => __( 'which field of the order holds that number. It only matters with the box above ticked, and the list shows the fields your shop actually has.', 'woocommerce-apg-sms-notifications' ),
				),
			),

			'messages'  => array(
				'title' => __( 'The messages', 'woocommerce-apg-sms-notifications' ),
				'items' => array(
					__( 'One message per order status, each one written by you. The question mark next to every box lists the variables you can drop into the text, written between percent signs, such as the order number, the customer name or the total.', 'woocommerce-apg-sms-notifications' ),
					__( 'Send only these messages', 'woocommerce-apg-sms-notifications' )   => __( 'which statuses send an SMS at all. Leave a status out and that change goes by in silence, which is the way to keep the bill down. With none selected, all of them are sent.', 'woocommerce-apg-sms-notifications' ),
					__( 'Custom Order Statuses & Actions', 'woocommerce-apg-sms-notifications' ) => __( 'brings in the statuses your shop has added on top of the WooCommerce ones, from a carrier plugin or your own workflow. Each status you select gets its own message, and only the selected ones send it.', 'woocommerce-apg-sms-notifications' ),
					__( 'Custom variables', 'woocommerce-apg-sms-notifications' )           => __( 'your own order fields, one per line and without the percent signs, so you can use them in the messages like any other variable.', 'woocommerce-apg-sms-notifications' ),
					__( 'order_product variable full details', 'woocommerce-apg-sms-notifications' ) => __( 'makes that variable write the whole order line by line instead of just the product names. Watch the length: an SMS is paid for in chunks of 160 characters.', 'woocommerce-apg-sms-notifications' ),
					__( 'Translations', 'woocommerce-apg-sms-notifications' )               => __( 'with WPML or Polylang, every message, DLT template ID and WhatsApp template appears in their string translation screen, in the apg_sms group, once you save these settings. Each customer gets them in the language of their order, and the owner in the main language of the site.', 'woocommerce-apg-sms-notifications' ),
				),
			),

			'on_hold'   => array(
				'title' => __( 'Orders on hold', 'woocommerce-apg-sms-notifications' ),
				'items' => array(
					__( 'An order waiting for a bank transfer is the one case where sending the message straight away is of no use: the customer has not paid yet. These two settings are only about that status.', 'woocommerce-apg-sms-notifications' ),
					__( 'Order on-hold delay (minutes)', 'woocommerce-apg-sms-notifications' ) => __( 'waits those minutes before writing, and only writes if the order is still on hold. An order paid in the meantime never gets the reminder.', 'woocommerce-apg-sms-notifications' ),
					__( 'Order on-hold timer (hours)', 'woocommerce-apg-sms-notifications' )  => __( 'repeats the message every so many hours while the order stays on hold. Leave it empty and it is sent only once.', 'woocommerce-apg-sms-notifications' ),
				),
			),

			'whatsapp'  => array(
				'title' => __( 'WhatsApp', 'woocommerce-apg-sms-notifications' ),
				'items' => array(
					__( 'In the WhatsApp tab. WhatsApp only lets a business write first with templates approved by Meta. Create one per message in WhatsApp Manager, in the Utility category, and fill in here its name, its language and its parameters.', 'woocommerce-apg-sms-notifications' ),
					__( 'WhatsApp gateway', 'woocommerce-apg-sms-notifications' ) => __( 'the WhatsApp Business Cloud API of Meta needs the phone number ID and a permanent access token of a system user.', 'woocommerce-apg-sms-notifications' ),
					__( 'WhatsApp and SMS', 'woocommerce-apg-sms-notifications' ) => __( 'send both, or WhatsApp only. With WhatsApp only, the SMS still goes out when WhatsApp fails or when that message has no template, so no customer is left without notice.', 'woocommerce-apg-sms-notifications' ),
					// translators: %billing_first_name% and %id% are SMS variables and {{1}}, {{2}} WhatsApp placeholders: keep them as they are.
					__( 'Parameters', 'woocommerce-apg-sms-notifications' )       => __( 'one line per parameter of the template: the first line fills {{1}}, the second {{2}}. Use the same variables as in the SMS, such as %billing_first_name% or %id%.', 'woocommerce-apg-sms-notifications' ),
				),
			),

			'telegram'  => array(
				'title' => __( 'Telegram', 'woocommerce-apg-sms-notifications' ),
				'items' => array(
					__( 'In the Telegram tab. Telegram is free, but a bot cannot write to a phone number: only to someone who has opened a chat with it. Create the bot with @BotFather and paste its token here. SMS, WhatsApp and Telegram can all be on at once.', 'woocommerce-apg-sms-notifications' ),
					__( 'Your Telegram chat IDs', 'woocommerce-apg-sms-notifications' ) => __( 'where you get the new order message. Write to your bot first. Several chats go separated by a vertical bar, and group chats start with a minus sign.', 'woocommerce-apg-sms-notifications' ),
					__( 'Let customers join', 'woocommerce-apg-sms-notifications' )    => __( 'shows the customer a link on the order received page and on the order in My Account. Whoever opens it and presses Start gets the same order messages as by SMS. A bot can only serve one shop, so in a network each shop needs its own bot.', 'woocommerce-apg-sms-notifications' ),
				),
			),

			'debug'     => array(
				'title' => __( 'Troubleshooting', 'woocommerce-apg-sms-notifications' ),
				'items' => array(
					__( 'For when a message does not arrive. The answer almost always comes from the gateway, not from the plugin.', 'woocommerce-apg-sms-notifications' ),
					__( 'Send debug information?', 'woocommerce-apg-sms-notifications' ) => __( 'emails you what the gateway answered to each send, which is where you find out whether it was refused, whether the number was wrong or whether you have run out of credit.', 'woocommerce-apg-sms-notifications' ),
					__( 'Log', 'woocommerce-apg-sms-notifications' )                     => __( 'every message a gateway refuses is also written, with the number hidden, in WooCommerce > Status > Logs, under woocommerce-apg-sms-notifications.', 'woocommerce-apg-sms-notifications' ),
					__( 'email address', 'woocommerce-apg-sms-notifications' )           => __( 'where to send that information. Remember to switch it off once the problem is solved, or every order writes to you.', 'woocommerce-apg-sms-notifications' ),
				),
			),
		);
	}
}
