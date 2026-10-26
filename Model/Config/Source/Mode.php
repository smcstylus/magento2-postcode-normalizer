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

namespace SMCstylus\PostcodeNormalizer\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Mode implements OptionSourceInterface
{
    public const STRICT = 'strict';
    public const STANDARD = 'standard';
    public const CLEAN = 'clean';

    public function toOptionArray(): array
    {
        return [
            ['value' => self::STRICT, 'label' => __('Strict: characters, length and the country format')],
            ['value' => self::STANDARD, 'label' => __('Standard: characters and length; the country format is only a warning')],
            ['value' => self::CLEAN, 'label' => __('Clean only: never reject a postcode')],
        ];
    }
}
