<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::with('user')
            ->orderBy('featured', 'desc')
            ->orderBy('order')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('portfolios.index', compact('portfolios'));
    }

    public function show(Portfolio $portfolio)
    {
        return view('portfolios.show', compact('portfolio'));
    }

    public function myPortfolio()
    {
        $user = Auth::user();
        $portfolios = $user->portfolios()
            ->orderBy('featured', 'desc')
            ->orderBy('order')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('portfolios.my-portfolio', compact('portfolios', 'user'));
    }

    public function create()
    {
        return view('portfolios.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'project_url' => 'nullable|url',
            'github_url' => 'nullable|url',
            'technologies' => 'nullable|string',
            'category' => 'required|string',
            'featured' => 'boolean',
            'order' => 'integer|min:0'
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('portfolio-images', 'public');
            $imageUrl = Storage::url($imagePath);
        }

        $technologies = $validated['technologies'] ? 
            array_map('trim', explode(',', $validated['technologies'])) : [];

        Portfolio::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image_url' => $imageUrl,
            'project_url' => $validated['project_url'],
            'github_url' => $validated['github_url'],
            'technologies' => $technologies,
            'category' => $validated['category'],
            'featured' => $request->has('featured'),
            'order' => $validated['order'] ?? 0
        ]);

        return redirect()->route('my-portfolio')->with('success', 'Portfolio item created successfully!');
    }

    public function edit(Portfolio $portfolio)
    {
        $this->authorize('update', $portfolio);
        return view('portfolios.edit', compact('portfolio'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $this->authorize('update', $portfolio);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'project_url' => 'nullable|url',
            'github_url' => 'nullable|url',
            'technologies' => 'nullable|string',
            'category' => 'required|string',
            'featured' => 'boolean',
            'order' => 'integer|min:0'
        ]);

        $imageUrl = $portfolio->image_url;
        if ($request->hasFile('image')) {
            if ($portfolio->image_url) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $portfolio->image_url));
            }
            $imagePath = $request->file('image')->store('portfolio-images', 'public');
            $imageUrl = Storage::url($imagePath);
        }

        $technologies = $validated['technologies'] ? 
            array_map('trim', explode(',', $validated['technologies'])) : [];

        $portfolio->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image_url' => $imageUrl,
            'project_url' => $validated['project_url'],
            'github_url' => $validated['github_url'],
            'technologies' => $technologies,
            'category' => $validated['category'],
            'featured' => $request->has('featured'),
            'order' => $validated['order'] ?? 0
        ]);

        return redirect()->route('my-portfolio')->with('success', 'Portfolio item updated successfully!');
    }

    public function destroy(Portfolio $portfolio)
    {
        $this->authorize('delete', $portfolio);

        if ($portfolio->image_url) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $portfolio->image_url));
        }

        $portfolio->delete();

        return redirect()->route('my-portfolio')->with('success', 'Portfolio item deleted successfully!');
    }

    public function users()
    {
        $users = User::withCount('portfolios')
            ->having('portfolios_count', '>', 0)
            ->orderBy('portfolios_count', 'desc')
            ->paginate(12);

        return view('portfolios.users', compact('users'));
    }

    public function userPortfolio(User $user)
    {
        $portfolios = $user->portfolios()
            ->orderBy('featured', 'desc')
            ->orderBy('order')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('portfolios.user-portfolio', compact('portfolios', 'user'));
    }
}
