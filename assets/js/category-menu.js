document.addEventListener('DOMContentLoaded', () => {
    const dropdown = document.querySelector('.categories-dropdown');
    const toggle = document.getElementById('allCategoriesButton');

    if (!dropdown || !toggle) {
        return;
    }

    const triggers = Array.from(dropdown.querySelectorAll('.cat-category-trigger'));
    const panels = Array.from(dropdown.querySelectorAll('.cat-panel'));
    let pinnedOpen = false;

    const setOpen = (isOpen) => {
        dropdown.classList.toggle('is-open', isOpen);
        toggle.setAttribute('aria-expanded', String(isOpen));
    };

    const activatePanel = (trigger) => {
        const panelId = trigger.dataset.categoryPanel;
        triggers.forEach((item) => {
            const isActive = item === trigger;
            item.classList.toggle('is-active', isActive);
            item.setAttribute('aria-expanded', String(isActive));
        });
        panels.forEach((panel) => {
            panel.hidden = panel.id !== panelId;
        });
    };

    dropdown.addEventListener('mouseenter', () => setOpen(true));
    dropdown.addEventListener('mouseleave', () => {
        if (!pinnedOpen) {
            setOpen(false);
        }
    });

    toggle.addEventListener('click', () => {
        pinnedOpen = !pinnedOpen;
        setOpen(pinnedOpen);
    });

    triggers.forEach((trigger) => {
        trigger.addEventListener('mouseenter', () => activatePanel(trigger));
        trigger.addEventListener('focus', () => activatePanel(trigger));
        trigger.addEventListener('click', () => activatePanel(trigger));
    });

    document.addEventListener('click', (event) => {
        if (!dropdown.contains(event.target)) {
            pinnedOpen = false;
            setOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && dropdown.classList.contains('is-open')) {
            pinnedOpen = false;
            setOpen(false);
            toggle.focus();
        }
    });
});
