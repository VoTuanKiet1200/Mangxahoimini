
function applyTheme() {
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-mode');
        document.documentElement.classList.add('dark-mode');
        const btn = document.getElementById('toggle-dark');
        if (btn) btn.innerHTML = '<i class="bi bi-sun-fill"></i> Chế độ sáng';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    applyTheme();

    const toggleBtn = document.getElementById('toggle-dark');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            document.body.classList.toggle('dark-mode');
            document.documentElement.classList.toggle('dark-mode');

            const isDark = document.body.classList.contains('dark-mode');
            this.innerHTML = isDark ? '<i class="bi bi-sun-fill"></i> Chế độ sáng' : '<i class="bi bi-moon-stars-fill"></i> Chế độ tối';
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        });
    }
});
