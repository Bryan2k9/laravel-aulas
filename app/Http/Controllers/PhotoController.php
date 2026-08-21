<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photo;
use App\Models\User;

class PhotoController extends Controller
{
    public function index()
    {
        $photos = Photo::with('user')->latest()->paginate(9);
        return view('dashboard', compact('photos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
        ]);

        $path = null;

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos', 'public');
        }

        auth()->user()->photos()->create([
            'title' => $request->title,
            'image_path' => $path,
        ]);

        return redirect()->back()->with('success', 'Photo uploaded successfully.');
    }
}
