document.addEventListener("DOMContentLoaded", function () {
            const toggleBtn = document.getElementById('toggleTheme');
            const body = document.body;
            const savedTheme = localStorage.getItem('theme');

            if (savedTheme) {
                body.classList.add(savedTheme);
                toggleBtn.textContent = savedTheme === 'dark-mode' ? '☀️ Light Mode' : '🌙 Dark Mode';
            }

            toggleBtn.addEventListener('click', () => {
                if (body.classList.contains('dark-mode')) {
                    body.classList.remove('dark-mode');
                    body.classList.add('light-mode');
                    localStorage.setItem('theme', 'light-mode');
                    toggleBtn.textContent = '🌙 Dark Mode';
                } else {
                    body.classList.remove('light-mode');
                    body.classList.add('dark-mode');
                    localStorage.setItem('theme', 'dark-mode');
                    toggleBtn.textContent = '☀️ Light Mode';
                }
            });
        });