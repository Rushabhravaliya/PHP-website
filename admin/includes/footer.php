        </main><!-- /.admin-content -->
    </div><!-- /.admin-main -->

    <script>
        // Show mobile sidebar toggle button on small screens
        (function () {
            var toggle = document.getElementById('sidebarToggle');
            var sidebar = document.getElementById('adminSidebar');

            function checkWidth() {
                if (window.innerWidth <= 768) {
                    toggle.style.display = 'flex';
                } else {
                    toggle.style.display = 'none';
                    sidebar.classList.remove('open');
                }
            }

            checkWidth();
            window.addEventListener('resize', checkWidth);

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function (e) {
                if (window.innerWidth <= 768 &&
                    !sidebar.contains(e.target) &&
                    !toggle.contains(e.target)) {
                    sidebar.classList.remove('open');
                }
            });
        })();

        // Handle logout link
        (function () {
            var logoutLink = document.querySelector('a[href="login.php?logout=1"]');
            if (logoutLink) {
                logoutLink.addEventListener('click', function (e) {
                    e.preventDefault();
                    fetch('login.php?logout=1').finally(function () {
                        window.location.href = 'login.php';
                    });
                });
            }
        })();
    </script>
</body>
</html>
