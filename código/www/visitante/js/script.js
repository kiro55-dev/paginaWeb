document.addEventListener('DOMContentLoaded', function() {
    // Obtenemos los elementos
    const btnMenu = document.getElementById('mobile-menu-btn');
    const menuList = document.getElementById('main-menu-list');

    if(btnMenu && menuList) {
        // Escuchamos el evento 'click' en el botón
        btnMenu.addEventListener('click', function() {
            // Añadimos o quitamos la clase 'show' a la lista
            menuList.classList.toggle('show');
        });
    }
});