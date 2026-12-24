// Live preview for chosen photos.
document.querySelectorAll("[data-preview-input]").forEach((input) => {
  input.addEventListener("change", () => {
    const img = document.querySelector(`[data-preview-for="${input.id}"]`);
    const file = input.files && input.files[0];
    if (!img || !file) return;
    img.src = URL.createObjectURL(file);
    img.classList.remove("d-none");
  });
});

// Loading state: the clicked button shows a spinner + its data-submit-label text,
// and the form's buttons are disabled so it can't be sent twice (e.g. while the login email is sending).
document.querySelectorAll("form").forEach((form) => {
  form.addEventListener("submit", (event) => {
    if (form.dataset.submitting === "1") {
      event.preventDefault();
      return;
    }
    const clicked = event.submitter && event.submitter.hasAttribute("data-submit-label")
      ? event.submitter
      : form.querySelector("[data-submit-label]");
    if (!clicked) return;
    form.dataset.submitting = "1";
    clicked.dataset.originalHtml = clicked.innerHTML;
    // Wait a tick so the browser has already captured the clicked button's name/value.
    setTimeout(() => {
      form.querySelectorAll("button").forEach((btn) => { btn.disabled = true; });
      clicked.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>${clicked.getAttribute("data-submit-label")}`;
    }, 0);
  });
});

// If the user comes back with the browser's Back button, re-enable the forms.
window.addEventListener("pageshow", (event) => {
  if (!event.persisted) return;
  document.querySelectorAll("form[data-submitting]").forEach((form) => {
    delete form.dataset.submitting;
    form.querySelectorAll("button").forEach((btn) => {
      btn.disabled = false;
      if (btn.dataset.originalHtml) btn.innerHTML = btn.dataset.originalHtml;
    });
  });
});
