/**
 * Landing Page JavaScript
 * MasterClass Studio
 */

// Carrossel de Cursos
class CourseCarousel {
    constructor(containerSelector) {
        this.container = document.querySelector(containerSelector);
        this.carousel = this.container?.querySelector('.carousel-container');
        this.items = this.container?.querySelectorAll('.carousel-item');
        this.prevBtn = this.container?.querySelector('[data-carousel-prev]');
        this.nextBtn = this.container?.querySelector('[data-carousel-next]');
        
        this.currentIndex = 0;
        this.itemWidth = 0;
        this.gap = 32; // 2rem em pixels
        
        if (this.container) {
            this.init();
        }
    }
    
    init() {
        this.calculateDimensions();
        this.attachEventListeners();
        window.addEventListener('resize', () => this.calculateDimensions());
    }
    
    calculateDimensions() {
        if (this.items.length > 0) {
            this.itemWidth = this.items[0].offsetWidth;
        }
    }
    
    attachEventListeners() {
        if (this.prevBtn) {
            this.prevBtn.addEventListener('click', () => this.prev());
        }
        if (this.nextBtn) {
            this.nextBtn.addEventListener('click', () => this.next());
        }
    }
    
    next() {
        if (this.currentIndex < this.items.length - 1) {
            this.currentIndex++;
            this.updateCarousel();
        }
    }
    
    prev() {
        if (this.currentIndex > 0) {
            this.currentIndex--;
            this.updateCarousel();
        }
    }
    
    updateCarousel() {
        const offset = -(this.currentIndex * (this.itemWidth + this.gap));
        this.carousel.style.transform = `translateX(${offset}px)`;
    }
}

// Parallax no hover dos cards
function initCardParallax() {
    const cards = document.querySelectorAll('.course-card');
    
    cards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = (y - centerY) / 10;
            const rotateY = (centerX - x) / 10;
            
            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0)';
        });
    });
}

// Animação de números
function initNumberAnimation() {
    const stats = document.querySelectorAll('[data-animate-number]');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = parseInt(entry.target.getAttribute('data-animate-number'));
                animateNumber(entry.target, target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    stats.forEach(stat => observer.observe(stat));
}

// Formulário de Captura de Lead
class LeadForm {
    constructor(formSelector) {
        this.form = document.querySelector(formSelector);
        this.successMessage = this.form?.querySelector('.form-success');
        this.errorMessage = this.form?.querySelector('.form-error');
        
        if (this.form) {
            this.form.addEventListener('submit', (e) => this.handleSubmit(e));
        }
    }
    
    async handleSubmit(e) {
        e.preventDefault();
        
        const formData = new FormData(this.form);
        const data = {
            name: formData.get('name'),
            email: formData.get('email'),
            interest: formData.get('interest')
        };
        
        // Validar
        if (!data.name || !data.email || !data.interest) {
            this.showError('Por favor, preencha todos os campos');
            return;
        }
        
        if (!validateEmail(data.email)) {
            this.showError('Email inválido');
            return;
        }
        
        try {
            const response = await fetchAPI('/api/capture-lead.php', {
                method: 'POST',
                body: JSON.stringify(data)
            });
            
            if (response.success) {
                this.showSuccess('Obrigado! Em breve você receberá mais informações.');
                this.form.reset();
                
                // Redirecionar após 2 segundos
                setTimeout(() => {
                    window.location.href = '/login.php';
                }, 2000);
            } else {
                this.showError(response.message || 'Erro ao capturar lead');
            }
        } catch (error) {
            this.showError('Erro ao enviar formulário');
            console.error(error);
        }
    }
    
    showSuccess(message) {
        this.successMessage.textContent = message;
        this.successMessage.style.display = 'block';
        this.errorMessage.style.display = 'none';
    }
    
    showError(message) {
        this.errorMessage.textContent = message;
        this.errorMessage.style.display = 'block';
        this.successMessage.style.display = 'none';
    }
}

// Menu Mobile
function initMobileMenu() {
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');
    
    if (hamburger && navLinks) {
        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            hamburger.classList.toggle('active');
        });
        
        // Fechar menu ao clicar em um link
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                hamburger.classList.remove('active');
            });
        });
    }
}

// Scroll suave para links âncora
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
}

// Navbar fixa com efeito ao scroll
function initStickyNav() {
    const header = document.querySelector('header');
    let lastScrollTop = 0;
    
    window.addEventListener('scroll', () => {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > 100) {
            header.style.boxShadow = '0 2px 16px rgba(0, 0, 0, 0.4)';
        } else {
            header.style.boxShadow = 'none';
        }
        
        lastScrollTop = scrollTop;
    });
}

// Observador para animações ao scroll
function initScrollAnimations() {
    const elements = document.querySelectorAll('[data-animate]');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const animation = entry.target.getAttribute('data-animate');
                entry.target.classList.add(`animate-${animation}`);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    
    elements.forEach(element => observer.observe(element));
}

// Inicializar tudo ao carregar
document.addEventListener('DOMContentLoaded', () => {
    // Carrossel
    new CourseCarousel('.carousel');
    
    // Parallax
    initCardParallax();
    
    // Números
    initNumberAnimation();
    
    // Formulário
    new LeadForm('#leadForm');
    
    // Menu mobile
    initMobileMenu();
    
    // Scroll suave
    initSmoothScroll();
    
    // Navbar fixa
    initStickyNav();
    
    // Animações ao scroll
    initScrollAnimations();
});

// Efeito de digitação
function typeEffect(element, text, speed = 50) {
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

// Iniciar efeito de digitação se houver elemento
window.addEventListener('load', () => {
    const typeElement = document.querySelector('[data-type-effect]');
    if (typeElement) {
        const text = typeElement.getAttribute('data-type-effect');
        typeEffect(typeElement, text);
    }
});
