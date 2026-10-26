<div align="center">

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="media/readme/logo-light.svg">
  <img src="media/readme/logo.svg" alt="SMCstylus" width="72">
</picture>

# Postcode Normalizer

**Clean and check checkout postcodes before the payment, so a gateway such as Braintree never refuses `*807185` after the customer has already confirmed the payment.**

[![Magento](https://img.shields.io/badge/Magento-2.4.5%20–%202.4.6--p15-EE672F?logo=magento&logoColor=white)](#requirements)
[![PHP](https://img.shields.io/badge/PHP-8.1%20–%208.2-777BB4?logo=php&logoColor=white)](#requirements)
[![License: MIT](https://img.shields.io/badge/License-MIT-2ea44f)](LICENSE)
[![Languages](https://img.shields.io/badge/i18n-18%20languages-0a7bbb)](#languages)

[Highlights](#highlights) · [What it cleans](#what-it-cleans) · [Validation modes](#validation-modes) · [Screenshots](#screenshots) · [Install](#install) · [Documentation](https://github.com/smcstylus/magento2-postcode-normalizer#readme)

<br>

<a href="media/readme/settings.png"><img src="media/readme/settings.png" alt="Postcode Normalizer settings" width="900"></a>

<sub>The settings: switch it on, choose the validation mode and the maximum length, at Default Config, per website or per Store View.</sub>

</div>

---

## Why

Payment gateways accept only Latin letters, digits, spaces and hyphens in a postcode. Braintree
refuses anything else with *"Postal code can only contain letters, numbers, spaces, and
hyphens"* — and it does so after 3-D Secure, when the customer has already approved the payment
in the bank app. The customer sees an accepted payment, is sent back to the shop, and there is no
order.

Customers do type such postcodes: an asterisk copied from the required-field label (`*807185`),
digits from a Chinese or Arabic keyboard (`８０７１８５`, `٨٠٧١٨٥`), a comma or a dot. Magento only
warns when a postcode does not match the country format; it never stops it.

## Highlights

<table>
<tr>
<td width="33%" valign="top">

### 🧹 Cleans quietly
Drops symbols, turns any digit into 0-9, normalises dashes and spaces, upper-cases letters.

</td>
<td width="33%" valign="top">

### 🛑 Rejects early
A postcode a gateway would refuse is stopped on the address step, with a clear message, before
any payment.

</td>
<td width="33%" valign="top">

### 🌍 Worldwide
Uses the country formats Magento already ships; countries without postcodes may leave it empty.

</td>
</tr>
<tr>
<td valign="top">

### 🎚️ Three modes
Strict, Standard or Clean only — choose how much the shop may refuse.

</td>
<td valign="top">

### 🏬 Per Store View
Every setting at Default Config, per website or per Store View.

</td>
<td valign="top">

### 🛡️ Never blocks an order
When the quote becomes an order the postcode is only cleaned; a failure there is logged.

</td>
</tr>
</table>

## What it cleans

| Typed at checkout | Saved as |
| --- | --- |
| `*807185` | `807185` |
| `sw1a 1aa` | `SW1A 1AA` |
| `８０７１８５` (full-width) | `807185` |
| `٨٠٧١٨٥` (Arabic-Indic) | `807185` |
| `12345 – 6789` | `12345-6789` |
| `SW1А 1AA` (Cyrillic `А`) | kept, then rejected by the validation — removing it would change the postcode silently |

## Validation modes

| Mode | Rejects |
| --- | --- |
| **Strict** (default) | characters a gateway refuses, more than the maximum length, a format that does not match the country, an empty postcode where the country requires one |
| **Standard** | the same, except the country format, which stays Magento's usual warning |
| **Clean only** | nothing — postcodes are cleaned, never refused |

The check runs when checkout saves the shipping address, the billing address and the payment
information, guest and logged-in. The country formats are Magento's own (`Magento_Directory`);
a country Magento has no format for gets the character and length check only.

## Settings

**Stores → Configuration → SMCstylus → Postcode Normalizer**

| Setting | Default |
| --- | --- |
| Enable postcode normalization | Yes |
| Validation mode | Strict |
| Maximum length | 10 characters, spaces and hyphens included |
| Log corrections | No — when on, every changed postcode goes to `var/log/smcstylus_postcodenormalizer.log` |

## Languages

Admin texts and the checkout messages shoppers see, in 18 languages: English, Romanian, French,
German, Italian, Spanish (`es_ES`, `es_MX`), Portuguese (`pt_BR`, `pt_PT`), Dutch, Polish, Czech,
Hungarian, Swedish, Turkish, Russian, Ukrainian, Japanese, Simplified Chinese (`zh_Hans_CN`) and
Korean.

## Screenshots

Click any screenshot to view it at full size.

**The Help page in the admin**

<a href="media/readme/help.png"><img src="media/readme/help.png" alt="Postcode Normalizer Help page" width="900"></a>

<sub>Every module ships a Help page with the full guide, and an About page.</sub>

## Requirements

- Magento Open Source 2.4.5 – 2.4.6-p15
- PHP 8.1 – 8.2 with `ext-intl`
- [SMCstylus_MainCore](https://github.com/smcstylus/magento2-main-core) >= 1.8.4

## Install

```bash
bin/magento module:enable SMCstylus_PostcodeNormalizer
bin/magento setup:upgrade
bin/magento cache:flush
```

In the admin menu: **SMCstylus Tools → Postcode Normalizer** — Settings, Help and About.

## Links

- [Repository](https://github.com/smcstylus/magento2-postcode-normalizer)
- [Documentation](https://github.com/smcstylus/magento2-postcode-normalizer#readme)
- [Changelog](https://github.com/smcstylus/magento2-postcode-normalizer/blob/main/CHANGELOG.md)

## License

[MIT](LICENSE) © Mihai Calin Simion · [simion.mihai.calin@gmail.com](mailto:simion.mihai.calin@gmail.com) · [smcstylus.com](https://smcstylus.com) · [github.com/smcstylus](https://github.com/smcstylus)
