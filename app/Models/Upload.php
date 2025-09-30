<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Upload extends Model
{
    protected $fillable = [
        'upload_id',
        'original_filename',
        'mime_type',
        'file_size',
        'checksum',
        'total_chunks',
        'uploaded_chunks',
        'chunk_checksums',
        'status',
        'error_message',
        'completed_at'
    ];

    protected $casts = [
        'chunk_checksums' => 'array',
        'completed_at' => 'datetime'
    ];

    public function images(): HasMany
    {
        return $this->hasMany(Image::class);
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isUploading(): bool
    {
        return $this->status === 'uploading';
    }

    public function hasFailed(): bool
    {
        return $this->status === 'failed';
    }
}
