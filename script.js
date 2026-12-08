const tombolMenu = document.getElementById("menu-toggle");
const navigasi = document.getElementById("site-nav");

if (tombolMenu && navigasi) {
    tombolMenu.addEventListener("click", function () {
        const menuTerbuka = navigasi.classList.toggle("is-open");
        tombolMenu.setAttribute("aria-expanded", menuTerbuka);
    });
}
