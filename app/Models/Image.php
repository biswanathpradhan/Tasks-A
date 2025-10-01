<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Image extends Model
{
    protected $fillable = [
        'upload_id',
        'product_id',
        'variant',
        'file_path',
        'file_name',
        'width',
        'height',
        'file_size',
        'is_primary',
        'sort_order'
    ];

    protected $casts = [
        'is_primary' => 'boolean'
    ];

    public function upload(): BelongsTo
    {
        return $this->belongsTo(Upload::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getUrlAttribute(): string
    {
        // Files are stored in storage/app/private/uploads but DB has uploads/
        // Remove the 'uploads/images/' prefix from the stored path
        $path = ltrim($this->file_path, 'uploads/images/');
        return route('image.serve', ['path' => $path]);
    }
}
