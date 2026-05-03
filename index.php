<?php include 'includes/header.php'; ?>

<section class="hero">
    <div class="hero-content">
        <h1 class="reveal-text">Taste Happiness <br>In Every Bite</h1>
        <p class="fade-in">Discover the most aesthetic and delicious sweets crafted for the modern palate. Luxury meets Gen-Z vibes at Velvet Crumbs.</p>
        <div class="hero-btns fade-in">
            <a href="products.php" class="btn btn-primary">Shop Collection</a>
            <a href="about.php" class="btn btn-glass" style="margin-left: 20px;">Our Story</a>
        </div>
    </div>
    <div class="hero-visual">
        <img src="assets/images/hero.png" alt="Premium Sweets" class="floating-image">
    </div>
    
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
</section>

<section class="featured-products">
    <div class="section-header" style="text-align: center; margin-bottom: 60px;">
        <h2 class="fade-up">Best Sellers</h2>
        <p class="fade-up">Trending treats this week</p>
    </div>
    
    <div class="grid">
        <div class="product-card fade-up">
            <img src="assets/images/macarons.png" alt="Pastel Macarons" class="product-img" loading="lazy">
            <div class="product-info">
                <h3>Cloud Macarons</h3>
                <span class="product-price">$24.00</span>
                <button class="btn btn-primary add-to-cart" data-id="1" data-name="Cloud Macarons" data-price="24.00">Add to Cart</button>
            </div>
        </div>
        
        <div class="product-card fade-up">
            <img src="assets/images/chocolates.png" alt="Luxury Chocolates" class="product-img" loading="lazy">
            <div class="product-info">
                <h3>Midnight Truffles</h3>
                <span class="product-price">$32.00</span>
                <button class="btn btn-primary add-to-cart" data-id="2" data-name="Midnight Truffles" data-price="32.00">Add to Cart</button>
            </div>
        </div>
        
        <div class="product-card fade-up">
            <div style="height: 250px; background: var(--primary-pink-light); border-radius: 18px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                <i class="fas fa-birthday-cake" style="font-size: 4rem; color: white;"></i>
            </div>
            <div class="product-info">
                <h3>Velvet Dreams Cake</h3>
                <span class="product-price">$45.00</span>
                <button class="btn btn-primary add-to-cart" data-id="3" data-name="Velvet Dreams Cake" data-price="45.00">Add to Cart</button>
            </div>
        </div>
    </div>
</section>

<section class="testimonials" style="background: rgba(255, 175, 189, 0.1);">
    <div class="section-header" style="text-align: center; margin-bottom: 60px;">
        <h2 class="fade-up">What They Say</h2>
    </div>
    <div class="testimonial-slider fade-up" style="max-width: 800px; margin: 0 auto; text-align: center;">
        <div class="testimonial-item">
            <p style="font-size: 1.5rem; font-style: italic; margin-bottom: 20px;">"The most Instagram-mable desserts I've ever seen. And they taste even better than they look!"</p>
            <h4 style="color: var(--neon-pink);">@sweet_tooth_emily</h4>
        </div>
    </div>
</section>

<section class="cta" style="padding: 150px 5%; text-align: center; background: linear-gradient(135deg, var(--chocolate), #1a120b); color: white;">
    <h2 class="reveal-text" style="font-size: 4rem; margin-bottom: 30px;">Ready for a <br>Sugar Rush?</h2>
    <a href="products.php" class="btn btn-primary" style="background: var(--neon-pink); border: none;">Order Online Now</a>
</section>

<style>
.blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    z-index: 0;
}
.blob-1 {
    width: 400px;
    height: 400px;
    background: rgba(255, 0, 127, 0.2);
    top: -100px;
    right: -100px;
}
.blob-2 {
    width: 300px;
    height: 300px;
    background: rgba(0, 245, 255, 0.1);
    bottom: -50px;
    left: -50px;
}
</style>

<?php include 'includes/footer.php'; ?>
