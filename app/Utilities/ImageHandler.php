<?php

namespace App\Utilities;

use Intervention\Image\ImageManagerStatic as Image;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;

class ImageHandler
{
    protected $folder;
    protected $folderName;

    protected function resizeImage($image, ?int $width = null, ?int $height = null)
    {
        if ($width === null && $height === null) {
            return $image;
        }

        return $image->resize($width, $height, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });
    }

    protected function fitImage($image, int $width, int $height)
    {
        return $image->fit($width, $height, function ($constraint) {
            $constraint->upsize();
        });
    }

    public function __construct(string $folderName)
    {
        $this->folderName = $folderName;
        $this->folder = public_path('uploads/' . $folderName);
    }

    public function upload(UploadedFile $file, ?int $width = null, ?int $height = null, bool $fit = false): ?string
    {
        if (!$file->isValid()) {
            return null;
        }

        try {
            $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
            $path = 'uploads/' . $this->folderName . '/' . $filename;
            $fullPath = public_path($path);

            if (!is_dir($this->folder)) {
                mkdir($this->folder, 0755, true);
            }

            $image = Image::make($file->getRealPath());

            if ($fit && $width !== null && $height !== null) {
                $image = $this->fitImage($image, $width, $height);
            } else {
                $image = $this->resizeImage($image, $width, $height);
            }

            $image->save($fullPath);

            return $path;
        } catch (\Exception) {
            return null;
        }
    }

    public function delete(string $path): bool
    {
        $fullPath = public_path($path);
        return file_exists($fullPath) && unlink($fullPath);
    }
}
