document.addEventListener('DOMContentLoaded', () => {
    const reviews = document.querySelectorAll('.review');
    
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = 1;
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, {
        threshold: 0.5
    });

    reviews.forEach(review => {
        review.style.opacity = 0;
        review.style.transform = 'translateY(100px)';
        observer.observe(review);
    });
});
