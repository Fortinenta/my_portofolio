@props(['skills'])

<section id="skills" class="py-20 bg-gradient-to-br from-slate-50 via-indigo-50 to-purple-50 relative overflow-hidden">
    <!-- Enhanced Background decorations -->
    <div class="absolute inset-0 overflow-hidden">
        <!-- Animated gradient orbs -->
        <div class="absolute -top-40 -left-40 w-80 h-80 bg-gradient-to-r from-blue-400/20 to-cyan-400/20 rounded-full blur-3xl animate-float"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-gradient-to-r from-purple-400/20 to-pink-400/20 rounded-full blur-3xl animate-float-reverse"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-gradient-to-r from-emerald-400/15 to-teal-400/15 rounded-full blur-3xl animate-pulse"></div>
        
        <!-- Floating particles -->
        <div class="absolute top-20 left-1/4 w-2 h-2 bg-blue-400/40 rounded-full animate-ping" style="animation-delay: 0s;"></div>
        <div class="absolute top-32 right-1/3 w-1.5 h-1.5 bg-purple-400/50 rounded-full animate-ping" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-40 left-1/5 w-3 h-3 bg-teal-400/30 rounded-full animate-ping" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-20 right-1/4 w-2 h-2 bg-pink-400/40 rounded-full animate-ping" style="animation-delay: 0.5s;"></div>
        
        <!-- Geometric shapes -->
        <div class="absolute top-1/4 right-1/4 w-8 h-8 border-2 border-blue-300/30 rotate-45 animate-spin-slow"></div>
        <div class="absolute bottom-1/3 left-1/3 w-6 h-6 border-2 border-purple-300/30 rounded-full animate-bounce-slow"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <!-- Enhanced Section header -->
        <div class="text-center mb-20">
            <!-- Icon with animation -->
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-3xl mb-8 shadow-2xl group hover:scale-110 transition-all duration-500">
                <svg class="w-10 h-10 text-white group-hover:rotate-12 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            
            <h2 class="text-6xl font-bold mb-6 relative inline-block group">
                <span class="bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 bg-clip-text text-transparent animate-gradient-x">
                    Technical Skills
                </span>
                <!-- Animated underline -->
                <div class="absolute -bottom-3 left-1/2 transform -translate-x-1/2 w-0 h-1 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full transition-all duration-700 group-hover:w-full"></div>
                <!-- Glowing effect -->
                <div class="absolute -bottom-1 left-1/2 transform -translate-x-1/2 w-0 h-0.5 bg-gradient-to-r from-blue-400 to-purple-400 rounded-full blur-sm opacity-0 group-hover:opacity-100 group-hover:w-full transition-all duration-700"></div>
            </h2>
            
            <p class="text-xl text-gray-600 mt-8 max-w-3xl mx-auto leading-relaxed">
                Explore my comprehensive technical expertise across various domains of software development
            </p>
            
            <!-- Decorative elements -->
            <div class="flex justify-center items-center space-x-4 mt-8">
                <div class="w-3 h-3 bg-blue-400 rounded-full animate-pulse"></div>
                <div class="w-2 h-2 bg-purple-400 rounded-full animate-pulse" style="animation-delay: 0.2s;"></div>
                <div class="w-3 h-3 bg-pink-400 rounded-full animate-pulse" style="animation-delay: 0.4s;"></div>
                <div class="w-2 h-2 bg-teal-400 rounded-full animate-pulse" style="animation-delay: 0.6s;"></div>
                <div class="w-3 h-3 bg-blue-400 rounded-full animate-pulse" style="animation-delay: 0.8s;"></div>
            </div>
        </div>
        
        <!-- Enhanced Skills Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8 max-w-7xl mx-auto">
            @php
                $skillIcons = [
                    // Programming Languages
                    'Java' => ['icon' => 'fab fa-java', 'color' => 'from-red-600 to-orange-500'],
                    'PHP' => ['icon' => 'fab fa-php', 'color' => 'from-indigo-600 to-purple-500'],
                    'Python' => ['icon' => 'fab fa-python', 'color' => 'from-blue-500 to-yellow-400'],
                    'C#' => ['icon' => 'fas fa-hashtag', 'color' => 'from-purple-600 to-blue-600'],
                    'JavaScript' => ['icon' => 'fab fa-js-square', 'color' => 'from-yellow-400 to-orange-500'],
                    'TypeScript' => ['icon' => 'fas fa-code', 'color' => 'from-blue-600 to-indigo-600'],
                    
                    // Frameworks & Libraries
                    'Laravel' => ['icon' => 'fab fa-laravel', 'color' => 'from-red-500 to-pink-500'],
                    'Spring Boot' => ['icon' => 'fas fa-leaf', 'color' => 'from-green-600 to-emerald-600'],
                    'Node.js' => ['icon' => 'fab fa-node-js', 'color' => 'from-green-500 to-emerald-600'],
                    'React' => ['icon' => 'fab fa-react', 'color' => 'from-cyan-400 to-blue-500'],
                    'React Native' => ['icon' => 'fab fa-react', 'color' => 'from-cyan-500 to-blue-600'],
                    'Vue.js' => ['icon' => 'fab fa-vuejs', 'color' => 'from-green-400 to-emerald-500'],
                    
                    // Databases
                    'MySQL' => ['icon' => 'fas fa-database', 'color' => 'from-blue-600 to-orange-500'],
                    'PostgreSQL' => ['icon' => 'fas fa-elephant', 'color' => 'from-blue-700 to-indigo-600'],
                    'MongoDB' => ['icon' => 'fab fa-envira', 'color' => 'from-green-500 to-emerald-600'],
                    'SQLite' => ['icon' => 'fas fa-database', 'color' => 'from-gray-600 to-blue-600'],
                    
                    // Data Science
                    'Data Warehousing' => ['icon' => 'fas fa-warehouse', 'color' => 'from-gray-600 to-slate-700'],
                    'Data Mining' => ['icon' => 'fas fa-search', 'color' => 'from-purple-500 to-pink-500'],
                    'Data Analysis' => ['icon' => 'fas fa-chart-line', 'color' => 'from-emerald-500 to-teal-600'],
                    'Big Data' => ['icon' => 'fas fa-server', 'color' => 'from-slate-600 to-gray-700'],
                    'Machine Learning' => ['icon' => 'fas fa-brain', 'color' => 'from-purple-600 to-pink-600'],
                    'Data Visualization' => ['icon' => 'fas fa-chart-pie', 'color' => 'from-blue-500 to-purple-500'],
                    
                    // Tools & Technologies
                    'Git' => ['icon' => 'fab fa-git-alt', 'color' => 'from-orange-600 to-red-600'],
                    'Docker' => ['icon' => 'fab fa-docker', 'color' => 'from-blue-500 to-cyan-500'],
                    'AWS' => ['icon' => 'fab fa-aws', 'color' => 'from-orange-400 to-yellow-500'],
                    'Linux' => ['icon' => 'fab fa-linux', 'color' => 'from-gray-800 to-black'],
                    'Nginx' => ['icon' => 'fas fa-server', 'color' => 'from-green-600 to-emerald-600'],
                    'Apache' => ['icon' => 'fas fa-feather', 'color' => 'from-red-600 to-pink-600'],
                    
                    // Design & UI/UX
                    'Figma' => ['icon' => 'fab fa-figma', 'color' => 'from-purple-500 to-pink-500'],
                    'Adobe XD' => ['icon' => 'fab fa-adobe', 'color' => 'from-pink-500 to-purple-600'],
                    'Photoshop' => ['icon' => 'fab fa-adobe', 'color' => 'from-blue-600 to-cyan-500'],
                    'UI/UX Design' => ['icon' => 'fas fa-palette', 'color' => 'from-pink-500 to-purple-500'],
                    
                    // Others
                    'REST API' => ['icon' => 'fas fa-plug', 'color' => 'from-green-500 to-blue-500'],
                    'GraphQL' => ['icon' => 'fas fa-project-diagram', 'color' => 'from-pink-500 to-purple-600'],
                    'Microservices' => ['icon' => 'fas fa-cubes', 'color' => 'from-blue-600 to-indigo-600'],
                    'Agile' => ['icon' => 'fas fa-sync-alt', 'color' => 'from-emerald-500 to-teal-600'],
                ];
                
                $categoryIcons = [
                    'Programming Languages' => 'fas fa-code',
                    'Frameworks & Libraries' => 'fas fa-layer-group',
                    'Databases' => 'fas fa-database',
                    'Tools & Technologies' => 'fas fa-tools',
                    'Data Science' => 'fas fa-chart-bar',
                    'Design & UI/UX' => 'fas fa-palette',
                    'Other Skills' => 'fas fa-star'
                ];
                
                $categoryColors = [
                    'Programming Languages' => 'from-blue-500 to-purple-600',
                    'Frameworks & Libraries' => 'from-emerald-500 to-teal-600',
                    'Databases' => 'from-indigo-500 to-blue-600',
                    'Tools & Technologies' => 'from-orange-500 to-red-500',
                    'Data Science' => 'from-purple-500 to-pink-500',
                    'Design & UI/UX' => 'from-pink-500 to-purple-600',
                    'Other Skills' => 'from-gray-600 to-slate-700'
                ];
            @endphp
            
            @foreach ($skills as $category => $skillList)
                <div class="skill-category group" data-category="{{ strtolower(str_replace(' ', '-', $category)) }}">
                    <!-- Enhanced Category Card -->
                    <div class="bg-white/80 backdrop-blur-lg rounded-3xl p-8 shadow-xl border border-white/30 hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 hover:scale-[1.02] relative overflow-hidden">
                        <!-- Card background pattern -->
                        <div class="absolute inset-0 bg-gradient-to-br {{ $categoryColors[$category] ?? 'from-gray-500 to-slate-600' }} opacity-5 rounded-3xl"></div>
                        
                        <!-- Category header -->
                        <div class="flex items-center mb-8 relative z-10">
                            <!-- Enhanced category icon -->
                            <div class="w-16 h-16 bg-gradient-to-br {{ $categoryColors[$category] ?? 'from-gray-500 to-slate-600' }} rounded-2xl flex items-center justify-center mr-5 shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-500">
                                <i class="{{ $categoryIcons[$category] ?? 'fas fa-star' }} text-white text-xl"></i>
                            </div>
                            
                            <div class="flex-1">
                                <h3 class="text-2xl font-bold text-gray-800 mb-2 group-hover:text-purple-700 transition-colors duration-300">
                                    {{ $category }}
                                </h3>
                                <div class="w-12 h-1 bg-gradient-to-r {{ $categoryColors[$category] ?? 'from-gray-500 to-slate-600' }} rounded-full group-hover:w-20 transition-all duration-500"></div>
                            </div>
                        </div>
                        
                        <!-- Enhanced Skills grid -->
                        <div class="grid grid-cols-1 gap-3 relative z-10">
                            @foreach ($skillList as $index => $skill)
                                <div class="skill-item">
                                    <div class="group/skill bg-white/80 backdrop-blur-sm rounded-xl p-4 border border-white/20 hover:border-purple-200/50 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                                        <div class="flex items-center space-x-4">
                                            <!-- Enhanced skill icon -->
                                            <div class="w-12 h-12 bg-gradient-to-br {{ $skillIcons[$skill]['color'] ?? 'from-gray-400 to-gray-500' }} rounded-xl flex items-center justify-center shadow-lg group-hover/skill:scale-110 group-hover/skill:rotate-6 transition-all duration-300 flex-shrink-0">
                                                <i class="{{ $skillIcons[$skill]['icon'] ?? 'fas fa-code' }} text-white text-lg"></i>
                                            </div>
                                            
                                            <!-- Skill name -->
                                            <div class="flex-1">
                                                <span class="text-gray-800 font-semibold text-lg group-hover/skill:text-purple-700 transition-colors duration-300 block">
                                                    {{ $skill }}
                                                </span>
                                            </div>
                                            
                                            <!-- Skill level indicator (decorative dots) -->
                                            <div class="flex space-x-1 opacity-60 group-hover/skill:opacity-100 transition-opacity duration-300">
                                                <div class="w-2 h-2 bg-gradient-to-r {{ $skillIcons[$skill]['color'] ?? 'from-gray-400 to-gray-500' }} rounded-full"></div>
                                                <div class="w-2 h-2 bg-gradient-to-r {{ $skillIcons[$skill]['color'] ?? 'from-gray-400 to-gray-500' }} rounded-full"></div>
                                                <div class="w-2 h-2 bg-gradient-to-r {{ $skillIcons[$skill]['color'] ?? 'from-gray-400 to-gray-500' }} rounded-full"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Card glow effect -->
                        <div class="absolute inset-0 rounded-3xl bg-gradient-to-r {{ $categoryColors[$category] ?? 'from-gray-500 to-slate-600' }} opacity-0 group-hover:opacity-10 transition-opacity duration-500 -z-10 blur-xl"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
