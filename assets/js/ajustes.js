/**
 * Pantalla de ajustes de WC - APG SMS Notifications: muestra u oculta los canales (WhatsApp,
 * Telegram), los campos de la pasarela elegida en cada canal y, en una red, todos los ajustes
 * propios cuando el sitio usa los de la red.
 */
( function ( $ ) {
	'use strict';

	$( function () {
		// Cada canal: sin su casilla marcada, solo se ve la casilla.
		function canal( $tabla ) {
			var activo = $tabla.find( 'input.apg-canal' ).is( ':checked' );

			$tabla.find( 'tr' ).slice( 1 ).toggle( activo );
			if ( activo ) {
				pasarela( $tabla.find( 'select.apg-pasarela' ) );
			}
		}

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
