// JOZA SPACE - MODERN INTERACTIVE JAVASCRIPT

// ========================================
// 1. NAVBAR SCROLL EFFECT
// ========================================
const header = document.querySelector('.main-header');
const navbarToggler = document.querySelector('.navbar-toggler');
const navbarCollapse = document.querySelector('.navbar-collapse');
const navLinks = document.querySelectorAll('.nav-link');

// Navbar background on scroll
let lastScroll = 0;
window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;
    
    if (currentScroll > 50) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
    
    lastScroll = currentScroll;
});

// ========================================
// 2. MOBILE MENU TOGGLE
// ========================================
if (navbarToggler) {
    navbarToggler.addEventListener('click', () => {
        navbarToggler.classList.toggle('active');
        navbarCollapse.classList.toggle('open');
        document.body.style.overflow = navbarCollapse.classList.contains('open') ? 'hidden' : '';
    });
}

// Close mobile menu when clicking nav links
navLinks.forEach(link => {
    link.addEventListener('click', () => {
        if (navbarCollapse.classList.contains('open')) {
            navbarToggler.classList.remove('active');
            navbarCollapse.classList.remove('open');
            document.body.style.overflow = '';
        }
    });
});

// Close mobile menu when clicking outside
document.addEventListener('click', (e) => {
    if (navbarCollapse.classList.contains('open') && 
        !navbarCollapse.contains(e.target) && 
        !navbarToggler.contains(e.target)) {
        navbarToggler.classList.remove('active');
        navbarCollapse.classList.remove('open');
        document.body.style.overflow = '';
    }
});

// ========================================
// 3. SMOOTH SCROLL WITH OFFSET
// ========================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const targetId = this.getAttribute('href');
        
        if (targetId === '#' || targetId === '#hero') {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        } else {
            const target = document.querySelector(targetId);
            if (target) {
                const headerHeight = header.offsetHeight;
                const targetPosition = target.offsetTop - headerHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        }
    });
});

// ========================================
// 4. SCROLL ANIMATIONS (Intersection Observer)
// ========================================
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animated');
            // Optional: stop observing after animation
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

// Observe all elements with animate-on-scroll class
document.querySelectorAll('.animate-on-scroll').forEach(el => {
    observer.observe(el);
});

// ========================================
// 5. PARALLAX EFFECT FOR HERO IMAGE
// ========================================
const heroImage = document.querySelector('.hero__image-card');
if (heroImage) {
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const rate = scrolled * 0.3;
        
        if (scrolled < window.innerHeight) {
            heroImage.style.transform = `translateY(${rate}px) rotate(-3deg)`;
        }
    });
}

// ========================================
// 6. DYNAMIC GRADIENT ANIMATION
// ========================================
const heroSection = document.querySelector('.hero');
if (heroSection) {
    let gradientAngle = 135;
    
    setInterval(() => {
        gradientAngle = (gradientAngle + 1) % 360;
        // Optional: Uncomment for animated gradient background
        // heroSection.style.background = `linear-gradient(${gradientAngle}deg, rgba(102, 126, 234, 0.05) 0%, rgba(255, 107, 157, 0.05) 100%)`;
    }, 50);
}

// ========================================
// 7. CURSOR GLOW EFFECT (Optional - Desktop only)
// ========================================
if (window.innerWidth > 768) {
    const cursor = document.createElement('div');
    cursor.className = 'cursor-glow';
    cursor.style.cssText = `
        position: fixed;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(244, 199, 211, 0.2) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
        transform: translate(-50%, -50%);
        transition: opacity 0.3s ease;
        opacity: 0;
        z-index: 9999;
        mix-blend-mode: screen;
    `;
    document.body.appendChild(cursor);
    
    document.addEventListener('mousemove', (e) => {
        cursor.style.left = e.clientX + 'px';
        cursor.style.top = e.clientY + 'px';
        cursor.style.opacity = '1';
    });
    
    document.addEventListener('mouseleave', () => {
        cursor.style.opacity = '0';
    });
}

// // ========================================
// // 8. GALLERY IMAGE LAZY LOADING ENHANCEMENT
// // ========================================
// const images = document.querySelectorAll('img[src]');
// images.forEach(img => {
//     img.addEventListener('load', function() {
//         this.style.opacity = '1';
//     });
//     img.style.opacity = '0';
//     img.style.transition = 'opacity 0.5s ease-in-out';
// });

