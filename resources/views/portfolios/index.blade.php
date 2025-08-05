<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('All Portfolios') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($portfolios->count() > 0)
                <!-- Portfolio Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($portfolios as $portfolio)
                        <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                            @if($portfolio->image_url)
                                <div class="h-48 bg-gray-200 overflow-hidden">
                                    <img src="{{ $portfolio->image_url }}" alt="{{ $portfolio->title }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                </div>
                            @else
                                <div class="h-48 bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                                    <i class="fas fa-code text-white text-4xl"></i>
                                </div>
                            @endif
                            
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-3">
                                    <h3 class="text-xl font-bold text-gray-800">{{ $portfolio->title }}</h3>
                                    @if($portfolio->featured)
                                        <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                            <i class="fas fa-star mr-1"></i>Featured
                                        </span>
                                    @endif
                                </div>
                                
                                <div class="flex items-center text-sm text-gray-500 mb-3">
                                    <i class="fas fa-user mr-2"></i>
                                    <a href="{{ route('users.portfolio', $portfolio->user) }}" class="hover:text-blue-600">
                                        {{ $portfolio->user->name }}
                                    </a>
                                    <span class="mx-2">•</span>
                                    <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2 py-1 rounded">
                                        {{ ucfirst($portfolio->category) }}
                                    </span>
                                </div>
                                
                                <p class="text-gray-600 mb-4 line-clamp-3">{{ $portfolio->description }}</p>
                                
                                @if($portfolio->technologies)
                                    <div class="flex flex-wrap gap-2 mb-4">
                                        @foreach(array_slice($portfolio->technologies, 0, 3) as $tech)
                                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">
                                                {{ $tech }}
                                            </span>
                                        @endforeach
                                        @if(count($portfolio->technologies) > 3)
                                            <span class="bg-gray-100 text-gray-600 text-xs font-medium px-2.5 py-0.5 rounded">
                                                +{{ count($portfolio->technologies) - 3 }} more
                                            </span>
                                        @endif
                                    </div>
                                @endif
                                
                                <div class="flex justify-between items-center">
                                    <div class="flex space-x-3">
                                        @if($portfolio->project_url)
                                            <a href="{{ $portfolio->project_url }}" target="_blank" class="text-blue-600 hover:text-blue-800" title="Live Demo">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        @endif
                                        @if($portfolio->github_url)
                                            <a href="{{ $portfolio->github_url }}" target="_blank" class="text-gray-600 hover:text-gray-800" title="GitHub">
                                                <i class="fab fa-github"></i>
                                            </a>
                                        @endif
                                    </div>
                                    
                                    <a href="{{ route('portfolios.show', $portfolio) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        View Details <i class="fas fa-arrow-right ml-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-12">
                    {{ $portfolios->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-briefcase text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">No portfolios found</h3>
                    <p class="text-gray-600 mb-6">Be the first to share your amazing work!</p>
                    @auth
                        <a href="{{ route('portfolios.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200">
                            <i class="fas fa-plus mr-2"></i>Add Your Portfolio
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200">
                            <i class="fas fa-user-plus mr-2"></i>Join Us
                        </a>
                    @endauth
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
