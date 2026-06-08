/**
 * Pasar Digital - Core JS & Micro-interactions
 */

document.addEventListener('DOMContentLoaded', () => {
    initFloatingLabels();
    initPasswordToggles();
    initFormatRupiah();
    initBackToTop();
});

/* ==========================================================================
   CUSTOM ALERT SYSTEM (Toasts)
   ========================================================================== */
const PasarAlert = {
    show(type, message, duration = 4000) {
        let container = document.getElementById('pasar-toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'pasar-toast-container';
            document.body.appendChild(container);
        }

        const icons = {
            success: `<i class="bi bi-check-circle-fill"></i>`,
            error:   `<i class="bi bi-x-circle-fill"></i>`,
            warning: `<i class="bi bi-exclamation-triangle-fill"></i>`,
            info:    `<i class="bi bi-info-circle-fill"></i>`
        };

        const toast = document.createElement('div');
        toast.className = `pasar-toast pasar-toast--${type}`;
        
        toast.innerHTML = `
            <div class="pasar-toast__icon">${icons[type]}</div>
            <div class="pasar-toast__body">
                <p class="pasar-toast__message">${message}</p>
                <div class="pasar-toast__progress" style="animation-duration: ${duration}ms"></div>
            </div>
            <button class="pasar-toast__close" aria-label="Close">&times;</button>
        `;

        container.appendChild(toast);

        const closeBtn = toast.querySelector('.pasar-toast__close');
        
        let timeout;
        const removeToast = () => {
            toast.style.animation = 'slideInRight 0.3s reverse forwards';
            setTimeout(() => toast.remove(), 300);
            clearTimeout(timeout);
        };

        closeBtn.addEventListener('click', removeToast);
        timeout = setTimeout(removeToast, duration);
    },
    success: (msg, dur) => PasarAlert.show('success', msg, dur),
    error:   (msg, dur) => PasarAlert.show('error', msg, dur),
    warning: (msg, dur) => PasarAlert.show('warning', msg, dur),
    info:    (msg, dur) => PasarAlert.show('info', msg, dur)
};

/* ==========================================================================
   CUSTOM CONFIRM MODAL
   ========================================================================== */
const PasarConfirm = {
    show({ title, message, confirmText = 'Konfirmasi', confirmClass = 'primary', onConfirm }) {
        let backdrop = document.getElementById('pasar-confirm-backdrop');
        if (!backdrop) {
            backdrop = document.createElement('div');
            backdrop.id = 'pasar-confirm-backdrop';
            backdrop.className = 'pasar-modal-backdrop';
            
            backdrop.innerHTML = `
                <div class="pasar-modal">
                    <div class="pasar-modal__icon" id="pasar-confirm-icon"></div>
                    <h3 class="pasar-modal__title" id="pasar-confirm-title"></h3>
                    <p class="pasar-modal__message" id="pasar-confirm-message"></p>
                    <div class="pasar-modal__actions">
                        <button class="btn-pasar btn-pasar-outline w-100" id="pasar-confirm-cancel">Batal</button>
                        <button class="btn-pasar w-100" id="pasar-confirm-ok"></button>
                    </div>
                </div>
            `;
            document.body.appendChild(backdrop);
        }

        const iconMap = {
            danger: '<i class="bi bi-trash"></i>',
            warning: '<i class="bi bi-exclamation-triangle"></i>',
            primary: '<i class="bi bi-question-circle"></i>',
            success: '<i class="bi bi-check-circle"></i>'
        };

        document.getElementById('pasar-confirm-icon').innerHTML = iconMap[confirmClass] || iconMap.primary;
        document.getElementById('pasar-confirm-icon').className = `pasar-modal__icon ${confirmClass}`;
        document.getElementById('pasar-confirm-title').innerText = title;
        document.getElementById('pasar-confirm-message').innerText = message;
        
        const btnOk = document.getElementById('pasar-confirm-ok');
        btnOk.innerText = confirmText;
        btnOk.className = `btn-pasar btn-pasar-${confirmClass} w-100`;

        const close = () => {
            backdrop.classList.remove('show');
            setTimeout(() => backdrop.style.display = 'none', 300);
        };

        backdrop.style.display = 'flex';
        // force reflow
        void backdrop.offsetWidth;
        backdrop.classList.add('show');

        const btnCancel = document.getElementById('pasar-confirm-cancel');
        
        // Remove old event listeners
        const newBtnOk = btnOk.cloneNode(true);
        btnOk.parentNode.replaceChild(newBtnOk, btnOk);
        const newBtnCancel = btnCancel.cloneNode(true);
        btnCancel.parentNode.replaceChild(newBtnCancel, btnCancel);

        newBtnCancel.addEventListener('click', close);
        newBtnOk.addEventListener('click', () => {
            close();
            if (onConfirm) onConfirm();
        });
        
        // Close on backdrop click
        backdrop.onclick = (e) => {
            if (e.target === backdrop) close();
        };
    }
};

