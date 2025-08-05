<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Back Button -->
            <div class="mb-8">
                <a href="{{ route('portfolios.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Portfolios
                </a>
            </div>

            <!-- Portfolio Header -->
            <div class="bg-white/70 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 overflow-hidden mb-8">
                @if($portfolio->image_url)
                    <div class="h-64 md:h-96 overflow-hidden">
                        <img src="{{ $portfolio->image_url }}" alt="{{ $portfolio->title }}" class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="h-64 md:h-96 bg-gradient-to-br from-blue-400 via-purple-500 to-pink-500 flex items-center justify-center">
                        <i class="fas fa-code text-white text-6xl"></i>
                    </div>
                @endif
                
                <div class="p-8">
                    <!-- User Info -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center mr-4">
                                <span class="text-white font-bold">{{ strtoupper(substr($portfolio->user->name, 0, 2)) }}</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900">{{ $portfolio->user->name }}</h3>
                                <p class="text-sm text-gray-500">{{ $portfolio->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                        
                        @if($portfolio->featured)
                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-star mr-1"></i>Featured
                            </span>
                        @endif
                    </div>
                    
                    <!-- Portfolio Title -->
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">{{ $portfolio->title }}</h1>
                    
                    <!-- Category -->
                    <div class="mb-6">
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                            {{ ucfirst($portfolio->category) }}
                        </span>
                    </div>
                    
                    <!-- Description -->
                    <div class="prose max-w-none mb-8">
                        <p class="text-gray-700 text-lg leading-relaxed">{{ $portfolio->description }}</p>
                    </div>
                    
                    <!-- Technologies -->
                    @if($portfolio->technologies && count($portfolio->technologies) > 0)
                        <div class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">Technologies Used</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach($portfolio->technologies as $tech)
                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    <!-- Action Buttons -->
                    <div class="flex flex-wrap gap-4">
                        @if($portfolio->project_url)
                            <a href="{{ $portfolio->project_url }}" target="_blank" class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-6 py-3 rounded-xl hover:from-blue-600 hover:to-purple-700 transition-all duration-200 transform hover:scale-105 font-medium">
                                <i class="fas fa-external-link-alt mr-2"></i>
                                View Live Demo
                            </a>
                        @endif
                        
                        @if($portfolio->github_url)
                            <a href="{{ $portfolio->github_url }}" target="_blank" class="bg-gray-800 text-white px-6 py-3 rounded-xl hover:bg-gray-900 transition-all duration-200 transform hover:scale-105 font-medium">
                                <i class="fab fa-github mr-2"></i>
                                View on GitHub
                            </a>
                        @endif
                        
                        <a href="{{ route('users.portfolio', $portfolio->user) }}" class="border-2 border-blue-500 text-blue-500 px-6 py-3 rounded-xl hover:bg-blue-500 hover:text-white transition-all duration-200 transform hover:scale-105 font-medium">
                            <i class="fas fa-user mr-2"></i>
                            View Creator's Portfolio
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
