<?php include 'includes/header.php'; ?>

<section class="contact-hero" style="padding-top: 150px; text-align: center;">
    <h1 class="reveal-text">Say Hello</h1>
    <p class="fade-in">Have a question or a custom order? We'd love to hear from you.</p>
</section>

<section class="contact-content" style="padding-top: 0;">
    <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 60px;">
        <div class="contact-form-container fade-in">
            <form action="php/process_contact.php" method="POST" class="glass-form" style="background: white; padding: 40px; border-radius: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.05);">
                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 10px; font-weight: 700;">Your Name</label>
                    <input type="text" name="name" required style="width: 100%; padding: 15px; border-radius: 12px; border: 1px solid #eee; background: #f9f9f9;">
                </div>
                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 10px; font-weight: 700;">Email Address</label>
                    <input type="email" name="email" required style="width: 100%; padding: 15px; border-radius: 12px; border: 1px solid #eee; background: #f9f9f9;">
                </div>
                <div style="margin-bottom: 30px;">
                    <label style="display: block; margin-bottom: 10px; font-weight: 700;">Message</label>
                    <textarea name="message" rows="5" required style="width: 100%; padding: 15px; border-radius: 12px; border: 1px solid #eee; background: #f9f9f9; resize: none;"></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Send Sweet Message</button>
            </form>
        </div>

        <div class="contact-info fade-in">
            <div style="margin-bottom: 40px;">
                <h3 style="margin-bottom: 15px;">Visit Our Boutique</h3>
                <p style="opacity: 0.7;">123 Sugar Lane, Dessert District<br>Sweet City, SC 54321</p>
            </div>
            <div style="margin-bottom: 40px;">
                <h3 style="margin-bottom: 15px;">Get In Touch</h3>
                <p style="opacity: 0.7;">hello@velvetcrumbs.com<br>+1 (555) 987-6543</p>
            </div>
            
            <div style="width: 100%; height: 250px; background: #eee; border-radius: 24px; overflow: hidden; position: relative;">
                <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: url('https://maps.googleapis.com/maps/api/staticmap?center=40.712776,-74.005974&zoom=13&size=600x300&key=YOUR_API_KEY'); background-size: cover; display: flex; align-items: center; justify-content: center;">
                    <span style="background: white; padding: 10px 20px; border-radius: 50px; font-weight: 700; box-shadow: 0 10px 20px rgba(0,0,0,0.1);">Find Us on Google Maps</span>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
