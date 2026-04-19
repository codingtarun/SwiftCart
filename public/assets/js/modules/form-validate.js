/**
 * FormValidate — inline validation on blur for all forms.
 *
 * Validates on blur (not keystroke) per Material Design guidelines.
 * Shows error below the field, focuses first invalid field on submit.
 *
 * Works automatically on any <form> with [data-validate] attribute.
 * Uses HTML5 constraint validation API — no custom rules needed.
 *
 * Error markup injected:
 *   <span class="form-error" role="alert">Message</span>
 */
const FormValidate = {

    init() {
        // Validate on blur
        document.addEventListener('focusout', e => {
            const input = e.target;
            if (!input.closest('form[data-validate]')) return;
            if (!input.matches('input, select, textarea')) return;

            this._validateField(input);
        });

        // Clear error on input (user is fixing it)
        document.addEventListener('input', e => {
            const input = e.target;
            if (!input.closest('form[data-validate]')) return;

            // Only clear if it was previously invalid
            if (input.classList.contains('is-invalid')) {
                this._clearError(input);
            }
        });

        // Validate all on submit
        document.addEventListener('submit', e => {
            const form = e.target;
            if (!form.matches('form[data-validate]')) return;

            const inputs = form.querySelectorAll('input, select, textarea');
            let firstInvalid = null;

            inputs.forEach(input => {
                if (!this._validateField(input) && !firstInvalid) {
                    firstInvalid = input;
                }
            });

            if (firstInvalid) {
                e.preventDefault();
                firstInvalid.focus();
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    },

    /**
     * Validate a single field. Returns true if valid.
     */
    _validateField(input) {
        // Skip hidden, submit, button, reset inputs
        if (input.type === 'hidden' || input.type === 'submit' ||
            input.type === 'button' || input.type === 'reset') return true;

        // Skip if not required and empty
        if (!input.required && !input.value.trim()) {
            this._clearError(input);
            return true;
        }

        if (input.checkValidity()) {
            this._clearError(input);
            return true;
        }

        this._showError(input, this._getMessage(input));
        return false;
    },

    _showError(input, message) {
        this._clearError(input);

        input.classList.add('is-invalid');
        input.setAttribute('aria-invalid', 'true');

        const error = document.createElement('span');
        error.className = 'form-error';
        error.setAttribute('role', 'alert');
        error.textContent = message;

        // Insert after input (or after password-field wrapper)
        const wrapper = input.closest('.password-field');
        const target  = wrapper || input;
        target.parentNode.insertBefore(error, target.nextSibling);
    },

    _clearError(input) {
        input.classList.remove('is-invalid');
        input.removeAttribute('aria-invalid');

        const wrapper = input.closest('.password-field');
        const target  = wrapper || input;
        const error   = target.parentNode.querySelector('.form-error');
        if (error) error.remove();
    },

    _getMessage(input) {
        // Custom messages for common patterns
        if (input.validity.valueMissing) {
            const label = input.closest('.form-group')?.querySelector('.form-label');
            const name  = label?.textContent?.replace(/\*/g, '').trim() || 'This field';
            return `${name} is required`;
        }
        if (input.validity.typeMismatch) {
            if (input.type === 'email') return 'Please enter a valid email address';
            if (input.type === 'url')   return 'Please enter a valid URL';
            return 'Please enter a valid value';
        }
        if (input.validity.tooShort) {
            return `Must be at least ${input.minLength} characters`;
        }
        if (input.validity.patternMismatch) {
            if (input.name === 'pincode') return 'Enter a valid 6-digit pincode';
            if (input.name === 'phone')   return 'Enter a valid phone number';
            return 'Please match the required format';
        }
        return input.validationMessage || 'Invalid value';
    },
};

export default FormValidate;
