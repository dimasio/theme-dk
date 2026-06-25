/**
 * DK Theme — Main JavaScript
 * 
 * Все компоненты инкапсулированы в глобальный объект `window.DK`.
 * Безопасно работает в WordPress: defer, модульность, локализация.
 *
 * @see dkThemeData — передаётся из PHP через wp_localize_script()
 */

(function (window, document) {
    'use strict';

    // === Глобальный namespace ===
    const DK = window.DK || {};

    // === State Management ===
    DK.state = {
        activeFilter: 'all',
        forms: {},
        isMobileMenuOpen: false,
        carousel: null
    };

    // === Инициализация ===
    DK.init = function () {
        this.setupSmoothScroll();
        this.setupFAQ();
        this.setupProductFilters();
        this.setupFormHandlers();
        this.setupAnimations();
        this.setupMobileMenu();
        this.setupModal();
        this.setupPartnersCarousel();
        this.addButtonHoverEffects();
    };

    // === Smooth Scroll ===
    DK.setupSmoothScroll = function () {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            const href = anchor.getAttribute('href');
            if (href === '#' || !href) return;

            anchor.addEventListener('click', function (e) {
                const target = document.querySelector(href);
                if (!target) return;

                e.preventDefault();

                const headerHeight = 112; // 40px (header-top) + 72px (header-main)
                const targetPosition = target.offsetTop - headerHeight;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });

                // Close mobile menu if open
                if (DK.state.isMobileMenuOpen) {
                    DK.closeMobileMenu();
                }
            });
        });
    };

    // === Mobile Menu ===
    DK.setupMobileMenu = function () {
        const hamburger = document.querySelector('.hamburger');
        const mobileMenu = document.querySelector('.mobile-menu');
        const mobileMenuOverlay = document.querySelector('.mobile-menu__overlay');
        const mobileMenuClose = document.querySelector('.mobile-menu__close');
        const menuNav = mobileMenu.querySelector('.mobile-menu__nav');

        if (!hamburger || !mobileMenu || !mobileMenuOverlay || !mobileMenuClose || !menuNav) return;

        // --- МЕНЮ ---

        // Открытие
        DK.openMobileMenu = function () {
            mobileMenu.classList.add('active');
            mobileMenuOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
            DK.state.isMobileMenuOpen = true;
        };

        // Закрытие
        DK.closeMobileMenu = function () {
            mobileMenu.classList.remove('active');
            mobileMenuOverlay.classList.remove('active');
            document.body.style.overflow = '';
            DK.state.isMobileMenuOpen = false;
            // Закрыть все раскрытые подменю
            menuNav.querySelectorAll('.menu-open').forEach(li => li.classList.remove('menu-open'));
        };

        hamburger.addEventListener('click', DK.openMobileMenu);
        mobileMenuClose.addEventListener('click', DK.closeMobileMenu);
        mobileMenuOverlay.addEventListener('click', DK.closeMobileMenu);

        // При клике по ссылке — закрыть меню (если это leaf/pure <a>)
        menuNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function (e) {
                // Если без submenu или submenu не вложено, закрыть меню
                const parentLi = link.parentElement;
                const hasChildren = parentLi.classList.contains('menu-item-has-children');
                if (!hasChildren) {
                    DK.closeMobileMenu();
                }
            });
        });

        // --- АККОРДЕОН ---

        // Реализация многоуровнего аккордеона через delegated event
        menuNav.querySelectorAll('li.menu-item-has-children > a').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const parentLi = link.parentElement;
                const submenu = parentLi.querySelector('.sub-menu');
                const isOpen = parentLi.classList.contains('menu-open');

                // закрыть все меню того же уровня, кроме этого
                Array.from(parentLi.parentElement.children).forEach(sibling => {
                    if (sibling !== parentLi) sibling.classList.remove('menu-open');
                });

                // toggle для данного пункта
                if (isOpen) {
                    parentLi.classList.remove('menu-open');
                    if (submenu) submenu.style.display = 'none';
                } else {
                    parentLi.classList.add('menu-open');
                    if (submenu) submenu.style.display = 'flex';
                }
            });
        });

        // Корректная очистка видимых submenu при закрытии меню
        DK.closeMobileMenu();
    };

    // === Dropdown Menu ===
    DK.setupDropdownMenu = function () {
        let hideTimeout;

        document.querySelectorAll('.dropdown-toggle, .dropdown-toggle-btn').forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const dropdownMenu = toggle.nextElementSibling || toggle.parentElement.querySelector('.dropdown-menu');
                if (dropdownMenu) {
                    const isActive = dropdownMenu.classList.contains('active');
                    dropdownMenu.classList.toggle('active');

                    // Обновляем aria-expanded в ссылке и кнопке
                    if (toggle.tagName.toLowerCase() === 'button') {
                        toggle.setAttribute('aria-expanded', !isActive);
                        const anchor = toggle.parentElement.querySelector('a.dropdown-toggle');
                        if (anchor) anchor.setAttribute('aria-expanded', !isActive);
                    } else {
                        toggle.setAttribute('aria-expanded', !isActive);
                        const btn = toggle.parentElement.querySelector('.dropdown-toggle-btn');
                        if (btn) btn.setAttribute('aria-expanded', !isActive);
                    }
                }
            });

            toggle.addEventListener('mouseenter', function() {
                clearTimeout(hideTimeout);
                const dropdownMenu = toggle.nextElementSibling || toggle.parentElement.querySelector('.dropdown-menu');
                if (dropdownMenu) {
                    dropdownMenu.classList.add('active');
                    toggle.setAttribute('aria-expanded', 'true');
                }
            });

            toggle.addEventListener('mouseleave', function() {
                const dropdownMenu = toggle.nextElementSibling || toggle.parentElement.querySelector('.dropdown-menu');
                hideTimeout = setTimeout(() => {
                    if (dropdownMenu) {
                        dropdownMenu.classList.remove('active');
                        toggle.setAttribute('aria-expanded', 'false');
                    }
                }, 220);
            });
        });

        // Закрытие всех раскрытых подменю по клику вне меню
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.nav-dropdown')) {
                document.querySelectorAll('.dropdown-menu.active').forEach(menu => {
                    menu.classList.remove('active');
                });
                document.querySelectorAll('.dropdown-toggle, .dropdown-toggle-btn').forEach(toggle => {
                    toggle.setAttribute('aria-expanded', 'false');
                });
            }
        });
    };


    // === Modal ===
    DK.setupModal = function () {
        const modal = document.getElementById('orderModal');
        if (!modal) return;

        const modalOverlay = modal.querySelector('.modal__overlay');
        const modalClose = modal.querySelector('.modal__close');

        DK.openModal = function () {
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        };

        DK.closeModal = function () {
            modal.classList.remove('active');
            document.body.style.overflow = '';
        };

        // Открытие по клику на CTA
        document.querySelectorAll('#dk-order-btn, .cta-button, .btn--primary:not(.faq-item__question)').forEach(btn => {
            const inProductCard = btn.closest('.product-card');
            const inConsultationForm = btn.closest('.consultation__form');
            if (!inProductCard && !inConsultationForm) {
                btn.addEventListener('click', DK.openModal);
            }
        });

        // Закрытие
        modalOverlay?.addEventListener('click', DK.closeModal);
        modalClose?.addEventListener('click', DK.closeModal);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('active')) {
                DK.closeModal();
            }
        });
    };

    // === FAQ Toggle ===
    DK.setupFAQ = function () {
        const faqItems = document.querySelectorAll('.faq-item');
        if (!faqItems.length) return;

        faqItems.forEach(item => {
            const question = item.querySelector('.faq-item__question');
            if (!question) return;

            question.addEventListener('click', () => {
                const isActive = question.classList.contains('active');

                // Закрываем все
                faqItems.forEach(i => {
                    i.querySelector('.faq-item__question')?.classList.remove('active');
                    i.querySelector('.faq-item__answer')?.classList.remove('active');
                });

                // Открываем текущий (если был закрыт)
                if (!isActive) {
                    question.classList.add('active');
                    item.querySelector('.faq-item__answer')?.classList.add('active');
                }
            });
        });
    };

    // === Product Filters & Data ===
    DK.productsData = window.dkThemeData?.products || {
        qualification: [
            {
                title: 'Охрана труда (40 часов)',
                items: ['Для руководителей и специалистов', 'Дистанционное обучение', 'Удостоверение установленного образца', 'Консультации преподавателей'],
                price: 'от 3 500 ₽'
            },
            {
                title: 'Пожарная безопасность',
                items: ['Пожарно-технический минимум', 'Для ответственных лиц', 'Практические занятия', 'Сертификат МЧС'],
                price: 'от 2 800 ₽'
            },
            {
                title: 'Первая помощь',
                items: ['Оказание первой помощи', 'Практические навыки', 'Для всех категорий работников', 'Удостоверение'],
                price: 'от 1 500 ₽'
            }
        ],
        retraining: [
            {
                title: 'Работы на высоте',
                items: ['1, 2, 3 группы безопасности', 'Теория и практика', 'Современное оборудование', 'Удостоверение Ростехнадзора'],
                price: 'от 4 500 ₽'
            },
            {
                title: 'Электробезопасность',
                items: ['2-5 группа допуска', 'До и выше 1000 В', 'Для электротехнического персонала', 'Удостоверение Ростехнадзора'],
                price: 'от 3 200 ₽'
            },
            {
                title: 'Экологическая безопасность',
                items: ['Обращение с отходами', 'Для руководителей и специалистов', 'Соответствие законодательству', 'Сертификат Росприроднадзора'],
                price: 'от 5 000 ₽'
            }
        ]
    };

    DK.setupProductFilters = function () {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const productsGrid = document.querySelector('.products__grid');
        if (!productsGrid || !filterButtons.length) return;

        // Init: active = 'all'
        DK.state.activeFilter = 'all';
        filterButtons.forEach(btn => {
            if (btn.dataset.filter === 'all') {
                btn.classList.add('active');
            }
        });

        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                filterButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const filter = btn.dataset.filter || 'all';
                DK.state.activeFilter = filter;
                DK.renderProducts();
            });
        });

        DK.renderProducts();
    };

    DK.renderProducts = function () {
        const productsGrid = document.querySelector('.products__grid');
        if (!productsGrid) return;

        productsGrid.style.opacity = '0';

        setTimeout(() => {
            let products = [];
            switch (DK.state.activeFilter) {
                case 'qualification':
                    products = DK.productsData.qualification || [];
                    break;
                case 'retraining':
                    products = DK.productsData.retraining || [];
                    break;
                default:
                    products = [
                        ...(DK.productsData.qualification || []),
                        ...(DK.productsData.retraining || [])
                    ];
            }

            productsGrid.innerHTML = products.map(product => `
                <div class="product-card">
                    <h3 class="product-card__title">${product.title}</h3>
                    <ul class="product-card__list">
                        ${product.items.map(item => `<li>${item}</li>`).join('')}
                    </ul>
                    <div class="product-card__price">${product.price}</div>
                    <button class="btn btn--primary cta-button" style="width: 100%; height: 56px;">
                        Отправить заявку
                    </button>
                </div>
            `).join('');

            // Повторно инициализируем модал для новых кнопок
            DK.setupModal();

            productsGrid.style.opacity = '1';
        }, 300);
    };

    // === Form Handlers ===
    DK.setupFormHandlers = function () {
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', DK.handleFormSubmit);
        });

        // Phone mask
        document.querySelectorAll('input[type="tel"]').forEach(input => {
            input.addEventListener('input', DK.handlePhoneInput);
        });
    };

    DK.handlePhoneInput = function (e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 0) {
            if (value[0] === '7' || value[0] === '8') {
                value = '7' + value.substring(1);
            } else if (value.length >= 10) {
                value = '7' + value;
            }

            let formatted = '+7';
            if (value.length > 1) formatted += ' (' + value.substring(1, 4);
            if (value.length >= 5) formatted += ') ' + value.substring(4, 7);
            if (value.length >= 8) formatted += '-' + value.substring(7, 9);
            if (value.length >= 10) formatted += '-' + value.substring(9, 11);

            e.target.value = formatted;
        }
    };

    DK.handleFormSubmit = function (e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        // Store in state (for dev/debug)
        DK.state.forms[Date.now()] = data;

        // Reset + close modal
        form.reset();
        const modal = form.closest('.modal');
        if (modal) DK.closeModal();

        // Success
        alert('✅ Спасибо! Ваша заявка принята. Мы свяжемся с вами в ближайшее время.');
    };

    // === Animations (fade-in) ===
    DK.setupAnimations = function () {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('section').forEach(section => {
            observer.observe(section);
        });
    };

    // // === Partners Carousel ===
    // DK.setupPartnersCarousel = function () {
    //     const carouselTrack = document.querySelector('.partners-carousel__track');
    //     const prevBtn = document.querySelector('.carousel-arrow--prev');
    //     const nextBtn = document.querySelector('.carousel-arrow--next');
    //     if (!carouselTrack || !prevBtn || !nextBtn) return;

    //     const cards = carouselTrack.querySelectorAll('.partner-logo-card');
    //     let currentIndex = 0;

    //     const getCardsPerView = () => {
    //         if (window.innerWidth > 1023) return 4;
    //         if (window.innerWidth > 767) return 3;
    //         return 2;
    //     };

    //     const updateCarousel = () => {
    //         const cardWidth = 200;
    //         const gap = 24;
    //         const offset = -(currentIndex * (cardWidth + gap));
    //         carouselTrack.style.transform = `translateX(${offset}px)`;

    //         const cardsPerView = getCardsPerView();
    //         const maxIndex = Math.max(0, cards.length - cardsPerView);

    //         prevBtn.disabled = currentIndex <= 0;
    //         nextBtn.disabled = currentIndex >= maxIndex;

    //         prevBtn.style.opacity = currentIndex <= 0 ? '0.3' : '1';
    //         prevBtn.style.cursor = currentIndex <= 0 ? 'not-allowed' : 'pointer';
    //         nextBtn.style.opacity = currentIndex >= maxIndex ? '0.3' : '1';
    //         nextBtn.style.cursor = currentIndex >= maxIndex ? 'not-allowed' : 'pointer';
    //     };

    //     prevBtn.addEventListener('click', () => {
    //         if (currentIndex > 0) {
    //             currentIndex--;
    //             updateCarousel();
    //         }
    //     });

    //     nextBtn.addEventListener('click', () => {
    //         const maxIndex = Math.max(0, cards.length - getCardsPerView());
    //         if (currentIndex < maxIndex) {
    //             currentIndex++;
    //             updateCarousel();
    //         }
    //     });

    //     // Touch/swipe
    //     let startX = 0;
    //     let isDragging = false;

    //     carouselTrack.addEventListener('touchstart', e => {
    //         startX = e.touches[0].clientX;
    //         isDragging = true;
    //     });

    //     carouselTrack.addEventListener('touchmove', e => {
    //         if (!isDragging) return;
    //         e.preventDefault();
    //     });

    //     carouselTrack.addEventListener('touchend', e => {
    //         if (!isDragging) return;
    //         isDragging = false;

    //         const endX = e.changedTouches[0].clientX;
    //         const diff = startX - endX;

    //         if (Math.abs(diff) > 50) {
    //             const maxIndex = Math.max(0, cards.length - getCardsPerView());
    //             if (diff > 0 && currentIndex < maxIndex) {
    //                 currentIndex++;
    //                 updateCarousel();
    //             } else if (diff < 0 && currentIndex > 0) {
    //                 currentIndex--;
    //                 updateCarousel();
    //             }
    //         }
    //     });

    //     // Resize
    //     let resizeTimer;
    //     window.addEventListener('resize', () => {
    //         clearTimeout(resizeTimer);
    //         resizeTimer = setTimeout(() => {
    //             currentIndex = 0;
    //             carouselTrack.style.transition = 'none';
    //             carouselTrack.style.transform = 'translateX(0)';
    //             setTimeout(() => {
    //                 carouselTrack.style.transition = '';
    //                 updateCarousel();
    //             }, 50);
    //         }, 250);
    //     });

    //     updateCarousel();
    // };

