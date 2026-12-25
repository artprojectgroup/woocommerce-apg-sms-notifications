=== WC - APG SMS Notifications ===
Contributors: artprojectgroup
Donate link: https://artprojectgroup.com/shop/donation
Tags: SMS notifications, SMS gateway, SMS messages
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 4.0.3
WC requires at least: 5.6
WC tested up to: 11.3.1
License: GNU General Public License v3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Add to your WooCommerce store SMS notifications to your customers when the order status changes.

== Description ==
**IMPORTANT: *WC - APG SMS Notifications* requires WooCommerce 2.1.0 or higher.**

**NOTE: WooCommerce - APG SMS Notifications is now called *WC - APG SMS Notifications*.**

**WC - APG SMS Notifications** adds to your WooCommerce store the possibility of sending SMS notifications to customers every time the order status changes. Also notifies the owner, if desired, when the store has a new order.

= Features =
* Support multiple SMS gateways:
 * [Adlinks Labs](http://adlinks.websmsc.com/).
 * [Altiria](https://www.altiria.com/).
 * [BulkGate](https://www.bulkgate.com/).
 * [BulkSMS](http://www.bulksms.com/).
 * [Clickatell](https://www.clickatell.com/).
 * [Clockwork](https://www.clockworksms.com/).
 * [Faraz SMS](https://farazsms.com).
 * [iSMS Malaysia](http://www.isms.com.my/).
 * [LabsMobile](https://www.labsmobile.com/es).
 * [Moplet](https://moplet.com).
 * [MSG91](https://msg91.com/).
 * [Nexmo](https://www.nexmo.com).
 * [Plivo](https://www.plivo.com/).
 * [Routee](https://www.routee.net).
 * [sendSMS.ro](https://www.sendsms.ro/en/).
 * [SIP Discount](https://www.sipdiscount.com/dashboard).
 * [SMS.CX (SMS Connexion)](https://sms.cx).
 * [SMS Discount](https://www.smsdiscount.com/dashboard).
 * [SMS Country](http://www.smscountry.com/).
 * [SMS Lane (Transactional SMS only)](http://www.smslane.com).
 * [Solutions Infini](http://www.solutionsinfini.com/).
 * [Spring Edge](http://springedge.com/).
 * [Twilio](https://www.twilio.com/).
 * [Twizo](https://www.twizo.com).
 * [VoipBuster](https://www.voipbuster.com/dashboard).
 * [VoipBusterPro](https://www.voipbusterpro.com/dashboard).
 * [VoipStunt](https://www.voipstunt.com/dashboard).
* Possibility to inform the owner or owners of the store about new orders.
* Possibility to send, or not, international SMS.
* Possibility to notify the shipping phone number, if it’s different from the billing phone number.
* 100% compatible with [WPML](https://wpml.org/?aid=80296&affiliate_key=m66Ss5ps0xoS) and [Polylang](https://wordpress.org/plugins/polylang/): every message, DLT template ID and WhatsApp template can be translated, and each customer gets them in the language of their order.
* Support for custom order statuses.
* Support for custom order numbers from [WooCommerce Sequential Order Numbers Pro](http://www.woothemes.com/products/sequential-order-numbers-pro/) plugin.
* Normalizes phone numbers to the international E.164 format using the billing country, respecting numbers already written with + or 00. It can be turned off.
* WhatsApp notifications through the WhatsApp Business Cloud API, with approved templates and positional parameters, in addition to SMS or instead of it with SMS as fallback.
* SMS, WhatsApp and Telegram in their own tabs, all three at once if you like, or no SMS gateway at all to send only by WhatsApp or Telegram.
* Telegram notifications: new orders for the owners, and order updates for the customers who join from their order.
* Multisite: each site has its own settings and can use the network ones instead.
* Public gateway API: add any SMS, WhatsApp or Telegram gateway from your own plugin with the *apg_sms_gateways* filter. A documented example gateway is included.
* Public functions *apg_sms_send()* and *apg_sms_channel_ready()* to send one-off messages from other plugins through the configured gateway.
* Failed sends are written in the WooCommerce log, with the phone number hidden.
* Also notifies customers by SMS when a customer note is added.
* All messages are customizable.
* You can choose which messages to send.
* You can delay X minutes the message for on-hold orders. 
* You can schedule a repeat every X hours for on-hold order messages.
* Supports a large number of variables to personalize our messages: %id%, %order_key%, %billing_first_name%, %billing_last_name%, %billing_company%, %billing_address_1%, %billing_address_2%, %billing_city%, %billing_postcode%, %billing_country%, %billing_state%, %billing_email%, %billing_phone%, %shipping_first_name%, %shipping_last_name%, %shipping_company%, %shipping_address_1%, %shipping_address_2%, %shipping_city%, %shipping_postcode%, %shipping_country%, %shipping_state%, %shipping_method%, %shipping_method_title%, %payment_method%, %payment_method_title%, %order_discount%, %cart_discount%, %order_tax%, %order_shipping%, %order_shipping_tax%, %order_total%, %status%, %prices_include_tax%, %tax_display_cart%, %display_totals_ex_tax%, %display_cart_ex_tax%, %order_date%, %modified_date%, %customer_message%, %customer_note%, %post_status%, %shop_name%, %order_product% and %note%.
* You can add your own custom variables.
* Has *apg_sms_message* filter to facilitate the customization of SMS messages from third-party plugins.
* Has *apg_sms_message_return* filter to facilitate the customization of messages once they have been encoded from third-party plugins.
* Has *apg_sms_send_message* filter to prevent sending the SMS messages from third-party plugins.
* Has *apg_sms_normalize_message* filter to prevent SMS message normalization from third-party plugins.
* Has *apg_sms_phone_process* and *apg_sms_phone_return* filters to facilitate the phone number process from third-party plugins.
* Has *apg_sms_phone_e164* and *apg_sms_national_lengths* filters to adjust the phone number normalization.
* Has *apg_sms_whatsapp_template* and *apg_sms_whatsapp_api_version* filters and the *apg_sms_message_sent* action.
* Has *apg_sms_translate_setting*, *apg_sms_order_language* and *apg_sms_owner_language* filters to translate the texts with any other translation plugin.
* Possibility to notify multiple phone numbers via filter *apg_sms_phone_return*.
* Once setup is fully automated.
* Contextual help on the settings page, explaining every setting without leaving the screen.

= Translations =
* Español ([**Art Project Group**](https://artprojectgroup.com/)).
* English ([**Art Project Group**](https://artprojectgroup.com/)).
* French ([**Studios Jurdan**](http://www.jurdan.biz)).

= Technical support =
**Art Project Group** offers [**Technical support**](https://artprojectgroup.com/shop/technical-support) to configure or install ***WC - APG SMS Notifications***.

= Origin =
**WC - APG SMS Notifications** was created following a request from [Chirag Vora](https://profiles.wordpress.org/chirag740) to add to WooCommerce the ability to send notifications about the order status through SMS messages.

= More information =
On our official website you can learn more about [**WC - APG SMS Notifications**](https://artprojectgroup.com/woocommerce-plugins/wc-apg-sms-notifications). 

You can also read the [full documentation](https://artprojectgroup.com/documentation/wc-apg-sms-notifications), with every setting explained one by one.

Or try it right now in the [live demo](https://demos.artprojectgroup.com/woocommerce-apg-sms-notifications/): a complete WordPress that opens in your own browser, with the plugin already installed and set up.

= Comments =
Don’t forget to leave us your comment on:

* [WC - APG SMS Notifications](https://artprojectgroup.com/woocommerce-plugins/wc-apg-sms-notifications) on Art Project Group.
* [Art Project Group](https://www.facebook.com/artprojectgroup) on Facebook.
* [@artprojectgroup](https://x.com/artprojectgroup) on X.

= More plugins =
Remember that you can find more [plugins for WordPress](https://artprojectgroup.com/wordpress-plugins) and more [plugins for WooCommerce](https://artprojectgroup.com/woocommerce-plugins) on [Art Project Group](https://artprojectgroup.com) and our profile on [WordPress](https://profiles.wordpress.org/artprojectgroup/).

= GitHub =
You can follow the development of this plugin on [Github](https://github.com/artprojectgroup/woocommerce-apg-sms-notifications).

== Installation ==
1. You can:
 * Upload the `woocommerce-apg-sms-notifications` folder to `/wp-content/plugins/` directory via FTP. 
 * Upload the full ZIP file via *Plugins -> Add New -> Upload* on your WordPress Administration Panel.
 * Search **WC - APG SMS Notifications** in the search engine available on *Plugins -> Add New* and press *Install Now* button.
2. Activate plugin through *Plugins* menu on WordPress Administration Panel.
3. Set up plugin on *WooCommerce -> SMS Notifications* or through *Settings* button.
4. Ready, now you can enjoy it, and if you like it and find it useful, make a [*donation*](https://artprojectgroup.com/shop/donation).

== Frequently asked questions ==
= How do you set it up? =
To configure the plugin simply add the data provided by each SMS gateway, which vary based on it.

You also need to add the mobile phone number that is linked to the account.

You should specify whether you want, or not, to receive SMS notifications for each new order in the store and whether you want, or not, to send international SMS.

Finally, if desired, the messages to be sent by SMS must be customized.

= Support =
If you need help configuring or installing **WC - APG SMS Notifications**, **Art Project Group** offers its [**Technical Support**](https://artprojectgroup.com/shop/technical-support) service.

*In any case **Art Project Group** does not provide any kind of free technical support.*

== Screenshots ==
1. SMS tab: the gateway, who gets a message and the message for each order status.
2. WhatsApp tab: the WhatsApp Business Cloud API and the approved template of each message.
3. Telegram tab: the bot, the owner chats and customer sign-up from the order.

== Changelog ==
= 4.0.3 =
* Security: choosing Adlinks Labs or Moplet shows a warning in the settings, because those gateways only work without encryption.
= 4.0.2 =
* Every text can be translated with WPML or Polylang: custom status messages, DLT template IDs and WhatsApp templates (name, language and parameters), not only the standard messages, and translations are validated like the original texts.
* Customers get their messages in the language of their order, also when the status is changed from the dashboard or by the on-hold delay and repeat; the owner gets them in the site's main language.
* Fixed Polylang compatibility: the messages were neither registered nor translated.
* The strings are registered whenever the texts change, also from the network settings, after updating the plugin and when WPML or Polylang are activated.
* New apg_sms_translate_setting, apg_sms_order_language and apg_sms_owner_language filters to work with any other translation plugin.
* All the fields on the settings screen have the same width, password fields included, and the WhatsApp and Telegram tabs use the same width as the SMS tab.
= 4.0.1 =
* Fixed the message texts, which gained HTML entities every time the settings were saved.
* Fixed the owner notification: it was not sent with only the owner message selected, and it was sent twice with the on-hold delay.
* Custom order statuses send their message when they are selected in their own selector, and only the statuses added by other plugins are listed.
* With no message selected in Send only these messages, all of them are sent, as the settings screen already showed.
* Fixed messages arriving with HTML entities instead of apostrophes and ampersands on some gateways, and credentials with special characters breaking the request.
* Fixed variables and passwords losing the characters after a percent sign when saving, such as %cart_discount%.
* Fixed the shipping mobile field, orders without billing country being treated as international, and the order_product variable cutting accented letters.
* The settings screen shows the saved and error notices, and the variables help shows the right syntax.
* Security: an order's Telegram link can no longer move its notifications to another chat, and the network settings form is hardened.
* The apg_sms_send_message filter also applies to customer notes.
* Minor fixes and code clean-up.
= 4.0.0 =
* Public gateway API: add your own SMS, WhatsApp or Telegram gateway from another plugin with the apg_sms_gateways filter, with a documented example gateway. Altiria and Twilio already use it.
* Fixed the international dial code: numbers are normalized to E.164 using the billing country, numbers typed with + or 00 are kept as they are, and a new setting turns it off.
* New WhatsApp channel (WhatsApp Business Cloud API) with approved templates, in addition to SMS or instead of it with SMS as fallback.
* New Telegram channel: new order messages for the owners and order updates for the customers who join from their order.
* Multisite: network settings that each site can use instead of its own.
* Failed sends are written in WooCommerce > Status > Logs.
* Fixed empty messages when the order status changed from WP-CLI.
* Public functions apg_sms_send() and apg_sms_channel_ready() to send one-off messages from other plugins, with an option to keep the text out of the debug email.
* Fixed the MSG91 DLT template ID fields showing up with other gateways.
* Settings in SMS, WhatsApp and Telegram tabs, and a None option in the SMS gateway selector to send only by WhatsApp or Telegram.
* Compatible with WooCommerce 11.3.1.
= 3.5.1 =
* The links to the website, the documentation, the donation and the support now open in the language of whoever is looking at the screen.
= 3.5.0 =
* Fixed the date of the %order_date% and %modified_date% variables, which left a deprecation warning in the log on every message.
* Compatible with WordPress 7.2 and WooCommerce 11.2.1.

= 3.4.0 =
* Contextual help on the settings page, explaining every setting without leaving the screen.

= 3.3.0 =
* Security: the settings are now validated before being saved, so the gateway host can no longer be pointed at an arbitrary server.
* Security: Altiria now connects over HTTPS, and Twilio authenticates through a header instead of the URL.
* Security: the debug email no longer includes your gateway credentials in clear text.
* Twizo / Silverstreet: the provider's API servers no longer exist, so a dashboard notice now warns anyone using that gateway to switch to another one.
* Fixed a fatal error with Routee and SMS.CX when the gateway was unreachable.
* Fixed custom variables and order dates returning empty with HPOS enabled.
* Fixed several PHP notices with custom order statuses and unconfigured gateways.
* Fixed the settings page not saving for shop managers.
* WPML: detecting WPML no longer relies on a function deprecated since WPML 3.2, so message translations keep working on WPML 5.0.
* Compatibility with WordPress 7.2 and WooCommerce 11.1.0.
= 3.2.0 =
* Removed discontinued SMS gateway: MobTexting (service no longer available).
* Migrated rebranded gateways to their current APIs: Clockwork → TextAnywhere, Solutions Infini → Kaleyra, Twizo → Silverstreet. **These gateways now require credentials from the successor provider.**
* Renamed Nexmo to Vonage (same working endpoint).
* Fixed sendSMS.ro: the password was not being sent.
* Fixed SMS Discount: it was sending to the SIP Discount endpoint.
* Fixed duplicated international dial codes (Dominican Republic, Puerto Rico, Vatican City, etc.).
* Removed obsolete internal gateway references and code cleanup.
* Updated translation template (.pot).
= 3.1.0 =
* Fixed empty order variables (*order_total*, *order_tax*, *order_shipping*, etc.) when HPOS is enabled.
* Compatibility with WordPress 7.0 and WooCommerce 10.9.0.
= 3.0.0 =
* Security improvement.
* Full code compliance with WordPress security standards.
* Small fixes.
= 2.27.0.2 =
* Small fixes.
= 2.27.0.1 =
* Small fixes.
= 2.27.0 =
+ Custom status fixes.
= 2.26.1 =
* Small fixes.
* Removal of obsolete SMS providers.
= 2.26.0.1 =
* Added filter *apg_sms_normalize_message*. 
= 2.26.0 =
* Added HPOS support.
= 2.25.0.1 =
* Header updated.
* Stylesheet updated.
* Screenshot updated.
= 2.25.0 =
* Added support for SMS.CX (SMS Connexion). **Update sponsored by [SMS.CX (SMS Connexion)](https://sms.cx)**.
= 2.24.4.1 =
* Small fixes.
= 2.24.4 =
* Small fixes.
= 2.24.3 =
* Small fixes.
= 2.24.2 =
* Small fixes.
= 2.24.1 =
* Added support for DLT (India) in MSG91. **Update sponsored by [Pawna lake camping](https://pawnacamp.com)**.
* Small fixes.
= 2.24.0.2 =
* Small fixes.
= 2.24.0.1 =
* Small fixes.
= 2.24.0 =
* Fixed a reported vulnerability.
= 2.23.1 =
* Added support for DLT (India) in Moplet. **Update sponsored by [Moplet](https://moplet.com)**.
= 2.23.0 =
* Added support for WhatsApp Message By WA Api. **Update sponsored by [WhatsApp Message By WA Api](https://waapi.co)**.
= 2.22.0 =
* Added support for sendSMS.ro. **Update sponsored by [sendSMS.ro](https://www.sendsms.ro/en/)**.
* Clickatell API update.
* SMS Lane (Transactional SMS only) API update.
= 2.21.0 =
* Added support for Altiria. **Update sponsored by [Altiria](https://www.altiria.com/)**.
= 2.20.0 =
* Small fixes.
* Now you can delay X minutes the message for on-hold orders. **Modification devised by [webdados](https://github.com/artprojectgroup/woocommerce-apg-sms-notifications/pull/8)**.
* Added unicode selection support to BulkGate. **Modification devised by [webdados](https://github.com/artprojectgroup/woocommerce-apg-sms-notifications/pull/6)**.
= 2.19.0 =
* Added support for pending, failed, canceled and refund order statuses.
= 2.18.2 =
* Small fixes for LabsMobile Spain.
= 2.18.1 =
* Small fixes.
= 2.18.0 =
* Added support for Adlinks Labs. **Update sponsored by [Adlinks Labs](http://adlinks.websmsc.com/)**.
* Added support for BulkGate. **Modification devised by [webdados](https://github.com/artprojectgroup/woocommerce-apg-sms-notifications/pull/5)**.
* Removed support for Open DND.
= 2.17.1 =
* Small fixes.
= 2.17.0 =
* Added support for MobTexting. **Modification devised by [laxman-ka](https://github.com/artprojectgroup/woocommerce-apg-sms-notifications/pull/3)**.
= 2.16.1.1 =
* Added *apg_sms_message_return* filter.
= 2.16.1 =
* Small fixes.
* Added support for multiple phone numbers via filter *apg_sms_phone_return*. **Update sponsored by [HaitiPay](https://haitipay.com)**.
= 2.16.0 =
* Added support for Moplet. **Update sponsored by [Moplet](https://moplet.com)**.
= 2.15.0 =
* Added support for Routee. **Update sponsored by [Routee](https://www.routee.net)**.
= 2.14.1.3 =
* Small fixes.
* Stylesheet updated.
= 2.14.1.2 =
* Small fixes.
= 2.14.1.1 =
* Fixed timer.
= 2.14.1 =
* MSGWOW API URL updated.
* Added WooCommerce 3.4 compatibility.
= 2.14.0.4 =
* Small fixes.
= 2.14.0.3 =
* Fixed timer.
= 2.14.0.2 =
* Small fixes.
= 2.14.0.1 =
* Small fixes.
= 2.14.0 =
* Small fixes.
* Rewrote control messages to send. 
* Rewrote settings form.
* Rewrote management of custom order statuses.
* Added timer for on-hold status messages. **Update sponsored by [Be-Wide Online Solutions](https://www.be-wide.com)**.
= 2.13.3.1 =
* Small fixes.
= 2.13.3 = 
* Renaming the plugin: from WooCommerce - APG SMS Notifications to WC - APG SMS Notifications.
= 2.13.2.1 =
* Small fixes.
= 2.13.2 =
* Small fixes.
* Added support for custom states from [WooCommerce Order Status Manager](https://woocommerce.com/products/woocommerce-order-status-manager/) plugin.
= 2.13.1.2 =
* Fixed duplicate international prefix.
= 2.13.1.1 =
* Small fixes.
* Header updated.
* Stylesheet updated.
* Screenshot updated.
= 2.13.1 =
* Added filters *apg_sms_phone_process* and *apg_sms_phone_return* to facilitate the phone number process from third-party plugins. **Modification devised by [Marco Almeida](http://www.webdados.pt/)**.
* BulkSMS API arguments fixed.
* Fixed configuration form.
= 2.13.0.3 =
* BulkSMS API arguments updated.
= 2.13.0.2 =
* Added filter *apg_sms_send_message* to prevent sending SMS messages from third-party plugins. **Modification devised by [Marco Almeida](http://www.webdados.pt/)**.
= 2.13.0.1 =
* Fixed international prefix code for LabsMobile.
= 2.13.0 =
* Added support for MSGWOW. **Update sponsored by [MSGWOW](http://msgwow.com)**.
= 2.12.1.3 =
* Fixed localization.
= 2.12.1.2 =
* BulkSMS API URL updated.
= 2.12.1.1 =
* BulkSMS API URL updated.
= 2.12.1 =
* Adjust to optimize WooCommerce 3.0 compatibility.
= 2.12.0 =
* Adjust to optimize WooCommerce 3.0 compatibility.
* New option to select the BulkSMS API URL.
* New option to select the messages to send.
* New option to send the full information from order products.
* Added Twizo sponsorship.
* Updated screenshot.
= 2.11.0 =
* Fixed WPML compatibility.
* Added support for Twizo. **Update sponsored by [Twizo](https://www.twizo.com)**.
= 2.10.1 =
* Support for multisite installation.
= 2.10.0 =
* Added notification option to multiple owners’ phone **Update sponsored by [Jeff Chambliss](http://www.stickertalk.com/)**.
= 2.9.0 =
* Added support for Nexmo **Modification devised by [Gine](https://github.com/artprojectgroup/woocommerce-apg-sms-notifications/pull/1)**.
* BulkSMS API URL updated.
= 2.8.0 =
* Fixed various errors.
* French language translation thanks to [**Studios Jurdan**](http://www.jurdan.biz).
= 2.7.11 =
* BulkSMS API URL updated.
= 2.7.10 =
* Added new option to send debug information.
= 2.7.9.2 =
* Updated support for WooCommerce Order Status & Actions Manager.
= 2.7.9.1 =
* Fixed error generated when reading shipping form fields.
= 2.7.9 =
* Added new function to send SMS messages to mobile phone from shipping form.
* Updated screenshot.
= 2.7.8.5 =
* Improved code performance.
= 2.7.8.4 =
* Updated help icon.
= 2.7.8.3 =
* Updated support for WooCommerce Order Status & Actions Manager.
= 2.7.8.2 =
* Updated support links and small updates.
= 2.7.8.1 =
* Updated support for WooCommerce Order Status & Actions Manager.
* Fixed stylesheet load.
= 2.7.8 =
* Updated support for WooCommerce Order Status & Actions Manager.
= 2.7.7 =
* Added support for Moreify. **Update sponsored by [IXOLIT GmbH](https://www.moreify.com/)**.
= 2.7.6.1 =
* Updated font package. New Google+ icon.
* Updated translations.
= 2.7.6 =
* Added support for WPML. **Modification requested on [WordPress.org](https://wordpress.org/support/topic/wpml-compatibility-66)**.
* Added support for Spring Edge. **Update sponsored by [Spring Edge](http://springedge.com/)**.
= 2.7.5.1 =
* Fixed small JavaScript bug that not select correctly the configured provider.
= 2.7.5 =
* Added support for VoipBusterPro, VoipBuster, SMS Discount y SIP Discount. **Modification devised by [Alain Aubry](http://www.casa-indigo.com/)**.
= 2.7.4 =
* Eliminated outdated code.
* Small code improvements.
* WooCommerce activation control.
* Updated screenshot.
= 2.7.3.1 =
* Replacing code.
= 2.7.3 =
* Support for Plivo. 
* Added filter *apg_sms_message* to facilitate sending SMS messages from third-party plugins. **Both modifications have been devised by [Marco Almeida](http://www.webdados.pt/)**.
= 2.7.2.1 =
* Fixed error that didn’t process the values entered in Custom variables.
= 2.7.2 =
* Support for LabsMobile Spain. **Update sponsored by [LabsMobile Spain](http://www.labsmobile.com/)**.
* New responsive style sheet.
= 2.7.1.2 =
* Support for BulkSMS new URL.
= 2.7.1.1 =
* Fixed bug that causes mass mailing to the author account.
= 2.7.1 =
* Support for WooCommerce Advance Order Status lastest version.
* Fixed small errors found.
= 2.7.0.1 =
* Fixed bug that causes mass mailing to the author account.
= 2.7.0 =
* Support for mVaayoo new API.
* Support for SMS Country.
* Changing the internal plugin structure to conform WordPress standards.
= 2.6.0 =
* Added new %order_product% variable to display the name of the first product of the order.  **Update sponsored by [Sanam Patel](http://san.am/)**.
= 2.5.0 =
* Support for SMS Lane (Transactional SMS only). **Update sponsored by [SMS Lane (India)](http://www.smslane.com/)**.
= 2.4.2 =
* Fixed a problem detected in mVaayoo provider.
= 2.4.1 = 
* Removed external libraries from SMS Twilio and Clockwork.
* Simplified access to Clickatell API.
= 2.4.0 =
* Possibility to enter a owner phone number different from that used in Twilio and iSMS Malaysia providers. **Update sponsored by [Arpit Tambi](http://www.ask-oracle.com)**.
= 2.3.1 =
* Fixed a problem detected in mVaayoo and BulkSMS providers.
* New links and icons.
* New screenshot. 
= 2.3.0 =
* Support for iSMS Malaysia. **Update sponsored by [Wan Nur Izzati](https://profiles.wordpress.org/wniizzati/)**.
= 2.2.2.2 =
* Changing the plugin URL in Art Project Group.
= 2.2.2.1 =
* Fixed typo in Twilio name.
= 2.2.2 =
* Add small check to verify the existence of the symbol + in Twilio phones.
= 2.2.1 =
* Fixed an error in Twilio.
* Fixed an error on processing the owner phone number.
= 2.2.0 =
* Added support for custom states from [WooCommerce Advance Order Status](http://codecanyon.net/item/woocommerce-advance-order-status/6222931?ref=apgmijas) plugin.
* Added support for custom order states from [WooCommerce Sequential Order Numbers Pro](http://www.woothemes.com/products/sequential-order-numbers-pro/) plugin.
* Fixed bug that erased all settings when disable the plugin.
* Minor correction that prevents the occurrence of an error code when information about the plugin was collected.
= 2.1.0 =
* Support for Esebun Business (Enterprise & Developers only). **Update sponsored by [Esebun Business](http://www.bz.esebun.com/)**.
= 2.0.0 =
* Added support for custom order states from [Custom Order Statuses & Actions](http://codecanyon.net/item/woocommerce-custom-order-status-actions/6392174?ref=apgmijas) plugin. **Update sponsored by [Chirag Vora](https://profiles.wordpress.org/chirag740)**.
* Minor fixes on code which display WooCommerce variables.
* Updated appearance of select fields.
* Updated screenshot.
= 1.6.0 =
* Fixed the code that translates WooCommerce variables and custom variables from other plugins. **Note: Not compatible with WooCommerce versions prior to 2.1.0.**
* Updated the list of predefined variables supported.
= 1.5.0 =
* Support for VoipStunt.
* CURL replaced by native WordPress functions. 
= 1.4.2 =
* Changed donation link.
= 1.4.1 =
* Commented a line that sends an automatic email to Art Project Group.
= 1.4.0 =
* Added support for mVaayoo.
* Fixed an error that sent duplicate customers messages with some payments.
* Added cache for external data.
* Changed donation button and link.
= 1.3.0 =
* Added new feature to clean the database at the plugin uninstall.
= 1.2.0 =
* Fixed bug detected on Twilio.
= 1.1.1 =
* Edited email notification to the author.
= 1.1.0 =
* Added ability to create our own custom variables.
= 1.0.0 =
* Added support for MSG91.
* Fixed error that allows to send international SMS without option selected.
= 0.9.2 =
* Fixed telephone numbers processing when the customer’s country doesn’t exist.
= 0.9.1 =
* Removed external image by other local.
* Fixed Clockwork coding.
= 0.9.0 =
* Updated stylesheet according new WordPress 3.8.
= 0.8.9 =
* Fixed Clockwork messages error.
* Small code improvements.
= 0.8.8 =
* Improved international prefix obtaining code.
= 0.8.7 =
* Improved Clockwork sending code.
* Improved Clickatell sending code.
* Improved BulkSMS sending code.
= 0.8.6 =
* Fixed message enconding.
= 0.8.5 =
* Minor code fixes.
= 0.8.4 =
* Fixed font icons bug.
= 0.8.3 =
* Fixed OPEN DND error message.
= 0.8.2 =
* Fixed message enconding.
* Added plugin score buttons.
= 0.8.1 =
* Fixed error with order status changes sending.
= 0.8.0 =
* Fixed error with Clockwork messages sending.
* Improved control code and phone cleaning.
* Fixed notification option for store owner.
= 0.7.1 =
* Checking configuration settings existence.
* Changed configuration screen.
* Changed plugin links.
* Updated screenshot.
* Added new links.
= 0.7.0 =
* Added support for OPEN DND.
= 0.6.0 =
* Added messages customization.
= 0.5.0 =
* Added support for BulkSMS.
= 0.4.0 =
* Small improvements in the code and fixed errata in translations.
= 0.3.1 =
* Fixed small bug in the code.
= 0.3.0 =
* Added support for customer notes.
= 0.2.0 =
* Improved code that checks the international code.
= 0.1.0 =
* Initial version.

== Upgrade Notice ==
= 3.3.0 =
* Security release: settings validation, HTTPS for Altiria and credentials removed from the debug email. Recommended for everyone.
* If you use Twizo / Silverstreet, you must switch gateway: the provider's API servers no longer exist.
= 3.2.0 =
* Gateway cleanup and migrations. If you use Clockwork, Solutions Infini, Twizo or MobTexting, please review your SMS gateway settings: the first three now use their successor provider (TextAnywhere, Kaleyra, Silverstreet) and require new credentials; MobTexting has been removed.
= 3.1.0 =
* Fixed empty order variables (*order_total*, *order_tax*, etc.) when HPOS is enabled.
= 3.0.0 =
* Security improvement.
* Full code compliance with WordPress security standards.
* Small fixes.

== Translations ==
* *English*: by [**Art Project Group**](https://artprojectgroup.com/) (default language).
* *Español*: por [**Art Project Group**](https://artprojectgroup.com/).
* *French*: pour ([**Studios Jurdan**](http://www.jurdan.biz)).

== Support ==
Since **WC - APG SMS Notifications** is totally free, **Art Project Group** only provides paid [**Technical Support**](https://artprojectgroup.com/shop/technical-support) service. In any case **Art Project Group** does not provide any kind of free technical support.

== Donation ==
Did you like and find useful **WC - APG SMS Notifications** on your website? We would appreciate a [small donation](https://artprojectgroup.com/shop/donation) that will help us to continue improving this plugin and create more plugins totally free for the entire WordPress community.

== Thanks ==
* To [Chirag Vora](https://profiles.wordpress.org/chirag740) for inspiring the creation of **WC - APG SMS Notifications**.
* To all who use it.
* All who help to improve it.
* All who made donations.
* All who encourage us with your comments.

Thank you very much to all!