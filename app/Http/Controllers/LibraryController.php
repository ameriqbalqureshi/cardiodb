<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LibraryController extends Controller
{
    /**
     * Display library index with all documents
     */
    public function index(Request $request)
    {
        $query = Document::with(['user.profile', 'categories'])
            ->published();

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        // Filter by category
        if ($request->filled('category')) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->whereHas('categories', function ($q) use ($category) {
                    $q->where('categories.id', $category->id);
                });
            }
        }

        // Sorting
        $sort = $request->get('sort', 'recent');
        switch ($sort) {
            case 'popular':
                $query->orderBy('download_count', 'desc');
                break;
            case 'title':
                $query->orderBy('title', 'asc');
                break;
            case 'recent':
            default:
                $query->orderBy('published_at', 'desc');
                break;
        }

        $documents = $query->paginate(12);
        $categories = Category::active()->rootCategories()->with('children')->get();
        $fileTypes = ['article', 'book', 'poster', 'presentation', 'video', 'other'];

        return view('library.index', compact('documents', 'categories', 'fileTypes'));
    }

    /**
     * Display a single document
     */
    public function show($slug)
    {
        $document = Document::with(['user.profile', 'categories'])
            ->where('slug', $slug)
            ->published()
            ->firstOrFail();

        // Get related documents (same categories)
        $relatedDocuments = Document::published()
            ->where('id', '!=', $document->id)
            ->whereHas('categories', function ($query) use ($document) {
                $query->whereIn('categories.id', $document->categories->pluck('id'));
            })
            ->limit(6)
            ->get();

        return view('library.show', compact('document', 'relatedDocuments'));
    }

    /**
     * Download a document
     */
    public function download($id)
    {
        $document = Document::published()->findOrFail($id);

        // Increment download count
        $document->incrementDownloads();

        // Check if file exists
        if (!Storage::disk('library')->exists($document->file_path)) {
            abort(404, 'File not found');
        }

        return Storage::disk('library')->download(
            $document->file_path,
            $document->file_name
        );
    }

    /**
     * Serve document thumbnail
     */
    public function thumbnail($id)
    {
        $document = Document::findOrFail($id);

        if (!$document->thumbnail_path || !Storage::disk('library')->exists($document->thumbnail_path)) {
            abort(404, 'Thumbnail not found');
        }

        return response()->file(Storage::disk('library')->path($document->thumbnail_path));
    }

    /**
     * Browse by category
     */
    public function category($slug)
    {
        $category = Category::where('slug', $slug)
            ->active()
            ->with(['children', 'parent'])
            ->firstOrFail();

        // Get documents from this category and all subcategories
        $documentIds = $category->getAllDocuments()->pluck('id');
        
        $documents = Document::published()
            ->whereIn('id', $documentIds)
            ->with(['user.profile', 'categories'])
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        return view('library.category', compact('category', 'documents'));
    }
}
