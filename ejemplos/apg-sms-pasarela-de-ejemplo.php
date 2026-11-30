<?php
/**
 * Plugin Name: WC - APG SMS Notifications - Example Gateway
 * Description: Example SMS gateway for WC - APG SMS Notifications. Copy this file to wp-content/plugins/, rename the class, the identifier and the setting keys, and adapt send() to your provider's API.
 * Version: 1.0.0
 * Requires Plugins: woocommerce-apg-sms-notifications
 * License: GNU General Public License v3 or later
 *
 * EXAMPLE GATEWAY FOR WC - APG SMS NOTIFICATIONS (4.0.0 or later)
 *
 * This file is not loaded by the plugin: it is documentation you can run. It sends SMS through an
 * imaginary JSON API (https://api.example.com/v1/messages) and shows every part of the contract:
 *
 * 1. Register the gateway with the apg_sms_gateways filter: identifier => class name. Require the
 *    class file inside the callback, so APG_SMS_Gateway always exists when the class is declared,
 *    whatever the order in which WordPress loads the plugins.
 * 2. Extend APG_SMS_Gateway and implement get_id(), get_name() and send().
 * 3. Declare your settings in get_fields(). The plugin draws them on its settings page, validates
 *    them when saving (select options are a whitelist) and passes them back to send() in $settings.
 *    Prefix the keys with your identifier so they never collide with another gateway.
 * 4. Say which phone format you want in get_phone_format(): 'e164' (+34600000000), 'international'
 *    (34600000000) or 'zeros' (0034600000000). The plugin normalises the customer's number first.
 * 5. Return true when the provider accepts the message, or a WP_Error with one of the normalised
 *    codes: ERROR_CONFIG, ERROR_HTTP, ERROR_AUTH, ERROR_REJECTED, ERROR_SERVER. The helper request()
 *    already turns network failures, 401/403 and 5xx into the right one. The debug email, the
 *    WooCommerce log (WooCommerce > Status > Logs, source woocommerce-apg-sms-notifications), the
 *    SMS fallback of WhatsApp and the apg_sms_message_sent action all rely on that answer.
 *
 * For a WhatsApp gateway return 'whatsapp' from get_channel() and true from uses_templates(): send()
 * then gets $context['template'] = [ 'name' => ..., 'language' => ..., 'parameters' => [ ... ] ].
 * See includes/pasarelas/class-apg-sms-gateway-whatsapp-cloud.php.
 *
 * @package WC_APG_SMS_Notifications
 */

// Igual no deberias poder abrirme.
defined( 'ABSPATH' ) || exit;

add_filter(
	'apg_sms_gateways',
	function ( $gateways ) {
		if ( ! class_exists( 'APG_SMS_Gateway' ) ) { // WC - APG SMS Notifications is not active.
			return $gateways;
		}

		if ( ! class_exists( 'My_SMS_Gateway' ) ) {
			/**
			 * Example gateway.
			 */
			class My_SMS_Gateway extends APG_SMS_Gateway {

				/**
				 * Unique identifier: lowercase letters, numbers and underscores. Never change it once
				 * published: it is what the settings store.
				 *
				 * @return string
				 */
				public function get_id() {
					return 'my_gateway';
				}

				/**
				 * Name shown in the SMS gateway selector.
				 *
				 * @return string
				 */
				public function get_name() {
					return 'My SMS Gateway';
				}

				/**
				 * Settings fields. Types: text, password, select (with 'options') and checkbox.
				 *
				 * @return array<string,array<string,mixed>>
				 */
				public function get_fields() {
					return [
						'key_my_gateway'    => [
							'label'       => 'API key',
							'type'        => 'password',
							'description' => 'The API key of your account, for example tokenXXX.',
						],
						'sender_my_gateway' => [
							'label' => 'sender ID',
						],
						'region_my_gateway' => [
							'label'   => 'region',
							'type'    => 'select',
							'options' => [
								'eu' => 'Europe',
								'us' => 'United States',
							],
						],
					];
				}

				/**
				 * The provider wants the number with the + sign.
				 *
				 * @return string
				 */
				public function get_phone_format() {
					return 'e164';
				}

				/**
				 * Sends one message.
				 *
				 * @param string              $recipient Phone number in the format of get_phone_format().
				 * @param string              $message   Message, with the variables already replaced.
				 * @param array<string,mixed> $settings  Plugin settings, including the fields above.
				 * @param array<string,mixed> $context   'order' (WC_Order|null), 'message_key', 'owner'.
				 * @return true|WP_Error
				 */
				public function send( $recipient, $message, $settings, $context = [] ) {
					// 1. Required settings: a clear ERROR_CONFIG instead of a call that is bound to fail.
					$configured = $this->require_settings( $settings, [ 'key_my_gateway', 'sender_my_gateway' ] );
					if ( is_wp_error( $configured ) ) {
						return $configured;
					}

					// 2. The host comes from a select field, so it can only be one of its options.
					$host = ( 'us' === $settings['region_my_gateway'] ) ? 'https://us.api.example.com' : 'https://api.example.com';

					// 3. request() already returns ERROR_HTTP, ERROR_AUTH or ERROR_SERVER when it applies.
					$response = $this->request(
						$host . '/v1/messages',
						[
							'headers' => [
								'Authorization' => 'Bearer ' . $settings['key_my_gateway'], // Credentials in a header, never in the URL.
								'Content-Type'  => 'application/json',
							],
							'body'    => wp_json_encode(
								[
									'from' => $settings['sender_my_gateway'],
									'to'   => $recipient,
									'text' => $this->plain_text( $message ), // Without HTML entities.
								]
							),
						]
					);
					if ( is_wp_error( $response ) ) {
						return $response;
					}

					// 4. Everything else is the provider's own answer: read it and normalise it.
					$body = json_decode( wp_remote_retrieve_body( $response ), true );
					if ( empty( $body['id'] ) ) {
						$text = ! empty( $body['error'] ) ? (string) $body['error'] : 'The gateway did not accept the message.';

						return $this->error( self::ERROR_REJECTED, $text, $this->response_data( $response ) );
					}

					return true;
				}
			}
		}

		$gateways['my_gateway'] = 'My_SMS_Gateway';

		return $gateways;
	}
);
