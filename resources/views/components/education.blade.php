@props(['education'])

<section id="education" class="py-20 bg-gradient-to-br from-indigo-50 via-white to-cyan-50 relative overflow-hidden">
    <!-- Background decorations -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-0 right-0 w-80 h-80 bg-gradient-to-bl from-indigo-200/30 to-transparent rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-gradient-to-tr from-cyan-200/30 to-transparent rounded-full blur-3xl"></div>
        <!-- Floating academic elements -->
        <div class="absolute top-24 left-1/4 w-6 h-6 bg-indigo-400/30 rounded-full animate-bounce" style="animation-delay: 0.3s;"></div>
        <div class="absolute top-48 right-1/3 w-8 h-8 bg-cyan-400/30 rounded-lg rotate-45 animate-pulse" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-32 right-1/5 w-4 h-4 bg-blue-400/30 rounded-full animate-bounce" style="animation-delay: 1.8s;"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <!-- Section header -->
        <div class="text-center mb-16">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-indigo-500 to-cyan-600 rounded-2xl mb-6 shadow-lg">
                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12,3L1,9L12,15L21,9V10H23V9M5,13.18V17.18L12,21L19,17.18V13.18L12,17L5,13.18Z"/>
                </svg>
            </div>
            <h2 class="text-5xl font-bold text-gray-800 mb-4 relative inline-block">
                <span class="bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-600 bg-clip-text text-transparent">
                    Education
                </span>
                <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-24 h-1 bg-gradient-to-r from-indigo-500 to-cyan-500 rounded-full"></div>
            </h2>
            <p class="text-gray-600 text-lg mt-6 max-w-2xl mx-auto">
                Academic journey and educational achievements that shaped my knowledge foundation
            </p>
        </div>
        
        <!-- Education timeline -->
        <div class="max-w-4xl mx-auto">
            @foreach ($education as $index => $edu)
                <div class="relative {{ !$loop->last ? 'pb-12' : '' }}">
                    <!-- Timeline line (except for last item) -->
                    @if(!$loop->last)
                        <div class="absolute left-1/2 top-24 w-0.5 h-full bg-gradient-to-b from-indigo-300 to-cyan-300 transform -translate-x-1/2"></div>
                    @endif
                    
                    <!-- Timeline dot -->
                    <div class="absolute left-1/2 top-8 w-6 h-6 bg-gradient-to-br from-indigo-500 to-cyan-600 rounded-full transform -translate-x-1/2 z-10 shadow-lg">
                        <div class="absolute inset-1 bg-white rounded-full"></div>
                        <div class="absolute inset-2 bg-gradient-to-br from-indigo-500 to-cyan-600 rounded-full animate-pulse"></div>
                    </div>
                    
                    <!-- Education card -->
                    <div class="group">
                        <div class="bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100 overflow-hidden transform hover:-translate-y-1 hover:scale-[1.02]">
                            <!-- Card header -->
                            <div class="h-2 bg-gradient-to-r from-indigo-500 via-blue-500 to-cyan-500"></div>
                            
                            <!-- Card content -->
                            <div class="p-8 text-center">
                                <!-- Institution logo placeholder -->
                                <div class="w-20 h-20 bg-gradient-to-br from-indigo-100 to-cyan-100 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-10 h-10 text-indigo-600" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12,3L1,9L12,15L21,9V10H23V9M5,13.18V17.18L12,21L19,17.18V13.18L12,17L5,13.18Z"/>
                                    </svg>
                                </div>
                                
                                <!-- Institution name -->
                                <h3 class="text-2xl font-bold text-gray-800 mb-3 group-hover:text-indigo-600 transition-colors duration-300">
                                    {{ $edu['institution'] }}
                                </h3>
                                
                                <!-- Degree -->
                                <p class="text-xl text-gray-700 font-semibold mb-2">{{ $edu['degree'] }}</p>
                                
                                <!-- Period -->
                                <div class="inline-flex items-center space-x-2 bg-indigo-100 text-indigo-700 px-4 py-2 rounded-full text-sm font-medium mb-4">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>{{ $edu['period'] }}</span>
                                </div>
                                
                                <!-- GPA and Location -->
                                <div class="flex items-center justify-center space-x-4 mb-4">
                                    <div class="bg-gradient-to-r from-green-500 to-emerald-600 text-white px-6 py-3 rounded-2xl shadow-lg">
                                        <div class="text-sm font-medium opacity-90">GPA</div>
                                        <div class="text-2xl font-bold">{{ $edu['gpa'] }}</div>
                                    </div>
                                    @if(isset($edu['location']))
                                        <div class="flex items-center text-gray-600">
                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                            </svg>
                                            <span class="text-sm">{{ $edu['location'] }}</span>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Additional achievements or description -->
                                @if(isset($edu['achievements']) && is_array($edu['achievements']))
                                    <div class="mt-6 pt-4 border-t border-gray-100">
                                        <h4 class="text-sm font-semibold text-gray-700 mb-3">Key Achievements</h4>
                                        <div class="flex flex-wrap justify-center gap-2">
                                            @foreach($edu['achievements'] as $achievement)
                                                <span class="bg-blue-50 text-blue-700 text-xs px-3 py-1 rounded-full border border-blue-200">
                                                    {{ $achievement }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>