<?php

namespace App\Http\Controllers;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\URL;


abstract class Controller
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function saveImage($image, $path = 'public')
    {
        if(!$image)
        {
            return null;
        }

        $filename = time().'.png';

        // save image
        // \Storage::disk($path)->put($filename, file_get_contents($image));
        \Storage::disk($path)->put($filename, base64_decode($image));

        // return the path

        return URL::to('/').'/storage/'.$path.'/'.$filename;
    }
}

//     protected function saveBase64Image($image, $folder)
// {
//     if (!$image) {
//         return null;
//     }

//     // Check and extract base64 data
//     preg_match("/^data:image\/(.*?);base64,(.*)$/", $image, $matches);

//     if (count($matches) !== 3) {
//         return null; // Invalid base64 string
//     }

//     $extension = $matches[1];
//     $base64Data = base64_decode($matches[2]);

//     $filename = uniqid() . '.' . $extension;
//     $folderPath = public_path($folder);

//     if (!file_exists($folderPath)) {
//         mkdir($folderPath, 0755, true);
//     }

//     file_put_contents($folderPath . '/' . $filename, $base64Data);

//     // Return relative path or filename
//     return $filename;
// }



// use Illuminate\Support\Facades\Storage;