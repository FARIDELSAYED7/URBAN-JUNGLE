/**
 * Urban Jungle storefront behaviour.
 *
 * - Cart add / update / remove through JSON endpoints (PHP session is authoritative)
 * - Keeps the offcanvas, header badge and totals in sync
 * - Progressive filter submission and price-range guidance
 * - Checkout client-side validation (server still validates everything)
 */
(function () {
    'use strict';

    const configNode = document.getElementById('uj-config');
    if (!configNode) {
        return;
    }

    const config = JSON.parse(configNode.textContent || '{}');
    const endpoints = config.endpoints || {};
    const maxQuantity = Number(config.maxQuantity) || 10;
    let requestSequence = 0;
    let renderedSequence = 0;

    const $ = (selector, root) => (root || document).querySelector(selector);
    const $$ = (selector, root) => Array.from((root || document).querySelectorAll(selector));

    function money(cents) {
        const value = (Number(cents) || 0) / 100;
        return (config.currency || '$') + value.toFixed(2);
    }

    function createElement(tag, className, text) {
        const node = document.createElement(tag);
        if (className) {
            node.className = className;
        }
        if (typeof text === 'string') {
            node.textContent = text;
        }
        return node;
    }

    /* ------------------------------------------------------------------ */
    /* Toasts                                                              */
    /* ------------------------------------------------------------------ */

    function showToast(message, options) {
        const area = document.getElementById('toastArea');
        if (!area || !window.bootstrap) {
            return;
        }

        const settings = options || {};
        const toast = createElement('div', 'toast uj-toast');
        toast.setAttribute('role', 'status');
        toast.setAttribute('aria-live', 'polite');
        toast.setAttribute('aria-atomic', 'true');

        const body = createElement('div', 'toast-body');
        body.appendChild(createElement('span', 'toast-accent'));

        const text = createElement('span', 'flex-grow-1', message);
        body.appendChild(text);

        if (settings.openCart) {
            const link = createElement('button', 'btn btn-sm btn-light ms-2', 'View cart');
            link.type = 'button';
            link.addEventListener('click', () => openCart());
            body.appendChild(link);
        }

        const close = createElement('button', 'btn-close');
        close.type = 'button';
        close.setAttribute('data-bs-dismiss', 'toast');
        close.setAttribute('aria-label', 'Close notification');
        body.appendChild(close);

        toast.appendChild(body);
        area.appendChild(toast);

        const instance = bootstrap.Toast.getOrCreateInstance(toast, { delay: 4200 });
        toast.addEventListener('hidden.bs.toast', () => toast.remove());
        instance.show();
    }

    /* ------------------------------------------------------------------ */
    /* Cart rendering                                                      */
    /* ------------------------------------------------------------------ */

    function openCart() {
        if (!window.bootstrap) {
            return;
        }
        const panel = document.getElementById('cartOffcanvas');
        if (panel) {
            bootstrap.Offcanvas.getOrCreateInstance(panel).show();
        }
    }

    function buildStepper(item) {
        const stepper = createElement('div', 'qty-stepper');
        stepper.setAttribute('role', 'group');
        stepper.setAttribute('aria-label', 'Quantity for ' + item.name);

        const decrease = createElement('button', null, '−');
        decrease.type = 'button';
        decrease.setAttribute('data-qty-action', 'decrease');
        decrease.setAttribute('data-product-id', String(item.id));
        decrease.setAttribute('aria-label', 'Decrease quantity of ' + item.name);

        const input = document.createElement('input');
        input.type = 'number';
        input.inputMode = 'numeric';
        input.min = '1';
        input.max = String(maxQuantity);
        input.value = String(item.quantity);
        input.setAttribute('data-cart-qty', '');
        input.setAttribute('data-product-id', String(item.id));
        input.setAttribute('aria-label', 'Quantity of ' + item.name);

        const increase = createElement('button', null, '+');
        increase.type = 'button';
        increase.setAttribute('data-qty-action', 'increase');
        increase.setAttribute('data-product-id', String(item.id));
        increase.setAttribute('aria-label', 'Increase quantity of ' + item.name);

        stepper.append(decrease, input, increase);
        return stepper;
    }

    function buildCartItem(item) {
        const article = createElement('article', 'cart-item');
        article.setAttribute('data-product-id', String(item.id));

        const image = document.createElement('img');
        image.className = 'cart-item__image';
        image.src = item.image;
        image.alt = '';
        image.width = 72;
        image.height = 72;
        image.loading = 'lazy';

        const body = createElement('div', 'cart-item__body');

        const top = createElement('div', 'cart-item__top');
        const name = createElement('a', 'cart-item__name', item.name);
        name.href = (config.baseUrl || '') + '/product.php?slug=' + encodeURIComponent(item.slug);
        const remove = createElement('button', 'cart-remove');
        remove.type = 'button';
        remove.setAttribute('data-cart-remove', String(item.id));
        remove.setAttribute('aria-label', 'Remove ' + item.name + ' from cart');
        remove.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>';
        top.append(name, remove);

        const meta = createElement('p', 'cart-item__meta', item.unit_price + ' each');

        const controls = createElement('div', 'cart-item__controls');
        controls.append(buildStepper(item), createElement('span', 'cart-item__total', item.line_total));

        body.append(top, meta, controls);
        article.append(image, body);
        return article;
    }

    function renderCart(cart) {
        const isEmpty = Boolean(cart.empty);
        const items = $('#cartItems');
        if (items) {
            items.replaceChildren();
            (cart.items || []).forEach((item) => items.appendChild(buildCartItem(item)));
            items.classList.toggle('d-none', isEmpty);
        }

        const emptyFallback = document.getElementById('cartEmptyFallback');
        const footer = document.getElementById('cartFooter');

        if (emptyFallback) {
            emptyFallback.classList.toggle('d-none', !isEmpty);
        }
        if (footer) {
            footer.classList.toggle('d-none', isEmpty);
        }

        const subtotal = document.getElementById('cartSubtotal');
        if (subtotal) {
            subtotal.textContent = cart.subtotal || money(0);
        }

        ['cartCount', 'cartOffcanvasCount'].forEach((id) => {
            const node = document.getElementById(id);
            if (node) {
                node.textContent = String(cart.count || 0);
            }
        });

        const cartButton = $('.cart-button');
        if (cartButton) {
            cartButton.setAttribute('aria-label', 'Open cart, ' + (cart.count || 0) + ' item' + (cart.count === 1 ? '' : 's'));
        }

        const notices = document.getElementById('cartNotices');
        if (notices) {
            notices.replaceChildren();
            (cart.notices || []).forEach((message) => {
                const alert = createElement('div', 'alert alert-warning py-2 px-3 mb-2 small', message);
                notices.appendChild(alert);
            });
        }
    }

    async function cartRequest(endpoint, payload) {
        const response = await fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-Token': config.csrfToken || ''
            },
            body: JSON.stringify(payload || {}),
            credentials: 'same-origin'
        });

        let data;
        try {
            data = await response.json();
        } catch (error) {
            throw new Error('The server returned an unexpected response. Please try again.');
        }

        if (!response.ok || !data.ok) {
            throw new Error(data.message || 'We could not update your cart. Please try again.');
        }

        return data;
    }

    let pendingRequests = 0;

    async function mutateCart(endpoint, payload, options) {
        const settings = options || {};
        pendingRequests += 1;
        document.body.classList.add('cart-busy');

        const sequence = ++requestSequence;

        try {
            const data = await cartRequest(endpoint, payload);
            // Ignore an older response arriving after a newer one.
            if (sequence >= renderedSequence) {
                renderedSequence = sequence;
                renderCart(data.cart);
                if (settings.successMessage) {
                    showToast(settings.successMessage, { openCart: !settings.silent });
                }
            }
            return data;
        } catch (error) {
            showToast(error.message);
            if (error.message.indexOf('session expired') !== -1) {
                window.setTimeout(() => window.location.reload(), 1200);
            }
        } finally {
            pendingRequests -= 1;
            if (pendingRequests === 0) {
                document.body.classList.remove('cart-busy');
            }
        }
    }

    function addToCart(productId, quantity) {
        return mutateCart(endpoints.add, { product_id: productId, quantity: quantity }, {
            successMessage: 'Added to your cart.'
        });
    }

    function updateQuantity(productId, quantity) {
        return mutateCart(endpoints.update, { product_id: productId, quantity: quantity }, {
            silent: true
        });
    }

    function removeItem(productId) {
        return mutateCart(endpoints.remove, { product_id: productId }, {
            successMessage: 'Item removed from your cart.'
        });
    }

    /* ------------------------------------------------------------------ */
    /* Cart event delegation                                               */
    /* ------------------------------------------------------------------ */

    document.addEventListener('click', (event) => {
        const addButton = event.target.closest('[data-add-to-cart]');
        if (addButton) {
            event.preventDefault();
            const productId = Number(addButton.getAttribute('data-add-to-cart'));
            if (!productId) {
                return;
            }

            const scope = addButton.closest('[data-purchase]') || document;
            const qtyInput = scope.querySelector('[data-qty-input]');
            let quantity = qtyInput ? Number(qtyInput.value) : 1;
            if (!Number.isInteger(quantity) || quantity < 1) {
                quantity = 1;
            }
            quantity = Math.min(quantity, maxQuantity);

            if (addButton.classList.contains('is-busy')) {
                return;
            }

            addButton.classList.add('is-busy');
            addButton.setAttribute('aria-busy', 'true');

            addToCart(productId, quantity).finally(() => {
                addButton.classList.remove('is-busy');
                addButton.removeAttribute('aria-busy');
            });
            return;
        }

        const qtyButton = event.target.closest('[data-qty-action]');
        if (qtyButton) {
            const productId = Number(qtyButton.getAttribute('data-product-id'));
            const item = qtyButton.closest('.cart-item');
            const input = item ? item.querySelector('[data-cart-qty]') : null;
            if (!productId || !input) {
                return;
            }

            let quantity = Number(input.value) || 1;
            quantity += qtyButton.getAttribute('data-qty-action') === 'increase' ? 1 : -1;
            quantity = Math.max(1, Math.min(quantity, maxQuantity));
            input.value = String(quantity);
            updateQuantity(productId, quantity);
            return;
        }

        const removeButton = event.target.closest('[data-cart-remove]');
        if (removeButton) {
            const productId = Number(removeButton.getAttribute('data-cart-remove'));
            if (productId) {
                removeItem(productId);
            }
        }
    });

    document.addEventListener('change', (event) => {
        const input = event.target.closest('[data-cart-qty]');
        if (!input) {
            return;
        }

        const productId = Number(input.getAttribute('data-product-id'));
        let quantity = Number(input.value);
        if (!Number.isInteger(quantity) || quantity < 1) {
            quantity = 1;
        }
        quantity = Math.min(quantity, maxQuantity);
        input.value = String(quantity);

        if (productId) {
            updateQuantity(productId, quantity);
        }
    });

    /* ------------------------------------------------------------------ */
    /* Catalog filters                                                     */
    /* ------------------------------------------------------------------ */

    const filterForm = document.getElementById('filterForm');
    if (filterForm) {
        const minPrice = document.getElementById('minPrice');
        const maxPrice = document.getElementById('maxPrice');
        const rangeError = document.getElementById('priceRangeError');

        const submitFilters = () => {
            if (minPrice && maxPrice && minPrice.value !== '' && maxPrice.value !== '') {
                const min = Number(minPrice.value);
                const max = Number(maxPrice.value);
                if (!Number.isFinite(min) || !Number.isFinite(max) || min < 0 || max < 0) {
                    if (rangeError) {
                        rangeError.textContent = 'Enter positive amounts for the price range.';
                        rangeError.classList.remove('d-none');
                    }
                    return;
                }
                if (min > max) {
                    minPrice.value = String(max);
                    maxPrice.value = String(min);
                }
            }
            if (rangeError) {
                rangeError.classList.add('d-none');
            }
            filterForm.submit();
        };

        $$('[data-auto-submit]', filterForm).forEach((control) => {
            control.addEventListener('change', submitFilters);
        });

        [minPrice, maxPrice].forEach((input) => {
            if (!input) {
                return;
            }
            input.addEventListener('keydown', (event) => {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    submitFilters();
                }
            });
        });

        if (minPrice && maxPrice) {
            [minPrice, maxPrice].forEach((input) => input.addEventListener('input', () => {
                if (rangeError) {
                    rangeError.classList.add('d-none');
                }
            }));
        }
    }

    /* ------------------------------------------------------------------ */
    /* Checkout validation                                                 */
    /* ------------------------------------------------------------------ */

    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        const markInvalid = (field, invalid) => {
            field.classList.toggle('is-invalid', invalid);
            field.setAttribute('aria-invalid', invalid ? 'true' : 'false');
            const feedback = field.parentElement ? field.parentElement.querySelector('.invalid-feedback') : null;
            if (feedback) {
                feedback.classList.toggle('d-block', invalid);
            }
        };

        checkoutForm.addEventListener('submit', (event) => {
            let firstInvalid = null;

            $$('input[required], textarea[required]', checkoutForm).forEach((field) => {
                let invalid = !field.checkValidity() || field.value.trim() === '';

                if (!invalid && field.type === 'tel') {
                    invalid = !/^[0-9+()\-.\s]{7,25}$/.test(field.value.trim());
                }

                markInvalid(field, invalid);
                if (invalid && !firstInvalid) {
                    firstInvalid = field;
                }
            });

            if (firstInvalid) {
                event.preventDefault();
                firstInvalid.focus();
                const summary = document.getElementById('checkoutErrorSummary');
                if (summary) {
                    summary.classList.remove('d-none');
                    summary.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });

        $$('input, textarea', checkoutForm).forEach((field) => {
            field.addEventListener('input', () => {
                if (field.classList.contains('is-invalid') && field.checkValidity()) {
                    markInvalid(field, false);
                }
            });
        });
    }

    /* ------------------------------------------------------------------ */
    /* Quantity steppers outside the cart (product page)                   */
    /* ------------------------------------------------------------------ */

    $$('[data-product-qty]').forEach((scope) => {
        const input = scope.querySelector('[data-qty-input]');
        if (!input) {
            return;
        }
        const setValue = (value) => {
            const quantity = Math.max(1, Math.min(value, maxQuantity));
            input.value = String(quantity);
        };
        $$('[data-step]', scope).forEach((button) => {
            button.addEventListener('click', () => {
                setValue((Number(input.value) || 1) + Number(button.getAttribute('data-step')));
            });
        });
        input.addEventListener('change', () => setValue(Number(input.value) || 1));
    });
})();
