    <!-- Minimal footer for auth pages -->
    <footer style="margin-top: auto; padding: 2rem 0; text-align: center; border-top: 1px solid var(--glass-border); background: var(--color-bg-light);">
        <div class="container">
            <p style="color: var(--color-text-muted); font-size: 0.9rem;">
                &copy; <?= date("Y") ?> Otaku Nation. All rights reserved.
            </p>
        </div>
    </footer>
    
    <!-- Global JS for auth pages -->
    <script>
        // Simple header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('.site-header');
            if (window.scrollY > 50) {
                header.style.background = 'rgba(15, 23, 42, 0.95)';
                header.style.boxShadow = '0 4px 30px rgba(0, 0, 0, 0.5)';
            } else {
                header.style.background = 'rgba(15, 23, 42, 0.8)';
                header.style.boxShadow = 'none';
            }
        });
    </script>

</body>
</html>