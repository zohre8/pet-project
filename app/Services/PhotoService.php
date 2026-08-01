<?php

namespace App\Services;
use App\Models\Photo;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;


class PhotoService
{
     public static function upload($model, $file, $path, $relation = 'photo')
     {
        $result = file_store($file, $path);

        $photo = new Photo();
        $photo->type = $relation;
        $photo->path = $result['path'];
        $photo->thumbnail = $result['thumbnail'];

        $model->{$relation}()->save($photo);

        return $photo;
     }

    public static function replace($model, $file, $path, $relation = 'photo')
    {
        if ($model->{$relation}) {

            if (is_file(public_path($model->{$relation}->path))) {
                File::delete(public_path($model->{$relation}->path));
            }

            if (
                $model->{$relation}->thumbnail &&
                is_file(public_path($model->{$relation}->thumbnail))
            ) {
                File::delete(public_path($model->{$relation}->thumbnail));
            }

            delete_directory(public_path($model->{$relation}->path));

            $model->{$relation}->delete();
        }

        return self::upload($model, $file, $path, $relation);
    }


    public static function uploadGallery($model, $files, $path)
    {
        $photos = [];

        foreach ($files as $file) {

            $result = file_store($file, $path);

            $photo = new Photo();
            $photo->type = 'gallery';
            $photo->path = $result['path'];
            $photo->thumbnail = $result['thumbnail'];

            $model->gallery()->save($photo);

            $photos[] = $photo;
        }

        return $photos;
    }


}
