/**
 * Flavor Kitchen — Front-end JavaScript
 *
 * Handles mobile navigation, contact/reservation form AJAX submission,
 * and menu category filtering.
 *
 * @package FlavorKitchen
 */

(function () {
    'use strict';

    /* ======================================================================
     * Mobile Navigation Toggle
     * =================================================================== */

    var navToggle = document.querySelector('.nav-toggle');
    var mainNav = document.querySelector('.main-nav');

    if (navToggle && mainNav) {
        navToggle.addEventListener('click', function () {
            var isOpen = mainNav.classList.toggle('active');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        // Close mobile nav when clicking a link
        mainNav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                mainNav.classList.remove('active');
                navToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    /* ======================================================================
     * AJAX Form Submission Helper
     * =================================================================== */

    /**
     * Submits a form via AJAX to the WordPress admin-ajax.php endpoint.
     *
     * @param {HTMLFormElement} form       The form element.
     * @param {string}         action     The WordPress AJAX action name.
     * @param {HTMLElement}     messageEl  The element to display success/error messages.
     */
    function submitFormAjax(form, action, messageEl) {
        if (!form || !messageEl) {
            return;
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            // Client-side validation: check required fields
            var requiredFields = form.querySelectorAll('[required]');
            var isValid = true;

            requiredFields.forEach(function (field) {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#c8553d';
                } else {
                    field.style.borderColor = '';
                }
            });

            if (!isValid) {
                showMessage(messageEl, 'Please fill in all required fields.', 'error');
                return;
            }

            // Disable the submit button to prevent double submission
            var submitBtn = form.querySelector('button[type="submit"]');
            var originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Sending...';

            // Build form data
            var formData = new FormData(form);
            formData.append('action', action);
            formData.append('nonce', fkData.nonce);

            // Send the request
            var xhr = new XMLHttpRequest();
            xhr.open('POST', fkData.ajaxUrl, true);

            xhr.onload = function () {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;

                if (xhr.status === 200) {
                    try {
                        var response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            showMessage(messageEl, response.data.message, 'success');
                            form.reset();
                        } else {
                            showMessage(messageEl, response.data.message || 'An error occurred.', 'error');
                        }
                    } catch (err) {
                        showMessage(messageEl, 'An unexpected error occurred. Please try again.', 'error');
                    }
                } else {
                    showMessage(messageEl, 'Server error. Please try again later.', 'error');
                }
            };

            xhr.onerror = function () {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
                showMessage(messageEl, 'Network error. Please check your connection.', 'error');
            };

            xhr.send(formData);
        });
    }

    /**
     * Displays a success or error message above the form.
     */
    function showMessage(el, text, type) {
        el.textContent = text;
        el.className = 'form-message form-message--' + type;
        el.style.display = 'block';

        // Scroll the message into view
        el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

        // Auto-hide success messages after 8 seconds
        if (type === 'success') {
            setTimeout(function () {
                el.style.display = 'none';
            }, 8000);
        }
    }

    /* ======================================================================
     * Contact Form
     * =================================================================== */

    submitFormAjax(
        document.getElementById('fk-contact-form'),
        'fk_contact_form',
        document.getElementById('fk-contact-message')
    );

    /* ======================================================================
     * Reservation Form
     * =================================================================== */

    submitFormAjax(
        document.getElementById('fk-reservation-form'),
        'fk_reservation_form',
        document.getElementById('fk-reservation-message')
    );

    /* ======================================================================
     * Menu Category Filter
     * =================================================================== */

    var categoryButtons = document.querySelectorAll('.menu-categories button');
    var menuItems = document.querySelectorAll('#menu-grid .menu-item');

    if (categoryButtons.length > 0 && menuItems.length > 0) {
        categoryButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                var selectedCategory = this.getAttribute('data-category');

                // Update active state on buttons
                categoryButtons.forEach(function (btn) {
                    btn.classList.remove('active');
                    btn.setAttribute('aria-selected', 'false');
                });
                this.classList.add('active');
                this.setAttribute('aria-selected', 'true');

                // Show/hide menu items based on category
                menuItems.forEach(function (item) {
                    var itemCategories = item.getAttribute('data-categories') || '';

                    if (selectedCategory === 'all' || itemCategories.indexOf(selectedCategory) !== -1) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    }

    /* ======================================================================
     * Sticky Header Background on Scroll
     * =================================================================== */

    var header = document.querySelector('.site-header');

    if (header) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 100) {
                header.style.boxShadow = '0 2px 30px rgba(0, 0, 0, 0.12)';
            } else {
                header.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.08)';
            }
        }, { passive: true });
    }

})();
