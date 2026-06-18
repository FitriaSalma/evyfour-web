const headerEl = document.querySelector('.navbar-home');

window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
        headerEl.classList.add('bg-dark');
    } else if (window.scrollY <= 50) {
        headerEl.classList.remove('bg-dark');
    }
});