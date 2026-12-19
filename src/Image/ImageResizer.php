<?php

namespace App\Threads\Image;

class ImageResizer
{
    public function resize(string $imagePath): void
    {
        [$width, $height] = getimagesize($imagePath);

        $ratio = $height / $width;

        $newWidth = 200;
        $newHeight = (int) round($newWidth * $ratio);

        $source = imagecreatefromjpeg($imagePath);
        $destinationImage = imagecreatetruecolor($newWidth, $newHeight);

        imagecopyresized($destinationImage, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        imagejpeg($destinationImage, dirname(__DIR__, 2) . '/storage/resized/' . basename($imagePath));
    }
}