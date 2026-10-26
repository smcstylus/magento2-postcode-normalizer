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

namespace SMCstylus\PostcodeNormalizer\Plugin;

use Magento\Checkout\Api\Data\ShippingInformationInterface;
use Magento\Checkout\Model\ShippingInformationManagement;
use SMCstylus\PostcodeNormalizer\Model\CheckoutAddressNormalizer;

class NormalizeShippingInformation
{
    public function __construct(private readonly CheckoutAddressNormalizer $normalizer)
    {
    }

    public function beforeSaveAddressInformation(
        ShippingInformationManagement $subject,
        $cartId,
        ShippingInformationInterface $addressInformation
    ): array {
        $this->normalizer->normalize(
            (int)$cartId,
            $addressInformation->getShippingAddress(),
            $addressInformation->getBillingAddress()
        );

        return [$cartId, $addressInformation];
    }
}
