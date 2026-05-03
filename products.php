<?php include 'includes/header.php'; ?>

<section class="products-hero" style="padding-top: 150px; text-align: center; background: rgba(251, 199, 212, 0.1);">
    <h1 class="reveal-text">The Sweet List</h1>
    <p class="fade-in">Handcrafted perfection, delivered to your door.</p>
</section>

<section class="product-filters" style="padding: 50px 5%; text-align: center;">
    <div class="filter-btns fade-in">
        <button class="btn btn-glass active">All</button>
        <button class="btn btn-glass">Cakes</button>
        <button class="btn btn-glass">Truffles</button>
        <button class="btn btn-glass">Donuts</button>
    </div>
</section>

<section class="product-grid" style="padding-top: 0;">
    <div class="grid">
        <div class="product-card fade-up">
            <img src="assets/images/macarons.png" alt="Macarons" class="product-img" loading="lazy">
            <div class="product-info">
                <span style="font-size: 0.8rem; color: var(--neon-pink); font-weight: 700; text-transform: uppercase;">Pastries</span>
                <h3>Neon Macarons</h3>
                <p style="font-size: 0.9rem; opacity: 0.6; margin-bottom: 15px;">A vibrant mix of our best-selling flavors.</p>
                <span class="product-price">$28.00</span>
                <button class="btn btn-primary add-to-cart" data-id="4" data-name="Neon Macarons" data-price="28.00">Add to Cart</button>
            </div>
        </div>

        <div class="product-card fade-up">
            <img src="assets/images/chocolates.png" alt="Chocolates" class="product-img" loading="lazy">
            <div class="product-info">
                <span style="font-size: 0.8rem; color: var(--neon-pink); font-weight: 700; text-transform: uppercase;">Chocolates</span>
                <h3>Gold Leaf Truffles</h3>
                <p style="font-size: 0.9rem; opacity: 0.6; margin-bottom: 15px;">Dark chocolate with 24k edible gold leaf.</p>
                <span class="product-price">$42.00</span>
                <button class="btn btn-primary add-to-cart" data-id="5" data-name="Gold Leaf Truffles" data-price="42.00">Add to Cart</button>
            </div>
        </div>

        <div class="product-card fade-up">
            <div style="height: 250px; background: #e0fbfc; border-radius: 18px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                <i class="fas fa-ice-cream" style="font-size: 4rem; color: #98c1d9;"></i>
            </div>
            <div class="product-info">
                <span style="font-size: 0.8rem; color: var(--neon-pink); font-weight: 700; text-transform: uppercase;">Cold Treats</span>
                <h3>Blueberry Gelato</h3>
                <p style="font-size: 0.9rem; opacity: 0.6; margin-bottom: 15px;">Freshly churned with organic berries.</p>
                <span class="product-price">$12.00</span>
                <button class="btn btn-primary add-to-cart" data-id="6" data-name="Blueberry Gelato" data-price="12.00">Add to Cart</button>
            </div>
        </div>

        <div class="product-card fade-up">
            <div style="height: 250px; background: #fefae0; border-radius: 18px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                <i class="fas fa-cookie" style="font-size: 4rem; color: #dda15e;"></i>
            </div>
            <div class="product-info">
                <span style="font-size: 0.8rem; color: var(--neon-pink); font-weight: 700; text-transform: uppercase;">Cookies</span>
                <h3>Lava Cookies</h3>
                <p style="font-size: 0.9rem; opacity: 0.6; margin-bottom: 15px;">Soft baked with a molten chocolate center.</p>
                <span class="product-price">$18.00</span>
                <button class="btn btn-primary add-to-cart" data-id="7" data-name="Lava Cookies" data-price="18.00">Add to Cart</button>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
