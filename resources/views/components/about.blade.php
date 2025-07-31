@props(['personal', 'education'])

<section id="about" class="py-20 bg-gradient-to-br from-slate-50 to-purple-50 relative overflow-hidden">
    <!-- Background decorations -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-purple-200/30 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-pink-200/30 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-blue-200/20 rounded-full blur-3xl"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <!-- Section header -->
        <div class="text-center mb-16">
            <h2 class="text-5xl font-bold text-gray-800 mb-4 relative inline-block">
                <span class="bg-gradient-to-r from-purple-700 to-pink-600 bg-clip-text text-transparent">
                    About Me
                </span>
                <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full"></div>
            </h2>
            <p class="text-gray-600 text-lg mt-6 max-w-2xl mx-auto">
                Discover my journey, skills, and passion for technology
            </p>
        </div>
        
        <div class="flex flex-wrap -mx-4 items-center">
            <!-- Content -->
            <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
                <div class="space-y-6">
                    <!-- Intro text with animation -->
                    <div class="group">
                        <p class="text-lg text-gray-700 leading-relaxed p-6 bg-white/60 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 hover:shadow-xl transition-all duration-300 hover:scale-105">
                            <span class="text-2xl text-purple-600 font-semibold">👋</span>
                            {{ $personal['intro'] }}
                        </p>
                    </div>
                    
                    <!-- Education info -->
                    <div class="group">
                        <div class="p-6 bg-gradient-to-r from-purple-500/10 to-pink-500/10 backdrop-blur-sm rounded-2xl shadow-lg border border-purple-200/20 hover:shadow-xl transition-all duration-300 hover:scale-105">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                                        <i class="fas fa-graduation-cap text-white text-xl"></i>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <p class="text-lg text-gray-700 leading-relaxed">
                                        Fresh graduate of <span class="font-semibold text-purple-700">IT from Brawijaya University</span> 
                                        with a GPA of <span class="font-bold text-pink-600">{{ $education[0]['gpa'] }}</span>. 
                                        I am a fast learner, a great team player, and highly adaptable to new challenges and technologies.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Skills highlight -->
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center p-4 bg-white/60 backdrop-blur-sm rounded-xl shadow-md hover:shadow-lg transition-all duration-300 hover:scale-105 group">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:rotate-12 transition-transform duration-300">
                                <i class="fas fa-rocket text-white"></i>
                            </div>
                            <h4 class="font-semibold text-gray-800">Fast Learner</h4>
                        </div>
                        
                        <div class="text-center p-4 bg-white/60 backdrop-blur-sm rounded-xl shadow-md hover:shadow-lg transition-all duration-300 hover:scale-105 group">
                            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:rotate-12 transition-transform duration-300">
                                <i class="fas fa-users text-white"></i>
                            </div>
                            <h4 class="font-semibold text-gray-800">Team Player</h4>
                        </div>
                        
                        <div class="text-center p-4 bg-white/60 backdrop-blur-sm rounded-xl shadow-md hover:shadow-lg transition-all duration-300 hover:scale-105 group">
                            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:rotate-12 transition-transform duration-300">
                                <i class="fas fa-cogs text-white"></i>
                            </div>
                            <h4 class="font-semibold text-gray-800">Adaptable</h4>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Profile image -->
            <div class="w-full md:w-1/2 px-4">
                <div class="relative group">
                    <!-- Decorative elements -->
                    <div class="absolute -inset-4 bg-gradient-to-r from-purple-500 to-pink-500 rounded-3xl blur-lg opacity-30 group-hover:opacity-50 transition-opacity duration-300"></div>
                    
                    <!-- Main image container -->
                    <div class="relative bg-white p-2 rounded-3xl shadow-2xl group-hover:shadow-3xl transition-all duration-300">
                        <div class="relative overflow-hidden rounded-2xl">
                            <img src="/images/profile.jpg" 
                                 alt="Priomas Yuliono" 
                                 class="w-full max-w-sm mx-auto rounded-2xl transition-transform duration-500 group-hover:scale-110">
                            
                            <!-- Overlay with gradient -->
                            <div class="absolute inset-0 bg-gradient-to-t from-purple-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-2xl"></div>
                        </div>
                    </div>
                    
                    <!-- Floating badges -->
                    <div class="absolute -top-4 -right-4 bg-gradient-to-r from-purple-500 to-pink-500 text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg animate-bounce">
                        ✨ Available
                    </div>
                    
                    <div class="absolute -bottom-4 -left-4 bg-white shadow-lg rounded-full p-3 group-hover:rotate-12 transition-transform duration-300">
                        <i class="fas fa-code text-purple-500 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quote section -->
        <div class="mt-16 text-center">
            <div class="max-w-4xl mx-auto p-8 bg-gradient-to-r from-purple-500/10 to-pink-500/10 backdrop-blur-sm rounded-3xl border border-purple-200/20 shadow-xl">
                <blockquote class="text-2xl font-light text-gray-700 italic mb-4">
                    "Code is like humor. When you have to explain it, it's bad."
                </blockquote>
                <cite class="text-purple-600 font-semibold">- Cory House</cite>
            </div>
        </div>
    </div>
</section>

<script>
// Intersection Observer for scroll animations
document.addEventListener('DOMContentLoaded', function() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in-up');
            }
        });
    }, observerOptions);
    
    // Observe elements in about section
    document.querySelectorAll('#about .group').forEach(el => {
        observer.observe(el);
    });
});
</script>

<style>
@keyframes fade-in-up {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in-up {
    animation: fade-in-up 0.8s ease-out forwards;
}

.shadow-3xl {
    box-shadow: 0 35px 60px -12px rgba(0, 0, 0, 0.25);
}
</style>