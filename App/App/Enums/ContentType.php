<?php

namespace App\Enums;

enum ContentType: string
{
    case TEXT = 'text';
    case READING = 'reading';
    case LINK = 'link';
    case VIDEO = 'video';
    case FILE = 'file';
}
