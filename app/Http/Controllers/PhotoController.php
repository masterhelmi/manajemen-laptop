<?php

namespace App\Http\Controllers;

use App\Models\ProductPhoto;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function download(ProductPhoto $photo)
    {
        if (!Storage::disk('public')->exists($photo->photo_path)) {
            abort(404);
        }

        $product = $photo->product;
        $extension = pathinfo($photo->photo_path, PATHINFO_EXTENSION);
        $filename = $product->brand . '_' . $product->model . '_' . ($photo->position + 1) . '.' . $extension;

        return Storage::disk('public')->download($photo->photo_path, $filename);
    }
}
