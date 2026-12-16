import flatpickr from "flatpickr";
import { Indonesian } from "flatpickr/dist/l10n/id.js";
import "flatpickr/dist/flatpickr.min.css";

/**
 * Pemilih tanggal berbahasa Indonesia.
 * <input data-tanggal> untuk tanggal saja, <input data-tanggal-waktu> untuk tanggal dan jam.
 * data-min / data-max (contoh: "today") membatasi rentang.
 * Nilai yang dikirim ke server tetap berformat Y-m-d atau Y-m-d H:i.
 */
function tambahTombol(instance, teks, aksi) {
    const tombol = document.createElement("button");
    tombol.type = "button";
    tombol.textContent = teks;
    tombol.className =
        "w-full border-t border-slate-200 py-2 text-sm font-semibold text-green-800 hover:bg-green-50";
    tombol.addEventListener("click", aksi);
    instance.calendarContainer.appendChild(tombol);
}

document.addEventListener("DOMContentLoaded", () => {
    document
        .querySelectorAll("[data-tanggal], [data-tanggal-waktu]")
        .forEach((el) => {
            const denganJam = el.hasAttribute("data-tanggal-waktu");

            const fp = flatpickr(el, {
                locale: Indonesian,
                altInput: true,
                altFormat: denganJam ? "d F Y, H:i" : "d F Y",
                dateFormat: denganJam ? "Y-m-d H:i" : "Y-m-d",
                enableTime: denganJam,
                time_24hr: true,
                disableMobile: true,
                minDate: el.dataset.min || null,
                maxDate: el.dataset.max || null,
                onReady: (_tanggal, _teks, instance) => {
                    if (denganJam) {
                        tambahTombol(instance, "OK", () => instance.close());
                    } else {
                        tambahTombol(instance, "Hari ini", () => {
                            // Jam disetel 00:00 agar tidak dianggap melewati batas "today".
                            const hariIni = new Date();
                            hariIni.setHours(0, 0, 0, 0);
                            instance.setDate(hariIni, true);
                            instance.close();
                        });
                    }
                },
            });

            // Kolom tampilan menggantikan kolom asli, jadi penanda wajib ikut dipindah.
            if (el.hasAttribute("data-wajib")) {
                fp.altInput.setAttribute("data-wajib", "");
            }
            fp.altInput.placeholder = denganJam
                ? "Pilih tanggal dan jam"
                : "Pilih tanggal";
        });
});
