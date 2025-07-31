@props(['personal'])
<header class="bg-gradient-to-r from-slate-900 via-purple-900 to-slate-900 text-white sticky top-0 z-50 shadow-2xl backdrop-blur-md border-b border-purple-500/20">
    <div class="container mx-auto flex justify-between items-center p-4 relative">
        <!-- Logo with animation -->
        <div class="text-2xl font-bold group">
            <a href="#hero" class="relative inline-block transition-all duration-300 hover:scale-110">
                <span class="bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">
                    {{ $personal['name'] }}
                </span>
                <div class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-purple-400 to-pink-400 group-hover:w-full transition-all duration-300"></div>
            </a>
        </div>
        
        <!-- Desktop Navigation with glassmorphism -->
        <nav class="hidden md:flex space-x-8 bg-white/10 backdrop-blur-md rounded-full px-8 py-3 border border-white/20">
            <a href="#about" class="relative group py-3 px-5 rounded-full transition-all duration-300 hover:bg-white/20">
                <span class="relative z-10">About</span>
                <div class="absolute inset-0 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
            </a>
            <a href="#experience" class="relative group py-3 px-5 rounded-full transition-all duration-300 hover:bg-white/20">
                <span class="relative z-10">Experience</span>
                <div class="absolute inset-0 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
            </a>
            <a href="#projects" class="relative group py-3 px-5 rounded-full transition-all duration-300 hover:bg-white/20">
                <span class="relative z-10">Projects</span>
                <div class="absolute inset-0 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
            </a>
            <a href="#skills" class="relative group py-3 px-5 rounded-full transition-all duration-300 hover:bg-white/20">
                <span class="relative z-10">Skills</span>
                <div class="absolute inset-0 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
            </a>
            <a href="#contact" class="relative group py-3 px-5 rounded-full transition-all duration-300 hover:bg-white/20">
                <span class="relative z-10">Contact</span>
                <div class="absolute inset-0 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
            </a>
        </nav>
        
        <!-- Mobile menu button -->
        <div class="md:hidden">
            <button id="menu-btn" class="text-white focus:outline-none p-2 rounded-lg hover:bg-white/20 transition-all duration-300">
                <svg class="w-6 h-6 transform transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                </svg>
            </button>
        </div>
    </div>
    
    <!-- Animated background elements -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
        <div class="absolute -top-4 -right-4 w-24 h-24 bg-purple-500/10 rounded-full animate-pulse"></div>
        <div class="absolute -bottom-4 -left-4 w-32 h-32 bg-pink-500/10 rounded-full animate-bounce delay-1000"></div>
    </div>
    
    <!-- Mobile Menu -->
    <div id="mobile-menu" class="md:hidden hidden absolute w-full bg-gray-800 py-2">
        <a href="#about" class="block py-2 px-4 text-sm hover:bg-gray-700">About</a>
        <a href="#experience" class="block py-2 px-4 text-sm hover:bg-gray-700">Experience</a>
        <a href="#projects" class="block py-2 px-4 text-sm hover:bg-gray-700">Projects</a>
        <a href="#skills" class="block py-2 px-4 text-sm hover:bg-gray-700">Skills</a>
        <a href="#contact" class="block py-2 px-4 text-sm hover:bg-gray-700">Contact</a>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    
    menuBtn.addEventListener('click', function() {
        mobileMenu.classList.toggle('hidden');
        const svg = menuBtn.querySelector('svg');
        svg.classList.toggle('rotate-45');
    });
    
    // Smooth scroll for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                // Close mobile menu if open
                mobileMenu.classList.add('hidden');
            }
        });
    });
});
</script>