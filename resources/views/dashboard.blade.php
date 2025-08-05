<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100">
        <!-- Hero Section -->
        <div class="relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600/10 to-purple-600/10"></div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16">
                <!-- Welcome Header -->
                <div class="text-center mb-12">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full mb-6 shadow-lg">
                        <span class="text-2xl font-bold text-white">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                    </div>
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                        Welcome back, <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">{{ Auth::user()->name }}</span>!
                    </h1>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                        Ready to showcase your amazing work? Let's build something extraordinary together.
                    </p>
                </div>

                <!-- Quick Stats -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
                    <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 mb-1">Total Projects</p>
                                <p class="text-3xl font-bold text-gray-900">{{ Auth::user()->portfolios()->count() }}</p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                                <i class="fas fa-briefcase text-white text-lg"></i>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center text-sm">
                            <span class="text-green-600 font-medium">+2 this month</span>
                        </div>
                    </div>

                    <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 mb-1">Featured</p>
                                <p class="text-3xl font-bold text-gray-900">{{ Auth::user()->portfolios()->where('featured', true)->count() }}</p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center">
                                <i class="fas fa-star text-white text-lg"></i>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center text-sm">
                            <span class="text-yellow-600 font-medium">Highlighted work</span>
                        </div>
                    </div>

                    <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 mb-1">Profile Views</p>
                                <p class="text-3xl font-bold text-gray-900">1.2k</p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center">
                                <i class="fas fa-eye text-white text-lg"></i>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center text-sm">
                            <span class="text-green-600 font-medium">+15% this week</span>
                        </div>
                    </div>

                    <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 mb-1">Community</p>
                                <p class="text-3xl font-bold text-gray-900">{{ \App\Models\User::count() }}</p>
                            </div>
                            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center">
                                <i class="fas fa-users text-white text-lg"></i>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center text-sm">
                            <span class="text-purple-600 font-medium">Total members</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-8 border border-white/20 shadow-xl mb-12">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fas fa-rocket text-blue-600 mr-3"></i>
                        Quick Actions
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <a href="{{ route('portfolios.create') }}" class="group relative overflow-hidden bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-6 text-white hover:from-blue-600 hover:to-blue-700 transition-all duration-300 hover:scale-105 hover:shadow-lg">
                            <div class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <div class="relative">
                                <i class="fas fa-plus text-2xl mb-3"></i>
                                <h3 class="font-semibold mb-1">Add Project</h3>
                                <p class="text-sm text-blue-100">Create new portfolio item</p>
                            </div>
                        </a>

                        <a href="{{ route('my-portfolio') }}" class="group relative overflow-hidden bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl p-6 text-white hover:from-green-600 hover:to-emerald-600 transition-all duration-300 hover:scale-105 hover:shadow-lg">
                            <div class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <div class="relative">
                                <i class="fas fa-eye text-2xl mb-3"></i>
                                <h3 class="font-semibold mb-1">View Portfolio</h3>
                                <p class="text-sm text-green-100">See your projects</p>
                            </div>
                        </a>

                        <a href="{{ route('portfolios.index') }}" class="group relative overflow-hidden bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl p-6 text-white hover:from-purple-600 hover:to-pink-600 transition-all duration-300 hover:scale-105 hover:shadow-lg">
                            <div class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <div class="relative">
                                <i class="fas fa-globe text-2xl mb-3"></i>
                                <h3 class="font-semibold mb-1">Explore</h3>
                                <p class="text-sm text-purple-100">Browse all portfolios</p>
                            </div>
                        </a>

                        <a href="{{ route('profile.edit') }}" class="group relative overflow-hidden bg-gradient-to-r from-orange-500 to-red-500 rounded-xl p-6 text-white hover:from-orange-600 hover:to-red-600 transition-all duration-300 hover:scale-105 hover:shadow-lg">
                            <div class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            <div class="relative">
                                <i class="fas fa-user-cog text-2xl mb-3"></i>
                                <h3 class="font-semibold mb-1">Settings</h3>
                                <p class="text-sm text-orange-100">Update your profile</p>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Recent Activity & Portfolio Preview -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Recent Projects -->
                    <div class="lg:col-span-2">
                        <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-8 border border-white/20 shadow-xl">
                            <div class="flex items-center justify-between mb-6">
                                <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                                    <i class="fas fa-clock text-blue-600 mr-3"></i>
                                    Recent Projects
                                </h2>
                                <a href="{{ route('my-portfolio') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                                    View all <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                            
                            @if(Auth::user()->portfolios()->count() > 0)
                                <div class="space-y-4">
                                    @foreach(Auth::user()->portfolios()->latest()->take(3)->get() as $portfolio)
                                        <div class="flex items-center p-4 bg-white/50 rounded-xl border border-gray-100 hover:shadow-md transition-all duration-300">
                                            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center mr-4">
                                                <i class="fas fa-code text-white"></i>
                                            </div>
                                            <div class="flex-1">
                                                <h3 class="font-semibold text-gray-900">{{ $portfolio->title }}</h3>
                                                <p class="text-sm text-gray-500">{{ Str::limit($portfolio->description, 60) }}</p>
                                                <div class="flex items-center mt-2">
                                                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">{{ ucfirst($portfolio->category) }}</span>
                                                    @if($portfolio->featured)
                                                        <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full ml-2">
                                                            <i class="fas fa-star mr-1"></i>Featured
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-xs text-gray-500">{{ $portfolio->created_at->diffForHumans() }}</p>
                                                <div class="flex space-x-2 mt-2">
                                                    @if($portfolio->project_url)
                                                        <a href="{{ $portfolio->project_url }}" target="_blank" class="text-blue-600 hover:text-blue-700">
                                                            <i class="fas fa-external-link-alt text-sm"></i>
                                                        </a>
                                                    @endif
                                                    @if($portfolio->github_url)
                                                        <a href="{{ $portfolio->github_url }}" target="_blank" class="text-gray-600 hover:text-gray-700">
                                                            <i class="fab fa-github text-sm"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-plus text-gray-400 text-xl"></i>
                                    </div>
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">No projects yet</h3>
                                    <p class="text-gray-500 mb-4">Start building your portfolio by adding your first project.</p>
                                    <a href="{{ route('portfolios.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                                        <i class="fas fa-plus mr-2"></i>Add Project
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Profile Summary -->
                    <div class="space-y-6">
                        <!-- Profile Card -->
                        <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-xl">
                            <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                                <i class="fas fa-user text-blue-600 mr-3"></i>
                                Profile Summary
                            </h2>
                            <div class="text-center">
                                <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <span class="text-2xl font-bold text-white">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                                </div>
                                <h3 class="font-semibold text-gray-900 mb-1">{{ Auth::user()->name }}</h3>
                                <p class="text-sm text-gray-500 mb-4">{{ Auth::user()->email }}</p>
                                @if(Auth::user()->bio)
                                    <p class="text-sm text-gray-600 mb-4">{{ Str::limit(Auth::user()->bio, 100) }}</p>
                                @endif
                                <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg hover:from-blue-600 hover:to-purple-700 transition-all duration-200">
                                    <i class="fas fa-edit mr-2"></i>Edit Profile
                                </a>
                            </div>
                        </div>

                        <!-- Achievement Card -->
                        <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-white/20 shadow-xl">
                            <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                                <i class="fas fa-trophy text-yellow-500 mr-3"></i>
                                Achievements
                            </h2>
                            <div class="space-y-3">
                                <div class="flex items-center p-3 bg-yellow-50 rounded-lg">
                                    <div class="w-8 h-8 bg-yellow-500 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-star text-white text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Portfolio Creator</p>
                                        <p class="text-xs text-gray-500">Created your first portfolio</p>
                                    </div>
                                </div>
                                @if(Auth::user()->portfolios()->count() >= 5)
                                    <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                                        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-rocket text-white text-sm"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">Prolific Creator</p>
                                            <p class="text-xs text-gray-500">Created 5+ projects</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
