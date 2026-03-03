document.addEventListener('DOMContentLoaded', function() {
    initializePasswordToggles();
});

function initializePasswordToggles() {
    const passwordInputs = document.querySelectorAll('input[type="password"]');
    passwordInputs.forEach(function(input) {
        setupPasswordToggle(input);
    });
}

function setupPasswordToggle(input) {
    const wrapper = input.parentElement;
    if (wrapper && wrapper.classList.contains('input-group-merge')) {
        const existingToggle = wrapper.querySelector('.password-toggle-icon');
        if (existingToggle) {
            if (!existingToggle.hasAttribute('data-toggle-initialized')) {
                attachToggleEvents(input, existingToggle);
            }
            return;
        }
    }

    let newWrapper = input.parentElement;
    if (!newWrapper || !newWrapper.classList.contains('input-group')) {
        newWrapper = document.createElement('div');
        newWrapper.className = 'input-group input-group-merge';
        input.parentNode.insertBefore(newWrapper, input);
        newWrapper.appendChild(input);
    }

    let toggleBtn = newWrapper.querySelector('.password-toggle-icon');
    if (!toggleBtn) {
        toggleBtn = document.createElement('span');
        toggleBtn.className = 'input-group-text cursor-pointer password-toggle-icon';
        toggleBtn.setAttribute('role', 'button');
        toggleBtn.setAttribute('tabindex', '0');

        const eyeIcon = document.createElement('i');
        eyeIcon.className = 'bx bx-hide';
        toggleBtn.appendChild(eyeIcon);

        newWrapper.appendChild(toggleBtn);
    }

    attachToggleEvents(input, toggleBtn);
}

function attachToggleEvents(input, toggleBtn) {
    toggleBtn.setAttribute('data-toggle-initialized', 'true');
    
    const eyeIcon = toggleBtn.querySelector('i');

    toggleBtn.addEventListener('click', function() {
        togglePasswordVisibility(input, eyeIcon);
    });

    toggleBtn.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            togglePasswordVisibility(input, eyeIcon);
        }
    });
}

function togglePasswordVisibility(input, icon) {
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bx-hide');
        icon.classList.add('bx-show');
    } else {
        input.type = 'password';
        icon.classList.remove('bx-show');
        icon.classList.add('bx-hide');
    }
}
