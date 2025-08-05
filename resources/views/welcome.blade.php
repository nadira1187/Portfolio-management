<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Portfolio Hub') }} - Showcase Your Amazing Work</title>
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            .hero-gradient {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
            .card-hover {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .card-hover:hover {
                transform: translateY(-8px) scale(1.02);
            }
            .floating-animation {
                animation: float 6s ease-in-out infinite;
            }
            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-20px); }
            }
            .fade-in-up {
                animation: fadeInUp 0.8s ease-out forwards;
                opacity: 0;
                transform: translateY(30px);
            }
            @keyframes fadeInUp {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            .stagger-1 { animation-delay: 0.1s; }
            .stagger-2 { animation-delay: 0.2s; }
            .stagger-3 { animation-delay: 0.3s; }
            .stagger-4 { animation-delay: 0.4s; }
        </style>
    </head>
    <body class="antialiased bg-gray-50">
        <!-- Navigation -->
        <nav class="fixed w-full top-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-200/50 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-briefcase text-white text-lg"></i>
                        </div>
                        <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                            Portfolio Hub
                        </span>
                    </div>
                    
                    <div class="hidden md:flex items-center space-x-8">
                        <a href="#portfolios" class="text-gray-600 hover:text-blue-600 transition-colors duration-200">Portfolios</a>
                        <a href="#features" class="text-gray-600 hover:text-blue-600 transition-colors duration-200">Features</a>
                        <a href="#community" class="text-gray-600 hover:text-blue-600 transition-colors duration-200">Community</a>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-xl hover:bg-gray-100 transition-all duration-200">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-xl hover:bg-gray-100 transition-all duration-200">
                                Login
                            </a>
                            <a href="{{ route('register') }}" class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-6 py-2 rounded-xl hover:from-blue-600 hover:to-purple-700 transition-all duration-200 transform hover:scale-105 shadow-md font-medium">
                                Get Started
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="relative min-h-screen flex items-center justify-center overflow-hidden hero-gradient">
            <!-- Background Elements -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/10 rounded-full blur-3xl floating-animation"></div>
                <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/10 rounded-full blur-3xl floating-animation" style="animation-delay: -3s;"></div>
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
            </div>
            
            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="fade-in-up">
                    <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                        Showcase Your
                        <span class="block bg-gradient-to-r from-yellow-300 to-pink-300 bg-clip-text text-transparent">
                            Amazing Work
                        </span>
                    </h1>
                </div>
                
                <div class="fade-in-up stagger-1">
                    <p class="text-xl md:text-2xl text-blue-100 mb-8 max-w-3xl mx-auto leading-relaxed">
                        Join thousands of creators, developers, and designers sharing their incredible portfolios. 
                        Build your professional presence and connect with opportunities.
                    </p>
                </div>
                
                <div class="fade-in-up stagger-2 flex flex-col sm:flex-row gap-4 justify-center items-center">
                    @guest
                        <a href="{{ route('register') }}" class="bg-white text-blue-600 px-8 py-4 rounded-2xl font-bold text-lg hover:bg-blue-50 transition-all duration-300 transform hover:scale-105 shadow-xl">
                            <i class="fas fa-rocket mr-2"></i>
                            Start Building Today
                        </a>
                        <a href="#portfolios" class="border-2 border-white text-white px-8 py-4 rounded-2xl font-bold text-lg hover:bg-white hover:text-blue-600 transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-eye mr-2"></i>
                            Explore Portfolios
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="bg-white text-blue-600 px-8 py-4 rounded-2xl font-bold text-lg hover:bg-blue-50 transition-all duration-300 transform hover:scale-105 shadow-xl">
                            <i class="fas fa-tachometer-alt mr-2"></i>
                            Go to Dashboard
                        </a>
                        <a href="{{ route('portfolios.create') }}" class="border-2 border-white text-white px-8 py-4 rounded-2xl font-bold text-lg hover:bg-white hover:text-blue-600 transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-plus mr-2"></i>
                            Add New Project
                        </a>
                    @endauth
                </div>
                
                <div class="fade-in-up stagger-3 mt-12 flex justify-center items-center space-x-8 text-blue-200">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-white">{{ \App\Models\User::count() }}+</div>
                        <div class="text-sm">Creators</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-white">{{ \App\Models\Portfolio::count() }}+</div>
                        <div class="text-sm">Projects</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-white">50k+</div>
                        <div class="text-sm">Views</div>
                    </div>
                </div>
            </div>
            
            <!-- Scroll Indicator -->
            <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 text-white animate-bounce">
                <i class="fas fa-chevron-down text-2xl"></i>
            </div>
        </section>

        <!-- Featured Portfolios Section -->
        <section id="portfolios" class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                        Featured <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Portfolios</span>
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Discover amazing work from our talented community of creators, developers, and designers.
                    </p>
                </div>

                @php
                    $featuredPortfolios = \App\Models\Portfolio::with('user')
                        ->where('featured', true)
                        ->latest()
                        ->take(6)
                        ->get();
                @endphp

                @if($featuredPortfolios->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                        @foreach($featuredPortfolios as $index => $portfolio)
                            <div class="fade-in-up stagger-{{ ($index % 3) + 1 }} card-hover bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                                <!-- Portfolio Image -->
                                <div class="relative h-48 overflow-hidden">
                                    @if($portfolio->image_url)
                                        <img src="{{ $portfolio->image_url }}" alt="{{ $portfolio->title }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-blue-400 via-purple-500 to-pink-500 flex items-center justify-center">
                                            <i class="fas fa-code text-white text-4xl"></i>
                                        </div>
                                    @endif
                                    
                                    <!-- Featured Badge -->
                                    <div class="absolute top-4 left-4">
                                        <span class="bg-yellow-400 text-yellow-900 px-3 py-1 rounded-full text-xs font-bold flex items-center">
                                            <i class="fas fa-star mr-1"></i>
                                            Featured
                                        </span>
                                    </div>
                                    
                                    <!-- Category Badge -->
                                    <div class="absolute top-4 right-4">
                                        <span class="bg-white/90 backdrop-blur-sm text-gray-800 px-3 py-1 rounded-full text-xs font-medium">
                                            {{ ucfirst($portfolio->category) }}
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- Portfolio Content -->
                                <div class="p-6">
                                    <!-- User Info -->
                                    <div class="flex items-center mb-4">
                                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-white text-sm font-bold">{{ strtoupper(substr($portfolio->user->name, 0, 2)) }}</span>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-900">{{ $portfolio->user->name }}</h4>
                                            <p class="text-sm text-gray-500">{{ $portfolio->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    
                                    <!-- Portfolio Title -->
                                    <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2">{{ $portfolio->title }}</h3>
                                    
                                    <!-- Portfolio Description -->
                                    <p class="text-gray-600 mb-4 line-clamp-3">{{ $portfolio->description }}</p>
                                    
                                    <!-- Technologies -->
                                    @if($portfolio->technologies && count($portfolio->technologies) > 0)
                                        <div class="flex flex-wrap gap-2 mb-4">
                                            @foreach(array_slice($portfolio->technologies, 0, 3) as $tech)
                                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-1 rounded-full">
                                                    {{ $tech }}
                                                </span>
                                            @endforeach
                                            @if(count($portfolio->technologies) > 3)
                                                <span class="bg-gray-100 text-gray-600 text-xs font-medium px-2.5 py-1 rounded-full">
                                                    +{{ count($portfolio->technologies) - 3 }} more
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                    
                                    <!-- Action Buttons -->
                                    <div class="flex items-center justify-between">
                                        <div class="flex space-x-3">
                                            @if($portfolio->project_url)
                                                <a href="{{ $portfolio->project_url }}" target="_blank" class="text-blue-600 hover:text-blue-800 transition-colors duration-200" title="Live Demo">
                                                    <i class="fas fa-external-link-alt text-lg"></i>
                                                </a>
                                            @endif
                                            @if($portfolio->github_url)
                                                <a href="{{ $portfolio->github_url }}" target="_blank" class="text-gray-600 hover:text-gray-800 transition-colors duration-200" title="GitHub">
                                                    <i class="fab fa-github text-lg"></i>
                                                </a>
                                            @endif
                                        </div>
                                        
                                        <a href="{{ route('portfolios.show', $portfolio) }}" class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-4 py-2 rounded-lg hover:from-blue-600 hover:to-purple-700 transition-all duration-200 transform hover:scale-105 text-sm font-medium">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="text-center py-16">
                        <div class="w-24 h-24 bg-gradient-to-r from-blue-100 to-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-briefcase text-blue-500 text-3xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4">No Featured Portfolios Yet</h3>
                        <p class="text-gray-600 mb-8 max-w-md mx-auto">
                            Be the first to create an amazing portfolio and get featured on our homepage!
                        </p>
                        @guest
                            <a href="{{ route('register') }}" class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-8 py-3 rounded-xl hover:from-blue-600 hover:to-purple-700 transition-all duration-200 transform hover:scale-105 font-medium">
                                <i class="fas fa-plus mr-2"></i>
                                Create Your Portfolio
                            </a>
                        @else
                            <a href="{{ route('portfolios.create') }}" class="bg-gradient-to-r from-blue-500 to-purple-600 text-white px-8 py-3 rounded-xl hover:from-blue-600 hover:to-purple-700 transition-all duration-200 transform hover:scale-105 font-medium">
                                <i class="fas fa-plus mr-2"></i>
                                Add Your First Project
                            </a>
                        @endauth
                    </div>
                @endif

                <!-- View All Button -->
                @if($featuredPortfolios->count() > 0)
                    <div class="text-center">
                        <a href="{{ route('portfolios.index') }}" class="inline-flex items-center bg-white text-blue-600 px-8 py-4 rounded-2xl font-bold text-lg hover:bg-blue-50 transition-all duration-300 transform hover:scale-105 shadow-lg border-2 border-blue-100">
                            <i class="fas fa-th-large mr-2"></i>
                            View All Portfolios
                            <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                        Why Choose <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Portfolio Hub</span>?
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Everything you need to create, manage, and showcase your professional portfolio.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="fade-in-up stagger-1 text-center p-8 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-50 hover:shadow-lg transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-palette text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Beautiful Design</h3>
                        <p class="text-gray-600">Create stunning portfolios with our modern, responsive templates and customization options.</p>
                    </div>

                    <div class="fade-in-up stagger-2 text-center p-8 rounded-2xl bg-gradient-to-br from-purple-50 to-pink-50 hover:shadow-lg transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-users text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Community Driven</h3>
                        <p class="text-gray-600">Connect with other creators, get feedback, and discover amazing work from our community.</p>
                    </div>

                    <div class="fade-in-up stagger-3 text-center p-8 rounded-2xl bg-gradient-to-br from-green-50 to-emerald-50 hover:shadow-lg transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-500 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-rocket text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Easy to Use</h3>
                        <p class="text-gray-600">Simple, intuitive interface that lets you focus on showcasing your work, not learning complex tools.</p>
                    </div>

                    <div class="fade-in-up stagger-1 text-center p-8 rounded-2xl bg-gradient-to-br from-yellow-50 to-orange-50 hover:shadow-lg transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-mobile-alt text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Mobile Responsive</h3>
                        <p class="text-gray-600">Your portfolio looks perfect on every device, from desktop to mobile phones.</p>
                    </div>

                    <div class="fade-in-up stagger-2 text-center p-8 rounded-2xl bg-gradient-to-br from-red-50 to-pink-50 hover:shadow-lg transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-r from-red-500 to-pink-500 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-chart-line text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Analytics & Insights</h3>
                        <p class="text-gray-600">Track your portfolio performance and see how your work is being discovered.</p>
                    </div>

                    <div class="fade-in-up stagger-3 text-center p-8 rounded-2xl bg-gradient-to-br from-indigo-50 to-purple-50 hover:shadow-lg transition-all duration-300">
                        <div class="w-16 h-16 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-2xl flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-shield-alt text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Secure & Reliable</h3>
                        <p class="text-gray-600">Your work is safe with us. We use industry-standard security practices to protect your data.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Community Section -->
        <section id="community" class="py-20 bg-gradient-to-br from-gray-900 to-blue-900 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold mb-6">
                        Join Our <span class="bg-gradient-to-r from-yellow-300 to-pink-300 bg-clip-text text-transparent">Community</span>
                    </h2>
                    <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                        Connect with creators from around the world and be part of something amazing.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                    <div class="text-center">
                        <div class="text-4xl font-bold text-yellow-300 mb-2">{{ \App\Models\User::count() }}+</div>
                        <div class="text-blue-200">Active Creators</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-pink-300 mb-2">{{ \App\Models\Portfolio::count() }}+</div>
                        <div class="text-blue-200">Amazing Projects</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-green-300 mb-2">50k+</div>
                        <div class="text-blue-200">Monthly Views</div>
                    </div>
                </div>

                <div class="text-center">
                    @guest
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-yellow-400 to-pink-400 text-gray-900 px-8 py-4 rounded-2xl font-bold text-lg hover:from-yellow-300 hover:to-pink-300 transition-all duration-300 transform hover:scale-105 shadow-xl">
                            <i class="fas fa-users mr-2"></i>
                            Join the Community
                        </a>
                    @else
                        <a href="{{ route('users.index') }}" class="bg-gradient-to-r from-yellow-400 to-pink-400 text-gray-900 px-8 py-4 rounded-2xl font-bold text-lg hover:from-yellow-300 hover:to-pink-300 transition-all duration-300 transform hover:scale-105 shadow-xl">
                            <i class="fas fa-users mr-2"></i>
                            Explore Community
                        </a>
                    @endauth
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="col-span-1 md:col-span-2">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center">
                                <i class="fas fa-briefcase text-white text-lg"></i>
                            </div>
                            <span class="text-xl font-bold">Portfolio Hub</span>
                        </div>
                        <p class="text-gray-400 mb-4 max-w-md">
                            The best platform to showcase your work, connect with opportunities, and build your professional presence online.
                        </p>
                        <div class="flex space-x-4">
                            <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                                <i class="fab fa-twitter text-xl"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                                <i class="fab fa-facebook text-xl"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                                <i class="fab fa-instagram text-xl"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                                <i class="fab fa-linkedin text-xl"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Platform</h3>
                        <ul class="space-y-2">
                            <li><a href="{{ route('portfolios.index') }}" class="text-gray-400 hover:text-white transition-colors duration-200">Browse Portfolios</a></li>
                            <li><a href="{{ route('users.index') }}" class="text-gray-400 hover:text-white transition-colors duration-200">Community</a></li>
                            @guest
                                <li><a href="{{ route('register') }}" class="text-gray-400 hover:text-white transition-colors duration-200">Get Started</a></li>
                            @else
                                <li><a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-white transition-colors duration-200">Dashboard</a></li>
                            @endguest
                        </ul>
                    </div>
                    
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Support</h3>
                        <ul class="space-y-2">
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Help Center</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Contact Us</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Privacy Policy</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Terms of Service</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="border-t border-gray-800 mt-8 pt-8 text-center">
                    <p class="text-gray-400">
                        © {{ date('Y') }} Portfolio Hub. All rights reserved. Made with ❤️ for creators worldwide.
                    </p>
                </div>
            </div>
        </footer>

        <script>
            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Add scroll-based animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animationPlayState = 'running';
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.fade-in-up').forEach(el => {
                el.style.animationPlayState = 'paused';
                observer.observe(el);
            });
        </script>
    </body>
</html>
