/** Pesan validasi bawaan browser dalam bahasa Indonesia. */
function pesanUntuk(el) {
    const v = el.validity;

    if (v.valueMissing) {
        if (el.type === "checkbox")
            return "Centang kotak ini untuk melanjutkan.";
        if (el.tagName === "SELECT") return "Pilih salah satu opsi.";
        return "Kolom ini wajib diisi.";
    }
    if (v.typeMismatch)
        return el.type === "email"
            ? "Format email tidak valid."
            : "Format isian tidak valid.";
    if (v.tooShort) return `Minimal ${el.minLength} karakter.`;
    if (v.rangeUnderflow) return `Nilai minimal ${el.min}.`;
    if (v.rangeOverflow) return `Nilai maksimal ${el.max}.`;
    if (v.stepMismatch) return "Nilai tidak sesuai kelipatan yang diizinkan.";
    if (v.patternMismatch) return "Format isian tidak sesuai.";

    return "";
}

// Event 'invalid' tidak menggelembung, jadi dipasang di fase capture.
document.addEventListener(
    "invalid",
    (e) => {
        e.target.setCustomValidity("");
        e.target.setCustomValidity(pesanUntuk(e.target));
    },
    true,
);

["input", "change"].forEach((nama) => {
    document.addEventListener(
        nama,
        (e) => e.target.setCustomValidity?.(""),
        true,
    );
});

// Banner (sukses atau error) yang punya atribut data-gulir otomatis digulir ke layar.
document.addEventListener("DOMContentLoaded", () => {
    document
        .querySelector("[data-gulir]")
        ?.scrollIntoView({ block: "start", behavior: "smooth" });
});
