document.addEventListener("DOMContentLoaded", () => {
    initNavbar();
    initSmoothScroll();
    initCounters();
});

function initNavbar() {
    const navbar = document.querySelector(".navbar-custom");
    window.addEventListener("scroll", () => {
        if (window.scrollY > 50) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }
    });
}

function initSmoothScroll() {
    // Sélectionner tous les liens qui pointent vers des sections
    const scrollLinks = document.querySelectorAll('a[href^="#"]');

    scrollLinks.forEach(function (link) {
        link.addEventListener("click", function (e) {
            e.preventDefault(); // Empêcher le comportement par défaut

            // Récupérer l'ID de la section ciblée
            const targetId = this.getAttribute("href").substring(1);
            const targetElement = document.getElementById(targetId);

            if (targetElement) {
                // Calculer la position avec un décalage pour la navbar
                const offsetTop = targetElement.offsetTop - 80;

                // Faire un scroll fluide
                window.scrollTo({
                    top: offsetTop,
                    behavior: "smooth",
                });
            }
        });
    });
}

function initCounters() {
    const counters = document.querySelectorAll(".stat-number[data-target]");
    let hasAnimated = false;

    function animateCounters() {
        if (hasAnimated) return;

        counters.forEach(function (counter) {
            const target = parseInt(counter.getAttribute("data-target"));
            const duration = 2000; // 2 secondes
            const startTime = performance.now();
            function updateCounter(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);

                // Calculer la valeur actuelle avec une courbe d'animation
                const easeOut = 1 - Math.pow(1 - progress, 3);
                const currentValue = Math.floor(target * easeOut);

                counter.textContent = currentValue;

                // Continuer l'animation si pas terminée
                if (progress < 1) {
                    requestAnimationFrame(updateCounter);
                }
            }

            requestAnimationFrame(updateCounter);
        });

        hasAnimated = true;
    }

    // Observer la section des statistiques
    const statsSection = document.querySelector(".stats-section");
    if (statsSection) {
        const observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        animateCounters();
                    }
                });
            },
            { threshold: 0.5 }
        );

        observer.observe(statsSection);
    }
}
