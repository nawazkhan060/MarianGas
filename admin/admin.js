// Live preview for chosen photos, and a "Saving…" state so large uploads aren't submitted twice.
document.querySelectorAll("[data-preview-input]").forEach((input) => {
  input.addEventListener("change", () => {
    const img = document.querySelector(`[data-preview-for="${input.id}"]`);
    const file = input.files && input.files[0];
    if (!img || !file) return;
    img.src = URL.createObjectURL(file);
    img.classList.remove("d-none");
  });
});

document.querySelectorAll("form").forEach((form) => {
  form.addEventListener("submit", () => {
    const btn = form.querySelector("[data-submit-label]");
    if (!btn) return;
    setTimeout(() => {
      btn.disabled = true;
      btn.textContent = btn.getAttribute("data-submit-label");
    }, 0);
  });
});
