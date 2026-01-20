<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Category;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class MenuItemController extends Controller
{
    /**
     * Display the Dashboard listing of the Menu Items (the primary management page).
     */
    public function index(Request $request)
    {
        // Build query with search and filter
        $query = MenuItem::with('category');

        // Search by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Get filtered menu items
        $menuItems = $query->get();

        // Get all Categories for the dropdown in the Add/Edit forms
        $categories = Category::all();

        // Required Feature 2A: Three Statistics Cards (First two dynamic)
        $totalItems = MenuItem::count();
        $totalCategories = Category::count();
        // A simple static/derived metric for the third card
        $averagePrice = MenuItem::avg('price');

        return view('dashboard', compact(
            'menuItems',
            'categories',
            'totalItems',
            'totalCategories',
            'averagePrice'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Required: Form validation
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
            // category_id is optional due to the nullable foreign key requirement
            'category_id' => 'nullable|exists:categories,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB max, allow common formats
        ]);

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('menu_photos', 'public');
            $validatedData['photo'] = $photoPath;
        }

        MenuItem::create($validatedData);

        // Required: Success message
        return redirect()->route('dashboard')->with('success', 'Menu Item added successfully!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MenuItem $menuItem)
    {
        // Required: Form validation
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
            'category_id' => 'nullable|exists:categories,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB max
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($menuItem->photo && \Storage::disk('public')->exists($menuItem->photo)) {
                \Storage::disk('public')->delete($menuItem->photo);
            }
            $photoPath = $request->file('photo')->store('menu_photos', 'public');
            $validatedData['photo'] = $photoPath;
        }

        $menuItem->update($validatedData);

        // Required: Success message
        return redirect()->route('dashboard')->with('success', 'Menu Item updated successfully!');
    }

    /**
     * Remove the specified resource from storage (soft delete).
     */
    public function destroy(MenuItem $menuItem)
    {
        $menuItem->delete();

        // Required: Success message
        return redirect()->route('dashboard')->with('success', 'Menu Item moved to trash successfully.');
    }

    /**
     * Display trashed menu items.
     */
    public function trash()
    {
        $trashedItems = MenuItem::onlyTrashed()->with('category')->get();

        return view('trash', compact('trashedItems'));
    }

    /**
     * Restore the specified trashed resource.
     */
    public function restore($id)
    {
        $menuItem = MenuItem::withTrashed()->findOrFail($id);
        $menuItem->restore();

        return redirect()->route('menu-items.trash')->with('success', 'Menu Item restored successfully.');
    }

    /**
     * Permanently delete the specified resource.
     */
    public function forceDelete($id)
    {
        $menuItem = MenuItem::withTrashed()->findOrFail($id);

        // Delete photo if exists
        if ($menuItem->photo && \Storage::disk('public')->exists($menuItem->photo)) {
            \Storage::disk('public')->delete($menuItem->photo);
        }

        $menuItem->forceDelete();

        return redirect()->route('menu-items.trash')->with('success', 'Menu Item permanently deleted.');
    }

    /**
     * Export menu items to CSV.
     */
    public function export()
    {
        $menuItems = MenuItem::with('category')->get();

        $filename = 'menu_items_' . now()->format('Y-m-d_H-i-s') . '.csv';

        return response()->stream(function () use ($menuItems) {
            $handle = fopen('php://output', 'w');

            // Write headers
            fputcsv($handle, ['ID', 'Name', 'Price', 'Category', 'Description']);

            // Write data
            foreach ($menuItems as $item) {
                fputcsv($handle, [
                    $item->id,
                    $item->name,
                    $item->price,
                    $item->category->name ?? 'N/A',
                    $item->description ?? 'N/A',
                ]);
            }

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Export menu items to PDF.
     */
    public function exportPdf()
    {
        $menuItems = MenuItem::with('category')->get();

        $filename = 'menu_items_' . now()->format('Y-m-d_H-i-s') . '.pdf';

        $pdf = Pdf::loadView('menu-items-pdf', compact('menuItems'));

        return $pdf->download($filename);
    }
}
