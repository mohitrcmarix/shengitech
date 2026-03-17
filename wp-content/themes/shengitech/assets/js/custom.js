// Select Picker
jQuery('.custom-select-picker').selectpicker();

//  Header / Navigation functionality
(function () {
  const navbar = document.querySelector('.header-section');
  const hamburger = document.getElementById('hamburger');
  const navLinks = document.getElementById('navLinks');

  // Shrink header on scroll
  window.addEventListener('scroll', function () {
    if (window.scrollY > 50) navbar.classList.add('shrink');
    else navbar.classList.remove('shrink');
  });

  // Mobile nav toggle
  function toggleNav() {
    const open = navLinks.classList.toggle('show');
    if (open) {
      document.querySelectorAll('.dropdown.open, .dropdown-item.open').forEach(el => el.classList.remove('open'));
    }
  }

  hamburger.addEventListener('click', function () {
    toggleNav();
    this.classList.toggle('is-active');
  });

  // Helper for touch + click toggle
  function addTriggerToggle(trigger, handler) {
    if (!trigger) return;
    let touchTriggered = false;

    trigger.addEventListener('touchstart', function (e) {
      touchTriggered = true;
      e.preventDefault();
      e.stopPropagation();
      handler(e);
    }, { passive: false });

    trigger.addEventListener('click', function (e) {
      if (touchTriggered) {
        touchTriggered = false;
        return;
      }
      e.preventDefault();
      e.stopPropagation();
      handler(e);
    });
  }

  // ===========================
  // Main Dropdown (Who we are, Services, etc.)
  // ===========================
  document.querySelectorAll('.dropdown').forEach(function (drop) {
    const trigger = drop.querySelector('.dropbtn');
    const content = drop.querySelector('.dropdown-content');

    // Desktop hover
    drop.addEventListener('mouseenter', function () {
      if (
        window.matchMedia('(min-width: 1199px)').matches &&
        trigger
      ) {
        drop.classList.add('open');
        trigger.setAttribute('aria-expanded', 'true');
      }
    });

    drop.addEventListener('mouseleave', function () {
      if (
        window.matchMedia('(min-width: 1199px)').matches &&
        trigger
      ) {
        drop.classList.remove('open');
        trigger.setAttribute('aria-expanded', 'false');
      }
    });

    // Click/tap toggle for mobile
    if (trigger) {
      addTriggerToggle(trigger, function () {
        drop.classList.toggle('open');
        const expanded = drop.classList.contains('open');
        trigger.setAttribute('aria-expanded', expanded);
      });
    }

    // Sub-nav icon toggle (mobile)
    const subNavIcon = drop.querySelector('.sub-nav-icon');
    if (subNavIcon && trigger) {
      addTriggerToggle(subNavIcon, function () {
        drop.classList.toggle('open');
        const expanded = drop.classList.contains('open');
        trigger.setAttribute('aria-expanded', expanded);
      });
    }
  });


  // ===========================
  // Submenu Dropdown (2nd Level)
  // ===========================

  document.querySelectorAll('.dropdown-item').forEach(function (item) {
    const subTrigger = item.querySelector('.submenu-link');
    const dropIcon = item.querySelector('.drop-icon');
    const subDropdown = item.querySelector('.sub-dropdown');

    // Helper function → keep .active in sync with aria-expanded
    function syncActiveState() {
      if (subTrigger) {
        const expanded = subTrigger.getAttribute('aria-expanded') === 'true';
        subTrigger.classList.toggle('active', expanded);
      }
    }

    // Desktop hover
    item.addEventListener('mouseenter', function () {
      if (window.matchMedia('(min-width: 1199px)').matches) {
        item.classList.add('open');
        subTrigger && subTrigger.setAttribute('aria-expanded', 'true');
        syncActiveState(); // ✅ Update active state
      }
    });

    item.addEventListener('mouseleave', function () {
      if (window.matchMedia('(min-width: 1199px)').matches) {
        item.classList.remove('open');
        subTrigger && subTrigger.setAttribute('aria-expanded', 'false');
        syncActiveState(); // ✅ Update active state
      }
    });

    // Mobile: open when clicking drop-icon or submenu-link
    const toggleSubDropdown = function (e) {
      item.classList.toggle('open');
      const expanded = item.classList.contains('open');
      subTrigger && subTrigger.setAttribute('aria-expanded', expanded ? 'true' : 'false');
      syncActiveState(); // ✅ Update active state
    };

    if (dropIcon) addTriggerToggle(dropIcon, toggleSubDropdown);
    if (subTrigger) addTriggerToggle(subTrigger, toggleSubDropdown);
  });

  // Close dropdowns when clicking outside
  document.addEventListener('click', function (e) {
    document.querySelectorAll('.dropdown, .dropdown-item').forEach(function (el) {
      if (!el.contains(e.target)) {
        el.classList.remove('open');
        const btn = el.querySelector('.dropbtn, .submenu-link');
        btn && btn.setAttribute('aria-expanded', 'false');
      }
    });
  });

  // Keyboard accessibility
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      navLinks.classList.remove('show');
      hamburger.classList.remove('is-active');
      document.querySelectorAll('.dropdown.open, .dropdown-item.open').forEach(el => el.classList.remove('open'));
      document.querySelectorAll('.dropbtn, .submenu-link').forEach(btn => btn.setAttribute('aria-expanded', 'false'));
    }
  });
})();