// ========================================
// 9. MENU CARD HOVER SOUND (Optional)
// ========================================
const menuCards = document.querySelectorAll('.menu-card');
menuCards.forEach(card => {
    card.addEventListener('mouseenter', () => {
        // Optional: Add subtle hover sound effect
        // const audio = new Audio('assets/sounds/hover.mp3');
        // audio.volume = 0.1;
        // audio.play();
    });
});

// ========================================
// 10. REVIEW CARDS RANDOM ROTATION
// ========================================
const reviewCards = document.querySelectorAll('.review-card');
reviewCards.forEach((card, index) => {
    const randomRotation = (Math.random() - 0.5) * 6; // -3 to 3 degrees
    card.style.transform = `rotate(${randomRotation}deg)`;
    
    card.addEventListener('mouseenter', () => {
        card.style.transform = 'rotate(0deg) translateY(-10px) scale(1.03)';
    });
    
    card.addEventListener('mouseleave', () => {
        card.style.transform = `rotate(${randomRotation}deg)`;
    });
});

// ========================================
// 11. TYPING EFFECT FOR HERO TITLE (Optional)
// ========================================
function typeWriter(element, text, speed = 100) {
    let i = 0;
    element.textContent = '';
    
    function type() {
        if (i < text.length) {
            element.textContent += text.charAt(i);
            i++;
            setTimeout(type, speed);
        }
    }
    
    type();
}

// Uncomment to enable typing effect
// const heroTitle = document.querySelector('.hero__text-content h1');
// if (heroTitle) {
//     const originalText = heroTitle.textContent;
//     window.addEventListener('load', () => {
//         typeWriter(heroTitle, originalText, 80);
//     });
// }

// ========================================
// 12. LOADING ANIMATION
// ========================================
window.addEventListener('load', () => {
    document.body.classList.add('loaded');
    
    // Trigger initial animations
    setTimeout(() => {
        document.querySelectorAll('.animate-on-scroll').forEach((el, index) => {
            setTimeout(() => {
                if (el.getBoundingClientRect().top < window.innerHeight) {
                    el.classList.add('animated');
                }
            }, index * 100);
        });
    }, 100);
});

// ========================================
// 13. PERFORMANCE OPTIMIZATION
// ========================================
// Debounce function for scroll events
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Apply debounce to scroll-heavy operations
const debouncedScroll = debounce(() => {
    // Any heavy scroll operations here
}, 10);

window.addEventListener('scroll', debouncedScroll);

// ========================================
// 14. ACTIVE NAV LINK ON SCROLL
// ========================================
const sections = document.querySelectorAll('section[id]');

function highlightNavOnScroll() {
    const scrollY = window.pageYOffset;
    
    sections.forEach(section => {
        const sectionHeight = section.offsetHeight;
        const sectionTop = section.offsetTop - 100;
        const sectionId = section.getAttribute('id');
        const navLink = document.querySelector(`.nav-link[href="#${sectionId}"]`);
        
        if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
            navLinks.forEach(link => link.classList.remove('active'));
            if (navLink) navLink.classList.add('active');
        }
    });
}

window.addEventListener('scroll', debounce(highlightNavOnScroll, 50));

// ========================================
// 15. CTA BUTTON RIPPLE EFFECT
// ========================================
const ctaButtons = document.querySelectorAll('.cta-button');

ctaButtons.forEach(button => {
    button.addEventListener('click', function(e) {
        const rect = this.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        
        const ripple = document.createElement('span');
        ripple.style.cssText = `
            position: absolute;
            left: ${x}px;
            top: ${y}px;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.6);
            transform: translate(-50%, -50%);
            animation: ripple-animation 0.6s ease-out;
        `;
        
        this.appendChild(ripple);
        
        setTimeout(() => ripple.remove(), 600);
    });
});

// Add ripple animation to CSS dynamically
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple-animation {
        to {
            width: 300px;
            height: 300px;
            opacity: 0;
        }
    }
    
    .cta-button {
        position: relative;
        overflow: hidden;
    }
    
    .nav-link.active {
        color: #667eea;
        font-weight: 600;
    }
    
    body.loaded {
        animation: fadeIn 0.3s ease-in;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
`;
document.head.appendChild(style);

// ========================================
// 16. CONSOLE EASTER EGG
// ========================================
console.log('%c🎨 Joza Space - Modern Website', 'font-size: 20px; font-weight: bold; color: #F4C7D3;');
console.log('%cDesigned with ❤️ by Claude', 'font-size: 14px; color: #8BA888;');
console.log('%cInterested in the code? Check out our GitHub!', 'font-size: 12px; font-style: italic;');

// ========================================
// END OF SCRIPT
// ========================================