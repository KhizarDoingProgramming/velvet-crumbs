<?php include 'includes/header.php'; ?>

<section class="cart-hero" style="padding-top: 150px; text-align: center;">
    <h1 class="reveal-text">Your Treats</h1>
    <p class="fade-in">Everything looks delicious!</p>
</section>

<section class="cart-content" style="padding-top: 0; min-height: 60vh;">
    <div id="cart-items-container" class="fade-in" style="max-width: 1000px; margin: 0 auto;">
        <div id="empty-cart-msg" style="text-align: center; padding: 100px 0;">
            <i class="fas fa-shopping-bag" style="font-size: 5rem; color: #eee; margin-bottom: 30px;"></i>
            <h3>Your cart is empty!</h3>
            <p style="margin-bottom: 30px;">Time to add some sweetness.</p>
            <a href="products.php" class="btn btn-primary">Browse Sweets</a>
        </div>
        
        <div id="cart-list" style="display: none;">
            <div class="cart-table-header" style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; padding: 20px; border-bottom: 2px solid #eee; font-weight: 800; text-transform: uppercase; font-size: 0.8rem;">
                <div>Product</div>
                <div>Price</div>
                <div>Quantity</div>
                <div>Total</div>
            </div>
            <div id="cart-items-list"></div>
            <div class="cart-summary" style="margin-top: 40px; padding: 30px; background: white; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: right;">
                <h3 style="margin-bottom: 10px;">Total: <span id="cart-total-price" style="color: var(--neon-pink);">$0.00</span></h3>
                <p style="opacity: 0.6; margin-bottom: 30px;">Shipping & taxes calculated at checkout.</p>
                <button class="btn btn-primary" style="padding: 1.5rem 4rem; font-size: 1rem;">Checkout</button>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const cartList = document.getElementById('cart-list');
    const emptyMsg = document.getElementById('empty-cart-msg');
    const itemsList = document.getElementById('cart-items-list');
    const totalDisplay = document.getElementById('cart-total-price');
    
    function renderCart() {
        const cart = JSON.parse(localStorage.getItem('velvet_cart')) || [];
        
        if (cart.length === 0) {
            cartList.style.display = 'none';
            emptyMsg.style.display = 'block';
            return;
        }
        
        cartList.style.display = 'block';
        emptyMsg.style.display = 'none';
        itemsList.innerHTML = '';
        
        let total = 0;
        
        cart.forEach((item, index) => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;
            
            const row = document.createElement('div');
            row.style.display = 'grid';
            row.style.gridTemplateColumns = '2fr 1fr 1fr 1fr';
            row.style.padding = '20px';
            row.style.borderBottom = '1px solid #eee';
            row.style.alignItems = 'center';
            
            row.innerHTML = `
                <div style="font-weight: 700;">${item.name}</div>
                <div>$${item.price.toFixed(2)}</div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <button class="qty-btn" onclick="updateQty(${index}, -1)" style="border: none; background: #eee; width: 25px; height: 25px; border-radius: 50%; cursor: pointer;">-</button>
                    <span>${item.quantity}</span>
                    <button class="qty-btn" onclick="updateQty(${index}, 1)" style="border: none; background: #eee; width: 25px; height: 25px; border-radius: 50%; cursor: pointer;">+</button>
                </div>
                <div style="font-weight: 700; color: var(--neon-pink);">$${itemTotal.toFixed(2)}</div>
            `;
            itemsList.appendChild(row);
        });
        
        totalDisplay.innerText = `$${total.toFixed(2)}`;
    }

    window.updateQty = (index, change) => {
        let cart = JSON.parse(localStorage.getItem('velvet_cart')) || [];
        cart[index].quantity += change;
        
        if (cart[index].quantity <= 0) {
            cart.splice(index, 1);
        }
        
        localStorage.setItem('velvet_cart', JSON.stringify(cart));
        renderCart();
        
        const count = cart.reduce((t, i) => t + i.quantity, 0);
        const cartCountElem = document.querySelector('.cart-count');
        if (cartCountElem) cartCountElem.innerText = count;
    };

    renderCart();
});
</script>

<?php include 'includes/footer.php'; ?>
