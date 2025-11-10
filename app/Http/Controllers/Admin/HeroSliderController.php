<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSliderController extends Controller
{
    public function index()
    {
        $sliders = HeroSlider::ordered()->get();
        return view('admin.hero-sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('admin.hero-sliders.create');
    }

    public function edit(HeroSlider $heroSlider)
    {
        // Ensure features is properly formatted as an array
        $heroSlider->features = $heroSlider->features ? 
            (is_array($heroSlider->features) ? $heroSlider->features : json_decode($heroSlider->features, true)) : 
            [];
            
        return view('admin.hero-sliders.edit', compact('heroSlider'));
    }

    public function update(Request $request, HeroSlider $heroSlider)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
            'button_text' => 'required|string|max:255',
            'button_link' => 'required|string|max:255',
            'background_color' => 'required|string|max:255',
            'text_color' => 'required|string|max:255',
            'price' => 'nullable|string|max:255',
            'price_description' => 'nullable|string|max:255',
            'features' => 'nullable|array',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0'
        ]);

        $data = [
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'button_text' => $validated['button_text'],
            'button_link' => $validated['button_link'] ?? '#',
            'price' => $validated['price'] ?? null,
            'price_description' => $validated['price_description'] ?? null,
            'features' => !empty($validated['features']) ? json_encode($validated['features']) : null,
            'background_color' => $validated['background_color'] ?? '#1a1a1a',
            'text_color' => $validated['text_color'] ?? '#ffffff',
            'is_active' => $request->has('is_active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ];

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($heroSlider->image) {
                Storage::disk('public')->delete($heroSlider->image);
            }
            $data['image'] = $request->file('image')->store('hero-sliders', 'public');
        }

        $heroSlider->update($data);

        return redirect()->route('admin.hero-sliders.index')
            ->with('success', 'Hero slider updated successfully.');
    }

    public function show(HeroSlider $heroSlider)
    {
        // Ensure features is properly formatted as an array
        $heroSlider->features = $heroSlider->features ? 
            (is_array($heroSlider->features) ? $heroSlider->features : json_decode($heroSlider->features, true)) : 
            [];
            
        return view('admin.hero-sliders.show', compact('heroSlider'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240',
            'button_text' => 'required|string|max:255',
            'button_link' => 'required|url',
            'price' => 'nullable|string|max:100',
            'price_description' => 'nullable|string|max:255',
            'features' => 'nullable|array',
            'background_color' => 'required|string|max:7',
            'text_color' => 'required|string|max:7',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $imagePath = $request->file('image')->store('hero-sliders', 'public');

        $slider = HeroSlider::create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'button_text' => $validated['button_text'],
            'button_link' => $validated['button_link'] ?? '#',
            'price' => $validated['price'] ?? null,
            'price_description' => $validated['price_description'] ?? null,
            'features' => !empty($validated['features']) ? json_encode($validated['features']) : null,
            'background_color' => $validated['background_color'] ?? '#1a1a1a',
            'text_color' => $validated['text_color'] ?? '#ffffff',
            'is_active' => $request->has('is_active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.hero-sliders.index')
            ->with('success', 'Hero slider created successfully.');
    }

    public function destroy(HeroSlider $heroSlider)
    {
        // Delete image file
        if ($heroSlider->image) {
            Storage::disk('public')->delete($heroSlider->image);
        }

        $heroSlider->delete();

        return redirect()->route('admin.hero-sliders.index')
            ->with('success', 'Hero slider deleted successfully.');
    }

    /**
     * Handle reordering of hero sliders
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*' => 'exists:hero_sliders,id',
        ]);

        foreach ($request->items as $index => $id) {
            \App\Models\HeroSlider::where('id', $id)->update(['order_column' => $index + 1]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Sliders reordered successfully.'
        ]);
    }
}
