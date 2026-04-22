import '../css/app.css';

import { gsap } from 'gsap';
import { ScrollTrigger } from "gsap/ScrollTrigger";
import { MotionPathPlugin } from "gsap/MotionPathPlugin";

gsap.registerPlugin(ScrollTrigger, MotionPathPlugin);
import Splide from '@splidejs/splide';
import '@splidejs/splide/css';
import Swiper from 'swiper';
import { Navigation, Pagination } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

window.gsap = gsap;
window.Splide = Splide;
window.Swiper = Swiper;
window.SwiperModules = { Navigation, Pagination };

const advSlider = document.querySelector('.adv-splide');

if (advSlider) {
	const initAdvSlider = () => {
		if (window.innerWidth >= 768) {
			if (advSlider.splide) {
				advSlider.splide.destroy(true);
			}

			return;
		}

		if (advSlider.splide) {
			return;
		}

		new Splide(advSlider, {
			type: 'loop',
			perPage: 1,
			perMove: 1,
			arrows: false,
			pagination: false,
			gap: '20px',
			padding: {
				right: '20%',
			},
			focus: 'left',
			breakpoints: {
				480: {
					gap: '10px',
					padding: {
						right: '18%',
					},
				},
				360: {
					padding: {
						right: '22%',
					},
				},
			},
		}).mount();
	};

	initAdvSlider();
	window.addEventListener('resize', initAdvSlider);
}

// Advantage synchronized sliders
const advantageTextSliderElem = document.querySelector('.advantage-text-slider');
const advantageImageSliderElem = document.querySelector('.advantage-image-slider');

if (advantageTextSliderElem && advantageImageSliderElem) {
	const imageSlider = new Splide(advantageImageSliderElem, {
		type: 'fade',
		rewind: true,
		arrows: false,
		pagination: false,
		drag: false,
		speed: 800,
	});

	const textSlider = new Splide(advantageTextSliderElem, {
		type: 'loop',
		perPage: 1,
		perMove: 1,
		arrows: false,
		pagination: false,
		autoplay: false,
		speed: 600,
	});

	const section = advantageTextSliderElem.closest('section');
	const prevBtns = section.querySelectorAll('.advantage-prev');
	const nextBtns = section.querySelectorAll('.advantage-next');
	const dotsContainer = section.querySelector('.advantage-dots');
	const counter = section.querySelector('.advantage-counter');

	textSlider.sync(imageSlider);
	textSlider.mount();
	imageSlider.mount();

	const slides = textSlider.Components.Elements.slides;
	const total = slides.length;

	// Create dots
	slides.forEach((_, index) => {
		const button = document.createElement('button');
		button.className = 'advantage-dot transition';
		button.setAttribute('aria-label', `Слайд ${index + 1}`);
		button.type = 'button';
		button.style.opacity = index === 0 ? '1' : '0.3';

		const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
		svg.setAttribute('width', '11');
		svg.setAttribute('height', '10');
		svg.setAttribute('viewBox', '0 0 11 10');
		svg.setAttribute('fill', 'none');

		const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
		path.setAttribute('d', 'M0 10L5.50001 0H11L5.50001 10H0Z');
		path.setAttribute('fill', 'currentColor');

		svg.appendChild(path);
		button.appendChild(svg);
		dotsContainer.appendChild(button);

		button.addEventListener('click', () => textSlider.go(index));
	});

	function updatePagination() {
		const current = textSlider.index;

		dotsContainer.querySelectorAll('.advantage-dot').forEach((dot, i) => {
			dot.style.opacity = i === current ? '1' : '0.3';
		});

		// For loop slider, we don't necessarily hide arrows at ends, but we can set opacity if desired
		// For now keeping consistent with previous logic if it makes sense
		if (counter) counter.textContent = String(current + 1).padStart(3, '0');
	}

	textSlider.on('moved', updatePagination);

	prevBtns.forEach(btn => btn.addEventListener('click', () => textSlider.go('<')));
	nextBtns.forEach(btn => btn.addEventListener('click', () => textSlider.go('>')));

	updatePagination();
}

// Service page advantage single slider
const advantageSplideElem = document.querySelector('.advantage-splide');
if (advantageSplideElem) {
	const advantageSlider = new Splide(advantageSplideElem, {
		type: 'loop',
		perPage: 1,
		perMove: 1,
		arrows: false,
		pagination: false,
		autoplay: false,
		speed: 600,
	});

	const section = advantageSplideElem.closest('section');
	const dotsContainer = section ? section.querySelector('.advantage-dots') : null;
	const counter = section ? section.querySelector('.advantage-counter') : null;

	advantageSlider.mount();

	const slides = advantageSlider.Components.Elements.slides;

	if (dotsContainer) {
		slides.forEach((_, index) => {
			const button = document.createElement('button');
			button.className = 'advantage-dot transition';
			button.setAttribute('aria-label', `Слайд ${index + 1}`);
			button.type = 'button';
			button.style.opacity = index === 0 ? '1' : '0.3';

			const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
			svg.setAttribute('width', '11');
			svg.setAttribute('height', '10');
			svg.setAttribute('viewBox', '0 0 11 10');
			svg.setAttribute('fill', 'none');

			const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
			path.setAttribute('d', 'M0 10L5.50001 0H11L5.50001 10H0Z');
			path.setAttribute('fill', 'currentColor');

			svg.appendChild(path);
			button.appendChild(svg);
			dotsContainer.appendChild(button);

			button.addEventListener('click', () => advantageSlider.go(index));
		});
	}

	function updateAdvantageSlider() {
		const current = advantageSlider.index;
		if (dotsContainer) {
			dotsContainer.querySelectorAll('.advantage-dot').forEach((dot, i) => {
				dot.style.opacity = i === current ? '1' : '0.3';
			});
		}
		if (counter) counter.textContent = String(current + 1).padStart(3, '0');
	}

	advantageSlider.on('moved', updateAdvantageSlider);
	updateAdvantageSlider();
}

const menuToggles = document.querySelectorAll('[data-menu-toggle]');
const mobileMenu = document.querySelector('[data-mobile-menu]');
const menuOverlay = document.querySelector('[data-menu-overlay]');

