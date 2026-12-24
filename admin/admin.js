/* Marian Gas Admin — small UI helpers (no build step) */

// ---- Photo preview + drag & drop -------------------------------------------
function showPreview(input) {
  const file = input.files && input.files[0];
  if (!file) return;
  const img = document.querySelector(`[data-preview-for="${input.id}"]`);
  const empty = document.querySelector(`[data-empty-for="${input.id}"]`);
  if (img) {
    img.src = URL.createObjectURL(file);
    img.classList.remove("d-none");
  }
  if (empty) empty.classList.add("d-none");
  const nameEl = document.querySelector(`[data-file-name-for="${input.id}"]`);
  if (nameEl) nameEl.textContent = file.name;
}

document.querySelectorAll("[data-preview-input], [data-file-input]").forEach((input) => {
  input.addEventListener("change", () => showPreview(input));
});

document.querySelectorAll("[data-dropzone]").forEach((zone) => {
  const input = zone.querySelector("input[type=file]");
  ["dragenter", "dragover"].forEach((type) => zone.addEventListener(type, (e) => {
    e.preventDefault();
    zone.classList.add("is-dragover");
  }));
  ["dragleave", "drop"].forEach((type) => zone.addEventListener(type, () => zone.classList.remove("is-dragover")));
  zone.addEventListener("drop", (e) => {
    e.preventDefault();
    if (!e.dataTransfer || !e.dataTransfer.files.length) return;
    input.files = e.dataTransfer.files;
    showPreview(input);
  });
});

// ---- Textareas: auto-grow + character count -------------------------------
document.querySelectorAll("textarea[data-autogrow]").forEach((ta) => {
  const counter = document.querySelector(`[data-count-for="${ta.id}"]`);
  const update = () => {
    ta.style.height = "auto";
    ta.style.height = Math.max(ta.scrollHeight + 2, 80) + "px";
    if (counter) counter.textContent = `${ta.value.length} characters`;
  };
  ta.addEventListener("input", update);
  update();
});

// ---- 6-box login code input ------------------------------------------------
document.querySelectorAll("[data-otp]").forEach((wrap) => {
  const boxes = [...wrap.querySelectorAll(".otp-box")];
  const form = wrap.closest("form");
  const hidden = form.querySelector("#otpValue");
  const sync = () => {
    hidden.value = boxes.map((b) => b.value).join("");
    boxes.forEach((b) => b.classList.toggle("filled", b.value !== ""));
    return hidden.value.length === boxes.length;
  };
  const fill = (start, digits) => {
    digits.split("").forEach((d, i) => { if (boxes[start + i]) boxes[start + i].value = d; });
    const next = Math.min(start + digits.length, boxes.length - 1);
    boxes[next].focus();
    if (sync()) form.requestSubmit();
  };
  boxes.forEach((box, i) => {
    box.addEventListener("input", () => {
      const digits = box.value.replace(/\D/g, "");
      box.value = "";
      if (digits) fill(i, digits);
      else sync();
    });
    box.addEventListener("keydown", (e) => {
      if (e.key === "Backspace" && !box.value && i > 0) {
        boxes[i - 1].value = "";
        boxes[i - 1].focus();
        sync();
        e.preventDefault();
      } else if (e.key === "ArrowLeft" && i > 0) boxes[i - 1].focus();
      else if (e.key === "ArrowRight" && i < boxes.length - 1) boxes[i + 1].focus();
    });
    box.addEventListener("paste", (e) => {
      const digits = (e.clipboardData || window.clipboardData).getData("text").replace(/\D/g, "").slice(0, boxes.length);
      if (!digits) return;
      e.preventDefault();
      fill(0, digits);
    });
    box.addEventListener("focus", () => box.select());
  });
  form.addEventListener("submit", (e) => {
    if (!sync()) {
      e.preventDefault();
      e.stopImmediatePropagation();
      const firstEmpty = boxes.find((b) => !b.value) || boxes[0];
      firstEmpty.focus();
      wrap.animate([{ transform: "translateX(0)" }, { transform: "translateX(-6px)" }, { transform: "translateX(6px)" }, { transform: "translateX(0)" }], { duration: 250 });
    }
  });
});

// ---- Loading state on submit (spinner + no double submit) ------------------
document.querySelectorAll("form").forEach((form) => {
  form.addEventListener("submit", (event) => {
    if (event.defaultPrevented) return;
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

// Coming back with the browser's Back button: re-enable the forms.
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

// ---- Toasts: success messages fade out on their own -----------------------
document.querySelectorAll(".admin-toast").forEach((el) => {
  if (!window.bootstrap) return;
  const toast = new bootstrap.Toast(el, { autohide: el.dataset.autohide === "1", delay: 3500 });
  toast.show();
});
