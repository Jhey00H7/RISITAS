// Compiled copy of resources/js/app.js for development

// RISITAS - JavaScript Main File

/**
 * Cart Management
 */
class Cart {
    constructor() {
        this.items = [];
        this.load();
    }

    load() {
        try {
            const stored = JSON.parse(localStorage.getItem('cart') || '[]');
            this.items = Array.isArray(stored) ? stored : [];
        } catch (error) {
            this.items = [];
        }

        this.persist();
    }

    addItem(product) {
        const existingItem = this.items.find(item => Number(item.id) === Number(product.id));
        const title = product.title || product.name || `Producto ${product.id}`;
        const quantity = Number(product.quantity) || 1;

        if (existingItem) {
            existingItem.quantity += quantity;
            existingItem.title = existingItem.title || title;
            existingItem.image = existingItem.image || product.image || '';
            existingItem.price = Number(product.price) || existingItem.price;
        } else {
            this.items.push({
                id: Number(product.id),
                title,
                name: title,
                price: Number(product.price) || 0,
                quantity,
                image: product.image || '',
            });
        }

        this.persist();
        this.updateCartCount();
        this.showNotification('Producto agregado al carrito');
        this.syncToServer(product.id, quantity, 'add');
    }

    removeItem(productId) {
        this.items = this.items.filter(item => Number(item.id) !== Number(productId));
        this.persist();
        this.updateCartCount();
        this.syncToServer(productId, 0, 'remove');
    }

    updateQuantity(productId, quantity) {
        const item = this.items.find(item => Number(item.id) === Number(productId));

        if (!item) {
            return;
        }

        if (quantity <= 0) {
            this.removeItem(productId);
            return;
        }

        item.quantity = quantity;
        this.persist();
        this.updateCartCount();
        this.syncToServer(productId, quantity, 'update');
    }

    clear() {
        this.items = [];
        this.persist();
        this.updateCartCount();
    }

    getTotal() {
        return this.items.reduce((total, item) => total + (Number(item.price) * Number(item.quantity)), 0);
    }

    getItemCount() {
        return this.items.reduce((count, item) => count + Number(item.quantity), 0);
    }

    persist() {
        localStorage.setItem('cart', JSON.stringify(this.items));
        window.dispatchEvent(new Event('cart:updated'));
    }

    updateCartCount() {
        updateCartCount();
        syncCartButtons();
    }

    showNotification(message) {
        showToast(message, 'success');
    }

    syncToServer(productId, quantity, action = 'add') {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const endpoint = action === 'remove' ? '/carrito/eliminar' : action === 'update' ? '/carrito/actualizar' : '/carrito/agregar';
        const payload = action === 'remove'
            ? { product_id: Number(productId) }
            : { product_id: Number(productId), quantity: Number(quantity) || 1 };

        fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(payload),
        }).catch(() => {
            // El carrito ya quedó guardado localmente; si la sincronización falla, el usuario sigue pudiendo usarlo.
        });
    }
}

function showToast(message, type = 'success') {
    // Si SweetAlert2 está disponible, usar notificaciones mejoradas
    if (typeof Swal !== 'undefined') {
        const config = {
            success: {
                icon: 'success',
                background: '#f0fdf4',
                color: '#166534',
                timer: 2000,
                timerProgressBar: true,
            },
            error: {
                icon: 'error',
                background: '#fef2f2',
                color: '#991b1b',
                timer: 3000,
                timerProgressBar: true,
            },
            info: {
                icon: 'info',
                background: '#fef3c7',
                color: '#92400e',
                timer: 2000,
                timerProgressBar: true,
            },
        };

        const swalConfig = config[type] || config.success;
        Swal.fire({
            title: message,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            },
            ...swalConfig
        });
    } else {
        // Fallback a notificación simple
        const tones = {
            success: 'bg-green-600',
            info: 'bg-orange-500',
            error: 'bg-red-600',
        };

        const toast = document.createElement('div');
        toast.className = `fixed top-4 right-4 z-[9999] px-4 py-3 rounded-xl shadow-2xl text-white text-sm max-w-xs border border-white/20 ${tones[type] || tones.success}`;
        toast.textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => {
            toast.classList.add('opacity-0', 'transition-opacity', 'duration-300');
            setTimeout(() => toast.remove(), 300);
        }, 2400);
    }
}