if (mobileMenu) {
	const setMenuState = (isOpen) => {
		mobileMenu.classList.toggle('is-open', isOpen);
		menuToggles.forEach(toggle => {
			toggle.classList.toggle('is-open', isOpen);
			toggle.setAttribute('aria-expanded', String(isOpen));
		});
		if (menuOverlay) {
			menuOverlay.hidden = !isOpen;
			menuOverlay.classList.toggle('is-open', isOpen);
		}
		document.body.classList.toggle('menu-open', isOpen);
	};

	const closeMenu = () => {
		setMenuState(false);
	};

	menuToggles.forEach(toggle => {
		toggle.addEventListener('click', (event) => {
			event.stopPropagation();
			const isOpen = mobileMenu.classList.contains('is-open');
			setMenuState(!isOpen);
		});
	});

	if (menuOverlay) {
		menuOverlay.addEventListener('click', closeMenu);
	}

	mobileMenu.addEventListener('click', (event) => {
		event.stopPropagation();
	});

	document.addEventListener('click', (event) => {
		const isClickInsideMenu = mobileMenu.contains(event.target);
		const isClickOnToggle = Array.from(menuToggles).some(toggle => toggle.contains(event.target));
		
		if (!isClickInsideMenu && !isClickOnToggle) {
			closeMenu();
		}
	});

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape') {
			closeMenu();
		}
	});

	mobileMenu.querySelectorAll('a').forEach((link) => {
		link.addEventListener('click', closeMenu);
	});

	// Mobile Language Switcher Toggle
	const langToggle = mobileMenu.querySelector('.lang-current');
	const langList = mobileMenu.querySelector('.lang-mob .flex-col');
	if (langToggle && langList) {
		langList.style.display = 'none';
		langToggle.addEventListener('click', () => {
			const isHidden = langList.style.display === 'none';
			langList.style.display = isHidden ? 'flex' : 'none';
			langToggle.querySelector('svg').classList.toggle('rotate-180', isHidden);
		});
	}
}

// Trust Steps Animation (GSAP)
const initTrustStepsAnimation = () => {
	const section = document.querySelector('.trust-steps-section');
	const scrollContainer = document.querySelector('.horizontal-scroll-container');
	const track = document.querySelector('.trust-track');
	const wheelWrapper = document.querySelector('.trust-wheel-wrapper');
	const wheelImage = document.querySelector('.trust-wheel');

	if (!section || !scrollContainer || !track || !wheelWrapper || !wheelImage) return;

	let mm = gsap.matchMedia();

	mm.add("(min-width: 768px)", () => {

		const updateTrustLayout = () => {
			const steps = track.querySelectorAll('.trust-step');
			const wheelPathEl = document.querySelector('#wheelPath');
			if (!steps.length) return;

			// 1. Update individual column paths (solid red lines)
			steps.forEach((step) => {
				const colPath = step.querySelector('.trust-column-path');
				if (colPath) {
					// We use a large right-side coordinate to ensure the line is clipped 
					// exactly at the right edge of the SVG/column container.
					colPath.setAttribute('d', `M 4000 4 H 94.3 L 2.2 67`);
				}
			});

			// 2. Update the shared wheel path
			if (wheelPathEl) {
				let d = "M 2 500 ";
				let currentX = 2;
				const diagX = 92;
				const diagY = 63;
				const gap = 20;

				steps.forEach((step, i) => {
					const stepWidth = step.offsetWidth;
					currentX += diagX;
					const currentY = 500 - (i * diagY) - diagY;
					d += `L ${currentX} ${currentY} `;
					currentX += (stepWidth - diagX - 2);
					d += `L ${currentX} ${currentY} `;
					if (i < steps.length - 1) {
						currentX += gap + 2;
						d += `L ${currentX} ${currentY} `;
					}
				});
				wheelPathEl.setAttribute('d', d);
			}
		};

		updateTrustLayout();

		let scrollDist = Math.max(track.scrollWidth, window.innerWidth * 1.5);

		const tl = gsap.timeline({
			scrollTrigger: {
				trigger: section,
				start: "top top",
				end: () => `+=${scrollDist}`,
				pin: true,
				scrub: 1,
				invalidateOnRefresh: true,
				onRefresh: updateTrustLayout
			}
		});

		tl.to(wheelWrapper, {
			motionPath: {
				path: "#wheelPath",
				align: "#wheelPath",
				alignOrigin: [0.5, 1],
				autoRotate: false
			},
			ease: "none"
		}, 0);

		tl.to(wheelImage, {
			rotation: 1440, // 4 оборота
			ease: "none"
		}, 0);
	});
};

// Year Practic Animation (GSAP)
const initYearPracticAnimation = () => {
	const grid = document.querySelector('.year-practic-grid');
	if (!grid) return;

	const allCards = gsap.utils.toArray('.year-practic-grid .card, .year-practic-grid .team-card');
	const emptyCards = allCards.filter(card => card.classList.contains('is-empty'));
	const validCards = allCards.filter(card => !card.classList.contains('is-empty'));

	let mm = gsap.matchMedia();

	// Mobile animation (cards stacking like a deck)
	mm.add("(max-width: 767px)", () => {
		// Hide empty gap cards on mobile
		emptyCards.forEach(card => card.style.display = 'none');

		const section = document.querySelector('#year-practic');
		const lastCard = validCards[validCards.length - 1];
		const h2 = section ? section.querySelector('h2') : null;
		const p = section ? section.querySelector('p') : null;

		const ctx = gsap.context(() => {
			if (lastCard && (h2 || p)) {
				// Как только последняя карточка наезжает на стопку (уровень 200px от верха окна),
				// мы синхронно со скроллом поднимаем заголовки, 
				// чтобы они не ждали низа секции и уезжали точно вместе со стопкой.
				const targets = [];
				if (h2) targets.push(h2);
				if (p) targets.push(p);

				gsap.to(targets, {
					y: -800, // Уводим вверх
					ease: "none",
					scrollTrigger: {
						trigger: lastCard,
						start: "top top+=200",
						end: "+=800", // Скорость 1 к 1 со скроллом
						scrub: true,
					}
				});
			}
		});

		return () => {
			ctx.revert();
			emptyCards.forEach(card => card.style.display = '');
		};
	});

	// Fade-in on all screen sizes (IntersectionObserver)
	const initDesktopFade = () => {
		const isMobile = window.innerWidth < 768;

		allCards.forEach(card => {
			if (card.getAttribute('data-fade-done')) return;
			card.style.opacity = '0';
			card.style.transition = isMobile ? 'opacity 0.6s ease' : 'opacity 0.6s ease, transform 0.6s ease';

			// Critical FIX: Don't use translateY on mobile, it breaks GSAP pin coordinates!
			if (!isMobile) {
				card.style.transform = 'translateY(30px)';
			}
			card.setAttribute('data-fade-in', 'true');
		});

		const observer = new IntersectionObserver((entries) => {
			entries.forEach(entry => {
				if (entry.isIntersecting) {
					const card = entry.target;
					const idx = allCards.indexOf(card);

					setTimeout(() => {
						card.style.opacity = '1';
						if (!isMobile) {
							card.style.transform = 'translateY(0)';
						}
						card.setAttribute('data-fade-done', 'true');
						observer.unobserve(card);
					}, (idx % 4) * 100);
				}
			});
		}, {
			threshold: 0.1,
			rootMargin: '0px 0px -50px 0px'
		});

		allCards.forEach(card => {
			if (card.hasAttribute('data-fade-in') && !card.getAttribute('data-fade-done')) {
				observer.observe(card);
			}
		});
	};

	initDesktopFade();
	window.addEventListener('resize', initDesktopFade);
};

