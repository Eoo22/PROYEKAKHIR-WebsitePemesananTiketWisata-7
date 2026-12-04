import 'bootstrap';

// Client-side interactions & Smooth Parallax Effect
document.addEventListener('DOMContentLoaded', () => {
    // 1. Tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new window.bootstrap.Tooltip(tooltipTriggerEl);
    });

    // 2. Cinematic Hero Background Gentle Parallax
    const heroBg = document.getElementById('heroBg');
    if (heroBg) {
        window.addEventListener('scroll', () => {
            const scrollPos = window.scrollY;
            if (scrollPos < 600) {
                // Subtle upward drift for natural 3D depth
                heroBg.style.transform = `translateY(${scrollPos * 0.18}px) scale(${1.02 + scrollPos * 0.00015})`;
            }
        }, { passive: true });
    }

    // 3. Smooth Scroll-Driven Brand Compass Rotation (mengikuti arah scroll atas/bawah di semua role)
    const compassSvg = document.querySelector('.brand-compass-wrapper .compass-svg');
    if (compassSvg) {
        let targetAngle = 0;
        let currentAngle = 0;
        let lastScrollY = window.scrollY;
        let rafId = null;

        const updateCompass = () => {
            currentAngle += (targetAngle - currentAngle) * 0.14;
            compassSvg.style.transform = `rotate(${currentAngle.toFixed(2)}deg)`;

            if (Math.abs(targetAngle - currentAngle) > 0.05) {
                rafId = requestAnimationFrame(updateCompass);
            } else {
                currentAngle = targetAngle;
                compassSvg.style.transform = `rotate(${currentAngle.toFixed(2)}deg)`;
                rafId = null;
            }
        };

        window.addEventListener('scroll', () => {
            const currentScrollY = window.scrollY;
            const delta = currentScrollY - lastScrollY;
            lastScrollY = currentScrollY;

            // Scroll ke bawah -> putar searah jarum jam, scroll ke atas -> berlawanan arah jarum jam
            targetAngle += delta * 0.25;
            if (!rafId) {
                rafId = requestAnimationFrame(updateCompass);
            }
        }, { passive: true });
    }
});
