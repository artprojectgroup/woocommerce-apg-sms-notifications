<?php
// Igual no deberías poder abrirme
defined( 'ABSPATH' ) || exit;

global $apg_sms_settings;

// Listado de proveedores SMS
$listado_de_proveedores = apg_sms_proveedores_disponibles();
asort( $listado_de_proveedores, SORT_NATURAL | SORT_FLAG_CASE ); // Ordena alfabeticamente los proveedores

// Campos necesarios para cada proveedor
$campos_de_proveedores = apg_sms_campos_de_cada_proveedor();

// Opciones de campos de seleccion de los proveedores
$opciones_de_proveedores = apg_sms_opciones_de_cada_campo();

// Campos de verificacion
$verificacion_de_proveedores = apg_sms_campos_de_verificacion();

// Estados de pedido que añaden otros plugins: los de WooCommerce ya tienen su mensaje propio, y el borrador del checkout no es un pedido
$listado_de_estados = [];
foreach ( wc_get_order_statuses() as $clave_de_estado => $nombre_de_estado ) {
	$estado = ( 0 === strpos( $clave_de_estado, 'wc-' ) ) ? substr( $clave_de_estado, 3 ) : $clave_de_estado;
	if ( ! in_array( $estado, [ 'pending', 'failed', 'on-hold', 'processing', 'completed', 'refunded', 'cancelled', 'checkout-draft' ], true ) ) {
		$listado_de_estados[ $nombre_de_estado ] = $estado;
	}
}

// Listado de mensajes personalizados
$listado_de_mensajes = apg_sms_listado_de_mensajes_disponibles();

/**
 * Pinta el campo select con el listado de proveedores.
 *
 * @param array<string,string> $listado_de_proveedores Listado de proveedores.
 * @return void
 */
function apg_sms_listado_de_proveedores( $listado_de_proveedores ) {
	global $apg_sms_settings;

	$chequea = isset( $apg_sms_settings['servicio'] ) ? $apg_sms_settings['servicio'] : '';
	// Ninguna: la tienda avisa sólo por WhatsApp o por Telegram. Se guarda vacía, como si no estuviera configurada.
	echo '<option value=""' . selected( $chequea, '', false ) . '>' . esc_html__( 'None', 'woocommerce-apg-sms-notifications' ) . '</option>' . PHP_EOL;
	foreach ( $listado_de_proveedores as $valor => $proveedor ) {
		echo '<option value="' . esc_attr( $valor ) . '"' . selected( $chequea, $valor, false ) . '>' . esc_html( $proveedor ) . '</option>' . PHP_EOL;
	}
}

/**
 * Pasarelas que sólo admiten HTTP sin cifrar.
 *
 * Adlinks Labs y Moplet sirven HTTPS con un certificado caducado el 9 de enero de 2021 y emitido
 * para otro dominio (CN=www.walkover.in), así que wp_remote_get() lo rechaza y el envío tiene que
 * ir por HTTP (proveedores.php). Comprobado de nuevo el 4 de diciembre de 2026. Si alguna renueva
 * el certificado, se pasa su URL a HTTPS y se quita de esta lista.
 *
 * @return string[] Claves de las pasarelas.
 */
function apg_sms_pasarelas_sin_cifrar() {
	return [ 'adlinks', 'moplet' ];
}

/**
 * Pinta los campos de los proveedores.
 *
 * @param array<string,string> $listado_de_proveedores    Listado de proveedores.
 * @param array<string,array>  $campos_de_proveedores     Campos por proveedor.
 * @param array<string,array>  $opciones_de_proveedores   Opciones por proveedor.
 * @param array<int,string>    $verificacion_de_proveedores Campos tipo checkbox.
 * @return void
 */
