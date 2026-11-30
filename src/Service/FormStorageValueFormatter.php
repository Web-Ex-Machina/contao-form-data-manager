<?php

declare(strict_types=1);

/**
 * Form Data Manager for Contao Open Source CMS
 * @author     Web Ex Machina
 * @see        https://github.com/Web-Ex-Machina/contao-form-data-manager
 * @license    https://www.gnu.org/licenses/lgpl+gpl-3.0.txt
 */

namespace WEM\ContaoFormDataManagerBundle\Service;

use Contao\StringUtil;

/**
 * Formats a stored form value as a string. Options based fields (radio, checkbox, select) are stored as a
 * serialized array of the selected options and rendered as "label (value),label (value)".
 */
class FormStorageValueFormatter
{
    public function format(mixed $value): string
    {
        $value = StringUtil::deserialize($value);

        if (! \is_array($value)) {
            return (string) $value;
        }

        return implode(',', array_map(
            static fn (array $valueChunk): string => \sprintf('%s (%s)', $valueChunk['label'], $valueChunk['value']),
            $value,
        ));
    }
}
