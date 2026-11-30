<?php

declare(strict_types=1);

/**
 * Form Data Manager for Contao Open Source CMS
 * @author     Web Ex Machina
 * @see        https://github.com/Web-Ex-Machina/contao-form-data-manager
 * @license    https://www.gnu.org/licenses/lgpl+gpl-3.0.txt
 */

namespace WEM\ContaoFormDataManagerBundle\Service;

use Contao\CoreBundle\Framework\ContaoFramework;
use Contao\FormModel;
use Contao\Model\Collection;
use Symfony\Contracts\Translation\TranslatorInterface;
use WEM\ContaoFormDataManagerBundle\Exceptions\EmailFieldNotMandatoryInForm;
use WEM\ContaoFormDataManagerBundle\Exceptions\FormNotConfiguredToStoreValues;
use WEM\ContaoFormDataManagerBundle\Exceptions\NoEmailFieldInForm;
use WEM\ContaoFormDataManagerBundle\Model\FormField;

/**
 * Checks that a form is configured to be managed by the Form Data Manager.
 */
class FormConfigurationChecker
{
    public function __construct(
        private readonly ContaoFramework $framework,
        private readonly TranslatorInterface $translator,
    ) {
    }

    /**
     * @throws FormNotConfiguredToStoreValues
     * @throws NoEmailFieldInForm
     * @throws EmailFieldNotMandatoryInForm
     * @throws \RuntimeException
     */
    public function check(int|string $formId): void
    {
        $this->framework->initialize();

        $objForm = $this->framework->getAdapter(FormModel::class)->findById($formId);

        if (! $objForm instanceof FormModel) {
            throw new \RuntimeException('Form not found');
        }

        if (! $objForm->storeViaFormDataManager) {
            throw new FormNotConfiguredToStoreValues($this->translator->trans('WEM.FDM.FORM.notManagedByFDM', [], 'contao_default'));
        }

        $objFormFieldEmail = $this->framework->getAdapter(FormField::class)->findItems([
            'pid' => $formId,
            'name' => 'email',
        ]);

        if (! $objFormFieldEmail instanceof Collection) {
            throw new NoEmailFieldInForm($this->translator->trans('WEM.FDM.FORM.noEmailField', [], 'contao_default'));
        }

        if (! $objFormFieldEmail->mandatory) {
            throw new EmailFieldNotMandatoryInForm($this->translator->trans('WEM.FDM.FORM.emailFieldPresentButNotMandatory', [], 'contao_default'));
        }
    }

    public function isCompliant(int|string $formId): bool
    {
        try {
            $this->check($formId);
        } catch (\Exception) {
            return false;
        }

        return true;
    }
}