//  Logo slider

document.addEventListener("DOMContentLoaded", function () {
  const swiper = new Swiper(".logo-swiper", {
    slidesPerView: 6,
    spaceBetween: 20,
    loop: true,
    freeMode: true,
    speed: 4000,
    grabCursor: false,
    allowTouchMove: false,
    autoplay: {
      delay: 0,
      disableOnInteraction: false,
      pauseOnMouseEnter: true,
    },
    breakpoints: {
      320: { slidesPerView: 2.2, spaceBetween: 10 },
      390: { slidesPerView: 3, spaceBetween: 16 },
      575: { slidesPerView: 4 },
      768: { slidesPerView: 4.5 },
      991: { slidesPerView: 5 },
      1280: { slidesPerView: 6, spaceBetween: 20 },
    },
  });
});


jQuery(document).ready(function ($) {
  // Swiper: Slider
  new Swiper('.case-studeis-swiper', {
    loop: true,
    slidesPerView: 3,
    spaceBetween: 20,
    breakpoints: {
      1440: {
        slidesPerView: 3.9,
      },
      1281: {
        slidesPerView: 3.2,
        spaceBetween: 40
      },
      1028: {
        slidesPerView: 3.5,
        spaceBetween: 30
      },
      991: {
        slidesPerView: 3.1,
        spaceBetween: 10
      },
      680: {
        slidesPerView: 2.6,
        spaceBetween: 10
      },
      480: {
        slidesPerView: 2.1,
        spaceBetween: 10
      },
      390: {
        slidesPerView: 1.8,
        spaceBetween: 10
      },
      320: {
        slidesPerView: 1.3,
        spaceBetween: 10
      }
    }
  });
});


// What we do slider

// Thumbnail slider
const sliderThumbnail = new Swiper(".what-we-slide-thumbnail", {
  loop: true,
  spaceBetween: 24,
  slidesPerView: 3,
  watchSlidesProgress: true,
  freeMode: true,
  navigation: {
    nextEl: ".what-we-next",
    prevEl: ".what-we-prev",
  },
  breakpoints: {
    1200: {
      slidesPerView: 3,
      spaceBetween: 24,
    },
    992: {
      slidesPerView: 2.5,
      spaceBetween: 24,
    },
    767: {
      slidesPerView: 2,
      spaceBetween: 20,
    },
    576: {
      slidesPerView: 2,
      spaceBetween: 16,
    },
  },
});