document.addEventListener("DOMContentLoaded", () => {
	initTrustStepsAnimation();
	initYearPracticAnimation();

	const advSliderElem = document.querySelector('.js-advantage-slider');
	if (advSliderElem) {
		const advSplide = new Splide(advSliderElem, {
			type: 'loop',
			perPage: 1,
			perMove: 1,
			arrows: false,
			pagination: true,
		});

		advSplide.on('mounted move', () => {
			const currentSpans = advSliderElem.querySelectorAll('.current-slide');
			currentSpans.forEach(span => {
				span.textContent = String(advSplide.index + 1).padStart(3, '0');
			});
		});

		advSplide.mount();

		const prevBtns = advSliderElem.querySelectorAll('.advantage-prev');
		const nextBtns = advSliderElem.querySelectorAll('.advantage-next');

		prevBtns.forEach(btn => {
			btn.addEventListener('click', () => advSplide.go('<'));
		});

		nextBtns.forEach(btn => {
			btn.addEventListener('click', () => advSplide.go('>'));
		});
	}

	// Big Slider (#big-slider-splide)
	const bigSliderElem = document.querySelector('#big-slider-splide');
	if (bigSliderElem) {
		const bigSplide = new Splide(bigSliderElem, {
			type: 'fade',
			rewind: true,
			perPage: 1,
			perMove: 1,
			arrows: false,
			pagination: false,
			autoplay: true,
			interval: 3000,
			speed: 800,
			pauseOnHover: false,
			pauseOnFocus: false,
			resetProgress: false,
		});

		bigSplide.mount();

		const total = bigSplide.Components.Elements.slides.length;
		const paginateContainers = bigSliderElem.querySelectorAll('.paginate');

		if (paginateContainers.length > 0) {
			paginateContainers.forEach(container => {
				for (let i = 0; i < total; i++) {
					const btn = document.createElement('button');
					btn.type = 'button';
					btn.className = 'big-slider-dot transition';
					btn.setAttribute('aria-label', `Слайд ${i + 1}`);

					const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
					svg.setAttribute('width', '11');
					svg.setAttribute('height', '10');
					svg.setAttribute('viewBox', '0 0 11 10');
					svg.setAttribute('fill', 'none');
					svg.className = 'w-full h-auto';

					const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
					path.setAttribute('d', 'M0 10L5.50001 0H11L5.50001 10H0Z');
					path.setAttribute('fill', 'white');
					svg.appendChild(path);
					btn.appendChild(svg);
					btn.addEventListener('click', () => bigSplide.go(i));
					container.appendChild(btn);
				}
			});

			const updateDots = () => {
				const current = bigSplide.index;
				paginateContainers.forEach(container => {
					container.querySelectorAll('.big-slider-dot').forEach((dot, i) => {
						dot.style.opacity = i === current ? '1' : '0.3';
					});
				});
			};

			bigSplide.on('mounted move', updateDots);
			updateDots();
		}
	}

	// Process Steps Slider (#process-splide)
	const processSplideElem = document.querySelector('#process-splide');
	if (processSplideElem) {
		new Splide(processSplideElem, {
			type: 'slide',
			perPage: 4,
			perMove: 1,
			arrows: false,
			pagination: false,
			gap: '20px',
			breakpoints: {
				1919: { perPage: 3, padding: { right: '15%' } },
				1365: { perPage: 2, padding: { right: '15%' } },
				767: { perPage: 1, padding: { right: '15%' } },
			},
		}).mount();
	}

	initCounters();
	initQuiz();
	initQuizAnimation();
	initDiagnosticTooltips();
	initFAQ();
	initReviews();

	const reasonSplideElem = document.querySelector('#reason-splide');
	if (reasonSplideElem) {
		new Splide(reasonSplideElem, {
			type: 'slide',
			perPage: 4.2,
			perMove: 1,
			arrows: false,
			pagination: false,
			gap: '20px',
			focus: 0,
			trimSpace: true,
			breakpoints: {
				1920: { perPage: 4.2, gap: '16px' },
				1280: { perPage: 3.2, gap: '16px' },
				1024: { perPage: 2.2, gap: '16px' },
				767: { perPage: 1.2, gap: '16px' },
			},
		}).mount();
	}
});

const PHONE_CC_STORAGE = 'stashevsky_phone_cc';
const PHONE_DEFAULT_CC = 'pl';