/* Enhanced animations */
@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    33% { transform: translateY(-20px) rotate(1deg); }
    66% { transform: translateY(-10px) rotate(-1deg); }
}

@keyframes float-reverse {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    33% { transform: translateY(10px) rotate(-1deg); }
    66% { transform: translateY(20px) rotate(1deg); }
}

@keyframes gradient-x {
    0%, 100% {
        background-size: 200% 200%;
        background-position: left center;
    }
    50% {
        background-size: 200% 200%;
        background-position: right center;
    }
}

@keyframes spin-slow {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@keyframes bounce-slow {
    0%, 100% {
        transform: translateY(0);
        animation-timing-function: cubic-bezier(0.8, 0, 1, 1);
    }
    50% {
        transform: translateY(-10px);
        animation-timing-function: cubic-bezier(0, 0, 0.2, 1);
    }
}

.animate-float {
    animation: float 6s ease-in-out infinite;
}

.animate-float-reverse {
    animation: float-reverse 8s ease-in-out infinite;
}

.animate-gradient-x {
    animation: gradient-x 3s ease infinite;
}

.animate-spin-slow {
    animation: spin-slow 20s linear infinite;
}

.animate-bounce-slow {
    animation: bounce-slow 3s infinite;
}

/* Custom scrollbar for containers */
.skill-category::-webkit-scrollbar {
    width: 4px;
}

.skill-category::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.skill-category::-webkit-scrollbar-thumb {
    background: linear-gradient(45deg, #667eea, #764ba2);
    border-radius: 10px;
}

/* Smooth transitions for all interactive elements */
* {
    transition: all 0.3s ease;
}

/* Enhanced hover effects */
.skill-item:hover {
    transform: translateY(-2px);
}

/* Glassmorphism effect enhancement */
.bg-white\/80 {
    backdrop-filter: blur(20px);
    background: rgba(255, 255, 255, 0.85);
}

.bg-white\/70 {
    backdrop-filter: blur(16px);
    background: rgba(255, 255, 255, 0.75);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const observerOptions = {
        threshold: 0.3,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Add entrance animation to skill items
                const skillItems = entry.target.querySelectorAll('.skill-item');
                skillItems.forEach((item, index) => {
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'translateY(0)';
                    }, index * 100);
                });
            }
        });
    }, observerOptions);
    
    // Observe skill categories
    document.querySelectorAll('.skill-category').forEach(category => {
        observer.observe(category);
        
        // Initially hide skill items for entrance animation
        const skillItems = category.querySelectorAll('.skill-item');
        skillItems.forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = 'all 0.6s ease';
        });
    });
    
    // Add parallax effect to floating elements
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const parallax1 = document.querySelector('.animate-float');
        const parallax2 = document.querySelector('.animate-float-reverse');
        
        if (parallax1) {
            parallax1.style.transform = `translateY(${scrolled * 0.1}px)`;
        }
        if (parallax2) {
            parallax2.style.transform = `translateY(${scrolled * -0.1}px)`;
        }
    });
    
    // Add interactive hover effects
    document.querySelectorAll('.skill-item').forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-4px) scale(1.02)';
            this.style.boxShadow = '0 20px 40px rgba(0,0,0,0.1)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
            this.style.boxShadow = '0 4px 6px rgba(0,0,0,0.05)';
        });
    });
});
</script>