(function () {
    function dismissToast(toast) {
        if (!toast || toast.classList.contains('toast-leaving')) {
            return;
        }

        toast.classList.add('toast-leaving');
        window.setTimeout(function () {
            const stack = toast.parentElement;
            toast.remove();
            if (stack && !stack.children.length) {
                stack.remove();
            }
        }, 220);
    }

    function initializeToast(toast) {
        const closeButton = toast.querySelector('.toast-close');
        const duration = Number(toast.dataset.duration) || 4000;
        let remaining = duration;
        let timer;
        let startedAt;
        toast.style.setProperty('--toast-duration', duration + 'ms');

        function startTimer() {
            startedAt = Date.now();
            toast.classList.add('toast-counting');
            timer = window.setTimeout(function () {
                dismissToast(toast);
            }, remaining);
        }

        function pauseTimer() {
            if (timer) {
                window.clearTimeout(timer);
                remaining = Math.max(0, remaining - (Date.now() - startedAt));
                timer = null;
                toast.classList.remove('toast-counting');
            }
        }

        closeButton.addEventListener('click', function () {
            pauseTimer();
            dismissToast(toast);
        });
        toast.addEventListener('mouseenter', pauseTimer);
        toast.addEventListener('mouseleave', function () {
            if (remaining > 0) {
                startTimer();
            }
        });
        toast.addEventListener('focusin', pauseTimer);
        toast.addEventListener('focusout', function (event) {
            if (!toast.contains(event.relatedTarget) && remaining > 0) {
                startTimer();
            }
        });

        window.requestAnimationFrame(function () {
            toast.classList.add('toast-visible');
            startTimer();
        });
    }

    function showNotification(message, type, duration) {
        const stack = document.querySelector('.notification-stack') || (function () {
            const container = document.createElement('div');
            container.className = 'notification-stack';
            document.body.appendChild(container);
            return container;
        }());
        const toast = document.createElement('div');
        const icon = type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation';
        const label = type === 'success' ? 'Success' : 'Error';

        toast.className = 'toast-notification toast-' + (type === 'success' ? 'success' : 'error');
        toast.setAttribute('role', type === 'success' ? 'status' : 'alert');
        toast.setAttribute('aria-live', type === 'success' ? 'polite' : 'assertive');
        toast.dataset.duration = String(duration || 4000);

        const iconElement = document.createElement('i');
        iconElement.className = 'fas ' + icon;
        iconElement.setAttribute('aria-hidden', 'true');

        const copy = document.createElement('div');
        copy.className = 'toast-copy';
        const heading = document.createElement('strong');
        heading.textContent = label;
        const text = document.createElement('span');
        text.textContent = String(message);
        copy.append(heading, text);

        const close = document.createElement('button');
        close.type = 'button';
        close.className = 'toast-close';
        close.setAttribute('aria-label', 'Close notification');
        close.textContent = '\u00d7';

        const progress = document.createElement('span');
        progress.className = 'toast-progress';
        progress.setAttribute('aria-hidden', 'true');
        toast.append(iconElement, copy, close, progress);
        stack.appendChild(toast);
        initializeToast(toast);
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.toast-notification').forEach(initializeToast);
    });

    window.showNotification = showNotification;
}());
