/* ################### page-service-detail.php ################### */
    // Slogan Animation
    if(document.querySelector('.text-field .slogan-wrapper .inner')) {
        document.querySelector('.text-field .inner').addEventListener('mousemove', function (e) {
            const rect = e.currentTarget.getBoundingClientRect();
            document.querySelector('.text-field .inner .mask').style.backgroundPosition = (e.clientX - rect.left - document.querySelector('.text-field .inner').offsetHeight) + "px " + (e.clientY - rect.top - document.querySelector('.text-field .inner').offsetHeight) + "px";
        });
    }

    // Faq Accordion
    let faqAccordion = document.querySelectorAll('.faq-accordion');
    if(faqAccordion.length) {
        const faqSlideDown = elem => { document.fonts.ready.then(() => { elem.style.height = `${elem.scrollHeight}px`; }); }
        const faqSlideUp = elem => { elem.style.height = `0px`; }

        faqAccordion.forEach(element => {
            element.querySelector('.visible-field').addEventListener('click', () => {
                if (!element.classList.contains('is-active')) {
                    element.classList.add('is-active')
                    if(element.querySelector('.hidden-field')) faqSlideDown(element.querySelector('.hidden-field'));
    
                    faqAccordion.forEach(item => { if(item != element) { item.classList.remove('is-active'); if(item.querySelector('.hidden-field')) faqSlideUp(item.querySelector('.hidden-field')); } });
                }
                else {
                    element.classList.remove('is-active')
                    if(element.querySelector('.hidden-field')) faqSlideUp(element.querySelector('.hidden-field'));
                }
            });
    
            if(element.classList.contains('is-active')) faqSlideDown(element.querySelector('.hidden-field'));
        });
    }

    // Process Animation
    if(window.innerWidth > mobileLimit && document.querySelector('.process-field')) {
        let processTL = gsap.timeline({
            scrollTrigger: {
                trigger: '.process-field',
                start: 'top top',
                end: 'top+=400% top',
                scrub: 1.5,
                pin: true,
                snap: [0, 0.33, 0.66, 1],
            }
        });
    
        processTL.to('.process-field .inner .shape-wrapper .lines-field .line:nth-child(2)', { scaleY: 1, duration: 1, ease: 'none' }, 'tostep2')
        processTL.to('.process-field .inner .shape-wrapper .dots-field .dot:nth-child(2)', { backgroundColor: '#fabf37', duration: 1, ease: 'none' }, 'tostep2')
        processTL.to('.process-field .inner .shape-wrapper .images-field img:nth-child(1)', { scale: 1.5, opacity: 0, duration: 1, ease: 'none' }, 'tostep2')
        processTL.to('.process-field .inner .shape-wrapper .images-field img:nth-child(2)', { scale: 1, opacity: 1, duration: 1, ease: 'none' }, 'tostep2')
        processTL.to('.process-field .inner .shape-wrapper .text-field .numbers .item', { yPercent: -100, duration: 1, ease: 'none' }, 'tostep2')
        processTL.to('.process-field .inner .text-wrapper .item:nth-child(1)', { yPercent: -150, opacity: 0, duration: 1, ease: 'none' }, 'tostep2')
        processTL.to('.process-field .inner .text-wrapper .item:nth-child(2)', { yPercent: -100, delay: 0.33, opacity: 1, duration: 1, ease: 'none' }, 'tostep2')
    
        processTL.to('.process-field .inner .shape-wrapper .lines-field .line:nth-child(3)', { scaleX: 1, duration: 1, ease: 'none' }, 'tostep3')
        processTL.to('.process-field .inner .shape-wrapper .dots-field .dot:nth-child(3)', { backgroundColor: '#fabf37', duration: 1, ease: 'none' }, 'tostep3')
        processTL.to('.process-field .inner .shape-wrapper .images-field img:nth-child(2)', { scale: 1.5, opacity: 0, duration: 1, ease: 'none', }, 'tostep3')
        processTL.to('.process-field .inner .shape-wrapper .images-field img:nth-child(3)', { scale: 1, opacity: 1, duration: 1, ease: 'none' }, 'tostep3')
        processTL.to('.process-field .inner .shape-wrapper .text-field .numbers .item', { yPercent: -200, duration: 1, ease: 'none' }, 'tostep3')
        processTL.to('.process-field .inner .text-wrapper .item:nth-child(2)', { yPercent: -150, opacity: 0, duration: 1, ease: 'none' }, 'tostep3')
        processTL.to('.process-field .inner .text-wrapper .item:nth-child(3)', { yPercent: -100, delay: 0.33, opacity: 1, duration: 1, ease: 'none' }, 'tostep3')
    
        processTL.to('.process-field .inner .shape-wrapper .lines-field .line:nth-child(4)', { scaleY: 1, duration: 1, ease: 'none' }, 'tostep4')
        processTL.to('.process-field .inner .shape-wrapper .dots-field .dot:nth-child(4)', { backgroundColor: '#fabf37', duration: 1, ease: 'none' }, 'tostep4')
        processTL.to('.process-field .inner .shape-wrapper .images-field img:nth-child(3)', { scale: 1.5, opacity: 0, duration: 1, ease: 'none' }, 'tostep4')
        processTL.to('.process-field .inner .shape-wrapper .images-field img:nth-child(4)', { scale: 1, opacity: 1, duration: 1, ease: 'none' }, 'tostep4')
        processTL.to('.process-field .inner .shape-wrapper .text-field .numbers .item', { yPercent: -300, duration: 1, ease: 'none' }, 'tostep4')
        processTL.to('.process-field .inner .text-wrapper .item:nth-child(3)', { yPercent: -150, opacity: 0, duration: 1, ease: 'none' }, 'tostep4')
        processTL.to('.process-field .inner .text-wrapper .item:nth-child(4)', { yPercent: -100, delay: 0.33, opacity: 1, duration: 1, ease: 'none' }, 'tostep4')
    }
