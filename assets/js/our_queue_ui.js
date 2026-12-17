/* ==========================================================================
 * OUR-Queue UI & OurLoader Integration Layer
 * - Bridges legacy #loader / #modal-loader calls to ref-counted OurLoader
 * - Guarantees teardown on AJAX errors and fetch() failures
 * - Provides unified OurToast helper
 * ========================================================================== */
(function (window, $) {
  'use strict';

  var OurToast = {
    _fire: function (icon, title, text) {
      if (window.Swal && typeof window.Swal.fire === 'function') {
        window.Swal.fire({
          toast: true,
          position: 'top-end',
          icon: icon,
          title: title || '',
          text: text || '',
          showConfirmButton: false,
          timer: 3200,
          timerProgressBar: true
        });
      } else if (window.toastr && typeof window.toastr[icon] === 'function') {
        window.toastr[icon](text || title || '');
      }
    },
    success: function (title, text) { this._fire('success', title, text); },
    error:   function (title, text) { this._fire('error', title, text); },
    warning: function (title, text) { this._fire('warning', title, text); },
    info:    function (title, text) { this._fire('info', title, text); }
  };
  window.OurToast = OurToast;

  // Fetch wrapper with guaranteed ref-counted OurLoader teardown
  if (window.OurLoader && typeof window.OurLoader.wrapFetch !== 'function') {
    window.OurLoader.wrapFetch = function (input, init, message) {
      window.OurLoader.show(message || 'Processing, please wait...');
      return window.fetch(input, init).finally(function () {
        window.OurLoader.hide();
      });
    };
  }

  if (!$ || !window.OurLoader) {
    return;
  }

  // Legacy compatibility shim: intercept $("#loader").show()/hide() and $("#modal-loader").show()/hide()
  var origShow = $.fn.show;
  var origHide = $.fn.hide;

  function isLegacyLoaderTarget($el) {
    if (!$el || !$el.length) return false;
    var id = $el.attr('id');
    return id === 'loader' || id === 'modal-loader';
  }

  $.fn.show = function () {
    if (this.length === 1 && isLegacyLoaderTarget(this)) {
      window.OurLoader.show();
      return this;
    }
    return origShow.apply(this, arguments);
  };

  $.fn.hide = function () {
    if (this.length === 1 && isLegacyLoaderTarget(this)) {
      window.OurLoader.hide();
      return this;
    }
    return origHide.apply(this, arguments);
  };

  // Global jQuery AJAX error safety net: never leave OurLoader stuck on 500/403/timeout
  $(document).on('ajaxError', function (_event, jqXHR, settings, thrownError) {
    if (window.OurLoader && window.OurLoader.getActiveCount() > 0) {
      window.OurLoader.hide();
    }
    // Ignore intentional aborts (e.g. DataTables search re-query or SSE reconnect)
    if (jqXHR && jqXHR.statusText === 'abort') {
      return;
    }
    if (settings && settings.suppressOurToast) {
      return;
    }
    if (window.console && console.warn) {
      console.warn('[OUR-Queue AJAX error]', settings && settings.url, jqXHR && jqXHR.status, thrownError);
    }
  });
})(window, window.jQuery);
