/** Tombol Filter membuka dan menutup panel filter di layar kecil (di layar besar panel selalu tampil). */
document.addEventListener("DOMContentLoaded", () => {
    const panel = document.querySelector("[data-filter-panel]");

    document.querySelectorAll("[data-filter-tombol]").forEach((tombol) => {
        tombol.addEventListener("click", () =>
            panel?.classList.toggle("hidden"),
        );
    });
});