function apg_sms_campos_de_proveedores( $listado_de_proveedores, $campos_de_proveedores, $opciones_de_proveedores, $verificacion_de_proveedores ) {
	global $apg_sms_settings;

	$contrasenas = apg_sms_campos_de_contrasena();
	foreach ( $listado_de_proveedores as $valor => $proveedor ) {
		if ( empty( $campos_de_proveedores[ $valor ] ) ) { // Una pasarela de terceros puede no pedir nada aquí (credenciales en wp-config.php)
			continue;
		}
		if ( in_array( $valor, apg_sms_pasarelas_sin_cifrar(), true ) ) { // La fila lleva la clase de la pasarela: ajustes.js la muestra sólo cuando está elegida
			echo '
  <tr valign="top" class="' . esc_attr( $valor ) . '">
	<td colspan="2" class="apg-sms-sin-cifrar"><div class="notice notice-warning inline"><p>' . esc_html(
				sprintf(
					// translators: %s: SMS gateway name.
					__( '%s only accepts connections without encryption, because its security certificate expired years ago. The authentication key, your customers\' phone numbers and the text of every message travel unencrypted over the Internet. If you can, choose another gateway.', 'woocommerce-apg-sms-notifications' ),
					$proveedor
				)
			) . '</p></div></td>
  </tr>
			';
		}
		foreach ( $campos_de_proveedores[ $valor ] as $valor_campo => $campo ) {
			$campo_label    = ucfirst( $campo );
			$descripcion    = apg_sms_descripcion_de_campo( $valor_campo ); // Las pasarelas del contrato pueden explicar su campo
			// translators: 1: Field label, 2: Provider name.
			$tooltip_cuenta = '' !== $descripcion ? $descripcion : sprintf( __( 'The %1$s for your account in %2$s', 'woocommerce-apg-sms-notifications' ), $campo, $proveedor );
			$tipo_de_campo  = in_array( $valor_campo, $contrasenas, true ) ? 'password' : 'text';
			if ( array_key_exists( $valor_campo, $opciones_de_proveedores ) ) { // Campo select
				echo '
  <tr valign="top" class="' . esc_attr( $valor ) . '"><!-- ' . esc_html( $proveedor ) . ' -->
	<th scope="row" class="titledesc"> <label for="apg_sms_settings[' . esc_attr( $valor_campo ) . ']">' . esc_html( $campo_label ) . ':' . '
	  <span class="woocommerce-help-tip" data-tip="' . esc_attr( $tooltip_cuenta ) . '"></span></label></th>
	<td class="forminp forminp-number"><select class="wc-enhanced-select" id="apg_sms_settings[' . esc_attr( $valor_campo ) . ']" name="apg_sms_settings[' . esc_attr( $valor_campo ) . ']">
				';
				foreach ( $opciones_de_proveedores[$valor_campo] as $valor_opcion => $opcion ) {
					$seleccion = isset( $apg_sms_settings[ $valor_campo ] ) ? $apg_sms_settings[ $valor_campo ] : '';
					echo '<option value="' . esc_attr( $valor_opcion ) . '"' . selected( $seleccion, $valor_opcion, false ) . '>' . esc_html( $opcion ) . '</option>' . PHP_EOL;
				}
				echo '          </select></td>
  </tr>
				';
			} elseif ( in_array( $valor_campo, $verificacion_de_proveedores, true ) ) { // Campo checkbox
                $dlt_class  = ( strpos( $valor_campo, 'dlt_' ) !== false ) ? 'dlt' : '';
                $chequea    = isset( $apg_sms_settings[ $valor_campo ] ) ? $apg_sms_settings[ $valor_campo ] : '';
				echo '
  <tr valign="top" class="' . esc_attr( $valor ) . '"><!-- ' . esc_html( $proveedor ) . ' -->
	<th scope="row" class="titledesc"> <label for="apg_sms_settings[' . esc_attr( $valor_campo ) . ']">' . esc_html( $campo_label ) . ':' . '
	  <span class="woocommerce-help-tip" data-tip="' . esc_attr( $tooltip_cuenta ) . '"></span></label></th>
	<td class="forminp forminp-number"><input type="checkbox" class="' . esc_attr( $dlt_class ) . '" id="apg_sms_settings[' . esc_attr( $valor_campo ) . ']" name="apg_sms_settings[' . esc_attr( $valor_campo ) . ']" value="1"' . checked( $chequea, 1, false ) . ' ></td>
  </tr>
				';
            } else { // Campo input
				echo '
  <tr valign="top" class="' . esc_attr( $valor ) . '"><!-- ' . esc_html( $proveedor ) . ' -->
	<th scope="row" class="titledesc"> <label for="apg_sms_settings[' . esc_attr( $valor_campo ) . ']">' . esc_html( $campo_label ) . ':' . '
	  <span class="woocommerce-help-tip" data-tip="' . esc_attr( $tooltip_cuenta ) . '"></span></label></th>
	<td class="forminp forminp-number"><input type="' . esc_attr( $tipo_de_campo ) . '" autocomplete="off" id="apg_sms_settings[' . esc_attr( $valor_campo ) . ']" name="apg_sms_settings[' . esc_attr( $valor_campo ) . ']" size="50" value="' . ( isset( $apg_sms_settings[ $valor_campo ] ) ? esc_attr( $apg_sms_settings[ $valor_campo ] ) : '' ) . '" /></td>
  </tr>
				';
			}
		}
	}
}

