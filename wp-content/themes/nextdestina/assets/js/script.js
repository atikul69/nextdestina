(function($) {
	
	"use strict";
	
	// button animation
	$(function() {  
		$('.btn-1, .round-btn')
		.on('mouseenter', function(e) {
				var parentOffset = $(this).offset(),
				relX = e.pageX - parentOffset.left,
				relY = e.pageY - parentOffset.top;
				$(this).find('span').css({top:relY, left:relX})
		})
		.on('mouseout', function(e) {
				var parentOffset = $(this).offset(),
				relX = e.pageX - parentOffset.left,
				relY = e.pageY - parentOffset.top;
			$(this).find('span').css({top:relY, left:relX})
		});
	});

	// animatedheadline (Text Animation) Start
    $('.animate-loading-bar').animatedHeadline({
        animationType: 'loading-bar'
    });

    function circularText(selector, radius) {
      const element = document.querySelectorAll(selector);
      element.forEach(ele => {
        if (ele) {
          const characters = ele.textContent.split("");
          ele.textContent = '';
        
          const diameter = 2 * radius;
          ele.style.position = 'relative';
          ele.style.width = `${diameter}px`;
          ele.style.height = `${diameter}px`;
          const deg = 360 / characters.length;
        
          characters.forEach((char, index) => {
            const span = document.createElement('span');
            span.textContent = char;
              
            // Calculate the distance from the center
            const translateY = radius;
              
            // Apply styles to position the characters
            span.style.position = 'absolute';
            span.style.left = `50%`;
            span.style.transform = `rotate(${index * deg}deg)`;
            span.style.transformOrigin = `center ${translateY}px`;
            
            const marginAdjustment = calculateMarginAdjustment(index, characters.length);
            span.style.marginLeft = `${marginAdjustment}em`;
        
            // Optionally, add a class for each character if needed
            if (index >= 0 && index < 10) {
              span.classList.add(`char${index + 1}`);
            }
            ele.appendChild(span);
          });
        }
        
        // Function to calculate margin adjustment for each character
        function calculateMarginAdjustment(index, total) {  
          const baseMargin = -0.35; // Base margin value
          const adjustment = (index % 2 === 0) ? 0.01 : 0; // Example adjustment
          return baseMargin + adjustment;
        }
      })
    }

    // Usage
    circularText('.curved-circle', 84);
    circularText('.curved-circle-2', 61);
    circularText('.curved-circle-3', 68);

	//Search Popup 
	if($('#search-popup').length){		
		//Show Popup
		$('.search-btn').on('click', function() {
			$('#search-popup').addClass('popup-visible');
		});
		$(document).keydown(function(e){
	        if(e.keyCode === 27) {
	            $('#search-popup').removeClass('popup-visible');
	        }
	    });
		//Hide Popup
		$('.close-search,.search-popup .overlay-layer').on('click', function() {
			$('#search-popup').removeClass('popup-visible');
		});
	}
	
	// BAR FILLAR
	if ($(".progress-bar").length){
		const skillsSection = document.getElementsByClassName("skills-section")[0];
		const progressBars = document.querySelectorAll('.progress-bar');
	
		function showProgress(){
			progressBars.forEach(progressBar => {
				const value = progressBar.dataset.progress;
				progressBar.style.opacity = 1;
				progressBar.style.width = `${value}%`;
			});
		}
	
		function hideProgress(){
			progressBars.forEach(p => {
				p.style.opacity = 0;
				p.style.width = 0;
			});
		}
	
		window.addEventListener('scroll', () => {
			const sectionPos = skillsSection.getBoundingClientRect().top;
			const screenPos = window.innerHeight;
			if (sectionPos < screenPos){
				showProgress();
			} else {
				hideProgress();
			}
		});
	}

	// swiper thumb
	var swiper = new Swiper(".projectSwiper", {
		spaceBetween: 10,
		slidesPerView: 4,
		freeMode: true,
		watchSlidesProgress: true,
	});
	var swiper2 = new Swiper(".projectSwiper2", {
		spaceBetween: 10,
		navigation: {
		  nextEl: ".swiper-button-next",
		  prevEl: ".swiper-button-prev",
		},
		thumbs: {
		  swiper: swiper,
		},
	});
	
	// Tab box
	if ($('.quote-tab').length) {
		$('.quote-tab .tabs-button-box .tab-btn-item').on('click', function (e) {
			e.preventDefault();
			var target = $($(this).attr('data-tab'));
			if ($(target).hasClass('actve-tab')) {
				return false;
			} else {
				$('.quote-tab .tabs-button-box .tab-btn-item').removeClass('active-btn-item');
				$(this).addClass('active-btn-item');
				$('.quote-tab .tabs-content-box .tab-content-box-item').removeClass('tab-content-box-item-active');
				$(target).addClass('tab-content-box-item-active');
			}
		});
	}

	// odommeter
	if ($(".odometer").length) {
		var odo = $(".odometer");
		odo.each(function () {
		  $(this).appear(function () {
			var countNumber = $(this).attr("data-count");
			$(this).html(countNumber);
		  });
		  
		});
	}

	// input field show hide password start 
	if ($('.password-box').length) {
		const passwordBoxes = document.querySelectorAll('.password-box');
		
		passwordBoxes.forEach(box => {
			const password = box.querySelector('.password');
			const passwordIcon = box.querySelector('.password-icon');
			
			passwordIcon.addEventListener("click", function () {
				if (password.type == 'password') {
					password.type = 'text';
					passwordIcon.classList.add('fa-eye-slash');
				} else {
					password.type = 'password';
					passwordIcon.classList.remove('fa-eye-slash');
				}
			});
		});
	}

	//Hide Loading Box (Preloader)
	function handlePreloader() {
		if ($('.loader-wrap').length) {
			$('.loader-wrap').delay(1500).fadeOut(500);
		}
	}
	// Document ready
	$(document).ready(function() {
		// nice select
		$('.nice-select').niceSelect();
		// cmn select2 start
		$('.cmn-select2').select2({
		});
		// team mouse over
		for (let i = 1; i <= 4; i++) {
			(function(index) {
				$(`.team-hover-${index}`).hover(
					function() {
						$(`.team-member-${index}, .team-member-details-${index}`).addClass('active');
					}, 
					function() {
						$(`.team-member-${index}, .team-member-details-${index}`).removeClass('active');
					}
				);
			})(i);
		}
		// input check value change
        $('.checkmark').on('click', function() {
            var color = $(this).siblings('input').data('color');
            $('.change-value').text(color);
            $('.checkbox').prop('checked', false);
            $(this).siblings('input').prop('checked', true);
        });
		// magnifipopup video
		$('.hv-popup-link').magnificPopup({
			disableOn: 700,
			type: 'iframe',
			mainClass: 'mfp-fade',
			removalDelay: 160,
			preloader: false,
			fixedContentPos: false
		});
		// handle preloader
		handlePreloader();
		if ($(".preloader-close").length) {
			$(".preloader-close").on("click", function() {
				$('.loader-wrap').stop(true).fadeOut(500); 
			});
		}
	});

	// Menu Style Start
    function dynamicCurrentMenuClass(selector) {
        let FileName = window.location.href.split('/').reverse()[0];
        selector.find('li').each(function () {
            let anchor = $(this).find('a');
            if ($(anchor).attr('href') == FileName) {
                $(this).addClass('current');
            }
        });
        // if any li has .current elmnt add class
        selector.children('li').each(function () {
            if ($(this).find('.current').length) {
                $(this).addClass('current');
            }
        });
        // if no file name return 
        if ('' == FileName) {
            selector.find('li').eq(0).addClass('current');
        }
    }

    // dynamic current class        
    let mainNavUL = $('.main-menu').find('.navigation');
    dynamicCurrentMenuClass(mainNavUL);

	//Submenu Dropdown Toggle
	if($('.main-header li.dropdown ul').length){
		$('.main-header .navigation li.dropdown').append('<div class="dropdown-btn"><span class="fa-regular fa-angle-down"></span></div>');
	}

	//Mobile Nav Hide Show
	if($('.mobile-menu').length){		
		var mobileMenuContent = $('.main-header .nav-outer .main-menu').html();
		$('.mobile-menu .menu-box .menu-outer').append(mobileMenuContent);
		$('.sticky-header .main-menu').append(mobileMenuContent);		
		//Dropdown Button
		$('.mobile-menu li.dropdown .dropdown-btn').on('click', function() {
			$(this).toggleClass('open');
			$(this).prev('ul').slideToggle(500);
			$(this).prev('.megamenu').slideToggle(500);
		});
		//Menu Toggle Btn
		$('.mobile-nav-toggler').on('click', function() {
			$('body').addClass('mobile-menu-visible');
		});
		//Menu Toggle Btn
		$('.mobile-menu .menu-backdrop,.mobile-menu .close-btn,.scroll-nav li a').on('click', function() {
			$('body').removeClass('mobile-menu-visible');
		});
	}

	// Single item Carousel 
	if ($('.single-item-carousel').length) {
		var singleItemCarousel = new Swiper('.single-item-carousel', {
			preloadImages: false,
			loop: true,
			grabCursor: false,
			centeredSlides: false,
			resistance: true,
			resistanceRatio: 0.6,
			speed: 1400,
			spaceBetween: 10,
			parallax: false,
			effect: "slide",
			pagination: {
				el: '.slider__pagination',
				clickable: true,
			  },
			autoplay: {
				delay: 8000,
				disableOnInteraction: false
			},
			navigation: {
				nextEl: '.custom-next',
				prevEl: '.custom-prev',
			},
		});
	}

	// three item carousel
	if ($('.three-item-carousel').length) {
		var twoItemCarousel = new Swiper('.three-item-carousel', {
			preloadImages: false,
			loop: true,
			centeredSlides: false,
			resistance: true,
			resistanceRatio: 0.6,
			slidesPerView: 3,
			speed: 1400,
			spaceBetween: 30,
			parallax: false,
			effect: "slide",
			active: 'active',
			autoplay: {
				delay: 5000,
				disableOnInteraction: false
			},
			  pagination: {
				el: '.slider__pagination2',
				clickable: true,
			},
			navigation: {
				nextEl: '.slider-button-next4',
				prevEl: '.slider-button-prev4',
			},
			breakpoints: {
				1400: {
					slidesPerView: 3,
				},
                991: {
                  slidesPerView: 2,
                },
                640: {
                  slidesPerView: 1,
                }, 
            }
		});
	}

	// four item carousel
	if ($('.four-item-carousel').length) {
		var twoItemCarousel = new Swiper('.four-item-carousel', {
			preloadImages: false,
			loop: true,
			centeredSlides: false,
			resistance: true,
			resistanceRatio: 0.6,
			slidesPerView: 4,
			speed: 1400,
			spaceBetween: 30,
			parallax: false,
			effect: "slide",
			active: 'active',
			autoplay: {
				delay: 5000,
				disableOnInteraction: false
			},
			navigation: {
				nextEl: '.slider-button-next4',
				prevEl: '.slider-button-prev4',
			},
			breakpoints: {
				320: {
					slidesPerView: 1,
				},
        768: {
         slidesPerView: 2,
        },
        1024: {
          slidesPerView: 3,
        },
        1200: {
          slidesPerView: 4,
        }, 
      }
		});
	}

	// five item carousel
	if ($('.five-item-carousel').length) {
		var twoItemCarousel = new Swiper('.five-item-carousel', {
			preloadImages: false,
			loop: true,
			grabCursor: true,
			centeredSlides: false,
			resistance: true,
			resistanceRatio: 0.6,
			slidesPerView: 5,
			speed: 1400,
			spaceBetween: 30,
			parallax: false,
			effect: "slide",
			active: 'active',
			autoplay: {
				delay: 5000,
				disableOnInteraction: false
			},
			navigation: {
				nextEl: '.slider-button-next4',
				prevEl: '.slider-button-prev4',
			},
			breakpoints: {
				1400: {
					slidesPerView: 4,
				},
                991: {
                  slidesPerView: 3,
                },
                640: {
                  slidesPerView: 1,
                }, 
            }
		});
	}

	//Accordion Box
	if($('.accordion-box').length){
		$(".accordion-box").on('click', '.acc-btn', function() {
			var outerBox = $(this).parents('.accordion-box');
			var target = $(this).parents('.accordion');
			if($(this).hasClass('active')!==true){
				$(outerBox).find('.accordion .acc-btn').removeClass('active');
			}
			if ($(this).next('.acc-content').is(':visible')){
				return false;
			}else{
				$(this).addClass('active');
				$(outerBox).children('.accordion').removeClass('active-block');
				$(outerBox).find('.accordion').children('.acc-content').slideUp(300);
				target.addClass('active-block');
				$(this).next('.acc-content').slideDown(300);	
			}
		});	
	}

	//Sticky Header Style and Scroll to Top
	function headerStyle() {
		if($('.main-header').length){
			var windowpos = $(window).scrollTop();
			var siteHeader = $('.main-header');
			var scrollLink = $('.scroll-to-top');
			var sticky_header = $('.main-header .sticky-header');
			if (windowpos > 100) {
				siteHeader.addClass('fixed-header');
				sticky_header.addClass("animated slideInDown");
				scrollLink.fadeIn(300);
			} else {
				siteHeader.removeClass('fixed-header');
				sticky_header.removeClass("animated slideInDown");
				scrollLink.fadeOut(300);
			}
		}
	}
	headerStyle();

	// progress (scroll to top) start
	$('.scroll-top-inner').on("click", function () {
		$('html, body').animate({scrollTop: 0}, 500);
		return false;
	});

	function handleScrollbar() {
        const bHeight = $('body').height();
        const scrolled = $(window).innerHeight() + $(window).scrollTop();
        let percentage = ((scrolled / bHeight) * 100);
        $('.scroll-top-inner .bar-inner').css( 'width', percentage + '%');
    }
	
	// Window on scroll
	$(window).on('scroll', function() {
		//  When sticky header is Scrollig
		headerStyle();
		// handle scrollbar
		handleScrollbar();
		if ($(window).scrollTop() > 200) {
			$('.scroll-top-inner').addClass('visible');
		} else {
			$('.scroll-top-inner').removeClass('visible');
		};
	});

	// Elements Animation
	if($('.wow').length){
		var wow = new WOW(
		  {
			boxClass:     'wow',      
			animateClass: 'animated',
			offset:       0,          
			mobile:       true,       
			live:         true       
		  }
		);
		wow.init();
	}
	// Elements Animation






})(jQuery);
