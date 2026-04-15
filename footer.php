    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <a href="index.php" class="logo" style="margin-bottom: 1.5rem;">
                        <div class="logo-icon"><i class="ph ph-sword"></i></div>
                        Otaku Nation
                    </a>
                    <p>Elevating personal tech aesthetics. We merge Deep Slate minimalism with Neon Cyan pulse to bring you the future of lifestyle gear.</p>

                </div>
                
                <div class="footer-col">
                    <h4>Shop</h4>
                    <div class="footer-links">
                        <a href="products.php">All Products</a>
                        <a href="#">New Arrivals</a>
                        <a href="#">Tech Accessories</a>
                        <a href="#">Apparel</a>
                    </div>
                </div>
                
                <div class="footer-col">
                    <h4>Support</h4>
                    <div class="footer-links">
                        <a href="#">FAQ</a>
                        <a href="#">Shipping</a>
                        <a href="#">Returns</a>
                        <a href="#">Contact Us</a>
                    </div>
                </div>
                
                <div class="footer-col">
                    <h4>Stay Connected</h4>
                    <p>Join our newsletter for early access to drops and exclusive content.</p>

                </div>
            </div>
            
            <div class="footer-bottom">
                &copy; <?= date("Y") ?> Otaku Nation. All rights reserved.
            </div>
        </div>
    </footer>
    
    <!-- Global JS -->
    <script>
        // Simple script for header scroll effect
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

        // Add to Cart / Buy Now handler
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.add-to-cart-btn, .buy-now-btn');
            if (!btn) return;
            
            const card = btn.closest('.product-card');
            if (!card) return;

            // Extract product information
            const title = card.querySelector('.product-title')?.innerText || 'Unknown Product';
            const priceText = card.querySelector('.product-price')?.innerText || '0';
            const category = card.querySelector('.product-category')?.innerText || 'Uncategorized';
            
            let image = '';
            const imgEl = card.querySelector('.product-image img');
            const aEl = card.querySelector('a.product-image'); // Specially for products.php
            
            if (imgEl) {
                image = imgEl.getAttribute('src');
            } else if (aEl) {
                const bg = aEl.style.backgroundImage;
                if (bg) {
                    image = bg.replace(/^url\(['"]?/, '').replace(/['"]?\)$/, '');
                }
            }
            
            // Generate simple ID from title
            let hash = 0;
            for (let i = 0; i < title.length; i++) {
                hash = ((hash << 5) - hash) + title.charCodeAt(i);
                hash |= 0; // Convert to 32bit integer
            }
            const productId = Math.abs(hash).toString();

            // Form creation
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'add_to_cart.php';
            form.style.display = 'none';

            const addInput = (name, value) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = value;
                form.appendChild(input);
            };

            addInput('product_id', productId);
            addInput('product_name', title);
            addInput('product_price', priceText);
            addInput('product_image', image);
            addInput('product_category', category);

            if (btn.classList.contains('buy-now-btn')) {
                addInput('action', 'buy_now');
            } else {
                addInput('action', 'add');
            }

            document.body.appendChild(form);
            form.submit();
        });
    </script>

</body>
</html>

