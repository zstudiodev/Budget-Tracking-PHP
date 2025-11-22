    <script src="public/js/main.js"></script>
    <script>
        // Fallback: if main.js didn't load or toggleTheme is missing, ensure theme preference is applied
        (function(){
            function applySavedTheme() {
                try {
                    var theme = localStorage.getItem('theme');
                    if (theme === 'dark') document.body.classList.add('dark-mode');
                    else document.body.classList.remove('dark-mode');
                } catch (e) {}
            }

            // If toggleTheme isn't defined yet, apply saved theme now.
            if (typeof toggleTheme === 'undefined') {
                document.addEventListener('DOMContentLoaded', applySavedTheme);
            }
        })();
    </script>
</body>
</html>
