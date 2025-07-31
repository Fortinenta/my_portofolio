@props(['certifications'])

<section id="certifications" class="py-20 bg-gradient-to-br from-gray-50 via-white to-blue-50 relative overflow-hidden">
    <!-- Background decorations -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-0 left-0 w-96 h-96 bg-gradient-to-br from-blue-200/20 to-transparent rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-80 h-80 bg-gradient-to-tl from-purple-200/20 to-transparent rounded-full blur-3xl"></div>
        <!-- Floating elements -->
        <div class="absolute top-32 right-1/4 w-6 h-6 bg-yellow-400/30 rounded-full animate-bounce" style="animation-delay: 0.5s;"></div>
        <div class="absolute bottom-40 left-1/3 w-8 h-8 bg-green-400/30 rounded-lg rotate-45 animate-pulse" style="animation-delay: 1.5s;"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <!-- Section header -->
        <div class="text-center mb-16">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-2xl mb-6 shadow-lg">
                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2L15.09 8.26L22 9L17 14L18.18 21L12 17.77L5.82 21L7 14L2 9L8.91 8.26L12 2Z"/>
                </svg>
            </div>
            <h2 class="text-5xl font-bold text-gray-800 mb-4 relative inline-block">
                <span class="bg-gradient-to-r from-yellow-600 via-orange-600 to-red-600 bg-clip-text text-transparent">
                    Certifications
                </span>
                <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-full"></div>
            </h2>
            <p class="text-gray-600 text-lg mt-6 max-w-2xl mx-auto">
                Professional certifications and achievements that validate my expertise
            </p>
        </div>
        
        <!-- Certifications grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
            @foreach ($certifications as $index => $cert)
                <div class="group relative">
                    <!-- Card -->
                    <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 hover:scale-105 border border-gray-100 overflow-hidden">
                        <!-- Card header with gradient -->
                        <div class="h-2 bg-gradient-to-r from-yellow-400 via-orange-500 to-red-500"></div>
                        
                        <!-- Card content -->
                        <div class="p-8">
                            <!-- Badge/Icon -->
                            <div class="flex items-center justify-center w-16 h-16 bg-gradient-to-br from-yellow-100 to-orange-100 rounded-2xl mb-6 mx-auto group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-orange-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 6V4c0-1.11-.89-2-2-2h-4c-1.11 0-2 .89-2 2v2H5v11c0 1.11.89 2 2 2h10c1.11 0 2-.89 2-2V6h-3zm-6-2h4v2h-4V4zm7 15H7V8h10v11zm-8.5-9L10 11.5l1.5-1.5L13 11.5 14.5 10l1.42 1.42L13.42 14l2.5 2.5L14.5 18L13 16.5L11.5 18l-1.42-1.42L12.58 14l-2.5-2.5L11.5 10z"/>
                                </svg>
                            </div>
                            
                            <!-- Certificate title -->
                            <h3 class="text-xl font-bold text-gray-800 mb-3 text-center group-hover:text-orange-600 transition-colors duration-300">
                                {{ $cert['title'] }}
                            </h3>
                            
                            <!-- Issuer and year -->
                            <div class="text-center space-y-2">
                                <p class="text-gray-600 font-medium">{{ $cert['issuer'] }}</p>
                                <div class="inline-flex items-center space-x-2">
                                    <div class="w-2 h-2 bg-orange-400 rounded-full"></div>
                                    <span class="text-orange-600 font-semibold">{{ $cert['year'] }}</span>
                                    <div class="w-2 h-2 bg-orange-400 rounded-full"></div>
                                </div>
                            </div>
                            
                            <!-- Verification badge -->
                            <div class="mt-6 flex justify-center">
                                <div class="inline-flex items-center space-x-2 bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Verified</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Hover effect overlay -->
                        <div class="absolute inset-0 bg-gradient-to-br from-yellow-500/10 to-orange-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-2xl"></div>
                    </div>
                    
                    <!-- Floating number -->
                    <div class="absolute -top-3 -right-3 w-8 h-8 bg-gradient-to-br from-orange-400 to-red-500 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-lg group-hover:scale-110 transition-transform duration-300">
                        {{ $index + 1 }}
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Achievement stats -->
        <div class="mt-16 bg-white rounded-3xl shadow-lg p-8 max-w-4xl mx-auto border border-gray-100">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="space-y-2">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12,2A3,3 0 0,1 15,5V11A3,3 0 0,1 12,14A3,3 0 0,1 9,11V5A3,3 0 0,1 12,2M19,11C19,14.53 16.39,17.44 13,17.93V21H11V17.93C7.61,17.44 5,14.53 5,11H7A5,5 0 0,0 12,16A5,5 0 0,0 17,11H19Z"/>
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold text-gray-800">{{ count($certifications) }}</h4>
                    <p class="text-gray-600">Total Certifications</p>
                </div>
                
                <div class="space-y-2">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-teal-600 rounded-2xl flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23,12L20.56,9.22L20.9,5.54L17.29,4.72L15.4,1.54L12,3L8.6,1.54L6.71,4.72L3.1,5.53L3.44,9.21L1,12L3.44,14.78L3.1,18.47L6.71,19.29L8.6,22.47L12,21L15.4,22.46L17.29,19.28L20.9,18.46L20.56,14.78L23,12M10,17L6,13L7.41,11.59L10,14.17L16.59,7.58L18,9L10,17Z"/>
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold text-gray-800">100%</h4>
                    <p class="text-gray-600">Verified</p>
                </div>
                
                <div class="space-y-2">
                    <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-orange-600 rounded-2xl flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M5,16L3,14L5,12L3,10L5,8L7,10L9,8L11,10L9,12L11,14L9,16L7,14L5,16M19,8L17,10L15,8L17,6L19,8L21,10L19,12L21,14L19,16L17,14L15,16L13,14L15,12L13,10L15,8L17,6L19,8M12,20A8,8 0 0,1 4,12A8,8 0 0,1 12,4A8,8 0 0,1 20,12A8,8 0 0,1 12,20Z"/>
                        </svg>
                    </div>
                    <h4 class="text-2xl font-bold text-gray-800">Professional</h4>
                    <p class="text-gray-600">Level</p>
                </div>
            </div>
        </div>
    </div>
</section>