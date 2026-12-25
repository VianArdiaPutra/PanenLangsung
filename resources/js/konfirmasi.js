/**
 * Konfirmasi kedua untuk aksi penting, tampil sebagai dialog.
 * Pasang pada <form>:
 *   data-konfirmasi="Isi pesan (pakai **teks** untuk menebalkan)" (wajib)
 *   data-konfirmasi-judul="Judul"                                 (opsional)
 *   data-konfirmasi-tombol="Teks tombol OK"                       (opsional)
 *   data-konfirmasi-bahaya                                        (opsional, tombol OK berwarna merah)
 * Dialog baru muncul setelah validasi form lolos.
 * Bila dibatalkan, form menerima event "konfirmasi-batal".
 */
const KELAS_OK =
    "min-w-28 rounded-xl px-6 py-3 text-base font-semibold text-white transition duration-200";
const WARNA_NORMAL = "bg-green-800 hover:bg-green-900";
const WARNA_BAHAYA = "bg-red-600 hover:bg-red-700";

let dialog = null;

function buatDialog() {
    const el = document.createElement("dialog");
    el.className =
        "m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-slate-200 bg-white p-0 text-slate-900 shadow-xl backdrop:bg-slate-900/40";
    el.innerHTML = `
        <form method="dialog" class="p-7">
            <h2 class="text-xl font-bold" data-judul></h2>
            <p class="mt-3 text-base text-slate-600" data-pesan></p>
            <div class="mt-7 flex justify-end gap-3">
                <button type="submit" value="batal"
                        class="min-w-28 rounded-xl border border-slate-200 px-6 py-3 text-base font-semibold text-slate-700 transition duration-200 hover:bg-slate-50">Batal</button>
                <button type="submit" value="ok" data-ok></button>
            </div>
        </form>`;

    // Klik di area latar (di luar kotak) menutup dialog.
    el.addEventListener("click", (e) => {
        if (e.target === el) {
            el.close();
        }
    });

    document.body.appendChild(el);

    return el;
}

/** Render teks dengan penanda **tebal** menggunakan DOM node (aman dari XSS). */
function isiPesan(el, teks) {
    el.textContent = "";

    for (const potong of teks.split(/(\*\*[^*]+\*\*)/g)) {
        if (
            potong.startsWith("**") &&
            potong.endsWith("**") &&
            potong.length > 4
        ) {
            const tebal = document.createElement("strong");
            tebal.className = "font-semibold text-slate-900";
            tebal.textContent = potong.slice(2, -2);
            el.appendChild(tebal);
        } else if (potong) {
            el.appendChild(document.createTextNode(potong));
        }
    }
}

document.addEventListener("submit", (e) => {
    const form = e.target;

    if (!(form instanceof HTMLFormElement) || !form.dataset.konfirmasi) {
        return;
    }

    e.preventDefault();

    dialog ??= buatDialog();
    dialog.querySelector("[data-judul]").textContent =
        form.dataset.konfirmasiJudul || "Konfirmasi";
    isiPesan(dialog.querySelector("[data-pesan]"), form.dataset.konfirmasi);

    const ok = dialog.querySelector("[data-ok]");
    ok.textContent = form.dataset.konfirmasiTombol || "OK";
    ok.className = `${KELAS_OK} ${"konfirmasiBahaya" in form.dataset ? WARNA_BAHAYA : WARNA_NORMAL}`;

    dialog.returnValue = "";
    dialog.addEventListener(
        "close",
        () => {
            if (dialog.returnValue === "ok") {
                form.submit();
            } else {
                form.dispatchEvent(new CustomEvent("konfirmasi-batal"));
            }
        },
        { once: true },
    );

    dialog.showModal();
});