let slider;
function initMainSlider() {
  const windowWidth = window.innerWidth;

  // Destroy old instance if exists
  if (slider) slider.destroy(true, true);

  // ✅ Apply responsive slidesPerView + fade effect logic
  let slidesPerView;
  let effectType;

  if (windowWidth > 991) {
    slidesPerView = 1;
    effectType = "fade";
  } else if (windowWidth > 767) {
    slidesPerView = 2.3;
    effectType = "slide";
  }
  else if (windowWidth > 576) {
    slidesPerView = 1.5;
    effectType = "slide";
  } else {
    slidesPerView = 1;
    effectType = "slide";
  }

  slider = new Swiper(".what-we-slide", {
    loop: true,
    spaceBetween: 24,
    effect: effectType,
    fadeEffect: { crossFade: true },
    slidesPerView: slidesPerView,
    speed: 800,
    navigation: {
      nextEl: ".what-we-next",
      prevEl: ".what-we-prev",
    },
    thumbs: {
      swiper: sliderThumbnail,
    },
  });

  // Sync thumbnails
  slider.on("slideChange", () => {
    const realIndex = slider.realIndex;
    sliderThumbnail.slideToLoop(realIndex);
  });
}

// Initialize
initMainSlider();

// Reinitialize on resize
window.addEventListener("resize", () => {
  initMainSlider();
});

// blog slider

var swiper = new Swiper(".blogs-swiper-wrap", {
  slidesPerView: 1,
  spaceBetween: 20,
  navigation: {
    nextEl: ".blogs-next",
    prevEl: ".blogs-prev",
  },
  breakpoints: {
    1281: {
      slidesPerView: 3,
      spaceBetween: 40,
    },
    1199: {
      slidesPerView: 3,
      spaceBetween: 30,
    },
    767: {
      slidesPerView: 2.5,
      spaceBetween: 20,
    },
    576: {
      slidesPerView: 2,
      spaceBetween: 16,
    },
    480: {
      slidesPerView: 1.5,
      spaceBetween: 16,
    }
  }
});

// Client Testimonials slider


var swiper = new Swiper(".client-swiper-wrap", {
  slidesPerView: 1,
  spaceBetween: 20,
  navigation: {
    nextEl: ".client-next",
    prevEl: ".client-prev",
  },
  breakpoints: {
    1281: {
      slidesPerView: 3,
      spaceBetween: 40,
    },
    1199: {
      slidesPerView: 3,
      spaceBetween: 30,
    },
    767: {
      slidesPerView: 2,
      spaceBetween: 20,
    },
    576: {
      slidesPerView: 1.5,
      spaceBetween: 16,
    },
    480: {
      slidesPerView: 1,
      spaceBetween: 16,
    }
  }
});

// Overview

var swiper = new Swiper(".overview-slider", {
  slidesPerView: 1,
  loop: true,
  autoplay: true,
  preventClicks: true,
  preventClicksPropagation: true,
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});

// Top bottom slider

// Top swiper 
const topSwiper = new Swiper(".top-swiper", {
  slidesPerView: 10,
  spaceBetween: 20,
  loop: true,
  speed: 4000,
  autoplay: {
    delay: 0,
    disableOnInteraction: false,
    reverseDirection: false,
  },
  freeMode: true,
  freeModeMomentum: false,
  // RESPONSIVE 
  breakpoints: {
    0: {
      slidesPerView: 2
    },
    480: {
      slidesPerView: 3
    },
    768: {
      slidesPerView: 4
    },
    1024: {
      slidesPerView: 5
    },
    1280: {
      slidesPerView: 7
    },
    1650: {
      slidesPerView: 8
    },
    1800: {
      slidesPerView: 9
    },
    1920: {
      slidesPerView: 10
    },
  }
});

// Bottom swiper 
const bottomSwiper = new Swiper(".bottom-slider", {
  slidesPerView: 10,
  spaceBetween: 20,
  loop: true,
  speed: 4000,
  autoplay: {
    delay: 0,
    disableOnInteraction: false,
    reverseDirection: true,
  },
  freeMode: true,
  freeModeMomentum: false,
  // RESPONSIVE 
  breakpoints: {
    0: {
      slidesPerView: 2
    },
    480: {
      slidesPerView: 3
    },
    768: {
      slidesPerView: 4
    },
    1024: {
      slidesPerView: 5
    },
    1280: {
      slidesPerView: 7
    },
    1650: {
      slidesPerView: 8
    },
    1800: {
      slidesPerView: 9
    },
    1920: {
      slidesPerView: 10
    },
  }
});


