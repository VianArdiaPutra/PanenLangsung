/** Toggle tampilkan / sembunyikan isi input kata sandi. */
document.addEventListener("click", (e) => {
    const tombol = e.target.closest?.("[data-toggle-sandi]");
    if (!tombol) return;

    const input = tombol.parentElement?.querySelector("input");
    if (!input) return;

    const tampil = input.type === "password";
    input.type = tampil ? "text" : "password";

    tombol.setAttribute("aria-pressed", String(tampil));
    tombol.setAttribute(
        "aria-label",
        tampil ? "Sembunyikan kata sandi" : "Tampilkan kata sandi",
    );
    tombol
        .querySelector("[data-ikon-tampil]")
        ?.classList.toggle("hidden", tampil);
    tombol
        .querySelector("[data-ikon-sembunyi]")
        ?.classList.toggle("hidden", !tampil);
});