/**
 * Pinta los campos del formulario de envio.
 *
 * @return void
 */
function apg_sms_campos_de_envio() {
	global $apg_sms_settings;

	$pais					= new WC_Countries();
	$campos					= $pais->get_address_fields( $pais->get_base_country(), 'shipping_' ); // Campos ordinarios
	$campos_personalizados	= apply_filters( 'woocommerce_checkout_fields', [ 'billing' => $pais->get_address_fields( $pais->get_base_country(), 'billing_' ), 'shipping' => $campos, 'account' => [], 'order' => [] ] ); // Con la forma que esperan quienes lo filtran
	if ( isset( $campos_personalizados[ 'shipping' ] ) && is_array( $campos_personalizados[ 'shipping' ] ) ) {
		$campos += $campos_personalizados[ 'shipping' ];
	}
	foreach ( $campos as $valor => $campo ) {
		$seleccion = isset( $apg_sms_settings['campo_envio'] ) ? $apg_sms_settings['campo_envio'] : '';
		if ( isset( $campo[ 'label' ] ) ) {
			echo '<option value="' . esc_attr( $valor ) . '"' . selected( $seleccion, $valor, false ) . '>' . esc_html( $campo['label'] ) . '</option>' . PHP_EOL;
		}
	}
}

/**
 * Pinta el campo select con el listado de estados de pedido.
 *
 * @param array<string,string> $listado_de_estados Listado de estados.
 * @return void
 */
function apg_sms_listado_de_estados( $listado_de_estados ) {
	global $apg_sms_settings;

	foreach ( $listado_de_estados as $nombre_de_estado => $estado ) {
		$seleccionados = isset( $apg_sms_settings['estados_personalizados'] ) ? (array) $apg_sms_settings['estados_personalizados'] : array();
		$chequea       = in_array( $estado, $seleccionados, true );
		echo '<option value="' . esc_attr( $estado ) . '"' . selected( $chequea, true, false ) . '>' . esc_html( $nombre_de_estado ) . '</option>' . PHP_EOL;
	}
}

/**
 * Pinta el campo select con el listado de mensajes personalizados.
 *
 * @param array<string,string> $listado_de_mensajes Listado de mensajes.
 * @return void
 */
function apg_sms_listado_de_mensajes( $listado_de_mensajes ) {
	global $apg_sms_settings;
	
	$chequeado = false;
	foreach ( $listado_de_mensajes as $valor => $mensaje ) {
		if ( isset( $apg_sms_settings[ 'mensajes' ] ) && in_array( $valor, (array) $apg_sms_settings[ 'mensajes' ], true ) ) {
			$chequea	= true;
			$chequeado	= true;
		} else {
			$chequea	= false;
		}
		$texto    = ( ! isset( $apg_sms_settings['mensajes'] ) && $valor === 'todos' && ! $chequeado );
		$selected = ( $chequea || $texto );
		echo '<option value="' . esc_attr( $valor ) . '"' . selected( $selected, true, false ) . '>' . esc_html( $mensaje ) . '</option>' . PHP_EOL;
	}
}

/**
 * Pinta los campos de mensajes personalizados.
 *
 * @param string              $campo           Identificador del campo.
 * @param string              $campo_cliente   Texto personalizado guardado.
 * @param array<string,string> $listado_de_mensajes Listado de mensajes.
 * @return void
 */
