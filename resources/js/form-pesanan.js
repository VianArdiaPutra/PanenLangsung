/**
 * Form pesanan di halaman detail produk: estimasi total real-time.
 * Tombol "Buat Pesanan" masih placeholder sampai fitur pemesanan dibuat di Sprint 3
 * (saat itu bagian submit di bawah diganti dengan pengiriman form sungguhan).
 */
document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("[data-form-pesanan]");

    if (!form) {
        return;
    }

    const harga = Number(form.dataset.harga);
    const jumlah = form.querySelector("[data-jumlah]");
    const total = form.querySelector("[data-total]");
    const tombol = form.querySelector("[data-pesan-tombol]");
    const info = form.querySelector("[data-pesan-info]");
    const rupiah = (n) => "Rp " + Math.round(n).toLocaleString("id-ID");

    const hitung = () => {
        const qty = Math.floor(Number(jumlah.value));
        total.textContent = rupiah(
            Number.isFinite(qty) && qty > 0 ? qty * harga : 0,
        );
    };

    jumlah.addEventListener("input", hitung);
    hitung();

    form.addEventListener("submit", (e) => {
        e.preventDefault();

        tombol.disabled = true;
        tombol.textContent = "Memproses...";

        setTimeout(() => {
            tombol.disabled = false;
            tombol.textContent = "Buat Pesanan";
            info.classList.remove("hidden");
        }, 700);
    });
});
