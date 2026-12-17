/**
 * OUR-IS Pagaraw Transparent Loading Animation Controller
 * Features:
 * - Ref-counted global overlay & top indeterminate progress bar
 * - 120ms anti-flicker show delay (fast requests never flash the overlay)
 * - Muted/disabled visual page lock state (`body.our-page-locked`) while visible
 * - Fast shrink-and-fly-away exit animation while immediately unlocking page/buttons
 * - Guaranteed cleanup on success, error, timeout, or bfcache restore
 */
(function (root, factory) {
  if (typeof module === 'object' && module.exports) {
    module.exports = factory();
  } else {
    var api = factory(root.jQuery);
    root.OurLoader = api;
    root.showLoader = function (message, options) {
      api.show(message, options);
    };
    root.hideLoader = function (force) {
      api.hide(force);
    };
  }
})(typeof window !== 'undefined' ? window : globalThis, function ($) {
  'use strict';

  var DEFAULT_MESSAGE = 'Processing, please wait...';
  var DEFAULT_SHOW_DELAY_MS = 120;
  var DEFAULT_EXIT_MS = 340;
  var DEFAULT_TIMEOUT_MS = 60000;
  var DEFAULT_BTN_TIMEOUT_MS = 90000;

  function createLoaderController(jq) {
    var count = 0;
    var visible = false;
    var exiting = false;
    var showDelayTimer = null;
    var exitTimer = null;
    var safetyTimer = null;
    var topBarCount = 0;
    var topBarTimer = null;

    function getOverlay() {
      if (!jq) return null;
      var $ov = jq('#modal-overlay').first();
      return $ov.length ? $ov : null;
    }

    function getTopProgress() {
      if (!jq) return null;
      var $bar = jq('#our-top-progress').first();
      if (!$bar.length && typeof document !== 'undefined' && document.body) {
        $bar = jq('<div id="our-top-progress" aria-hidden="true"><div class="our-top-progress-bar"></div></div>');
        jq(document.body).prepend($bar);
      }
      return $bar.length ? $bar : null;
    }

    function setPageLocked(locked) {
      if (typeof document === 'undefined' || !document.body) return;
      if (locked) {
        document.body.classList.add('our-page-locked');
        document.body.setAttribute('aria-busy', 'true');
      } else {
        document.body.classList.remove('our-page-locked');
        document.body.removeAttribute('aria-busy');
      }
    }

    function clearShowDelayTimer() {
      if (showDelayTimer !== null) {
        clearTimeout(showDelayTimer);
        showDelayTimer = null;
      }
    }

    function clearExitTimer() {
      if (exitTimer !== null) {
        clearTimeout(exitTimer);
        exitTimer = null;
      }
    }

    function clearSafetyTimer() {
      if (safetyTimer !== null) {
        clearTimeout(safetyTimer);
        safetyTimer = null;
      }
    }

    function clearTopBarTimer() {
      if (topBarTimer !== null) {
        clearTimeout(topBarTimer);
        topBarTimer = null;
      }
    }

    function topBarStart(delayMs) {
      topBarCount += 1;
      var wait = (typeof delayMs === 'number' && delayMs >= 0) ? delayMs : DEFAULT_SHOW_DELAY_MS;
      if (wait === 0) {
        clearTopBarTimer();
        var $barNow = getTopProgress();
        if ($barNow) $barNow.addClass('active');
        return topBarCount;
      }
      if (topBarTimer === null) {
        topBarTimer = setTimeout(function () {
          topBarTimer = null;
          if (topBarCount > 0) {
            var $bar = getTopProgress();
            if ($bar) $bar.addClass('active');
          }
        }, wait);
      }
      return topBarCount;
    }

    function topBarStop(force) {
      if (force === true) {
        topBarCount = 0;
      } else {
        topBarCount = Math.max(0, topBarCount - 1);
      }
      if (topBarCount === 0) {
        clearTopBarTimer();
        var $bar = getTopProgress();
        if ($bar) $bar.removeClass('active');
      }
      return topBarCount;
    }

    function setOverlayMessage(message) {
      if (!jq) return;
      var $label = jq('#our-loader-text');
      if (!$label.length) return;
      if (message === false) {
        $label.text('').hide();
        return;
      }
      var text = (typeof message === 'string' && message.trim() !== '') ? message.trim() : DEFAULT_MESSAGE;
      $label.text(text).show();
    }

    function revealOverlayNow() {
      clearExitTimer();
      exiting = false;
      visible = true;
      setPageLocked(true);
      var $ov = getOverlay();
      if ($ov) {
        $ov.removeClass('is-exiting').addClass('active').css('display', '');
      }
    }

    function finishExitNow() {
      clearExitTimer();
      exiting = false;
      var $ov = getOverlay();
      if ($ov) {
        $ov.removeClass('active is-exiting').css('display', '');
      }
      setOverlayMessage(DEFAULT_MESSAGE);
    }

    function show(message, options) {
      options = options || {};
      count += 1;

      // Cancel any in-flight fly-away exit immediately if a new request starts
      if (exiting) {
        clearExitTimer();
        exiting = false;
        var $ovReset = getOverlay();
        if ($ovReset) {
          $ovReset.removeClass('is-exiting');
        }
      }

      setOverlayMessage(message);

      // Mark aria-busy immediately for assistive tech
      if (typeof document !== 'undefined' && document.body) {
        document.body.setAttribute('aria-busy', 'true');
      }

      var delayMs = options.immediate === true
        ? 0
        : ((typeof options.delayMs === 'number' && options.delayMs >= 0) ? options.delayMs : DEFAULT_SHOW_DELAY_MS);

      topBarStart(delayMs);

      if (visible || delayMs === 0) {
        clearShowDelayTimer();
        revealOverlayNow();
      } else if (showDelayTimer === null) {
        showDelayTimer = setTimeout(function () {
          showDelayTimer = null;
          if (count > 0) {
            revealOverlayNow();
          }
        }, delayMs);
      }

      clearSafetyTimer();
      var timeoutMs = (typeof options.timeoutMs === 'number' && options.timeoutMs > 0)
        ? options.timeoutMs
        : DEFAULT_TIMEOUT_MS;

      safetyTimer = setTimeout(function () {
        reset();
      }, timeoutMs);

      return count;
    }

    function hide(force, options) {
      options = options || {};
      if (force === true) {
        count = 0;
      } else {
        count = Math.max(0, count - 1);
      }

      topBarStop(force === true);

      if (count === 0) {
        clearShowDelayTimer();
        clearSafetyTimer();

        // Always unlock the page immediately so users are never blocked during exit
        setPageLocked(false);

        var wasVisible = visible;
        visible = false;

        if (wasVisible && options.immediate !== true) {
          exiting = true;
          var $ov = getOverlay();
          if ($ov) {
            $ov.removeClass('active').addClass('is-exiting').css('display', '');
          }
          clearExitTimer();
          var exitMs = (typeof options.exitMs === 'number' && options.exitMs >= 0) ? options.exitMs : DEFAULT_EXIT_MS;
          exitTimer = setTimeout(function () {
            if (count === 0) {
              finishExitNow();
            }
          }, exitMs);
        } else {
          finishExitNow();
        }
      }

      return count;
    }

    function reset() {
      topBarStop(true);
      return hide(true, { immediate: true });
    }

    function btnStart(btn, loadingText, options) {
      if (!jq || !btn) return true;
      var $btn = jq(btn);
      if (!$btn.length) return true;
      if ($btn.attr('data-our-busy') === '1' || $btn.prop('disabled')) {
        return false;
      }

      options = options || {};
      var label = (typeof loadingText === 'string' && loadingText.trim() !== '') ? loadingText.trim() : 'Processing...';
      $btn.data('our-orig-html', $btn.html());
      $btn.attr('data-our-busy', '1');
      $btn.attr('aria-busy', 'true');
      $btn.addClass('our-btn-busy');
      $btn.prop('disabled', true);

      var escapedLabel = jq('<span>').text(label).html();
      $btn.html('<span class="our-btn-spinner" aria-hidden="true"></span><span>' + escapedLabel + '</span>');

      if (options.topBar !== false) {
        $btn.data('our-btn-topbar', true);
        topBarStart(typeof options.delayMs === 'number' ? options.delayMs : DEFAULT_SHOW_DELAY_MS);
      }

      var prevTimer = $btn.data('our-btn-timer');
      if (prevTimer) {
        clearTimeout(prevTimer);
      }
      var timeoutMs = (typeof options.timeoutMs === 'number' && options.timeoutMs > 0)
        ? options.timeoutMs
        : DEFAULT_BTN_TIMEOUT_MS;
      var timerId = setTimeout(function () {
        btnStop($btn);
      }, timeoutMs);
      $btn.data('our-btn-timer', timerId);

      return true;
    }

    function btnStop(btn) {
      if (!jq || !btn) return;
      var $btn = jq(btn);
      if (!$btn.length) return;

      var timerId = $btn.data('our-btn-timer');
      if (timerId) {
        clearTimeout(timerId);
        $btn.removeData('our-btn-timer');
      }

      if ($btn.data('our-btn-topbar')) {
        $btn.removeData('our-btn-topbar');
        topBarStop(false);
      }

      var origHtml = $btn.data('our-orig-html');
      if (typeof origHtml !== 'undefined') {
        $btn.html(origHtml);
        $btn.removeData('our-orig-html');
      }

      $btn.removeAttr('data-our-busy');
      $btn.removeAttr('aria-busy');
      $btn.removeClass('our-btn-busy');
      $btn.prop('disabled', false);
    }

    function modalStart(modal, message, options) {
      if (!jq || !modal) return;
      options = options || {};
      var $modal = jq(modal);
      var $content = $modal.find('.modal-content').first();
      if (!$content.length) return;

      var text = (typeof message === 'string' && message.trim() !== '') ? message.trim() : DEFAULT_MESSAGE;
      $content.addClass('our-modal-is-loading').attr('aria-busy', 'true');
      topBarStart(typeof options.delayMs === 'number' ? options.delayMs : DEFAULT_SHOW_DELAY_MS);

      var prevTimer = $content.data('our-modal-delay-timer');
      if (prevTimer) {
        clearTimeout(prevTimer);
        $content.removeData('our-modal-delay-timer');
      }

      var delayMs = options.immediate === true
        ? 0
        : ((typeof options.delayMs === 'number' && options.delayMs >= 0) ? options.delayMs : DEFAULT_SHOW_DELAY_MS);

      function renderOverlay() {
        if (!$content.hasClass('our-modal-is-loading')) return;
        var $ov = $content.children('.our-modal-loading-overlay');
        if (!$ov.length) {
          var escapedText = jq('<span>').text(text).html();
          $ov = jq(
            '<div class="our-modal-loading-overlay" role="status" aria-live="polite">' +
              '<div class="our-modal-loading-pill">' +
                '<span class="our-spinner-ring our-spinner-ring-sm" aria-hidden="true"></span>' +
                '<span class="our-modal-loading-text">' + escapedText + '</span>' +
              '</div>' +
            '</div>'
          );
          $content.append($ov);
        } else {
          $ov.find('.our-modal-loading-text').text(text);
          $ov.show();
        }
      }

      if (delayMs === 0) {
        renderOverlay();
      } else {
        $content.data('our-modal-delay-timer', setTimeout(function () {
          $content.removeData('our-modal-delay-timer');
          renderOverlay();
        }, delayMs));
      }
    }

    function modalStop(modal) {
      if (!jq || !modal) return;
      var $modal = jq(modal);
      var $content = $modal.find('.modal-content').first();
      if (!$content.length) return;

      var delayTimer = $content.data('our-modal-delay-timer');
      if (delayTimer) {
        clearTimeout(delayTimer);
        $content.removeData('our-modal-delay-timer');
      }

      $content.removeClass('our-modal-is-loading').removeAttr('aria-busy');
      $content.children('.our-modal-loading-overlay').remove();
      topBarStop(false);
    }

    function inlineHtml(message) {
      var text = (typeof message === 'string' && message.trim() !== '') ? message.trim() : 'Loading...';
      var safe = text
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
      return '<span class="our-inline-loading" role="status" aria-live="polite">' +
        '<span class="our-spinner-ring our-spinner-ring-sm" aria-hidden="true"></span>' +
        '<span>' + safe + '</span></span>';
    }

    function getActiveCount() {
      return count;
    }

    function isVisible() {
      return visible;
    }

    function isExiting() {
      return exiting;
    }

    function getTopBarCount() {
      return topBarCount;
    }

    return {
      DEFAULT_SHOW_DELAY_MS: DEFAULT_SHOW_DELAY_MS,
      DEFAULT_EXIT_MS: DEFAULT_EXIT_MS,
      show: show,
      hide: hide,
      reset: reset,
      topBarStart: topBarStart,
      topBarStop: topBarStop,
      btnStart: btnStart,
      btnStop: btnStop,
      modalStart: modalStart,
      modalStop: modalStop,
      inlineHtml: inlineHtml,
      getActiveCount: getActiveCount,
      isVisible: isVisible,
      isExiting: isExiting,
      getTopBarCount: getTopBarCount,
      create: createLoaderController
    };
  }

  var instance = createLoaderController($);

  if ($) {
    // Upgrade DataTables global processing indicator
    if ($.fn && $.fn.dataTable && $.fn.dataTable.defaults) {
      $.fn.dataTable.defaults.language = $.fn.dataTable.defaults.language || {};
      $.fn.dataTable.defaults.language.processing =
        '<span class="our-dt-spinner" role="status" aria-live="polite">' +
          '<span class="our-spinner-ring our-spinner-ring-sm" aria-hidden="true"></span>' +
          '<span>Loading records...</span>' +
        '</span>';
    }

    // Automatic subtle top progress bar for any jQuery AJAX activity (with 120ms anti-flicker delay)
    $(document).on('ajaxStart', function () {
      instance.topBarStart(DEFAULT_SHOW_DELAY_MS);
    });
    $(document).on('ajaxStop', function () {
      instance.topBarStop(false);
    });

    // Automatic double-submit guard for forms opted in with data-our-loading or .our-loading-form
    $(document).on('submit', 'form[data-our-loading], form.our-loading-form', function (e) {
      var $form = $(this);
      if ($form.attr('data-our-submitting') === '1') {
        e.preventDefault();
        return false;
      }
      $form.attr('data-our-submitting', '1');
      var $submitBtn = $form.find('button[type="submit"], input[type="submit"]').first();
      var loadingLabel = $form.attr('data-our-loading-text') || 'Submitting...';
      if ($submitBtn.length && $submitBtn.is('button')) {
        instance.btnStart($submitBtn, loadingLabel);
      }
    });

    // Ensure overlays, page lock, top progress bar, & busy buttons clean up on bfcache restore
    if (typeof window !== 'undefined' && window.addEventListener) {
      window.addEventListener('pageshow', function () {
        instance.reset();
        $('button[data-our-busy="1"]').each(function () {
          instance.btnStop(this);
        });
        $('.modal').each(function () {
          instance.modalStop(this);
        });
        $('form[data-our-submitting="1"]').removeAttr('data-our-submitting');
      });
    }
  }

  return instance;
});