/* Компактные inline SVG — флаги PL, RU, GB, UA (классические цвета) */
const PHONE_FLAG_SVG = {
	pl: '<svg class="phone-field__flag" viewBox="0 0 20 14" width="20" height="14" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="20" height="7" fill="#fff"/><rect y="7" width="20" height="7" fill="#DC143C"/></svg>',
	ru: '<svg class="phone-field__flag" viewBox="0 0 20 14" width="20" height="14" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="20" height="4.67" fill="#fff"/><rect y="4.67" width="20" height="4.66" fill="#0039A6"/><rect y="9.33" width="20" height="4.67" fill="#D52B1E"/></svg>',
	/* Упрощённый Union Jack (UK) */
	gb: '<svg class="phone-field__flag" viewBox="0 0 20 14" width="20" height="14" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="20" height="14" fill="#012169"/><path d="M0 0H2.2L20 11.8V14H17.8L0 2.2V0Z" fill="#fff"/><path d="M17.8 0H20V2.2L2.2 14H0V11.8L17.8 0Z" fill="#fff"/><path d="M0 0H1.1L20 13.2V14H18.9L0 0.8V0Z" fill="#C8102E"/><path d="M18.9 0H20V0.8L1.1 14H0V13.2L18.9 0Z" fill="#C8102E"/><rect x="8" width="4" height="14" fill="#fff"/><rect y="5" width="20" height="4" fill="#fff"/><rect x="8.8" width="2.4" height="14" fill="#C8102E"/><rect y="5.8" width="20" height="2.4" fill="#C8102E"/></svg>',
	ua: '<svg class="phone-field__flag" viewBox="0 0 20 14" width="20" height="14" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><rect width="20" height="7" fill="#0057B7"/><rect y="7" width="20" height="7" fill="#FFD700"/></svg>',
};

const PHONE_COUNTRIES = {
	pl: { id: 'pl', code: '48', mask: '+{48} 000 000 000', localMask: '000 000 000' },
	ru: { id: 'ru', code: '7', mask: '+{7} (000) 000-00-00', localMask: '(000) 000-00-00' },
	gb: { id: 'gb', code: '44', mask: '+{44} 0000 000000', localMask: '0000 000000' },
	ua: { id: 'ua', code: '380', mask: '+{380} (00) 000 00 00', localMask: '(00) 000 00 00' },
};

const PHONE_CC_ORDER = ['pl', 'ru', 'gb', 'ua'];

const dialToLabel = (code) => (code === '7' ? '+7' : `+${code}`);

const phoneBtnInnerHtml = (ccKey) => {
	const c = PHONE_COUNTRIES[ccKey] || PHONE_COUNTRIES.pl;
	const svg = PHONE_FLAG_SVG[ccKey] || PHONE_FLAG_SVG.pl;
	return `${svg}<span class="phone-field__dial" data-dial="">${dialToLabel(c.code)}</span><span class="phone-field__chev" aria-hidden="true"></span>`;
};

const phoneOptionInnerHtml = (ccKey) => {
	const c = PHONE_COUNTRIES[ccKey] || PHONE_COUNTRIES.pl;
	const svg = PHONE_FLAG_SVG[ccKey] || PHONE_FLAG_SVG.pl;
	return `${svg}<span class="phone-field__opt-dial">${dialToLabel(c.code)}</span>`;
};

