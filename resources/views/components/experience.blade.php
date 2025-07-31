@props(['experiences'])

<section id="experience" class="py-20 bg-gradient-to-br from-white to-slate-100 relative overflow-hidden">
    <!-- Background decorations -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-20 right-20 w-72 h-72 bg-blue-200/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 left-20 w-96 h-96 bg-purple-200/20 rounded-full blur-3xl"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <!-- Section header -->
        <div class="text-center mb-16">
            <h2 class="text-5xl font-bold text-gray-800 mb-4 relative inline-block">
                <span class="bg-gradient-to-r from-blue-700 to-purple-600 bg-clip-text text-transparent">
                    Work Experience
                </span>
                <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full"></div>
            </h2>
            <p class="text-gray-600 text-lg mt-6 max-w-2xl mx-auto">
                My professional journey and key accomplishments
            </p>
        </div>
        
        <!-- Timeline -->
        <div class="relative max-w-6xl mx-auto">
            <!-- Timeline line -->
            <div class="absolute left-1/2 transform -translate-x-1/2 w-1 h-full bg-gradient-to-b from-blue-500 via-purple-500 to-pink-500 rounded-full shadow-lg"></div>
            
            @foreach ($experiences as $exp)
                <div class="mb-12 flex justify-between items-center w-full {{ $loop->odd ? 'flex-row-reverse' : '' }} experience-item" data-index="{{ $loop->index }}">
                    <!-- Empty space for centering -->
                    <div class="order-1 w-5/12"></div>
                    
                    <!-- Timeline node -->
                    <div class="z-20 flex items-center order-1 bg-gradient-to-r from-blue-500 to-purple-500 shadow-2xl w-16 h-16 rounded-full relative group hover:scale-110 transition-transform duration-300">
                        <!-- Node content -->
                        <div class="mx-auto w-8 h-8 bg-white rounded-full flex items-center justify-center">
                            <span class="font-bold text-blue-600 text-sm">{{ $loop->iteration }}</span>
                        </div>
                        
                        <!-- Pulse animation -->
                        <div class="absolute inset-0 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 animate-ping opacity-20"></div>
                        
                        <!-- Tooltip -->
                        <div class="absolute {{ $loop->odd ? 'right-20' : 'left-20' }} top-1/2 transform -translate-y-1/2 bg-gray-800 text-white px-3 py-1 rounded-lg text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap">
                            {{ $exp['period'] }}
                        </div>
                    </div>
                    
                    <!-- Content card -->
                    <div class="order-1 w-5/12 px-6 py-4">
                        <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-xl p-6 border border-white/20 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 group">
                            <!-- Card header -->
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h3 class="font-bold text-xl text-gray-800 mb-1 group-hover:text-blue-600 transition-colors duration-300">
                                        {{ $exp['position'] }}
                                    </h3>
                                    <p class="text-sm font-medium text-gray-600 mb-2">
                                        <span class="text-blue-600 font-semibold">{{ $exp['company'] }}</span>
                                    </p>
                                    <div class="flex items-center text-xs text-gray-500">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        {{ $exp['period'] }}
                                    </div>
                                </div>
                                <!-- Company icon placeholder -->
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-100 to-purple-100 rounded-lg flex items-center justify-center ml-4">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                </div>
                            </div>
                            
                            <!-- Separator -->
                            <div class="w-full h-px bg-gradient-to-r from-transparent via-gray-200 to-transparent mb-4"></div>
                            
                            <!-- Description -->
                            <div class="space-y-2">
                                @foreach ($exp['description'] as $desc)
                                    <div class="flex items-start">
                                        <div class="w-1.5 h-1.5 bg-blue-500 rounded-full mt-2 mr-3 flex-shrink-0"></div>
                                        <p class="text-gray-700 text-sm leading-relaxed">{{ $desc }}</p>
                                    </div>
                                @endforeach
                            </div>
                            
                            <!-- Animated border -->
                            <div class="absolute inset-0 rounded-2xl bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300 -z-10 blur-sm"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    
    <!-- Floating elements -->
    <div class="absolute top-1/4 left-10 w-6 h-6 bg-blue-400/30 rounded-full animate-bounce" style="animation-delay: 0s;"></div>
    <div class="absolute top-1/3 right-16 w-4 h-4 bg-purple-400/30 rounded-full animate-bounce" style="animation-delay: 0.5s;"></div>
    <div class="absolute bottom-1/4 left-1/4 w-8 h-8 bg-pink-400/20 rounded-full animate-pulse"></div>
</section>

<style>
    .experience-item {
        transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        opacity: 0;
        transform: translateY(50px);
    }
    
    .experience-item.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (max-width: 768px) {
        .experience-item {
            flex-direction: column !important;
        }
        
        .experience-item .order-1:first-child {
            width: 100%;
            order: 2;
        }
        
        .experience-item .order-1:last-child {
            width: 100%;
            order: 3;
            margin-top: 1rem;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Intersection Observer untuk animasi scroll
    const observerOptions = {
        threshold: 0.2,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const index = parseInt(entry.target.dataset.index);
                
                // Delay berdasarkan index untuk efek staggered
                setTimeout(() => {
                    entry.target.classList.add('is-visible');
                }, index * 200); // 200ms delay antar card
                
                // Stop observing setelah animasi
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe semua experience items
    document.querySelectorAll('.experience-item').forEach((item, index) => {
        observer.observe(item);
    });
});
</script>