// Process
var swiper = new Swiper(".process", {
  slidesPerView: 3,
  loop: true,
  autoplay: true,
  breakpoints: {
    0: {
      slidesPerView: 1
    },
    480: {
      slidesPerView: 1
    },
    768: {
      slidesPerView: 2
    },
    1024: {
      slidesPerView: 3
    },
    1280: {
      slidesPerView: 3
    },
  }
});

//Filter blog post category + pagination
jQuery(document).ready(function ($) {

  function load_blog_posts(cat_id = 'all', page = 1, search = '') {
    $.ajax({
      url: ajaxurl.ajax_url,
      type: 'POST',
      data: {
        action: 'filter_blog_posts',
        cat_id: cat_id,
        paged: page,
        search: search
      },
      beforeSend: function () {
        $('.blog-box-list').html('<p>Loading...</p>');
      },
      success: function (response) {
        $('.blog-box-list').html(response);

        // Show/hide default pagination
        if (cat_id === 'all' && search === '') {
          $('.blog-page').show();       // default WP pagination
          $('.pagination-wrap:not(.blog-page)').remove(); // remove AJAX pagination
        } else {
          $('.blog-page').hide();       // hide default WP pagination
        }
      }
    });
  }

  // Category click
  $('.fliter-list a').click(function (e) {
    e.preventDefault();
    var cat_id = $(this).data('cat');
    $('.fliter-list a').removeClass('active');
    $(this).addClass('active');

    var search = $('.search-form input[name="s"]').val();
    load_blog_posts(cat_id, 1, search);
  });

  // Pagination click
  $(document).on('click', '.ajax-page', function (e) {
    e.preventDefault();
    var page = $(this).data('page');
    var cat_id = $('.fliter-list a.active').data('cat');
    var search = $('.search-form input[name="s"]').val();

    load_blog_posts(cat_id, page, search);
  });

  // Search submit
  $('.search-form').submit(function (e) {
    e.preventDefault();
    var search = $(this).find('input[name="s"]').val();
    var cat_id = $('.fliter-list a.active').data('cat');

    load_blog_posts(cat_id, 1, search);
  });

  //Load more news


  $('.load-more-news').on('click', function () {

    let button = $(this);
    let page = button.data('page');

    $.ajax({
      url: ajaxurl.ajax_url,
      type: 'POST',
      data: {
        action: 'load_more_news',
        page: page
      },
      beforeSend: function () {
        button.text('Loading...');
      },
      success: function (response) {

        if ($.trim(response) === '') {
          button.text('No More News').prop('disabled', true);
        } else {
          $('#news-container').append(response);
          button.data('page', page + 1);
          button.text('Load More');
        }
      }
    });
  });



});


document.addEventListener('DOMContentLoaded', function () {

  const title = document.getElementById('leave-cmt-title');
  if (!title) return;

  const originalText = title.innerText;

  // When reply link is clicked
  document.addEventListener('click', function (e) {
    if (e.target.classList.contains('comment-reply-link')) {
      title.innerText = 'Reply Comment';
    }

    // When cancel reply is clicked
    if (e.target.id === 'cancel-comment-reply-link') {
      title.innerText = originalText;
    }
  });
});