const isWrapperSizeOrRadius = (c) => {
	if (!c) return false;
	if (c.startsWith('bg-')) return true;
	if (c === 'h-full') return true;
	if (/^h-/.test(c) || c.startsWith('h-[')) return true;
	if (c === 'h-auto' || c === 'min-h-0' || c === 'max-h-full') return true;
	if (/^(md|lg|xl):h-/.test(c) || /^(md|lg|xl):h-\[/.test(c) || /^(md|lg|xl):min-h-/.test(c) || /^(md|lg|xl):max-h-/.test(c)) return true;
	if (/^rounded/.test(c)) return true;
	return false;
};

const getStoredPhoneCc = () => {
	return PHONE_DEFAULT_CC;
};

const setStoredPhoneCc = (id) => {
	return id;
};

const PHONE_MASK_META = new Map();

const getPhoneMaskMeta = (mask) => {
	if (!mask) return { template: '', positions: [], maxDigits: 0 };
	if (PHONE_MASK_META.has(mask)) return PHONE_MASK_META.get(mask);

	let inFixedBlock = false;
	let template = '';
	const positions = [];

	for (const ch of String(mask)) {
		if (ch === '{') {
			inFixedBlock = true;
			continue;
		}
		if (ch === '}') {
			inFixedBlock = false;
			continue;
		}
		if (!inFixedBlock && ch === '0') {
			positions.push(template.length);
			template += '_';
			continue;
		}
		template += ch;
	}

	const meta = { template, positions, maxDigits: positions.length };
	PHONE_MASK_META.set(mask, meta);
	return meta;
};

const phoneMaskToTemplate = (mask) => getPhoneMaskMeta(mask).template;

const phoneGetLocalMask = (cfg) => cfg.localMask || cfg.mask;

const phoneExtractLocalDigits = (value, cfg) => {
	const meta = getPhoneMaskMeta(phoneGetLocalMask(cfg));
	let digits = String(value || '').replace(/\D/g, '');

	if (cfg.code && digits.startsWith(cfg.code)) {
		digits = digits.slice(cfg.code.length);
	}

	return digits.slice(0, meta.maxDigits);
};

const phoneFormatDigits = (cfg, digits, showTemplate = true) => {
	const meta = getPhoneMaskMeta(phoneGetLocalMask(cfg));
	if (!digits.length && !showTemplate) return '';

	const chars = meta.template.split('');
	meta.positions.forEach((pos, idx) => {
		if (digits[idx]) chars[pos] = digits[idx];
		else if (!showTemplate) chars[pos] = '';
	});

	return chars.join('');
};

const phoneFormatByMask = (mask, digits, showTemplate = true) => {
	const meta = getPhoneMaskMeta(mask);
	if (!digits.length && !showTemplate) return '';

	const chars = meta.template.split('');
	meta.positions.forEach((pos, idx) => {
		if (digits[idx]) chars[pos] = digits[idx];
		else if (!showTemplate) chars[pos] = '';
	});

	return showTemplate ? chars.join('') : chars.join('').replace(/[\s()-]+$/g, '').trim();
};

const phoneNextCursorPos = (cfg, digitsLength) => {
	const meta = getPhoneMaskMeta(phoneGetLocalMask(cfg));
	if (!meta.positions.length) return 0;
	if (digitsLength >= meta.maxDigits) return meta.template.length;
	return meta.positions[digitsLength];
};

const phoneMoveCursor = (input, cfg, digitsLength) => {
	const pos = phoneNextCursorPos(cfg, digitsLength);
	requestAnimationFrame(() => {
		try {
			input.setSelectionRange(pos, pos);
		} catch (e) {
			/* empty */
		}
	});
};

const phoneSyncValidity = (input) => {
	if (!input?._phone) return;

	const { cfg, digits } = input._phone;
	const maxDigits = getPhoneMaskMeta(phoneGetLocalMask(cfg)).maxDigits;

	if (!digits.length) {
		input.setCustomValidity(input.required ? 'Введите номер телефона' : '');
		return;
	}

	if (digits.length < maxDigits) {
		input.setCustomValidity('Введите номер полностью');
		return;
	}

	input.setCustomValidity('');
};

const phoneRender = (input, showTemplate) => {
	if (!input?._phone) return;
	const { cfg, digits } = input._phone;
	input.value = phoneFormatDigits(cfg, digits, showTemplate);
	phoneSyncValidity(input);
};

const phoneFieldCloseAllLists = () => {
	document.querySelectorAll('.phone-field__list').forEach((l) => {
		if (l.hasAttribute('hidden')) return;
		l.setAttribute('hidden', '');
		const p = l.closest('.phone-field');
		const b = p?.querySelector?.('.phone-field__btn');
		b?.setAttribute('aria-expanded', 'false');
		const i = p?.querySelector('input[type="tel"]');
		if (i?._phone) i._phone.open = false;
	});
};

const bindGlobalPhoneFieldUi = (() => {
	let done;
	return () => {
		if (done) return;
		done = true;
		document.addEventListener(
			'click',
			(e) => {
				if (e.target && typeof e.target.closest === 'function' && e.target.closest('.phone-field__dd')) return;
				phoneFieldCloseAllLists();
			},
			true
		);
		document.addEventListener('keydown', (e) => {
			if (e.key !== 'Escape') return;
			const open = document.querySelector('.phone-field__list:not([hidden])');
			if (!open) return;
			e.preventDefault();
			const p = open.closest('.phone-field');
			const b = p?.querySelector?.('.phone-field__btn');
			open.setAttribute('hidden', '');
			b?.setAttribute('aria-expanded', 'false');
			const i = p?.querySelector('input[type="tel"]');
			if (i?._phone) i._phone.open = false;
			b?.focus();
		});
	};
})();

const buildPhoneMask = (input) => {
	if (!input || input.hasAttribute('data-phone-init')) return;
	if (input.classList.contains('phone-field__input')) return;

	const parentNode = input.parentNode;
	if (!parentNode) return;

	const orig = (input.getAttribute('class') || '').split(/\s+/).filter(Boolean);
	const origClassStr = input.getAttribute('class') || '';
	const isDark = orig.some(
		(c) => c === 'text-white' || c.startsWith('text-white/') || c.startsWith('bg-white/10')
	);

	const wrapSet = new Set(['phone-field', 'w-full', 'min-w-0', 'flex', 'items-stretch']);
	if (isDark) {
		wrapSet.add('phone-field--dark');
	} else {
		/* подсветим поле, если в разметке не задан bg-* (наслед. от base у tel отключили) */
		const willHaveBg = orig.some((c) => c.startsWith('bg-'));
		if (!willHaveBg) wrapSet.add('phone-field--has-bg');
	}

	const inpSet = new Set([
		'phone-field__input',
		'min-w-0',
		'flex-1',
		'h-full',
		'self-stretch',
		'pr-3',
		'md:pr-4',
		'xl:pr-5',
		'py-0',
		'border-0',
		'shadow-none',
		'ring-0',
	]);

	const hasOtherHeight = orig.some(
		(x) => /^(h-\d|h-\[)/.test(x) || /^(md|lg|xl):h-/.test(x) || /^(md|lg|xl):h-\[/.test(x)
	);
	for (const c of orig) {
		if (c === 'js-mask-phone' || c === 'w-full' || c === 'w-auto' || c === 'max-w-full') continue;
		if (c.startsWith('focus:') || c === 'focus:placeholder-transparent' || c.startsWith('ring-offset')) continue;
		if (c === 'px-6' || c === 'px-8' || c === 'px-4' || c.startsWith('px-[')) continue;
		if (c === 'h-full' && hasOtherHeight) continue;

		if (isWrapperSizeOrRadius(c) || c.startsWith('bg-') || c.startsWith('rounded')) {
			if (c === 'h-full') {
				/* h-full на ряду даёт 0px высоты, если у родителя нет height — оставим явный min-h */
				wrapSet.add('min-h-14');
				wrapSet.add('md:min-h-16');
			} else if (c.startsWith('bg-') && !isDark) {
				/* исходный bg тянем на ряд, класс-утилиту has-bg снимаем, чтобы не дублировать lightbg */
				wrapSet.add(c);
				wrapSet.delete('phone-field--has-bg');
			} else {
				wrapSet.add(c);
			}
		} else {
			if (!c.startsWith('ring-') && !c.startsWith('hover:') && !c.startsWith('active:')) {
				inpSet.add(c);
			}
		}
	}

	const hasH = [...wrapSet].some(
		(c) =>
			/^h-/.test(c) ||
			c.startsWith('h-[') ||
			c.startsWith('min-h-') ||
			c.startsWith('md:h-') ||
			c.startsWith('md:min-h-') ||
			c.startsWith('lg:h-') ||
			c.startsWith('xl:h-') ||
			c === 'h-auto'
	);
	if (!hasH) {
		wrapSet.add('h-14');
		wrapSet.add('md:h-16');
	}

	const ccId = getStoredPhoneCc();
	const cfg = PHONE_COUNTRIES[ccId] || PHONE_COUNTRIES.pl;

	const wrap = document.createElement('div');
	wrap.className = [...wrapSet].join(' ');

	let dd;
	let btn;
	let list;
	try {
		dd = document.createElement('div');
		dd.className = 'phone-field__dd relative h-full self-stretch shrink-0';
		dd.setAttribute('data-phone-dd', '');

		btn = document.createElement('button');
		btn.type = 'button';
		btn.className = 'phone-field__btn';
		btn.setAttribute('aria-haspopup', 'listbox');
		btn.setAttribute('aria-expanded', 'false');
		btn.setAttribute('aria-label', 'Код страны / Country');
		btn.innerHTML = phoneBtnInnerHtml(ccId);

		list = document.createElement('ul');
		list.className = 'phone-field__list';
		list.setAttribute('role', 'listbox');
		list.setAttribute('hidden', '');
		list.tabIndex = -1;

		PHONE_CC_ORDER.forEach((id) => {
			const li = document.createElement('li');
			li.setAttribute('role', 'none');
			const ob = document.createElement('button');
			ob.type = 'button';
			ob.className = 'phone-field__opt';
			ob.setAttribute('role', 'option');
			ob.setAttribute('data-phone-cc', id);
			ob.setAttribute('aria-selected', id === cfg.id ? 'true' : 'false');
			ob.innerHTML = phoneOptionInnerHtml(id);
			li.appendChild(ob);
			list.appendChild(li);
		});

		dd.appendChild(btn);
		dd.appendChild(list);

		parentNode.insertBefore(wrap, input);
		wrap.appendChild(dd);
		wrap.appendChild(input);

		input.setAttribute('autocomplete', 'tel');
		input.setAttribute('inputmode', 'tel');
		input.setAttribute('placeholder', phoneMaskToTemplate(phoneGetLocalMask(cfg)));
		input.className = [...inpSet].join(' ');
		input.style.paddingLeft = '10px';
		const initialDigits = phoneExtractLocalDigits(input.value, cfg);
		input.setAttribute('data-phone-init', '1');
		input._phone = { cfg, btn, list, wrap, digits: initialDigits };
		phoneRender(input, false);
	} catch (e) {
		/* убираем обёртку, если макет/IMask сломались */
		if (wrap.parentNode) {
			const p = parentNode;
			p.insertBefore(input, wrap);
			wrap.remove();
		}
		input.className = origClassStr;
		/* иначе MutationObserver будет вызывать buildPhoneMask снова и снова */
		input.setAttribute('data-phone-init', '1');
		// eslint-disable-next-line no-console
		if (typeof console !== 'undefined' && console.error) console.error('stashevsky phone-field', e);
		return;
	}

	const setCountry = (id) => {
		const next = PHONE_COUNTRIES[id] || PHONE_COUNTRIES.pl;
		setStoredPhoneCc(next.id);
		input.setAttribute('placeholder', phoneMaskToTemplate(phoneGetLocalMask(next)));
		input._phone.cfg = next;
		input._phone.digits = input._phone.digits.slice(0, getPhoneMaskMeta(phoneGetLocalMask(next)).maxDigits);
		phoneRender(input, document.activeElement === input);
		btn.innerHTML = phoneBtnInnerHtml(next.id);
		list.querySelectorAll('[data-phone-cc]').forEach((el) => {
			el.setAttribute('aria-selected', el.getAttribute('data-phone-cc') === next.id ? 'true' : 'false');
		});
	};

	const closeList = () => {
		list.setAttribute('hidden', '');
		btn.setAttribute('aria-expanded', 'false');
		if (input._phone) input._phone.open = false;
	};

	const openList = () => {
		phoneFieldCloseAllLists();
		list.removeAttribute('hidden');
		btn.setAttribute('aria-expanded', 'true');
		if (input._phone) input._phone.open = true;
	};

	btn.addEventListener('click', (e) => {
		e.stopPropagation();
		if (list.hasAttribute('hidden')) openList();
		else closeList();
	});
	input.addEventListener('beforeinput', (e) => {
		if (!e.data || e.inputType !== 'insertText') return;
		if (/\D/.test(e.data)) e.preventDefault();
	});
	input.addEventListener('focus', () => {
		phoneRender(input, true);
		phoneMoveCursor(input, input._phone.cfg, input._phone.digits.length);
	});
	input.addEventListener('click', () => {
		phoneMoveCursor(input, input._phone.cfg, input._phone.digits.length);
	});
	input.addEventListener('input', () => {
		input._phone.digits = phoneExtractLocalDigits(input.value, input._phone.cfg);
		phoneRender(input, true);
		phoneMoveCursor(input, input._phone.cfg, input._phone.digits.length);
	});
	input.addEventListener('blur', () => {
		phoneRender(input, input._phone.digits.length > 0);
	});
	input.form?.addEventListener('reset', () => {
		setTimeout(() => {
			if (!input._phone) return;
			input._phone.digits = '';
			phoneRender(input, false);
		}, 0);
	});
	input.form?.addEventListener('submit', () => {
		if (!input._phone) return;
		input.value = phoneFormatByMask(input._phone.cfg.mask, input._phone.digits, false);
		setTimeout(() => {
			if (!input._phone) return;
			phoneRender(input, false);
		}, 0);
	});
	list.addEventListener('click', (e) => {
		const t = e.target && e.target.closest && e.target.closest('[data-phone-cc]');
		if (!t) return;
		const id = t.getAttribute('data-phone-cc');
		if (id) {
			setCountry(id);
			closeList();
			input.focus();
		}
	});
};

let stashevskyPhoneFieldsBooted;
const initPhoneFields = () => {
	if (stashevskyPhoneFieldsBooted) return;
	stashevskyPhoneFieldsBooted = true;
	bindGlobalPhoneFieldUi();
	const run = () => {
		document.querySelectorAll('input[type="tel"]:not([data-phone-init])').forEach((el) => {
			buildPhoneMask(el);
		});
	};
	run();
	let t;
	const mo = new MutationObserver(() => {
		clearTimeout(t);
		t = setTimeout(run, 30);
	});
	if (document.body) {
		mo.observe(document.body, { childList: true, subtree: true });
	} else {
		document.addEventListener('DOMContentLoaded', () => {
			if (document.body) mo.observe(document.body, { childList: true, subtree: true });
		}, { once: true });
	}
};

if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', () => {
		try {
			initPhoneFields();
		} catch (e) {
			// eslint-disable-next-line no-console
			if (typeof console !== 'undefined' && console.error) console.error('stashevsky initPhoneFields', e);
		}
	}, { once: true });
} else {
	try {
		initPhoneFields();
	} catch (e) {
		// eslint-disable-next-line no-console
		if (typeof console !== 'undefined' && console.error) console.error('stashevsky initPhoneFields', e);
	}
}