/* ################### page-service-detail.php ################### */

/* ################### page-projects.php ################### */
    // Slogan Animation
    if(document.querySelector('.slogan-field .slogan-wrapper .inner')) {
        document.querySelector('.slogan-field .inner').addEventListener('mousemove', function (e) {
            const rect = e.currentTarget.getBoundingClientRect();
            document.querySelector('.slogan-field .inner .mask').style.backgroundPosition = (e.clientX - rect.left - document.querySelector('.slogan-field .inner').offsetHeight) + "px " + (e.clientY - rect.top - document.querySelector('.slogan-field .inner').offsetHeight) + "px";
        });
    }

    // Filter Carousel
    if(document.querySelector('.filter-carousel'))
    new Swiper('.filter-carousel', {
        speed: 750,
        slidesPerView: 'auto',
        spaceBetween: 20,
        resistance: true,
        resistanceRatio: 0,
        watchSlidesProgress: true,
    });
/* ################### page-projects.php ################### */

/* ################### page-project-detail.php ################### */
    // Related Projects Carousel
    if(document.querySelector('.related-projects-carousel')) {
        let relatedProjectsCarouselParams = { 
            modules: [A, N],
            speed: 1000,
            slidesPerView: 2,
            resistance: true,
            resistanceRatio: 0,
            watchSlidesProgress: true,
            spaceBetween: 45,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            navigation: {
                prevEl: '.related-projects-prev',
                nextEl: '.related-projects-next',
            },
            breakpoints: {
                0: { slidesPerView: 1 },
                769: { slidesPerView: 2, }
            }
        }
        new Swiper('.related-projects-carousel', relatedProjectsCarouselParams);
    }

    if(document.querySelector('.project-image-carousel')) {
        let projectImageCarouselParams = { 
            modules: [A, Px],
            speed: 1000,
            slidesPerView: 1,
            resistance: true,
            resistanceRatio: 0,
            watchSlidesProgress: true,
            parallax: true,
            allowTouchMove: false,
        }
        new Swiper('.project-image-carousel', projectImageCarouselParams);
    }

    if(document.querySelector('.project-thumbs-carousel')) {
        let projectThumbsCarouselParams = {
            speed: 1000,
            slidesPerView: 5,
            resistance: true,
            resistanceRatio: 0,
            centeredSlides: true,
            watchSlidesProgress: true,
            slideToClickedSlide: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            breakpoints: {
                0: { slidesPerView: 3 },
                600: { slidesPerView: 5, }
            },
            on: {
                slideChange: function() {
                    let projectImageCarousel = document.querySelector('.project-image-carousel').swiper;
                    let activeIndex = this.activeIndex;
                    projectImageCarousel.slideTo(activeIndex);
                }
            }
        }
        new Swiper('.project-thumbs-carousel', projectThumbsCarouselParams);
    }

    // Trigger Swiper on Scroll
    window.addEventListener('load', function () {
        let carousels = document.querySelectorAll('.swiper-autoplay-on-viewport');
        if(carousels.length) {
            carousels.forEach(carousel => {
                carousel.swiper.autoplay.pause();
                ScrollTrigger.create({
                    trigger: carousel,
                    start: 'top center',
                    end: 'bottom center',
                    onEnter: () => carousel.swiper.autoplay.resume(),
                    onEnterBack: () => carousel.swiper.autoplay.resume(),
                    onLeave: () => carousel.swiper.autoplay.pause(),
                    onLeaveBack: () => carousel.swiper.autoplay.pause(),
                });
            });
        }
    })
