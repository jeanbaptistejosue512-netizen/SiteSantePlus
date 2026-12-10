document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.main-nav');

    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const ouvert = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', ouvert ? 'true' : 'false');
            toggle.textContent = ouvert ? '×' : '☰';
        });
    }
});