DK.setupPartnersCarousel = function () {
  const carouselTrack = document.querySelector('.partners-carousel__track');
  const prevBtn = document.querySelector('.carousel-arrow--prev');
  const nextBtn = document.querySelector('.carousel-arrow--next');
  if (!carouselTrack || !prevBtn || !nextBtn) return;

  const cards = Array.from(carouselTrack.children);
  const cardWidth = 200;
  const gap = 24;

  // Клонируем элементы для бесконечной карусели
  const cardsPerView = () => {
    if (window.innerWidth > 1023) return 4;
    if (window.innerWidth > 767) return 3;
    return 2;
  };

  let perView = cardsPerView();

  // Очистка и подготовка
  carouselTrack.innerHTML = '';

  // Клонирование для бесконечного цикла
  const prependClones = cards.slice(-perView).map(card => card.cloneNode(true));
  const appendClones = cards.slice(0, perView).map(card => card.cloneNode(true));

  prependClones.forEach(clone => carouselTrack.appendChild(clone));
  cards.forEach(card => carouselTrack.appendChild(card));
  appendClones.forEach(clone => carouselTrack.appendChild(clone));

  // Текущий индекс с учётом сдвига на клоны в начале
  let currentIndex = perView;

  const updateTranslate = () => {
    const offset = -(currentIndex * (cardWidth + gap));
    carouselTrack.style.transform = `translateX(${offset}px)`;
  };

  let isTransitioning = false;

  const setTransition = (state) => {
    carouselTrack.style.transition = state ? 'transform 0.4s ease' : 'none';
  };

  const resetPositionIfNeeded = () => {
    if (currentIndex >= cards.length + perView) {
      setTransition(false);
      currentIndex = perView;
      updateTranslate();
    } else if (currentIndex < perView) {
      setTransition(false);
      currentIndex = cards.length + perView - 1;
      updateTranslate();
    }
  };

  const moveNext = () => {
    if (isTransitioning) return;
    isTransitioning = true;

    setTransition(true);
    currentIndex++;
    updateTranslate();

    setTimeout(() => {
      resetPositionIfNeeded();
      isTransitioning = false;
    }, 400);
  };

  const movePrev = () => {
    if (isTransitioning) return;
    isTransitioning = true;

    setTransition(true);
    currentIndex--;
    updateTranslate();

    setTimeout(() => {
      resetPositionIfNeeded();
      isTransitioning = false;
    }, 400);
  };

  prevBtn.addEventListener('click', movePrev);
  nextBtn.addEventListener('click', moveNext);

  // Ресайз с учётом количества отображаемых карточек
  window.addEventListener('resize', () => {
    setTransition(false);
    perView = cardsPerView();
    currentIndex = perView;
    updateTranslate();
  });

  // Инициализация начального состояния
  updateTranslate();
};


    // === Button Hover Effects ===
    DK.addButtonHoverEffects = function () {
        document.querySelectorAll(
            '.btn, button:not(.faq-item__question):not(.hamburger):not(.header-top__right button)'
        ).forEach(btn => {
            if (!btn.classList.contains('btn')) {
                btn.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
            }
        });
    };

    // === Запуск после DOMContentLoaded ===
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', DK.init);
    } else {
        DK.init();
    }

    // === Экспорт в глобальную область (для отладки) ===
    window.DK = DK;

})(window, document);