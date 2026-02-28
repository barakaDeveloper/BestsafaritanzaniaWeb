<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Auth;

class MediaAdminController extends Controller
{
    public function index()
    {
        $media = Media::paginate(20);
        return view('admin.media.index', compact('media'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,jpg,gif,mp4,webm|max:20480',
            'alt_text' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $file = $request->file('file');
        $mimeType = $file->getMimeType();
        
        // Determine file type
        if (strpos($mimeType, 'image') !== false) {
            $fileType = 'image';
            $path = $file->store('media/images', 'public');
        } elseif (strpos($mimeType, 'video') !== false) {
            $fileType = 'video';
            $path = $file->store('media/videos', 'public');
        } else {
            $fileType = 'document';
            $path = $file->store('media/documents', 'public');
        }

        Media::create([
            'user_id' => Auth::id(),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $fileType,
            'mime_type' => $mimeType,
            'file_size' => $file->getSize(),
            'alt_text' => $request->input('alt_text'),
            'description' => $request->input('description'),
        ]);

        return back()->with('success', 'Media uploaded successfully!');
    }

    public function destroy(Media $media)
    {
        $media->delete();
        return back()->with('success', 'Media deleted successfully!');
    }
}
