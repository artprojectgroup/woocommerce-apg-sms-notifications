# WC - APG SMS Notifications

Contributors: artprojectgroup

Donate link: https://artprojectgroup.es/tienda/donacion

Tags: SMS notifications, SMS gateway, SMS messages

Requires at least: 5.0

Tested up to: 7.2
Requires PHP: 7.4

Stable tag: 4.0.3
WC requires at least: 5.6

WC tested up to: 11.3.1
License: GNU General Public License v3 or later

License URI: https://www.gnu.org/licenses/gpl-3.0.html

Añade a tu tienda WooCommerce notificaciones SMS a tus clientes cuando cambie el estado del pedido.

## Description

**IMPORTANTE: *WC - APG SMS Notifications* requiere WooCommerce 2.1.0 o superior.**

**NOTA: WooCommerce - APG SMS Notifications ahora se llama *WC - APG SMS Notifications*.**

**WC - APG SMS Notifications** añade a tu tienda WooCommerce la posibilidad de enviar notificaciones SMS al cliente cada vez que cambie el estado del pedido. También notifica al propietario, si así lo desea, cuando la tienda tenga un nuevo pedido.

### Características

- Soporte de múltiples proveedores SMS:
 - [Adlinks Labs](http://adlinks.websmsc.com/).
 - [Altiria](https://www.altiria.com/).
 - [BulkGate](https://www.bulkgate.com/).
 - [BulkSMS](http://www.bulksms.com/).
 - [Clickatell](https://www.clickatell.com/).
 - [Clockwork](https://www.clockworksms.com/).
 - [Faraz SMS](https://farazsms.com).
 - [iSMS Malaysia](http://www.isms.com.my/).
 - [LabsMobile](https://www.labsmobile.com/es).
 - [Moplet](https://moplet.com).
 - [MSG91](https://msg91.com/).
 - [Nexmo](https://www.nexmo.com).
 - [Plivo](https://www.plivo.com/).
 - [Routee](https://www.routee.net).
 - [sendSMS.ro](https://www.sendsms.ro/en/).
 - [SIP Discount](https://www.sipdiscount.com/dashboard).
 - [SMS.CX (SMS Connexion)](https://sms.cx).
 - [SMS Discount](https://www.smsdiscount.com/dashboard).
 - [SMS Country](http://www.smscountry.com/).
 - [SMS Lane (Transactional SMS only)](http://www.smslane.com).
 - [Solutions Infini](http://www.solutionsinfini.com/).
 - [Spring Edge](http://springedge.com/).
 - [Twilio](https://www.twilio.com/).
 - [Twizo](https://www.twizo.com).
 - [VoipBuster](https://www.voipbuster.com/dashboard).
 - [VoipBusterPro](https://www.voipbusterpro.com/dashboard).
 - [VoipStunt](https://www.voipstunt.com/dashboard).
- Posibilidad de informar al propietario o propietarios de la tienda sobre nuevos pedidos.
- Posibilidad de enviar, o no, SMS internacionales.
- Posibilidad de notificar al número de teléfono de envío, si es distinto del número de teléfono de facturación.
- 100% compatible con [WPML](https://wpml.org/?aid=80296&affiliate_key=m66Ss5ps0xoS) y [Polylang](https://wordpress.org/plugins/polylang/): todos los mensajes, los ID de plantilla DLT y las plantillas de WhatsApp se pueden traducir, y cada cliente los recibe en el idioma de su pedido.
- Ayuda contextual en la página de ajustes, que explica cada opción sin salir de la pantalla.
- Soporte para los estados de pedido personalizados.
- Soporte para los números de pedido personalizados del plugin [WooCommerce Sequential Order Numbers Pro](http://www.woothemes.com/products/sequential-order-numbers-pro/).
- Normaliza los números de teléfono al formato internacional E.164 con el país de facturación, respetando los que ya se escribieron con + o 00. Se puede desactivar.
- Avisos por WhatsApp con la WhatsApp Business Cloud API, con plantillas aprobadas y parámetros posicionales, además del SMS o en su lugar con el SMS como respaldo.
- SMS, WhatsApp y Telegram en pestañas propias, los tres a la vez si quieres, o sin pasarela SMS para avisar sólo por WhatsApp o por Telegram.
- Avisos por Telegram: los pedidos nuevos para los propietarios y los cambios de pedido para los clientes que se apunten desde su pedido.
- Multisitio: cada sitio tiene sus propios ajustes y puede usar los de la red.
- API pública de pasarelas: añade cualquier pasarela de SMS, WhatsApp o Telegram desde tu propio plugin con el filtro *apg_sms_gateways*. Incluye una pasarela de ejemplo documentada.
- Funciones públicas *apg_sms_send()* y *apg_sms_channel_ready()* para enviar mensajes sueltos desde otros plugins por la pasarela configurada.
- Los envíos fallidos quedan en el registro de WooCommerce, con el número oculto.
- También notifica por SMS las notas a los clientes.
- Todos los mensajes son personalizables.
- Puedes elegir qué mensajes enviar.
- Puedes retrasar X minutos el mensaje para pedidos en espera.
- Puedes temporizar cada X horas el mensaje para pedidos en espera.
- Soporta gran cantidad de variables para personalizar nuestros mensajes: %id%, %order_key%, %billing_first_name%, %billing_last_name%, %billing_company%, %billing_address_1%, %billing_address_2%, %billing_city%, %billing_postcode%, %billing_country%, %billing_state%, %billing_email%, %billing_phone%, %shipping_first_name%, %shipping_last_name%, %shipping_company%, %shipping_address_1%, %shipping_address_2%, %shipping_city%, %shipping_postcode%, %shipping_country%, %shipping_state%, %shipping_method%, %shipping_method_title%, %payment_method%, %payment_method_title%, %order_discount%, %cart_discount%, %order_tax%, %order_shipping%, %order_shipping_tax%, %order_total%, %status%, %prices_include_tax%, %tax_display_cart%, %display_totals_ex_tax%, %display_cart_ex_tax%, %order_date%, %modified_date%, %customer_message%, %customer_note%, %post_status%, %shop_name%, %order_product% y %note%.
- Puedes añadir tus propias variables personalizadas.
- Dispone del filtro *apg_sms_message* para facilitar la personalización de los mensajes SMS desde plugins de terceros.
- Dispone del filtro *apg_sms_message_return* para facilitar la personalización de los mensajes una vez codificados desde plugins de terceros.
- Dispone del filtro *apg_sms_send_message* para impedir el envío de los mensajes SMS desde plugins de terceros.
- Dispone del filtro *apg_sms_normalize_message* para impedir la normalización del mensaje SMS desde plugins de terceros.
- Dispone de los filtros *apg_sms_phone_process* y *apg_sms_phone_return* para facilitar el procesamiento del número de teléfono desde plugins de terceros.
- Dispone de los filtros *apg_sms_phone_e164* y *apg_sms_national_lengths* para ajustar la normalización del número de teléfono.
- Dispone de los filtros *apg_sms_whatsapp_template* y *apg_sms_whatsapp_api_version* y de la acción *apg_sms_message_sent*.
- Dispone de los filtros *apg_sms_translate_setting*, *apg_sms_order_language* y *apg_sms_owner_language* para traducir los textos con cualquier otro plugin de traducción.
- Posibilidad de notificar a múltiples números de teléfono vía filtro *apg_sms_phone_return*.
- Una vez configurado es totalmente automático.

### Traducciones

- Español ([**Art Project Group**](https://artprojectgroup.es/)).
- English ([**Art Project Group**](https://artprojectgroup.es/)).
- French ([**Studios Jurdan**](http://www.jurdan.biz)).

### Soporte técnico

**Art Project Group** te ofrece [**Soporte técnico**](https://artprojectgroup.es/tienda/soporte-tecnico) para configurar o instalar ***WC - APG SMS Notifications***.

### Origen

**WC - APG SMS Notifications** ha sido programado a partir de la petición de [Chirag Vora](https://profiles.wordpress.org/chirag740) para añadir a WooCommerce la posibilidad de enviar notificaciones sobre el estado de los pedidos a través de mensajes SMS.

### Más información

En nuestro sitio web oficial puede obtener más información sobre [**WC - APG SMS Notifications**](https://artprojectgroup.es/plugins-para-woocommerce/wc-apg-notificaciones-sms).

Tienes la [documentación completa](https://artprojectgroup.es/documentacion/wc-apg-notificaciones-sms), con cada ajuste explicado uno a uno.

Y puedes probarlo ya en la [demo](https://demos.artprojectgroup.es/woocommerce-apg-sms-notifications/): un WordPress completo que se abre en tu propio navegador, con el plugin ya instalado y configurado.

### Comentarios

No olvides dejarnos tu comentario en:

- [WC - APG SMS Notifications](https://artprojectgroup.es/plugins-para-woocommerce/wc-apg-notificaciones-sms) en Art Project Group.
- [Art Project Group](https://www.facebook.com/artprojectgroup) en Facebook.
- [@artprojectgroup](https://x.com/artprojectgroup) en X.

### Más plugins

Recuerda que puedes encontrar más [plugins para WordPress](https://artprojectgroup.es/plugins-para-wordpress) y más [plugins para WooCommerce](https://artprojectgroup.es/plugins-para-woocommerce) en [Art Project Group](https://artprojectgroup.es) y en nuestro perfil en [WordPress](https://profiles.wordpress.org/artprojectgroup/).

### GitHub

Puedes seguir el desarrollo de este plugin en [Github](https://github.com/artprojectgroup/woocommerce-apg-sms-notifications).

## Instalación

1. Puedes:

- Subir la carpeta `woocommerce-apg-sms-notifications` al directorio `/wp-content/plugins/` vía FTP.
- Subir el archivo ZIP completo vía *Plugins -> Añadir nuevo -> Subir* en el Panel de Administración de tu instalación de WordPress.
- Buscar **WC - APG SMS Notifications** en el buscador disponible en *Plugins -> Añadir nuevo* y pulsar el botón *Instalar ahora*.

2. Activar el plugin a través del menú *Plugins* en el Panel de Administración de WordPress.
3. Configurar el plugin en *WooCommerce -> SMS Notifications* o a través del botón *Ajustes*.
4. Listo, ahora ya puedes disfrutar de él, y si te gusta y te resulta útil, hacer una [*donación*](https://artprojectgroup.es/tienda/donacion).

## Preguntas frecuentes

### ¿Cómo se configura?

Para configurar el plugin sólo hay que añadir los datos proporcionados por cada proveedor SMS, y que varían en función de este.

Además hay que añadir el número de teléfono móvil que esté vinculado con la cuenta.

Se debe indicar si queremos, o no, recibir notificaciones SMS por cada nuevo pedido en la tienda y si queremos, o no, enviar SMS internacionales.

Por último hay que personalizar, si se desea, los mensajes que se enviarán por SMS.

### Soporte técnico

Si necesitas ayuda para configurar o instalar **WC - APG SMS Notifications**, **Art Project Group** te ofrece su servicio de [**Soporte técnico**](https://artprojectgroup.es/tienda/soporte-tecnico).

*En ningún caso **Art Project Group** proporciona ningún tipo de soporte técnico gratuito.*

## Changelog

### 4.0.3
- Seguridad: al elegir Adlinks Labs o Moplet, los ajustes avisan de que esas pasarelas sólo funcionan sin cifrar.

### 4.0.2
- Todos los textos se pueden traducir con WPML o Polylang: los mensajes de los estados personalizados, los ID de plantilla DLT y las plantillas de WhatsApp (nombre, idioma y parámetros), no sólo los mensajes estándar, y las traducciones se validan como los textos originales.
- Los clientes reciben los mensajes en el idioma de su pedido, también cuando el estado se cambia desde el escritorio o lo envían el retardo y la repetición de los pedidos en espera; el propietario los recibe en el idioma principal del sitio.
- Corregida la compatibilidad con Polylang: los mensajes no se registraban ni se traducían.
- Las cadenas se registran cada vez que cambian los textos, también desde los ajustes de la red, al actualizar el plugin y al activar WPML o Polylang.
- Nuevos filtros apg_sms_translate_setting, apg_sms_order_language y apg_sms_owner_language para trabajar con cualquier otro plugin de traducción.
- Todos los campos de la pantalla de ajustes miden lo mismo, también los de contraseña, y las pestañas de WhatsApp y Telegram tienen el mismo ancho que la de SMS.

### 4.0.1
- Corregidos los textos de los mensajes, que ganaban entidades HTML cada vez que se guardaban los ajustes.
- Corregido el aviso al propietario: no salía con sólo su mensaje elegido y salía dos veces con el retardo de los pedidos en espera.
- Los estados personalizados envían su mensaje cuando se eligen en su propio selector, y sólo aparecen los que añaden otros plugins.
- Sin ningún mensaje elegido en Send only these messages se envían todos, como ya mostraba la pantalla de ajustes.
- Corregidos los mensajes que llegaban con entidades HTML en lugar de apóstrofos y del signo & en algunas pasarelas, y las credenciales con caracteres especiales que rompían el envío.
- Corregidas las variables y contraseñas que perdían los caracteres siguientes a un signo de porcentaje al guardar, como %cart_discount%.
- Corregidos el campo del móvil de envío, los pedidos sin país de facturación tratados como internacionales y la variable order_product, que cortaba las letras con tilde.
- La pantalla de ajustes muestra los avisos de guardado y de error, y la ayuda de las variables enseña la sintaxis correcta.
- Seguridad: el enlace de Telegram de un pedido ya no puede llevar sus avisos a otro chat, y se refuerza el formulario de los ajustes de la red.
- El filtro apg_sms_send_message se aplica también a las notas al cliente.
- Correcciones menores y limpieza de código.

### 4.0.0
- API pública de pasarelas: añade tu propia pasarela de SMS, WhatsApp o Telegram desde otro plugin con el filtro apg_sms_gateways, con una pasarela de ejemplo documentada. Altiria y Twilio ya la usan.
- Corregido el prefijo internacional: los números se normalizan a E.164 con el país de facturación, los escritos con + o 00 se respetan y un ajuste nuevo permite desactivarlo.
- Nuevo canal WhatsApp (WhatsApp Business Cloud API) con plantillas aprobadas, además del SMS o en su lugar con el SMS como respaldo.
- Nuevo canal Telegram: avisos de pedido nuevo para los propietarios y de cambios de pedido para los clientes que se apunten desde su pedido.
- Multisitio: ajustes de la red que cada sitio puede usar en lugar de los suyos.
- Los envíos fallidos quedan en WooCommerce > Estado > Registros.
- Corregidos los mensajes vacíos cuando el estado del pedido cambiaba desde WP-CLI.
- Funciones públicas apg_sms_send() y apg_sms_channel_ready() para enviar mensajes sueltos desde otros plugins, con la opción de dejar el texto fuera del correo de depuración.
- Corregidos los campos de ID de plantilla DLT de MSG91, que aparecían con otras pasarelas.
- Ajustes en pestañas SMS, WhatsApp y Telegram, y opción Ninguna en el selector de pasarela SMS para avisar sólo por WhatsApp o por Telegram.
- Compatible con WooCommerce 11.3.1.

### 3.5.1
- Los enlaces a la web, a la documentación, a la donación y al soporte se abren en el idioma de quien mira la pantalla.

### 3.5.0

- Corregida la fecha de las variables %order_date% y %modified_date%, que dejaba un aviso en el registro con cada mensaje.
- Compatible con WordPress 7.2 y WooCommerce 11.2.1.

### 3.4.0

- Ayuda contextual en la página de ajustes, que explica cada opción sin salir de la pantalla.

### 3.3.0

- Seguridad: los ajustes se validan antes de guardarse, de forma que el servidor de la pasarela ya no puede apuntarse a un host arbitrario.
- Seguridad: Altiria conecta ya por HTTPS, y Twilio se autentica por cabecera en lugar de por la URL.
- Seguridad: el correo de depuración ya no incluye las credenciales de la pasarela en claro.
- Twizo / Silverstreet: los servidores del proveedor ya no existen; un aviso en el escritorio advierte a quien la tenga configurada de que cambie de pasarela.
- Corregido un error fatal con Routee y SMS.CX cuando la pasarela no respondía.
- Corregidas las variables personalizadas y las fechas del pedido, que quedaban vacías con HPOS activado.
- Corregidos varios avisos de PHP con estados personalizados y pasarelas sin configurar.
- Corregido el guardado de los ajustes para los gestores de tienda.
- WPML: la detección de WPML ya no depende de una función obsoleta desde la 3.2, de forma que las traducciones de los mensajes siguen funcionando con WPML 5.0.
- Compatibilidad con WordPress 7.2 y WooCommerce 11.1.0.

### 3.2.0

- Eliminada la pasarela SMS descatalogada: MobTexting (servicio ya no disponible).
- Migradas las pasarelas renombradas a sus APIs actuales: Clockwork → TextAnywhere, Solutions Infini → Kaleyra, Twizo → Silverstreet. **Estas pasarelas requieren ahora las credenciales del proveedor sucesor.**
- Renombrada Nexmo como Vonage (mismo endpoint operativo).
- Corregido sendSMS.ro: no se enviaba la contraseña.
- Corregido SMS Discount: enviaba al endpoint de SIP Discount.
- Corregidos prefijos internacionales duplicados (República Dominicana, Puerto Rico, Ciudad del Vaticano, etc.).
- Eliminadas referencias internas obsoletas y limpieza de código.
- Actualizada la plantilla de traducción (.pot).

### 3.1.0

- Corregido el valor vacío de las variables del pedido (*order_total*, *order_tax*, *order_shipping*, etc.) con HPOS activado.
- Compatibilidad con WordPress 7.0 y WooCommerce 10.9.0.

### 3.0.0

- Mejora de la seguridad.
- Adecuación completa del código a los estándares de seguridad marcadas por WordPress.
- Pequeños arreglos.

### 2.27.0.2

- Pequeños arreglos.

### 2.27.0.1

- Pequeños arreglos.

### 2.27.0

- Arreglo de estados personalizados.

### 2.26.1

- Pequeños arreglos.
- Eliminación de proveedores SMS obsoletos.

### 2.26.0.1

- Añadido el filtro *apg_sms_normalize_message*.

### 2.26.0

- Añadida compatibilidad con HPOS.

### 2.25.0.1

- Actualización de cabecera.
- Actualización de hoja de estilo.
- Actualización de captura de pantalla.

### 2.25.0

- Añadido soporte para SMS.CX (SMS Connexion). **Actualización patrocinada por [SMS.CX (SMS Connexion)](https://sms.cx)**.

### 2.24.4.1

- Pequeños arreglos.

### 2.24.4

- Pequeños arreglos.

### 2.24.3

- Pequeños arreglos.

### 2.24.2

- Pequeños arreglos.

### 2.24.1

- Añadido soporte para DLT (India) en MSG91. **Actualización patrocinada por [Pawna lake camping](https://pawnacamp.com)**.
- Pequeños arreglos.

### 2.24.0.2

- Pequeños arreglos.

### 2.24.0.1

- Pequeños arreglos.

### 2.24.0

- Corregida una vulnerabilidad reportada.

### 2.23.1

- Añadido soporte para DLT (India) en Moplet. **Actualización patrocinada por [Moplet](https://moplet.com)**.

### 2.23.0

- Añadido soporte para WhatsApp Message By WA Api. **Actualización patrocinada por [WhatsApp Message By WA Api](https://waapi.co)**.

### 2.22.0

- Añadido soporte para sendSMS.ro. **Actualización patrocinada por [sendSMS.ro](https://www.sendsms.ro/en/)**.
- Actualización de API de Clickatell.
- Actualización de API de SMS Lane (Transactional SMS only).

### 2.21.0

- Añadido soporte para Altiria. **Actualización patrocinada por [Altiria](https://www.altiria.com/)**.

### 2.20.0

- Pequeños arreglos.
- Ahora puedes retrasar X minutos el mensaje para pedidos en espera. **Modificación ideada por [webdados](https://github.com/artprojectgroup/woocommerce-apg-sms-notifications/pull/8)**.
- Añadido soporte para seleccionar unicode en BulkGate. **Modificación ideada por [webdados](https://github.com/artprojectgroup/woocommerce-apg-sms-notifications/pull/6)**.

### 2.19.0

- Añadido soporte para los estados de pedido pendiente, fallido, cancelado y devuelto.

### 2.18.2

- Pequeños arreglos para LabsMobile Spain.

### 2.18.1

- Pequeños arreglos.

### 2.18.0

- Añadido soporte para Adlinks Labs. **Actualización patrocinada por [Adlinks Labs](http://adlinks.websmsc.com/)**.
- Añadido soporte para BulkGate. **Modificación ideada por [webdados](https://github.com/artprojectgroup/woocommerce-apg-sms-notifications/pull/5)**.
- Eliminado soporte para Open DND.

### 2.17.1

- Pequeños arreglos.

### 2.17.0

- Añadido soporte para MobTexting. **Modificación ideada por [laxman-ka](https://github.com/artprojectgroup/woocommerce-apg-sms-notifications/pull/3)**.

### 2.16.1.1

- Añadido el filtro *apg_sms_message_return*.

### 2.16.1

- Pequeños arreglos.
- Añadido soporte para múltiples números de teléfono vía filtro *apg_sms_phone_return*. **Actualización patrocinada por [HaitiPay](https://haitipay.com)**.

### 2.16.0

- Añadido soporte para Moplet. **Actualización patrocinada por [Moplet](https://moplet.com)**.

### 2.15.0

- Añadido soporte para Routee. **Actualización patrocinada por [Routee](https://www.routee.net)**.

### 2.14.1.3

- Pequeños arreglos.
- Actualización de hoja de estilo.

### 2.14.1.2

- Pequeños arreglos.

### 2.14.1.1

- Arreglo del temporizador.

### 2.14.1

- Actualización de la URL de API de MSGWOW.
- Añadida compatibilidad con WooCommerce 3.4.

### 2.14.0.4

- Pequeños arreglos.

### 2.14.0.3

- Arreglo del temporizador.

### 2.14.0.2

- Pequeños arreglos.

### 2.14.0.1

- Pequeños arreglos.

### 2.14.0

- Pequeños arreglos.
- Reescrito control de mensajes a enviar.
- Reescrito el formulario de configuración.
- Reescrita la gestión de estados de pedido personalizados.
- Añadido temporizador para los mensajes del estado en espera. **Actualización patrocinada por [Be-Wide Online Solutions](https://www.be-wide.com)**.

### 2.13.3.1

- Pequeños arreglos.

### 2.13.3

- Cambio de nombre del plugin: de WooCommerce - APG SMS Notifications a WC - APG SMS Notifications.

### 2.13.2.1

- Pequeños arreglos.

### 2.13.2

- Pequeños arreglos.
- Añadido soporte de los estados personalizados del plugin [WooCommerce Order Status Manager](https://woocommerce.com/products/woocommerce-order-status-manager/).

### 2.13.1.2

- Arreglo del prefijo internacional duplicado.

### 2.13.1.1

- Pequeños arreglos.
- Actualización de cabecera.
- Actualización de hoja de estilo.
- Actualización de captura de pantalla.

### 2.13.1

- Añadidos los filtros *apg_sms_phone_process* y *apg_sms_phone_return* para facilitar el procesamiento del número de teléfono desde plugins de terceros. **Modificación ideada por [Marco Almeida](http://www.webdados.pt/)**.
- Arreglo de los argumentos de BulkSMS API.
- Arreglo del formulario de configuración.

### 2.13.0.3

- Actualización de los argumentos de BulkSMS API.

### 2.13.0.2

- Añadido el filtro *apg_sms_send_message* para impedir el envío de mensajes SMS desde plugins de terceros. **Modificación ideada por [Marco Almeida](http://www.webdados.pt/)**.

### 2.13.0.1

- Arreglo del código internacional para LabsMobile.

### 2.13.0

- Añadido soporte para MSGWOW. **Actualización patrocinada por [MSGWOW](http://msgwow.com)**.

### 2.12.1.3

- Arreglo de localización.

### 2.12.1.2

- Actualización de la URL de la API de BulkSMS.

### 2.12.1.1

- Actualización de la URL de la API de BulkSMS.

### 2.12.1

- Ajuste para optimizar la compatibilidad con WooCommerce 3.0.

### 2.12.0

- Ajuste para optimizar la compatibilidad con WooCommerce 3.0.
- Nueva opción para seleccionar la URL de la API de BulkSMS.
- Nueva opción para seleccionar los mensajes a enviar.
- Nueva opción para enviar la información de los productos del pedido completa.
- Añadido patrocinio de Twizo.
- Actualización de la captura de pantalla.

### 2.11.0

- Arreglo de compatibilidad con WPML.
- Añadido soporte para Twizo. **Actualización patrocinada por [Twizo](https://www.twizo.com)**.

### 2.10.1

- Soporte para instalaciones multisitio.

### 2.10.0

- Añadida opción de notificación múltiple a varios teléfonos de propietarios. **Actualización patrocinada por [Jeff Chambliss](http://www.stickertalk.com/)**.

### 2.9.0

- Añadido soporte para Nexmo **Modificación ideada por [Gine](https://github.com/artprojectgroup/woocommerce-apg-sms-notifications/pull/1)**.
- Actualización de la URL de la API de BulkSMS.

### 2.8.0

- Arreglo de distintos errores.
- Traducción idioma francés gracias a [**Studios Jurdan**](http://www.jurdan.biz).

### 2.7.11

- Actualización de la URL de la API de BulkSMS.

### 2.7.10

- Añadida nueva opción que envía información de depuración.

### 2.7.9.2

- Actualización del soporte para WooCommerce Order Status & Actions Manager.

### 2.7.9.1

- Control de error generado al leer los campos del formulario de envío.

### 2.7.9

- Añadida nueva función que permite enviar mensajes SMS a los teléfonos móviles del formulario de envío.
- Actualización de la captura de pantalla.

### 2.7.8.5

- Mejora del rendimiento del código.

### 2.7.8.4

- Actualización de icono de ayuda.

### 2.7.8.3

- Actualización del soporte para WooCommerce Order Status & Actions Manager.

### 2.7.8.2

- Actualización de enlaces de soporte y pequeñas actualizaciones.

### 2.7.8.1

- Actualización del soporte para WooCommerce Order Status & Actions Manager.
- Arreglo de la carga de la hoja de estilo.

### 2.7.8

- Actualización del soporte para WooCommerce Order Status & Actions Manager.

### 2.7.7

- Añadido soporte para Moreify. **Actualización patrocinada por [IXOLIT GmbH](https://www.moreify.com/)**.

### 2.7.6.1

- Actualización del paquete de fuentes. Nuevo icono de Google+.
- Actualización de las traducciones.

### 2.7.6

- Añadida compatibilidad con WPML. **Modificación solicitada en [WordPress.org](https://wordpress.org/support/topic/wpml-compatibility-66)**.
- Añadido soporte para Spring Edge. **Actualización patrocinada por [Spring Edge](http://springedge.com/)**.

### 2.7.5.1

- Arreglo de pequeño error JavaScript que no seleccionaba correctamente el proveedor SMS configurado.

### 2.7.5

- Añadido soporte para VoipBusterPro, VoipBuster, SMS Discount y SIP Discount. **Modificación ideada por [Alain Aubry](http://www.casa-indigo.com/)**.

### 2.7.4

- Eliminación de código obsoleto.
- Pequeñas mejoras en el código.
- Control de activación de WooCommerce.
- Actualización de la captura de pantalla.

### 2.7.3.1

- Recolocación de código.

### 2.7.3

- Soporte para Plivo.
- Añadido el filtro *apg_sms_message* para facilitar el envío de mensajes SMS desde plugins de terceros. **Ambas modificaciones han sido ideadas por [Marco Almeida](http://www.webdados.pt/)**.

### 2.7.2.1

- Corrección de error que no procesaba los valores introducidos en Variables personalizadas.

### 2.7.2

- Soporte para LabsMobile Spain. **Actualización patrocinada por [LabsMobile Spain](http://www.labsmobile.com/)**.
- Nueva hoja de estilo sensible.

### 2.7.1.2

- Soporte para la nueva URL de BulkSMS.

### 2.7.1.1

- Corrección de error que provoca el envío masivo de correos a la cuenta del autor.

### 2.7.1

- Soporte para la última versión de WooCommerce Advance Order Status.
- Corrección de pequeños errores detectados.

### 2.7.0.1

- Corrección de error que provoca el envío masivo de correos a la cuenta del autor.

### 2.7.0

- Soporte para la nueva API de mVaayoo.
- Soporte para SMS Country.
- Modificación de la estructura interna del plugin para ajustarse a los estándares de WordPress.

### 2.6.0

- Añadida nueva variable %order_product% para mostrar el nombre del primer producto del pedido. **Actualización patrocinada por [Sanam Patel](http://san.am/)**.

### 2.5.0

- Soporte para SMS Lane (Transactional SMS only). **Actualización patrocinada por [SMS Lane (India)](http://www.smslane.com/)**.

### 2.4.2

- Solución de un problema detectado con el proveedor mVaayoo.

### 2.4.1

- Eliminadas las librerías externas de los proveedores SMS Twilio y Clockwork.
- Simplificado el acceso a la API de Clickatell.

### 2.4.0

- Posibilidad de introducir un número de teléfono de propietario diferente al utilizado en los proveedores Twilio e iSMS Malaysia. **Actualización patrocinada por [Arpit Tambi](http://www.ask-oracle.com)**.

### 2.3.1

- Solución de un problema detectado con los proveedores mVaayoo y BulkSMS.
- Nuevos enlaces e iconos.
- Nueva captura de pantalla.

### 2.3.0

- Soporte para iSMS Malaysia. **Actualización patrocinada por [Wan Nur Izzati](https://profiles.wordpress.org/wniizzati/)**.

### 2.2.2.2

- Modificación de la URL del plugin en Art Project Group.

### 2.2.2.1

- Arreglo de errata en el nombre de Twilio.

### 2.2.2

- Añadido pequeño control para comprobar la existencia del símbolo + en los teléfonos de Twilio.

### 2.2.1

- Solucionado un error con Twilio.
- Solucionado un error al procesar el número de teléfono del propietario.

### 2.2.0

- Añadido soporte de los estados personalizados del plugin [WooCommerce Advance Order Status](http://codecanyon.net/item/woocommerce-advance-order-status/6222931?ref=apgmijas).
- Añadido soporte para los números de pedido personalizados del plugin [WooCommerce Sequential Order Numbers Pro](http://www.woothemes.com/products/sequential-order-numbers-pro/).
- Arreglo de error que borraba toda la configuración al desactivar el plugin.
- Corrección menor que evita la aparición de un código de error al recopilar información sobre el plugin.

### 2.1.0

- Soporte para Esebun Business (Enterprise & Developers only). **Actualización patrocinada por [Esebun Business](http://www.bz.esebun.com/)**.

### 2.0.0

- Añadido soporte de los estados personalizados del plugin [Custom Order Statuses & Actions](http://codecanyon.net/item/woocommerce-custom-order-status-actions/6392174?ref=apgmijas). **Actualización patrocinada por [Chirag Vora](https://profiles.wordpress.org/chirag740)**.
- Arreglos menores del código encargado de mostrar las variables de WooCommerce.
- Actualización de la apariencia de los campos de selección.
- Actualización de la captura de pantalla.

### 1.6.0

- Arreglo del código que traduce las variables de WooCommerce y las variables personalizadas de otros plugins. **Ojo: No es compatible con versiones anteriores a WooCommerce 2.1.0.**
- Actualizada la lista de las variables preestablecidas soportadas.

### 1.5.0

- Soporte para VoipStunt.
- Eliminación de CURL por las funciones nativas de WordPress.

### 1.4.2

- Cambio del enlace de donación.

### 1.4.1

- Comentada una línea que envía un correo electrónico automático a Art Project Group.

### 1.4.0

- Añadido soporte para mVaayoo.
- Solucionado un error que enviaba mensajes duplicados a los clientes con algunos medios de pago.
- Añadida caché para los datos externos.
- Cambio del botón y enlace de donación.

### 1.3.0

- Añadida nueva función que limpia la base de datos al desinstalar el plugin.

### 1.2.0

- Arreglo de errores detectados con Twilio.

### 1.1.1

- Editada la notificación por correo electrónico al autor.

### 1.1.0

- Añadida posibilidad de crear nuestras propias variables personalizadas.

### 1.0.0

- Añadido soporte para MSG91.
- Arreglo de error que permitía enviar SMS internacionales a pesar de no estar seleccionada la opción.

### 0.9.2

- Arreglo en el procesamiento de números de teléfono cuando el país del cliente no existe.

### 0.9.1

- Eliminación de imagen externa por otra local.
- Arreglo de codificación con Clockwork.

### 0.9.0

- Actualización de las hojas de estilo acorde al nuevo WordPress 3.8.

### 0.8.9

- Arreglos de mensajes de error con Clockwork.
- Pequeñas mejoras de código.

### 0.8.8

- Mejora en la obtención del prefijo telefónico internacional.

### 0.8.7

- Mejora del código de envío mediante Clockwork.
- Mejora del código de envío mediante Clickatell.
- Mejora del código de envío mediante BulkSMS.

### 0.8.6

- Arreglo de error en la codificación del mensaje.

### 0.8.5

- Modificaciones menores del código.

### 0.8.4

- Arreglo de error en la fuente de iconos.

### 0.8.3

- Arreglo de error en el mensaje de OPEN DND.

### 0.8.2

- Arreglo en la codificación del mensaje.
- Añadidos botones de puntuación del plugin.

### 0.8.1

- Arreglo de error al enviar cambios de estado en los pedidos.

### 0.8.0

- Arreglo de error al enviar mensajes a Clockwork.
- Mejora del código de control y limpieza de teléfonos.
- Arreglo de la opción de notificación al propietario de la tienda.

### 0.7.1

- Control de la existencia de los parámetros de configuración.
- Modificación de la pantalla de configuración.
- Modificación de los enlaces del plugin.
- Actualización de la captura de pantalla.
- Añadidos nuevos enlaces.

### 0.7.0

- Añadido soporte para OPEN DND.

### 0.6.0

- Añadida la personalización de los mensajes.

### 0.5.0

- Añadido soporte para BulkSMS.

### 0.4.0

- Pequeñas mejoras en el código y arreglo de erratas en las traducciones.

### 0.3.1

- Arreglo de pequeño error en el código.

### 0.3.0

- Añadido el envío de notas al cliente.

### 0.2.0

- Mejorado el código que comprueba el código internacional.

### 0.1.0

- Versión inicial.

## Traducciones

- *English*: by [**Art Project Group**](https://artprojectgroup.es/) (default language).
- *Español*: por [**Art Project Group**](https://artprojectgroup.es/).
- *French*: pour ([**Studios Jurdan**](http://www.jurdan.biz)).

## Soporte técnico

Dado que **WC - APG SMS Notifications** es totalmente gratuito, **Art Project Group** sólo proporciona el servicio de [**Soporte técnico**](https://artprojectgroup.es/tienda/soporte-tecnico) previo pago. En ningún caso **Art Project Group** proporciona ningún tipo de soporte técnico gratuito.

## Donación

¿Te ha gustado y te ha resultado útil **WC - APG SMS Notifications** en tu sitio web? Te agradeceríamos una [pequeña donación](https://artprojectgroup.es/tienda/donacion) que nos ayudará a seguir mejorando este plugin y a crear más plugins totalmente gratuitos para toda la comunidad WordPress.

## Gracias

- A [Chirag Vora](https://profiles.wordpress.org/chirag740) por habernos inspirado para crear **WC - APG SMS Notifications**.
- A todos los que lo usáis.
- A todos los que ayudáis a mejorarlo.
- A todos los que realizáis donaciones.
- A todos los que nos animáis con vuestros comentarios.

¡Muchas gracias a todos!
