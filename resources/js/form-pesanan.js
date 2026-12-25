/**
 * Form pesanan di halaman detail produk: estimasi total real-time
 * dan memperbarui pesan dialog konfirmasi sesuai jumlah yang diisi.
 */
document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("[data-form-pesanan]");

    if (!form) {
        return;
    }

    const harga = Number(form.dataset.harga);
    const nama = form.dataset.nama || "produk ini";
    const satuan = form.dataset.satuan || "";
    const jumlah = form.querySelector("[data-jumlah]");
    const total = form.querySelector("[data-total]");
    const rupiah = (n) => "Rp " + Math.round(n).toLocaleString("id-ID");

    const hitung = () => {
        const qty = Math.floor(Number(jumlah.value));
        const valid = Number.isFinite(qty) && qty > 0;
        const nominal = valid ? qty * harga : 0;

        total.textContent = rupiah(nominal);
        form.dataset.konfirmasi = `Kirim pesanan **${valid ? qty : 0} ${satuan} ${nama}** (estimasi **${rupiah(nominal)}**) ke petani?`;
    };

    jumlah.addEventListener("input", hitung);
    hitung();
});
