// Hotel Food Ordering System - Main JavaScript
// Ronald Koech - Meru University

document.addEventListener('DOMContentLoaded', function () {

    // ===== NAVBAR SCROLL =====
    const navbar = document.getElementById('mainNav');
    window.addEventListener('scroll', () => {
        if (navbar) {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        }
        const btn = document.getElementById('backToTop');
        if (btn) btn.classList.toggle('show', window.scrollY > 300);
    });

    // ===== MOBILE MENU =====
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');
    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            navLinks.classList.toggle('open');
            navToggle.classList.toggle('open');
        });
    }

    // ===== BACK TO TOP =====
    const backToTop = document.getElementById('backToTop');
    if (backToTop) {
        backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    // ===== CART QUANTITY CONTROLS =====
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.parentElement.querySelector('.qty-input');
            let val = parseInt(input.value) || 1;
            if (this.dataset.action === 'plus') val = Math.min(val + 1, 99);
            if (this.dataset.action === 'minus') val = Math.max(val - 1, 1);
            input.value = val;
            input.dispatchEvent(new Event('change'));
        });
    });

    // ===== SMOOTH SCROLL FOR ANCHOR LINKS =====
    document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', (e) => {
            const target = document.querySelector(link.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ===== ANIMATE ON SCROLL =====
    const animateEls = document.querySelectorAll('.food-card, .feature-card, .category-card, .stat-card');
    if (animateEls.length > 0 && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, i) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, i * 50);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        animateEls.forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            observer.observe(el);
        });
    }

    // ===== MODAL =====
    window.openModal = function (id) {
        const overlay = document.getElementById(id);
        if (overlay) {
            overlay.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    };

    window.closeModal = function (id) {
        const overlay = document.getElementById(id);
        if (overlay) {
            overlay.classList.remove('show');
            document.body.style.overflow = '';
        }
    };

    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function (e) {
            if (e.target === this) closeModal(this.id);
        });
    });

    document.querySelectorAll('.modal-close').forEach(btn => {
        btn.addEventListener('click', function () {
            const modal = this.closest('.modal-overlay');
            if (modal) closeModal(modal.id);
        });
    });

    // ===== TOAST NOTIFICATIONS =====
    window.showToast = function (message, type = 'success', duration = 4000) {
        const container = document.getElementById('toastContainer');
        if (!container) return;

        const icons = { success: 'fa-check-circle', error: 'fa-times-circle', warning: 'fa-exclamation-triangle', info: 'fa-info-circle' };
        const colors = { success: '#065f46', error: '#991b1b', warning: '#92400e', info: '#1e40af' };

        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.innerHTML = `
            <i class="fas ${icons[type] || icons.success}" style="color: ${colors[type]}; font-size:20px;"></i>
            <span style="flex:1; font-size:14px;">${message}</span>
            <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;color:#a0aec0;font-size:16px;">✕</button>
        `;

        container.appendChild(toast);
        setTimeout(() => toast.remove(), duration);
    };

    // Show flash messages as toasts
    const flashMsg = document.getElementById('flashMessage');
    if (flashMsg) {
        showToast(flashMsg.dataset.message, flashMsg.dataset.type || 'success');
    }

    // ===== ADD TO CART =====
    window.addToCart = function (itemId, name, price, emoji) {
        const btn = document.querySelector(`[data-item="${itemId}"]`);
        if (btn) {
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
            btn.disabled = true;
        }

        fetch(SITE_URL + '/pages/cart_action.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=add&item_id=${itemId}&quantity=1`
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showToast(data.message || 'Item added to cart!', 'success');
                updateCartBadge(data.cart_count);
                if (btn) {
                    btn.innerHTML = '<i class="fas fa-check"></i> Added!';
                    setTimeout(() => {
                        btn.innerHTML = '<i class="fas fa-cart-plus"></i> ' + (window.addToCartText || 'Add to Cart');
                        btn.disabled = false;
                    }, 2000);
                }
            } else {
                showToast(data.message || 'Error adding to cart', 'error');
                if (btn) {
                    btn.innerHTML = '<i class="fas fa-cart-plus"></i> ' + (window.addToCartText || 'Add to Cart');
                    btn.disabled = false;
                }
            }
        })
        .catch(() => {
            showToast('Network error. Please try again.', 'error');
            if (btn) {
                btn.innerHTML = '<i class="fas fa-cart-plus"></i> ' + (window.addToCartText || 'Add to Cart');
                btn.disabled = false;
            }
        });
    };

    function updateCartBadge(count) {
        document.querySelectorAll('.cart-badge').forEach(badge => {
            badge.textContent = count;
            badge.style.display = count > 0 ? 'flex' : 'none';
        });
        // If no badge exists and count > 0, create one
        if (count > 0 && document.querySelectorAll('.cart-badge').length === 0) {
            const cartLink = document.querySelector('.cart-link');
            if (cartLink) {
                const badge = document.createElement('span');
                badge.className = 'cart-badge';
                badge.textContent = count;
                cartLink.appendChild(badge);
            }
        }
    }

    // ===== LANGUAGE CHANGE =====
    window.changeLanguage = function (lang) {
        const url = new URL(window.location.href);
        url.searchParams.set('lang', lang);
        window.location.href = url.toString();
    };

    // ===== SEARCH FILTER =====
    const searchInput = document.getElementById('menuSearch');
    const filterCategory = document.getElementById('filterCategory');
    const foodCards = document.querySelectorAll('.food-card-wrapper');

    function filterMenu() {
        const query = (searchInput?.value || '').toLowerCase();
        const cat = filterCategory?.value || '';

        foodCards.forEach(card => {
            const name = (card.dataset.name || '').toLowerCase();
            const category = card.dataset.category || '';
            const matchSearch = !query || name.includes(query);
            const matchCat = !cat || category === cat;
            card.style.display = matchSearch && matchCat ? '' : 'none';
        });
    }

    if (searchInput) searchInput.addEventListener('input', filterMenu);
    if (filterCategory) filterCategory.addEventListener('change', filterMenu);

    // ===== CART PAGE =====
    const cartContainer = document.getElementById('cartItemsContainer');
    if (cartContainer) {
        cartContainer.addEventListener('change', function (e) {
            if (e.target.classList.contains('qty-input')) {
                updateCartItem(e.target.dataset.itemId, e.target.value);
            }
        });

        cartContainer.addEventListener('click', function (e) {
            const removeBtn = e.target.closest('.remove-btn');
            if (removeBtn) {
                removeCartItem(removeBtn.dataset.itemId);
            }
        });
    }

    window.updateCartItem = function (itemId, qty) {
        fetch(SITE_URL + '/pages/cart_action.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=update&item_id=${itemId}&quantity=${qty}`
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                updateCartTotals(data);
                updateCartBadge(data.cart_count);
            }
        });
    };

    window.removeCartItem = function (itemId) {
        fetch(SITE_URL + '/pages/cart_action.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=remove&item_id=${itemId}`
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const row = document.querySelector(`[data-cart-item="${itemId}"]`);
                if (row) {
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(-20px)';
                    row.style.transition = 'all 0.3s ease';
                    setTimeout(() => { row.remove(); updateCartTotals(data); }, 300);
                }
                updateCartBadge(data.cart_count);
                showToast('Item removed from cart', 'info');
                if (data.cart_count === 0) location.reload();
            }
        });
    };

    function updateCartTotals(data) {
        if (data.subtotal !== undefined) {
            const subEl = document.getElementById('cartSubtotal');
            const totEl = document.getElementById('cartTotal');
            if (subEl) subEl.textContent = 'KSh ' + parseFloat(data.subtotal).toFixed(2);
            if (totEl) totEl.textContent = 'KSh ' + parseFloat(data.total).toFixed(2);
        }
    }

    // ===== DELIVERY TYPE SELECTION =====
    document.querySelectorAll('.radio-option').forEach(opt => {
        opt.addEventListener('click', function () {
            document.querySelectorAll('.radio-option').forEach(o => o.classList.remove('selected'));
            this.classList.add('selected');
            const input = this.querySelector('input[type="radio"]');
            if (input) input.checked = true;
            // Show/hide location field
            const locField = document.getElementById('deliveryLocation');
            if (locField) {
                locField.style.display = input.value === 'room_service' ? '' : '';
            }
        });
    });

    // ===== COUNTER ANIMATION =====
    const counters = document.querySelectorAll('.counter');
    if (counters.length > 0 && 'IntersectionObserver' in window) {
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = parseInt(entry.target.dataset.target || 0);
                    let current = 0;
                    const step = Math.ceil(target / 60);
                    const interval = setInterval(() => {
                        current += step;
                        if (current >= target) { current = target; clearInterval(interval); }
                        entry.target.textContent = current.toLocaleString();
                    }, 20);
                    counterObserver.unobserve(entry.target);
                }
            });
        });
        counters.forEach(c => counterObserver.observe(c));
    }

    // ===== CATEGORY TABS =====
    document.querySelectorAll('.cat-tab').forEach(tab => {
        tab.addEventListener('click', function () {
            document.querySelectorAll('.cat-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // ===== REVIEW STARS =====
    document.querySelectorAll('.star-input').forEach((star, i, stars) => {
        star.addEventListener('mouseover', () => {
            stars.forEach((s, j) => s.classList.toggle('hover', j <= i));
        });
        star.addEventListener('mouseout', () => {
            stars.forEach(s => s.classList.remove('hover'));
        });
        star.addEventListener('click', () => {
            stars.forEach((s, j) => s.classList.toggle('selected', j <= i));
            const ratingInput = document.getElementById('ratingValue');
            if (ratingInput) ratingInput.value = i + 1;
        });
    });

    // ===== PASSWORD TOGGLE =====
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.previousElementSibling || document.getElementById(this.dataset.target);
            if (input) {
                input.type = input.type === 'password' ? 'text' : 'password';
                this.classList.toggle('fa-eye-slash');
                this.classList.toggle('fa-eye');
            }
        });
    });

    // ===== AUTO REFRESH ORDER STATUS =====
    const orderTracker = document.getElementById('orderTracker');
    if (orderTracker) {
        const orderId = orderTracker.dataset.orderId;
        setInterval(() => {
            fetch(SITE_URL + '/pages/order_status.php?id=' + orderId)
            .then(r => r.json())
            .then(data => {
                if (data.status) updateTrackerUI(data.status);
            });
        }, 15000); // Poll every 15 seconds
    }

    function updateTrackerUI(status) {
        const steps = ['pending', 'confirmed', 'preparing', 'ready', 'delivered'];
        const idx = steps.indexOf(status);
        document.querySelectorAll('.tracker-step').forEach((step, i) => {
            step.classList.remove('active', 'done');
            if (i < idx) step.classList.add('done');
            if (i === idx) step.classList.add('active');
        });
        const progress = document.getElementById('trackerProgress');
        if (progress && idx >= 0) {
            progress.style.width = ((idx / (steps.length - 1)) * 100) + '%';
        }
        const statusBadge = document.querySelector('.order-status-display');
        if (statusBadge) statusBadge.setAttribute('data-status', status);
    }

    // ===== ADMIN CONFIRM DIALOGS =====
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function (e) {
            if (!confirm(this.dataset.confirm)) e.preventDefault();
        });
    });

    // ===== TABLE SEARCH =====
    const tableSearch = document.getElementById('tableSearch');
    if (tableSearch) {
        tableSearch.addEventListener('input', function () {
            const query = this.value.toLowerCase();
            document.querySelectorAll('.searchable-row').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
            });
        });
    }

    // ===== MARK NOTIFICATION READ =====
    document.querySelectorAll('.notification-item').forEach(item => {
        item.addEventListener('click', function () {
            const id = this.dataset.id;
            if (id && this.classList.contains('unread')) {
                fetch(SITE_URL + '/pages/notifications.php?mark_read=' + id);
                this.classList.remove('unread');
            }
        });
    });

});

// Global SITE_URL from PHP
var SITE_URL = document.getElementById('siteUrl') ? document.getElementById('siteUrl').value : '';
