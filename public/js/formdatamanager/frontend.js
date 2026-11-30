/**
 * Form Data Manager: fills the technical fields used to compute the submission statistics
 * (first appearance and first interaction timestamps).
 *
 * Everything is scoped to the FormDataManager class, only exposed as window.WEM.FormDataManager so that
 * forms added later to the page (AJAX, modals…) can be managed with FormDataManager.manage(element).
 */
(() => {
    class FormDataManager {
        static INTERACTION_EVENTS = ['keydown', 'keyup', 'click'];

        static MODAL_SELECTOR = '.modalFW';

        #form;

        #onFirstInteraction = () => this.#handleFirstInteraction();

        constructor(form) {
            this.#form = form;
        }

        /**
         * Manages the Form Data Manager forms contained in the given element (or the element itself).
         */
        static manage(root = document) {
            const forms = root instanceof HTMLFormElement ? [root] : root.querySelectorAll('form');

            forms.forEach((form) => {
                if (FormDataManager.#isManageable(form)) {
                    new FormDataManager(form).init();
                }
            });
        }

        static #isManageable(form) {
            return 'true' !== form.dataset.fdm && null !== form.querySelector('[name="fdm[first_appearance]"]');
        }

        /**
         * Forms displayed in a modal are only managed once the modal is opened.
         */
        static boot() {
            document.querySelectorAll('form').forEach((form) => {
                if (!form.closest(FormDataManager.MODAL_SELECTOR)) {
                    FormDataManager.manage(form);
                }
            });

            const observer = new MutationObserver((mutations) => {
                mutations.forEach(({ target }) => {
                    if (target.classList.contains('active')) {
                        FormDataManager.manage(target);
                    }
                });
            });

            document.querySelectorAll(FormDataManager.MODAL_SELECTOR).forEach((modal) => {
                observer.observe(modal, { attributes: true, attributeFilter: ['class'] });
            });
        }

        init() {
            this.#setField('first_appearance', Date.now());
            FormDataManager.INTERACTION_EVENTS.forEach((type) => this.#form.addEventListener(type, this.#onFirstInteraction));
            this.#form.dataset.fdm = 'true';
        }

        #handleFirstInteraction() {
            this.#setField('first_interaction', Date.now(), false);
            FormDataManager.INTERACTION_EVENTS.forEach((type) => this.#form.removeEventListener(type, this.#onFirstInteraction));
        }

        #setField(name, value, overwrite = true) {
            const field = this.#form.querySelector(`[name="fdm[${name}]"]`);

            if (field && (overwrite || '' === field.value)) {
                field.value = value;
            }
        }
    }

    window.WEM = window.WEM || {};
    window.WEM.FormDataManager = FormDataManager;

    if ('loading' === document.readyState) {
        document.addEventListener('DOMContentLoaded', () => FormDataManager.boot());
    } else {
        FormDataManager.boot();
    }
})();
