(function ($) {
    'use strict';

    $(function () {
        if (window.VonDevPluginFramework) {
            $(document).trigger('vondev:admin-ready', [window.VonDevPluginFramework]);
        }

        $('.platform-integration-tab').on('click', function (event) {
            event.preventDefault();

            const $tab = $(this);
            const panelId = $tab.attr('aria-controls');

            if (!panelId) {
                return;
            }

            $('.platform-integration-tab')
                .removeClass('nav-tab-active')
                .attr('aria-selected', 'false');
            $('.platform-integration-tab-panel').removeClass('is-active');

            $tab.addClass('nav-tab-active').attr('aria-selected', 'true');
            $(`#${panelId}`).addClass('is-active');
        });

        $('#vondev-google-sheets-test').on('click', function () {
            const $button = $(this);
            const $result = $('#vondev-google-sheets-test-result');

            if (!window.VonDevPluginFramework) {
                return;
            }

            $button.prop('disabled', true);
            $result.text('Testing...');

            $.post(window.VonDevPluginFramework.ajaxUrl, {
                action: 'vondev_google_sheets_test',
                nonce: window.VonDevPluginFramework.nonce,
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
