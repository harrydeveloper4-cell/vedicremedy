
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/slick.min.js') }}"></script>
    <script src="{{ asset('js/fontawesome.js') }}"></script>
    <script src="{{ asset('js/custom.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Google reCAPTCHA v2 -->
    <script type="text/javascript">
      var onReCaptchaLoad = function() {
        var renderWidgets = function() {
          var elements = document.querySelectorAll('.g-recaptcha');
          elements.forEach(function(el) {
            if (!el.hasChildNodes()) {
              var siteKey = el.getAttribute('data-sitekey');
              if (siteKey) {
                grecaptcha.render(el, {
                  'sitekey': siteKey
                });
              }
            }
          });
        };

        if (document.readyState === 'loading') {
          document.addEventListener('DOMContentLoaded', renderWidgets);
        } else {
          renderWidgets();
        }
      };
    </script>
    <script src="https://www.google.com/recaptcha/api.js?onload=onReCaptchaLoad&render=explicit" async defer></script>

  </body>
</html>
