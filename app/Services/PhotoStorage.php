<?php

namespace App\Services;

use App\Models\Photo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PhotoStorage
{
    public function store(UploadedFile $file): string
    {
        return basename($file->store(Photo::DIRECTORY, 'public'));
    }

    public function delete(?string $filename): void
    {
        if ($filename) {
            Storage::disk('public')->delete(Photo::DIRECTORY.'/'.$filename);
        }
    }
}
