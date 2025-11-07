document.addEventListener('DOMContentLoaded', () => {
    const menuHamburger = document.getElementById("menu-icon");
    const navLinks = document.querySelector(".header_nav_links");
    const blurOverlay = document.querySelector(".blur-overlay");

    menuHamburger.addEventListener('click', () => {
        const isOpen = navLinks.classList.toggle('mobile-menu');

        menuHamburger.src = isOpen
            ? "assets/images/bouton_fermerv2.png"
            : "assets/images/bouton_ouvert.png";

        blurOverlay.classList.toggle('active', isOpen);
        document.body.classList.toggle('no-scroll', isOpen);
    });

    blurOverlay.addEventListener('click', () => {
        navLinks.classList.remove('mobile-menu');
        blurOverlay.classList.remove('active');
        document.body.classList.remove('no-scroll');
        menuHamburger.src = "assets/images/bouton_ouvert.png";
    });
});