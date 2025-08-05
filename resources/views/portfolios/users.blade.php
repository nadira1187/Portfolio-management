<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Portfolio Users') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($users->count() > 0)
                <!-- Users Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($users as $user)
                        <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                            <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-20"></div>
                            <div class="px-6 pb-6">
                                <div class="flex justify-center -mt-10 mb-4">
                                    <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center text-2xl font-bold text-blue-600 shadow-lg">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                </div>
                                
                                <div class="text-center">
                                    <h3 class="text-lg font-bold text-gray-800 mb-1">{{ $user->name }}</h3>
                                    <p class="text-gray-600 text-sm mb-3">{{ $user->email }}</p>
                                    
                                    @if($user->bio)
                                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $user->bio }}</p>
                                    @endif
                                    
                                    <div class="flex justify-center items-center space-x-4 mb-4">
                                        <div class="text-center">
                                            <div class="text-xl font-bold text-blue-600">{{ $user->portfolios_count }}</div>
                                            <div class="text-xs text-gray-500">Projects</div>
                                        </div>
                                        
                                        @if($user->website || $user->github || $user->linkedin)
                                            <div class="flex space-x-2">
                                                @if($user->website)
                                                    <a href="{{ $user->website }}" target="_blank" class="text-gray-400 hover:text-blue-600">
                                                        <i class="fas fa-globe"></i>
                                                    </a>
                                                @endif
                                                @if($user->github)
                                                    <a href="{{ $user->github }}" target="_blank" class="text-gray-400 hover:text-gray-800">
                                                        <i class="fab fa-github"></i>
                                                    </a>
                                                @endif
                                                @if($user->linkedin)
                                                    <a href="{{ $user->linkedin }}" target="_blank" class="text-gray-400 hover:text-blue-600">
                                                        <i class="fab fa-linkedin"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <a href="{{ route('users.portfolio', $user) }}" 
                                       class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200 inline-block">
                                        View Portfolio
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-12">
                    {{ $users->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-16">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-users text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">No users with portfolios yet</h3>
                    <p class="text-gray-600">Be the first to create and share your portfolio!</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
