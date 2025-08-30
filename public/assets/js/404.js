// Initialisation des icônes Lucide
lucide.createIcons();

// Gestion du bouton "Page précédente"
document.getElementById('goBack').addEventListener('click', function (e) {
    e.preventDefault();
    window.history.back();
});

// Animation supplémentaire pour les éléments
document.addEventListener('DOMContentLoaded', function () {
    const elements = document.querySelectorAll('.scroll-reveal');

    elements.forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';

        setTimeout(() => {
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, 100 + (index * 100));
    });

    // Effet de saisie pour le message
    const message = document.querySelector('p');
    const originalText = message.textContent;
    message.textContent = '';

    let i = 0;
    const typeWriter = setInterval(() => {
        if (i < originalText.length) {
            message.textContent += originalText.charAt(i);
            i++;
        } else {
            clearInterval(typeWriter);
        }
    }, 20);
});