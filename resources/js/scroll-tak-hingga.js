/**
 * Scroll tanpa batas: saat bagian bawah daftar mendekati layar, muatan berikutnya
 * diambil lewat fetch lalu kartunya ditambahkan ke grid. Tanpa JavaScript, tautan
 * nomor halaman (di dalam <noscript>) tetap bisa dipakai.
 */
document.addEventListener("DOMContentLoaded", () => {
    const grid = document.querySelector("[data-scroll-tak-hingga]");
    const sentinel = document.querySelector("[data-sentinel]");

    if (!grid || !sentinel || !("IntersectionObserver" in window)) {
        return;
    }

    const status = document.querySelector("[data-status]");
    const hitung = document.querySelector("[data-hitung]");
    let berikutnya = grid.dataset.berikutnya || null;
    let memuat = false;

    const tulisStatus = (teks) => {
        if (status) {
            status.textContent = teks;
        }
    };

    const muat = async () => {
        if (memuat || !berikutnya) {
            return;
        }

        memuat = true;
        tulisStatus("Memuat produk...");

        try {
            const respons = await fetch(berikutnya, {
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "application/json",
                },
            });

            if (!respons.ok) {
                throw new Error("Gagal memuat");
            }

            const data = await respons.json();
            grid.insertAdjacentHTML("beforeend", data.html);
            berikutnya = data.berikutnya;

            if (hitung) {
                hitung.textContent = grid.children.length;
            }

            tulisStatus(berikutnya ? "" : "Semua produk sudah ditampilkan.");
        } catch (e) {
            tulisStatus(
                "Gagal memuat produk. Gulir lagi untuk mencoba kembali.",
            );
        } finally {
            memuat = false;

            // Periksa ulang: bila bagian bawah masih terlihat di layar, muat lagi.
            if (berikutnya) {
                pengamat.unobserve(sentinel);
                pengamat.observe(sentinel);
            }
        }
    };

    const pengamat = new IntersectionObserver(
        (entri) => {
            if (entri[0].isIntersecting) {
                muat();
            }
        },
        { rootMargin: "400px" },
    );

    pengamat.observe(sentinel);
});
