var settingsStorageKey = "entrenos.site-preferences";
var sitePreferencesStorageAvailable = true;

function defaultSitePreferences() {
  return {
    fontSize: "normal",
    highContrast: false,
    reduceMotion:
      typeof window.matchMedia === "function" &&
      window.matchMedia("(prefers-reduced-motion: reduce)").matches,
    relaxedSpacing: false,
  };
}

function readSitePreferences() {
  var defaults = defaultSitePreferences();
  var stored;
  var rawPreferences;

  try {
    rawPreferences = window.localStorage.getItem(settingsStorageKey);
  } catch (error) {
    sitePreferencesStorageAvailable = false;
    console.error("Não foi possível ler as preferências salvas.", error);
    return defaults;
  }

  if (!rawPreferences) {
    return defaults;
  }

  try {
    stored = JSON.parse(rawPreferences);
  } catch (error) {
    console.error("As preferências salvas não puderam ser interpretadas.", error);
    return defaults;
  }

  if (!stored || typeof stored !== "object" || Array.isArray(stored)) {
    console.error("O formato das preferências salvas é inválido.");
    return defaults;
  }

  return {
    fontSize:
      ["normal", "large", "larger"].indexOf(stored.fontSize) !== -1
        ? stored.fontSize
        : defaults.fontSize,
    highContrast:
      typeof stored.highContrast === "boolean"
        ? stored.highContrast
        : defaults.highContrast,
    reduceMotion:
      typeof stored.reduceMotion === "boolean"
        ? stored.reduceMotion
        : defaults.reduceMotion,
    relaxedSpacing:
      typeof stored.relaxedSpacing === "boolean"
        ? stored.relaxedSpacing
        : defaults.relaxedSpacing,
  };
}

function applySitePreferences(preferences) {
  var root = document.documentElement;
  root.dataset.fontSize = preferences.fontSize;
  root.dataset.contrast = preferences.highContrast ? "high" : "normal";
  root.dataset.motion = preferences.reduceMotion ? "reduced" : "full";
  root.dataset.lineSpacing = preferences.relaxedSpacing ? "relaxed" : "normal";
}

var sitePreferences = readSitePreferences();
applySitePreferences(sitePreferences);

