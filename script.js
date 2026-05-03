document.addEventListener('DOMContentLoaded', () => {
    const cursor = document.getElementById('custom-cursor');
    const follower = document.getElementById('cursor-follower');

    document.addEventListener('mousemove', (e) => {
        const mouseX = e.clientX;
        const mouseY = e.clientY;

        gsap.to(cursor, {
            x: mouseX,
            y: mouseY,
            duration: 0.1
        });
        gsap.to(follower, {
            x: mouseX - 20,
            y: mouseY - 20,
            duration: 0.3
        });

        const heroImg = document.querySelector('.floating-image');
        if (heroImg) {
            const xPos = (mouseX - window.innerWidth / 2) / 30;
            const yPos = (mouseY - window.innerHeight / 2) / 30;
            gsap.to(heroImg, {
                x: xPos,
                y: yPos,
                duration: 0.5
            });
        }
    });

    let preloaderExecuted = false;
    const hidePreloader = () => {
        if (preloaderExecuted) return;
        preloaderExecuted = true;

        const preloader = document.getElementById('preloader');
        if (preloader) {
            gsap.to(preloader, {
                opacity: 0,
                duration: 1,
                ease: 'power2.inOut',
                onComplete: () => {
                    preloader.style.display = 'none';
                    initAnimations();
                }
            });
        }
    };

    if (document.readyState === 'complete') {
        hidePreloader();
    } else {
        window.addEventListener('load', hidePreloader);
    }
    setTimeout(hidePreloader, 3000); 

    window.addEventListener('scroll', () => {
        const nav = document.getElementById('navbar');
        if (window.scrollY > 50) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
    });

    const themeToggle = document.getElementById('theme-toggle');
    themeToggle.addEventListener('click', () => {
        const body = document.body;
        const icon = themeToggle.querySelector('i');
        
        if (body.getAttribute('data-theme') === 'dark') {
            body.removeAttribute('data-theme');
            icon.className = 'fas fa-moon';
        } else {
            body.setAttribute('data-theme', 'dark');
            icon.className = 'fas fa-sun';
        }
    });

    function initAnimations() {
        gsap.registerPlugin(ScrollTrigger);

        gsap.from('.reveal-text', {
            y: 100,
            opacity: 0,
            duration: 1.2,
            stagger: 0.2,
            ease: 'power4.out'
        });

        gsap.from('.fade-in', {
            opacity: 0,
            y: 30,
            duration: 1,
            stagger: 0.2,
            delay: 0.5,
            ease: 'power2.out'
        });

        gsap.from('.floating-image', {
            scale: 0.8,
            opacity: 0,
            duration: 1.5,
            ease: 'elastic.out(1, 0.5)',
            delay: 0.8
        });

        gsap.utils.toArray('.fade-up').forEach(elem => {
            gsap.from(elem, {
                scrollTrigger: {
                    trigger: elem,
                    start: 'top 85%',
                    toggleActions: 'play none none none'
                },
                y: 50,
                opacity: 0,
                duration: 1,
                ease: 'power2.out'
            });
        });
    }

    let cart = JSON.parse(localStorage.getItem('velvet_cart')) || [];
    updateCartCount();

    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', () => {
            const id = button.dataset.id;
            const name = button.dataset.name;
            const price = parseFloat(button.dataset.price);
            
            const item = { id, name, price, quantity: 1 };
            
            const existingItem = cart.find(i => i.id === id);
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push(item);
            }
            
            localStorage.setItem('velvet_cart', JSON.stringify(cart));
            updateCartCount();
            
            button.innerText = 'Added! ✨';
            button.style.background = '#00F5FF';
            setTimeout(() => {
                button.innerText = 'Add to Cart';
                button.style.background = '';
            }, 2000);
        });
    });

    function updateCartCount() {
        const count = cart.reduce((total, item) => total + item.quantity, 0);
        const cartCountElem = document.querySelector('.cart-count');
        if (cartCountElem) cartCountElem.innerText = count;
    }

    const newsletterForm = document.getElementById('newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const email = newsletterForm.querySelector('input').value;
            alert(`Sweet! ${email} has been added to our list. 🧁`);
            newsletterForm.reset();
        });
    }

    document.querySelectorAll('.product-img').forEach(img => {
        img.style.cursor = 'zoom-in';
        img.addEventListener('click', () => {
            const lightbox = document.createElement('div');
            lightbox.id = 'lightbox';
            lightbox.style = `
                position: fixed; z-index: 10001; top: 0; left: 0; width: 100%; height: 100%;
                background: rgba(0,0,0,0.9); display: flex; align-items: center; justify-content: center;
                cursor: zoom-out; opacity: 0; transition: opacity 0.3s ease;
            `;
            const fullImg = document.createElement('img');
            fullImg.src = img.src;
            fullImg.style = 'max-width: 90%; max-height: 90%; border-radius: 20px; transform: scale(0.8); transition: transform 0.3s ease;';
            
            lightbox.appendChild(fullImg);
            document.body.appendChild(lightbox);
            
            setTimeout(() => {
                lightbox.style.opacity = '1';
                fullImg.style.transform = 'scale(1)';
            }, 10);
            
            lightbox.addEventListener('click', () => {
                lightbox.style.opacity = '0';
                fullImg.style.transform = 'scale(0.8)';
                setTimeout(() => lightbox.remove(), 300);
            });
        });
    });
});
