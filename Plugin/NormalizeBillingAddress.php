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

use Magento\Quote\Api\Data\AddressInterface;
use Magento\Quote\Model\BillingAddressManagement;
use SMCstylus\PostcodeNormalizer\Model\CheckoutAddressNormalizer;

class NormalizeBillingAddress
{
    public function __construct(private readonly CheckoutAddressNormalizer $normalizer)
    {
    }

    public function beforeAssign(
        BillingAddressManagement $subject,
        $cartId,
        AddressInterface $address,
        $useForShipping = false
    ): array {
        $this->normalizer->normalize((int)$cartId, $address);

        return [$cartId, $address, $useForShipping];
    }
}
