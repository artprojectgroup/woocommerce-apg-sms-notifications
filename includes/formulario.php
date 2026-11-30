<?php
/**
 * Pagina de ajustes del plugin WC - APG SMS Notifications.
 *
 * Renderiza el formulario de opciones en el admin de WooCommerce
 * y los scripts para mostrar u ocultar campos segun los ajustes.
 *
 * @package WC_APG_SMS_Notifications
 */

// Igual no deberias poder abrirme.
defined( 'ABSPATH' ) || exit;

global $apg_sms_settings, $apg_sms, $apg_sms_contexto;

$apg_sms_en_red        = ( 'red' === $apg_sms_contexto ); // Administracion de la red: se editan los ajustes de toda la red.
$apg_sms_red_existente = is_multisite() && is_array( get_site_option( 'apg_sms_settings_red' ) ) && get_site_option( 'apg_sms_settings_red' );
$apg_sms_hereda        = ! $apg_sms_en_red && apg_sms_hereda_de_la_red();
$apg_sms_telegram      = get_option( 'apg_sms_telegram', [] );
?>

<div class="wrap woocommerce">
	<h2>
		<?php esc_html_e( 'APG SMS Notifications Options.', 'woocommerce-apg-sms-notifications' ); ?>
	</h2>
	<h3><a href="<?php echo esc_url( apg_sms_enlace( 'plugin_url' ) ); ?>" title="Art Project Group"><?php echo esc_html( $apg_sms['plugin'] ); ?></a></h3>
	<p>
		<?php echo wp_kses_post( __( 'Add to WooCommerce the possibility to send <abbr title="Short Message Service" lang="en">SMS</abbr> notifications to the client each time you change the order status. Notifies the owner, if desired, when the store has a new order. You can also send customer notes.', 'woocommerce-apg-sms-notifications' ) ); ?>
	</p>
	<?php include( 'cuadro-informacion.php' ); ?>
	<?php if ( $apg_sms_en_red ) : ?>
	<form id="formulario" method="post" action="<?php echo esc_url( network_admin_url( 'edit.php?action=apg_sms_red' ) ); ?>">
		<?php wp_nonce_field( 'apg_sms_red' ); ?>
		<div class="notice notice-info inline"><p><?php esc_html_e( 'These settings apply to every site of the network that chooses to use them, and to any site that has no settings of its own.', 'woocommerce-apg-sms-notifications' ); ?></p></div>
	<?php else : ?>
	<form id="formulario" method="post" action="options.php">
		<?php settings_fields( 'apg_sms_settings_group' ); ?>
	<?php endif; ?>
		<div class="cabecera">
			<a href="<?php echo esc_url( apg_sms_enlace( 'plugin_url' ) ); ?>" title="<?php echo esc_attr( $apg_sms['plugin'] ); ?>" target="_blank">
				<img src="<?php echo esc_url( plugins_url( 'assets/images/cabecera.jpg', DIRECCION_apg_sms ) ); ?>" class="imagen" alt="<?php echo esc_attr( $apg_sms['plugin'] ); ?>" />
			</a>
		</div>
		<?php if ( ! $apg_sms_en_red && $apg_sms_red_existente ) : ?>
		<table class="form-table apg-table">
			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[red]">
						<?php esc_html_e( 'Use the network settings:', 'woocommerce-apg-sms-notifications' ); ?>
						<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'Check to use the settings saved in Network Admin > Settings > SMS Notifications. Uncheck to give this site its own settings.', 'woocommerce-apg-sms-notifications' ); ?>"></span>
					</label>
				</th>
				<td class="forminp forminp-number"><input id="apg_sms_settings[red]" name="apg_sms_settings[red]" type="checkbox" value="1" class="apg-red" <?php checked( $apg_sms_hereda ); ?> tabindex="<?php echo esc_attr( $tab++ ); ?>" /></td>
			</tr>
		</table>
		<?php endif; ?>
		<?php
		$apg_sms_whatsapp           = apg_sms_pasarelas_del_canal( 'whatsapp' );
		$apg_sms_telegram_pasarelas = apg_sms_pasarelas_del_canal( 'telegram' );
		?>
		<div class="apg-ajustes-propios">
		<input type="hidden" name="apg_sms_pestana" class="apg-pestana-activa" value="sms" />
		<nav class="nav-tab-wrapper woo-nav-tab-wrapper apg-pestanas" aria-label="<?php esc_attr_e( 'Channels', 'woocommerce-apg-sms-notifications' ); ?>">
			<a href="#apg-sms-pestana-sms" class="nav-tab nav-tab-active" data-pestana="sms"><?php esc_html_e( 'SMS', 'woocommerce-apg-sms-notifications' ); ?></a>
			<?php if ( $apg_sms_whatsapp ) : ?>
			<a href="#apg-sms-pestana-whatsapp" class="nav-tab" data-pestana="whatsapp"><?php esc_html_e( 'WhatsApp', 'woocommerce-apg-sms-notifications' ); ?></a>
			<?php endif; ?>
			<?php if ( $apg_sms_telegram_pasarelas ) : ?>
			<a href="#apg-sms-pestana-telegram" class="nav-tab" data-pestana="telegram"><?php esc_html_e( 'Telegram', 'woocommerce-apg-sms-notifications' ); ?></a>
			<?php endif; ?>
		</nav>
		<div id="apg-sms-pestana-sms" class="apg-pestana" data-pestana="sms">
		<table class="form-table apg-table">
			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[servicio]">
						<?php echo wp_kses_post( __( '<abbr title="Short Message Service" lang="en">SMS</abbr> gateway:', 'woocommerce-apg-sms-notifications' ) ); ?>
						<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'Select your SMS gateway', 'woocommerce-apg-sms-notifications' ); ?>"></span>
					</label>
				</th>
				<td class="forminp forminp-number">
					<select class="wc-enhanced-select servicio" id="apg_sms_settings[servicio]" name="apg_sms_settings[servicio]" tabindex="<?php echo esc_attr( $tab++ ); ?>">
						<?php apg_sms_listado_de_proveedores( $listado_de_proveedores ); ?>
					</select>
				</td>
			</tr>
			<?php apg_sms_campos_de_proveedores( $listado_de_proveedores, $campos_de_proveedores, $opciones_de_proveedores, $verificacion_de_proveedores ); ?>
			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[telefono]">
						<?php esc_html_e( 'Your mobile number:', 'woocommerce-apg-sms-notifications' ); ?>
						<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'The mobile number registered in your SMS gateway account and where you receive the SMS messages. You can add multiple mobile numbers separated by | character. Example: xxxxxxxxx|yyyyyyyyy', 'woocommerce-apg-sms-notifications' ); ?>"></span> </label>
				</th>
				<td class="forminp forminp-number"><input type="text" id="apg_sms_settings[telefono]" name="apg_sms_settings[telefono]" size="50" value="<?php echo ( isset( $apg_sms_settings[ 'telefono' ] ) ) ? esc_attr( $apg_sms_settings[ 'telefono' ] ) : ''; ?>" tabindex="<?php echo esc_attr( $tab++ ); ?>"/>
				</td>
			</tr>
			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[notificacion]">
						<?php esc_html_e( 'New order notification:', 'woocommerce-apg-sms-notifications' ); ?>
						<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'Check if you want to receive an SMS message when there is a new order', 'woocommerce-apg-sms-notifications' ); ?>"></span> </label> </th>
        <td class="forminp forminp-number"><input id="apg_sms_settings[notificacion]" name="apg_sms_settings[notificacion]" type="checkbox" value="1" <?php checked( isset( $apg_sms_settings['notificacion'] ) ? $apg_sms_settings['notificacion'] : '', 1 ); ?> tabindex="<?php echo esc_attr( $tab++ ); ?>" /></td>
      </tr>
      <tr valign="top">
        <th scope="row" class="titledesc"> <label for="apg_sms_settings[internacional]">
            <?php echo wp_kses_post( __( 'Send international <abbr title="Short Message Service" lang="en">SMS</abbr>?:', 'woocommerce-apg-sms-notifications' ) ); ?>
						<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'Check if you want to send international SMS messages', 'woocommerce-apg-sms-notifications' ); ?>"></span> </label>
				</th>
				<td class="forminp forminp-number"><input id="apg_sms_settings[internacional]" name="apg_sms_settings[internacional]" type="checkbox" value="1" <?php checked( isset( $apg_sms_settings['internacional'] ) ? $apg_sms_settings['internacional'] : '', 1 ); ?> tabindex="<?php echo esc_attr( $tab++ ); ?>" /></td>
			</tr>
			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[prefijo]">
						<?php esc_html_e( 'Phone number format:', 'woocommerce-apg-sms-notifications' ); ?>
						<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'The international format adds the country code of the billing country (or of your shop) to national numbers, and respects numbers already written with + or 00. Choose the other option if your gateway expects the number exactly as it was typed.', 'woocommerce-apg-sms-notifications' ); ?>"></span>
					</label>
				</th>
				<td class="forminp forminp-number">
					<select class="wc-enhanced-select" id="apg_sms_settings[prefijo]" name="apg_sms_settings[prefijo]" tabindex="<?php echo esc_attr( $tab++ ); ?>">
						<?php foreach ( $opciones_de_proveedores['prefijo'] as $valor_prefijo => $texto_prefijo ) : ?>
						<option value="<?php echo esc_attr( $valor_prefijo ); ?>" <?php selected( isset( $apg_sms_settings['prefijo'] ) ? $apg_sms_settings['prefijo'] : 'e164', $valor_prefijo ); ?>><?php echo esc_html( $texto_prefijo ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[envio]">
						<?php echo wp_kses_post( __( 'Send <abbr title="Short Message Service" lang="en">SMS</abbr> to shipping mobile?:', 'woocommerce-apg-sms-notifications' ) ); ?>
						<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'Check if you want to send SMS messages to shipping mobile numbers, only if it is different from billing mobile number', 'woocommerce-apg-sms-notifications' ); ?>"></span>
					</label>
				</th>
				<td class="forminp forminp-number"><input id="apg_sms_settings[envio]" name="apg_sms_settings[envio]" type="checkbox" value="1" <?php checked( isset( $apg_sms_settings['envio'] ) ? $apg_sms_settings['envio'] : '', 1 ); ?> tabindex="<?php echo esc_attr( $tab++ ); ?>" class="envio" /></td>
			</tr>
			<tr valign="top" class="campo_envio">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[campo_envio]">
						<?php esc_html_e( 'Shipping mobile field:', 'woocommerce-apg-sms-notifications' ); ?>
						<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'Select the shipping mobile field', 'woocommerce-apg-sms-notifications' ); ?>"></span>
					</label>
				</th>
				<td class="forminp forminp-number">
					<select id="apg_sms_settings[campo_envio]" name="apg_sms_settings[campo_envio]" class="wc-enhanced-select" tabindex="<?php echo esc_attr( $tab++ ); ?>">
						<?php apg_sms_campos_de_envio(); ?>
					</select>
				</td>
			</tr>
			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[productos]">
						<?php esc_html_e( 'order_product variable full details:', 'woocommerce-apg-sms-notifications' ); ?>
						<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'Check if you want to send the SMS messages with full order product information', 'woocommerce-apg-sms-notifications' ); ?>"></span>
					</label>
				</th>
				<td class="forminp forminp-number"><input id="apg_sms_settings[productos]" name="apg_sms_settings[productos]" type="checkbox" value="1" <?php checked( isset( $apg_sms_settings['productos'] ) ? $apg_sms_settings['productos'] : '', 1 ); ?> tabindex="<?php echo esc_attr( $tab++ ); ?>" /></td>
			</tr>
			<?php if ( ! empty( $listado_de_estados ) ) : // Comprueba la existencia de estados personalizados ?>
			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[estados_personalizados]">
						<?php esc_html_e( 'Custom Order Statuses & Actions:', 'woocommerce-apg-sms-notifications' ); ?>
						<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'Select your own statuses.', 'woocommerce-apg-sms-notifications' ); ?>"></span>
					</label>
				</th>
				<td class="forminp forminp-number">
					<select multiple="multiple" class="wc-enhanced-select multiselect estados_personalizados" id="apg_sms_settings[estados_personalizados]" name="apg_sms_settings[estados_personalizados][]" tabindex="<?php echo esc_attr( $tab++ ); ?>">
						<?php apg_sms_listado_de_estados( $listado_de_estados ); ?>
					</select>
				</td>
			</tr>
			<?php foreach ( $listado_de_estados as $nombre_de_estado => $estado_personalizado ) : ?>
			<?php
			$estado_personalizado_attr = esc_attr( $estado_personalizado );
			$nombre_de_estado_esc      = esc_html( $nombre_de_estado );
			?>
			<tr valign="top" class="<?php echo esc_attr( $estado_personalizado_attr ); ?>">
				<!-- <?php echo esc_html( $nombre_de_estado_esc ); ?> -->
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[<?php echo esc_attr( $estado_personalizado_attr ); ?>]">
					<?php
					// translators: %s: Order status label.
					echo esc_html( sprintf( __( '%s state custom message:', 'woocommerce-apg-sms-notifications' ), $nombre_de_estado_esc ) );
					// translators: The %%tokens%% below are placeholders the user can add to SMS templates.
					$variables_ayuda = __( 'You can customize your message. Remember that you can use these variables: %%id%%, %%order_key%%, %%billing_first_name%%, %%billing_last_name%%, %%billing_company%%, %%billing_address_1%%, %%billing_address_2%%, %%billing_city%%, %%billing_postcode%%, %%billing_country%%, %%billing_state%%, %%billing_email%%, %%billing_phone%%, %%shipping_first_name%%, %%shipping_last_name%%, %%shipping_company%%, %%shipping_address_1%%, %%shipping_address_2%%, %%shipping_city%%, %%shipping_postcode%%, %%shipping_country%%, %%shipping_state%%, %%shipping_method%%, %%shipping_method_title%%, %%payment_method%%, %%payment_method_title%%, %%order_discount%%, %%cart_discount%%, %%order_tax%%, %%order_shipping%%, %%order_shipping_tax%%, %%order_total%%, %%status%%, %%prices_include_tax%%, %%tax_display_cart%%, %%display_totals_ex_tax%%, %%display_cart_ex_tax%%, %%order_date%%, %%modified_date%%, %%customer_message%%, %%customer_note%%, %%post_status%%, %%shop_name%%, %%order_product%% and %%note%%.', 'woocommerce-apg-sms-notifications' );
					?>
					<span class="woocommerce-help-tip" data-tip="<?php echo esc_attr( $variables_ayuda ); ?>"></span>
				</label>
			</th>
				<td class="forminp forminp-number"><textarea id="apg_sms_settings[<?php echo esc_attr( $estado_personalizado_attr ); ?>]" name="apg_sms_settings[<?php echo esc_attr( $estado_personalizado_attr ); ?>]" cols="50" rows="5" tabindex="<?php echo esc_attr( $tab++ ); ?>"><?php echo esc_textarea( isset( $apg_sms_settings[ $estado_personalizado ] ) ? wp_unslash( $apg_sms_settings[ $estado_personalizado ] ) : '' ); ?></textarea>
				</td>
			</tr>
            <tr valign="top" class="mensaje_dlt <?php echo esc_attr( 'dlt_' . $estado_personalizado ); ?>">
                <th scope="row" class="titledesc">
                    <label for="apg_sms_settings[<?php echo esc_attr( 'dlt_' . $estado_personalizado ); ?>]">
					<?php
					// translators: %s: Order status label.
					echo esc_html( sprintf( __( '%s state custom message template ID:', 'woocommerce-apg-sms-notifications' ), $nombre_de_estado_esc ) );
					// translators: %s: Order status label.
					$tooltip_dlt = sprintf( __( 'Template ID for %s', 'woocommerce-apg-sms-notifications' ), $nombre_de_estado_esc );
					?>
					<span class="woocommerce-help-tip" data-tip="<?php echo esc_attr( $tooltip_dlt ); ?>"></span>
				</label>
			</th>
                <td class="forminp forminp-number"><input type="text" id="apg_sms_settings[<?php echo esc_attr( 'dlt_' . $estado_personalizado ); ?>]" name="apg_sms_settings[<?php echo esc_attr( 'dlt_' . $estado_personalizado ); ?>]" size="50" value="<?php echo ( isset( $apg_sms_settings[ 'dlt_' . $estado_personalizado ] ) ) ? esc_attr( $apg_sms_settings[ 'dlt_' . $estado_personalizado ] ) : ''; ?>" tabindex="<?php echo esc_attr( $tab++ ); ?>"/>
                </td>
            </tr>
            <?php endforeach; ?>
			<?php endif; ?>
			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[variables]">
						<?php esc_html_e( 'Custom variables:', 'woocommerce-apg-sms-notifications' ); ?>
						<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'You can add your own variables. Each variable must be entered onto a new line without percentage character ( % ). Example: <code>_custom_variable_name</code><br /><code>_another_variable_name</code>.', 'woocommerce-apg-sms-notifications' ); ?>"></span>
					</label>
				</th>
				<td class="forminp forminp-number"><textarea id="apg_sms_settings[variables]" name="apg_sms_settings[variables]" cols="50" rows="5" tabindex="<?php echo esc_attr( $tab++ ); ?>"><?php echo esc_textarea( isset( $apg_sms_settings['variables'] ) ? wp_unslash( $apg_sms_settings['variables'] ) : '' ); ?></textarea>
				</td>
			</tr>
			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[mensajes]">
						<?php esc_html_e( 'Send only these messages:', 'woocommerce-apg-sms-notifications' ); ?>
						<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'Select what messages do you want to send', 'woocommerce-apg-sms-notifications' ); ?>"></span>
					</label>
				</th>
				<td class="forminp forminp-number">
					<select multiple="multiple" class="wc-enhanced-select multiselect mensajes" id="apg_sms_settings[mensajes]" name="apg_sms_settings[mensajes][]" tabindex="<?php echo esc_attr( $tab++ ); ?>">
						<?php apg_sms_listado_de_mensajes( $listado_de_mensajes ); ?>
					</select>
				</td>
			</tr>
            <?php
            foreach ( $mensajes as $mensaje ) {
                $campos = [
                    'mensaje_pedido',
                    'mensaje_pendiente',
                    'mensaje_fallido',
                    'mensaje_recibido'
                ];
                if ( in_array( $mensaje, $campos ) ) {
                    apg_sms_campo_de_mensaje_personalizado( $mensaje, $$mensaje, $listado_de_mensajes ); 
                }
            }
            ?> 
            <tr valign="top" class="mensaje_recibido">
 				<th scope="row" class="titledesc">
 					<label for="apg_sms_settings[retardo]">
 						<?php esc_html_e( 'Order on-hold delay (minutes)', 'woocommerce-apg-sms-notifications' ); ?>:
     					<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'Send this message after X minutes, if the order is still on-hold, instead of sending it immediately.', 'woocommerce-apg-sms-notifications' ); ?>"></span>
 					</label>
 				</th>
 				<td class="forminp forminp-number"><input type="text" id="apg_sms_settings[retardo]" name="apg_sms_settings[retardo]" size="50" value="<?php echo ( isset( $apg_sms_settings[ 'retardo' ] ) ) ? esc_attr( $apg_sms_settings[ 'retardo' ] ) : ''; ?>" tabindex="<?php echo esc_attr( $tab++ ); ?>"/>
 				</td>
 			</tr>
            <tr valign="top" class="mensaje_recibido">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[temporizador]">
						<?php esc_html_e( 'Order on-hold timer (hours)', 'woocommerce-apg-sms-notifications' ); ?>:
						<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'You can timer this message every X hours. Leave blank to disable.', 'woocommerce-apg-sms-notifications' ); ?>"></span>
                    </label>
                </th>
				<td class="forminp forminp-number"><input type="text" id="apg_sms_settings[temporizador]" name="apg_sms_settings[temporizador]" size="50" value="<?php echo ( isset( $apg_sms_settings[ 'temporizador' ] ) ) ? esc_attr( $apg_sms_settings[ 'temporizador' ] ) : ''; ?>" tabindex="<?php echo esc_attr( $tab++ ); ?>"/>
				</td>
			</tr>
            <?php 
            foreach ( $mensajes as $mensaje ) {
                $campos = [
                    'mensaje_procesando',
                    'mensaje_completado',
                    'mensaje_devuelto',
                    'mensaje_cancelado',
                    'mensaje_nota'
                ];
                if ( in_array( $mensaje, $campos ) ) {
                    apg_sms_campo_de_mensaje_personalizado( $mensaje, $$mensaje, $listado_de_mensajes ); 
                }
            }
            ?> 
			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[debug]">
						<?php esc_html_e( 'Send debug information?:', 'woocommerce-apg-sms-notifications' ); ?>
						<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'Check if you want to receive debug information from your SMS gateway', 'woocommerce-apg-sms-notifications' ); ?>"></span>
					</label>
				</th>
				<td class="forminp forminp-number"><input id="apg_sms_settings[debug]" name="apg_sms_settings[debug]" type="checkbox" class="debug" value="1" <?php checked( isset( $apg_sms_settings['debug'] ) ? $apg_sms_settings['debug'] : '', 1 ); ?> tabindex="<?php echo esc_attr( $tab++ ); ?>" /></td>
			</tr>
			<tr valign="top" class="campo_debug">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[campo_debug]">
						<?php esc_html_e( 'email address:', 'woocommerce-apg-sms-notifications' ); ?>
						<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'Add an email address where you want to receive the debug information', 'woocommerce-apg-sms-notifications' ); ?>"></span>
					</label>
				</th>
				<td class="forminp forminp-number"><input type="text" id="apg_sms_settings[campo_debug]" name="apg_sms_settings[campo_debug]" size="50" value="<?php echo ( isset( $apg_sms_settings[ 'campo_debug' ] ) ) ? esc_attr( $apg_sms_settings[ 'campo_debug' ] ) : ''; ?>" tabindex="<?php echo esc_attr( $tab++ ); ?>"/>
				</td>
			</tr>
		</table>
		</div>

		<?php if ( $apg_sms_whatsapp ) : ?>
		<div id="apg-sms-pestana-whatsapp" class="apg-pestana" data-pestana="whatsapp">
		<p><?php echo wp_kses( __( 'WhatsApp only lets a business write first with templates approved in WhatsApp Manager, so each message needs its own template (category <code>UTILITY</code>), its language code and one line per positional parameter: the first line fills <code>{{1}}</code>, the second <code>{{2}}</code>, and so on. You can use the same variables as in the SMS messages. A message without a template is not sent by WhatsApp.', 'woocommerce-apg-sms-notifications' ), [ 'code' => [] ] ); ?></p>
		<table class="form-table apg-table apg-tabla-canal" data-canal="whatsapp">
			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[whatsapp]"><?php esc_html_e( 'Send WhatsApp messages:', 'woocommerce-apg-sms-notifications' ); ?></label>
				</th>
				<td class="forminp forminp-number"><input id="apg_sms_settings[whatsapp]" name="apg_sms_settings[whatsapp]" type="checkbox" value="1" class="apg-canal" data-canal="whatsapp" <?php checked( ! empty( $apg_sms_settings['whatsapp'] ) ); ?> tabindex="<?php echo esc_attr( $tab++ ); ?>" /></td>
			</tr>
			<tr valign="top" class="apg-canal-whatsapp">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[servicio_whatsapp]"><?php esc_html_e( 'WhatsApp gateway:', 'woocommerce-apg-sms-notifications' ); ?></label>
				</th>
				<td class="forminp forminp-number">
					<select class="wc-enhanced-select apg-pasarela" data-canal="whatsapp" id="apg_sms_settings[servicio_whatsapp]" name="apg_sms_settings[servicio_whatsapp]" tabindex="<?php echo esc_attr( $tab++ ); ?>">
						<?php foreach ( $apg_sms_whatsapp as $id_whatsapp => $nombre_whatsapp ) : ?>
						<option value="<?php echo esc_attr( $id_whatsapp ); ?>" <?php selected( isset( $apg_sms_settings['servicio_whatsapp'] ) ? $apg_sms_settings['servicio_whatsapp'] : '', $id_whatsapp ); ?>><?php echo esc_html( $nombre_whatsapp ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<?php apg_sms_campos_de_proveedores( $apg_sms_whatsapp, $campos_de_proveedores, $opciones_de_proveedores, $verificacion_de_proveedores ); ?>
			<tr valign="top" class="apg-canal-whatsapp">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[modo_whatsapp]">
						<?php esc_html_e( 'WhatsApp and SMS:', 'woocommerce-apg-sms-notifications' ); ?>
						<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'Send WhatsApp as well as SMS, or send WhatsApp only and use SMS just when WhatsApp fails or the message has no template.', 'woocommerce-apg-sms-notifications' ); ?>"></span>
					</label>
				</th>
				<td class="forminp forminp-number">
					<select class="wc-enhanced-select" id="apg_sms_settings[modo_whatsapp]" name="apg_sms_settings[modo_whatsapp]" tabindex="<?php echo esc_attr( $tab++ ); ?>">
						<?php foreach ( $opciones_de_proveedores['modo_whatsapp'] as $valor_modo => $texto_modo ) : ?>
						<option value="<?php echo esc_attr( $valor_modo ); ?>" <?php selected( isset( $apg_sms_settings['modo_whatsapp'] ) ? $apg_sms_settings['modo_whatsapp'] : 'ademas', $valor_modo ); ?>><?php echo esc_html( $texto_modo ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<?php
			foreach ( $listado_de_mensajes as $clave_whatsapp => $nombre_whatsapp ) {
				if ( 'todos' !== $clave_whatsapp ) {
					apg_sms_campo_de_plantilla_whatsapp( $clave_whatsapp, $nombre_whatsapp );
				}
			}
			foreach ( $listado_de_estados as $nombre_de_estado => $estado_personalizado ) {
				if ( 0 !== strpos( $estado_personalizado, 'wc-' ) ) { // Los de WooCommerce ya tienen su mensaje propio
					// translators: %s: Order status label.
					apg_sms_campo_de_plantilla_whatsapp( $estado_personalizado, rtrim( sprintf( __( '%s state custom message:', 'woocommerce-apg-sms-notifications' ), $nombre_de_estado ), ':' ), 'estado' );
				}
			}
			?>
		</table>
		</div>
		<?php endif; ?>

		<?php if ( $apg_sms_telegram_pasarelas ) : ?>
		<div id="apg-sms-pestana-telegram" class="apg-pestana" data-pestana="telegram">
		<p><?php esc_html_e( 'A Telegram bot cannot write to a phone number, only to someone who has started a chat with it. The shop owners get the new order message in the chats below, and customers get the same messages as by SMS if they join from the link shown on their order.', 'woocommerce-apg-sms-notifications' ); ?></p>
		<table class="form-table apg-table apg-tabla-canal" data-canal="telegram">
			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[telegram]"><?php esc_html_e( 'Send Telegram messages:', 'woocommerce-apg-sms-notifications' ); ?></label>
				</th>
				<td class="forminp forminp-number"><input id="apg_sms_settings[telegram]" name="apg_sms_settings[telegram]" type="checkbox" value="1" class="apg-canal" data-canal="telegram" <?php checked( ! empty( $apg_sms_settings['telegram'] ) ); ?> tabindex="<?php echo esc_attr( $tab++ ); ?>" /></td>
			</tr>
			<?php if ( count( $apg_sms_telegram_pasarelas ) > 1 ) : ?>
			<tr valign="top" class="apg-canal-telegram">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[servicio_telegram]"><?php esc_html_e( 'Telegram gateway:', 'woocommerce-apg-sms-notifications' ); ?></label>
				</th>
				<td class="forminp forminp-number">
					<select class="wc-enhanced-select apg-pasarela" data-canal="telegram" id="apg_sms_settings[servicio_telegram]" name="apg_sms_settings[servicio_telegram]" tabindex="<?php echo esc_attr( $tab++ ); ?>">
						<?php foreach ( $apg_sms_telegram_pasarelas as $id_telegram => $nombre_telegram ) : ?>
						<option value="<?php echo esc_attr( $id_telegram ); ?>" <?php selected( isset( $apg_sms_settings['servicio_telegram'] ) ? $apg_sms_settings['servicio_telegram'] : '', $id_telegram ); ?>><?php echo esc_html( $nombre_telegram ); ?></option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>
			<?php endif; ?>
			<?php apg_sms_campos_de_proveedores( $apg_sms_telegram_pasarelas, $campos_de_proveedores, $opciones_de_proveedores, $verificacion_de_proveedores ); ?>
			<tr valign="top" class="apg-canal-telegram">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[chat_telegram]">
						<?php esc_html_e( 'Your Telegram chat IDs:', 'woocommerce-apg-sms-notifications' ); ?>
						<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'Where you receive the new order message. Write to your bot first. You can add several chat IDs separated by | character; group IDs start with a minus sign.', 'woocommerce-apg-sms-notifications' ); ?>"></span>
					</label>
				</th>
				<td class="forminp forminp-number"><input type="text" id="apg_sms_settings[chat_telegram]" name="apg_sms_settings[chat_telegram]" size="50" value="<?php echo esc_attr( isset( $apg_sms_settings['chat_telegram'] ) ? $apg_sms_settings['chat_telegram'] : '' ); ?>" tabindex="<?php echo esc_attr( $tab++ ); ?>" /></td>
			</tr>
			<?php if ( ! $apg_sms_en_red ) : // Cada tienda tiene su propio webhook: los clientes se apuntan sitio a sitio ?>
			<tr valign="top" class="apg-canal-telegram">
				<th scope="row" class="titledesc">
					<label for="apg_sms_settings[clientes_telegram]">
						<?php esc_html_e( 'Let customers join:', 'woocommerce-apg-sms-notifications' ); ?>
						<span class="woocommerce-help-tip" data-tip="<?php esc_attr_e( 'Shows a link on the order received page and on the order in My Account. A customer who opens it and presses Start gets the order messages by Telegram.', 'woocommerce-apg-sms-notifications' ); ?>"></span>
					</label>
				</th>
				<td class="forminp forminp-number">
					<input id="apg_sms_settings[clientes_telegram]" name="apg_sms_settings[clientes_telegram]" type="checkbox" value="1" <?php checked( ! empty( $apg_sms_settings['clientes_telegram'] ) ); ?> tabindex="<?php echo esc_attr( $tab++ ); ?>" />
					<?php if ( ! empty( $apg_sms_telegram['bot'] ) ) : ?>
					<p class="description">
						<?php
						// translators: %s: Telegram bot username.
						echo esc_html( sprintf( __( 'Bot: @%s.', 'woocommerce-apg-sms-notifications' ), $apg_sms_telegram['bot'] ) );
						echo ' ';
						echo ! empty( $apg_sms_telegram['webhook'] ) ? esc_html__( 'Connected: customers can join.', 'woocommerce-apg-sms-notifications' ) : esc_html__( 'Not connected yet: save the settings again.', 'woocommerce-apg-sms-notifications' );
						?>
					</p>
					<?php endif; ?>
				</td>
			</tr>
			<?php endif; ?>
		</table>
		</div>
		<?php endif; ?>
		</div>
		<p class="submit">
			<input class="button-primary" type="submit" value="<?php esc_attr_e( 'Save Changes', 'woocommerce-apg-sms-notifications' ); ?>" name="submit" id="submit" tabindex="<?php echo esc_attr( $tab++ ); ?>"/>
		</p>
	</form>
