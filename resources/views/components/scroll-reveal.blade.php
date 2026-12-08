<script>
    document.addEventListener("DOMContentLoaded", () => {
        // Page Transition
        document.body.classList.add('page-transition');

        // Intersection Observer
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                }
            });
        }, { threshold: 0.1 });

        // Parallax Effect
        window.addEventListener('scroll', () => {
            const parallaxImages = document.querySelectorAll('.parallax-img');
            parallaxImages.forEach(img => {
                const speed = 0.2;
                const yPos = -(window.pageYOffset * speed);
                img.style.transform = `translateY(${yPos}px)`;
            });
        });

        document.querySelectorAll('.clinic-reveal').forEach(el => observer.observe(el));
    });
</script>