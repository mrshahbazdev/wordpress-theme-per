(function () {
	const hero = document.querySelector('.gon-hero');
	const slides = hero ? JSON.parse(hero.dataset.slides || '[]') : [];
	let current = 0;
	let isModalOpen = false;
	let isCartOpen = false;

	const sizeBtns = document.querySelectorAll('.gon-size-btn');
	const sizeSelector = document.querySelector('.gon-size-options');

	function hexToRgba(hex, alpha) {
		const c = (hex || '').replace('#', '');
		if (c.length === 3) {
			const r = parseInt(c[0] + c[0], 16), g = parseInt(c[1] + c[1], 16), b = parseInt(c[2] + c[2], 16);
			return 'rgba(' + r + ',' + g + ',' + b + ',' + alpha + ')';
		}
		const r = parseInt(c.substr(0, 2), 16), g = parseInt(c.substr(2, 2), 16), b = parseInt(c.substr(4, 2), 16);
		return 'rgba(' + r + ',' + g + ',' + b + ',' + alpha + ')';
	}

	function updateAccent(index) {
		if (!hero) return;
		const content = document.querySelector('.gon-content[data-flavor="' + slides[index] + '"]');
		if (content) {
			hero.style.setProperty('--slide-accent', content.dataset.accent);
			hero.style.setProperty('--slide-text', content.dataset.textColor);
			hero.style.setProperty('--glow', hexToRgba(content.dataset.accent, 0.35));
		}
		hero.setAttribute('data-slide', String(index));
	}

	if (sizeSelector) {
		sizeSelector.addEventListener('click', e => {
			const btn = e.target.closest('.gon-size-btn');
			if (!btn) return;
			sizeBtns.forEach(b => b.classList.remove('active'));
			btn.classList.add('active');
		});
	}

	function parsePrice(str) { return parseFloat((str || '').replace(/[^0-9.]/g, '')) || 0; }
	function formatPrice(n) { return '$' + n.toFixed(2); }
	function getSizePrice(base, size) {
		if (size === '100') return base - 1;
		if (size === '500') return base + 1;
		return base;
	}

	// Product detail modal
	const modal = document.getElementById('product-modal');
	if (modal) {
		const modalImg = modal.querySelector('.gon-modal-img');
		const modalTitle = modal.querySelector('.gon-modal-title');
		const modalDesc = modal.querySelector('.gon-modal-desc');
		const modalPrice = modal.querySelector('.gon-modal-price');
		const modalSizes = modal.querySelectorAll('.gon-modal-size');
		const qtyInput = modal.querySelector('.gon-qty-input');
		let currentModalFlavor = null;
		let currentModalPrice = 0;

		function openModal(flavor) {
			const content = document.querySelector('.gon-content[data-flavor="' + flavor + '"]');
			if (!content) return;
			currentModalFlavor = flavor;
			modalImg.src = content.dataset.image;
			modalImg.alt = content.dataset.title;
			modalTitle.textContent = content.dataset.title;
			modalDesc.textContent = content.dataset.desc;
			const base = parsePrice(content.dataset.price);
			currentModalPrice = getSizePrice(base, '300');
			modalPrice.textContent = formatPrice(currentModalPrice);
			modalSizes.forEach(b => b.classList.remove('active'));
			modal.querySelector('.gon-modal-size[data-size="300"]')?.classList.add('active');
			qtyInput.value = 1;
			modal.classList.add('is-open');
			modal.setAttribute('aria-hidden', 'false');
			isModalOpen = true;
		}

		function closeModal() {
			if (document.activeElement) document.activeElement.blur();
			modal.classList.remove('is-open');
			modal.setAttribute('aria-hidden', 'true');
			isModalOpen = false;
		}

		modal.querySelector('.gon-modal-close').addEventListener('click', closeModal);
		modal.querySelector('.gon-modal-backdrop').addEventListener('click', closeModal);
		document.addEventListener('keydown', e => { if (e.key === 'Escape' && isModalOpen) closeModal(); });

		modalSizes.forEach(btn => {
			btn.addEventListener('click', () => {
				modalSizes.forEach(b => b.classList.remove('active'));
				btn.classList.add('active');
				const content = document.querySelector('.gon-content[data-flavor="' + currentModalFlavor + '"]');
				if (!content) return;
				const base = parsePrice(content.dataset.price);
				currentModalPrice = getSizePrice(base, btn.dataset.size);
				modalPrice.textContent = formatPrice(currentModalPrice);
			});
		});

		modal.querySelector('.gon-qty-plus').addEventListener('click', () => { qtyInput.value = Math.min(99, parseInt(qtyInput.value, 10) + 1); });
		modal.querySelector('.gon-qty-minus').addEventListener('click', () => { qtyInput.value = Math.max(1, parseInt(qtyInput.value || 1, 10) - 1); });

		function modalAddToCart() {
			const content = document.querySelector('.gon-content[data-flavor="' + currentModalFlavor + '"]');
			if (!content) return;
			const size = modal.querySelector('.gon-modal-size.active')?.dataset.size || '300';
			const qty = parseInt(qtyInput.value, 10) || 1;
			if (typeof addToCart === 'function') {
				addToCart({
					flavor: currentModalFlavor,
					title: content.dataset.title,
					image: content.dataset.image,
					size: size,
					qty: qty,
					price: currentModalPrice
				});
				closeModal();
				openCart();
			}
		}
		modal.querySelector('.gon-add-cart').addEventListener('click', modalAddToCart);

		document.addEventListener('click', e => {
			const target = e.target;
			const product = target.closest('.gon-product');
			const view = target.closest('.js-view-details');
			const quick = target.closest('.js-quick-view');
			if (product || view) {
				e.preventDefault();
				const el = product || view;
				openModal(el.dataset.flavor || slides[current]);
			} else if (quick) {
				e.preventDefault();
				openModal(quick.dataset.flavor);
			}
		});
	}

	// Cart
	const cartDrawer = document.getElementById('cart-drawer');
	let addToCart = null;
	let openCart = null;
	if (cartDrawer) {
		const cartItemsEl = cartDrawer.querySelector('.gon-cart-items');
		const cartEmptyEl = cartDrawer.querySelector('.gon-cart-empty');
		const cartTotalEl = cartDrawer.querySelector('.gon-cart-total span');
		const cartCountEl = document.querySelector('.gon-cart-count');
		let cart = [];
		try { cart = JSON.parse(localStorage.getItem('gon_cart') || '[]'); } catch (e) { cart = []; }

		function saveCart() {
			try { localStorage.setItem('gon_cart', JSON.stringify(cart)); } catch (e) {}
			renderCart();
		}

		addToCart = function (item) {
			const existing = cart.find(i => i.flavor === item.flavor && i.size === item.size);
			if (existing) {
				existing.qty += item.qty;
			} else {
				cart.push(item);
			}
			saveCart();
		};

		function removeCartItem(index) {
			cart.splice(index, 1);
			saveCart();
		}

		function updateQty(index, delta) {
			const item = cart[index];
			if (!item) return;
			item.qty = Math.max(1, Math.min(99, item.qty + delta));
			saveCart();
		}

		function renderCart() {
			cartItemsEl.innerHTML = '';
			let total = 0;
			let count = 0;
			if (!cart.length) {
				cartEmptyEl.style.display = 'block';
				cartItemsEl.style.display = 'none';
			} else {
				cartEmptyEl.style.display = 'none';
				cartItemsEl.style.display = 'block';
				cart.forEach((item, index) => {
					total += item.price * item.qty;
					count += item.qty;
					const row = document.createElement('div');
					row.className = 'gon-cart-item';
					row.innerHTML = '<img src="' + item.image + '" alt="' + item.title + '"><div class="gon-cart-item-info"><div class="gon-cart-item-title">' + item.title + '</div><div class="gon-cart-item-meta">' + item.size + ' ml × ' + item.qty + '</div><div class="gon-cart-item-price">' + formatPrice(item.price * item.qty) + '</div></div><div class="gon-cart-item-actions"><button class="gon-cart-qty" data-delta="-1" data-index="' + index + '">−</button><button class="gon-cart-qty" data-delta="1" data-index="' + index + '">+</button><button class="gon-cart-remove" data-index="' + index + '">×</button></div>';
					cartItemsEl.appendChild(row);
				});
			}
			cartTotalEl.textContent = formatPrice(total);
			if (cartCountEl) cartCountEl.textContent = count;
		}

		cartItemsEl.addEventListener('click', e => {
			const btn = e.target.closest('button');
			if (!btn) return;
			const index = parseInt(btn.dataset.index, 10);
			if (btn.classList.contains('gon-cart-remove')) removeCartItem(index);
			else if (btn.classList.contains('gon-cart-qty')) updateQty(index, parseInt(btn.dataset.delta, 10));
		});

		openCart = function () {
			cartDrawer.classList.add('is-open');
			cartDrawer.setAttribute('aria-hidden', 'false');
			isCartOpen = true;
		};

		function closeCart() {
			if (document.activeElement) document.activeElement.blur();
			cartDrawer.classList.remove('is-open');
			cartDrawer.setAttribute('aria-hidden', 'true');
			isCartOpen = false;
		}

		document.querySelector('.gon-cart-toggle')?.addEventListener('click', e => { e.preventDefault(); openCart(); });
		cartDrawer.querySelector('.gon-cart-close').addEventListener('click', closeCart);
		cartDrawer.querySelector('.gon-cart-backdrop').addEventListener('click', closeCart);
		cartDrawer.querySelector('.gon-checkout').addEventListener('click', () => {
			if (!cart.length) return;
			alert('Thank you! Your order has been received.');
			cart = [];
			saveCart();
			closeCart();
		});

		renderCart();
	}

	// Scroll-driven hero product sequence
	const track = document.querySelector('.gon-hero-track');
	const products = Array.from(document.querySelectorAll('.gon-product'));
	const bigTexts = Array.from(document.querySelectorAll('.gon-big-text'));
	const contents = Array.from(document.querySelectorAll('.gon-content'));
	const bgs = Array.from(document.querySelectorAll('.gon-bg'));
	[products, bigTexts, contents, bgs].forEach(arr => arr.forEach(el => { el.style.transition = 'none'; }));

	function syncHeroOnScroll() {
		if (!track || !slides.length || isModalOpen || isCartOpen) return;
		const max = track.offsetHeight - window.innerHeight;
		let progress = max > 0 ? (-track.getBoundingClientRect().top / max) : 0;
		progress = Math.max(0, Math.min(1, progress));
		const segment = progress * (slides.length - 1);
		current = Math.min(slides.length - 1, Math.max(0, Math.round(segment)));

		function falloff(x, start, end) {
			if (x <= start) return 1;
			if (x >= end) return 0;
			const k = (x - start) / (end - start);
			return 1 - k * k * (3 - 2 * k);
		}

		const idx = Math.floor(segment);
		const next = Math.min(slides.length - 1, idx + 1);
		const frac = segment - idx;
		bgs.forEach((bg, i) => {
			let op = 0;
			if (i === idx) op = 1 - frac;
			else if (i === next) op = frac;
			bg.style.opacity = op;
		});

		products.forEach((el, i) => {
			const t = segment - i;
			const abs = Math.abs(t);
			const opacity = falloff(abs, 0.2, 0.9);
			const ty = 50 - 120 * t;
			const scale = 1 - 0.12 * Math.min(1, abs);
			el.style.transform = 'translate(-50%, calc(-50% + ' + ty + '%)) scale(' + scale + ')';
			el.style.opacity = opacity;
			el.style.zIndex = String(Math.max(2, Math.round(100 - Math.abs(ty)) + 2));
		});

		bigTexts.forEach((el, i) => {
			const t = segment - i;
			const abs = Math.abs(t);
			const opacity = falloff(abs, 0.05, 0.6);
			const scale = 0.9 - 0.12 * Math.min(1, abs);
			const ty = 160 * t;
			el.style.transform = 'scale(' + scale + ') translateY(' + ty + 'px)';
			el.style.opacity = opacity;
		});

		contents.forEach((el, i) => {
			const t = segment - i;
			const abs = Math.abs(t);
			const opacity = falloff(abs, 0.05, 0.6);
			const tx = -100 * (1 - opacity);
			el.style.transform = 'translateY(-50%) translateX(' + tx + 'px)';
			el.style.opacity = opacity;
			el.style.pointerEvents = opacity > 0.5 ? 'auto' : 'none';
		});

		updateAccent(Math.min(slides.length - 1, Math.max(0, Math.round(segment))));
	}

	let ticking = false;
	window.addEventListener('scroll', () => {
		if (!ticking) {
			window.requestAnimationFrame(() => {
				syncHeroOnScroll();
				ticking = false;
			});
			ticking = true;
		}
	}, { passive: true });

	syncHeroOnScroll();
})();

(function () {
	const observer = new IntersectionObserver((entries) => {
		entries.forEach(entry => {
			if (entry.isIntersecting) {
				entry.target.classList.add('is-visible');
				observer.unobserve(entry.target);
			}
		});
	}, { threshold: 0.12, rootMargin: '0px 0px -50px 0px' });

	document.querySelectorAll('.gon-animate').forEach(el => observer.observe(el));
})();
