<?php

declare(strict_types=1);

/**
 * Form Data Manager for Contao Open Source CMS
 * @author     Web Ex Machina
 * @see        https://github.com/Web-Ex-Machina/contao-form-data-manager
 * @license    https://www.gnu.org/licenses/lgpl+gpl-3.0.txt
 */

namespace WEM\ContaoFormDataManagerBundle\Tests\Service;

use Contao\FormModel;
use Contao\Model\Collection;
use Contao\TestCase\ContaoTestCase;
use Symfony\Contracts\Translation\TranslatorInterface;
use WEM\ContaoFormDataManagerBundle\Exceptions\EmailFieldNotMandatoryInForm;
use WEM\ContaoFormDataManagerBundle\Exceptions\FormNotConfiguredToStoreValues;
use WEM\ContaoFormDataManagerBundle\Exceptions\NoEmailFieldInForm;
use WEM\ContaoFormDataManagerBundle\Model\FormField;
use WEM\ContaoFormDataManagerBundle\Service\FormConfigurationChecker;

class FormConfigurationCheckerTest extends ContaoTestCase
{
    public function testThrowsIfTheFormDoesNotExist(): void
    {
        $checker = $this->createChecker(null, null);

        $this->expectException(\RuntimeException::class);

        $checker->check(1);
    }

    public function testThrowsIfTheFormIsNotManagedByTheFormDataManager(): void
    {
        $checker = $this->createChecker($this->createForm(false), null);

        $this->expectException(FormNotConfiguredToStoreValues::class);
        $this->expectExceptionMessage('WEM.FDM.FORM.notManagedByFDM');

        $checker->check(1);
    }

    public function testThrowsIfTheFormHasNoEmailField(): void
    {
        $checker = $this->createChecker($this->createForm(true), null);

        $this->expectException(NoEmailFieldInForm::class);
        $this->expectExceptionMessage('WEM.FDM.FORM.noEmailField');

        $checker->check(1);
    }

    public function testThrowsIfTheEmailFieldIsNotMandatory(): void
    {
        $checker = $this->createChecker($this->createForm(true), $this->createEmailFields(false));

        $this->expectException(EmailFieldNotMandatoryInForm::class);
        $this->expectExceptionMessage('WEM.FDM.FORM.emailFieldPresentButNotMandatory');

        $checker->check(1);
    }

    public function testAcceptsACompliantForm(): void
    {
        $checker = $this->createChecker($this->createForm(true), $this->createEmailFields(true));

        $checker->check(1);

        $this->assertTrue($checker->isCompliant(1));
    }

    public function testIsNotCompliantWhenTheCheckFails(): void
    {
        $this->assertFalse($this->createChecker($this->createForm(false), null)->isCompliant(1));
    }

    private function createChecker(FormModel|null $form, Collection|null $emailFields): FormConfigurationChecker
    {
        $framework = $this->createContaoFrameworkStub([
            FormModel::class => $this->createConfiguredAdapterStub([
                'findById' => $form,
            ]),
            FormField::class => $this->createConfiguredAdapterStub([
                'findItems' => $emailFields,
            ]),
        ]);

        $translator = $this->createStub(TranslatorInterface::class);
        $translator
            ->method('trans')
            ->willReturnArgument(0)
        ;

        return new FormConfigurationChecker($framework, $translator);
    }

    private function createForm(bool $storeViaFormDataManager): FormModel
    {
        return $this->createClassWithPropertiesStub(FormModel::class, [
            'storeViaFormDataManager' => $storeViaFormDataManager,
        ]);
    }

    private function createEmailFields(bool $mandatory): Collection
    {
        return $this->createClassWithPropertiesStub(Collection::class, [
            'mandatory' => $mandatory,
        ]);
    }
}
