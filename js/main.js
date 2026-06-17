// ============================================
// DARK MODE
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    // Check saved preference
    const darkMode = localStorage.getItem('darkMode') === 'true';
    
    if (darkMode) {
        document.documentElement.classList.add('dark');
    }
    
    // Set initial icon
    updateDarkModeIcon();
});

window.toggleDarkMode = function() {
    const isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('darkMode', isDark);
    updateDarkModeIcon();
};

function updateDarkModeIcon() {
    const icon = document.querySelector('#darkModeIcon');
    if (icon) {
        if (document.documentElement.classList.contains('dark')) {
            icon.className = 'fas fa-sun';
        } else {
            icon.className = 'fas fa-moon';
        }
    }
}

// ============================================
// MOBILE MENU
// ============================================
let mobileMenuOpen = false;

window.toggleMobileMenu = function() {
    mobileMenuOpen = !mobileMenuOpen;
    const menu = document.getElementById('mobileMenu');
    const icon = document.querySelector('#mobileMenuIcon');
    
    if (mobileMenuOpen) {
        menu.classList.remove('hidden');
        menu.classList.add('block');
        if (icon) icon.className = 'fas fa-times';
    } else {
        menu.classList.add('hidden');
        menu.classList.remove('block');
        if (icon) icon.className = 'fas fa-bars';
    }
};

// Close mobile menu on window resize
window.addEventListener('resize', function() {
    if (window.innerWidth >= 768 && mobileMenuOpen) {
        toggleMobileMenu();
    }
});

// ============================================
// COUNTER ANIMATION
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const counters = document.querySelectorAll('.counter');
    
    if (counters.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = parseInt(counter.getAttribute('data-target'));
                    animateCounter(counter, target);
                    observer.unobserve(counter);
                }
            });
        }, { threshold: 0.5 });
        
        counters.forEach(counter => {
            observer.observe(counter);
        });
    }
});

function animateCounter(element, target) {
    let current = 0;
    const increment = Math.ceil(target / 60);
    const stepTime = Math.floor(1500 / 60);
    
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = target;
            clearInterval(timer);
        } else {
            element.textContent = current;
        }
    }, stepTime);
}

// ============================================
// AOS ANIMATION
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const elements = document.querySelectorAll('[data-aos]');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('aos-animate');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
    
    elements.forEach(element => {
        observer.observe(element);
    });
});

// ============================================
// GALLERY MODAL
// ============================================
function openGalleryModal(image, title, description, category) {
    const modal = document.getElementById('galleryModal');
    const img = document.getElementById('modalImage');
    const titleEl = document.getElementById('modalTitle');
    const descEl = document.getElementById('modalDesc');
    const catEl = document.getElementById('modalCategory');
    
    if (!modal) return;
    
    img.src = image;
    titleEl.textContent = title || 'Untitled';
    descEl.textContent = description || '';
    catEl.innerHTML = '<i class="fas fa-tag mr-1"></i>' + (category || 'Uncategorized');
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeGalleryModal() {
    const modal = document.getElementById('galleryModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = 'auto';
    }
}

// Close modal with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeGalleryModal();
    }
});

