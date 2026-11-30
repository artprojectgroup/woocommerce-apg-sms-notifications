/**
 * Pantalla de ajustes de WC - APG SMS Notifications: muestra u oculta los campos de la pasarela
 * elegida en cada canal, los mensajes elegidos con sus plantillas DLT y de WhatsApp, los canales
 * (WhatsApp, Telegram) y, en una red, todos los ajustes propios cuando el sitio usa los de la red.
 */
( function ( $ ) {
	'use strict';

	$( function () {
		// Pestaña SMS: los campos de la pasarela elegida, los mensajes elegidos y sus plantillas DLT,
		// que sólo cuentan si está marcada la casilla DLT de esa pasarela (MSG91, Moplet).
		function sms() {
			var $servicio = $( 'select.servicio' );
			var elegida   = $servicio.val();
			var dlt       = elegida ? $( '#apg-sms-pestana-sms tr.' + elegida + ' input.dlt' ).is( ':checked' ) : false;
			var mensajes  = $( 'select.mensajes' ).val() || [];
			var todos     = ! mensajes.length || -1 !== mensajes.indexOf( 'todos' ); // Sin nada elegido se envían todos
			var estados   = $( 'select.estados_personalizados' ).val() || [];

			$servicio.find( 'option' ).each( function () {
				var valor = $( this ).val();

				if ( valor ) {
					$( '#apg-sms-pestana-sms tr.' + valor ).toggle( valor === elegida );
				}
			} );
			$( 'select.mensajes option' ).each( function () {
				var clave   = $( this ).val();
				var visible = todos || -1 !== mensajes.indexOf( clave );

				if ( 'todos' !== clave ) {
					$( '#apg-sms-pestana-sms tr.' + clave ).toggle( visible );
					$( '#apg-sms-pestana-sms tr.dlt_' + clave ).toggle( visible && dlt );
				}
			} );
			$( 'tr.apg-sms-estado, tr.apg-sms-estado-dlt' ).each( function () {
				var $fila   = $( this );
				var visible = -1 !== estados.indexOf( String( $fila.data( 'estado' ) ) );

				$fila.toggle( visible && ( $fila.hasClass( 'apg-sms-estado' ) || dlt ) );
			} );
			$( 'tr.campo_envio' ).toggle( $( 'input.envio' ).is( ':checked' ) );
			$( 'tr.campo_debug' ).toggle( $( 'input.debug' ).is( ':checked' ) );
		}

		$( 'select.servicio, select.mensajes, select.estados_personalizados' ).on( 'change', sms );
		$( '#apg-sms-pestana-sms' ).on( 'change', 'input.dlt, input.envio, input.debug', sms );
		sms();

		// Cada canal: sin su casilla marcada, solo se ve la casilla.
		function canal( $tabla ) {
			var activo = $tabla.find( 'input.apg-canal' ).is( ':checked' );

			$tabla.find( 'tr' ).slice( 1 ).toggle( activo );
			if ( activo ) {
				pasarela( $tabla.find( 'select.apg-pasarela' ) );
				elegidos();
			}
		}

		// Plantillas de WhatsApp: sólo las de los mensajes y estados personalizados elegidos en la
		// pestaña SMS, porque lo que no está elegido no se envía por ningún canal. Sin nada elegido en
		// los mensajes, se envían todos.
		function elegidos() {
			var mensajes = $( 'select.mensajes' ).val() || [];
			var estados  = $( 'select.estados_personalizados' ).val() || [];
			var todos    = ! mensajes.length || -1 !== mensajes.indexOf( 'todos' );

			$( 'tr.apg-whatsapp-mensaje, tr.apg-whatsapp-estado' ).each( function () {
				var $fila  = $( this );
				var clave  = String( $fila.data( 'clave' ) );
				var activo = $fila.closest( 'table' ).find( 'input.apg-canal' ).is( ':checked' ); // Canal apagado: todo oculto.
				var visible = $fila.hasClass( 'apg-whatsapp-estado' ) ? -1 !== estados.indexOf( clave ) : ( todos || -1 !== mensajes.indexOf( clave ) );

				$fila.toggle( activo && visible );
			} );
		}

		$( 'select.mensajes, select.estados_personalizados' ).on( 'change', elegidos );

		// Dentro de un canal, solo los campos de la pasarela elegida.
		function pasarela( $selector ) {
			if ( ! $selector.length ) {
				return;
			}
			var elegida = $selector.val();

			$selector.find( 'option' ).each( function () {
				var valor = $( this ).val();

				if ( valor !== elegida ) {
					$selector.closest( 'table' ).find( 'tr.' + valor ).hide();
				}
			} );
			$selector.closest( 'table' ).find( 'tr.' + elegida ).show();
		}

		$( 'table.apg-tabla-canal' ).each( function () {
			var $tabla = $( this );

			$tabla.on( 'change', 'input.apg-canal', function () {
				canal( $tabla );
			} );
			$tabla.on( 'change', 'select.apg-pasarela', function () {
				pasarela( $( this ) );
			} );
			canal( $tabla );
		} );

		// Pestañas SMS, WhatsApp y Telegram. Son un solo formulario: guardar guarda las tres. Sin
		// JavaScript se ven las tres seguidas, porque la clase apg-con-pestanas la pone este código.
		var $pestanas = $( '.apg-pestanas' );

		function pestana( nombre ) {
			var $enlace = $pestanas.find( 'a[data-pestana="' + nombre + '"]' );

			if ( ! $enlace.length ) {
				$enlace = $pestanas.find( 'a' ).first();
				nombre  = $enlace.data( 'pestana' );
			}
			$pestanas.find( 'a' ).removeClass( 'nav-tab-active' ).attr( 'aria-selected', 'false' );
			$enlace.addClass( 'nav-tab-active' ).attr( 'aria-selected', 'true' );
			$( '.apg-pestana' ).removeClass( 'apg-pestana-visible' );
			$( '.apg-pestana[data-pestana="' + nombre + '"]' ).addClass( 'apg-pestana-visible' );
			$( 'input.apg-pestana-activa' ).val( nombre );

			// Al guardar, options.php vuelve a la dirección de _wp_http_referer: se lleva la pestaña.
			var $referer = $( 'input[name="_wp_http_referer"]' );
			if ( $referer.length ) {
				$referer.val( $referer.val().split( '#' )[ 0 ] + '#apg-sms-pestana-' + nombre );
			}
		}

		if ( $pestanas.length ) {
			$( '.apg-ajustes-propios' ).addClass( 'apg-con-pestanas' );
			$pestanas.on( 'click', 'a', function ( evento ) {
				evento.preventDefault();
				pestana( $( this ).data( 'pestana' ) );
				if ( window.history && window.history.replaceState ) {
					window.history.replaceState( null, '', '#apg-sms-pestana-' + $( this ).data( 'pestana' ) );
				}
			} );
			pestana( ( window.location.hash || '' ).replace( '#apg-sms-pestana-', '' ) || 'sms' );
		}

		// Red: si el sitio usa los ajustes de la red, los propios no se editan.
		function red() {
			$( '.apg-ajustes-propios' ).toggle( ! $( 'input.apg-red' ).is( ':checked' ) );
		}

		if ( $( 'input.apg-red' ).length ) {
			$( 'input.apg-red' ).on( 'change', red );
			red();
		}
	} );
}( jQuery ) );
