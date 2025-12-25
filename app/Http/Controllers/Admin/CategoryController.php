<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Display all categories in tree structure
     */
    public function index()
    {
        $categories = Category::with(['children' => function($query) {
            $query->with('children');
        }])->rootCategories()->get();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show create form
     */
    public function create(Request $request)
    {
        $parentId = $request->get('parent_id');
        $parentCategory = null;

        if ($parentId) {
            $parentCategory = Category::findOrFail($parentId);
        }

        $categories = Category::getAllWithIndentation();

        return view('admin.categories.create', compact('categories', 'parentCategory'));
    }

    /**
     * Store new category
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'description' => 'nullable|string|max:1000',
            'parent_id' => 'nullable|exists:categories,id',
            'icon' => 'nullable|string|max:100',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        Category::create($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Category created successfully!');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        
        // Get all categories except this one and its descendants (to prevent circular reference)
        $categories = Category::getAllWithIndentation($category->id);

        return view('admin.categories.edit', compact('category', 'categories'));
    }

    /**
     * Update category
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug,' . $id,
            'description' => 'nullable|string|max:1000',
            'parent_id' => 'nullable|exists:categories,id',
            'icon' => 'nullable|string|max:100',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
        ]);

        // Prevent setting self as parent
        if ($validated['parent_id'] == $id) {
            return back()->withErrors(['parent_id' => 'A category cannot be its own parent.']);
        }

        // Prevent circular reference
        if ($validated['parent_id']) {
            $parentCategory = Category::find($validated['parent_id']);
            if ($parentCategory->hasParent($category)) {
                return back()->withErrors(['parent_id' => 'Cannot set a descendant as parent.']);
            }
        }

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $category->update($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Category updated successfully!');
    }

    /**
     * Delete category
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        // Check if category has documents
        if ($category->documents()->exists()) {
            return back()->with('error', 'Cannot delete category with associated documents.');
        }

        // Check if category has children
        if ($category->hasChildren()) {
            return back()->with('error', 'Cannot delete category with subcategories. Delete subcategories first.');
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Category deleted successfully!');
    }

    /**
     * Update sort order (for drag-and-drop)
     */
    public function updateOrder(Request $request)
    {
        $validated = $request->validate([
            'categories' => 'required|array',
            'categories.*.id' => 'required|exists:categories,id',
            'categories.*.sort_order' => 'required|integer|min:0',
            'categories.*.parent_id' => 'nullable|exists:categories,id',
        ]);

        foreach ($validated['categories'] as $categoryData) {
            Category::where('id', $categoryData['id'])->update([
                'sort_order' => $categoryData['sort_order'],
                'parent_id' => $categoryData['parent_id'] ?? null,
            ]);
        }

        return response()->json(['message' => 'Order updated successfully']);
    }

    /**
     * Toggle active status
     */
    public function toggleActive($id)
    {
        $category = Category::findOrFail($id);
        $category->update(['is_active' => !$category->is_active]);

        return back()->with('status', 'Category status updated!');
    }
}
