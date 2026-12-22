<footer class="site-footer">
    <div class="footer-grid container">
        <div>
            <h4>One School Gateway</h4>
            <p class="mt-2 text-sm" style="color:var(--slate-400);">Manage your school fees and payments anytime.</p>
        </div>
        <div>
            <h4>Resources</h4>
            <a href="#">Help Center</a>
            <a href="#">Documentation</a>
            <a href="#">API Docs</a>
        </div>
        <div>
            <h4>Product</h4>
            <a href="#">Features</a>
            <a href="#">Pricing</a>
            <a href="#">Roadmap</a>
        </div>
        <div>
            <h4>Company</h4>
            <a href="#">About</a>
            <a href="#">Blog</a>
            <a href="#">Careers</a>
        </div>
    </div>
    <div class="footer-bottom container">
        <p>&copy; 2026 One School Gateway. All rights reserved.</p>
        <div>
            <a href="#">Privacy</a>
            <a href="#">Terms</a>
        </div>
    </div>
</footer>

<script>
    // Theme toggle + smooth scroll
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({ behavior: 'smooth' });
            });
        });
    });
</script>
