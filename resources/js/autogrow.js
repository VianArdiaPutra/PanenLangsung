/** Textarea tanpa pegangan resize manual, otomatis memanjang sesuai isi teks. */
document.addEventListener("DOMContentLoaded", () => {
    const sesuaikan = (el) => {
        el.style.height = "auto";
        el.style.height = `${el.scrollHeight}px`;
    };

    document.querySelectorAll("textarea[data-autogrow]").forEach((el) => {
        sesuaikan(el);
        el.addEventListener("input", () => sesuaikan(el));
    });
});
