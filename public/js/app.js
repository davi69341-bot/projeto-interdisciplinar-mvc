// Preferências de apresentação e acessibilidade persistidas neste navegador.
var settingsStorageKey = "entrenos.site-preferences";
var sitePreferencesStorageAvailable = true;

// Valores padrão usados quando ainda não há preferências salvas ou legíveis.
function defaultSitePreferences() {
  return {
    theme: "system",
    fontSize: "normal",
    highContrast: false,
    reduceMotion:
      typeof window.matchMedia === "function" &&
      window.matchMedia("(prefers-reduced-motion: reduce)").matches,
    relaxedSpacing: false,
  };
}

// Lê, valida e completa os valores armazenados antes de usá-los na interface.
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
    theme:
      ["system", "light", "dark"].indexOf(stored.theme) !== -1
        ? stored.theme
        : defaults.theme,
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

// Aplica preferências como atributos no documento para o CSS e Bootstrap consumirem.
function applySitePreferences(preferences) {
  var root = document.documentElement;
  var prefersDark =
    typeof window.matchMedia === "function" &&
    window.matchMedia("(prefers-color-scheme: dark)").matches;
  var theme =
    preferences.theme === "system"
      ? prefersDark
        ? "dark"
        : "light"
      : preferences.theme;

  root.dataset.theme = theme;
  root.dataset.bsTheme = theme;
  root.dataset.fontSize = preferences.fontSize;
  root.dataset.contrast = preferences.highContrast ? "high" : "normal";
  root.dataset.motion = preferences.reduceMotion ? "reduced" : "full";
  root.dataset.lineSpacing = preferences.relaxedSpacing ? "relaxed" : "normal";
}

var sitePreferences = readSitePreferences();
applySitePreferences(sitePreferences);

// Mantém o tema sincronizado com o sistema quando essa opção está selecionada.
if (typeof window.matchMedia === "function") {
  var systemThemeQuery = window.matchMedia("(prefers-color-scheme: dark)");
  var updateSystemTheme = function () {
    if (sitePreferences.theme === "system") {
      applySitePreferences(sitePreferences);
    }
  };

  if (typeof systemThemeQuery.addEventListener === "function") {
    systemThemeQuery.addEventListener("change", updateSystemTheme);
  } else if (typeof systemThemeQuery.addListener === "function") {
    systemThemeQuery.addListener(updateSystemTheme);
  }
}

