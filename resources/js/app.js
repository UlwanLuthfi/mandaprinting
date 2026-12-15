import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Focus trap helper used by accessible modals and mobile navigation drawers.
window.mandaTrapFocus = function mandaTrapFocus(container, onClose) {
    if (!container) {
        return () => {};
    }

    const previousFocus = document.activeElement;
    const selector = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

    const getFocusable = () => Array.from(container.querySelectorAll(selector)).filter((el) => {
        return el.offsetParent !== null || el.getClientRects().length > 0;
    });

    const handleKeydown = (event) => {
        if (event.key === 'Escape') {
            event.preventDefault();
            onClose();
            return;
        }
        if (event.key !== 'Tab') {
            return;
        }
        const focusable = getFocusable();
        if (focusable.length === 0) {
            return;
        }
        const first = focusable[0];
        const last = focusable[focusable.length - 1];
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    };

    container.addEventListener('keydown', handleKeydown);
    requestAnimationFrame(() => {
        const focusable = getFocusable();
        if (focusable.length > 0) {
            focusable[0].focus();
        }
    });

    return () => {
        container.removeEventListener('keydown', handleKeydown);
        if (previousFocus && typeof previousFocus.focus === 'function') {
            previousFocus.focus();
        }
    };
};

Alpine.start();
