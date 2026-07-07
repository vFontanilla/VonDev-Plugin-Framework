(function ($) {
    'use strict';

    $(function () {
        if (window.VonDevPluginFramework) {
            $(document).trigger('vondev:public-ready', [window.VonDevPluginFramework]);
        }
    });
})(jQuery);
