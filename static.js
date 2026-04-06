(function () {
  const header = document.getElementById("site-header");
  const navLinks = Array.from(document.querySelectorAll('[data-nav-link][href^="#"]'));
  const navSectionsMap = new Map();
  navLinks.forEach((link) => {
    const id = link.getAttribute("href");
    if (!id || navSectionsMap.has(id)) return;
    const section = document.querySelector(id);
    if (!section) return;
    navSectionsMap.set(id, section);
  });
  const sections = Array.from(navSectionsMap.entries()).map(([id, section]) => ({ id, section }));

  function updateHeader() {
    if (!header) return;
    header.classList.toggle("scrolled", window.scrollY > 40);
  }

  function updateActiveNav() {
    if (!sections.length) return;
    const marker = window.scrollY + 140;
    let activeId = sections[0].id;

    sections.forEach((item) => {
      if (item.section.offsetTop <= marker) {
        activeId = item.id;
      }
    });

    navLinks.forEach((link) => link.classList.remove("is-active"));
    navLinks.forEach((link) => {
      if (link.getAttribute("href") === activeId) {
        link.classList.add("is-active");
      }
    });
  }

  window.addEventListener("scroll", function () {
    updateHeader();
    updateActiveNav();
  });

  updateHeader();
  updateActiveNav();

  const navToggle = document.getElementById("nav-toggle");
  const mobileBackdrop = document.getElementById("mobile-nav-backdrop");
  const mobilePanel = document.getElementById("mobile-nav-panel");

  function closeMobileMenu() {
    if (!header) return;
    header.classList.remove("mobile-open");
    document.body.classList.remove("menu-open");
    if (navToggle) {
      navToggle.setAttribute("aria-expanded", "false");
      navToggle.setAttribute("aria-label", "Open menu");
    }
  }

  function openMobileMenu() {
    if (!header) return;
    header.classList.add("mobile-open");
    document.body.classList.add("menu-open");
    if (navToggle) {
      navToggle.setAttribute("aria-expanded", "true");
      navToggle.setAttribute("aria-label", "Close menu");
    }
  }

  if (navToggle) {
    navToggle.addEventListener("click", function () {
      if (header && header.classList.contains("mobile-open")) {
        closeMobileMenu();
      } else {
        openMobileMenu();
      }
    });
  }

  if (mobileBackdrop) {
    mobileBackdrop.addEventListener("click", closeMobileMenu);
  }

  if (mobilePanel) {
    const mobileLinks = Array.from(mobilePanel.querySelectorAll('a[href^="#"]'));
    mobileLinks.forEach((link) => {
      link.addEventListener("click", closeMobileMenu);
    });
  }

  document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
      closeMobileMenu();
    }
  });

  window.addEventListener("resize", function () {
    if (window.innerWidth > 900) {
      closeMobileMenu();
    }
  });

  const nationalitySelect = document.getElementById("nationality");
  const visaTypeSelect = document.getElementById("visa-type");
  const continueBtn = document.getElementById("continue-btn");
  const quickForm = document.getElementById("quick-visa-form");
  const alternateVisaWrap = document.getElementById("alternate-visa-wrap");
  const alternateVisaMessage = document.getElementById("alternate-visa-message");
  const alternateVisaInputs = Array.from(document.querySelectorAll('input[name="alt_visa_status"]'));
  const nationalityWrap = nationalitySelect ? nationalitySelect.closest(".nationality-wrap") : null;
  const visaTypeWrap = visaTypeSelect ? visaTypeSelect.closest(".nationality-wrap") : null;
  const alternateVisaOptions = alternateVisaWrap ? alternateVisaWrap.querySelector(".alternate-visa-options") : null;

  function initChoicesSelect(selectElement, config) {
    if (!selectElement || typeof window.Choices !== "function") return;
    if (selectElement.dataset.choicesInit === "1") return;
    selectElement.dataset.choicesInit = "1";

    const wrapper = selectElement.closest(".nationality-wrap");
    if (wrapper) {
      wrapper.classList.add("has-choices");
    }

    new window.Choices(
      selectElement,
      Object.assign(
        {
          allowHTML: false,
          shouldSort: false,
          itemSelectText: "",
        },
        config || {}
      )
    );
  }

  initChoicesSelect(visaTypeSelect, {
    searchEnabled: false,
    placeholder: true,
  });

  initChoicesSelect(nationalitySelect, {
    searchEnabled: true,
    placeholder: true,
  });

  function initWpformsChoices() {
    const isApplicationPage = /\/application\/?$/i.test(window.location.pathname);
    if (!isApplicationPage) return;

    const wpformsSelects = Array.from(document.querySelectorAll(".wpforms-container select"));
    wpformsSelects.forEach((selectElement) => {
      if (!selectElement) return;
      if (selectElement.multiple) return;
      if (selectElement.closest(".choices")) return;

      initChoicesSelect(selectElement, {
        searchEnabled: selectElement.options.length > 8,
        placeholder: true,
      });
    });
  }

  initWpformsChoices();

  function initWpformsPrefillFieldVisibility() {
    const isApplicationPage = /\/application\/?$/i.test(window.location.pathname);
    if (!isApplicationPage) return;

    const formElement = document.getElementById("wpforms-form-14");
    if (!formElement) return;

    const fieldIds = ["185", "5", "217"];

    function hasSelectedValue(fieldContainer) {
      if (!fieldContainer) return false;

      const selectElement = fieldContainer.querySelector("select");
      if (selectElement && String(selectElement.value || "").trim() !== "") {
        return true;
      }

      const checkedInput = fieldContainer.querySelector('input[type="radio"]:checked, input[type="checkbox"]:checked');
      if (checkedInput) {
        return true;
      }

      const textInput = fieldContainer.querySelector(
        'input:not([type="radio"]):not([type="checkbox"]):not([type="hidden"])'
      );
      if (textInput && String(textInput.value || "").trim() !== "") {
        return true;
      }

      const textareaElement = fieldContainer.querySelector("textarea");
      if (textareaElement && String(textareaElement.value || "").trim() !== "") {
        return true;
      }

      return false;
    }

    function syncVisibility() {
      fieldIds.forEach((fieldId) => {
        const fieldContainer = document.getElementById(`wpforms-14-field_${fieldId}-container`);
        if (!fieldContainer) return;
        fieldContainer.classList.toggle("hidden-field", hasSelectedValue(fieldContainer));
      });
    }

    syncVisibility();
    window.setTimeout(syncVisibility, 150);
    window.setTimeout(syncVisibility, 500);

    formElement.addEventListener("change", function (event) {
      if (!event.target || !event.target.closest) return;
      if (!event.target.closest("#wpforms-14-field_185-container, #wpforms-14-field_5-container, #wpforms-14-field_217-container")) {
        return;
      }
      syncVisibility();
    });
  }

  initWpformsPrefillFieldVisibility();

  function initWpformsFlatpickrTheme() {
    const wpformsDateInputSelector = ".wpforms-container input.wpforms-datepicker";

    function tagOpenWpformsCalendar() {
      const openCalendars = Array.from(document.querySelectorAll(".flatpickr-calendar.open"));
      openCalendars.forEach((calendar) => {
        calendar.classList.add("wpforms-flatpickr-theme");
      });
    }

    document.addEventListener("focusin", function (event) {
      if (!event.target || !event.target.matches(wpformsDateInputSelector)) return;
      window.setTimeout(tagOpenWpformsCalendar, 0);
    });

    document.addEventListener("click", function (event) {
      if (!event.target || !event.target.matches(wpformsDateInputSelector)) return;
      window.setTimeout(tagOpenWpformsCalendar, 0);
    });
  }

  initWpformsFlatpickrTheme();

  const eVisaEligibleCountryCodes = new Set([
    "AL", "AD", "AT", "AU", "AZ", "BS", "BB", "BE", "BG", "BN", "CA", "CN", "HK", "MO", "HR", "CY", "CZ", "DK",
    "EE", "FI", "FR", "GE", "DE", "GR", "HU", "IS", "IE", "IT", "JP", "KZ", "KG", "LV", "LI", "LT", "LU", "MY",
    "MV", "MT", "MU", "MC", "ME", "NL", "NZ", "NO", "PA", "PL", "PT", "RO", "RU", "KN", "SM", "SC", "SG", "SK",
    "SI", "ZA", "KR", "ES", "SE", "CH", "TJ", "TH", "TR", "UA", "GB", "US", "UZ", "GD",
  ]);

  function getSelectedCountryCode() {
    if (!nationalitySelect) return "";
    const selectedOption = nationalitySelect.options[nationalitySelect.selectedIndex];
    return selectedOption ? (selectedOption.getAttribute("data-code") || "").toUpperCase() : "";
  }

  function getSelectedAlternateVisaValue() {
    const selectedInput = alternateVisaInputs.find((input) => input.checked);
    return selectedInput ? selectedInput.value : "";
  }

  function getAlternateVisaQueryValue(selectedAlternateVisa) {
    const queryValues = {
      uk_visa: "uk visa",
      us_visa: "us visa",
      schengen_visa: "sengen visa",
      gcc_resident_visa: "gcc residents visa",
    };
    return queryValues[selectedAlternateVisa] || "";
  }

  function setInvalidState(element, isInvalid) {
    if (!element) return;
    element.classList.toggle("is-invalid", isInvalid);
  }

  function clearInvalidStates() {
    setInvalidState(visaTypeWrap, false);
    setInvalidState(nationalityWrap, false);
    setInvalidState(alternateVisaOptions, false);
  }

  function showAlternateVisaQuestion(shouldShow) {
    if (!alternateVisaWrap) return;
    alternateVisaWrap.classList.toggle("hidden-field", !shouldShow);
    alternateVisaWrap.setAttribute("aria-hidden", shouldShow ? "false" : "true");

    if (!shouldShow) {
      alternateVisaInputs.forEach((input) => {
        input.checked = false;
      });
      if (alternateVisaMessage) {
        alternateVisaMessage.classList.add("hidden-field");
      }
      setInvalidState(alternateVisaOptions, false);
    }
  }

  function updateAlternateVisaState() {
    const selectedCountryCode = getSelectedCountryCode();
    const shouldAskAlternateVisa = Boolean(selectedCountryCode) && !eVisaEligibleCountryCodes.has(selectedCountryCode);
    showAlternateVisaQuestion(shouldAskAlternateVisa);

    const selectedAlternateVisa = getSelectedAlternateVisaValue();
    const isNoVisaSelected = selectedAlternateVisa === "no_supported_visa";

    if (alternateVisaMessage) {
      alternateVisaMessage.classList.toggle("hidden-field", !(shouldAskAlternateVisa && isNoVisaSelected));
    }

    return {
      shouldAskAlternateVisa,
      selectedAlternateVisa,
      isNoVisaSelected,
    };
  }

  function updateContinueState() {
    if (!continueBtn || !nationalitySelect || !visaTypeSelect) return;
    const alternateVisaState = updateAlternateVisaState();
    continueBtn.disabled = alternateVisaState.isNoVisaSelected;

    if (visaTypeSelect.value) {
      setInvalidState(visaTypeWrap, false);
    }
    if (nationalitySelect.value) {
      setInvalidState(nationalityWrap, false);
    }
    if (!alternateVisaState.shouldAskAlternateVisa || alternateVisaState.selectedAlternateVisa) {
      setInvalidState(alternateVisaOptions, false);
    }
  }

  if (nationalitySelect) {
    nationalitySelect.addEventListener("change", updateContinueState);
  }
  if (visaTypeSelect) {
    visaTypeSelect.addEventListener("change", updateContinueState);
  }
  alternateVisaInputs.forEach((input) => {
    input.addEventListener("change", updateContinueState);
  });

  if (quickForm) {
    quickForm.addEventListener("submit", function (event) {
      const alternateVisaState = updateAlternateVisaState();
      clearInvalidStates();

      if (!nationalitySelect || !visaTypeSelect) {
        event.preventDefault();
        return;
      }

      let hasValidationError = false;

      if (!visaTypeSelect.value) {
        setInvalidState(visaTypeWrap, true);
        hasValidationError = true;
      }

      if (!nationalitySelect.value) {
        setInvalidState(nationalityWrap, true);
        hasValidationError = true;
      }

      if (alternateVisaState.shouldAskAlternateVisa && !alternateVisaState.selectedAlternateVisa) {
        setInvalidState(alternateVisaOptions, true);
        hasValidationError = true;
      }

      if (hasValidationError) {
        event.preventDefault();
        return;
      }

      if (alternateVisaState.isNoVisaSelected) {
        event.preventDefault();
        return;
      }
      event.preventDefault();
      const actionUrl = quickForm.getAttribute("action") || "/application/";
      const targetUrl = new URL(actionUrl, window.location.origin);
      targetUrl.search = "";
      targetUrl.searchParams.set("wpf14_185", visaTypeSelect.value);
      targetUrl.searchParams.set("wpf14_5", nationalitySelect.value.toLowerCase());
      if (alternateVisaState.shouldAskAlternateVisa && alternateVisaState.selectedAlternateVisa) {
        const alternateVisaQueryValue = getAlternateVisaQueryValue(alternateVisaState.selectedAlternateVisa);
        if (alternateVisaQueryValue) {
          targetUrl.searchParams.set("wpf14_217", alternateVisaQueryValue);
        }
      } else if (!alternateVisaState.shouldAskAlternateVisa) {
        targetUrl.searchParams.set("wpf14_217", "no need");
      }
      window.location.assign(targetUrl.toString());
    });
  }

  updateContinueState();

  const regionData = {
    Asia: [
      "Azerbaijan",
      "Brunei",
      "China (including Hong Kong and Macau)",
      "Japan",
      "Kazakhstan",
      "Kyrgyzstan",
      "Malaysia",
      "Maldives",
      "Singapore",
      "South Korea",
      "Tajikistan",
      "Thailand",
      "Turkey",
      "Uzbekistan",
    ],
    Africa: [
      "Mauritius",
      "Seychelles",
      "South Africa",
    ],
    Oceania: [
      "Australia",
      "New Zealand",
    ],
    Europe: [
      "Albania",
      "Andorra",
      "Austria",
      "Belgium",
      "Bulgaria",
      "Croatia",
      "Cyprus",
      "Czech Republic",
      "Denmark",
      "Estonia",
      "Finland",
      "France",
      "Georgia",
      "Germany",
      "Greece",
      "Netherlands",
      "Hungary",
      "Iceland",
      "Ireland",
      "Italy",
      "Latvia",
      "Liechtenstein",
      "Lithuania",
      "Luxembourg",
      "Malta",
      "Monaco",
      "Montenegro",
      "Norway",
      "Poland",
      "Portugal",
      "Romania",
      "Russia",
      "San Marino",
      "Slovakia",
      "Slovenia",
      "Spain",
      "Sweden",
      "Switzerland",
      "Ukraine",
      "United Kingdom",
    ],
    "North America": [
      "Bahamas",
      "Barbados",
      "Canada",
      "Grenada",
      "Panama",
      "Saint Kitts and Nevis",
      "United States",
    ],
  };

  const regionButtons = Array.from(document.querySelectorAll(".region-btn"));
  const countryGrid = document.getElementById("country-grid");
  let selectedRegion = "Asia";
  let selectedCountry = "";

  function renderCountries() {
    if (!countryGrid) return;
    const countries = regionData[selectedRegion] || [];
    countryGrid.innerHTML = "";

    countries.forEach((country) => {
      const button = document.createElement("button");
      button.type = "button";
      button.className = "country-card";
      if (country === selectedCountry) {
        button.classList.add("is-selected");
      }
      button.setAttribute("data-country", country);

      const label = document.createElement("span");
      label.className = "country-name";
      label.textContent = country;

      button.appendChild(label);
      countryGrid.appendChild(button);
    });
  }

  regionButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const region = button.getAttribute("data-region");
      if (!region || region === selectedRegion) return;

      selectedRegion = region;
      selectedCountry = "";
      regionButtons.forEach((item) => item.classList.remove("is-active"));
      button.classList.add("is-active");
      renderCountries();
    });
  });

  if (countryGrid) {
    countryGrid.addEventListener("click", function (event) {
      const target = event.target;
      if (!(target instanceof Element)) return;
      const button = target.closest(".country-card");
      if (!button) return;
      selectedCountry = button.getAttribute("data-country") || "";
      renderCountries();
    });
  }

  renderCountries();

  const faqItems = Array.from(document.querySelectorAll(".faq-item"));
  faqItems.forEach((item) => {
    const button = item.querySelector(".faq-btn");
    if (!button) return;
    button.addEventListener("click", function () {
      const isOpen = item.classList.contains("is-open");
      faqItems.forEach((faq) => faq.classList.remove("is-open"));
      if (!isOpen) {
        item.classList.add("is-open");
      }
    });
  });
})();
