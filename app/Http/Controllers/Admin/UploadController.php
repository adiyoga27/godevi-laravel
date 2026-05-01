<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UploadController extends Controller
{
    public function uploadImage(Request $request)
    {
        $request->validate(['image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120']);

        $file = $request->file('image');
        $filename = 'editor/' . Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path = storage_path('app/public/' . $filename);

        $dir = dirname($path);
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        $file->move(dirname($path), basename($path));

        return response()->json(asset('storage/' . $filename));
    }
}