//We’re Here to Help Form Validation
document.addEventListener('DOMContentLoaded', function () {

  // Function to show error message
  function showError(field, message) {
    removeError(field);
    field.classList.add('cf7-invalid');
    const wrapper = field.closest('.form-group') || field.parentElement;
    const error = document.createElement('span');
    error.className = 'cf7-error';
    error.innerText = message;
    wrapper.appendChild(error);
  }

  // Function to remove old error messages
  function removeError(field) {
    field.classList.remove('cf7-invalid');
    const wrapper = field.closest('.form-group') || field.parentElement;
    const error = wrapper.querySelector('.cf7-error');
    if (error) error.remove();
  }

  // Listen for the form submit event
  document.addEventListener('wpcf7beforesubmit', function (event) {
    const form = event.target;
    const formId = form.querySelector('input[name="_wpcf7"]')?.value;

    // Check if this is the specific form we want to validate (Form ID: 4d186de)
    if (formId !== '7094') return;

    let valid = true;

    // Get the form fields
    const firstName = form.querySelector('[name="first-name"]');
    const lastName = form.querySelector('[name="last-name"]');
    const company = form.querySelector('[name="company"]');
    const location = form.querySelector('[name="location"]');
    const email = form.querySelector('[name="work-email"]');
    const phone = form.querySelector('[name="phone"]');
    const industry = form.querySelector('[name="industry"]');
    const interest = form.querySelector('[name="interest-area"]');

    // Validation regex patterns
    const nameRegex = /^[A-Za-z\s]+$/;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phoneRegex = /^[0-9]{7,15}$/;

    // Clear previous error messages
    [firstName, lastName, company, location, email, phone, industry, interest]
      .forEach(f => f && removeError(f));

    // First Name Validation
    if (!firstName.value.trim()) {
      showError(firstName, 'Please enter first name');
      valid = false;
    } else if (!nameRegex.test(firstName.value.trim())) {
      showError(firstName, 'Only letters are allowed');
      valid = false;
    }

    // Last Name Validation
    if (!lastName.value.trim()) {
      showError(lastName, 'Please enter last name');
      valid = false;
    } else if (!nameRegex.test(lastName.value.trim())) {
      showError(lastName, 'Only letters are allowed');
      valid = false;
    }

    // Company Validation
    if (!company.value.trim()) {
      showError(company, 'Please enter company name');
      valid = false;
    }

    // Location Validation (Optional)
    if (location && !location.value.trim()) {
      showError(location, 'Please enter location');
      valid = false;
    }

    // Email Validation
    if (!email.value.trim()) {
      showError(email, 'Please enter email address');
      valid = false;
    } else if (!emailRegex.test(email.value.trim())) {
      showError(email, 'Enter a valid email address');
      valid = false;
    }

    // Phone Number Validation
    if (!phone.value.trim()) {
      showError(phone, 'Please enter phone number');
      valid = false;
    } else if (!phoneRegex.test(phone.value.trim())) {
      showError(phone, 'Only digits are allowed (7–15)');
      valid = false;
    }

    // Industry or Interest Area Validation (at least one)
    if (industry && interest && industry.value === 'Select Industry' && interest.value === 'Interest Area') {
      showError(industry, 'Select Industry or Interest Area');
      showError(interest, 'Select Industry or Interest Area');
      valid = false;
    }

    // Prevent CF7 from submitting if form is invalid
    if (!valid) {
      event.preventDefault();
    }
  });

});

//Get Our Corporate Profile Form Validation
document.addEventListener('DOMContentLoaded', function () {

  // Function to show error messages
  function showError(field, message) {
    removeError(field);
    field.classList.add('cf7-invalid');
    const wrapper = field.closest('.form-group') || field.parentElement;
    const error = document.createElement('span');
    error.className = 'cf7-error';
    error.innerText = message;
    wrapper.appendChild(error);
  }

  // Function to remove error messages
  function removeError(field) {
    field.classList.remove('cf7-invalid');
    const wrapper = field.closest('.form-group') || field.parentElement;
    const error = wrapper.querySelector('.cf7-error');
    if (error) error.remove();
  }

  // Listen for the form submit event
  document.addEventListener('wpcf7beforesubmit', function (event) {
    const form = event.target;
    const formId = form.querySelector('input[name="_wpcf7"]')?.value;

    // Only run for the form with ID 7111
    if (formId !== '7111') return;

    let valid = true;

    // Get the form fields
    const firstName = form.querySelector('[name="first-name"]');
    const lastName = form.querySelector('[name="last-name"]');
    const company = form.querySelector('[name="company"]');
    const email = form.querySelector('[name="work-email"]');
    const phone = form.querySelector('[name="phone"]');

    // Validation regex patterns
    const nameRegex = /^[A-Za-z\s]+$/;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phoneRegex = /^[0-9]{7,15}$/;

    // Clear old error messages
    [firstName, lastName, company, email, phone].forEach(f => f && removeError(f));

    // First Name Validation
    if (!firstName.value.trim()) {
      showError(firstName, 'Please enter first name');
      valid = false;
    } else if (!nameRegex.test(firstName.value.trim())) {
      showError(firstName, 'Only letters are allowed');
      valid = false;
    }

    // Last Name Validation
    if (!lastName.value.trim()) {
      showError(lastName, 'Please enter last name');
      valid = false;
    } else if (!nameRegex.test(lastName.value.trim())) {
      showError(lastName, 'Only letters are allowed');
      valid = false;
    }

    // Company Validation
    if (!company.value.trim()) {
      showError(company, 'Please enter company name');
      valid = false;
    }

    // Email Validation
    if (!email.value.trim()) {
      showError(email, 'Please enter email address');
      valid = false;
    } else if (!emailRegex.test(email.value.trim())) {
      showError(email, 'Enter a valid email address');
      valid = false;
    }

    // Phone Number Validation
    if (!phone.value.trim()) {
      showError(phone, 'Please enter phone number');
      valid = false;
    } else if (!phoneRegex.test(phone.value.trim())) {
      showError(phone, 'Only digits are allowed (7–15)');
      valid = false;
    }

    // Prevent form submission if any field is invalid
    if (!valid) {
      event.preventDefault();
    }
  });

});



