<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photo;
use Illuminate\Support\Facades\Storage;

class PhotosController extends Controller
{
    // ! Este controller se hizo para hacer codigo fuera de RealEstateController
    public function index()
    {
        $photos = Photo::all();
        return response()->json($photos);
    }
    public function newImage(Request $request)
    {
        // $request->validate([
        //     'photo' => 'required|string',
        // ]);
        $image = $request->photo;
        $extension = $this->getB64Type($image);
        if ($extension === 'unknown') {
            return response()->json(['error' => 'Formato de imagen no válido'], 400);
        }
        $image = preg_replace('/^data:image\/\w+;base64,/', '', $image);
        $file = base64_decode($image);
        if ($file === false) {
            return response()->json(['error' => 'La imagen no pudo ser decodificada'], 400);
        }
        $filename = 'photo-' . time() . '.' . $extension;
        $filePath = Storage::disk('public')->put('photos/' . $filename, $file);
        $photo = new Photo();
        $photo->photo = $filename;
        $photo->real_estate_id = $request->real_estate_id;
        $photo->save();

        return response()->json([
            "photo" => $photo,
        ]);
    }

    private function getB64Type($image)
    {
        $types = [
            'data:image/png;base64' => 'png',
            'data:image/jpeg;base64' => 'jpg',
            'data:image/gif;base64' => 'gif',
        ];
        $image = trim($image);
        foreach ($types as $type => $extension) {
            if (str_starts_with($image, $type)) {
                return $extension;
            }
        }
        return 'unknown';
    }

    public function newImageUser(Request $request)
    {
        $oldPhoto = $request->oldPhoto;
        if ($oldPhoto) {
            Storage::disk('public')->delete('photos/' . $oldPhoto);
        }
        $image = $request->photo;
        $extension = $this->getB64Type($image);
        if ($extension === 'unknown') {
            return "unknown";
        }
        $image = preg_replace('/^data:image\/\w+;base64,/', '', $image);
        $file = base64_decode($image);
        if ($file === false) {
            return response()->json(['error' => 'La imagen no pudo ser decodificada'], 400);
        }
        $filename = 'photo-' . time() . '.' . $extension;
        $filePath = Storage::disk('public')->put('photos/' . $filename, $file);
        return $filename;
    }



    public function store(Request $request)
    {
        $request->validate([
            'real_estate_id' => 'required|exists:real_estate,id',
            'photo' => 'required|string',
        ]);

        $photo = Photo::create([
            'real_estate_id' => $request->real_estate_id,
            'photo' => $request->photo,
        ]);

        return response()->json($photo, 201);
    }

    public function show(Request $request)
    {
        $photos = Photo::where('real_estate_id', $request->input('real_estate_id'))->get();
        return $photos;
    }








    public function deleteSpecificPhoto(Request $request)
    {
        $photo = $request->input('photo');
        $photo = Photo::where('photo', $photo)->first();
        if (!$photo) {
            return ['status' => 'error', 'message' => $photo];
        }
        $photo->delete();
        return ['status' => 'successful'];
    }


    public function deleteAllPhotos(Request $request)
    {
        try {
            $real_estate_id = $request->input('real_estate_id');
            $photos = Photo::where('real_estate_id', $real_estate_id)->get();

            if (!$photos) {
                return ['status' => 'error'];
            }

            foreach ($photos as $photo) {
                $photo->delete();
            }

            return ['status' => 'successfull'];
        } catch (\Exception $e) {
            return ['status' => 'error'];
        }
    }
}