/* ################### page-project-detail.php ################### */

/* ################### page-products.php ################### */
    // Category Accordion
    let tableAccordions = document.querySelectorAll('.category-accordion');
    if(tableAccordions.length) {
        const categorySlideDown = elem => { document.fonts.ready.then(() => { elem.style.height = `${elem.scrollHeight}px`; }); }
        const categorySlideUp = elem => { elem.style.height = `0px`; }
        tableAccordions.forEach(element => {
            element.querySelector('.visible-field').addEventListener('click', () => {
                if (!element.classList.contains('is-active')) {
                    element.classList.add('is-active')
                    if(element.querySelector('.hidden-field')) categorySlideDown(element.querySelector('.hidden-field'));

                    tableAccordions.forEach(item => { if(item != element) { item.classList.remove('is-active'); if(item.querySelector('.hidden-field')) categorySlideUp(item.querySelector('.hidden-field')); } });
                }
                else {
                    element.classList.remove('is-active')
                    if(element.querySelector('.hidden-field')) categorySlideUp(element.querySelector('.hidden-field'));
                }
            });

            if(element.classList.contains('is-active')) categorySlideDown(element.querySelector('.hidden-field'));
        });
    }

    if(window.innerWidth < 1025 && tableAccordions.length) {
        tableAccordions.forEach(element => { element.classList.remove('is-active') });
        document.querySelector('.category-trigger').addEventListener('click', () => { document.querySelector('.category-trigger').classList.toggle('is-active'); }, false);  
    } 
/* ################### page-products.php ################### */

