<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Media;

class MediaController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('media.upload');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,jpg,mp4,mov',
            'title' => 'required|string|max:255',
        ]);

        $path = $request->file('file')->store('media', 'public');

        Media::create([
            'title' => $request->title,
            'path' => $path,
            'type' => $request->file('file')->getClientMimeType(),
        ]);

        return redirect()->back()->with('success', 'Media uploaded successfully!');
    }

    // You can uncomment and implement these methods as needed:
    /*
    public function index()
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
    */
}
