document.addEventListener('DOMContentLoaded', function () {
    const year = new Date().getFullYear();
    const footer = document.querySelector('.site-footer p');
    if (footer) {
        footer.innerHTML = '&copy; ' + year + ' e-Services Burundi. All rights reserved.';
    }

    const serviceSelect = document.getElementById('service_id');
    const requirementsBox = document.getElementById('service-requirements');
    const requirementsList = document.getElementById('requirements-list');
    const requirementInputs = document.getElementById('requirement-inputs');

    function buildRequirementInput(requirement, index) {
        const label = document.createElement('label');
        label.className = 'requirement-upload';

        const text = document.createElement('span');
        text.textContent = 'Upload ' + requirement;

        const fileInput = document.createElement('input');
        fileInput.type = 'file';
        fileInput.name = 'documents[]';
        fileInput.accept = '.pdf,.jpg,.jpeg,.png';
        fileInput.required = true;

        label.appendChild(text);
        label.appendChild(fileInput);
        return label;
    }

    function updateRequirements() {
        if (!serviceSelect || !requirementsBox || !requirementsList || !requirementInputs) {
            return;
        }

        const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
        const requirements = selectedOption?.dataset?.requirements || '';

        if (!requirements) {
            requirementsBox.style.display = 'none';
            requirementsList.innerHTML = '';
            requirementInputs.innerHTML = '';
            return;
        }

        const items = requirements.split(',').map(item => item.trim()).filter(Boolean);
        requirementsList.innerHTML = items.map(item => `<li>${item}</li>`).join('');
        requirementInputs.innerHTML = '';
        items.forEach((item) => requirementInputs.appendChild(buildRequirementInput(item)));
        requirementsBox.style.display = items.length ? 'block' : 'none';
    }

    if (serviceSelect) {
        serviceSelect.addEventListener('change', updateRequirements);
        updateRequirements();
    }

    const header = document.querySelector('.site-header');

    function updateHeaderState() {
        if (!header) return;
        header.classList.toggle('scrolled', window.scrollY > 24);
    }

    window.addEventListener('scroll', updateHeaderState, { passive: true });
    updateHeaderState();

    const revealElements = Array.from(document.querySelectorAll('.hero, .hero-card, .section-heading, .card, .form-card, .stat-card, .table'));
    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.18,
    });

    revealElements.forEach((element) => {
        element.classList.add('reveal');
        revealObserver.observe(element);
    });
});
