<?php
/**
 * SMCstylus_PostcodeNormalizer
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-postcode-normalizer
 */

declare(strict_types=1);

namespace SMCstylus\PostcodeNormalizer\Block\Adminhtml\Help;

use SMCstylus\MainCore\Block\Adminhtml\AbstractHelp;

class Index extends AbstractHelp
{
    public function getModuleSystemName(): string
    {
        return 'SMCstylus_PostcodeNormalizer';
    }

    public function getIconClass(): string
    {
        return 'ri-map-2-line';
    }

    public function getConfigUrl(): ?string
    {
        return $this->getUrl('adminhtml/system_config/edit', ['section' => 'smc_postcode_normalizer']);
    }

    public function getAboutUrl(): ?string
    {
        return $this->getUrl('smcpostcodenormalizer/about/index');
    }

    public function getDocSections(): array
    {
        return [
            [
                'id' => 'why',
                'title' => (string)__('Why'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('Payment gateways accept only Latin letters, digits, spaces and hyphens in a postcode. Braintree refuses anything else with "Postal code can only contain letters, numbers, spaces, and hyphens", and it does so after the customer has already confirmed the payment in the bank app, so the customer sees an accepted payment and no order. Magento only warns about a postcode that does not match the country format; it never stops it.')],
                ],
            ],
            [
                'id' => 'cleaning',
                'title' => (string)__('What it cleans'),
                'blocks' => [
                    ['type' => 'table', 'head' => [(string)__('Typed'), (string)__('Saved')], 'rows' => [
                        ['*807185', '807185'],
                        ['sw1a 1aa', 'SW1A 1AA'],
                        ['８０７１８５', '807185'],
                        ['٨٠٧١٨٥', '807185'],
                        ['12345 – 6789', '12345-6789'],
                    ]],
                    ['type' => 'note', 'text' => (string)__('Letters outside A-Z, such as a Cyrillic А typed instead of a Latin A, are not removed: dropping them would change the postcode silently. The validation rejects them instead, so the customer corrects them.')],
                ],
            ],
            [
                'id' => 'modes',
                'title' => (string)__('Validation modes'),
                'blocks' => [
                    ['type' => 'table', 'head' => [(string)__('Mode'), (string)__('Rejects')], 'rows' => [
                        [(string)__('Strict'), (string)__('Characters a gateway refuses, a postcode over the maximum length, a format that does not match the country, and an empty postcode where the country requires one.')],
                        [(string)__('Standard'), (string)__('The same, except the country format, which stays Magento’s usual warning.')],
                        [(string)__('Clean only'), (string)__('Nothing: postcodes are cleaned, never refused.')],
                    ]],
                    ['type' => 'p', 'text' => (string)__('The check runs when checkout saves the shipping address, the billing address and the payment information, so the customer sees the message on the address step, before paying. When the quote becomes an order the postcode is only cleaned: a failure there is logged and never stops the order.')],
                    ['type' => 'note', 'text' => (string)__('The country formats are Magento’s own, from Magento_Directory. A country Magento has no format for gets the character and length check only, and the countries in General → Country Options → Zip/Postal Code is Optional for may leave the postcode empty.')],
                ],
            ],
            [
                'id' => 'settings',
                'title' => (string)__('Settings'),
                'blocks' => [
                    ['type' => 'ol', 'items' => [
                        (string)__('Enable postcode normalization: on by default.'),
                        (string)__('Validation mode: Strict by default.'),
                        (string)__('Maximum length: 10 characters by default, spaces and hyphens included.'),
                        (string)__('Log corrections: off by default; writes each changed postcode to var/log/smcstylus_postcodenormalizer.log.'),
                    ]],
                    ['type' => 'note', 'text' => (string)__('Every setting can differ per website or Store View; the store view of the quote decides, including guest REST checkout requests.')],
                ],
            ],
        ];
    }
}
