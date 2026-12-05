$(document).ready(function() {
    'use strict';

    // 1. Intersection Observer for Fade-Up Animations
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };

    const fadeUpObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                $(entry.target).addClass('visible');
                // Optional: Stop observing once visible if you only want it to animate once
                // observer.unobserve(entry.target); 
            }
        });
    }, observerOptions);

    $('.fade-up').each(function() {
        fadeUpObserver.observe(this);
    });

    // 2. Statistics Counter Animation
    const counterObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !$(entry.target).hasClass('counted')) {
                $(entry.target).addClass('counted');
                animateCounter(entry.target);
            }
        });
    }, { threshold: 0.5 });

    $('.counter').each(function() {
        counterObserver.observe(this);
    });

    function animateCounter(element) {
        const target = +$(element).attr('data-target');
        const duration = 2000; // 2 seconds
        const step = target / (duration / 16); // 60fps
        let current = 0;

        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                clearInterval(timer);
                $(element).text(formatNumber(target) + '+');
            } else {
                $(element).text(formatNumber(Math.floor(current)));
            }
        }, 16);
    }

    // Helper: Format large numbers (e.g., 54000 -> 54,000)
    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }

    // 3. Smooth Scroll for Anchor Links (e.g., Hero CTAs)
    $('a[href^="#"]').on('click', function(e) {
        const target = $(this.hash);
        if (target.length) {
            e.preventDefault();
            // Offset for sticky header (assuming ~80px height from previous variables)
            const headerOffset = 80;
            const elementPosition = target.offset().top;
            const offsetPosition = elementPosition - headerOffset;

            $('html, body').animate({
                scrollTop: offsetPosition
            }, 600, 'swing');
        }
    });
});