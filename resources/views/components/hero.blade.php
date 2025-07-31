@props(['personal'])

<section id="hero" class="relative flex items-center justify-center min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 text-white overflow-hidden">
    <!-- Animated background elements -->
    <div class="absolute inset-0 overflow-hidden">
        <!-- Floating orbs -->
        <div class="absolute top-20 left-20 w-72 h-72 bg-purple-500/20 rounded-full mix-blend-multiply filter blur-xl animate-blob"></div>
        <div class="absolute top-40 right-20 w-72 h-72 bg-pink-500/20 rounded-full mix-blend-multiply filter blur-xl animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-40 w-72 h-72 bg-blue-500/20 rounded-full mix-blend-multiply filter blur-xl animate-blob animation-delay-4000"></div>
        
        <!-- Grid pattern -->
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%239C92AC" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="1"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-40"></div>
        
        <!-- Floating particles -->
        <div class="absolute inset-0">
            <div class="absolute top-1/4 left-1/4 w-2 h-2 bg-white/30 rounded-full animate-ping animation-delay-1000"></div>
            <div class="absolute top-3/4 right-1/4 w-1 h-1 bg-purple-400/50 rounded-full animate-pulse animation-delay-3000"></div>
            <div class="absolute bottom-1/4 left-3/4 w-3 h-3 bg-pink-400/40 rounded-full animate-bounce animation-delay-2000"></div>
        </div>
    </div>
    
    <!-- Main content -->
    <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
        <!-- Name with typewriter effect simulation -->
        <div class="mb-6">
            <h1 class="text-6xl md:text-8xl font-bold mb-4 animate-fade-in-up">
                <span class="bg-gradient-to-r from-purple-400 via-pink-400 to-purple-400 bg-clip-text text-transparent animate-gradient-x">
                    {{ $personal['name'] }}
                </span>
            </h1>
        </div>
        
        <!-- Tagline with slide-in animation -->
        <div class="mb-8 animate-fade-in-up animation-delay-500">
            <p class="text-2xl md:text-3xl text-gray-300 font-light leading-relaxed">
                {{ $personal['tagline'] }}
            </p>
            <div class="w-32 h-1 bg-gradient-to-r from-purple-500 to-pink-500 mx-auto mt-4 rounded-full animate-scale-in animation-delay-1000"></div>
        </div>
        
        <!-- Social links with stagger animation -->
        <div class="flex justify-center space-x-8 mb-12 animate-fade-in-up animation-delay-1000">
            <a href="{{ $personal['github'] }}" target="_blank" 
               class="group relative p-4 bg-white/10 backdrop-blur-md rounded-full border border-white/20 hover:border-purple-400/50 transition-all duration-300 hover:scale-110 hover:rotate-6">
                <i class="fab fa-github fa-2x group-hover:text-purple-400 transition-colors duration-300"></i>
                <div class="absolute inset-0 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
            </a>
            
            <a href="{{ $personal['linkedin'] }}" target="_blank" 
               class="group relative p-4 bg-white/10 backdrop-blur-md rounded-full border border-white/20 hover:border-blue-400/50 transition-all duration-300 hover:scale-110 hover:-rotate-6">
                <i class="fab fa-linkedin fa-2x group-hover:text-blue-400 transition-colors duration-300"></i>
                <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
            </a>
            
            <a href="mailto:{{ $personal['email'] }}" 
               class="group relative p-4 bg-white/10 backdrop-blur-md rounded-full border border-white/20 hover:border-pink-400/50 transition-all duration-300 hover:scale-110 hover:rotate-6">
                <i class="fas fa-envelope fa-2x group-hover:text-pink-400 transition-colors duration-300"></i>
                <div class="absolute inset-0 bg-gradient-to-r from-pink-500 to-rose-500 rounded-full opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
            </a>
        </div>
        
        <!-- CTA Button -->
        <div class="animate-fade-in-up animation-delay-1500">
            <a href="#about" 
               class="group relative inline-flex items-center px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full text-white font-semibold text-lg shadow-2xl hover:shadow-purple-500/25 transition-all duration-300 hover:scale-105 hover:-translate-y-1">
                <span class="relative z-10">Explore My Work</span>
                <i class="fas fa-arrow-down ml-3 group-hover:animate-bounce"></i>
                <div class="absolute inset-0 bg-gradient-to-r from-pink-600 to-purple-600 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </a>
        </div>
    </div>
    
    <!-- Scroll indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <div class="w-6 h-10 border-2 border-white/30 rounded-full flex justify-center">
            <div class="w-1 h-3 bg-white/50 rounded-full mt-2 animate-pulse"></div>
        </div>
    </div>
</section>

<style>
@keyframes blob {
    0% { transform: translate(0px, 0px) scale(1); }
    33% { transform: translate(30px, -50px) scale(1.1); }
    66% { transform: translate(-20px, 20px) scale(0.9); }
    100% { transform: translate(0px, 0px) scale(1); }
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

@keyframes scale-in {
    from {
        transform: scaleX(0);
    }
    to {
        transform: scaleX(1);
    }
}

.animate-blob {
    animation: blob 7s infinite;
}

.animate-gradient-x {
    animation: gradient-x 3s ease infinite;
}

.animate-fade-in-up {
    animation: fade-in-up 0.8s ease-out forwards;
}

.animate-scale-in {
    animation: scale-in 0.6s ease-out forwards;
}

.animation-delay-500 {
    animation-delay: 0.5s;
}

.animation-delay-1000 {
    animation-delay: 1s;
}

.animation-delay-1500 {
    animation-delay: 1.5s;
}

.animation-delay-2000 {
    animation-delay: 2s;
}

.animation-delay-3000 {
    animation-delay: 3s;
}

.animation-delay-4000 {
    animation-delay: 4s;
}
</style>