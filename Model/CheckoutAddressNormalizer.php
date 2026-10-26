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

namespace SMCstylus\PostcodeNormalizer\Model;

use Magento\Directory\Helper\Data as DirectoryHelper;
use Magento\Directory\Model\Country\Postcode\ConfigInterface as PostcodeConfig;
use Magento\Directory\Model\Country\Postcode\ValidatorInterface as PostcodeValidator;
use Magento\Framework\Exception\InputException;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\Data\AddressInterface;
use Magento\Quote\Model\Quote\Address as QuoteAddress;
use Monolog\Logger;
use Psr\Log\LoggerInterface;
use SMCstylus\MainCore\Logger\LoggerManager;
use SMCstylus\PostcodeNormalizer\Model\Config\Source\Mode;

class CheckoutAddressNormalizer
{
    private LoggerInterface $logger;

    public function __construct(
        private readonly CartRepositoryInterface $quoteRepository,
        private readonly Config $config,
        private readonly PostcodeNormalizer $postcodeNormalizer,
        private readonly PostcodeValidator $postcodeValidator,
        private readonly PostcodeConfig $postcodeConfig,
        private readonly DirectoryHelper $directoryHelper,
        LoggerManager $loggerManager
    ) {
        // var/log/smcstylus_postcodenormalizer.log; INFO so the optional correction log is written in production too
        $this->logger = $loggerManager->getForModule('SMCstylus_PostcodeNormalizer', Logger::INFO);
    }

    /**
     * Cleans the postcodes and, unless the mode is "clean only", rejects one
     * a payment gateway would refuse, while the customer can still fix it.
     *
     * @throws InputException
     */
    public function normalize(int $cartId, ?AddressInterface ...$addresses): void
    {
        $addresses = array_filter($addresses);
        if ($addresses === []) {
            return;
        }

        $storeId = (int)$this->quoteRepository->getActive($cartId)->getStoreId();
        if (!$this->config->isEnabled($storeId)) {
            return;
        }

        foreach ($addresses as $address) {
            $this->clean($address, $storeId, $cartId);
            $this->validate($address, $storeId);
        }
    }

    /**
     * Runs while the order is being placed: it only cleans, and any problem
     * is logged and skipped, so it can never be the reason an order fails.
     */
    public function normalizeQuoteAddress(QuoteAddress $address): void
    {
        try {
            $quote = $address->getQuote();
            if ($quote === null || !$this->config->isEnabled((int)$quote->getStoreId())) {
                return;
            }

            $this->clean($address, (int)$quote->getStoreId(), (int)$quote->getId());
        } catch (\Throwable $e) {
            $this->logger->warning('Order address left unchanged', [
                'quote_id' => $address->getQuoteId(),
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function clean(AddressInterface $address, int $storeId, int $quoteId): void
    {
        $typed = (string)$address->getPostcode();
        $cleaned = $this->postcodeNormalizer->clean($typed);
        if ($cleaned === $typed) {
            return;
        }

        $address->setPostcode($cleaned);
        if ($this->config->isLogEnabled($storeId)) {
            $this->logger->info('Postcode cleaned', [
                'quote_id' => $quoteId,
                'country' => $address->getCountryId(),
                'from' => $typed,
                'to' => $cleaned,
            ]);
        }
    }

    /** @throws InputException */
    private function validate(AddressInterface $address, int $storeId): void
    {
        $mode = $this->config->getMode($storeId);
        $country = (string)$address->getCountryId();
        if ($mode === Mode::CLEAN || $country === '') {
            return;
        }

        $postcode = (string)$address->getPostcode();
        if ($postcode === '') {
            if (!$this->directoryHelper->isZipCodeOptional($country)) {
                throw new InputException(__('Please enter a postal code.'));
            }
            return;
        }

        $maxLength = $this->config->getMaxLength($storeId);
        if (!$this->postcodeNormalizer->isAccepted($postcode, $maxLength)) {
            throw new InputException(__(
                'The postal code "%1" can contain only Latin letters, digits, spaces and hyphens, %2 characters at most.',
                $postcode,
                $maxLength
            ));
        }

        if ($mode === Mode::STRICT && !$this->matchesCountryFormat($postcode, $country)) {
            throw new InputException(__(
                'The postal code "%1" is not valid for the selected country, for example: %2.',
                $postcode,
                $this->getExample($country)
            ));
        }
    }

    private function matchesCountryFormat(string $postcode, string $country): bool
    {
        try {
            return $this->postcodeValidator->validate($postcode, $country);
        } catch (\InvalidArgumentException) {
            // Magento has no format for this country: nothing to compare against
            return true;
        }
    }

    private function getExample(string $country): string
    {
        $patterns = $this->postcodeConfig->getPostCodes()[$country] ?? [];

        return (string)(reset($patterns)['example'] ?? '');
    }
}
