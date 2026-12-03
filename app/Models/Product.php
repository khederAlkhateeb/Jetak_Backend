<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


#[Fillable(['category_id', 'name', 'price', 'stock_quantity', 'image'])]


class Product extends Model
{
    use HasFactory;

    public function category()
    {
        return $this->belongsTo(Category::class);
    }


    protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            if (blank($this->image)) {
                return null;
            }

            // Backward compatibility: old rows that still hold a plain URL.
            if (Str::startsWith($this->image, ['http://', 'https://'])) {
                return $this->image;
            }

            return Storage::disk('public')->url($this->image);
        });
    }
}
