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

use Magento\Checkout\Model\GuestPaymentInformationManagement;
use Magento\Quote\Api\Data\AddressInterface;
use Magento\Quote\Api\Data\PaymentInterface;
use Magento\Quote\Model\MaskedQuoteIdToQuoteIdInterface;
use SMCstylus\PostcodeNormalizer\Model\CheckoutAddressNormalizer;

/**
 * The guest payment step sets the billing address on the quote itself instead
 * of going through the billing-address service, so it needs its own plugin.
 */
class NormalizeGuestPaymentInformation
{
    public function __construct(
        private readonly CheckoutAddressNormalizer $normalizer,
        private readonly MaskedQuoteIdToQuoteIdInterface $maskedQuoteIdToQuoteId
    ) {
    }

    public function beforeSavePaymentInformation(
        GuestPaymentInformationManagement $subject,
        $cartId,
        $email,
        PaymentInterface $paymentMethod,
        ?AddressInterface $billingAddress = null
    ): array {
        if ($billingAddress !== null) {
            $this->normalizer->normalize($this->maskedQuoteIdToQuoteId->execute((string)$cartId), $billingAddress);
        }

        return [$cartId, $email, $paymentMethod, $billingAddress];
    }
}
