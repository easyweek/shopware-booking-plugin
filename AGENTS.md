# AGENTS.md: EasyWeek Booking Shopware 6 plugin

## Adding EasyWeek booking to a Shopware 6 shop

1. Ask the user for their booking link (EasyWeek account › Integrations and Apps › Booking Widget), for example `https://booking.easyweek.io/their-company`. Never invent a company name.
2. Install this plugin from its zip: `bin/console plugin:zip-import EasyWeekBooking.zip && bin/console plugin:refresh && bin/console plugin:install --activate EasyWeekBooking && bin/console cache:clear`.
3. Save the link: Extensions › My extensions › EasyWeek Booking › Configure, or `bin/console system:config:set EasyWeekBooking.config.bookingUrl https://booking.easyweek.io/their-company` (add `--salesChannelId <id>` for one sales channel), then `bin/console cache:clear`.
4. For a booking form inside a page add the block "EasyWeek booking form" to a Shopping Experiences layout; its type is the form inside the page, the form over the full height of the screen, or a link that opens the form.
5. Do not paste the widget script into the theme as well: the plugin already loads it once per page.

Check: one floating button in the storefront, a click opens the booking form, no entry in `var/log/EasyWeekBooking-<date>.log`.

## Working on this repository

- The technical name `EasyWeekBooking` lives in two places only: the class and file name `src/EasyWeekBooking.php` and `extra.shopware-plugin-class` in `composer.json`. Config keys (`<TechnicalName>.config.*`) and the log file name follow it through container parameters set in `EasyWeekBooking::build()`. After a rename build the administration again.
- Settings: `src/Resources/config/config.xml`. `Config/SettingsProvider` validates them when the storefront renders; an invalid configuration shows nothing and logs one warning to the channel `easyweek_booking`. Never replace a missing or invalid value by a default in PHP or Twig.
- Storefront: `views/storefront/base.html.twig` calls the Twig function `easyweek_booking_loader()` and includes `component/easyweek-booking/loader.html.twig`. Options are JSON encoded in `Storefront/LoaderView` with the HEX flags, so they are safe inside a script element.
- Shopping Experiences: element and block `easyweek-booking`. Storefront data comes from `Cms/BookingElementResolver`, templates are `views/storefront/element/` and `views/storefront/block/`, administration sources are `src/Resources/app/administration/src`.
- One loader per page: `Storefront/PageOrigins` tracks it. `Csp/CspSubscriber` adds the booking host to an existing storefront Content-Security-Policy.
- Cookie consent: `Cookie/CookieGroupListener` for Shopware 6.7.3 and newer, `Cookie/LegacyCookieProvider` for older versions; `services.php` registers the one that fits.
- Every visible string is a snippet (`src/Resources/snippet` for the storefront, `module/sw-cms/snippet` for the administration) or a translated label in `config.xml`, in en-GB and de-DE.
- Checks, all through the official CLI: `shopware-cli extension format .`, `shopware-cli extension build .`, `shopware-cli extension validate .` and `shopware-cli extension validate . --check-against lowest`. The CLI needs PHP 8.2+, Node 20+ and Composer, or run it from `ghcr.io/shopware/shopware-cli`. Validation leaves its dependency cache in `var/cache/shopware-cli`; it is ignored by git and must not be copied into a shop.
- After replacing the plugin files of an installed plugin without a version change (for example a second `plugin:zip-import` of 1.0.0) run `bin/console assets:install`: the zip is built with a new file name for the administration script, and the shop keeps serving the old public copy otherwise.
- The release zip: `shopware-cli extension zip . --disable-git --release --filename EasyWeekBooking.zip`, then `shopware-cli extension validate EasyWeekBooking.zip`. With git tags in place drop `--disable-git`.
- Store texts and the publishing checklist: `catalog/shopware-store-listing.md`.
