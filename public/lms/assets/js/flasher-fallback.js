// Fallback minimal pour éviter que l'absence de Flasher ne bloque l'UI
(function () {
    'use strict';

    var noop = function () {};
    var notify = function (prefix, message) {
        if (!message) {
            return;
        }
        if (typeof window.alert === 'function') {
            window.alert(prefix + ' ' + message);
        } else {
            console.warn(prefix, message);
        }
    };

    var fallbackFlasher = {
        render: noop,
        renderCallback: noop,
        success: function (message) {
            notify('✓', message);
        },
        error: function (message) {
            notify('✗', message);
        },
        info: function (message) {
            notify('ℹ', message);
        },
        warning: function (message) {
            notify('⚠', message);
        }
    };

    // Garantit que window.flasher et window.Flasher existent toujours
    if (typeof window.flasher === 'undefined') {
        window.flasher = fallbackFlasher;
    }
    if (typeof window.Flasher === 'undefined') {
        window.Flasher = fallbackFlasher;
    }

    // Empêche les appels différés de planter
    if (typeof window.renderCallback === 'undefined') {
        window.renderCallback = noop;
    }
})();
