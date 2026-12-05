$(document).ready(function() {
    'use strict';

    // 1. Password Visibility Toggle
    $('.toggle-password').on('click', function() {
        const $btn = $(this);
        const $input = $btn.siblings('input');
        const $icon = $btn.find('i');

        if ($input.attr('type') === 'password') {
            $input.attr('type', 'text');
            $icon.removeClass('bi-eye').addClass('bi-eye-slash');
        } else {
            $input.attr('type', 'password');
            $icon.removeClass('bi-eye-slash').addClass('bi-eye');
        }
    });

    // 2. Prevent Double Form Submission (Loading State)
    $('.auth-form').on('submit', function() {
        const $form = $(this);
        
        // Basic HTML5 validation check
        if ($form[0].checkValidity()) {
            const $btn = $form.find('.btn-submit');
            $btn.prop('disabled', true);
            $btn.find('.btn-text').addClass('opacity-50');
            $btn.find('.spinner-border').removeClass('d-none');
        }
    });

    // 3. Password Strength Meter (Register Page)
    const $passwordInput = $('#password');
    const $meterContainer = $('#passwordMeterContainer');
    
    if ($passwordInput.length && $meterContainer.length) {
        $passwordInput.on('input', function() {
            const val = $(this).val();
            
            // Show meter once user starts typing
            if (val.length > 0) {
                $meterContainer.removeClass('d-none').addClass('fade-in');
            } else {
                $meterContainer.addClass('d-none').removeClass('fade-in');
            }

            // Define Rules
            const rules = {
                length: val.length >= 8,
                upper: /[A-Z]/.test(val),
                number: /[0-9]/.test(val),
                special: /[^A-Za-z0-9]/.test(val)
            };

            // Calculate Score (0 to 4)
            let score = 0;
            for (let req in rules) {
                if (rules[req]) score++;
                
                // Update Requirement UI List
                const $reqEl = $(`[data-req="${req}"]`);
                if (rules[req]) {
                    $reqEl.addClass('met');
                } else {
                    $reqEl.removeClass('met');
                }
            }

            // Update UI Meter Bars & Text
            updateMeterUI(score);
        });

        function updateMeterUI(score) {
            const $bars = $('.meter-bar');
            const $text = $('#passwordMeterText');
            
            // Reset all bars
            $bars.removeClass('bg-danger bg-warning bg-success').addClass('bg-secondary bg-opacity-25');

            let text = 'Too weak';
            let textClass = 'text-danger';

            if (score === 1) {
                $('#meter1').removeClass('bg-secondary bg-opacity-25').addClass('bg-danger');
            } else if (score === 2) {
                $('#meter1, #meter2').removeClass('bg-secondary bg-opacity-25').addClass('bg-warning');
                text = 'Could be stronger';
                textClass = 'text-warning';
            } else if (score === 3) {
                $('#meter1, #meter2, #meter3').removeClass('bg-secondary bg-opacity-25').addClass('bg-success bg-opacity-75');
                text = 'Good password';
                textClass = 'text-success';
            } else if (score === 4) {
                $('#meter1, #meter2, #meter3, #meter4').removeClass('bg-secondary bg-opacity-25').addClass('bg-success');
                text = 'Strong password';
                textClass = 'text-success';
            }

            $text.text(text).removeClass('text-secondary text-danger text-warning text-success').addClass(textClass);
        }
    }
});