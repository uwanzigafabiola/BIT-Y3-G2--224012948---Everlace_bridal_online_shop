/* Client-side form validation (the server validates again, never trust the browser). */
(function () {
    'use strict';

    function errorBox(form, name) {
        return form.querySelector('[data-error-for="' + name + '"]');
    }

    function messageFor(input) {
        var v = input.validity;
        var label = input.labels && input.labels[0] ? input.labels[0].textContent.trim() : 'This field';

        if (v.valueMissing) return label + ' is required.';
        if (v.typeMismatch && input.type === 'email') return 'Enter a valid email address.';
        if (v.tooShort) return label + ' must be at least ' + input.minLength + ' characters.';
        if (v.tooLong) return label + ' is too long.';
        if (v.patternMismatch) return input.dataset.msgPattern || 'Invalid format.';
        if (v.rangeUnderflow) return 'Value is below the minimum allowed.';
        if (v.rangeOverflow) return 'Value is above the maximum allowed.';
        if (v.stepMismatch) return 'Enter a value using the allowed increments.';
        if (v.badInput) return 'Enter a valid value.';

        if (input.dataset.match) {
            var other = input.form.elements[input.dataset.match];
            if (other && input.value !== other.value) return 'Passwords do not match.';
        }
        if (input.dataset.notBefore) {
            var start = input.form.elements[input.dataset.notBefore];
            if (start && start.value && input.value && input.value < start.value) {
                return 'End date cannot be before the start date.';
            }
        }
        return '';
    }

    function check(input) {
        var msg = messageFor(input);
        var box = errorBox(input.form, input.name);
        input.classList.toggle('invalid', msg !== '');
        if (box) box.textContent = msg;
        return msg === '';
    }

    function fields(form) {
        return Array.prototype.filter.call(form.elements, function (el) {
            return el.name && el.type !== 'hidden' && el.type !== 'submit' && el.type !== 'button' && el.type !== 'checkbox';
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('form[data-validate]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                var ok = true;
                var first = null;
                fields(form).forEach(function (input) {
                    if (!check(input)) {
                        ok = false;
                        first = first || input;
                    }
                });
                if (!ok) {
                    e.preventDefault();
                    first.focus();
                }
            });

            fields(form).forEach(function (input) {
                input.addEventListener('blur', function () { check(input); });
                input.addEventListener('input', function () {
                    if (input.classList.contains('invalid')) check(input);
                });
            });
        });
    });
})();
