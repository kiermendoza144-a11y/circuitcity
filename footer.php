  <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>CircuitCity</h3>
                <p>Premium Smartphones | Trusted Quality | Fast Delivery</p>
                <div class="social-links">
                      <a href="https://web.facebook.com/profile.php?id=61568835566988&_rdc=1&_rdr#" target="_blank" rel="no-referrer"><i class="fa-brands fa-facebook"></i></a>
                    <a href="https://www.instagram.com/circuit_city04/profilecard/?igsh=MTQxMHd2cm1vaWcybw==" target="_blank" rel="no-referrer"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://www.tiktok.com/@circuitcitytechtrends?lang=en&fbclid=IwZXh0bgNhZW0CMTAAAR12YcHmogKDXXANusc4aRjRsYg73Oe9fUr4LxFaQ594wmfXNClcGLFPXwk_aem_6jr0K_FMaMnkMa27PyEOdA" target="_blank" rel="no-referrer"><i class="fa-brands fa-tiktok"></i></a>
                    <a href="https://www.linkedin.com/in/circuitcity-techtrends-812b61338/?fbclid=IwZXh0bgNhZW0CMTAAAR1KJOp1GCVsv__3fJjDb3s1X1cOAeOy-y6fABxI3-fqhO94-yXYp4QJ0V0_aem_sXQtOUicXj74qsTyDmaxxg&original_referer=https%3A%2F%2Fl.facebook.com%2F" target="_blank" rel="no-referrer"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="https://www.youtube.com/@CircuitCItyTechTrends" target="_blank" rel="no-referrer"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="cart.php">Cart</a></li>
                    <li><a href="about.php">About us</a></li>
                    <li><a href="account.php">Account</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Contact</h4>
                <p><i class="fas fa-envelope"></i> support@circuitcity.com</p>
                <p><i class="fas fa-phone"></i> +63 992 997 0362</p>
                <p><i class="fas fa-map-marker-alt"></i> Mati City, Davao Oriental, Philippines</p>
            </div>
        </div>
        
        <div class="newsletter">
            <h3>Get On The List!</h3>
            <p>Sign up with your email address to receive updates.</p>
            <form id="newsletterForm" method="POST" action="api/subscribe.php">
                <input type="email" name="email" placeholder="Your email..." required>
                <button type="submit">Subscribe</button>
            </form>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; Copyright. All rights reserved.</p>
            <p>Designed by CircuitCity TechTrends</p>
        </div>
    </footer>

    <script src="js/main.js"></script>
    <?php if(isset($customJS)): ?>
        <script src="js/<?php echo $customJS; ?>"></script>
    <?php endif; ?>
</body>
</html>