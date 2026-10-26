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

final class PostcodeNormalizer
{
    /**
     * Turns what a customer typed into a postcode payment gateways accept:
     * full-width and other non-Latin digits become 0-9, any dash becomes a
     * hyphen, symbols such as `*` `.` `,` `/` are dropped, spacing is
     * collapsed and Latin letters are upper-cased.
     *
     * Letters outside A-Z (Cyrillic, Greek, accented) are kept on purpose:
     * dropping them would silently change the postcode, so they are left for
     * isAccepted() to reject.
     */
    public function clean(string $postcode): string
    {
        $value = \Normalizer::normalize($postcode, \Normalizer::FORM_KC);
        $value = \is_string($value) ? $value : $postcode;

        $value = (string)preg_replace_callback(
            '/\p{Nd}/u',
            static fn (array $m): string => (string)\IntlChar::charDigitValue($m[0]),
            $value
        );
        $value = (string)preg_replace('/\p{Pd}/u', '-', $value);
        $value = (string)preg_replace('/[^\p{L}\p{Nd}\s-]+/u', '', $value);
        $value = (string)preg_replace('/\s+/u', ' ', $value);
        $value = (string)preg_replace('/ ?-[- ]*/', '-', $value);

        return strtr(trim($value, ' -'), 'abcdefghijklmnopqrstuvwxyz', 'ABCDEFGHIJKLMNOPQRSTUVWXYZ');
    }

    /**
     * The character set and length gateways such as Braintree accept:
     * Latin letters, digits, spaces and hyphens.
     */
    public function isAccepted(string $postcode, int $maxLength): bool
    {
        return strlen($postcode) <= $maxLength && preg_match('/^[A-Za-z0-9 -]*$/', $postcode) === 1;
    }
}
