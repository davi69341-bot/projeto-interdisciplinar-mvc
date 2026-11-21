document.addEventListener("DOMContentLoaded", function () {
  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  if (!reduceMotion) {
    document.documentElement.classList.add("site-motion");

    if ("IntersectionObserver" in window) {
      var animatedElements = document.querySelectorAll(
        "main > div:not(.home-page):not(.forum-page), main > section, main > div > section, " +
          "main .home-hero-copy, main .hero-illustration, main .forum-hero-copy, main .forum-hero-art, " +
          "main .forum-content-grid, main .forum-topic-card, main .forum-welcome-card, " +
          "main .forum-guidelines, main .forum-help-card, main .forum-back-link, " +
          "main .signup-intro, main .signup-card, main .login-intro, main .login-card, " +
          "main .femicide-detail, main .value-card, main .support-card, main .card"
      );
      var observer = new IntersectionObserver(
        function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) {
              entry.target.classList.add("is-visible");
              observer.unobserve(entry.target);
            }
          });
        },
        { rootMargin: "0px 0px -6% 0px", threshold: 0.08 }
      );

      animatedElements.forEach(function (element, index) {
        element.style.setProperty("--motion-delay", Math.min(index % 5, 4) * 65 + "ms");
        element.classList.add("motion-reveal");
        observer.observe(element);
      });
    }
  }

  var form = document.querySelector("form[data-validate]");
  if (form) {
    form.addEventListener("submit", function (ev) {
      var email = form.querySelector('[name="email"]');
      if (email && email.value.indexOf("@") === -1) {
        ev.preventDefault();
        alert("Informe um e-mail válido.");
        email.focus();
      }
    });
  }
});