document.addEventListener("DOMContentLoaded", function () {
  var menuTriggers = document.querySelectorAll(".site-menu-trigger");
  var dashboardMenu = document.querySelector("#site-dashboard");

  if (menuTriggers.length && dashboardMenu) {
    function setMenuState(isOpen) {
      menuTriggers.forEach(function (trigger) {
        trigger.classList.toggle("is-open", isOpen);
        trigger.setAttribute("aria-expanded", isOpen ? "true" : "false");
        trigger.setAttribute(
          "aria-label",
          isOpen ? "Fechar menu" : "Abrir menu"
        );
      });
    }

    function lockDashboardBackground() {
      var scrollbarWidth = Math.max(
        0,
        window.innerWidth - document.documentElement.clientWidth
      );
      document.body.style.setProperty(
        "--site-dashboard-scrollbar-compensation",
        scrollbarWidth + "px"
      );
      document.body.classList.add("site-dashboard-open");
    }

    function unlockDashboardBackground() {
      document.body.classList.remove("site-dashboard-open");
      document.body.style.removeProperty(
        "--site-dashboard-scrollbar-compensation"
      );
    }

    dashboardMenu.addEventListener("show.bs.offcanvas", function () {
      setMenuState(true);
      lockDashboardBackground();
    });

    dashboardMenu.addEventListener("hide.bs.offcanvas", function () {
      setMenuState(false);
    });

    dashboardMenu.addEventListener("hidden.bs.offcanvas", function () {
      unlockDashboardBackground();
    });
  }

  var settingsPage = document.querySelector("[data-site-settings]");
  if (settingsPage) {
    var status = settingsPage.querySelector("[data-settings-status]");
    var controls = settingsPage.querySelectorAll("[data-preference]");
    var storageAvailable = sitePreferencesStorageAvailable;

    controls.forEach(function (control) {
      var preference = control.dataset.preference;
      control[control.type === "checkbox" ? "checked" : "value"] =
        sitePreferences[preference];
    });

    function saveSettings(preferences, message) {
      sitePreferences = preferences;
      applySitePreferences(sitePreferences);

      try {
        window.localStorage.setItem(
          settingsStorageKey,
          JSON.stringify(sitePreferences)
        );
        storageAvailable = true;
      } catch (error) {
        storageAvailable = false;
        console.error("Não foi possível salvar as preferências.", error);
      }

      status.textContent = storageAvailable
        ? message
        : "As alterações valem nesta página, mas o navegador não permitiu salvá-las.";
    }

    controls.forEach(function (control) {
      control.addEventListener("change", function () {
        var updatedPreferences = {};

        controls.forEach(function (setting) {
          updatedPreferences[setting.dataset.preference] =
            setting.type === "checkbox" ? setting.checked : setting.value;
        });

        saveSettings(updatedPreferences, "Preferências salvas neste navegador.");
      });
    });

    settingsPage
      .querySelector("[data-reset-settings]")
      .addEventListener("click", function () {
        var defaults = defaultSitePreferences();

        controls.forEach(function (control) {
          var preference = control.dataset.preference;
          control[control.type === "checkbox" ? "checked" : "value"] =
            defaults[preference];
        });

        saveSettings(defaults, "Preferências restauradas ao padrão.");
      });

    if (!storageAvailable) {
      status.textContent =
        "O navegador não permitiu acessar as preferências salvas.";
    }
  }

  var progressBar = document.createElement("div");
  var progressFrame = false;

  progressBar.className = "scroll-progress";
  progressBar.setAttribute("aria-hidden", "true");
  document.body.appendChild(progressBar);

  function updateScrollProgress() {
    var scrollableHeight =
      document.documentElement.scrollHeight - window.innerHeight;
    var progress =
      scrollableHeight > 0 ? window.scrollY / scrollableHeight : 0;

    document.documentElement.style.setProperty(
      "--scroll-progress",
      Math.min(progress, 1).toString()
    );
    progressFrame = false;
  }

  window.addEventListener(
    "scroll",
    function () {
      if (!progressFrame) {
        progressFrame = true;
        window.requestAnimationFrame(updateScrollProgress);
      }
    },
    { passive: true }
  );
  updateScrollProgress();

  document.documentElement.classList.add("site-motion");

  if ("IntersectionObserver" in window) {
    var animatedElements = document.querySelectorAll(
      "main > div:not(.home-page):not(.forum-page), main > section, main > div > section, " +
        "main .home-hero-copy, main .hero-illustration, main .forum-hero-copy, main .forum-hero-art, " +
        "main .forum-content-grid, main .forum-topic-card, main .forum-inspiration-card, " +
        "main .forum-guidelines, main .forum-help-card, main .forum-back-link, " +
        "main .section-heading, main .forum-section-heading, main .stories-heading, " +
        "main .support-section, " +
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
      { rootMargin: "0px", threshold: 0.05 }
    );

    animatedElements.forEach(function (element, index) {
      element.style.setProperty(
        "--motion-delay",
        Math.min(index % 5, 4) * 90 + "ms"
      );
      element.classList.add("motion-reveal");
      observer.observe(element);
    });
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

  document
    .querySelectorAll("[data-profile-image-input]")
    .forEach(function (input) {
      var previews = document.querySelectorAll(
        '[data-profile-preview="' + input.dataset.profileImageInput + '"]'
      );
      var previewUrl;

      if (!previews.length) {
        return;
      }

      input.addEventListener("change", function () {
        var file = input.files && input.files[0];
        if (!file) {
          return;
        }

        if (previewUrl) {
          window.URL.revokeObjectURL(previewUrl);
        }

        previewUrl = window.URL.createObjectURL(file);
        previews.forEach(function (preview) {
          preview.src = previewUrl;
        });
      });

      window.addEventListener("pagehide", function () {
        if (previewUrl) {
          window.URL.revokeObjectURL(previewUrl);
        }
      });
    });
});