// ============================================
// FILTER GALLERY
// ============================================
function filterGallery(category) {
    const items = document.querySelectorAll('.gallery-item');
    const buttons = document.querySelectorAll('.filter-btn');
    
    buttons.forEach(btn => {
        btn.classList.remove('bg-primary', 'text-black');
        btn.classList.add('bg-gray-100', 'dark:bg-gray-800', 'text-gray-700', 'dark:text-gray-300');
    });
    
    const activeBtn = document.querySelector(`.filter-btn[data-category="${category}"]`);
    if (activeBtn) {
        activeBtn.classList.remove('bg-gray-100', 'dark:bg-gray-800', 'text-gray-700', 'dark:text-gray-300');
        activeBtn.classList.add('bg-primary', 'text-black');
    }
    
    items.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// ============================================
// EVENT COUNTDOWN
// ============================================
function updateCountdowns() {
    const elements = document.querySelectorAll('[data-countdown]');
    
    elements.forEach(element => {
        const targetDate = new Date(element.dataset.countdown).getTime();
        const now = new Date().getTime();
        const diff = targetDate - now;
        
        if (diff <= 0) {
            element.textContent = 'Event telah dimulai!';
            return;
        }
        
        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        
        element.textContent = `${days}h ${hours}j ${minutes}m`;
    });
}

// Update every minute
setInterval(updateCountdowns, 60000);
document.addEventListener('DOMContentLoaded', updateCountdowns);

// ============================================
// FORM VALIDATION
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form[data-validate]');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('border-red-500');
                    isValid = false;
                } else {
                    field.classList.remove('border-red-500');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Harap isi semua field yang wajib diisi.');
            }
        });
    });
});

// ============================================
// SMOOTH SCROLL
// ============================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href === '#' || href === '#!') return;
        
        const target = document.querySelector(href);
        if (target) {
            e.preventDefault();
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// ============================================
// PROGRAM DETAIL LOADER
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    // Get program slug from URL
    const urlParams = new URLSearchParams(window.location.search);
    const slug = urlParams.get('slug');
    
    if (slug && typeof ORETA_DATA !== 'undefined') {
        const program = ORETA_DATA.programs.find(p => p.slug === slug);
        if (program) {
            loadProgramDetail(program);
        }
    }
});

function loadProgramDetail(program) {
    // Update page title
    document.title = program.nama + ' - ORETA';
    
    // Update content
    const container = document.getElementById('program-detail-content');
    if (!container) return;
    
    container.innerHTML = `
        <div class="max-w-4xl mx-auto">
            <div class="mb-6">
                <a href="program.html" class="text-primary hover:underline inline-flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Program
                </a>
            </div>
            
            <div class="card overflow-hidden">
                <div class="h-64 md:h-96 bg-gradient-to-br from-primary to-accent flex items-center justify-center">
                    <i class="fas ${program.icon || 'fa-calendar-alt'} text-6xl text-white"></i>
                </div>
                
                <div class="p-6 md:p-8">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="px-3 py-1 text-xs rounded-full ${program.status === 'berlangsung' ? 'bg-green-100 text-green-800' : program.status === 'akan_datang' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800'}">
                            ${program.status.charAt(0).toUpperCase() + program.status.slice(1)}
                        </span>
                        ${program.tanggal_mulai ? `<span class="text-sm text-gray-500"><i class="far fa-calendar-alt mr-1"></i> ${formatDate(program.tanggal_mulai)}</span>` : ''}
                    </div>
                    
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">${program.nama}</h1>
                    <div class="text-gray-600 dark:text-gray-400 leading-relaxed whitespace-pre-line">${program.deskripsi}</div>
                    
                    <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <a href="member-register.html" class="btn-primary inline-flex items-center">
                            Daftar Program
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    `;
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
}

// ============================================
// ARTICLE DETAIL LOADER
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const slug = urlParams.get('slug');
    
    if (slug && typeof ORETA_DATA !== 'undefined') {
        const article = ORETA_DATA.articles.find(a => a.slug === slug);
        if (article) {
            loadArticleDetail(article);
        }
    }
});

