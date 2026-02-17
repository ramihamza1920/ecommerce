document.addEventListener('DOMContentLoaded', () => {
    // Initialisation des tooltips Bootstrap
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

    // Confirmation avant suppression
    const removeButtons = document.querySelectorAll('.btn-danger');
    removeButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            if (!confirm('Voulez-vous vraiment supprimer cet article ?')) {
                e.preventDefault();
            }
        });
    });

    // Animation des cartes produits
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        setTimeout(() => {
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 150);

        // Effet d'agrandissement au survol
        card.addEventListener('mouseenter', () => {
            card.style.transition = 'transform 0.4s ease, box-shadow 0.4s ease';
            card.style.zIndex = '10'; // Évite les chevauchements
        });
        card.addEventListener('mouseleave', () => {
            card.style.transition = 'transform 0.4s ease, box-shadow 0.4s ease';
            card.style.zIndex = '1';
        });
    });

    // Gestion de la sidebar
    const sidebar = document.querySelector('.sidebar');
    const toggler = document.querySelector('.navbar-toggler');
    const mainContent = document.querySelector('.main-content');
    toggler.addEventListener('click', () => {
        sidebar.classList.toggle('hidden');
        sidebar.classList.toggle('active');
        mainContent.classList.toggle('full');
    });

    // Animation des boutons au clic
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('click', () => {
            button.classList.add('animate__animated', 'animate__pulse');
            setTimeout(() => {
                button.classList.remove('animate__animated', 'animate__pulse');
            }, 500);
        });
    });
});