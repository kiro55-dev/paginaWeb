// Lógica para el menú móvil
document.addEventListener('DOMContentLoaded', () => {
    const btnMobile = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    if (btnMobile && mobileMenu) {
        btnMobile.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }
});