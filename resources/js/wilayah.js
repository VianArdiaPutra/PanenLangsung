/**
 * Dropdown berantai Provinsi -> Kabupaten/Kota (vanilla JS).
 * Pemakaian: bungkus kedua select dengan <form data-wilayah data-url="...">,
 * lalu beri atribut data-wilayah-provinsi dan data-wilayah-kabupaten pada select.
 */
export function initWilayah() {
    document.querySelectorAll("[data-wilayah]").forEach((wadah) => {
        const provinsi = wadah.querySelector("[data-wilayah-provinsi]");
        const kabupaten = wadah.querySelector("[data-wilayah-kabupaten]");

        if (!provinsi || !kabupaten) {
            return;
        }

        const url = wadah.dataset.url;
        const kosong = kabupaten.dataset.kosong || "Pilih kabupaten/kota";

        const isi = (daftar, terpilih) => {
            kabupaten.replaceChildren(new Option(kosong, ""));
            daftar.forEach((item) => {
                kabupaten.add(
                    new Option(
                        item.nama,
                        item.id,
                        false,
                        String(item.id) === String(terpilih),
                    ),
                );
            });
        };

        const muat = async (provinsiId, terpilih = "") => {
            if (!provinsiId) {
                kabupaten.replaceChildren(
                    new Option("Pilih provinsi dulu", ""),
                );
                kabupaten.disabled = true;
                return;
            }

            kabupaten.replaceChildren(new Option("Memuat...", ""));
            kabupaten.disabled = true;

            try {
                const respons = await fetch(`${url}/${provinsiId}`, {
                    headers: { Accept: "application/json" },
                });
                if (!respons.ok) {
                    throw new Error("Gagal memuat wilayah");
                }
                isi(await respons.json(), terpilih);
            } catch (e) {
                kabupaten.replaceChildren(
                    new Option("Gagal memuat, coba lagi", ""),
                );
            } finally {
                kabupaten.disabled = !provinsi.value;
            }
        };

        provinsi.addEventListener("change", () => muat(provinsi.value));
        muat(provinsi.value, kabupaten.dataset.terpilih || "");
    });
}
