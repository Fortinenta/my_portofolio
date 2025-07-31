@props(['projects'])

<section id="projects" class="py-20 bg-gray-200">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12">Projects</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($projects as $project)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:scale-105 transition-transform duration-300">
                    <img src="/images/{{ $project['image'] }}" alt="{{ $project['title'] }}" class="h-48 object-contain mx-auto block mt-4">
                    <div class="p-6">
                        <h3 class="font-bold text-xl mb-2">{{ $project['title'] }} ({{ $project['year'] }})</h3>
                        <p class="text-gray-700 mb-4">{{ $project['description'] }}</p>
                        <div class="flex flex-wrap mb-4">
                            @foreach ($project['technologies'] as $tech)
                                <span class="bg-teal-200 text-teal-800 text-xs font-semibold mr-2 mb-2 px-2.5 py-0.5 rounded-full">{{ $tech }}</span>
                            @endforeach
                        </div>
                        <div class="flex justify-end space-x-4">
                            @if($project['github_link'])
                                <a href="{{ $project['github_link'] }}" target="_blank" class="text-gray-600 hover:text-teal-500"><i class="fab fa-github fa-lg"></i> GitHub</a>
                            @endif
                            @if($project['demo_link'])
                                <a href="{{ $project['demo_link'] }}" target="_blank" class="text-gray-600 hover:text-teal-500"><i class="fas fa-external-link-alt fa-lg"></i> Demo</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
