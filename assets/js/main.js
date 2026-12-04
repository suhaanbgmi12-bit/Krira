/**
 * Krira Couture - Interactive Frontend Script
 */

document.addEventListener('DOMContentLoaded', () => {
    initAddToCartForms();
    initImageFallbacks();
    initProductGallery();
    initSizeSelectors();
    initCartQuantityUpdaters();
});

/**
 * Toast Notification System (Responsive + Luxury Beige Theme)
 */
function showToast(message, type = 'success') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'fixed bottom-4 left-4 right-4 sm:left-auto sm:right-5 sm:bottom-5 z-50 flex flex-col space-y-3 pointer-events-none sm:max-w-md';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `pointer-events-auto flex items-center px-4 sm:px-5 py-3.5 rounded-xl shadow-2xl text-xs sm:text-sm font-medium text-[#FAF8F5] toast-animate transition-all duration-300 w-full sm:w-auto ${
        type === 'success' ? 'bg-[#3D2E1E] border-l-4 border-[#C5AE8E]' : 'bg-red-800 border-l-4 border-red-300'
    }`;

    const icon = type === 'success'
        ? '<i class="fa-solid fa-circle-check text-[#D9C8B0] text-lg mr-3 shrink-0"></i>'
        : '<i class="fa-solid fa-triangle-exclamation text-amber-300 text-lg mr-3 shrink-0"></i>';

    toast.innerHTML = `
        <div class="flex items-center justify-between w-full min-w-0">
            <div class="flex items-center min-w-0">
                ${icon}
                <span class="break-words">${message}</span>
            </div>
            <button class="ml-4 text-[#FAF8F5]/70 hover:text-white shrink-0" onclick="this.parentElement.parentElement.remove()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(20px)';
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}

/**
 * AJAX Add to Cart Handler
 */
function initAddToCartForms() {
    document.querySelectorAll('.ajax-add-to-cart').forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalContent = submitBtn ? submitBtn.innerHTML : '';

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Adding...';
            }

            const formData = new FormData(form);
            formData.append('action', 'add');

            try {
                const response = await fetch('actions/cart-actions.php', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();

                if (data.success) {
                    showToast(data.message || 'Item added to your shopping bag!');
                    updateCartBadges(data.cart_count);
                } else {
                    showToast(data.message || 'Could not add to cart.', 'error');
                }
            } catch (err) {
                console.error(err);
                form.submit();
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalContent;
                }
            }
        });
    });
}

/**
 * Update cart count badge in header
 */
function updateCartBadges(count) {
    document.querySelectorAll('.cart-count-badge').forEach(badge => {
        badge.textContent = count;
        if (count > 0) {
            badge.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
        }
    });
}

/**
 * Gallery Image Switching on Product Detail Page
 */
function initProductGallery() {
    const mainImg = document.getElementById('main-product-img');
    const thumbnails = document.querySelectorAll('.gallery-thumb');

    if (!mainImg || !thumbnails.length) return;

    thumbnails.forEach(thumb => {
        thumb.addEventListener('click', () => {
            const newSrc = thumb.getAttribute('data-full-src') || thumb.src;
            mainImg.src = newSrc;

            thumbnails.forEach(t => t.classList.remove('ring-2', 'ring-beige-800', 'border-transparent', 'opacity-100'));
            thumb.classList.add('ring-2', 'ring-beige-800', 'border-transparent', 'opacity-100');
        });
    });
}

/**
 * Interactive Size Selection
 */
function initSizeSelectors() {
    const sizeButtons = document.querySelectorAll('.size-select-btn');
    const hiddenInput = document.getElementById('selected-size-input');

    if (!sizeButtons.length || !hiddenInput) return;

    sizeButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            sizeButtons.forEach(b => {
                b.classList.remove('bg-beige-900', 'text-beige-50', 'border-beige-900');
                b.classList.add('bg-white', 'text-beige-900', 'border-beige-300');
            });

            btn.classList.remove('bg-white', 'text-beige-900', 'border-beige-300');
            btn.classList.add('bg-beige-900', 'text-beige-50', 'border-beige-900');

            hiddenInput.value = btn.getAttribute('data-size');
        });
    });
}

/**
 * Cart Quantity Stepper Updates
 */
function initCartQuantityUpdaters() {
    document.querySelectorAll('.cart-qty-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const cartKey = btn.getAttribute('data-key');
            const action = btn.getAttribute('data-action');
            const qtySpan = document.getElementById(`qty-${cartKey}`);
            const currentQty = parseInt(qtySpan ? qtySpan.textContent : '1', 10);
            const newQty = action === 'increase' ? currentQty + 1 : currentQty - 1;

            const formData = new FormData();
            formData.append('action', 'update');
            formData.append('cart_key', cartKey);
            formData.append('quantity', newQty);

            try {
                const res = await fetch('actions/cart-actions.php', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await res.json();

                if (data.success) {
                    if (newQty <= 0) {
                        const row = document.getElementById(`cart-row-${cartKey}`);
                        if (row) row.remove();
                    } else if (qtySpan) {
                        qtySpan.textContent = newQty;
                    }

                    if (data.cart_count === 0) {
                        window.location.reload();
                    } else {
                        updateCartBadges(data.cart_count);
                        const headingEl = document.getElementById('cart-items-heading');
                        if (headingEl) {
                            headingEl.textContent = `Bag Items (${data.cart_count} ${data.cart_count === 1 ? 'Piece' : 'Pieces'})`;
                        }
                        if (data.item_total !== undefined) {
                            document.querySelectorAll(`.item-total-${cartKey}`).forEach(el => {
                                el.textContent = '₹' + Number(data.item_total).toLocaleString('en-IN');
                            });
                        }
                        const subtotalEl = document.getElementById('cart-subtotal-val');
                        const discountEl = document.getElementById('cart-discount-val');
                        const totalEl = document.getElementById('cart-total-val');
                        if (subtotalEl) subtotalEl.textContent = '₹' + Number(data.subtotal).toLocaleString('en-IN');
                        if (discountEl && data.discount !== undefined) discountEl.textContent = '-₹' + Number(data.discount).toLocaleString('en-IN');
                        if (totalEl) totalEl.textContent = '₹' + Number(data.total).toLocaleString('en-IN');
                    }
                }
            } catch (e) {
                console.error(e);
            }
        });
    });
}

/**
 * Fallback placeholder for external image failures
 */
function initImageFallbacks() {
    const fallbackSvg = 'data:image/svg+xml;utf8,' + encodeURIComponent(
        '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="800" viewBox="0 0 600 800">'
        + '<rect width="600" height="800" fill="#F4EFE6"/>'
        + '<rect x="24" y="24" width="552" height="752" fill="none" stroke="#D9C8B0" stroke-width="2"/>'
        + '<text x="50%" y="48%" dominant-baseline="middle" text-anchor="middle" font-family="serif" font-size="30" fill="#3D2E1E">KRIRA</text>'
        + '<text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle" font-family="sans-serif" font-size="14" fill="#725A3E">Bridal Lehengas &amp; Designer Gowns</text>'
        + '</svg>'
    );

    document.querySelectorAll('img').forEach(img => {
        img.addEventListener('error', () => {
            if (img.dataset.fallbackApplied) return;
            img.dataset.fallbackApplied = '1';
            img.src = fallbackSvg;
        });
    });
}
