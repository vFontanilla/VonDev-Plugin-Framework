(function ($) {
    'use strict';

    $(function () {
        if (window.VonDevAdventureBookingIntegration) {
            $(document).trigger('vondev_adventure_booking_integration:admin-ready', [window.VonDevAdventureBookingIntegration]);
        }

        $('.adventure-booking-integration-tab').on('click', function (event) {
            event.preventDefault();

            const $tab = $(this);
            const panelId = $tab.attr('aria-controls');

            if (!panelId) {
                return;
            }

            $('.adventure-booking-integration-tab')
                .removeClass('nav-tab-active')
                .attr('aria-selected', 'false');
            $('.adventure-booking-integration-tab-panel').removeClass('is-active');

            $tab.addClass('nav-tab-active').attr('aria-selected', 'true');
            $(`#${panelId}`).addClass('is-active');
        });

        $('#vondev-google-sheets-test').on('click', function () {
            const $button = $(this);
            const $result = $('#vondev-google-sheets-test-result');

            if (!window.VonDevAdventureBookingIntegration) {
                return;
            }

            $button.prop('disabled', true);
            $result.text('Testing...');

            $.post(window.VonDevAdventureBookingIntegration.ajaxUrl, {
                action: 'vondev_adventure_booking_integration_google_sheets_test',
                nonce: window.VonDevAdventureBookingIntegration.nonce,
            })
                .done(function (response) {
                    const message =
                        response && response.data && response.data.message
                            ? response.data.message
                            : 'Connection test completed.';

                    $result.text(message);
                })
                .fail(function (xhr) {
                    let message = 'Connection test failed.';

                    if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
                        message = xhr.responseJSON.data.message;
                    } else if (xhr.responseText) {
                        message = `Connection test failed (${xhr.status}): ${xhr.responseText.substring(0, 240)}`;
                    } else if (xhr.status) {
                        message = `Connection test failed (${xhr.status}).`;
                    }

                    $result.text(message);
                })
                .always(function () {
                    $button.prop('disabled', false);
                });
        });
    });
})(jQuery);