function apg_sms_campo_de_mensaje_personalizado( $campo, $campo_cliente, $listado_de_mensajes ) {
    global $apg_sms_settings;

    // Textos por defecto. Sin escapar: se escapan una sola vez, al pintarlos
    // Listado de mensajes personalizados
    $listado_de_mensajes_personalizados = [
		// translators: %1$s: Order number.
		'mensaje_pedido'     => __( 'Order No. %1$s received on ', 'woocommerce-apg-sms-notifications' ),
		// translators: %1$s: Order number.
		'mensaje_pendiente'  => __( 'Thank you for shopping with us! Your order No. %1$s is now: ', 'woocommerce-apg-sms-notifications' ),
		// translators: %1$s: Order number.
		'mensaje_fallido'    => __( 'Thank you for shopping with us! Your order No. %1$s is now: ', 'woocommerce-apg-sms-notifications' ),
		// translators: 1: Order number, 2: Order date.
		'mensaje_recibido'   => __( 'Your order No. %1$s is received on %2$s. Thank you for shopping with us!', 'woocommerce-apg-sms-notifications' ),
		// translators: %1$s: Order number.
		'mensaje_procesando' => __( 'Thank you for shopping with us! Your order No. %1$s is now: ', 'woocommerce-apg-sms-notifications' ),
		// translators: %1$s: Order number.
		'mensaje_completado' => __( 'Thank you for shopping with us! Your order No. %1$s is now: ', 'woocommerce-apg-sms-notifications' ),
		// translators: %1$s: Order number.
		'mensaje_devuelto'   => __( 'Thank you for shopping with us! Your order No. %1$s is now: ', 'woocommerce-apg-sms-notifications' ),
		// translators: %1$s: Order number.
		'mensaje_cancelado'  => __( 'Thank you for shopping with us! Your order No. %1$s is now: ', 'woocommerce-apg-sms-notifications' ),
		// translators: %1$s: Order number.
		'mensaje_nota'       => __( 'A note has just been added to your order No. %1$s: ', 'woocommerce-apg-sms-notifications' ),
    ];

    // Listado de textos personalizados
    $listado_de_textos_personalizados = [
		'mensaje_pendiente'  => __( 'Pending', 'woocommerce-apg-sms-notifications' ),
		'mensaje_fallido'    => __( 'Failed', 'woocommerce-apg-sms-notifications' ),
		'mensaje_procesando' => __( 'Processing', 'woocommerce-apg-sms-notifications' ),
		'mensaje_completado' => __( 'Completed', 'woocommerce-apg-sms-notifications' ),
		'mensaje_devuelto'   => __( 'Refunded', 'woocommerce-apg-sms-notifications' ),
		'mensaje_cancelado'  => __( 'Cancelled', 'woocommerce-apg-sms-notifications' ),
    ];

    if ( 'mensaje_pedido' === $campo ) {
        $texto  = ! empty( $campo_cliente ) ? $campo_cliente : sprintf( $listado_de_mensajes_personalizados[ $campo ], '%id%' ) . '%shop_name%.';
    } elseif ( 'mensaje_recibido' === $campo ) {
        $texto  = ! empty( $campo_cliente ) ? $campo_cliente : sprintf( $listado_de_mensajes_personalizados[ $campo ], '%id%', '%shop_name%' );
    } elseif ( 'mensaje_nota' === $campo ) {
        $texto  = ! empty( $campo_cliente ) ? $campo_cliente : sprintf( $listado_de_mensajes_personalizados[ $campo ], '%id%' ) . '%note%';
    } else {
        $texto  = ! empty( $campo_cliente ) ? $campo_cliente : sprintf( $listado_de_mensajes_personalizados[ $campo ], '%id%' ) . $listado_de_textos_personalizados[ $campo ] . '.';
    }
    
    // Listado de mensajes personalizados - DLT
    $listado_de_mensajes_dlt = [
		'mensaje_pedido'     => __( 'Owner custom message template ID', 'woocommerce-apg-sms-notifications' ),
		'mensaje_pendiente'  => __( 'Order pending custom message template ID', 'woocommerce-apg-sms-notifications' ),
		'mensaje_fallido'    => __( 'Order failed custom message template ID', 'woocommerce-apg-sms-notifications' ),
		'mensaje_recibido'   => __( 'Order on-hold custom message template ID', 'woocommerce-apg-sms-notifications' ),
		'mensaje_procesando' => __( 'Order processing custom message template ID', 'woocommerce-apg-sms-notifications' ),
		'mensaje_completado' => __( 'Order completed custom message template ID', 'woocommerce-apg-sms-notifications' ),
		'mensaje_devuelto'   => __( 'Order refunded custom message template ID', 'woocommerce-apg-sms-notifications' ),
		'mensaje_cancelado'  => __( 'Order cancelled custom message template ID', 'woocommerce-apg-sms-notifications' ),
		'mensaje_nota'       => __( 'Notes custom message template ID', 'woocommerce-apg-sms-notifications' ),
    ];
    
    $texto_dlt  = isset( $apg_sms_settings[ 'dlt_' . $campo ] ) ? $apg_sms_settings[ 'dlt_' . $campo ] : '';
    
    // translators: The %%tokens%% below are placeholders the user can add to SMS templates.
    $ayuda_variables = apg_sms_ayuda_de_variables( __( 'You can customize your message. Remember that you can use these variables: %%id%%, %%order_key%%, %%billing_first_name%%, %%billing_last_name%%, %%billing_company%%, %%billing_address_1%%, %%billing_address_2%%, %%billing_city%%, %%billing_postcode%%, %%billing_country%%, %%billing_state%%, %%billing_email%%, %%billing_phone%%, %%shipping_first_name%%, %%shipping_last_name%%, %%shipping_company%%, %%shipping_address_1%%, %%shipping_address_2%%, %%shipping_city%%, %%shipping_postcode%%, %%shipping_country%%, %%shipping_state%%, %%shipping_method%%, %%shipping_method_title%%, %%payment_method%%, %%payment_method_title%%, %%order_discount%%, %%cart_discount%%, %%order_tax%%, %%order_shipping%%, %%order_shipping_tax%%, %%order_total%%, %%status%%, %%prices_include_tax%%, %%tax_display_cart%%, %%display_totals_ex_tax%%, %%display_cart_ex_tax%%, %%order_date%%, %%modified_date%%, %%customer_message%%, %%customer_note%%, %%post_status%%, %%shop_name%%, %%order_product%% and %%note%%.', 'woocommerce-apg-sms-notifications' ) );
	// translators: %s: Custom message label.
	$etiqueta_mensaje = sprintf( __( '%s:', 'woocommerce-apg-sms-notifications' ), $listado_de_mensajes[ $campo ] );
	// translators: %s: Custom message label.
	$etiqueta_dlt = sprintf( __( '%s:', 'woocommerce-apg-sms-notifications' ), $listado_de_mensajes_dlt[ $campo ] );
	// translators: %s: Message or order status label.
	$tooltip_dlt = sprintf( __( 'Template ID for %s', 'woocommerce-apg-sms-notifications' ), $listado_de_mensajes[ $campo ] );

    echo '
        <tr valign="top" class="' . esc_attr( $campo ) . '">
            <th scope="row" class="titledesc">
                <label for="apg_sms_settings[' . esc_attr( $campo ) . ']">
                    ' . esc_html( $etiqueta_mensaje ) . '
                    <span class="woocommerce-help-tip" data-tip="' . esc_attr( $ayuda_variables ) . '"></span>
                </label>
            </th>
            <td class="forminp forminp-number"><textarea id="apg_sms_settings[' . esc_attr( $campo ) . ']" name="apg_sms_settings[' . esc_attr( $campo ) . ']" cols="50" rows="5">' . esc_textarea( $texto ) . '</textarea>
            </td>
        </tr>
        <tr valign="top" class="mensaje_dlt dlt_' . esc_attr( $campo ) . '">
            <th scope="row" class="titledesc">
                <label for="apg_sms_settings[dlt_' . esc_attr( $campo ) . ']">
                    ' . esc_html( $etiqueta_dlt ) . '
                    <span class="woocommerce-help-tip" data-tip="' . esc_attr( $tooltip_dlt ) . '"></span>
                </label>
            </th>
            <td class="forminp forminp-number"><input type="text" id="apg_sms_settings[dlt_' . esc_attr( $campo ) . ']" name="apg_sms_settings[dlt_' . esc_attr( $campo ) . ']" size="50" value="' . esc_attr( $texto_dlt ) . '"/>
            </td>
        </tr>';
}