// FAQ Accordion Logic
const initFAQ = () => {
	const faqItems = document.querySelectorAll('.faq-item');
	if (!faqItems.length) return;

	faqItems.forEach(item => {
		const trigger = item.querySelector('.faq-trigger');
		const content = item.querySelector('.faq-content');

		if (trigger && content) {
			trigger.addEventListener('click', () => {
				const isActive = item.classList.contains('active');

				// Close other items
				faqItems.forEach(otherItem => {
					if (otherItem !== item) {
						otherItem.classList.remove('active');
						const otherContent = otherItem.querySelector('.faq-content');
						if (otherContent) otherContent.style.maxHeight = null;
						otherItem.querySelector('.faq-trigger')?.setAttribute('aria-expanded', 'false');
					}
				});

				// Toggle current item
				item.classList.toggle('active', !isActive);
				const expanded = item.classList.contains('active');
				trigger.setAttribute('aria-expanded', String(expanded));

				if (expanded) {
					content.style.maxHeight = content.scrollHeight + 'px';
				} else {
					content.style.maxHeight = null;
				}
			});
		}
	});

	// Handle initial maxHeight for already active items if any
	faqItems.forEach(item => {
		if (item.classList.contains('active')) {
			const content = item.querySelector('.faq-content');
			if (content) content.style.maxHeight = content.scrollHeight + 'px';
		}
	});
};