function loadArticleDetail(article) {
    document.title = article.judul + ' - ORETA';
    
    const container = document.getElementById('article-detail-content');
    if (!container) return;
    
    container.innerHTML = `
        <div class="max-w-4xl mx-auto">
            <div class="mb-6">
                <a href="articles.html" class="text-primary hover:underline inline-flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Berita
                </a>
            </div>
            
            <div class="card overflow-hidden">
                <div class="h-64 md:h-96 bg-gradient-to-br from-primary to-accent flex items-center justify-center">
                    <i class="fas fa-newspaper text-6xl text-white"></i>
                </div>
                
                <div class="p-6 md:p-8">
                    <div class="flex flex-wrap items-center gap-3 text-sm text-gray-500 dark:text-gray-400 mb-4">
                        <span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-xs">${article.kategori}</span>
                        <span><i class="far fa-calendar-alt mr-1"></i> ${formatDate(article.tanggal)}</span>
                        <span><i class="far fa-eye mr-1"></i> ${article.views}x dibaca</span>
                        <span><i class="far fa-user mr-1"></i> ${article.penulis}</span>
                    </div>
                    
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">${article.judul}</h1>
                    <div class="text-gray-600 dark:text-gray-400 leading-relaxed">${article.konten}</div>
                    
                    <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Bagikan artikel ini:</p>
                        <div class="flex space-x-3 mt-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(window.location.href)}" target="_blank" class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url=${encodeURIComponent(window.location.href)}&text=${encodeURIComponent(article.judul)}" target="_blank" class="w-10 h-10 bg-blue-400 text-white rounded-full flex items-center justify-center hover:bg-blue-500 transition">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://wa.me/?text=${encodeURIComponent(article.judul + ' - ' + window.location.href)}" target="_blank" class="w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center hover:bg-green-600 transition">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// ============================================
// EVENT DETAIL LOADER
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const slug = urlParams.get('slug');
    
    if (slug && typeof ORETA_DATA !== 'undefined') {
        const event = ORETA_DATA.events.find(e => e.slug === slug);
        if (event) {
            loadEventDetail(event);
        }
    }
});

function loadEventDetail(event) {
    document.title = event.nama + ' - ORETA';
    
    const container = document.getElementById('event-detail-content');
    if (!container) return;
    
    container.innerHTML = `
        <div class="max-w-4xl mx-auto">
            <div class="mb-6">
                <a href="events.html" class="text-primary hover:underline inline-flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Event
                </a>
            </div>
            
            <div class="card overflow-hidden">
                <div class="h-64 md:h-96 bg-gradient-to-br from-primary to-accent flex items-center justify-center">
                    <i class="fas fa-calendar-alt text-6xl text-white"></i>
                </div>
                
                <div class="p-6 md:p-8">
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">${event.nama}</h1>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div class="flex items-center space-x-3 text-gray-600 dark:text-gray-400">
                            <i class="far fa-calendar-alt text-primary"></i>
                            <span>${new Date(event.tanggal_mulai).toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })}</span>
                        </div>
                        <div class="flex items-center space-x-3 text-gray-600 dark:text-gray-400">
                            <i class="fas fa-clock text-primary"></i>
                            <span>${new Date(event.tanggal_mulai).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })} - ${new Date(event.tanggal_selesai).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}</span>
                        </div>
                        <div class="flex items-center space-x-3 text-gray-600 dark:text-gray-400">
                            <i class="fas fa-map-marker-alt text-primary"></i>
                            <span>${event.lokasi}</span>
                        </div>
                        <div class="flex items-center space-x-3 text-gray-600 dark:text-gray-400">
                            <i class="fas fa-user text-primary"></i>
                            <span>${event.penyelenggara || 'ORETA'}</span>
                        </div>
                    </div>
                    
                    <div class="text-gray-600 dark:text-gray-400 leading-relaxed whitespace-pre-line">${event.deskripsi}</div>
                    
                    <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <a href="member-register.html" class="btn-primary inline-flex items-center">
                            Daftar Event
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    `;
}
function toggleMobileMenu() {
    document.getElementById("mobileMenu").classList.toggle("hidden");
}

function toggleDarkMode() {
    document.documentElement.classList.toggle("dark");
}

// ============================================
// PRINT FUNCTION
// ============================================
function printPage() {
    window.print();
}

// ============================================
// CONSOLE
// ============================================
console.log('🚀 ORETA Website - Static Version');
console.log('📱 Responsive & Interactive');
console.log('🌙 Dark Mode Available');
console.log('📊 Data loaded from data.js');