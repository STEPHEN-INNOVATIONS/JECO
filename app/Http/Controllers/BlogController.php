<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function store(Request $request)
    {
        // Allow any file type
        $request->validate([
            'images.*' => 'required|file',
        ]);

        $uploadedFiles = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                // Generate unique file name
                $extension = $file->getClientOriginalExtension();
                $filename = Str::random(20) . '.' . $extension;

                // Save file to storage
                $file->storeAs('blogs', $filename, 'public');

                // Only store the file name in DB
                $uploadedFiles[] = $filename;
            }
        }

        $blog = Blog::create([
            'images' => $uploadedFiles, // JSON column
        ]);

        return response()->json([
            'message' => 'Files uploaded successfully!',
            'blog' => $blog
        ]);
    }
    public function getImages()
    {
        $blogs = Blog::all();
        $allImages = [];
    
        foreach ($blogs as $blog) {
            if (is_array($blog->images)) {
                foreach ($blog->images as $image) {
                    $allImages[] = [
                        'blog_id' => $blog->id,
                        'filename' => $image,
                        'url' => asset('storage/blogs/' . $image), // proper web URL
                    ];
                }
            }
        }
    
        return response()->json($allImages);
    }
    
    public function deleteImage(Request $request)
    {
        $blog = Blog::findOrFail($request->blog_id);
        $imageToDelete = $request->filename;
    
        $imagesArray = $blog->images; // copy to temporary array
    
        if (($key = array_search($imageToDelete, $imagesArray)) !== false) {
            unset($imagesArray[$key]); // remove image
            $blog->images = array_values($imagesArray); // reassign the modified array
            $blog->save();
    
            // Delete file from storage
            if (Storage::exists('public/blogs/' . $imageToDelete)) {
                Storage::delete('public/blogs/' . $imageToDelete);
            }
        }
    
        return response()->json(['message' => 'Image deleted']);
    }
    

 
    public function deleteSelectedImages(Request $request)
{
    foreach ($request->images as $img) {
        $blog = Blog::findOrFail($img['blog_id']);
        $imagesArray = $blog->images; // copy to temp array

        if (($key = array_search($img['filename'], $imagesArray)) !== false) {
            unset($imagesArray[$key]); // remove the image
            $blog->images = array_values($imagesArray); // reassign
            $blog->save();

            if (Storage::exists('public/blogs/' . $img['filename'])) {
                Storage::delete('public/blogs/' . $img['filename']);
            }
        }
    }

    return response()->json(['message' => 'Selected images deleted']);
}


    // Replace image
    public function replaceImage(Request $request)
    {
        $request->validate([
            'blog_id' => 'required|exists:blogs,id',
            'old_filename' => 'required|string',
            'new_image' => 'required|image|max:2048',
        ]);
    
        $blog = Blog::findOrFail($request->blog_id);
    
        // Get images as array
        $images = $blog->images ?? [];
    
        // Delete old image from array and storage
        if (($key = array_search($request->old_filename, $images)) !== false) {
            unset($images[$key]);
            if (Storage::exists('public/blogs/' . $request->old_filename)) {
                Storage::delete('public/blogs/' . $request->old_filename);
            }
        }
    
        // Store new image
        $newImage = $request->file('new_image')->store('public/blogs');
        $newImageName = basename($newImage);
    
        // Add to images array
        $images[] = $newImageName;
    
        // Assign back to blog
        $blog->images = array_values($images);
        $blog->save();
    
        return response()->json([
            'message' => 'Image replaced successfully',
            'new_url' => asset('storage/blogs/' . $newImageName),
            'new_filename' => $newImageName
        ]);
    }
    

}
