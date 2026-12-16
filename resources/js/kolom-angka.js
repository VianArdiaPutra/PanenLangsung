/** Gulir mouse tidak boleh mengubah isi kolom angka secara tidak sengaja. */
document.addEventListener(
    "wheel",
    (e) => {
        const aktif = document.activeElement;

        if (
            aktif instanceof HTMLInputElement &&
            aktif.type === "number" &&
            aktif === e.target
        ) {
            aktif.blur();
        }
    },
    { passive: true },
);
