<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil | lalongipontaine</title>
    <meta name="authot" content="Guilhem Torres">
    <meta name="description" content="La longipontaine une course solidaire. retrouve ici toutes les informations pratiques de la course : histoire, parcours, inscription, dossards, résultats ! ">
    <meta name="key words" content="course, running, solidaire, association, marche">

    <link type="image/svg" rel="icon" href="assets/images/logo_final.svg" >
    <link rel="stylesheet" href="style.css">

</head>
<header>
<div class="header">
    <nav class="header_nav">
        <a href="accueil.php">
            <img src="assets/images/logo_final.svg" alt="logo gare o gazelles" width="100px" class="header_logo">
        </a>
        <div class="header_nav_links">
            <ul class="header_nav_list">
                <li class="header_nav_list-item"><a href="accueil.php">Accueil</a></li>
                <li class="header_nav_list-item"><a href="histoire.php">Histoire</a></li>
                <li class="header_nav_list-item"><a href="inscription.php">Inscription</a></li>
                <li class="header_nav_list-item"><a href="photos.php">Photos</a></li>
            </ul>
        </div>
        <img src="assets/images/bouton_ouvert.png" alt="menu hamburger" class="header_menu_hamburger" width="30px" id="menu-icon"> 
    </nav>
</div>
</header>
<body>
    

    <script>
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



    </script>

