document.addEventListener('DOMContentLoaded', function() {
    
    // Faculty Filtering
    const deptFilter = document.getElementById('departmentFilter');
    const roleFilter = document.getElementById('designationFilter');
    const nameFilter = document.querySelector('input[placeholder="Search Faculty Name"]');
    const facultyItems = document.querySelectorAll('.faculty-item');

    function filterFaculty() {
        const deptValue = deptFilter ? deptFilter.value.toLowerCase() : '';
        const roleValue = roleFilter ? roleFilter.value.toLowerCase() : '';
        const nameValue = nameFilter ? nameFilter.value.toLowerCase() : '';

        facultyItems.forEach(item => {
            const itemDept = item.getAttribute('data-dept').toLowerCase();
            const itemRole = item.getAttribute('data-role').toLowerCase();
            const itemName = item.querySelector('.faculty-name').textContent.toLowerCase();

            let matchesDept = !deptValue || itemDept === deptValue;
            let matchesRole = !roleValue || roleValue === 'all designations' || itemRole.includes(roleValue);
            let matchesName = !nameValue || itemName.includes(nameValue);

            if (matchesDept && matchesRole && matchesName) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }

    if(deptFilter) deptFilter.addEventListener('change', filterFaculty);
    if(roleFilter) roleFilter.addEventListener('change', filterFaculty);
    if(nameFilter) nameFilter.addEventListener('keyup', filterFaculty);

    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('shadow-md');
        } else {
            navbar.classList.remove('shadow-md');
        }
    });
    // Global Scroll Animation
    const revealElements = document.querySelectorAll('.reveal');

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                observer.unobserve(entry.target); // Animates only once
            }
        });
    }, {
        root: null,
        threshold: 0.15, // Trigger when 15% visible
        rootMargin: "0px"
    });

    revealElements.forEach(el => revealObserver.observe(el));
});
