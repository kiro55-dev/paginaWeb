        document.addEventListener('DOMContentLoaded', () => {
            const menuToggle = document.getElementById('menu-toggle');
            const sidebar = document.querySelector('.sidebar');

            const isMobile = () => window.innerWidth < 768;

            document.addEventListener('click', (e) => {
                // Solo en móvil y si el menú está abierto
                if (!isMobile()) return;
                if (!menuToggle.checked) return;

                // Si el clic ha sido dentro del sidebar -> no cerrar
                if (sidebar.contains(e.target)) return;

                // Si el clic ha sido sobre el propio botón/label que abre el menú -> no cerrar
                if (e.target.closest('label[for="menu-toggle"]') || e.target === menuToggle) return;

                // Si llegamos aquí, el clic fue fuera del sidebar y del botón -> cerrar menú
                menuToggle.checked = false;
            });
        });