function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const count = cart.reduce((sum, item) => sum + (Number(item.quantity) || 0), 0);

    document.querySelectorAll('#cart-count').forEach(el => {
        el.textContent = count;
        el.classList.toggle('hidden', count < 1);
    });
}

function syncCartButtons() {
    const cartIds = new Set((JSON.parse(localStorage.getItem('cart') || '[]')).map(item => Number(item.id)));

    document.querySelectorAll('[data-add-to-cart]').forEach(button => {
        const productId = Number(button.dataset.productId || button.getAttribute('data-product-id'));
        const label = button.querySelector('[data-cart-label]');
        const isAdded = Number.isFinite(productId) && cartIds.has(productId);

        button.classList.toggle('is-added', isAdded);

        if (label) {
            label.textContent = isAdded ? '✓ Agregado' : 'Agregar';
        }
    });
}

window.showToast = showToast;
window.updateCartCount = updateCartCount;

// Initialize cart
const cart = new Cart();
window.cartManager = cart;
window.addToCart = addToCart;
window.updateCartCount = updateCartCount;
window.showToast = showToast;

/**
 * Favorites Management
 */
class Favorites {
    constructor() {
        this.items = JSON.parse(localStorage.getItem('favorites')) || [];
    }

    add(productId) {
        if (!this.items.includes(productId)) {
            this.items.push(productId);
            this.save();
            this.showNotification('Agregado a favoritos');
        }
    }

    remove(productId) {
        this.items = this.items.filter(id => id !== productId);
        this.save();
        this.showNotification('Removido de favoritos');
    }

    isFavorite(productId) {
        return this.items.includes(productId);
    }

    save() {
        localStorage.setItem('favorites', JSON.stringify(this.items));
    }

    showNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 bg-blue-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-pulse';
        notification.textContent = message;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
}

const favorites = new Favorites();

/**
 * Global Functions
 */

// Add to cart from anywhere
// Flexible addToCart wrapper supporting multiple signatures:
// addToCart(productId)
// addToCart(productId, quantity)
// addToCart(productId, price, title, image)
// addToCart(element) -> expects data attributes on element
function addToCart() {
    if (arguments.length === 0) return;

    const firstArg = arguments[0];

    if (typeof firstArg === 'object' && firstArg !== null && firstArg.tagName) {
        const el = firstArg;
        const id = Number(el.dataset.productId || el.dataset.id || el.getAttribute('data-product-id') || el.getAttribute('data-id')) || null;
        const price = parseFloat(el.dataset.price || el.getAttribute('data-price')) || 0;
        const title = el.dataset.title || el.getAttribute('data-title') || `Producto ${id}`;
        const image = el.dataset.image || el.getAttribute('data-image') || '';
        const quantity = Number(el.dataset.quantity || el.getAttribute('data-quantity')) || 1;
        cart.addItem({ id, price, quantity, name: title, image });
        return;
    }

    if (typeof firstArg === 'object' && firstArg !== null) {
        const product = firstArg;
        const id = Number(product.id) || null;
        if (!id) return;
        const price = parseFloat(product.price) || 0;
        const title = product.title || product.name || `Producto ${id}`;
        const image = product.image || '';
        const quantity = arguments.length >= 2 ? Number(arguments[1]) || Number(product.quantity) || 1 : Number(product.quantity) || 1;
        cart.addItem({ id, price, quantity, name: title, image });
        return;
    }

    const productId = Number(firstArg);
    if (!productId) return;

    if (arguments.length === 1) {
        cart.addItem({ id: productId, price: 0, quantity: 1 });
        return;
    }

    if (arguments.length >= 4) {
        const price = parseFloat(arguments[1]) || 0;
        const title = arguments[2] || `Producto ${productId}`;
        const image = arguments[3] || '';
        const quantity = arguments.length >= 5 ? Number(arguments[4]) || 1 : 1;
        cart.addItem({ id: productId, price, quantity, name: title, image });
        return;
    }

    if (arguments.length === 2) {
        const qty = Number(arguments[1]) || 1;
        cart.addItem({ id: productId, price: 0, quantity: qty });
        return;
    }
}