/* ################### page-product-detail.php ################### */
    // Hero Carousel
    if(document.querySelector('.products-hero-field')) {
        let heroCarouselParams = { 
            modules: [N, Px, A],
            speed: 1000,
            slidesPerView: 1,
            parallax: true,
            resistance: true,
            resistanceRatio: 0,
            navigation: {
                prevEl: '.hero-prev',
                nextEl: '.hero-next',
            },
            autoplay: {
                delay: 10000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            on: {
                slideChange: function() {
                    let heroThumbs = document.querySelectorAll('.hero-tools .hero-thumbs .item');
                    heroThumbs.forEach((item, index) => {
                        index == this.realIndex ? item.classList.add('is-active') : item.classList.remove('is-active');
                    });
                },
            }
        }
        let heroCarousel = new Swiper('.hero-carousel', heroCarouselParams);
    
        // Hero Thumbs Click Event
        let heroThumbs = document.querySelectorAll('.hero-tools .hero-thumbs .item');
        heroThumbs.forEach((item, index) => { item.addEventListener('click', () => { heroCarousel.slideTo(index); }); });
    
        // Hero Scroll Click Event
        document.querySelector('.products-hero-field .hero-scroll').addEventListener('click', () => { 
            gsap.to(window, { duration: 0.75, ease: 'expo.out', scrollTo: { y: document.querySelector('.products-hero-field').nextElementSibling } });
        });

         // Dot Hover Animation
        let heroDots = document.querySelectorAll('.products-hero-field .dots .dot');
        if(heroDots.length) {
            heroDots.forEach(dot => { 
                let dotTL = gsap.timeline({ paused: true });
                dotTL.to(dot.querySelector('.point'), { ease: 'none', duration: 0.3, scale: 1.25 });
                dotTL.to(dot.querySelector('.line'), { ease: 'none', duration: 0.3, scaleY: 1 });
                dotTL.to(dot.querySelector('.sub-line'), { ease: 'none', duration: 0.3, scaleX: 1 });
                dotTL.to(dot.querySelector('.text'), { ease: 'none', duration: 0.3, opacity: 1, y: 0 });
    
                dot.addEventListener('mouseenter', () => { dotTL.play(); });
                dot.addEventListener('mouseleave', () => { dotTL.reverse(); });
            });
        }
    }

    // Related Product Carousel
    if(document.querySelector('.related-products-carousel')) {
        let relatedProductsCarouselParams = { 
            modules: [A, N],
            speed: 1000,
            slidesPerView: 3.25,
            resistance: true,
            resistanceRatio: 0,
            watchSlidesProgress: true,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            navigation: {
                prevEl: '.related-products-prev',
                nextEl: '.related-products-next',
            },
            breakpoints: {
                0: { slidesPerView: 1 },
                481: { slidesPerView: 1.75, },
                850: { slidesPerView: 2.75, },
                1025: { slidesPerView: 3.25, },
            }
        }
        new Swiper('.related-products-carousel', relatedProductsCarouselParams);
    }

    if(document.querySelector('.product-image-carousel')) {
        let productImageCarouselParams = { 
            modules: [A, Px],
            speed: 1000,
            slidesPerView: 1,
            resistance: true,
            resistanceRatio: 0,
            watchSlidesProgress: true,
            parallax: true,
            allowTouchMove: false,
            on: {
                slideChange: function() {
                    if(window.innerWidth < 769) {
                        let productThumbsCarousel = document.querySelector('.product-thumbs-carousel').swiper;
                        let activeIndex = this.activeIndex;
                        productThumbsCarousel.slideTo(activeIndex);
                    }
                }
            },
            breakpoints: {
                0: { allowTouchMove: true },
                769: { allowTouchMove: false },
            }
        }
        new Swiper('.product-image-carousel', productImageCarouselParams);
    }

    if(document.querySelector('.product-thumbs-carousel')) {
        let productThumbsCarouselParams = {
            speed: 1000,
            slidesPerView: 5,
            resistance: true,
            resistanceRatio: 0,
            centeredSlides: true,
            watchSlidesProgress: true,
            slideToClickedSlide: true,
            direction: 'vertical',
            longSwipes: false,
            shortSwipes: false,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            breakpoints: {
                0: { slidesPerView: 3, direction: 'horizontal', },
                600: { slidesPerView: 5, direction: 'horizontal', },
                1281: { direction: 'vertical', }
            },
            on: {
                slideChange: function() {
                    let productImageCarousel = document.querySelector('.product-image-carousel').swiper;
                    let activeIndex = this.activeIndex;
                    productImageCarousel.slideTo(activeIndex);
                }
            }
        }
        new Swiper('.product-thumbs-carousel', productThumbsCarouselParams);
    }

    // Experience Carousel
    if(document.querySelector('.experience-carousel')) {
        let experienceCarouselParams;
        if(window.innerWidth > 768)
        experienceCarouselParams = {
            modules: [EC],
            speed: 1000,
            slidesPerView:1,
            resistance: true,
            resistanceRatio: 0,
            watchSlidesProgress: true,
            spaceBetween: 30,
            allowTouchMove: false,
            autoHeight: true,
            effect: 'creative',
            creativeEffect: {
                prev: {
                    opacity: 0,
                    scale: 0.75,
                    translate: [0, '-66%', 0],
                },
                next: {
                    opacity: 0,
                    scale: 0.75,
                    translate: [0, '66%', 0],
                },
            },
        }
        else 
        experienceCarouselParams = {
            speed: 1000,
            slidesPerView:1,
            resistance: true,
            resistanceRatio: 0,
            watchSlidesProgress: true,
            spaceBetween: 30,
            allowTouchMove: false,
            autoHeight: true,
        }
        new Swiper('.experience-carousel', experienceCarouselParams);

        let experienceThumbs = document.querySelectorAll('.experience-field .thumbs-wrapper .list .box');
        experienceThumbs.forEach((item, index) => { 
            item.addEventListener('click', () => { 
                experienceThumbs.forEach(item => { item.classList.remove('is-active'); });
                item.classList.add('is-active');
                document.querySelector('.experience-field .experience-carousel').swiper.slideTo(index); 
            }); 
        });
    }

    // Steps Animation
    if(document.querySelector('.steps-field')) {
        let sections = document.querySelectorAll('section[data-id]');
        function stepChange(index) {
            let steps = document.querySelectorAll('.steps-field .steps .item');
            steps.forEach(step => { step.classList.remove('is-active', 'is-passed'); });
            document.querySelector('.steps-field .steps .item[data-id="'+index+'"]').classList.add('is-active');
            for(let i = index - 1; i >= 1; i--) { document.querySelector('.steps-field .steps .item[data-id="'+i+'"]').classList.add('is-passed'); }
    
            let activeStep = document.querySelector('.steps-field .steps .item[data-id="'+index+'"]');
            gsap.to('.steps-field .line .dot', { y: activeStep.offsetTop })
            gsap.to('.steps-field .line .fill', { height: activeStep.offsetTop })
        }
    
        sections.forEach(section => {
            gsap.to(section, {
                scrollTrigger: {
                    trigger: section,
                    start: 'top center',
                    end: 'bottom center',
                    scrub: true,
                    onEnter: () => { stepChange(section.dataset.id) },
                    onEnterBack: () => { stepChange(section.dataset.id) },
                },
            })
        });
    
        let stepsFieldItems = document.querySelectorAll('.steps-field .steps .item');
        stepsFieldItems.forEach(item => {
            item.addEventListener('click', () => {
                let index = item.dataset.id;
                gsap.to(window, { duration: 1, scrollTo: { y: document.querySelector('section[data-id="'+index+'"]'), offsetY: 100 } });
            });
        });
    }
/* ################### page-product-detail.php ################### */

/* ################### page-news-detail.php ################### */
    let copyLink = document.querySelector('.copy-link');
    if(copyLink) {
        let copyTO;
        copyLink.addEventListener('click', () => {
            let link = window.location.href;
            navigator.clipboard.writeText(link);
            copyLink.classList.add('is-copied');
            
            clearTimeout(copyTO)
            copyTO = setTimeout(() => {
                copyLink.classList.remove('is-copied');
            }, 1500);
        });
    }

    let printPage = document.querySelector('.print-page')
    if(printPage) {
        printPage.addEventListener('click', () => {
            /* window.print(); */
            printJS('print-wrapper', 'html')
        });
    }

    if(document.querySelector('.news-detail-field')) {
        let allContentElements = document.querySelectorAll('.content-wrapper .text-editor *');
        let allOtherElements = document.querySelectorAll('.prolog-wrapper .text-editor *');
        allContentElements.forEach(el => {
            let style =  window.getComputedStyle(el, null).getPropertyValue('font-size');
            let fontSize = parseFloat(style); 
            el.dataset.fontSize = fontSize;
        });
        allOtherElements.forEach(el => {
            let style =  window.getComputedStyle(el, null).getPropertyValue('font-size');
            let fontSize = parseFloat(style); 
            el.dataset.fontSize = fontSize;
        });
    
        let fontSizeCounter = 0;
        let increaseFontSize = document.querySelector('.increase-font-size');
        let decreaseFontSize = document.querySelector('.decrease-font-size');
    
        increaseFontSize.addEventListener('click', () => {
            if(fontSizeCounter < 3) {
                fontSizeCounter++;
                allContentElements.forEach(el => {
                    let style =  window.getComputedStyle(el, null).getPropertyValue('font-size');
                    let fontSize = parseFloat(style); 
                    fontSize += 2;
                    el.style.fontSize = fontSize + 'px';
                });
                allOtherElements.forEach(el => {
                    let style =  window.getComputedStyle(el, null).getPropertyValue('font-size');
                    let fontSize = parseFloat(style); 
                    fontSize += 2;
                    el.style.fontSize = fontSize + 'px';
                });
            }
        }, false);
    
        decreaseFontSize.addEventListener('click', () => {
            if(fontSizeCounter > 0) {
                fontSizeCounter--;
                allContentElements.forEach(el => {
                    let style =  window.getComputedStyle(el, null).getPropertyValue('font-size');
                    let fontSize = parseFloat(style); 
                    fontSize -= 2;
                    el.style.fontSize = fontSize + 'px';
                });
                allOtherElements.forEach(el => {
                    let style =  window.getComputedStyle(el, null).getPropertyValue('font-size');
                    let fontSize = parseFloat(style); 
                    fontSize -= 2;
                    el.style.fontSize = fontSize + 'px';
                });
            }
        }, false);
    }
/* ################### page-news-detail.php ################### */

/* ################### page-about.php ################### */
    if(document.querySelector('.text-field .slogan-wrapper .slogan')) {
        document.querySelector('.text-field .slogan-wrapper').addEventListener('mousemove', function (e) {
            const rect = e.currentTarget.getBoundingClientRect();
            document.querySelector('.text-field .slogan-wrapper .mask').style.backgroundPosition = (e.clientX - rect.left - document.querySelector('.text-field .slogan-wrapper').offsetHeight) + "px " + (e.clientY - rect.top - document.querySelector('.text-field .slogan-wrapper').offsetHeight) + "px";
        });
    }

    // About Logo Carousel
    if(document.querySelector('.logo-carousel')) {
        let logoCarouselParams = { 
            modules: [A],
            speed: 1000,
            slidesPerView: 5,
            resistance: true,
            resistanceRatio: 0,
            watchSlidesProgress: true,
            loop: true,
            autoplay: {
                delay: 7500,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            breakpoints: {
                0: { slidesPerView: 2, spaceBetween: 30 },
                640: { slidesPerView: 3, spaceBetween: 30 },
                768: { slidesPerView: 4, spaceBetween: 0 },
                1024: { slidesPerView: 5, spaceBetween: 0 },
            }
        }
        new Swiper('.logo-carousel', logoCarouselParams);
    }
/* ################### page-about.php ################### */

/* ################### index.php ################### */
    // Hero Carousel
    if(document.querySelector('.hero-field')) {
        let heroCarouselParams = { 
            modules: [N, Px, A],
            speed: 1000,
            slidesPerView: 1,
            parallax: true,
            resistance: true,
            resistanceRatio: 0,
            navigation: {
                prevEl: '.hero-prev',
                nextEl: '.hero-next',
            },
            autoplay: {
                delay: 10000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            on: {
                slideChange: function() {
                    let heroThumbs = document.querySelectorAll('.hero-tools .hero-thumbs .item');
                    heroThumbs.forEach((item, index) => {
                        index == this.realIndex ? item.classList.add('is-active') : item.classList.remove('is-active');
                    });
                },
                autoplayTimeLeft: function(swiper, timeLeft, percentage) {
                    this.el.querySelector('.swiper-slide-active .slide .content .inner .line .fill').style.height = (100 - (percentage*100).toFixed(1)) + '%';
                }
            }
        }
        let heroCarousel = new Swiper('.hero-carousel', heroCarouselParams);
    
        // Hero Thumbs Click Event
        let heroThumbs = document.querySelectorAll('.hero-tools .hero-thumbs .item');
        heroThumbs.forEach((item, index) => { item.addEventListener('click', () => { heroCarousel.slideTo(index); }); });
    
        // Hero Scroll Animation
        let heroScrollTL = gsap.timeline({ repeat: -1 });
        heroScrollTL.to('.hero-field .hero-tools .hero-scroll .arrow .head:nth-child(4)', { y: 21, opacity: 0 }, '-=0.33');
        heroScrollTL.to('.hero-field .hero-tools .hero-scroll .arrow .head:nth-child(3)', { y: 21 }, '-=0.33');
        heroScrollTL.to('.hero-field .hero-tools .hero-scroll .arrow .head:nth-child(2)', { y: 21 }, '-=0.33');
        heroScrollTL.to('.hero-field .hero-tools .hero-scroll .arrow .head:nth-child(1)', { y: 21, opacity: 1 }, '-=0.33');
    
        // Hero Scroll Click Event
        document.querySelector('.hero-field .hero-scroll').addEventListener('click', () => { 
            gsap.to(window, { duration: 0.75, ease: 'expo.out', scrollTo: { y: document.querySelector('.hero-field').nextElementSibling } });
        });
    }

    // About Field Boxes Scroll Animation
    if(window.innerWidth > mobileLimit && document.querySelector('.about-field')) {
        let boxesTL = gsap.timeline({
            scrollTrigger: {
                trigger: '.about-field',
                start: 'top-=25% 80%',
                end: 'bottom 80%',
                scrub: 1.25,
                once: true,
            }
        });
        boxesTL.from('.about-field .image-wrapper .boxes .box:nth-child(1)', { scale:0.75, y: '100%' }, 'same');
        boxesTL.from('.about-field .image-wrapper .boxes .box:nth-child(2)', { scale:0.75, y: '-50%' }, 'same');
        boxesTL.from('.about-field .image-wrapper .boxes .box:nth-child(3)', { scale:0.75, x: '-100%' }, 'same');
    }

    // Product Categories Carousels
    if(document.querySelector('.product-categories-image-carousel')) {
        let productCategoriesImageCarouselParams = { 
            modules: [EF],
            speed: 1000,
            slidesPerView: 1,
            resistance: true,
            resistanceRatio: 0,
            allowTouchMove: false,
            loop: true,
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            },
            breakpoints: {
                0: { allowTouchMove: true, },
                769: { allowTouchMove: false, },
            },
            on: {
                slideChange: function() {
                    if(window.innerWidth < 769) {
                        let productCategoriesNamesCarousel = document.querySelector('.product-categories-names-carousel').swiper;
                        productCategoriesNamesCarousel.slideTo(this.realIndex);
                    }
                }
            },
        }
        new Swiper('.product-categories-image-carousel', productCategoriesImageCarouselParams);
    }

    if(document.querySelector('.product-categories-thumbs-carousel')) {
        let productCategoriesThumbsCarouselParams = {
            speed: 1000,
            slidesPerView: 5,
            resistance: true,
            resistanceRatio: 0,
            centeredSlides: true,
            direction: 'vertical',
            watchSlidesProgress: true,
            allowTouchMove: false,
        }
        new Swiper('.product-categories-thumbs-carousel', productCategoriesThumbsCarouselParams);
    }

    if(document.querySelector('.product-categories-field')) {
        document.querySelector('.product-categories-field .product-categories-thumbs-carousel').style.height = document.querySelector('.product-categories-field .product-categories-thumbs-carousel .swiper-slide .image-wrapper').offsetHeight * 5 + 'px';
    }

    if(document.querySelector('.product-categories-text-carousel')) {
        let productCategoriesTextCarouselParams = { 
            speed: 1000,
            slidesPerView: 1,
            resistance: true,
            resistanceRatio: 0,
            allowTouchMove: false,
            watchSlidesProgress: true,
            direction: 'vertical',
            breakpoints: {
                0: { direction: 'horizontal' },
                1025: { direction: 'vertical' },
            }
        }
        new Swiper('.product-categories-text-carousel', productCategoriesTextCarouselParams);
    }

    if(document.querySelector('.product-categories-field')) {
        document.querySelector('.product-categories-field .product-categories-text-carousel').style.height = document.querySelector('.product-categories-field .product-categories-image-carousel').offsetHeight + 'px';
    }

    if(document.querySelector('.product-categories-names-carousel')) {
        let productCategoriesNamesCarouselParams = { 
            modules: [A, N],
            speed: 1000,
            loop: true,
            centeredSlides: true,
            direction: 'vertical',
            slidesPerView: 7,
            spaceBetween: 45,
            slideToClickedSlide: true,
            resistance: true,
            resistanceRatio: 0,
            watchSlidesProgress: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            navigation: {
                prevEl: '.product-categories-prev',
                nextEl: '.product-categories-next',
            },
            on: {
                slideChange: function() {
                    let productCategoriesImageCarousel = document.querySelector('.product-categories-image-carousel').swiper;
                    productCategoriesImageCarousel.slideTo(this.realIndex);
    
                    let productCategoriesTextCarousel = document.querySelector('.product-categories-text-carousel').swiper;
                    productCategoriesTextCarousel.slideTo(this.realIndex);
    
                    let productCategoriesThumbsCarousel = document.querySelector('.product-categories-thumbs-carousel').swiper;
                    productCategoriesThumbsCarousel.slideTo(this.realIndex);
                }
            },
            breakpoints: {
                0: { direction: 'horizontal', slidesPerView: 1, centeredSlides: false, allowTouchMove: false, },
                481: { direction: 'horizontal', slidesPerView: 3, centeredSlides: false, allowTouchMove: false, },
                769: { direction: 'vertical', slidesPerView: 7, centeredSlides: true, allowTouchMove: true, },
            }
        }
        new Swiper('.product-categories-names-carousel', productCategoriesNamesCarouselParams);
    }

    // Featured Projects Carousel
    if(document.querySelector('.featured-projects-carousel')) {
        let featuredProjectsCarouselParams = { 
            modules: [A, N, P],
            speed: 1000,
            centeredSlides: true,
            loop: true,
            slidesPerView: 1.5,
            resistance: true,
            resistanceRatio: 0,
            watchSlidesProgress: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            navigation: {
                prevEl: '.featured-projects-prev',
                nextEl: '.featured-projects-next',
            },
            pagination: {
                type: 'progressbar',
                el: '.featured-projects-progressbar',
            },
            breakpoints: {
                0: { slidesPerView: 1 },
                426: { slidesPerView: 1.25 },
                769: { slidesPerView: 1.5, }
            }
        }
        new Swiper('.featured-projects-carousel', featuredProjectsCarouselParams);
    }
/* ################### index.php ################### */

/* ################### footer.php ################### */
    if(document.querySelector('.footer-field')) {
        let footerSideValue = `${document.querySelector('.footer-field .brand-wrapper').offsetWidth+((window.innerWidth - document.querySelector('.footer-field .wrapper').offsetWidth)/2)}px`;
        document.querySelector('.scroll-top').style.left = footerSideValue;
        document.querySelector('.footer-field .side-background').style.width = footerSideValue;
    
        document.querySelector('.scroll-top').addEventListener('click', function(){
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
/* ################### footer.php ################### */
