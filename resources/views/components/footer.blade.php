@props(['personal'])

<footer class="bg-gradient-to-br from-gray-900 via-slate-900 to-black text-white relative overflow-hidden">
    <!-- Background decorations -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-0 left-1/4 w-64 h-64 bg-gradient-to-br from-indigo-500/10 to-transparent rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/3 w-80 h-80 bg-gradient-to-tl from-purple-500/10 to-transparent rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-gradient-to-r from-blue-500/5 to-pink-500/5 rounded-full blur-3xl"></div>
    </div>

    <!-- Animated particles -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-20 left-20 w-2 h-2 bg-blue-400/30 rounded-full animate-pulse"></div>
        <div class="absolute top-40 right-32 w-1 h-1 bg-purple-400/40 rounded-full animate-ping"></div>
        <div class="absolute bottom-32 left-1/3 w-3 h-3 bg-indigo-400/20 rounded-full animate-bounce" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-20 right-20 w-2 h-2 bg-pink-400/30 rounded-full animate-pulse" style="animation-delay: 0.5s;"></div>
    </div>

    <div class="relative z-10">
        <!-- Main footer content -->
        <div class="container mx-auto px-6 py-16">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-start">
                
                <!-- Brand section -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="group">
                        <h3 class="text-3xl font-bold bg-gradient-to-r from-blue-400 via-purple-400 to-pink-400 bg-clip-text text-transparent mb-4 group-hover:scale-105 transition-transform duration-300">
                            {{ $personal['name'] }}
                        </h3>
                        <p class="text-gray-300 leading-relaxed max-w-md">
                            Passionate developer creating innovative solutions and beautiful digital experiences. 
                            Always learning, always growing.
                        </p>
                    </div>

                    <!-- Social links -->
                    <div class="flex space-x-4">
                        <a href="{{ $personal['github'] }}" target="_blank" 
                           class="group relative w-12 h-12 bg-gradient-to-br from-gray-800 to-gray-700 rounded-xl flex items-center justify-center hover:from-blue-600 hover:to-blue-500 transition-all duration-300 transform hover:scale-110 hover:-translate-y-1">
                            <svg class="w-5 h-5 text-gray-300 group-hover:text-white transition-colors duration-300" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                            <div class="absolute inset-0 rounded-xl bg-gradient-to-br from-blue-500 to-purple-500 opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
                        </a>

                        <a href="{{ $personal['linkedin'] }}" target="_blank" 
                           class="group relative w-12 h-12 bg-gradient-to-br from-gray-800 to-gray-700 rounded-xl flex items-center justify-center hover:from-blue-600 hover:to-blue-400 transition-all duration-300 transform hover:scale-110 hover:-translate-y-1">
                            <svg class="w-5 h-5 text-gray-300 group-hover:text-white transition-colors duration-300" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                            <div class="absolute inset-0 rounded-xl bg-gradient-to-br from-blue-500 to-purple-500 opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
                        </a>

                        <a href="mailto:{{ $personal['email'] }}" 
                           class="group relative w-12 h-12 bg-gradient-to-br from-gray-800 to-gray-700 rounded-xl flex items-center justify-center hover:from-red-600 hover:to-pink-500 transition-all duration-300 transform hover:scale-110 hover:-translate-y-1">
                            <svg class="w-5 h-5 text-gray-300 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <div class="absolute inset-0 rounded-xl bg-gradient-to-br from-red-500 to-pink-500 opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
                        </a>
                    </div>
                </div>

                <!-- Quick navigation -->
                <div class="lg:col-span-1 space-y-6">
                    <h4 class="text-xl font-semibold text-white mb-6 relative">
                        Quick Navigation
                        <div class="absolute -bottom-2 left-0 w-12 h-0.5 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full"></div>
                    </h4>
                    <nav class="grid grid-cols-2 gap-3">
                        <a href="#about" class="group flex items-center text-gray-300 hover:text-white transition-colors duration-300">
                            <div class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-3 group-hover:bg-purple-500 transition-colors duration-300"></div>
                            About
                        </a>
                        <a href="#experience" class="group flex items-center text-gray-300 hover:text-white transition-colors duration-300">
                            <div class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-3 group-hover:bg-purple-500 transition-colors duration-300"></div>
                            Experience
                        </a>
                        <a href="#projects" class="group flex items-center text-gray-300 hover:text-white transition-colors duration-300">
                            <div class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-3 group-hover:bg-purple-500 transition-colors duration-300"></div>
                            Projects
                        </a>
                        <a href="#skills" class="group flex items-center text-gray-300 hover:text-white transition-colors duration-300">
                            <div class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-3 group-hover:bg-purple-500 transition-colors duration-300"></div>
                            Skills
                        </a>
                        <a href="#education" class="group flex items-center text-gray-300 hover:text-white transition-colors duration-300">
                            <div class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-3 group-hover:bg-purple-500 transition-colors duration-300"></div>
                            Education
                        </a>
                        <a href="#contact" class="group flex items-center text-gray-300 hover:text-white transition-colors duration-300">
                            <div class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-3 group-hover:bg-purple-500 transition-colors duration-300"></div>
                            Contact
                        </a>
                    </nav>
                </div>

                <!-- Contact info & CTA -->
                <div class="lg:col-span-1 space-y-6">
                    <h4 class="text-xl font-semibold text-white mb-6 relative">
                        Get In Touch
                        <div class="absolute -bottom-2 left-0 w-12 h-0.5 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full"></div>
                    </h4>
                    
                    <div class="space-y-4">
                        <div class="flex items-center text-gray-300">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-500 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <span class="text-sm">{{ $personal['email'] }}</span>
                        </div>
                        
                        <div class="flex items-center text-gray-300">
                            <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <span class="text-sm">{{ $personal['location'] ?? 'Malang, Indonesia' }}</span>
                        </div>
                    </div>

                    <!-- Download CV button -->
                    <a href="{{ $personal['cv_path'] }}" download 
                       class="group inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white font-semibold rounded-xl transition-all duration-300 transform hover:scale-105 hover:-translate-y-1 shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5 mr-2 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Download CV
                        <div class="absolute inset-0 rounded-xl bg-gradient-to-r from-blue-400 to-purple-400 opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div class="container mx-auto px-6">
            <div class="h-px bg-gradient-to-r from-transparent via-gray-600 to-transparent"></div>
        </div>

        <!-- Copyright section -->
        <div class="container mx-auto px-6 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                <div class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></div>
                    <p class="text-gray-400 text-sm">
                        &copy; {{ date('Y') }} {{ $personal['name'] }}. All rights reserved.
                    </p>
                </div>
                
                <div class="flex items-center space-x-6 text-sm text-gray-400">
                    <span class="hover:text-white transition-colors duration-300 cursor-pointer">Privacy Policy</span>
                    <span class="hover:text-white transition-colors duration-300 cursor-pointer">Terms of Service</span>
                    <div class="flex items-center space-x-1">
                        <span>Made with</span>
                        <svg class="w-4 h-4 text-red-500 animate-pulse" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                        <span>in Indonesia</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating scroll to top button -->
    <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" 
            class="fixed bottom-8 right-8 w-12 h-12 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white rounded-full shadow-lg hover:shadow-xl transform hover:scale-110 transition-all duration-300 z-50 group">
        <svg class="w-6 h-6 mx-auto group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
        </svg>
    </button>
</footer>

<style>
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    
    .animate-float {
        animation: float 3s ease-in-out infinite;
    }
</style>