window.addEventListener('DOMContentLoaded', () => {
    cart.updateCartCount();
    syncCartButtons();
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-add-to-cart]');
        if (!button) {
            return;
        }

        event.preventDefault();
        event.stopPropagation();

        const productId = Number(button.dataset.productId || button.getAttribute('data-product-id'));
        const price = Number(button.dataset.price || button.getAttribute('data-price'));
        const title = button.dataset.title || button.getAttribute('data-title') || `Producto ${productId}`;
        const image = button.dataset.image || button.getAttribute('data-image') || '';
        const quantityTargetId = button.dataset.quantityTarget || button.getAttribute('data-quantity-target');
        const quantity = quantityTargetId
            ? Number(document.getElementById(quantityTargetId)?.value || button.dataset.quantity || button.getAttribute('data-quantity') || 1)
            : Number(button.dataset.quantity || button.getAttribute('data-quantity') || 1);

        if (!Number.isFinite(productId) || productId <= 0) {
            return;
        }

        addToCart(productId, price, title, image, quantity);
    });

    console.log('RISITAS App Loaded');
});

window.addEventListener('cart:updated', syncCartButtons);

/**
 * Logout Confirmation with SweetAlert2
 */
function confirmLogout() {
    if (typeof Swal === 'undefined') {
        // Fallback si SweetAlert2 no está disponible
        if (confirm('¿Estás seguro de que deseas cerrar sesión?')) {
            document.getElementById('logout-form')?.submit();
        }
        return;
    }

    Swal.fire({
        title: '¿Cerrar sesión?',
        text: '¿Estás seguro de que deseas salir de tu cuenta?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#F97316',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Sí, cerrar sesión',
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('logout-form')?.submit();
        }
    });
}

window.confirmLogout = confirmLogout;

/**
 * Form Validation
 */
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    const re = /^\+?[0-9\s\-\(\)]{7,}$/;
    return re.test(phone);
}

/**
 * Lazy Loading for Images
 */
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                imageObserver.unobserve(img);
            }
        });
    });

    document.querySelectorAll('img[data-src]').forEach(img => imageObserver.observe(img));
}

/**
 * Theme Toggle (Dark Mode)
 */
function toggleDarkMode() {
    document.documentElement.classList.toggle('dark');
    localStorage.setItem('darkMode', document.documentElement.classList.contains('dark'));
}

// Apply saved theme on load
if (localStorage.getItem('darkMode') === 'true') {
	document.documentElement.classList.add('dark');
}

/**
 * Smooth Scroll for Anchor Links
 */
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
	anchor.addEventListener('click', function (e) {
		e.preventDefault();
		const target = document.querySelector(this.getAttribute('href'));
		if (target) {
			target.scrollIntoView({ behavior: 'smooth' });
		}
	});
});

/**
 * API Helpers
 */
async function fetchAPI(url, options = {}) {
	try {
		const response = await fetch(url, {
			headers: {
				'Content-Type': 'application/json',
				'X-Requested-With': 'XMLHttpRequest',
				...options.headers
			},
			...options
		});

		if (!response.ok) {
			throw new Error(`API Error: ${response.status}`);
		}

		return await response.json();
	} catch (error) {
		console.error('Fetch error:', error);
		throw error;
	}
}

// Export for use in other modules
if (typeof module !== 'undefined' && module.exports) {
	module.exports = { Cart, Favorites, cart, favorites };
}

