<?php

declare(strict_types=1);

/**
 * Form Data Manager for Contao Open Source CMS
 * @author     Web Ex Machina
 * @see        https://github.com/Web-Ex-Machina/contao-form-data-manager
 * @license    https://www.gnu.org/licenses/lgpl+gpl-3.0.txt
 */

namespace WEM\ContaoFormDataManagerBundle\Tests\Service;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use WEM\ContaoFormDataManagerBundle\Service\FormStorageValueFormatter;

class FormStorageValueFormatterTest extends TestCase
{
    #[DataProvider('valueProvider')]
    public function testFormatsTheStoredValue(mixed $value, string $expected): void
    {
        $this->assertSame($expected, new FormStorageValueFormatter()->format($value));
    }

    public static function valueProvider(): iterable
    {
        yield 'plain string' => ['John', 'John'];
        yield 'empty string' => ['', ''];
        yield 'null' => [null, ''];
        yield 'integer' => [42, '42'];
        yield 'single option' => [
            serialize([
                'fr' => [
                    'label' => 'France',
                    'value' => 'fr',
                ],
            ]),
            'France (fr)',
        ];
        yield 'multiple options' => [
            serialize([
                'fr' => [
                    'label' => 'France',
                    'value' => 'fr',
                ],
                'de' => [
                    'label' => 'Germany',
                    'value' => 'de',
                ],
            ]),
            'France (fr),Germany (de)',
        ];
    }
}