// Reviews Slider and Modal Logic
const initReviews = () => {
	const sliderElem = document.getElementById('reviews-splide');
	if (sliderElem) {
		const reviewsSplide = new Splide(sliderElem, {
			type: 'slide',
			rewind: true,
			perPage: 3,
			perMove: 1,
			arrows: false,
			pagination: false,
			gap: '12px',
			padding: { right: '6%' },
			breakpoints: {
				1366: { perPage: 3, gap: '20px' },
				1024: { perPage: 2, gap: '16px' },
				767: { perPage: 1, padding: { right: '1.5rem' } },
			},
		}).mount();

		const section = sliderElem.closest('#reviews');
		if (section) {
			const prev = section.querySelector('.reviews-prev');
			const next = section.querySelector('.reviews-next');
			if (prev) prev.addEventListener('click', () => reviewsSplide.go('<'));
			if (next) next.addEventListener('click', () => reviewsSplide.go('>'));
		}
	}

	// Modal Lightbox
	const modal = document.getElementById('review-modal');
	const modalImg = document.getElementById('review-modal-img');
	const cards = document.querySelectorAll('.review-card');

	if (modal && modalImg) {
		cards.forEach(card => {
			card.addEventListener('click', (e) => {
				const fullImg = card.getAttribute('data-full-image');
				if (fullImg) {
					modalImg.src = fullImg;
					modal.classList.add('active');
					document.body.classList.add('menu-open');
				}
			});
		});

		document.querySelectorAll('.js-close-review-modal').forEach(el => {
			el.addEventListener('click', () => {
				modal.classList.remove('active');
				document.body.classList.remove('menu-open');
			});
		});

		// Close on Escape
		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape' && modal.classList.contains('active')) {
				modal.classList.remove('active');
				document.body.classList.remove('menu-open');
			}
		});
	}
};

// Diagnostic Tooltips Toggle
const initDiagnosticTooltips = () => {
	const tooltips = document.querySelectorAll('.diagnostic__tooltip');

	tooltips.forEach(tooltip => {
		const icon = tooltip.querySelector('.tooltip-icon');

		if (icon) {
			icon.addEventListener('click', (e) => {
				e.stopPropagation();
				const isExpanded = tooltip.getAttribute('data-expanded') === 'true';
				tooltips.forEach(t => t.setAttribute('data-expanded', 'false'));
				tooltip.setAttribute('data-expanded', !isExpanded);
			});
		}
	});

	document.addEventListener('click', () => {
		tooltips.forEach(t => t.setAttribute('data-expanded', 'false'));
	});
};

// Quiz Wheels Animation
const initQuizAnimation = () => {
	const wheels = gsap.utils.toArray('.js-quiz-wheel');
	const container = document.querySelector('.quize .anim');
	const section = document.querySelector('.quize');
	if (!wheels.length || !container || !section) return;

	// Initial state: way off-screen to the left
	gsap.set(wheels, { x: -800, rotation: 0, opacity: 0 });

	const tl = gsap.timeline({
		scrollTrigger: {
			trigger: section,
			start: "top 80%", // Trigger when section is clearly visible
			toggleActions: "play none none none"
		}
	});

	// Roll them in
	const isMobile = window.innerWidth < 1024;
	const spreadAmount = isMobile ? 60 : 100;
	const wheelDiameter = 360;
	const circumference = Math.PI * wheelDiameter;

	wheels.forEach((wheel, i) => {
		const distance = 800 + (i * spreadAmount);
		const realisticRotation = (distance / circumference) * 360;

		tl.to(wheel, {
			x: i * spreadAmount,
			opacity: 1,
			rotation: realisticRotation + (i * 30), // Realistic spin + aesthetic tilt
			duration: 1.8, // Slightly longer for smoother entry
			ease: "power2.out"
		}, i * 0.12);
	});
};

