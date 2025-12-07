    <footer class="footer bg-dark text-white text-center py-4">
        <div class="">
            <a href="https://facebook.com" target="_blank" class="text-white me-3">
            <i class="fab fa-facebook fa-lg"></i>
            </a>
            <a href="https://twitter.com" target="_blank" class="text-white me-3">
            <i class="fab fa-twitter fa-lg"></i>
            </a>
            <a href="https://instagram.com" target="_blank" class="text-white me-3">
            <i class="fab fa-instagram fa-lg"></i>
            </a>
            <a href="https://linkedin.com/in" target="_blank" class="text-white">
            <i class="fab fa-linkedin fa-lg"></i>
            </a>
        </div>
        <div>
            <i class="fa-regular fa-copyright"></i> 2025 The Artisan Hub. All rights reserved.
        </div>
    </footer>
    <script src="./asset/bootstrap/bootstrap.bundle.min.js"></script>
    <script>
        let currentFontSize = 20;
        function changeFontSize(action) {
            if (action === "increase") currentFontSize += 2;
            else if (action === "decrease") currentFontSize = Math.max(12, currentFontSize - 2);
            document.body.style.fontSize = currentFontSize + 'px';
        }
        document.addEventListener("DOMContentLoaded", function() {
            const sections = document.querySelectorAll('.fade-section');
            
            sections.forEach(section => {
            section.style.opacity = 0;
            section.style.transform = "translateY(30px)";
            section.style.transition = "all 0.8s ease";
            });
            function handleScroll() {
            sections.forEach(section => {
                const rect = section.getBoundingClientRect();
                
                if (rect.top < window.innerHeight - 100 && rect.bottom > 100) {
                section.style.opacity = 1;
                section.style.transform = "translateY(0)";
                } 
               
                else {
                section.style.opacity = 0;
                section.style.transform = "translateY(30px)";
                }
            });
            }
            window.addEventListener('scroll', handleScroll);
            handleScroll();
        });
    </script>
</body>
</html>