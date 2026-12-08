const trainingSearchForm = document.querySelector("[data-training-search-form]");

if (trainingSearchForm) {
    const selects = Array.from(trainingSearchForm.querySelectorAll("select"));
    const initialValues = selects.map(select => select.value);
    const status = trainingSearchForm.querySelector("[data-training-filter-status]");

    trainingSearchForm.addEventListener("change", (event) => {
        if (!selects.includes(event.target)) return;

        const hasChanges = selects.some((select, index) => select.value !== initialValues[index]);
        status.textContent = hasChanges ? "Pilihan berubah. Tekan Terapkan untuk memperbarui hasil." : "";
    });
}
