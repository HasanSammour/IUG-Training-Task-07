<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the user dashboard.
     */
    public function index()
    {
        // Get current user
        $user = auth()->user();
        
        // User's products statistics
        $userProducts = $user->products()->with(['category', 'suppliers'])->get();
        $totalProducts = $userProducts->count();
        
        // Calculate statistics
        $stats = [
            'total_products' => $totalProducts,
            'total_value' => $userProducts->sum('price'),
            'avg_price' => $totalProducts > 0 ? $userProducts->avg('price') : 0,
            'suppliers_count' => $userProducts->sum(function($product) {
                return $product->suppliers->count();
            }),
            'categories_count' => $userProducts->unique('category_id')->count(),
        ];
        
        // Most expensive product
        $mostExpensive = $userProducts->sortByDesc('price')->first();
        
        // Recent products (last 5)
        $recentProducts = $user->products()
            ->with('category')
            ->latest()
            ->take(5)
            ->get();
            
        // Category distribution
        $categoryDistribution = Category::withCount(['products' => function($query) use ($user) {
                $query->where('user_id', $user->id);
            }])
            ->having('products_count', '>', 0)
            ->orderBy('products_count', 'desc')
            ->get();
        
        // Supplier statistics
        $supplierStats = Supplier::withCount(['products' => function($query) use ($user) {
                $query->where('user_id', $user->id);
            }])
            ->having('products_count', '>', 0)
            ->orderBy('products_count', 'desc')
            ->take(5)
            ->get();
        
        // Get suppliers for current user only
        $userSuppliers = Supplier::withCount([
            // Count 1: 
            // All products from this supplier in the entire system
            // Alias will be 'products_count' (Laravel default)
            'products',
            
            // Count 2: 
            // Only products belonging to current user
            // We use 'as my_products_count' to give it a custom alias
            // This separates user's products from system-wide products
            'products as my_products_count' => function($query) use ($user) {
                $query->where('user_id', $user->id);  // Filter by current user
            }
        ])
        // Eager load products relationship WITH current user filter
        // This loads actual product models, not just counts
        ->with(['products' => function($query) use ($user) {
            $query->where('user_id', $user->id)  // Filter by current user
                  ->with('category');            // Also load category relationship
        }])
        // WHERE HAS clause: Only include suppliers that have at least one product
        // belonging to the current user (excludes suppliers with no user products)
        ->whereHas('products', function($query) use ($user) {
            $query->where('user_id', $user->id);  // Must have user's products
        })
        // ORDER BY: Show suppliers with most user products first, then alphabetically
        ->orderBy('my_products_count', 'desc')  // Highest count first
        ->orderBy('name')                       // Then by supplier name A-Z
        ->get()
        // Process each supplier after retrieving
        ->each(function ($supplier) {
            // Create a custom attribute for easy access in blade
            // This gives us: $supplier->myProducts (filtered products for modal)
            // Instead of: $supplier->products (which is already filtered but for clarity)
            $supplier->myProducts = $supplier->products;
        });
        
        return view('dashboard', compact(
            'user', 
            'stats', 
            'mostExpensive',
            'recentProducts',
            'categoryDistribution',
            'supplierStats',
            'userSuppliers'
        ));
    }
}