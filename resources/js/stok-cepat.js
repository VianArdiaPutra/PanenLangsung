/**
 * Stok cepat: tombol OK muncul (animasi CSS) saat kolom difokuskan dan baru aktif setelah angka diubah.
 * Pesan konfirmasi ikut menyesuaikan angka yang diketik, dan angka kembali semula bila dibatalkan.
 * Elemen ber-atribut data-hilang memudar sendiri setelah beberapa detik.
 */
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-stok-form]").forEach((form) => {
        const isian = form.querySelector('input[name="stok_tersedia"]');
        const ok = form.querySelector("[data-stok-ok]");

        if (!isian || !ok) {
            return;
        }

        const perbarui = () => {
            ok.disabled =
                isian.value === "" || isian.value === isian.defaultValue;
            form.dataset.konfirmasi = `Yakin sudah benar? Stok **${form.dataset.nama}** menjadi **${isian.value || 0} ${form.dataset.satuan}**.`;
        };

        isian.addEventListener("input", perbarui);
        form.addEventListener("konfirmasi-batal", () => {
            isian.value = isian.defaultValue;
            perbarui();
        });

        perbarui();
    });

    document.querySelectorAll("[data-hilang]").forEach((el) => {
        setTimeout(() => el.classList.add("opacity-0"), 4000);
    });
});