// Job Openings Filter AJAX in career page
jQuery(document).ready(function ($) {

  function fetchJobs() {
    $.ajax({
      url: ajaxurl.ajax_url,
      type: 'POST',
      data: {
        action: 'filter_jobs',
        search: $('#job-search').val(),
        company: $('#company-filter').val()
      },
      beforeSend: function () {
        $('#job-results').html('<p>Loading...</p>');
      },
      success: function (response) {
        $('#job-results').html(response);

      }
    });
  }

  fetchJobs();

  $('#job-search').on('keyup', fetchJobs);
  $('#company-filter').on('change', fetchJobs);
});

document.addEventListener("DOMContentLoaded", () => {
  const items = document.querySelectorAll(".hoverpart-clickpart");

  // ✅ OPEN FIRST ITEM BY DEFAULT
  if (items.length > 0) {
    items[0].classList.add("active");
  }

  items.forEach(item => {
    const trigger = item.querySelector(".clickexpandandhide");

    trigger.addEventListener("click", () => {
      items.forEach(el => {
        if (el !== item) el.classList.remove("active");
      });

      item.classList.toggle("active");
    });
  });
});
document.addEventListener("DOMContentLoaded", function () {

  if (typeof Swiper === "undefined") return;

  /* ---------- THUMBNAIL SLIDER ---------- */
  if (!window.sliderThumbnail) {
    window.sliderThumbnail = new Swiper(".hero-slider-thumbnail", {
      loop: true,
      spaceBetween: 16,
      slidesPerView: 1.2,
      watchSlidesProgress: true,
      freeMode: true,
      navigation: {
        nextEl: ".hero-slider-next",
        prevEl: ".hero-slider-prev",
      },
      breakpoints: {
        992: { slidesPerView: 1.2, spaceBetween: 24 },
        768: { slidesPerView: 2.3, spaceBetween: 24 },
        576: { slidesPerView: 1.2, spaceBetween: 16 },
      },
    });
  }

  /* ---------- MAIN SLIDER ---------- */
  let slider = null;

  function initMainSlider() {

    if (slider) slider.destroy(true, true);

    const windowWidth = window.innerWidth;
    let effectType = windowWidth > 991 ? "fade" : "slide";

    slider = new Swiper(".hero-slider-content", {
      loop: true,
      spaceBetween: 24,
      effect: effectType,
      fadeEffect: { crossFade: true },
      slidesPerView: 1,
      speed: 800,
      navigation: {
        nextEl: ".hero-slider-next",
        prevEl: ".hero-slider-prev",
      },
      thumbs: {
        swiper: window.sliderThumbnail,
      },
    });

    slider.on("slideChange", () => {
      window.sliderThumbnail.slideToLoop(slider.realIndex);
    });
  }

  initMainSlider();
  window.addEventListener("resize", initMainSlider);

});

