/**
 * Validasi tambahan di sisi browser sebelum form dikirim ke server:
 * 1. Format & ukuran foto (atribut data-maks-kb)
 * 2. Kecocokan password & password_confirmation
 * 3. Format nomor HP (sesuai TeleponNormalizer: 08xx / 628xx, 8-12 digit setelah 8)
 */
const TIPE_GAMBAR = ["image/jpeg", "image/png", "image/webp"];
const EKSTENSI_GAMBAR = /\.(jpe?g|png|webp)$/i;

function cekFoto(el) {
    const file = el.files?.[0];
    if (!file) {
        el.setCustomValidity("");
        return;
    }

    const tipeValid = file.type
        ? TIPE_GAMBAR.includes(file.type)
        : EKSTENSI_GAMBAR.test(file.name);

    if (!tipeValid) {
        el.setCustomValidity("Foto harus berformat JPG, PNG, atau WebP.");
        el.reportValidity();
        return;
    }

    const maksKb = Number(el.dataset.maksKb || 0);
    if (maksKb > 0 && file.size > maksKb * 1024) {
        const maksMb = Math.round(maksKb / 1024);
        el.setCustomValidity(`Ukuran foto maksimal ${maksMb} MB.`);
        el.reportValidity();
        return;
    }

    el.setCustomValidity("");
}

function cekKonfirmasiSandi(form) {
    if (!form) return;
    const sandi = form.querySelector('input[name="password"]');
    const konfirmasi = form.querySelector(
        'input[name="password_confirmation"]',
    );
    if (!sandi || !konfirmasi) return;

    if (konfirmasi.value && konfirmasi.value !== sandi.value) {
        konfirmasi.setCustomValidity("Konfirmasi kata sandi tidak cocok.");
    } else {
        konfirmasi.setCustomValidity("");
    }
}

function cekTelepon(el) {
    const digit = el.value.replace(/\D+/g, "");
    if (!digit) {
        el.setCustomValidity("");
        return;
    }

    const kode = el.dataset.kodeNegara || "62";
    let normal = kode + digit;
    if (digit.startsWith(kode)) {
        normal = digit;
    } else if (digit.startsWith("0")) {
        normal = kode + digit.slice(1);
    }

    const pola = new RegExp(`^${kode}8\\d{8,12}$`);
    el.setCustomValidity(
        pola.test(normal) ? "" : "Nomor HP tidak valid. Contoh: 081234567890.",
    );
}

// Jalan di fase bubble (setelah reset setCustomValidity di pesan-form.js)
document.addEventListener("change", (e) => {
    const el = e.target;
    if (
        el instanceof HTMLInputElement &&
        el.type === "file" &&
        el.dataset.maksKb
    ) {
        cekFoto(el);
    }
});

document.addEventListener("input", (e) => {
    const el = e.target;
    if (!(el instanceof HTMLInputElement)) return;

    if (el.name === "password" || el.name === "password_confirmation") {
        cekKonfirmasiSandi(el.form);
    }

    if (el.name === "telepon") {
        cekTelepon(el);
    }
});
