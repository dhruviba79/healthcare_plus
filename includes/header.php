
<style>
/* HEALTHCARE PLUS LOGO */

.navbar-brand {
    display: flex;
    align-items: center;
    text-decoration: none;
    flex-shrink: 0;
}

.website-logo {
    width: 190px;
    height: 65px;
    object-fit: contain;
    display: block;
    transition: transform 0.3s ease;
}

.navbar-brand:hover .website-logo {
    transform: scale(1.04);
}

@media (max-width: 768px) {
    .website-logo {
        width: 150px;
        height: 55px;
    }
}

@media (max-width: 480px) {
    .website-logo {
        width: 125px;
        height: 48px;
    }
}
</style>

<a href="index.php" class="navbar-brand">
    <img src="image/healthcare-plus-logo.png"
         alt="Healthcare Plus Logo"
         class="website-logo">
</a>
