<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;

class MyDocumentsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display user's documents
     */
    public function index()
    {
        $documents = Auth::user()
            ->documents()
            ->with('categories')
            ->latest()
            ->paginate(12);

        return view('my-library.index', compact('documents'));
    }

    /**
     * Show upload form
     */
    public function create()
    {
        // Check subscription limits
        if (!$this->canUploadDocument()) {
            return redirect()
                ->route('my-library.index')
                ->with('error', 'You have reached your document upload limit. Please upgrade your subscription.');
        }

        $categories = Category::active()
            ->rootCategories()
            ->with('children')
            ->get();

        $fileTypes = ['article', 'book', 'poster', 'presentation', 'video', 'other'];

        return view('my-library.create', compact('categories', 'fileTypes'));
    }

    /**
     * Store a new document
     */
    public function store(Request $request)
    {
        // Check subscription limits
        if (!$this->canUploadDocument()) {
            return back()->with('error', 'You have reached your document upload limit.');
        }

        $maxSizeMB = $this->getMaxDocumentSize();
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'file' => "required|file|max:" . ($maxSizeMB * 1024), // Convert MB to KB
            'file_type' => 'required|in:article,book,poster,presentation,video,other',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:categories,id',
            'is_public' => 'boolean',
        ]);

        // Validate file type
        $allowedMimeTypes = $this->getAllowedMimeTypes();
        $file = $request->file('file');
        
        if (!in_array($file->getMimeType(), $allowedMimeTypes)) {
            return back()->with('error', 'File type not allowed.');
        }

        // Store file
        $year = date('Y');
        $month = date('m');
        $userId = Auth::id();
        $path = "library/{$year}/{$month}/{$userId}";
        
        $fileName = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) 
                    . '.' . $file->getClientOriginalExtension();
        
        $filePath = $file->storeAs($path, $fileName, 'library');

        // Create document
        try {
            $document = Document::create([
                'user_id' => Auth::id(),
                'title' => $validated['title'],
                'description' => $validated['description'],
                'file_path' => $filePath,
                'file_name' => $file->getClientOriginalName(),
                'file_type' => $validated['file_type'],
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'is_public' => $request->boolean('is_public', true),
                'is_approved' => true, // Auto-approve, or set to false for moderation
            ]);
        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            // Delete the uploaded file if document creation fails
            Storage::disk('library')->delete($filePath);
            
            return back()
                ->withInput()
                ->with('error', 'A document with this title already exists. Please use a different title.');
        } catch (\Exception $e) {
            // Delete the uploaded file if document creation fails
            Storage::disk('library')->delete($filePath);
            
            \Log::error('Document creation failed: ' . $e->getMessage());
            
            return back()
                ->withInput()
                ->with('error', 'Failed to create document: ' . $e->getMessage());
        }

        // Attach categories
        $document->categories()->attach($validated['categories']);

        // Generate thumbnail asynchronously (if possible)
        $this->generateThumbnail($document);

        return redirect()
            ->route('my-library.index')
            ->with('status', 'Document uploaded successfully!');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $document = Auth::user()->documents()->findOrFail($id);
        
        $categories = Category::active()
            ->rootCategories()
            ->with('children')
            ->get();

        $fileTypes = ['article', 'book', 'poster', 'presentation', 'video', 'other'];

        return view('my-library.edit', compact('document', 'categories', 'fileTypes'));
    }

    /**
     * Update document
     */
    public function update(Request $request, $id)
    {
        $document = Auth::user()->documents()->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'file_type' => 'required|in:article,book,poster,presentation,video,other',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:categories,id',
            'is_public' => 'boolean',
        ]);

        $document->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'file_type' => $validated['file_type'],
            'is_public' => $request->boolean('is_public', true),
        ]);

        // Sync categories
        $document->categories()->sync($validated['categories']);

        return redirect()
            ->route('my-library.index')
            ->with('status', 'Document updated successfully!');
    }

    /**
     * Delete document
     */
    public function destroy($id)
    {
        $document = Auth::user()->documents()->findOrFail($id);
        $document->delete();

        return redirect()
            ->route('my-library.index')
            ->with('status', 'Document deleted successfully!');
    }

    /**
     * Check if user can upload more documents
     */
    private function canUploadDocument()
    {
        // For now, implement basic limits
        // This should be enhanced with subscription plan limits
        $userDocumentCount = Auth::user()->documents()->count();
        
        // Default limits (can be moved to subscription plans)
        $maxDocuments = 50; // Free tier: 5, Premium: 50, Professional: unlimited
        
        return $userDocumentCount < $maxDocuments;
    }

    /**
     * Get max document size based on subscription
     */
    private function getMaxDocumentSize()
    {
        // Default limits (should come from subscription plan)
        return 50; // MB
    }

    /**
     * Get allowed MIME types
     */
    private function getAllowedMimeTypes()
    {
        return [
            // PDFs
            'application/pdf',
            
            // Documents
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            
            // Images
            'image/jpeg',
            'image/jpg',
            'image/png',
            'image/gif',
            'image/webp',
            
            // Videos
            'video/mp4',
            'video/mpeg',
            'video/quicktime',
            'video/x-msvideo',
            
            // Archives
            'application/zip',
            'application/x-rar-compressed',
        ];
    }

    /**
     * Generate thumbnail for document
     */
    private function generateThumbnail($document)
    {
        try {
            \Log::info('Attempting thumbnail generation for document ' . $document->id . ' (type: ' . $document->mime_type . ')');
            
            if ($document->isPdf()) {
                $this->generatePdfThumbnail($document);
            } elseif ($document->isImage()) {
                $this->generateImageThumbnail($document);
            } else {
                \Log::info('Document type not supported for thumbnail generation: ' . $document->mime_type);
            }
        } catch (\Exception $e) {
            // Log error but don't fail the upload
            \Log::warning('Thumbnail generation failed for document ' . $document->id . ': ' . $e->getMessage());
            \Log::debug('Stack trace: ' . $e->getTraceAsString());
        }
    }

    /**
     * Generate PDF thumbnail (requires spatie/pdf-to-image and Imagick or Ghostscript)
     */
    private function generatePdfThumbnail($document)
    {
        // Check if package is available
        if (!class_exists('\Spatie\PdfToImage\Pdf')) {
            \Log::info('Spatie PDF to Image package not available');
            return;
        }

        // Check if Imagick extension is loaded
        if (!extension_loaded('imagick')) {
            \Log::info('Imagick extension not loaded, skipping PDF thumbnail generation');
            return;
        }

        try {
            $thumbnailPath = 'thumbnails/' . date('Y/m') . '/' . $document->id . '.jpg';
            $fullThumbnailPath = Storage::disk('library')->path($thumbnailPath);
            
            // Ensure directory exists
            Storage::disk('library')->makeDirectory(dirname($thumbnailPath));

            // Generate thumbnail from first page
            $pdf = new \Spatie\PdfToImage\Pdf($document->getFullPath());
            $pdf->setPage(1)
                ->setOutputFormat('jpg')
                ->setResolution(150)
                ->saveImage($fullThumbnailPath);

            // Resize to standard thumbnail size using Intervention Image
            $manager = $this->getImageManager();
            $image = $manager->read($fullThumbnailPath);
            $image->cover(300, 400); // Crop and resize to exact dimensions
            $image->toJpeg(85)->save($fullThumbnailPath);

            $document->update(['thumbnail_path' => $thumbnailPath]);
            
            \Log::info('PDF thumbnail generated successfully for document ' . $document->id);
        } catch (\Exception $e) {
            \Log::error('PDF thumbnail generation error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Generate image thumbnail
     */
    private function generateImageThumbnail($document)
    {
        try {
            $thumbnailPath = 'thumbnails/' . date('Y/m') . '/' . $document->id . '.jpg';
            $fullThumbnailPath = Storage::disk('library')->path($thumbnailPath);
            
            // Ensure directory exists
            Storage::disk('library')->makeDirectory(dirname($thumbnailPath));

            // Create ImageManager with available driver
            $manager = $this->getImageManager();
            
            // Create thumbnail from image
            $image = $manager->read($document->getFullPath());
            $image->cover(300, 400); // Crop and resize to exact dimensions
            $image->toJpeg(85)->save($fullThumbnailPath);

            $document->update(['thumbnail_path' => $thumbnailPath]);
            
            \Log::info('Image thumbnail generated successfully for document ' . $document->id);
        } catch (\Exception $e) {
            \Log::error('Image thumbnail generation error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get appropriate ImageManager instance based on available drivers
     */
    private function getImageManager()
    {
        // Try Imagick first (better quality), fallback to GD
        if (extension_loaded('imagick')) {
            return new ImageManager(new ImagickDriver());
        } elseif (extension_loaded('gd')) {
            return new ImageManager(new GdDriver());
        }
        
        // If neither is available, throw exception
        throw new \Exception('Neither GD nor Imagick PHP extension is available. Please install one of them.');
    }
}
