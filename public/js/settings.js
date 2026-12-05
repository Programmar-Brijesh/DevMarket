document.addEventListener('DOMContentLoaded', function () {
    const disabledLinks = document.querySelectorAll('.disabled-link');
    disabledLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
        });
    });

    const triggerInputs = document.querySelectorAll('.trigger-save');
    const saveIndicator = document.getElementById('saveIndicator');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    let saveTimeout;

    triggerInputs.forEach(input => {
        input.addEventListener('change', function() {
            savePreference(this);
        });
    });

    function savePreference(input) {
        const payload = {};
        if (input.name === 'theme') {
            payload.theme = input.value;
            // Also trigger live theme toggle on page if function exists
            if (input.value === 'dark') {
                document.documentElement.setAttribute('data-bs-theme', 'dark');
            } else if (input.value === 'light') {
                document.documentElement.setAttribute('data-bs-theme', 'light');
            }
        } else if (input.id === 'languagePref') {
            payload.language = input.value;
        } else if (input.id === 'emailNotif') {
            payload.email_notifications = input.checked ? 1 : 0;
        }

        fetch('/settings', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSaveIndicator();
            }
        })
        .catch(err => console.error('Settings update error:', err));
    }

    function showSaveIndicator() {
        if (saveTimeout) {
            clearTimeout(saveTimeout);
        }
        if (saveIndicator) {
            saveIndicator.classList.remove('d-none');
            saveTimeout = setTimeout(() => {
                saveIndicator.classList.add('d-none');
            }, 2500);
        }
    }
});