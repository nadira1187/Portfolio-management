<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('My Portfolio') }}
            </h2>
            <a href="{{ route('portfolios.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-200">
                <i class="fas fa-plus mr-2"></i>Add Project
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- User Profile Header -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg mb-8 text-white">
                <div class="px-8 py-12">
                    <div class="flex items-center space-x-6">
                        <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center text-3xl font-bold text-blue-600">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold">{{ $user->name }}</h1>
                            <p class="text-blue-100 mt-2">{{ $user->email }}</p>
                            @if($user->bio)
                                <p class="text-blue-100 mt-2">{{ $user->bio }}</p>
                            @endif
                            <div class="flex space-x-4 mt-4">
                                @if($user->website)
                                    <a href="{{ $user->website }}" target="_blank" class="text-blue-200 hover:text-white">
                                        <i class="fas fa-globe"></i>
                                    </a>
                                @endif
                                @if($user->github)
                                    <a href="{{ $user->github }}" target="_blank" class="text-blue-200 hover:text-white">
                                        <i class="fab fa-github"></i>
                                    </a>
                                @endif
                                @if($user->linkedin)
                                    <a href="{{ $user->linkedin }}" target="_blank" class="text-blue-200 hover:text-white">
                                        <i class="fab fa-linkedin"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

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
                                
                                <p class="text-gray-600 mb-4 line-clamp-3">{{ $portfolio->description }}</p>
                                
                                @if($portfolio->technologies)
                                    <div class="flex flex-wrap gap-2 mb-4">
                                        @foreach($portfolio->technologies as $tech)
                                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">
                                                {{ $tech }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                                
                                <div class="flex justify-between items-center">
                                    <div class="flex space-x-3">
                                        @if($portfolio->project_url)
                                            <a href="{{ $portfolio->project_url }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        @endif
                                        @if($portfolio->github_url)
                                            <a href="{{ $portfolio->github_url }}" target="_blank" class="text-gray-600 hover:text-gray-800">
                                                <i class="fab fa-github"></i>
                                            </a>
                                        @endif
                                    </div>
                                    
                                    <div class="flex space-x-2">
                                        <a href="{{ route('portfolios.edit', $portfolio) }}" class="text-blue-600 hover:text-blue-800">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('portfolios.destroy', $portfolio) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this portfolio item?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-briefcase text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">No portfolio items yet</h3>
                    <p class="text-gray-600 mb-6">Start building your portfolio by adding your first project.</p>
                    <a href="{{ route('portfolios.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition duration-200">
                        <i class="fas fa-plus mr-2"></i>Add Your First Project
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
