# Changelog

All notable changes to this module are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.5] - 2026-10-26

### Changed

- Stores > Configuration: the section label no longer repeats "SMCstylus" (the SMCstylus tab already says it).

## [1.0.0] - 2026-10-19

### Added

- Postcode cleaning on checkout billing and shipping addresses: symbols such as `*` are removed,
  full-width and other non-Latin digits become 0-9, dashes become a hyphen, spacing is collapsed
  and Latin letters are upper-cased. Letters outside A-Z are kept for the validation to reject.
- Validation when checkout saves the shipping address, the billing address and the payment
  information (guest and logged-in), in three modes: Strict (characters, length and Magento's
  country format), Standard (characters and length) and Clean only.
- The quote-to-order conversion cleans again and never stops an order: a failure is logged.
- Settings at Default Config, website and Store View: enable, validation mode, maximum length
  (default 10) and an optional log of corrections in `var/log/smcstylus_postcodenormalizer.log`.
- Settings, Help and About pages under SMCstylus Tools; translations en, ro, fr, de, it.
## [Unreleased]

## [1.0.4] - 2026-10-19

### Changed

- The About and Help pages use the map icon (`ri-map-2-line`); the README Help screenshot shows it.

## [1.0.3] - 2026-10-19

### Changed

- Requires SMCstylus Main Core 1.8.4 or later: before 1.7.5 Main Core writes no module log in production mode, errors included, and before 1.8.3 the About page links documentation and support to a site that does not exist yet.

## [1.0.2] - 2026-10-19

### Changed

- PHP support is stated as 8.1 – 8.2, the versions Magento 2.4.6 supports; it said 8.3, which needs Magento 2.4.7 or later.

## [1.0.1] - 2026-10-19

### Added

- First public release, under the MIT licence.
- Cleans checkout postcodes on billing and shipping addresses: symbols such as `*` are removed,
  full-width and other non-Latin digits become 0-9, dashes become a hyphen, spacing is collapsed
  and Latin letters are upper-cased.
- Rejects, while the customer is still on the address step, a postcode a payment gateway such as
  Braintree would refuse, in three modes: Strict, Standard and Clean only. The quote-to-order
  conversion only cleans and never stops an order.
- Settings at Default Config, website and Store View: enable, validation mode, maximum length
  (default 10) and an optional log of corrections.
- Settings, Help and About pages under SMCstylus Tools; translations in 18 languages.
