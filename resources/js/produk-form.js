/**
 * Form produk petani: sakelar Pojok Surplus, label harga, dan info diskon.
 * Hanya aktif pada form yang memiliki atribut data-form-produk.
 */
document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("[data-form-produk]");
    if (!form) return;

    const sakelar = form.querySelector("[data-surplus-sakelar]");
    const bagian = form.querySelectorAll("[data-surplus-bagian]");
    const harga = form.querySelector("#harga");
    const normal = form.querySelector("#harga_normal");
    const labelHarga = form.querySelector('label[for="harga"]');
    const info = form.querySelector("[data-diskon-info]");
    const minDiskon = Number(form.dataset.minDiskon || 20);
    const rupiah = (n) => "Rp " + Math.round(n).toLocaleString("id-ID");

    const perbarui = () => {
        const surplus = sakelar.checked;

        bagian.forEach((el) => {
            el.classList.toggle("hidden", !surplus);
            el.querySelectorAll("input, select").forEach((isi) => {
                isi.disabled = !surplus; // isian yang disembunyikan tidak ikut terkirim
                isi.required = surplus && isi.hasAttribute("data-wajib");
            });
        });

        labelHarga.textContent = surplus
            ? "Harga Surplus / Jual (Rp)"
            : "Harga Jual (Rp)";

        const h = Number(harga.value);
        const n = Number(normal.value);

        if (!surplus || n <= 0) {
            info.textContent = "";
            return;
        }

        const maks = Math.floor((n * (100 - minDiskon)) / 100);
        const diskon = h > 0 ? Math.round((1 - h / n) * 100) : 0;

        info.textContent = `Harga surplus maksimal ${rupiah(maks)} (diskon minimal ${minDiskon}%). Diskon saat ini: ${diskon}%.`;
        info.classList.toggle("text-red-600", h > maks);
        info.classList.toggle("text-slate-500", h <= maks);
    };

    [sakelar, harga, normal].forEach((el) =>
        el.addEventListener("input", perbarui),
    );
    sakelar.addEventListener("change", perbarui);
    perbarui();
});
