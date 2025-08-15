<script>
  // Tooltip init
    document.addEventListener('DOMContentLoaded', function() {
    [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]')).forEach(function (element) {
        new bootstrap.Tooltip(element);
    });
    
        // Smooth page transitions
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
                });
            });
        });
    });
</script>