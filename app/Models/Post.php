<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    // See rida ütleb Laravelile, mis välju me lubame vormi kaudu täita
    protected $fillable = ['title', 'body', 'image'];
}