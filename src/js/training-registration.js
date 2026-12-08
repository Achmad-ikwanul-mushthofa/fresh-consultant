document.addEventListener("DOMContentLoaded", () => {
    const copyButton = document.querySelector("[data-registration-copy]");
    if (copyButton) {
        const reference = document.querySelector("[data-registration-reference]");
        const status = document.querySelector("[data-registration-copy-status]");

        copyButton.hidden = false;
        copyButton.addEventListener("click", async () => {
            try {
                if (!navigator.clipboard) throw new Error("Clipboard unavailable");
                await navigator.clipboard.writeText(reference.textContent.trim());
                status.textContent = "Nomor referensi disalin.";
                status.dataset.tone = "success";
            } catch {
                const selection = window.getSelection();
                if (selection) {
                    const range = document.createRange();
                    range.selectNodeContents(reference);
                    selection.removeAllRanges();
                    selection.addRange(range);
                }
                status.textContent = "Gunakan perintah salin di perangkat untuk menyimpan nomor referensi.";
                status.dataset.tone = "info";
            }
            status.hidden = false;
        });
    }

    const form = document.querySelector("[data-registration-form]");
    if (!form) return;

    const sections = Array.from(form.querySelectorAll("[data-registration-step]"));
    const fields = sections.map(section => Array.from(section.querySelectorAll("select, input, textarea")));
    const progress = form.querySelector("[data-registration-progress]");
    const indicators = Array.from(progress.querySelectorAll("[data-registration-indicator]"));
    const review = form.querySelector("[data-registration-review]");
    const back = form.querySelector("[data-registration-back]");
    const next = form.querySelector("[data-registration-next]");
    const submit = form.querySelector("[data-registration-submit]");
    const training = form.elements.namedItem("training_id");
    const selected = form.querySelector("[data-registration-selected]");
    const notice = form.querySelector("[data-registration-notice]");
    const noticeTitle = form.querySelector("[data-registration-notice-title]");
    const noticeMessage = form.querySelector("[data-registration-notice-message]");
    const sendStatus = form.querySelector("[data-registration-send-status]");
    const lastStep = sections.length - 1;
    const submitLabel = submit.textContent;
    let currentStep = Number(form.dataset.registrationInitialStep) - 1;
    let sending = false;

    const requiredMessages = {
        training_id: "Pilih program pelatihan yang tersedia.",
        participants: "Isi jumlah peserta.",
        company: "Isi nama perusahaan.",
        name: "Isi nama lengkap.",
        email: "Isi alamat email.",
        phone: "Isi nomor HP.",
    };

    function fieldError(field) {
        const value = field.value.trim();

        if (!value && field.required) return requiredMessages[field.name];
        if (field.name === "participants" && !/^[1-9][0-9]*$/.test(value)) {
            return "Masukkan jumlah peserta sebagai angka bulat, minimal 1.";
        }
        if (field.name === "email" && field.validity.typeMismatch) {
            return "Gunakan alamat email yang valid.";
        }
        if (field.name === "phone" && value) {
            const digits = value.replace(/\D/g, "");
            if (!/^\+?(?:\([0-9]+\)|[0-9])(?:[0-9 -]|\([0-9]+\))*$/.test(value) ||
                digits.length < 7 || digits.length > 16) {
                return "Gunakan nomor HP yang valid dengan 7 hingga 16 angka.";
            }
        }
        return field.validity.valid ? "" : field.validationMessage;
    }

    function showFieldError(field, message) {
        const text = document.getElementById(field.id + "-error");
        text.textContent = message;
        text.hidden = !message;
        if (message) {
            field.setAttribute("aria-invalid", "true");
            field.setAttribute("aria-describedby", text.id);
        } else {
            field.removeAttribute("aria-invalid");
            field.removeAttribute("aria-describedby");
        }
    }

    function validateStep(index) {
        let firstInvalid;
        for (const field of fields[index]) {
            const message = fieldError(field);
            showFieldError(field, message);
            if (message && !firstInvalid) firstInvalid = field;
        }
        if (!firstInvalid) return true;

        notice.setAttribute("role", "alert");
        notice.dataset.tone = "error";
        noticeTitle.textContent = "Periksa isian";
        noticeMessage.textContent = "Lengkapi atau perbaiki kolom yang ditandai untuk melanjutkan.";
        notice.hidden = false;
        firstInvalid.focus();
        return false;
    }

    function trainingLabel() {
        return training.value ? training.selectedOptions[0].textContent.trim() : "";
    }

    function showStep(index, moveFocus = false) {
        currentStep = index;

        for (const [position, section] of sections.entries()) {
            section.hidden = position !== index;
            indicators[position].toggleAttribute("data-complete", position < index);
            if (position === index) {
                indicators[position].setAttribute("aria-current", "step");
            } else {
                indicators[position].removeAttribute("aria-current");
            }
        }

        back.hidden = index === 0;
        next.hidden = index === lastStep;
        submit.hidden = index !== lastStep;

        if (index === lastStep) {
            for (const field of review.querySelectorAll("[data-registration-value]")) {
                const key = field.dataset.registrationValue;
                const value = key === "training_id" ? trainingLabel() : form.elements.namedItem(key).value.trim();
                field.textContent = value || "—";
            }
        }

        if (moveFocus) {
            notice.hidden = true;
            sections[index].querySelector("h2").focus();
        }
    }

    function advance() {
        if (validateStep(currentStep)) showStep(currentStep + 1, true);
    }

    training.addEventListener("change", () => {
        selected.textContent = trainingLabel();
        selected.hidden = !training.value;
        if (training.value && notice.dataset.tone === "info") notice.hidden = true;
    });

    back.addEventListener("click", () => showStep(currentStep - 1, true));
    next.addEventListener("click", advance);

    form.addEventListener("input", ({ target }) => {
        if (target.getAttribute("aria-invalid") === "true") {
            showFieldError(target, fieldError(target));
        }
    });

    form.addEventListener("submit", event => {
        if (sending) {
            event.preventDefault();
            return;
        }

        if (currentStep !== lastStep) {
            event.preventDefault();
            advance();
            return;
        }

        for (const [index, controls] of fields.entries()) {
            if (!controls.some(fieldError)) continue;
            event.preventDefault();
            showStep(index);
            validateStep(index);
            return;
        }

        sending = true;
        back.disabled = true;
        submit.disabled = true;
        submit.textContent = "Mengirim…";
        sendStatus.hidden = false;
    });

    window.addEventListener("pageshow", () => {
        if (!sending) return;
        sending = false;
        back.disabled = false;
        submit.disabled = false;
        submit.textContent = submitLabel;
        sendStatus.hidden = true;
    });

    form.noValidate = true;
    review.hidden = false;
    progress.hidden = false;
    showStep(currentStep);
    if (!notice.hidden) notice.focus();
});
