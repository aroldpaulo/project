<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        // 1. Get the category filter from the request, defaults to 'all'
        $category = $request->get('category', 'all'); 
        
        // Start the query on menu items
        $menuItemsQuery = MenuItem::query();
        
        // Filter by category if specified
        if ($category !== 'all') {
            $menuItemsQuery->where('category', $category);
        }
        
        // Execute the query to get the filtered menu items
        $menuItems = $menuItemsQuery->latest()->get();
        
        // 3. GET ALL DISTINCT CATEGORIES for the filter tabs/links
        $categories = MenuItem::select('category')
                              ->distinct()
                              ->pluck('category');
        
        // 4. Get authenticated user info
        $user = Auth::user();
        
        // 5. PASS ALL FOUR VARIABLES to the view
        return view('customer.menu', compact('menuItems', 'categories', 'category', 'user'));
    }
    
    public function create()
    {
        // This is for admin - you might want to keep it or remove
        if (!Auth::check() || Auth::user()->role !== 'Admin') {
            return redirect()->route('customer.menu')->with('error', 'Access denied.');
        }
        
        return view('customer.menu.create');
    }
    
    public function store(Request $request)
    {
        // Admin only function
        if (!Auth::check() || Auth::user()->role !== 'Admin') {
            return redirect()->route('customer.menu')->with('error', 'Access denied.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category' => 'required|string',
            'status' => 'required|string|in:In Stock,Low Stock,Out of Stock',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        // Generate item code
        $itemCode = 'MI' . str_pad(MenuItem::count() + 1, 4, '0', STR_PAD_LEFT);
        
        // Handle image uploads
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('menu_items', 'public');
                $images[] = $path;
            }
        }
        
        // Limit to 3 images
        $images = array_slice($images, 0, 3);
        
        // Set is_available based on status
        $isAvailable = $request->status != 'Out of Stock';
        
        // Set original quantity to the initial quantity
        $originalQuantity = $request->quantity;
        
        MenuItem::create([
            'item_code' => $itemCode,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'original_quantity' => $originalQuantity,
            'category' => $request->category,
            'status' => $request->status,
            'is_available' => $isAvailable,
            'images' => $images
        ]);
        
        return redirect()->route('customer.menu')->with('success', 'Menu item added successfully!');
    }
    
    // The rest of the methods (edit, update, show, destroy) remain the same
    // as they are for admin management
    public function edit($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'Admin') {
            return redirect()->route('customer.menu')->with('error', 'Access denied.');
        }
        
        $menuItem = MenuItem::findOrFail($id);
        return view('menu.edit', compact('menuItem'));
    }
    
    public function update(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'Admin') {
            return redirect()->route('customer.menu')->with('error', 'Access denied.');
        }
        
        $menuItem = MenuItem::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'original_quantity' => 'required|integer|min:0',
            'category' => 'required|string',
            'status' => 'required|string|in:In Stock,Low Stock,Out of Stock',
            'new_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        // Get current images
        $currentImages = $request->existing_images ?? [];
        $newImages = $currentImages;
        
        // Add new uploaded images
        if ($request->hasFile('new_images')) {
            foreach ($request->file('new_images') as $image) {
                $path = $image->store('menu_items', 'public');
                $newImages[] = $path;
            }
        }
        
        // Limit to 3 images
        $newImages = array_slice($newImages, 0, 3);
        
        // Set is_available based on status
        $isAvailable = $request->status != 'Out of Stock';
        
        // IMPORTANT: Use the submitted original_quantity from the form
        $originalQuantity = $request->original_quantity;
        
        // Update the menu item
        $menuItem->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'original_quantity' => $originalQuantity,
            'category' => $request->category,
            'status' => $request->status,
            'is_available' => $isAvailable,
            'images' => $newImages
        ]);
        
        return redirect()->route('menu.index')->with('success', 'Menu item updated successfully!');
    }
    
    public function show($id)
    {
        $menuItem = MenuItem::findOrFail($id);
        return view('menu.show', compact('menuItem'));
    }
    
    public function destroy($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'Admin') {
            return redirect()->route('customer.menu')->with('error', 'Access denied.');
        }
        
        $menuItem = MenuItem::findOrFail($id);
        
        // Delete associated images from storage
        if ($menuItem->images) {
            $images = is_array($menuItem->images) ? $menuItem->images : json_decode($menuItem->images, true);
            foreach ($images as $image) {
                Storage::disk('public')->delete($image);
            }
        }
        
        $menuItem->delete();
        
        return redirect()->route('menu.destroy')->with('success', 'Menu item deleted successfully!');
    }
}