</div>
<script>
	jQuery( document ).ready( function ( $ ) {
		// Las plantillas DLT son de MSG91: sólo cuentan si la casilla marcada es la de la pasarela elegida.
		// Antes valía cualquier casilla .dlt, oculta incluida, y las filas seguían a la vista con otra pasarela.
		var dlt_activo = function () {
			var servicio = $( '.servicio' ).val();

			return servicio ? $( 'tr.' + servicio + ' input.dlt' ).is( ':checked' ) : false; // Sin pasarela SMS no hay plantillas DLT
		};

        // Cambia los campos en función del proveedor de servicios SMS
		$( '.servicio' ).on( 'change', function () {
			control( $( this ).val() );
		} );
		var control = function ( capa ) {
			if ( capa == '' ) {
				capa = $( '.servicio option:selected' ).val();
			}
			var proveedores = new Array();
			<?php 
			foreach ( $listado_de_proveedores as $indice => $valor ) {
				echo 'proveedores[' . wp_json_encode( $indice ) . '] = ' . wp_json_encode( $valor ) . ';' . PHP_EOL;
			}
			?>

			for ( var valor in proveedores ) {
				if ( valor == capa ) {
					$( '.' + capa ).show();
				} else {
					$( '.' + valor ).hide();
				}
			}

			if ( typeof control_dlt === 'function' ) { // En la primera llamada aún no existe: la hace ella misma al final
				control_dlt();
			}
		};
		control( $( '.servicio' ).val() );
                            
		// Cambia los campos en función de los mensajes seleccionados
		$( '.mensajes' ).on( 'change', function () {
			// control_mensajes( $( this ).val() );
			control_dlt();
		} );
		var control_mensajes = function ( capa ) {
			if ( capa == '' ) {
				capa = $( '.mensajes option:selected' ).val();
			}

			var mensajes = new Array();
			<?php 
            foreach ( $listado_de_mensajes as $indice => $valor ) {
                echo 'mensajes[' . wp_json_encode( $indice ) . '] = ' . wp_json_encode( $valor ) . ';' . PHP_EOL;
            }
			?>

			for ( var valor in mensajes ) {
				$( '.' + valor + ',.dlt_' + valor ).hide();
				for ( var valor_capa in capa ) {
					if ( valor == capa[ valor_capa ] || capa[ valor_capa ] == 'todos'  ) {
						$( '.' + valor ).show();
                        if ( dlt_activo() ) {
                            $( '.dlt_' + valor ).show();
                        }
					}
				}
			}
		};

		if ( typeof chosen !== 'undefined' && typeof chosen === "function" ) {
			jQuery( "select.chosen_select" ).chosen();
		}

        // Controla el campo de teléfono del formulario de envío
		$( '.campo_envio' ).hide();
		$( '.envio' ).on( 'change', function () {
			control_envio( '.envio' );
		} );
		var control_envio = function ( capa ) {
			if ( $( capa ).is( ':checked' ) ) {
				$( '.campo_envio' ).show();
			} else {
				$( '.campo_envio' ).hide();
			}
		};
		control_envio( '.envio' );

		// Controla el campo de correo electrónico del formulario de envío
		$( '.campo_debug' ).hide();
		$( '.debug' ).on( 'change', function () {
			control_debug( '.debug' );
		} );
		var control_debug = function ( capa ) {
			if ( $( capa ).is( ':checked' ) ) {
				$( '.campo_debug' ).show();
			} else {
				$( '.campo_debug' ).hide();
			}
		};
		control_debug( '.debug' );

		<?php if ( ! empty( $listado_de_estados ) ) : // Comprueba la existencia de estados personalizados ?>
		// Cambia los campos en función de los estados personalizados seleccionados
		$( '.estados_personalizados' ).on( 'change', function () {
			// control_personalizados( $( this ).val() );
			control_dlt();
		} );
		var control_personalizados = function ( capa ) {
			var estados = new Array();
		<?php 
			foreach ( $listado_de_estados as $valor ) {
				echo 'estados[' . wp_json_encode( $valor ) . '] = ' . wp_json_encode( $valor ) . ';' . PHP_EOL;
			}
		?>

			for ( var valor in estados ) {
				$( '.' + valor + ',.dlt_' + valor ).hide();
				for ( var valor_capa in capa ) {
					if ( valor == capa[ valor_capa ] ) {
						$( '.' + valor ).show();
                        if ( dlt_activo() ) {
                            $( '.dlt_' + valor ).show();
                        }
					}
				}
			}
		};
		<?php endif; ?>

        // Muestra los campos DLT
		$( '.mensaje_dlt' ).hide();        
		$( '.dlt' ).on( 'change', function () {
			control_dlt();
		} );
		var control_dlt = function () {
			if ( dlt_activo() ) {
				$( '.mensaje_dlt' ).show();
			} else {
                $( '.mensaje_dlt' ).hide();
			}
            $( '.mensajes' ).each( function ( i, selected ) {
                control_mensajes( $( selected ).val() );
            } );
		<?php if ( ! empty( $listado_de_estados ) ) : // Comprueba la existencia de estados personalizados ?>
            $( '.estados_personalizados' ).each( function ( i, selected ) {
                control_personalizados( $( selected ).val() );
            } );
		<?php endif; ?>
		};
		control_dlt();
    } );
</script>