// Quiz Logic
const initQuiz = () => {
	const quizModal = document.getElementById('quiz-modal');
	if (!quizModal) return;

	const openQuizBtns = document.querySelectorAll('.js-open-quiz');
	const closeQuizBtns = document.querySelectorAll('.js-close-quiz');
	const quizForm = document.getElementById('quiz-form');
	const quizSteps = document.querySelectorAll('.quiz-step');
	const nextStepBtns = document.querySelectorAll('.js-quiz-next');
	const prevStepBtns = document.querySelectorAll('.js-quiz-prev');
	const progressBar = document.querySelector('.js-quiz-progress');

	let currentStep = 1;

	const resetQuiz = () => {
		currentStep = 1;
		quizForm.reset();
		updateQuiz();
	};

	const updateQuiz = () => {
		quizSteps.forEach(step => {
			const stepNum = parseInt(step.dataset.step);
			if (stepNum === currentStep) {
				step.classList.remove('hidden');
				step.classList.add('active');
			} else {
				step.classList.add('hidden');
				step.classList.remove('active');
			}
		});

		const segments = document.querySelectorAll('.js-quiz-segment');
		segments.forEach(segment => {
			const stepNum = parseInt(segment.dataset.step);
			if (stepNum <= currentStep) {
				segment.classList.add('bg-red');
				segment.classList.remove('bg-gray-100');
			} else {
				segment.classList.remove('bg-red');
				segment.classList.add('bg-gray-100');
			}
		});
	};

	openQuizBtns.forEach(btn => {
		btn.addEventListener('click', () => {
			quizModal.classList.add('active');
			document.body.classList.add('menu-open');
			resetQuiz();
		});
	});

	closeQuizBtns.forEach(btn => {
		btn.addEventListener('click', () => {
			quizModal.classList.remove('active');
			document.body.classList.remove('menu-open');
			resetQuiz();
		});
	});

	nextStepBtns.forEach(btn => {
		btn.addEventListener('click', () => {
			const stepEl = btn.closest('.quiz-step');
			const selected = stepEl.querySelector('input:checked');

			if (selected) {
				currentStep++;
				updateQuiz();
			} else {
				const options = stepEl.querySelectorAll('.quiz-option');
				options.forEach(opt => {
					opt.classList.add('border-red/50');
					setTimeout(() => opt.classList.remove('border-red/50'), 500);
				});
			}
		});
	});

	prevStepBtns.forEach(btn => {
		btn.addEventListener('click', () => {
			if (currentStep > 1) {
				currentStep--;
				updateQuiz();
			}
		});
	});

};

// Counters Vanilla JS Animation and Slider
const initCounters = () => {
	const counters = document.querySelectorAll('.js-counter-number');
	const counterSliderElem = document.querySelector('#counters-splide');
	const section = document.querySelector('#counters');
	const commonDuration = section ? parseFloat(section.dataset.duration) || 2 : 2;

	const extract = (str) => {
		const match = str.match(/^(.*?)(\d+(?:[.,]\d+)?)(\D*)$/);
		if (!match) return { prefix: '', value: parseFloat(str) || 0, suffix: '' };
		return { prefix: match[1], value: parseFloat(match[2].replace(',', '.')), suffix: match[3] };
	};

	const animateValue = (el, start, end, duration, prefix, suffix) => {
		if (start === end) {
			el.textContent = prefix + end.toLocaleString('ru-RU') + suffix;
			return;
		}

		let startTimestamp = null;
		const step = (timestamp) => {
			if (!startTimestamp) startTimestamp = timestamp;
			const progress = Math.min((timestamp - startTimestamp) / (duration * 1000), 1);
			const currentVal = progress * (end - start) + start;

			// Rounding logic for large numbers
			let displayVal = Math.floor(currentVal);
			if (end >= 100) {
				displayVal = Math.floor(currentVal / 10) * 10;
			}

			el.textContent = prefix + displayVal.toLocaleString('ru-RU') + suffix;

			if (progress < 1) {
				window.requestAnimationFrame(step);
			} else {
				el.textContent = prefix + end.toLocaleString('ru-RU') + suffix;
			}
		};
		window.requestAnimationFrame(step);
	};

	const setupAnimations = () => {
		const observer = new IntersectionObserver((entries) => {
			entries.forEach(entry => {
				if (entry.isIntersecting) {
					const el = entry.target;
					if (el.dataset.animated) return;

					const startData = extract(el.dataset.start || '0');
					const endData = extract(el.dataset.end || '0');

					animateValue(el, startData.value, endData.value, commonDuration, endData.prefix, endData.suffix);
					el.dataset.animated = "true";
					observer.unobserve(el);
				}
			});
		}, { threshold: 0.1 });

		counters.forEach(counter => {
			if (counter.offsetParent !== null) {
				observer.observe(counter);
			}
		});
	};

	if (counterSliderElem) {
		const handleCountersSlider = () => {
			const isTablet = window.innerWidth >= 768 && window.innerWidth < 1366;
			if (isTablet) {
				if (!counterSliderElem.splide) {
					new Splide(counterSliderElem, {
						type: 'slide',
						perPage: 2.5,
						perMove: 1,
						arrows: false,
						pagination: false,
						gap: '20px',
						focus: 'left',
					}).mount();
				}
			} else if (counterSliderElem.splide) {
				counterSliderElem.splide.destroy(true);
				delete counterSliderElem.splide;
			}
		};
		handleCountersSlider();
		window.addEventListener('resize', () => {
			handleCountersSlider();
			setupAnimations(); // Re-check visibility and init newly shown counters
		});
	}

	setupAnimations();
};

// Smooth scroll with fixed header offset
document.querySelectorAll('.js-scroll-to').forEach(link => {
	link.addEventListener('click', (e) => {
		const href = link.getAttribute('href');
		if (!href || !href.startsWith('#')) return;
		const target = document.querySelector(href);
		if (!target) return;
		e.preventDefault();
		const header = document.querySelector('.site-header');
		const offset = header ? header.offsetHeight : 0;
		const top = target.getBoundingClientRect().top + window.scrollY - offset;
		window.scrollTo({ top, behavior: 'smooth' });
	});
});

// Callback Modal
const initCallbackModal = () => {
	const modal = document.getElementById('callback-modal');
	if (!modal) return;

	const openModal = () => {
		modal.classList.add('active');
		modal.setAttribute('aria-hidden', 'false');
		document.body.classList.add('menu-open');
	};

	const closeModal = () => {
		modal.classList.remove('active');
		modal.setAttribute('aria-hidden', 'true');
		document.body.classList.remove('menu-open');
	};

	document.querySelectorAll('.js-open-callback-modal').forEach(btn => {
		btn.addEventListener('click', (e) => {
			e.preventDefault();
			openModal();
		});
	});

	modal.querySelectorAll('.js-close-callback-modal').forEach(el => {
		el.addEventListener('click', closeModal);
	});

	document.addEventListener('keydown', (e) => {
		if (e.key === 'Escape' && modal.classList.contains('active')) {
			closeModal();
		}
	});
};

initCallbackModal();


