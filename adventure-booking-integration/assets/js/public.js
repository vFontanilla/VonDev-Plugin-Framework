(function ($) {
    'use strict';

    $(function () {
        if (window.VonDevAdventureBookingIntegration) {
            $(document).trigger('vondev_adventure_booking_integration:public-ready', [window.VonDevAdventureBookingIntegration]);
        }
    });
})(jQuery);
