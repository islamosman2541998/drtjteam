<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Upload;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    /** Editor (TinyMCE) and drag-and-drop uploads. Returns {location} as TinyMCE expects. */
    public function upload(Request $request)
    {
        $request->validate(['file' => 'required|'.Upload::FILE_RULE]);
        $path = Upload::store($request->file('file'));

        return response()->json(['location' => asset($path), 'path' => $path]);
    }

    /** Slug preview while typing a title. */
    public function slug(Request $request)
    {
        return response()->json(['slug' => Upload::slug($request->input('text'))]);
    }
}
