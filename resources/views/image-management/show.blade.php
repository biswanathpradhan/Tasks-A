<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Image Details - {{ $image->file_name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .header p {
            opacity: 0.9;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #5a6fd8;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .content {
            padding: 2rem;
        }

        .image-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .image-preview {
            text-align: center;
        }

        .image-preview img {
            max-width: 100%;
            max-height: 500px;
            object-fit: contain;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .image-details {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid #dee2e6;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: #333;
        }

        .detail-value {
            color: #666;
        }

        .variant-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            background: #667eea;
            color: white;
            border-radius: 3px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .variant-badge.original {
            background: #28a745;
        }

        .variant-badge.256px {
            background: #ffc107;
            color: #333;
        }

        .variant-badge.512px {
            background: #fd7e14;
        }

        .variant-badge.1024px {
            background: #dc3545;
        }

        .variants-section {
            margin-top: 2rem;
        }

        .variants-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .variant-card {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .variant-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .variant-card img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 5px;
            margin-bottom: 0.5rem;
        }

        .variant-info {
            font-size: 0.8rem;
            color: #666;
        }

        .actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-top: 2rem;
        }

        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 5px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        @media (max-width: 768px) {
            .image-section {
                grid-template-columns: 1fr;
            }
            
            .variants-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }
            
            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>🖼️ Image Details</h1>
                <p>{{ $image->file_name }}</p>
            </div>
            <div>
                <a href="{{ route('image-management.index') }}" class="btn btn-secondary">← Back to Images</a>
            </div>
        </div>

        <div class="content">
            <div class="image-section">
                <div class="image-preview">
                    <img src="{{ $image->url }}" alt="{{ $image->file_name }}" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjMwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjhmOWZhIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkltYWdlIG5vdCBmb3VuZDwvdGV4dD48L3N2Zz4='">
                </div>
                
                <div class="image-details">
                    <h3>Image Information</h3>
                    <div class="detail-row">
                        <span class="detail-label">File Name:</span>
                        <span class="detail-value">{{ $image->file_name }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Variant:</span>
                        <span class="detail-value">
                            <span class="variant-badge {{ $image->variant }}">{{ $image->variant }}</span>
                        </span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">File Size:</span>
                        <span class="detail-value">{{ number_format($image->file_size / 1024, 2) }} KB</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Dimensions:</span>
                        <span class="detail-value">{{ $image->width }} × {{ $image->height }} pixels</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Aspect Ratio:</span>
                        <span class="detail-value">{{ round($image->width / $image->height, 2) }}</span>
                    </div>
                    @if($image->product)
                        <div class="detail-row">
                            <span class="detail-label">Product:</span>
                            <span class="detail-value">{{ $image->product->name }} ({{ $image->product->sku }})</span>
                        </div>
                    @endif
                    <div class="detail-row">
                        <span class="detail-label">Upload ID:</span>
                        <span class="detail-value">{{ $image->upload->upload_id }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Created:</span>
                        <span class="detail-value">{{ $image->created_at->format('M d, Y H:i:s') }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Updated:</span>
                        <span class="detail-value">{{ $image->updated_at->format('M d, Y H:i:s') }}</span>
                    </div>
                </div>
            </div>

            @if($allVariants->count() > 1)
                <div class="variants-section">
                    <h3>All Variants of This Upload</h3>
                    <div class="variants-grid">
                        @foreach($allVariants as $variant)
                            <div class="variant-card">
                                <img src="{{ $variant->url }}" alt="{{ $variant->file_name }}" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjEyMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaZWlnaHQ9IjEwMCUiIGZpbGw9IiNmOGY5ZmEiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEyIiBmaWxsPSIjOTk5IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+SW1hZ2Ugbm90IGZvdW5kPC90ZXh0Pjwvc3ZnPg=='">
                                <div class="variant-info">
                                    <div><strong>{{ $variant->variant }}</strong></div>
                                    <div>{{ $variant->width }}×{{ $variant->height }}</div>
                                    <div>{{ number_format($variant->file_size / 1024, 1) }} KB</div>
                                    @if($variant->id === $image->id)
                                        <div style="color: #28a745; font-weight: bold;">Current</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="actions">
                <a href="{{ route('image-management.download', $image) }}" class="btn btn-success">📥 Download Image</a>
                <button class="btn btn-danger" onclick="deleteImage({{ $image->id }})">🗑️ Delete Image</button>
                @if($allVariants->count() > 1)
                    <button class="btn btn-danger" onclick="deleteAllVariants({{ $image->upload_id }})">🗑️ Delete All Variants</button>
                @endif
                <a href="{{ route('image-management.index') }}" class="btn btn-secondary">← Back to Images</a>
            </div>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function deleteImage(imageId) {
            if (confirm('Are you sure you want to delete this image? This action cannot be undone.')) {
                fetch(`/image-management/${imageId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Image deleted successfully');
                        window.location.href = '{{ route("image-management.index") }}';
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error deleting image');
                });
            }
        }

        function deleteAllVariants(uploadId) {
            if (confirm('Are you sure you want to delete ALL variants of this upload? This action cannot be undone.')) {
                fetch('/image-management/delete-upload', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ upload_id: uploadId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`Successfully deleted upload and ${data.deleted_count} images`);
                        window.location.href = '{{ route("image-management.index") }}';
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error deleting upload');
                });
            }
        }
    </script>
</body>
</html>
