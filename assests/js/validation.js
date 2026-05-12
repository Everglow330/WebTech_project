const validateForm = (formId) => {
    const form = document.getElementById(formId);
    if (!form) return;

    form.addEventListener('submit', (e) => {
        let errors = [];
        const email = form.querySelector('[name="email"]').value;
        const password = form.querySelector('[name="password"]')?.value;
        const phone = form.querySelector('[name="phone"]').value;

        // Email Validation
        if (!email.includes('@')) errors.push("Invalid email address.");
        
        // Password length check (only for registration/password change)
        if (password && password.length < 8) {
            errors.push("Password must be at least 8 characters.");
        }

        // Phone check
        if (!/^\d+$/.test(phone)) errors.push("Phone number must contain only digits.");

        if (errors.length > 0) {
            e.preventDefault();
            alert(errors.join('\n'));
        }
    });
};

validateForm('registrationForm');
validateForm('profileForm');