// تهيئة مكتبة AOS للتأثيرات الحركية
AOS.init({
    duration: 1000,
    once: true
});

// تحريك الأرقام في الإحصائيات
function animateCounter(element, target) {
    let current = 0;
    const increment = target / 50; // سرعة العد
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            clearInterval(timer);
            current = target;
        }
        element.textContent = Math.floor(current) + '+';
    }, 20);
}

// بدء تحريك الأرقام عند ظهور القسم
document.addEventListener('DOMContentLoaded', () => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counters = entry.target.querySelectorAll('.counter');
                counters.forEach(counter => {
                    const target = parseInt(counter.textContent);
                    animateCounter(counter, target);
                });
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    const statsSection = document.querySelector('.stats');
    if (statsSection) {
        observer.observe(statsSection);
    }
});

// تأثيرات إضافية عند التمرير
window.addEventListener('scroll', () => {
    const scrolled = window.scrollY;
    
    // تأثير التلاشي للصور
    document.querySelectorAll('.team-member img').forEach(img => {
        const position = img.getBoundingClientRect().top;
        if (position < window.innerHeight) {
            img.style.opacity = '1';
            img.style.transform = 'translateY(0)';
        }
    });
    
    // تأثير الظهور التدريجي للشهادات
    document.querySelectorAll('.testimonial-card').forEach(card => {
        const position = card.getBoundingClientRect().top;
        if (position < window.innerHeight) {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }
    });
});