/**
 * Pinta la plantilla de WhatsApp de un mensaje: nombre, idioma y un parametro por linea.
 *
 * La fila lleva el tipo (mensaje o estado) y su clave para que ajustes.js la muestre sólo cuando
 * ese mensaje o ese estado personalizado están elegidos en la pestaña SMS, igual que allí: lo que no
 * está elegido no se envía por ningún canal.
 *
 * @param string $clave    Clave del mensaje (mensaje_recibido, un estado personalizado...).
 * @param string $etiqueta Nombre del mensaje.
 * @param string $tipo     mensaje o estado.
 * @return void
 */
function apg_sms_campo_de_plantilla_whatsapp( $clave, $etiqueta, $tipo = 'mensaje' ) {
	global $apg_sms_settings;

	$plantilla  = isset( $apg_sms_settings[ 'whatsapp_plantilla_' . $clave ] ) ? $apg_sms_settings[ 'whatsapp_plantilla_' . $clave ] : '';
	$idioma     = isset( $apg_sms_settings[ 'whatsapp_idioma_' . $clave ] ) ? $apg_sms_settings[ 'whatsapp_idioma_' . $clave ] : '';
	$parametros = isset( $apg_sms_settings[ 'whatsapp_parametros_' . $clave ] ) ? $apg_sms_settings[ 'whatsapp_parametros_' . $clave ] : '';
	$tipo       = 'estado' === $tipo ? 'estado' : 'mensaje';
	?>
	<tr valign="top" class="apg-canal-whatsapp apg-whatsapp-<?php echo esc_attr( $tipo ); ?>" data-clave="<?php echo esc_attr( $clave ); ?>">
		<th scope="row" class="titledesc">
			<label for="apg_sms_settings[whatsapp_plantilla_<?php echo esc_attr( $clave ); ?>]"><?php echo esc_html( $etiqueta ); ?>:</label>
		</th>
		<td class="forminp">
			<input type="text" class="regular-text" id="apg_sms_settings[whatsapp_plantilla_<?php echo esc_attr( $clave ); ?>]" name="apg_sms_settings[whatsapp_plantilla_<?php echo esc_attr( $clave ); ?>]" value="<?php echo esc_attr( $plantilla ); ?>" placeholder="<?php esc_attr_e( 'template name', 'woocommerce-apg-sms-notifications' ); ?>" aria-label="<?php esc_attr_e( 'Template name', 'woocommerce-apg-sms-notifications' ); ?>" />
			<input type="text" class="small-text" name="apg_sms_settings[whatsapp_idioma_<?php echo esc_attr( $clave ); ?>]" value="<?php echo esc_attr( $idioma ); ?>" placeholder="es" aria-label="<?php esc_attr_e( 'Template language', 'woocommerce-apg-sms-notifications' ); ?>" />
			<br />
			<textarea name="apg_sms_settings[whatsapp_parametros_<?php echo esc_attr( $clave ); ?>]" cols="50" rows="3" placeholder="%billing_first_name%&#10;%id%" aria-label="<?php esc_attr_e( 'Template parameters, one per line', 'woocommerce-apg-sms-notifications' ); ?>"><?php echo esc_textarea( $parametros ); ?></textarea>
		</td>
	</tr>
	<?php
}

/**
 * Texto de ayuda con la lista de variables. La cadena traducible las escribe como %%id%% (los
 * traductores la tratan como de printf), pero en el mensaje se escriben %id%.
 *
 * @param string $texto Cadena ya traducida.
 * @return string
 */
function apg_sms_ayuda_de_variables( $texto ) {
	return str_replace( '%%', '%', $texto );
}
