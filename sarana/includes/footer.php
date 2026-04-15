    </div>

    <div class="glass-divider"></div>

    <footer class="text-center py-5 mt-5">
        <p class="text-secondary mb-0">&copy; 2024 Aspirasi Sarana Sekolah. Dibuat dengan <i class="fas fa-heart text-neon-pink"></i> untuk pendidikan.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth animations and neon effects
        document.addEventListener('DOMContentLoaded', function() {
            // Navbar scroll effect
            window.addEventListener('scroll', () => {
                const navbar = document.querySelector('.navbar');
                if (window.scrollY > 50) {
                    navbar.style.background = 'rgba(10, 10, 10, 0.98)';
                    navbar.style.boxShadow = '0 10px 40px rgba(0,0,0,0.5)';
                } else {
                    navbar.style.background = 'rgba(10, 10, 10, 0.95)';
                    navbar.style.boxShadow = '0 8px 32px rgba(0,0,0,0.3)';
                }
            });

            // Form focus neon glow
            const forms = document.querySelectorAll('.form-control, .form-select');
            forms.forEach(form => {
                form.addEventListener('focus', function() {
                    this.closest('.input-group')?.style.setProperty('box-shadow', '0 0 20px rgba(0, 212, 255, 0.3)');
                });
                form.addEventListener('blur', function() {
                    this.closest('.input-group')?.style.removeProperty('box-shadow');
                });
            });

            // Table row animations
            const rows = document.querySelectorAll('.table tbody tr');
            rows.forEach(row => {
                row.addEventListener('mouseenter', () => {
                    row.style.transform = 'scale(1.02)';
                });
                row.addEventListener('mouseleave', () => {
                    row.style.transform = 'scale(1)';
                });
            });

            // Confirm dialogs enhancement
            const links = document.querySelectorAll('a[onclick*="confirm"]');
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (confirm(this.getAttribute('onclick').match(/confirm\('(.+?)'\)/)[1])) {
                        window.location = this.href;
                    }
                });
            });
        });
    </script>
</body>
</html>