document.addEventListener("DOMContentLoaded", function () {
  // Mantém a faixa de ações do tópico independente do formulário de edição.
  document.addEventListener("click", function (event) {
    var target = event.target;
    if (!target || typeof target.closest !== "function") {
      return;
    }

    var editToggle = target.closest("[data-forum-topic-edit-toggle]");
    if (!editToggle) {
      return;
    }

    var form = document.getElementById(
      editToggle.getAttribute("aria-controls")
    );
    if (!form) {
      console.error("O formulário de edição do tópico não foi encontrado.");
      return;
    }

    event.preventDefault();
    var isExpanded = editToggle.getAttribute("aria-expanded") === "true";
    editToggle.setAttribute("aria-expanded", isExpanded ? "false" : "true");
    form.hidden = isExpanded;

    if (isExpanded) {
      editToggle.focus();
      return;
    }

    form.scrollIntoView({
      behavior: sitePreferences.reduceMotion ? "auto" : "smooth",
      block: "nearest",
    });
    var title = form.querySelector('input[name="titulo"]');
    if (title) {
      title.focus({ preventScroll: true });
    }
  });

  // Atualiza curtidas sem recarregar a página; o POST HTML segue como fallback sem JavaScript.
  document.addEventListener("submit", function (event) {
    var target = event.target;
    if (!target || typeof target.closest !== "function") {
      return;
    }

    var likeForm = target.closest("[data-forum-like-form]");
    if (
      !likeForm ||
      typeof window.fetch !== "function" ||
      typeof window.FormData !== "function"
    ) {
      return;
    }

    var likeButton = likeForm.querySelector(".forum-comment-action");
    var likeLabel = likeForm.querySelector("[data-forum-like-label]");
    var likeCount = likeForm.querySelector("[data-forum-like-count]");
    var likeStatus = likeForm.querySelector("[data-forum-like-status]");
    if (!likeButton || !likeLabel || !likeCount || !likeStatus) {
      console.error("O formulário de curtida está incompleto.");
      return;
    }

    event.preventDefault();
    if (likeForm.dataset.likeSubmitting === "true") {
      return;
    }

    likeForm.dataset.likeSubmitting = "true";
    likeForm.setAttribute("aria-busy", "true");
    likeButton.disabled = true;
    likeStatus.hidden = true;
    likeStatus.textContent = "";

    function finishLikeRequest() {
      likeButton.disabled = false;
      likeForm.removeAttribute("aria-busy");
      delete likeForm.dataset.likeSubmitting;
    }

    window.fetch(likeForm.action, {
      method: "POST",
      credentials: "same-origin",
      headers: { Accept: "application/json" },
      body: new window.FormData(likeForm),
    })
      .then(function (response) {
        return response.json().then(function (payload) {
          if (!response.ok) {
            throw new Error(
              payload && payload.error
                ? payload.error
                : "Não foi possível atualizar a curtida."
            );
          }
          if (
            !payload ||
            typeof payload.liked !== "boolean" ||
            !Number.isInteger(payload.likeCount) ||
            payload.likeCount < 0
          ) {
            throw new Error("A resposta da curtida está incompleta.");
          }
          return payload;
        });
      })
      .then(function (payload) {
        likeButton.classList.toggle("is-liked", payload.liked);
        likeButton.setAttribute(
          "aria-pressed",
          payload.liked ? "true" : "false"
        );
        likeLabel.textContent = payload.liked ? "Curtido" : "Curtir";
        likeCount.textContent = String(payload.likeCount);
        finishLikeRequest();
      })
      .catch(function (error) {
        console.error("Não foi possível atualizar a curtida.", error);
        likeStatus.textContent =
          "Não foi possível atualizar a curtida. Tente novamente.";
        likeStatus.hidden = false;
        finishLikeRequest();
      });
  });

  // Prepara busca de contatos e abertura/fechamento do painel de conversa.
  var communityChatWidget = document.querySelector(".community-chat-widget");
  if (communityChatWidget && communityChatWidget.parentNode !== document.body) {
    document.body.appendChild(communityChatWidget);
  }

  var communityContactSearch = document.querySelector(
    "[data-community-contact-search]"
  );
  var communityChatContacts = document.querySelectorAll(
    "[data-community-chat-contact]"
  );
  var noCommunityChatResults = document.querySelector(
    ".community-chat-no-results"
  );

  if (communityContactSearch && communityChatContacts.length) {
    communityContactSearch.addEventListener("input", function () {
      var query = communityContactSearch.value.trim().toLocaleLowerCase("pt-BR");
      var visibleContacts = 0;

      communityChatContacts.forEach(function (contact) {
        var matches = contact.dataset.contactName
          .toLocaleLowerCase("pt-BR")
          .indexOf(query) !== -1;
        contact.hidden = !matches;
        if (matches) {
          visibleContacts += 1;
        }
      });

      if (noCommunityChatResults) {
        noCommunityChatResults.hidden = visibleContacts > 0;
      }
    });
  }

  var communityChatLauncher = document.querySelector(
    "[data-community-chat-toggle]"
  );
  var communityChatPanel = document.querySelector("#community-chat-panel");
  var communityChatContent = document.querySelector("#community-chat-content");

  if (communityChatLauncher && communityChatPanel) {
    function setCommunityChatOpen(isOpen, focusSearch) {
      communityChatPanel.classList.toggle("is-open", isOpen);
      communityChatLauncher.setAttribute(
        "aria-expanded",
        isOpen ? "true" : "false"
      );
      if (communityChatContent) {
        communityChatContent.setAttribute(
          "aria-hidden",
          isOpen ? "false" : "true"
        );
        if (isOpen) {
          communityChatContent.removeAttribute("inert");
        } else {
          communityChatContent.setAttribute("inert", "");
        }
      }

      if (isOpen) {
        window.requestAnimationFrame(function () {
          var messages = communityChatPanel.querySelector(
            ".community-chat-messages"
          );
          if (messages) {
            messages.scrollTop = messages.scrollHeight;
          }

          if (focusSearch && communityContactSearch) {
            communityContactSearch.focus();
          }
        });
      } else if (window.location.hash === "#community-chat") {
        window.history.replaceState(
          null,
          "",
          window.location.pathname + window.location.search
        );
      }
    }

    communityChatLauncher.addEventListener("click", function () {
      setCommunityChatOpen(
        !communityChatPanel.classList.contains("is-open"),
        true
      );
    });

    document.addEventListener("keydown", function (event) {
      if (
        event.key === "Escape" &&
        communityChatPanel.classList.contains("is-open")
      ) {
        setCommunityChatOpen(false, false);
        communityChatLauncher.focus();
      }
    });

    if (window.location.hash === "#community-chat") {
      setCommunityChatOpen(true, false);
    }
  }

  // Alterna conversas, controla mensagens não lidas e permite ajustar a largura do chat.
  var communityChatConversation = document.querySelector(
    ".community-chat-conversation"
  );
  var communityChatBody = document.querySelector(".community-chat-body");
  var communityChatSidebar = document.querySelector(".community-chat-sidebar");
  var communityChatResizer = document.querySelector(
    "[data-community-chat-resizer]"
  );
  var communityChatSwitchError = document.querySelector(
    "[data-community-chat-error]"
  );
  var communityChatRequestId = 0;

  if (communityChatBody && communityChatSidebar && communityChatResizer) {
    var minimumSidebarWidth = 125;
    var minimumConversationWidth = 190;
    var resizerWidth = 8;

    function setCommunityChatSidebarWidth(width) {
      var bodyWidth = communityChatBody.getBoundingClientRect().width;
      var maximumSidebarWidth = Math.max(
        minimumSidebarWidth,
        Math.min(280, bodyWidth - minimumConversationWidth - resizerWidth)
      );
      var clampedWidth = Math.max(
        minimumSidebarWidth,
        Math.min(maximumSidebarWidth, width)
      );

      communityChatBody.style.setProperty(
        "--community-chat-sidebar-width",
        clampedWidth + "px"
      );
      communityChatResizer.setAttribute(
        "aria-valuemax",
        String(Math.round(maximumSidebarWidth))
      );
      communityChatResizer.setAttribute(
        "aria-valuenow",
        String(Math.round(clampedWidth))
      );
    }

    if (communityChatResizer.offsetWidth > 0) {
      setCommunityChatSidebarWidth(
        communityChatSidebar.getBoundingClientRect().width
      );
    }

    communityChatResizer.addEventListener("pointerdown", function (event) {
      if (event.button !== 0 || communityChatResizer.offsetWidth === 0) {
        return;
      }

      event.preventDefault();
      communityChatResizer.setPointerCapture(event.pointerId);
      communityChatResizer.classList.add("is-resizing");
      var bodyLeft = communityChatBody.getBoundingClientRect().left;
      setCommunityChatSidebarWidth(event.clientX - bodyLeft);
    });

    communityChatResizer.addEventListener("pointermove", function (event) {
      if (!communityChatResizer.hasPointerCapture(event.pointerId)) {
        return;
      }

      var bodyLeft = communityChatBody.getBoundingClientRect().left;
      setCommunityChatSidebarWidth(event.clientX - bodyLeft);
    });

    function finishCommunityChatResize(event) {
      if (communityChatResizer.hasPointerCapture(event.pointerId)) {
        communityChatResizer.releasePointerCapture(event.pointerId);
      }
      communityChatResizer.classList.remove("is-resizing");
    }

    communityChatResizer.addEventListener(
      "pointerup",
      finishCommunityChatResize
    );
    communityChatResizer.addEventListener(
      "pointercancel",
      finishCommunityChatResize
    );

    communityChatResizer.addEventListener("keydown", function (event) {
      if (event.key !== "ArrowLeft" && event.key !== "ArrowRight") {
        return;
      }

      event.preventDefault();
      var step = event.shiftKey ? 30 : 12;
      var currentWidth = communityChatSidebar.getBoundingClientRect().width;
      setCommunityChatSidebarWidth(
        currentWidth + (event.key === "ArrowRight" ? step : -step)
      );
    });
  }

  function updateCommunityChatUnread(total) {
    if (!communityChatLauncher) {
      return;
    }

    var badge = communityChatLauncher.querySelector(
      ".community-chat-launcher-unread"
    );
    if (total > 0) {
      if (!badge) {
        badge = document.createElement("span");
        badge.className = "community-chat-launcher-unread";
        var chevron = communityChatLauncher.querySelector(
          ".community-chat-launcher-chevron"
        );
        communityChatLauncher.insertBefore(badge, chevron);
      }
      badge.setAttribute("aria-label", total + " mensagens não lidas");
      badge.textContent = total;
    } else if (badge) {
      badge.remove();
    }
  }

  if (communityChatConversation) {
    communityChatContacts.forEach(function (contact) {
      contact.addEventListener("click", function (event) {
        if (
          event.button !== 0 ||
          event.metaKey ||
          event.ctrlKey ||
          event.shiftKey ||
          event.altKey
        ) {
          return;
        }

        event.preventDefault();
        var requestId = ++communityChatRequestId;
        if (contact.classList.contains("is-active")) {
          communityChatConversation.setAttribute("aria-busy", "false");
          return;
        }

        var conversationUrl = contact.dataset.communityConversationUrl;
        if (!conversationUrl || typeof window.fetch !== "function") {
          window.location.href = contact.href;
          return;
        }

        communityChatConversation.setAttribute("aria-busy", "true");
        if (communityChatSwitchError) {
          communityChatSwitchError.hidden = true;
        }

        window.fetch(conversationUrl, {
          headers: { Accept: "application/json" },
          credentials: "same-origin"
        })
          .then(function (response) {
            return response.json().then(function (data) {
              if (!response.ok) {
                throw new Error(data.error || "Não foi possível abrir a conversa.");
              }
              return data;
            });
          })
          .then(function (data) {
            if (requestId !== communityChatRequestId) {
              return;
            }
            if (typeof data.conversationHtml !== "string") {
              throw new Error("A resposta da conversa está incompleta.");
            }

            communityChatConversation.innerHTML = data.conversationHtml;
            communityChatConversation.setAttribute("aria-busy", "false");
            communityChatContacts.forEach(function (chatContact) {
              chatContact.classList.toggle("is-active", chatContact === contact);
            });
            var contactUnread = contact.querySelector(".community-chat-unread");
            if (contactUnread) {
              contactUnread.remove();
            }
            updateCommunityChatUnread(Number(data.unreadTotal) || 0);
            window.history.replaceState(null, "", contact.href);

            if (communityChatSwitchError) {
              communityChatSwitchError.hidden = true;
            }
            var messages = communityChatConversation.querySelector(
              ".community-chat-messages"
            );
            if (messages) {
              messages.scrollTop = messages.scrollHeight;
            }
          })
          .catch(function (error) {
            if (requestId !== communityChatRequestId) {
              return;
            }
            communityChatConversation.setAttribute("aria-busy", "false");
            console.error("Não foi possível carregar a conversa.", error);
            if (communityChatSwitchError) {
              communityChatSwitchError.textContent =
                "Não foi possível abrir esta conversa. Tente novamente.";
              communityChatSwitchError.hidden = false;
            }
          });
      });
    });
  }

  var communityChatMessages = document.querySelector(
    ".community-chat-messages"
  );
  if (communityChatMessages) {
    communityChatMessages.scrollTop = communityChatMessages.scrollHeight;
  }

  // Redimensiona o campo de composição de mensagem conforme o texto digitado.
  function resizeCommunityChatComposer(textarea) {
    textarea.style.height = "auto";
    var maxHeight = parseFloat(window.getComputedStyle(textarea).maxHeight);
    var contentHeight = textarea.scrollHeight;
    textarea.style.height = Math.min(contentHeight, maxHeight) + "px";
    textarea.style.overflowY = contentHeight > maxHeight ? "auto" : "hidden";
  }

  document
    .querySelectorAll(".community-chat-compose textarea")
    .forEach(resizeCommunityChatComposer);

  document.addEventListener("input", function (event) {
    if (event.target.matches(".community-chat-compose textarea")) {
      resizeCommunityChatComposer(event.target);
    }
  });

  // Sincroniza o botão de menu com o painel lateral e bloqueia a rolagem de fundo.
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
      if (window.innerWidth > document.documentElement.clientWidth) {
        document.documentElement.classList.add(
          "site-dashboard-scrollbar-stable"
        );
      }
      document.body.classList.add("site-dashboard-open");
    }

    function unlockDashboardBackground() {
      document.body.classList.remove("site-dashboard-open");
      document.documentElement.classList.remove(
        "site-dashboard-scrollbar-stable"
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

  // Inicializa os controles de acessibilidade e salva as alterações no navegador.
  var settingsPage = document.querySelector("[data-site-settings]");
  if (settingsPage) {
    var status = settingsPage.querySelector("[data-settings-status]");
    var controls = settingsPage.querySelectorAll("[data-preference]");
    var storageAvailable = sitePreferencesStorageAvailable;

    controls.forEach(function (control) {
      var preference = control.dataset.preference;
      if (control.type === "radio") {
        control.checked = control.value === sitePreferences[preference];
      } else {
        control[control.type === "checkbox" ? "checked" : "value"] =
          sitePreferences[preference];
      }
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
          if (setting.type === "radio") {
            if (setting.checked) {
              updatedPreferences[setting.dataset.preference] = setting.value;
            }
          } else {
            updatedPreferences[setting.dataset.preference] =
              setting.type === "checkbox" ? setting.checked : setting.value;
          }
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
          if (control.type === "radio") {
            control.checked = control.value === defaults[preference];
          } else {
            control[control.type === "checkbox" ? "checked" : "value"] =
              defaults[preference];
          }
        });

        saveSettings(defaults, "Preferências restauradas ao padrão.");
      });

    if (!storageAvailable) {
      status.textContent =
        "O navegador não permitiu acessar as preferências salvas.";
    }
  }

  // Atualiza o indicador de rolagem e revela elementos conforme entram na tela.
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
      "main > div:not(.home-page):not(.forum-page):not(.site-page-ornaments), main > section, " +
        "main > div > section:not(.forum-content-grid):not(.forum-inspiration-section), " +
        "main :is(section, article, aside, [class*='-card'], [class*='-panel'], " +
        "[class*='-note'], [class*='-banner'], [class*='-detail'], [class*='-result'], " +
        "[class*='-empty'], [class*='-heading'], [class*='-intro'], [class*='-button'], " +
        "[class*='-action'], [class*='-link'], button, .btn), " +
        "main .home-hero-copy, main .hero-illustration, main .forum-hero-copy, main .forum-hero-art, " +
        "main .forum-topic-card, main .forum-topic-compose, main .forum-comments-empty, " +
        "main .forum-inspiration-card, main .forum-inspiration-heading, " +
        "main .forum-back-link, " +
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

  // Faz links de orientação do fórum focarem e rolarem até o campo correspondente.
  document.addEventListener("click", function (event) {
    var link = event.target.closest(
      '.forum-safety-note a[href="#topico-anonimo"], ' +
        '.forum-writing-prompt a[href="#topico-titulo"]'
    );

    if (!link) {
      return;
    }

    var target = document.getElementById(link.hash.slice(1));
    if (!target) {
      return;
    }

    event.preventDefault();

    if (window.location.hash !== link.hash) {
      window.history.pushState(null, "", link.hash);
    }

    if (typeof target.focus === "function") {
      target.focus({ preventScroll: true });
    }

    var scrollTarget =
      target.closest(".forum-anonymous-option") || target;
    scrollTarget.scrollIntoView({
      behavior: sitePreferences.reduceMotion ? "auto" : "smooth",
      block: "center",
    });
  });

  // Carrega lotes de tópicos via JSON e conserva um link HTML como alternativa.
  var forumLoadMoreButton = document.querySelector("[data-forum-load-more]");
  if (forumLoadMoreButton) {
    var forumTopicList = document.querySelector("#forum-topic-list");
    var forumTopicResults = forumTopicList
      ? forumTopicList.closest(".forum-topic-results")
      : null;
    var forumProgress = document.querySelector(".forum-load-progress");
    var forumProgressCopy = document.querySelector("[data-forum-progress-copy]");
    var forumLoadMoreStatus = document.querySelector(
      "[data-forum-load-more-status]"
    );
    var forumLoadMoreLabel = forumLoadMoreButton.querySelector(
      "[data-forum-load-more-label]"
    );
    var forumLoadMoreCount = forumLoadMoreButton.querySelector(
      "[data-forum-load-more-count]"
    );
    var forumLoadMoreIcon = forumLoadMoreButton.querySelector(
      ".forum-load-more-icon i"
    );
    var forumProgressFill = forumProgress
      ? forumProgress.querySelector("span")
      : null;

    if (
      !forumTopicList ||
      !forumTopicResults ||
      !forumProgress ||
      !forumProgressCopy ||
      !forumLoadMoreStatus ||
      !forumLoadMoreLabel ||
      !forumLoadMoreCount ||
      !forumLoadMoreIcon ||
      !forumProgressFill
    ) {
      console.error("Os controles de carregamento do fórum estão incompletos.");
    } else {
      function markForumLoadMoreFailed(message, error) {
        console.error("Não foi possível carregar mais tópicos do fórum.", error);
        forumLoadMoreButton.dataset.loadFailed = "true";
        forumLoadMoreButton.classList.remove("is-loading");
        forumLoadMoreButton.removeAttribute("aria-busy");
        forumLoadMoreLabel.textContent = "Abrir a próxima página";
        forumLoadMoreCount.textContent = "Continuar sem carregamento dinâmico";
        forumLoadMoreStatus.textContent =
          message + " Clique novamente para abrir a próxima página.";
      }

      forumLoadMoreButton.addEventListener("click", function (event) {
        if (forumLoadMoreButton.dataset.complete === "true") {
          event.preventDefault();
          return;
        }

        if (forumLoadMoreButton.dataset.loadFailed === "true") {
          return;
        }

        event.preventDefault();
        if (forumLoadMoreButton.getAttribute("aria-busy") === "true") {
          return;
        }

        var nextUrl;
        try {
          nextUrl = new URL(
            forumLoadMoreButton.dataset.nextPage,
            window.location.href
          );
        } catch (error) {
          markForumLoadMoreFailed(
            "O endereço para carregar os tópicos é inválido.",
            error
          );
          return;
        }

        if (nextUrl.origin !== window.location.origin) {
          markForumLoadMoreFailed(
            "O endereço para carregar os tópicos não é confiável.",
            new Error("A URL de carregamento não pertence a este site.")
          );
          return;
        }

        forumLoadMoreButton.setAttribute("aria-busy", "true");
        forumLoadMoreButton.classList.add("is-loading");
        forumLoadMoreStatus.textContent = "Buscando novas conversas...";

        fetch(nextUrl.toString(), {
          credentials: "same-origin",
          headers: { Accept: "application/json" },
        })
          .then(function (response) {
            return response.json().then(function (payload) {
              if (!response.ok) {
                throw new Error(
                  payload && payload.error
                    ? payload.error
                    : "O servidor não conseguiu carregar os tópicos."
                );
              }
              return payload;
            });
          })
          .then(function (payload) {
            if (
              !payload ||
              typeof payload.html !== "string" ||
              !Number.isInteger(payload.loaded) ||
              !Number.isInteger(payload.total) ||
              typeof payload.hasMore !== "boolean" ||
              (payload.hasMore &&
                (typeof payload.nextUrl !== "string" ||
                  typeof payload.fallbackUrl !== "string"))
            ) {
              throw new Error("A resposta do fórum tem um formato inválido.");
            }

            var template = document.createElement("template");
            template.innerHTML = payload.html;
            var newCards = Array.prototype.slice.call(
              template.content.querySelectorAll(".forum-topic-card")
            );
            var loadedBefore = parseInt(
              forumProgress.getAttribute("aria-valuenow"),
              10
            );
            if (
              !newCards.length ||
              payload.loaded <= loadedBefore ||
              payload.loaded > payload.total
            ) {
              throw new Error("O servidor não retornou novos tópicos válidos.");
            }

            newCards.forEach(function (card) {
              card.classList.add("forum-topic-card--new");
            });
            forumTopicList.appendChild(template.content);

            var progressPercent =
              payload.total > 0
                ? Math.min(100, (payload.loaded / payload.total) * 100)
                : 100;
            forumProgress.setAttribute("aria-valuemax", String(payload.total));
            forumProgress.setAttribute("aria-valuenow", String(payload.loaded));
            forumProgressFill.style.width = progressPercent + "%";
            forumProgressCopy.textContent =
              payload.loaded.toLocaleString("pt-BR") +
              " de " +
              payload.total.toLocaleString("pt-BR") +
              " tópicos explorados";
            forumLoadMoreButton.classList.remove("is-loading");
            forumLoadMoreButton.removeAttribute("aria-busy");

            if (payload.hasMore) {
              var nextBatch = Math.min(10, payload.total - payload.loaded);
              forumLoadMoreButton.href = payload.fallbackUrl;
              forumLoadMoreButton.dataset.nextPage = payload.nextUrl;
              forumLoadMoreLabel.textContent = "Ler mais tópicos";
              forumLoadMoreCount.textContent =
                "Mais " +
                nextBatch.toLocaleString("pt-BR") +
                " tópicos para explorar";
              forumLoadMoreStatus.textContent =
                newCards.length.toLocaleString("pt-BR") +
                " novas conversas carregadas. Você já explorou " +
                payload.loaded.toLocaleString("pt-BR") +
                " de " +
                payload.total.toLocaleString("pt-BR") +
                ".";
            } else {
              forumTopicResults.classList.remove(
                "forum-topic-results--has-more"
              );
              forumLoadMoreButton.dataset.complete = "true";
              forumLoadMoreButton.href = "#forum-topic-list";
              forumLoadMoreButton.setAttribute("aria-disabled", "true");
              forumLoadMoreButton.classList.add("is-complete");
              forumLoadMoreLabel.textContent = "Você chegou ao fim da roda";
              forumLoadMoreCount.textContent =
                "Todos os " +
                payload.total.toLocaleString("pt-BR") +
                " tópicos foram explorados";
              forumLoadMoreIcon.className = "bi bi-check2-circle";
              forumLoadMoreStatus.textContent =
                "Você chegou ao fim da roda de conversas.";
            }

            window.requestAnimationFrame(function () {
              if (newCards[0]) {
                newCards[0].scrollIntoView({
                  behavior: sitePreferences.reduceMotion ? "auto" : "smooth",
                  block: "nearest",
                });
              }
            });
          })
          .catch(function (error) {
            markForumLoadMoreFailed(
              "Não foi possível buscar os próximos tópicos agora.",
              error
            );
          });
      });
    }
  }

  // Mantém contadores acessíveis sincronizados com os limites dos campos de texto.
  document
    .querySelectorAll("[data-character-counter]")
    .forEach(function (textarea) {
      var counterName = textarea.dataset.characterCounter;
      var characterCount = document.querySelector(
        '[data-character-count="' + counterName + '"]'
      );
      var characterMeter = document.querySelector(
        '[data-character-meter="' + counterName + '"]'
      );
      var meterFill = characterMeter
        ? characterMeter.querySelector("span")
        : null;
      var maximum = parseInt(textarea.getAttribute("maxlength"), 10);

      if (!characterCount || !characterMeter || !meterFill || maximum < 1) {
        console.error("O contador de caracteres da resposta está incompleto.");
        return;
      }

      function updateCharacterCount() {
        var characterLength = Array.from(textarea.value).length;
        var percentage = Math.min(100, (characterLength / maximum) * 100);
        characterCount.textContent =
          characterLength.toLocaleString("pt-BR") +
          " de " +
          maximum.toLocaleString("pt-BR") +
          " caracteres";
        characterMeter.setAttribute("aria-valuenow", String(characterLength));
        characterMeter.classList.toggle(
          "is-near-limit",
          maximum - characterLength <= 100
        );
        meterFill.style.width = percentage + "%";
      }

      textarea.addEventListener("input", updateCharacterCount);
      updateCharacterCount();
    });

  // Validação leve no navegador; o servidor continua responsável pela validação final.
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

  // Mostra prévias locais das imagens selecionadas e libera as URLs temporárias.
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

  // Atualiza em tempo real a moldura aplicada à prévia do avatar.
  document
    .querySelectorAll('input[name="profile_frame"]')
    .forEach(function (input) {
      input.addEventListener("change", function () {
        var preview = document.querySelector(
          ".profile-edit-avatar-preview-large"
        );
        if (!preview) {
          return;
        }

        preview.classList.remove(
          "profile-frame--classica",
          "profile-frame--rosa",
          "profile-frame--dourada",
          "profile-frame--oceano",
          "profile-frame--lavanda"
        );
        preview.classList.add("profile-frame--" + input.value);
      });
    });
});
