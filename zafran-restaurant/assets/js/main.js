// Mobile menu toggle
const hamburger = document.getElementById('hamburger');
const navLinks = document.querySelector('.nav-links');
const btnNav = document.querySelector('.btn-nav');
if (hamburger) {
    hamburger.addEventListener('click', () => {
        navLinks.classList.toggle('active');
    });
}

// Scroll animations
const observerOptions = { threshold: 0.15, rootMargin: '0px 0px -50px 0px' };
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.querySelectorAll('.menu-card, .review-card, .value-card, .menu-item, .stat').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
});

// Menu tabs
const tabBtns = document.querySelectorAll('.tab-btn');
const menuSections = document.querySelectorAll('.menu-section');
if (tabBtns.length) {
    // Show first section
    menuSections[0].classList.add('active');
    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            tabBtns.forEach(b => b.classList.remove('active'));
            menuSections.forEach(s => s.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('cat-' + btn.dataset.cat).classList.add('active');
        });
    });
}

// Navbar scroll effect
window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        if (window.scrollY > 50) {
            navbar.style.boxShadow = '0 4px 30px rgba(0,0,0,0.08)';
        } else {
            navbar.style.boxShadow = 'none';
        }
    }
});

// Reservation Modal Logic
const modal = document.getElementById('reservation-modal');
const modalOverlay = document.getElementById('modal-overlay');
const closeBtn = document.getElementById('close-modal');
const resForm = document.getElementById('reservation-form');
const reserveBtns = document.querySelectorAll('a[href="reservation.php"], .btn-nav, .btn-primary');

// Function to open modal
const openModal = (e) => {
    // Only intercept if it's a reservation link
    const target = e.currentTarget;
    if (target.getAttribute('href') === 'reservation.php' || target.classList.contains('btn-nav')) {
        e.preventDefault();
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
};

// Function to close modal
const closeModal = () => {
    if(!modal) return;
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
    // Clear validation errors
    document.querySelectorAll('.error-msg').forEach(msg => msg.innerText = '');
    document.querySelectorAll('.invalid').forEach(el => el.classList.remove('invalid'));
};

// Event Listeners for Opening
reserveBtns.forEach(btn => btn.addEventListener('click', openModal));

// Event Listeners for Closing
if (closeBtn) closeBtn.addEventListener('click', closeModal);
if (modalOverlay) modalOverlay.addEventListener('click', closeModal);
window.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal && modal.classList.contains('active')) closeModal();
});

// Form Submission Handler
if (resForm) {
    resForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const submitBtn = document.getElementById('submit-reservation');
        const spinner = document.getElementById('form-spinner');
        const btnText = submitBtn.querySelector('.btn-text');
        const responseBox = document.getElementById('form-response');
        
        // Reset state
        responseBox.innerText = '';
        responseBox.className = 'form-response';
        document.querySelectorAll('.error-msg').forEach(msg => msg.innerText = '');
        document.querySelectorAll('.invalid').forEach(el => el.classList.remove('invalid'));
        
        // Simple Validation
        let isValid = true;
        const requiredFields = [
            { id: 'res-name', errorId: 'error-name', msg: 'Please enter your name' },
            { id: 'res-phone', errorId: 'error-phone', msg: 'Please enter your phone number' },
            { id: 'res-date', errorId: 'error-date', msg: 'Please select a date' },
            { id: 'res-time', errorId: 'error-time', msg: 'Please select a time' },
            { id: 'res-guests', errorId: 'error-guests', msg: 'Please enter number of guests' }
        ];
        
        requiredFields.forEach(field => {
            const el = document.getElementById(field.id);
            if (!el.value.trim()) {
                el.classList.add('invalid');
                document.getElementById(field.errorId).innerText = field.msg;
                isValid = false;
            }
        });
        
        if (!isValid) return;
        
        // Show loading
        submitBtn.disabled = true;
        spinner.style.display = 'inline-block';
        btnText.style.opacity = '0.5';
        
        const formData = new FormData(resForm);
        
        try {
            const response = await fetch('reservation_handler.php', {
                method: 'POST',
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                responseBox.innerText = '🎉 Your table has been reserved! We\'ll call you to confirm.';
                responseBox.classList.add('success');
                resForm.reset();
                
                // Auto-close after 3 seconds
                setTimeout(() => {
                    closeModal();
                    responseBox.innerText = '';
                }, 3000);
            } else {
                responseBox.innerText = result.message || 'Something went wrong. Please try again.';
                responseBox.classList.add('error');
            }
        } catch (error) {
            responseBox.innerText = 'Connection error. Please check your internet.';
            responseBox.classList.add('error');
        } finally {
            submitBtn.disabled = false;
            spinner.style.display = 'none';
            btnText.style.opacity = '1';
        }
    });
}
