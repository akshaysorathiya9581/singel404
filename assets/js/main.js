/**
 * Singel 404 Theme JavaScript
 * 
 * @package Singel404
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        
        // Mobile menu toggle (if needed)
        $('.menu-toggle').on('click', function(e) {
            e.preventDefault();
            $(this).toggleClass('active');
            $('.primary-menu').toggleClass('active');
        });

        // Smooth scroll for anchor links
        $('a[href^="#"]').on('click', function(e) {
            var target = $(this.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top
                }, 1000);
            }
        });

        // Add any additional JavaScript functionality here

    });

})(jQuery);

