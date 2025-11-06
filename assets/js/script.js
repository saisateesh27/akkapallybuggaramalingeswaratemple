const translations = {
  en: "assets/js/lang/en.json", // English
  te: "assets/js/lang/te.json", // Telugu
  hi: "assets/js/lang/hi.json", // Hindi
};

function updateLanguage(lang) {
  fetch(translations[lang])
    .then((res) => {
      if (!res.ok) throw new Error("HTTP" + res.status);
      return res.json();
    })
    .then((data) => {
      document.querySelectorAll("[data-key]").forEach((el) => {
        const key = el.getAttribute("data-key");
        if (data[key]) el.innerText = data[key];
      });
    })
    .catch((error) => {
      console.error("Translation load error:", error);
      alert("Could not load language: " + lang);
    });

  localStorage.setItem("lang", lang);

  const desktopSelect = document.getElementById("language-select-desktop");
  const mobileSelect = document.getElementById("language-select-mobile");

  if (desktopSelect && desktopSelect.value !== lang) {
    desktopSelect.value = lang;
  }
  if (mobileSelect && mobileSelect.value !== lang) {
    mobileSelect.value = lang;
  }
}

document.addEventListener("DOMContentLoaded", () => {
  const desktopSelect = document.getElementById("language-select-desktop");
  const mobileSelect = document.getElementById("language-select-mobile");

  const savedLang = localStorage.getItem("lang") || "te"; // Default
  updateLanguage(savedLang);

  if (desktopSelect) {
    desktopSelect.value = savedLang;
    desktopSelect.addEventListener("change", () => {
      updateLanguage(desktopSelect.value);
    });
  }

  if (mobileSelect) {
    mobileSelect.value = savedLang;
    mobileSelect.addEventListener("change", () => {
      updateLanguage(mobileSelect.value);
    });
  }
});
