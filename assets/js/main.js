const navToggle = document.getElementById('navToggle');
const navLinks = document.getElementById('navLinks');
const themeToggle = document.getElementById('themeToggle');

function toggleTheme() {
    const isDark = document.body.classList.toggle('theme-dark');
    if (isDark) {
        document.body.classList.remove('theme-light');
        localStorage.setItem('freshTheme', 'dark');
    } else {
        document.body.classList.add('theme-light');
        localStorage.setItem('freshTheme', 'light');
    }
    updateThemeLabel();
}

function updateThemeLabel() {
    if (!themeToggle) return;
    const isDark = document.body.classList.contains('theme-dark');
    themeToggle.innerHTML = `${isDark ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>'} <span>${isDark ? 'Light Mode' : 'Dark Mode'}</span>`;
}

function openWhatsApp() {
    window.open('https://wa.me/1234567890?text=Hello%20Fresh%20Harvest%20Team', '_blank');
}

function initTheme() {
    const savedTheme = localStorage.getItem('freshTheme');
    if (savedTheme === 'dark') {
        document.body.classList.add('theme-dark');
        document.body.classList.remove('theme-light');
    } else {
        document.body.classList.add('theme-light');
        document.body.classList.remove('theme-dark');
    }
    updateThemeLabel();
}

if (navToggle && navLinks) {
    navToggle.addEventListener('click', () => {
        navLinks.classList.toggle('open');
    });
    navLinks.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            navLinks.classList.remove('open');
        });
    });
}

if (themeToggle) {
    themeToggle.addEventListener('click', toggleTheme);
}

window.addEventListener('load', initTheme);
