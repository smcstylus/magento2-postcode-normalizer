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

use Magento\Quote\Model\Quote\Address;
use Magento\Quote\Model\Quote\Address\ToOrderAddress;
use SMCstylus\PostcodeNormalizer\Model\CheckoutAddressNormalizer;

class NormalizeOrderAddress
{
    public function __construct(private readonly CheckoutAddressNormalizer $normalizer)
    {
    }

    public function beforeConvert(ToOrderAddress $subject, Address $address, array $data = []): array
    {
        $this->normalizer->normalizeQuoteAddress($address);

        return [$address, $data];
    }
}
