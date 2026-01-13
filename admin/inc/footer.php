<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script>
    // Toggle Sidebar for Mobile
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('show');
        });
    }

    // Highlight active link
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.sidebar .nav-link');
    
    navLinks.forEach(link => {
        if(link.getAttribute('href') && currentPath.includes(link.getAttribute('href').replace('..', ''))) {
            document.querySelector('.sidebar .nav-link.active').classList.remove('active');
            document.querySelector('.sidebar .nav-link.active').classList.add('text-white');
            
            link.classList.add('active');
            link.classList.remove('text-white');
        }
    });
</script>
</body>
</html>
