<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Category;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Display all documents
     */
    public function index(Request $request)
    {
        $query = Document::with(['user.profile', 'categories']);

        // Filter by approval status
        if ($request->filled('status')) {
            if ($request->status === 'pending') {
                $query->pending();
            } elseif ($request->status === 'approved') {
                $query->approved();
            }
        }

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        $documents = $query->latest()->paginate(20);

        return view('admin.documents.index', compact('documents'));
    }

    /**
     * Show single document
     */
    public function show($id)
    {
        $document = Document::with(['user.profile', 'categories'])->findOrFail($id);
        return view('admin.documents.show', compact('document'));
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $document = Document::with('categories')->findOrFail($id);
        $categories = Category::active()->rootCategories()->with('children')->get();
        $fileTypes = ['article', 'book', 'poster', 'presentation', 'video', 'other'];

        return view('admin.documents.edit', compact('document', 'categories', 'fileTypes'));
    }

    /**
     * Update document
     */
    public function update(Request $request, $id)
    {
        $document = Document::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'file_type' => 'required|in:article,book,poster,presentation,video,other',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:categories,id',
            'is_public' => 'boolean',
            'is_approved' => 'boolean',
        ]);

        $document->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'file_type' => $validated['file_type'],
            'is_public' => $request->boolean('is_public', true),
            'is_approved' => $request->boolean('is_approved', true),
        ]);

        $document->categories()->sync($validated['categories']);

        return redirect()
            ->route('admin.documents.index')
            ->with('status', 'Document updated successfully!');
    }

    /**
     * Delete document
     */
    public function destroy($id)
    {
        $document = Document::findOrFail($id);
        $document->delete();

        return redirect()
            ->route('admin.documents.index')
            ->with('status', 'Document deleted successfully!');
    }

    /**
     * Approve document
     */
    public function approve($id)
    {
        $document = Document::findOrFail($id);
        $document->update(['is_approved' => true]);

        return back()->with('status', 'Document approved successfully!');
    }

    /**
     * Reject document
     */
    public function reject($id)
    {
        $document = Document::findOrFail($id);
        $document->update(['is_approved' => false]);

        return back()->with('status', 'Document rejected!');
    }

    /**
     * Bulk delete
     */
    public function bulkDelete(Request $request)
    {
        $validated = $request->validate([
            'document_ids' => 'required|array',
            'document_ids.*' => 'exists:documents,id',
        ]);

        Document::whereIn('id', $validated['document_ids'])->delete();

        return back()->with('status', 'Documents deleted successfully!');
    }

    /**
     * Bulk approve
     */
    public function bulkApprove(Request $request)
    {
        $validated = $request->validate([
            'document_ids' => 'required|array',
            'document_ids.*' => 'exists:documents,id',
        ]);

        Document::whereIn('id', $validated['document_ids'])
            ->update(['is_approved' => true]);

        return back()->with('status', 'Documents approved successfully!');
    }
}
