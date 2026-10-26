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

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use SMCstylus\PostcodeNormalizer\Model\Config\Source\Mode;

class Config
{
    private const XML_PATH_ENABLED = 'smc_postcode_normalizer/general/enabled';
    private const XML_PATH_MODE = 'smc_postcode_normalizer/general/mode';
    private const XML_PATH_MAX_LENGTH = 'smc_postcode_normalizer/general/max_length';
    private const XML_PATH_LOG = 'smc_postcode_normalizer/general/log';

    public function __construct(private readonly ScopeConfigInterface $scopeConfig)
    {
    }

    public function isEnabled(int $storeId): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_ENABLED, ScopeInterface::SCOPE_STORE, $storeId);
    }

    public function getMode(int $storeId): string
    {
        $mode = (string)$this->scopeConfig->getValue(self::XML_PATH_MODE, ScopeInterface::SCOPE_STORE, $storeId);

        return \in_array($mode, [Mode::STRICT, Mode::STANDARD, Mode::CLEAN], true) ? $mode : Mode::STRICT;
    }

    public function getMaxLength(int $storeId): int
    {
        return max(1, (int)$this->scopeConfig->getValue(self::XML_PATH_MAX_LENGTH, ScopeInterface::SCOPE_STORE, $storeId));
    }

    public function isLogEnabled(int $storeId): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_LOG, ScopeInterface::SCOPE_STORE, $storeId);
    }
}
