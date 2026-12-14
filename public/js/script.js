// Menu mobile
document.documentElement.classList.add('js');
const bouton = document.querySelector('.burger');
const menu = document.querySelector('.menu');
bouton.addEventListener('click', () => {
    const ouvert = menu.classList.toggle('ouvert');
    bouton.setAttribute('aria-expanded', ouvert);
});
