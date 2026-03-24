        </div>
<!-- End Main Content -->
</div>
<!-- End Row -->
</div>
<!-- End Container -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base_path ?>js/script.js"></script>
<script>
    // Sidebar Toggle for Mobile
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        });
    }
    
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        });
    }
    
    // Add animation classes on scroll
    const animateElements = document.querySelectorAll('.card, .stat-card');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in');
            }
        });
    }, { threshold: 0.1 });
    
    animateElements.forEach(el => observer.observe(el));
    
    // Active menu highlighting
    const currentPage = window.location.pathname.split('/').pop();
    document.querySelectorAll('.menu-btn').forEach(btn => {
        if (btn.getAttribute('href').includes(currentPage)) {
            btn.classList.add('active');
        }
    });
</script>
</body>
</html>