$(document).ready(function() {
    'use strict';

    // 1. Sticky Header Logic
    const $header = $('#siteHeader');
    $(window).on('scroll', function() {
        if ($(this).scrollTop() > 50) {
            $header.addClass('is-sticky');
        } else {
            $header.removeClass('is-sticky');
        }
    });

    // 2. Theme Toggle (Light/Dark Mode)
    const $themeBtn = $('#themeToggleBtn');
    const $themeIcon = $('#themeIcon');
    const $html = $('html');
    
    // Check local storage for theme preference
    const currentTheme = localStorage.getItem('theme') || 'light';
    setTheme(currentTheme);

    $themeBtn.on('click', function() {
        const newTheme = $html.attr('data-theme') === 'light' ? 'dark' : 'light';
        setTheme(newTheme);
    });

    function setTheme(theme) {
        $html.attr('data-theme', theme);
        localStorage.setItem('theme', theme);
        
        // Toggle Icon
        if(theme === 'dark') {
            $themeIcon.removeClass('bi-moon-stars').addClass('bi-sun');
        } else {
            $themeIcon.removeClass('bi-sun').addClass('bi-moon-stars');
        }
    }

    // 3. Back to Top Button
    const $backToTop = $('#backToTop');
    
    $(window).on('scroll', function() {
        if ($(this).scrollTop() > 300) {
            $backToTop.fadeIn();
        } else {
            $backToTop.fadeOut();
        }
    });

    $backToTop.on('click', function() {
        $('html, body').animate({ scrollTop: 0 }, 400);
        return false;
    });

    // 4. Close mobile menu on click (UX improvement)
    $('.navbar-nav:not(.dropdown-mega) .nav-link').on('click', function() {
        const $navbar = $('.navbar-collapse');
        if ($navbar.hasClass('show')) {
            $navbar.collapse('hide');
        }
    });
});