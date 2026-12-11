<?php

namespace App\Enums;

enum PhotoStorageDriver: string
{
    case Cloudinary = 'cloudinary';
    case Local = 'local';
}