document.addEventListener("DOMContentLoaded", function () {
  const commonConfig = {
    slidesPerView: 4,
    spaceBetween: 20,
    loop: true,
    freeMode: true,
    speed: 4000,
    grabCursor: false,
    allowTouchMove: false,
    autoplay: {
      delay: 0,
      disableOnInteraction: false,
      pauseOnMouseEnter: true,
    },
    breakpoints: {
      320: { slidesPerView: 2.2, spaceBetween: 10 },
      390: { slidesPerView: 3, spaceBetween: 16 },
      575: { slidesPerView: 4, spaceBetween: 20 },
    },
  };

  new Swiper(".home-logo-swiper", commonConfig);

  new Swiper(".home-logo-swiper-reverse", {
    ...commonConfig,
    autoplay: {
      ...commonConfig.autoplay,
      reverseDirection: true,
    },
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const swiper = new Swiper(".case-studies-swiper", {
    slidesPerView: 3.6,
    spaceBetween: 40,
    loop: true,
    speed: 600,
    grabCursor: false,
    freeMode: false,
    watchSlidesProgress: true,
    navigation: {
      nextEl: ".case-studies-next",
      prevEl: ".case-studies-prev",
    },
    breakpoints: {
      320: {
        slidesPerView: 1.5,
        spaceBetween: 16,
      },
      576: {
        slidesPerView: 2.4,
        spaceBetween: 20,
      },
      1024: {
        slidesPerView: 2.7,
        spaceBetween: 30,
      },
      1200: {
        slidesPerView: 3.6,
        spaceBetween: 40,
      },
    },
    on: {
      init() {
        setSecondVisibleActive(this);
      },
      slideChange() {
        setSecondVisibleActive(this);
      },
      resize() {
        setSecondVisibleActive(this);
      },
    },
  });

  function setSecondVisibleActive(sw) {
    sw.slides.forEach(slide => slide.classList.remove("is-active"));
    const visibleSlides = sw.el.querySelectorAll(".swiper-slide-visible");
    const isMobile = window.matchMedia("(max-width: 575px)").matches;

    const target = isMobile ? (visibleSlides[0]) : (visibleSlides[1] || visibleSlides[0]);
    if (target) target.classList.add("is-active");
  }

  swiper.slides.forEach((slide) => {
    slide.addEventListener("mouseenter", () => {
      swiper.slides.forEach(s => s.classList.remove("is-active"));
    });

    slide.addEventListener("mouseleave", () => {
      setSecondVisibleActive(swiper);
    });
  });
});

document.querySelectorAll('.comment-reply-link').forEach(link => {
  link.classList.add('reply-btn');
});

document.addEventListener('DOMContentLoaded', function () {


  document.addEventListener('wpcf7submit', function (event) {

    /* 🔒 Run only for this CF7 form */
    if (event.detail.contactFormId !== 7635) return;

    const form = event.target;
    let valid = true;

    /* Remove old errors */
    form.querySelectorAll('.js-error').forEach(el => el.remove());

    function showError(field, message) {
      if (!field) return;
      valid = false;

      const error = document.createElement('div');
      error.className = 'js-error';
      error.style.color = 'red';
      error.style.fontSize = '12px';
      error.textContent = message;

      field.closest('.form-group')?.appendChild(error);
    }

    /* ========= REGEX ========= */
    const nameRegex = /^[A-Za-z\s]+$/;
    const phoneRegex = /^[0-9]{10,15}$/;

    /* ========= FIELDS ========= */
    const firstName = form.querySelector('[name="first-name"]');
    const lastName = form.querySelector('[name="last-name"]');
    const email = form.querySelector('[name="email"]');
    const phone = form.querySelector('[name="phone"]');
    const position = form.querySelector('[name="position"]');
    const resume = form.querySelector('[name="resume"]');

    /* ========= VALIDATION ========= */

    if (!firstName?.value.trim() || !nameRegex.test(firstName.value))
      showError(firstName, 'Enter valid First Name (letters only)');

    if (!lastName?.value.trim() || !nameRegex.test(lastName.value))
      showError(lastName, 'Enter valid Last Name (letters only)');

    if (!email?.value.trim() || !email.checkValidity())
      showError(email, 'Enter a valid email address');

    if (!phoneRegex.test(phone?.value || ''))
      showError(phone, 'Enter valid phone number (numbers only)');

    if (!position?.value)
      showError(position, 'Please select a position');

    if (!resume?.files?.length) {
      showError(resume, 'Resume is required');
    } else {
      const file = resume.files[0];
      const allowedTypes = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
      ];

      if (!allowedTypes.includes(file.type))
        showError(resume, 'Only PDF, DOC, DOCX allowed');

      if (file.size > 5 * 1024 * 1024)
        showError(resume, 'File must be under 5MB');
    }

    /* ========= STOP SUBMIT ========= */
    if (!valid) event.preventDefault();
  });


});
document.addEventListener('DOMContentLoaded', function () {

  // Listen for all CF7 pre-submit events
  document.addEventListener('wpcf7beforesubmit', function (event) {

    // Only run for this specific form
    if (!event.target.closest('.wpcf7') || event.target.closest('.wpcf7').dataset.wpcf7Id !== "7058") return;

    const form = event.target;
    let valid = true;

    // Remove previous errors
    form.querySelectorAll('.js-error').forEach(el => el.remove());

    function showError(field, message) {
      if (!field) return;
      valid = false;
      const error = document.createElement('div');
      error.className = 'js-error';
      error.style.color = 'red';
      error.style.fontSize = '12px';
      error.textContent = message;
      field.closest('.form-group')?.appendChild(error);
    }

    // Regex patterns
    const nameRegex = /^[A-Za-z\s]+$/;
    const phoneRegex = /^[0-9]{10,15}$/;

    // Fields
    const firstName = form.querySelector('[name="first-name"]');
    const lastName = form.querySelector('[name="last-name"]');
    const company = form.querySelector('[name="company"]');
    const location = form.querySelector('[name="location"]');
    const email = form.querySelector('[name="email"]');
    const phone = form.querySelector('[name="phone"]');
    const industry = form.querySelector('[name="industry"]');
    const interests = form.querySelector('[name="interest"]');
    const messageField = form.querySelector('[name="message"]');

    // VALIDATION
    if (!firstName?.value.trim() || !nameRegex.test(firstName.value))
      showError(firstName, 'Enter valid First Name (letters only)');

    if (!lastName?.value.trim() || !nameRegex.test(lastName.value))
      showError(lastName, 'Enter valid Last Name (letters only)');
    if (!company?.value.trim())
      showError(company, 'Enter your Company');

    if (!location?.value.trim())
      showError(location, 'Enter your Location');

    if (!email?.value.trim() || !email.checkValidity())
      showError(email, 'Enter a valid Email');

    if (!phone?.value.trim() || !phoneRegex.test(phone.value))
      showError(phone, 'Enter a valid Phone Number (numbers only)');

    if (!industry?.value || industry.value === 'Select Industry')
      showError(industry, 'Please select an Industry');

    if (!interests?.value || interests.value === 'Select Interest Area')
      showError(interests, 'Please select an Interest Area');

    // optional fields (company, location, message) can be left empty, no validation

    // Stop CF7 submit if invalid
    if (!valid) {
      event.preventDefault();
      console.log('Form 7058 invalid, stopped submit');
    } else {
      console.log('Form 7058 valid, allowed submit');
    }

  });

});


let pdfToDownload = '';

// Track which button was clicked
document.addEventListener('click', function (e) {
  const btn = e.target.closest('input[type="submit"][data-pdf]');
  if (btn) {
    pdfToDownload = btn.dataset.pdf;
  }
});

// Listen for CF7 submission success
document.addEventListener('wpcf7mailsent', function (event) {
  if (pdfToDownload) {
    // open PDF in new tab
    window.open(pdfToDownload, '_blank');

    // Reset after download
    pdfToDownload = '';
  }
}, false);

jQuery(document).ready(function ($) {

  // Target only lists inside your job cards
  $('.current-job-title .readmore-list').each(function () {
    var $list = $(this);
    var $items = $list.children('li');

    // Only if more than 3 items
    if ($items.length > 3) {

      // Hide items after the 3rd
      $items.slice(3).hide();

      // Add Read More link after the 3rd item, only once
      if (!$list.find('.readmore-cls').length) {
        $items.eq(2).append(' <a href="#" class="readmore-cls">Read more</a>');
      }
    }
  });

  // READ MORE click
  $(document).on('click', '.readmore-cls', function (e) {
    e.preventDefault();

    var $list = $(this).closest('.readmore-list');

    // Show hidden items
    $list.children('li').show();

    // Remove Read More link
    $(this).remove();

    // Remove collapsed class
    $list.removeClass('collapsed');
  });

});
