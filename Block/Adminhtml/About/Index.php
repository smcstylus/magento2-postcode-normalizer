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

namespace SMCstylus\PostcodeNormalizer\Block\Adminhtml\About;

use SMCstylus\MainCore\Block\Adminhtml\AbstractAbout;

class Index extends AbstractAbout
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

    public function getHelpUrl(): ?string
    {
        return $this->getUrl('smcpostcodenormalizer/help/index');
    }

    public function getCapabilityGroups(): array
    {
        return [[
            'label' => (string)__('Checkout postcodes'),
            'items' => [
                ['icon' => 'ri-eraser-line', 'title' => (string)__('Cleans what customers type'), 'text' => (string)__('Removes symbols such as *, turns full-width and other non-Latin digits into 0-9 and upper-cases letters, on billing and shipping addresses, including the final quote-to-order conversion.')],
                ['icon' => 'ri-bank-card-line', 'title' => (string)__('Stops gateway refusals early'), 'text' => (string)__('A postcode a payment gateway such as Braintree would refuse is rejected when the address is saved, before the customer confirms the payment with the bank.')],
                ['icon' => 'ri-global-line', 'title' => (string)__('Worldwide'), 'text' => (string)__('Uses the postcode formats Magento already knows for each country; countries without a postcode are accepted empty.')],
            ],
        ]];
    }

    public function getSetupSteps(): array
    {
        return [
            [
                'title' => (string)__('Choose the validation mode'),
                'text' => (string)__('Strict checks the country format too, Standard only the characters and length, Clean only never stops a customer. Override any setting per website or Store View.'),
                'url' => $this->getConfigUrl(),
                'link' => (string)__('Open settings'),
            ],
            [
                'title' => (string)__('Watch the corrections'),
                'text' => (string)__('Turn on Log corrections for a while to see which postcodes customers type and how they were cleaned.'),
            ],
        ];
    }
}
