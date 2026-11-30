# Shopware Store listing: EasyWeek Booking

Draft texts for the Shopware Account (Extension Partner › Extensions › Description & images). Limits and rules are those of the Shopware Store quality guidelines, checked on 2026-11-30:

- [Content and translations](https://developer.shopware.com/docs/guides/development/testing/store/content-and-translations.html): short description 150 to 185 characters, long description at least 200 characters, English and German match 1:1, allowed tags `<a> <p> <br> <b> <strong> <i> <ul> <ol> <li> <h2> <h3> <h4> <h5>`, no inline styles, no contact details, no backlinks, no "plugin" or "shopware" in the display name.
- [Extensions in the account](https://docs.shopware.com/en/shopware-account/extension-partner/extensions/): up to 5 highlights, up to 15 features, up to 5 keywords, one category, images up to 1 MB, up to two YouTube videos.
- [Icons and screenshots](https://docs.shopware.com/en/account-en/adding-pictures-and-icons/how-to): icon 112 x 112 px, screenshots 1920 x 1080 px or larger (16:9, at most 4000 x 2250 px), PNG or JPEG, no transparency.

Master data: technical name `EasyWeekBooking` (it has to start with the manufacturer prefix of the account), license MIT (it cannot be changed after the extension is created), price free.

## English

**Display name**

EasyWeek Online Appointment Booking

**Short description** (177 characters)

Online appointment booking with EasyWeek: a floating Book now button on every storefront page and a booking form block for Shopping Experiences. Included in every EasyWeek plan.

**Description**

```html
<h2>Online appointment booking in your shop</h2>
<p>This extension connects your shop to your EasyWeek booking page. Your customers pick a service, a specialist and a free time and book without leaving your shop.</p>
<h3>What you get</h3>
<ul>
<li>A floating booking button in the corner of every storefront page. A click opens the booking form on top of the page.</li>
<li>The block "EasyWeek booking form" for Shopping Experiences: the booking form inside any layout, the booking form over the full height of the screen for a separate booking page, or a link that opens the form.</li>
<li>Every block can open a location, a service, a specialist, a gift card or a membership straight away.</li>
<li>Settings for every sales channel: booking link, button text, button position and button colour.</li>
<li>On request the booking widget loads only after the visitor has accepted it in the cookie settings of the storefront.</li>
</ul>
<h3>Setup</h3>
<ol>
<li>Install and activate the extension.</li>
<li>Copy your booking link from your EasyWeek account: Integrations and Apps, Booking Widget.</li>
<li>Open the configuration of the extension, paste the link and save. The floating button appears on every storefront page.</li>
<li>For a booking form inside a page open a layout in Shopping Experiences and add the block "EasyWeek booking form" from the block category Form.</li>
</ol>
<h3>Requirements</h3>
<p>You need an EasyWeek account. Online booking is part of every EasyWeek plan, the free one included. More than 50,000 users run their bookings in EasyWeek.</p>
<h3>External service and data</h3>
<p>The extension loads the script widget.js and the booking form from EasyWeek, from the host of your booking link (booking.easyweek.io for most companies). With these requests the IP address and browser details of the visitor and the address of your shop reach EasyWeek. What a visitor enters in the booking form is sent to EasyWeek to create the booking.</p>
<p>In the browser of the visitor the widget can keep the campaign parameters of the visit (utm parameters, gclid, rwg_token) in the local storage under the name ew_tracking. Analytics tools that you have connected in your EasyWeek account (Google Analytics, Google Tag Manager, Meta Pixel, Cookiebot) are loaded by the widget when the booking form is opened. With the setting "Load the booking widget only after cookie consent" none of this loads before the visitor agrees.</p>
```

**Highlights** (up to 5)

1. Floating Book now button on every storefront page
2. Booking form block for Shopping Experiences
3. Customers book without leaving the shop
4. Own booking link and button for every sales channel
5. Optional loading only after cookie consent

**Features** (up to 15)

1. Floating booking button in the bottom right or bottom left corner
2. Button text, visibility of the text and button colour can be set
3. Booking form inside any Shopping Experiences layout
4. Booking form over the full height of the screen for a separate booking page
5. Link that opens the booking form on top of the page
6. Deeper booking links for a location, a service, a specialist, a gift card or a membership
7. Settings for every sales channel
8. Entry in the cookie settings of the storefront when consent is required
9. Works with a Content-Security-Policy of the storefront
10. Any element with the class easyweek-booking-button opens the booking form, for example a menu item
11. Administration and storefront texts in English and German

**Keywords** (up to 5)

booking, appointment, scheduling, calendar, reservation

**Installation manual**

```html
<ol>
<li>Install and activate the extension in Extensions, My extensions.</li>
<li>Copy your booking link from your EasyWeek account: Integrations and Apps, Booking Widget. It starts with https://.</li>
<li>Open the configuration of the extension, paste the booking link and save. Every sales channel can have its own link.</li>
<li>Shopware 6.7 refreshes cached storefront pages with a scheduled task every five minutes. To see the button at once, clear the caches in Settings, System, Caches and indexes.</li>
<li>For a booking form inside a page open Content, Shopping Experiences, edit a layout and add the block "EasyWeek booking form" from the block category Form. In the settings of its element choose the type and, if needed, a deeper booking link.</li>
</ol>
```

## Deutsch

**Anzeigename**

EasyWeek Online-Terminbuchung

**Kurzbeschreibung** (174 Zeichen)

Online-Terminbuchung mit EasyWeek: schwebender Buchungsbutton auf jeder Storefront-Seite und Buchungsformular als Block für Erlebniswelten. In jedem EasyWeek-Tarif enthalten.

**Beschreibung**

```html
<h2>Online-Terminbuchung in deinem Shop</h2>
<p>Diese Erweiterung verbindet deinen Shop mit deiner EasyWeek-Buchungsseite. Deine Kunden wählen eine Dienstleistung, ein Teammitglied und einen freien Termin und buchen, ohne deinen Shop zu verlassen.</p>
<h3>Das bekommst du</h3>
<ul>
<li>Einen schwebenden Buchungsbutton in der Ecke jeder Storefront-Seite. Ein Klick öffnet das Buchungsformular über der Seite.</li>
<li>Den Block „EasyWeek Buchungsformular“ für Erlebniswelten: das Buchungsformular in jedem Layout, das Buchungsformular über die volle Bildschirmhöhe für eine eigene Buchungsseite oder ein Link, der das Formular öffnet.</li>
<li>Jeder Block kann direkt einen Standort, eine Dienstleistung, ein Teammitglied, einen Gutschein oder eine Mitgliedschaft öffnen.</li>
<li>Einstellungen für jeden Verkaufskanal: Buchungslink, Button-Text, Position und Farbe des Buttons.</li>
<li>Auf Wunsch lädt das Buchungs-Widget erst, nachdem der Besucher in den Cookie-Einstellungen der Storefront zugestimmt hat.</li>
</ul>
<h3>Einrichtung</h3>
<ol>
<li>Installiere und aktiviere die Erweiterung.</li>
<li>Kopiere deinen Buchungslink aus deinem EasyWeek-Konto: Integrationen und Apps, Buchungs-Widget.</li>
<li>Öffne die Konfiguration der Erweiterung, füge den Link ein und speichere. Der schwebende Button erscheint auf jeder Storefront-Seite.</li>
<li>Für ein Buchungsformular in einer Seite öffnest du ein Layout in den Erlebniswelten und fügst den Block „EasyWeek Buchungsformular“ aus der Block-Kategorie Formular hinzu.</li>
</ol>
<h3>Voraussetzungen</h3>
<p>Du brauchst ein EasyWeek-Konto. Die Online-Terminbuchung ist in jedem EasyWeek-Tarif enthalten, auch im kostenlosen. Mehr als 50.000 Nutzer verwalten ihre Buchungen mit EasyWeek.</p>
<h3>Externer Dienst und Daten</h3>
<p>Die Erweiterung lädt das Skript widget.js und das Buchungsformular von EasyWeek, vom Host deines Buchungslinks (bei den meisten Unternehmen booking.easyweek.io). Mit diesen Anfragen gelangen die IP-Adresse und die Browserdaten des Besuchers sowie die Adresse deines Shops zu EasyWeek. Was ein Besucher im Buchungsformular eingibt, wird an EasyWeek gesendet, um die Buchung anzulegen.</p>
<p>Im Browser des Besuchers kann das Widget die Kampagnenparameter des Besuchs (utm-Parameter, gclid, rwg_token) im lokalen Speicher unter dem Namen ew_tracking ablegen. Analyse-Tools, die du in deinem EasyWeek-Konto verbunden hast (Google Analytics, Google Tag Manager, Meta Pixel, Cookiebot), lädt das Widget, sobald das Buchungsformular geöffnet wird. Mit der Einstellung „Buchungs-Widget erst nach Cookie-Einwilligung laden“ wird nichts davon geladen, bevor der Besucher zustimmt.</p>
```

**Highlights** (bis zu 5)

1. Schwebender Buchungsbutton auf jeder Storefront-Seite
2. Buchungsformular als Block für Erlebniswelten
3. Kunden buchen, ohne den Shop zu verlassen
4. Eigener Buchungslink und Button für jeden Verkaufskanal
5. Optionales Laden erst nach Cookie-Einwilligung

**Features** (bis zu 15)

1. Schwebender Buchungsbutton unten rechts oder unten links
2. Button-Text, Sichtbarkeit des Textes und Farbe des Buttons einstellbar
3. Buchungsformular in jedem Layout der Erlebniswelten
4. Buchungsformular über die volle Bildschirmhöhe für eine eigene Buchungsseite
5. Link, der das Buchungsformular über der Seite öffnet
6. Tiefere Buchungslinks für einen Standort, eine Dienstleistung, ein Teammitglied, einen Gutschein oder eine Mitgliedschaft
7. Einstellungen für jeden Verkaufskanal
8. Eintrag in den Cookie-Einstellungen der Storefront, wenn eine Einwilligung nötig ist
9. Funktioniert mit einer Content-Security-Policy der Storefront
10. Jedes Element mit der Klasse easyweek-booking-button öffnet das Buchungsformular, zum Beispiel ein Menüpunkt
11. Texte in Administration und Storefront auf Englisch und Deutsch

**Keywords** (bis zu 5)

Terminbuchung, Termin, Buchung, Kalender, Reservierung

**Installationsanleitung**

```html
<ol>
<li>Installiere und aktiviere die Erweiterung unter Erweiterungen, Meine Erweiterungen.</li>
<li>Kopiere deinen Buchungslink aus deinem EasyWeek-Konto: Integrationen und Apps, Buchungs-Widget. Er beginnt mit https://.</li>
<li>Öffne die Konfiguration der Erweiterung, füge den Buchungslink ein und speichere. Jeder Verkaufskanal kann einen eigenen Link haben.</li>
<li>Shopware 6.7 aktualisiert zwischengespeicherte Storefront-Seiten alle fünf Minuten über eine geplante Aufgabe. Um den Button sofort zu sehen, leere die Caches unter Einstellungen, System, Caches und Indizes.</li>
<li>Für ein Buchungsformular in einer Seite öffnest du Inhalte, Erlebniswelten, bearbeitest ein Layout und fügst den Block „EasyWeek Buchungsformular“ aus der Block-Kategorie Formular hinzu. In den Einstellungen des Elements wählst du den Typ und bei Bedarf einen tieferen Buchungslink.</li>
</ol>
```

## Images to prepare

English screenshots for the English listing, German ones for the German listing, each 1920 x 1080 px PNG without transparency, at most 1 MB:

1. Storefront, desktop: a page with the floating "Book now" button (preview image).
2. Storefront, desktop: the booking form opened on top of the page.
3. Storefront, phone width: the floating button and the opened form.
4. Storefront: a Shopping Experiences page with the embedded booking form.
5. Administration: the configuration of the extension.
6. Administration: the block "EasyWeek booking form" in the Shopping Experiences editor with the element settings open.

Icon for the listing: 112 x 112 px, the square of `src/Resources/config/plugin.png` scaled down (full square, no rounded corners, no transparency).