/* ==========================================================================
   AUTH GATE
   ========================================================================== */
function requireAuth(isLoggedIn, redirectUrl = '') {
    if (!isLoggedIn) {
        const modal = document.getElementById('authGateModal');
        if (modal) {
            document.getElementById('authGateRedirect').value = redirectUrl;
            modal.style.display = 'flex';
            void modal.offsetWidth; // reflow
            modal.classList.add('show');
        }
        return false; // Prevent default action
    }
    return true; // Allow action
}

window.closeAuthGate = function() {
    const modal = document.getElementById('authGateModal');
    if (modal) {
        modal.classList.remove('show');
        setTimeout(() => modal.style.display = 'none', 300);
    }
};

/* ==========================================================================
   MICRO-INTERACTIONS
   ========================================================================== */
// Add to Cart Animation
function animateAddToCart(buttonElement) {
    const btnRect = buttonElement.getBoundingClientRect();
    const cartIcon = document.querySelector('.pasar-cart-btn i');
    
    if (!cartIcon) return;
    
    const cartRect = cartIcon.getBoundingClientRect();
    
    // Create flying dot
    const dot = document.createElement('div');
    dot.style.position = 'fixed';
    dot.style.zIndex = '9999';
    dot.style.width = '15px';
    dot.style.height = '15px';
    dot.style.borderRadius = '50%';
    dot.style.backgroundColor = 'var(--accent)';
    dot.style.top = `${btnRect.top + btnRect.height/2}px`;
    dot.style.left = `${btnRect.left + btnRect.width/2}px`;
    dot.style.transition = 'all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
    document.body.appendChild(dot);
    
    // Animate
    setTimeout(() => {
        dot.style.top = `${cartRect.top}px`;
        dot.style.left = `${cartRect.left}px`;
        dot.style.transform = 'scale(0.2)';
        dot.style.opacity = '0';
    }, 10);
    
    // Cleanup & Cart Bounce
    setTimeout(() => {
        dot.remove();
        const badge = document.querySelector('.pasar-cart-badge');
        if (badge) {
            badge.classList.remove('bounce');
            void badge.offsetWidth; // trigger reflow
            badge.classList.add('bounce');
            // Optimistically increment badge (will be overwritten by page reload/fetch if applicable)
            badge.innerText = parseInt(badge.innerText || 0) + 1;
        }
    }, 600);
}

// Floating Labels init
function initFloatingLabels() {
    document.querySelectorAll('.pasar-form-control').forEach(input => {
        // Init state
        if (input.value) input.classList.add('has-value');
        
        input.addEventListener('input', () => {
            if (input.value) input.classList.add('has-value');
            else input.classList.remove('has-value');
        });
    });
}

// Password toggle init
function initPasswordToggles() {
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = document.getElementById(this.dataset.target);
            if (input.type === 'password') {
                input.type = 'text';
                this.classList.remove('bi-eye');
                this.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                this.classList.remove('bi-eye-slash');
                this.classList.add('bi-eye');
            }
        });
    });
}

// Formatter Rupiah
function initFormatRupiah() {
    const formatter = new Intl.NumberFormat('id-ID');
    document.querySelectorAll('.format-rupiah').forEach(el => {
        const val = parseFloat(el.innerText.replace(/[^0-9.-]+/g,""));
        if (!isNaN(val)) {
            el.innerText = 'Rp ' + formatter.format(val);
        }
    });
}

// Back to Top button
function initBackToTop() {
    const btn = document.createElement('button');
    btn.innerHTML = '<i class="bi bi-arrow-up"></i>';
    btn.className = 'btn-pasar btn-pasar-primary';
    btn.style.cssText = 'position:fixed;bottom:30px;right:30px;width:50px;height:50px;border-radius:50%;padding:0;display:none;z-index:999;opacity:0;transition:opacity 0.3s;box-shadow:0 4px 12px rgba(0,0,0,0.15)';
    document.body.appendChild(btn);

    window.addEventListener('scroll', () => {
        if (window.scrollY > 400) {
            btn.style.display = 'flex';
            setTimeout(() => btn.style.opacity = '1', 10);
        } else {
            btn.style.opacity = '0';
            setTimeout(() => {
                if (window.scrollY <= 400) btn.style.display = 'none';
            }, 300);
        }
    });

    btn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

// Button Loading State
function setBtnLoading(btnElement, isLoading) {
    if (isLoading) {
        btnElement.dataset.originalText = btnElement.innerHTML;
        btnElement.style.width = btnElement.offsetWidth + 'px'; // prevent layout shift
        btnElement.innerHTML = '<span class="pasar-spinner"></span>';
        btnElement.classList.add('loading');
    } else {
        btnElement.innerHTML = btnElement.dataset.originalText;
        btnElement.style.width = '';
        btnElement.classList.remove('loading');
    }
}
