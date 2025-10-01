<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Image Management</title>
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
            max-width: 1400px;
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
            text-align: center;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-card h3 {
            color: #667eea;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .stat-card p {
            color: #666;
            font-size: 0.9rem;
        }

        .filters {
            background: #f8f9fa;
            padding: 1.5rem;
            border-bottom: 1px solid #dee2e6;
        }

        .filters-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-group label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .filter-group input,
        .filter-group select {
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 0.9rem;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 0.75rem 2.5rem 0.75rem 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 0.9rem;
        }

        .search-box button {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            background: #667eea;
            color: white;
            border: none;
            padding: 0.5rem;
            border-radius: 3px;
            cursor: pointer;
        }

        .actions {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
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

        .images-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            padding: 2rem;
        }

        .image-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .image-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }

        .image-preview {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #f8f9fa;
        }

        .image-info {
            padding: 1rem;
        }

        .image-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .image-meta {
            font-size: 0.8rem;
            color: #666;
            margin-bottom: 0.5rem;
        }

        .image-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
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

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 0.75rem 1rem;
            border: 1px solid #ddd;
            text-decoration: none;
            color: #333;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
            min-width: 44px;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .pagination a:hover {
            background: #f8f9fa;
            border-color: #667eea;
            color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(102, 126, 234, 0.2);
        }

        .pagination .active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: #667eea;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .pagination .disabled {
            background: #f8f9fa;
            color: #6c757d;
            border-color: #dee2e6;
            cursor: not-allowed;
            opacity: 0.6;
        }

        .pagination .disabled:hover {
            background: #f8f9fa;
            border-color: #dee2e6;
            color: #6c757d;
            transform: none;
            box-shadow: none;
        }

        .pagination-info {
            text-align: center;
            padding: 1rem 2rem;
            color: #666;
            font-size: 0.9rem;
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
        }

        .pagination-nav {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        .pagination-controls {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
        }

        .pagination-btn {
            padding: 0.75rem 1rem;
            border: 1px solid #ddd;
            text-decoration: none;
            color: #333;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
            min-width: 44px;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: white;
        }

        .pagination-btn:hover:not(.disabled) {
            background: #f8f9fa;
            border-color: #667eea;
            color: #667eea;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(102, 126, 234, 0.2);
        }

        .pagination-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: #667eea;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .pagination-btn.disabled {
            background: #f8f9fa;
            color: #6c757d;
            border-color: #dee2e6;
            cursor: not-allowed;
            opacity: 0.6;
        }

        .pagination-dots {
            padding: 0.75rem 0.5rem;
            color: #6c757d;
            font-weight: bold;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .bulk-actions {
            background: #f8f9fa;
            padding: 1rem;
            border-bottom: 1px solid #dee2e6;
            display: none;
        }

        .bulk-actions.show {
            display: block;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 10px;
            width: 90%;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #dee2e6;
        }

        .close {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: #000;
        }

        .loading {
            display: none;
            text-align: center;
            padding: 2rem;
        }

        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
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
            .images-grid {
                grid-template-columns: 1fr;
            }
            
            .filters-grid {
                grid-template-columns: 1fr;
            }
            
            .actions {
                flex-direction: column;
                align-items: stretch;
            }
            
            .pagination {
                flex-direction: column;
                gap: 1rem;
            }
            
            .pagination a,
            .pagination span {
                width: 100%;
                max-width: 200px;
                margin: 0 auto;
            }
            
            .pagination-controls {
                flex-direction: column;
                gap: 0.75rem;
            }
            
            .pagination-btn {
                width: 100%;
                max-width: 200px;
                margin: 0 auto;
            }
            
            .pagination-info {
                font-size: 0.8rem;
                padding: 0.75rem 1rem;
            }
        }

        @media (max-width: 480px) {
            .container {
                margin: 10px;
                border-radius: 10px;
            }
            
            .header {
                padding: 1.5rem;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                margin: 1rem;
                gap: 0.5rem;
            }
            
            .stat-card {
                padding: 1rem;
            }
            
            .stat-card h3 {
                font-size: 1.5rem;
            }
            
            .filters {
                padding: 1rem;
            }
            
            .images-grid {
                padding: 1rem;
                gap: 1rem;
            }
            
            .pagination {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🖼️ Image Management</h1>
            <p>Manage your uploaded images with different sizes and variants</p>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>{{ number_format($sizeStats['total_images']) }}</h3>
                <p>Total Images</p>
            </div>
            <div class="stat-card">
                <h3>{{ number_format($sizeStats['total_size'] / 1024 / 1024, 2) }} MB</h3>
                <p>Total Size</p>
            </div>
            <div class="stat-card">
                <h3>{{ number_format($sizeStats['avg_size'] / 1024, 2) }} KB</h3>
                <p>Average Size</p>
            </div>
            <div class="stat-card">
                <h3>{{ count($variants) }}</h3>
                <p>Variants</p>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters">
            <form method="GET" id="filterForm">
                <div class="filters-grid">
                    <div class="filter-group">
                        <label for="search">Search</label>
                        <div class="search-box">
                            <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Search by filename, variant, or product...">
                            <button type="submit">🔍</button>
                        </div>
                    </div>
                    
                    <div class="filter-group">
                        <label for="variant">Variant</label>
                        <select id="variant" name="variant">
                            <option value="">All Variants</option>
                            @foreach($variants as $variant)
                                <option value="{{ $variant }}" {{ request('variant') == $variant ? 'selected' : '' }}>
                                    {{ ucfirst($variant) }} ({{ $sizeStats['variants_count'][$variant] ?? 0 }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="product_id">Product</label>
                        <select id="product_id" name="product_id">
                            <option value="">All Products</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} ({{ $product->sku }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="filter-group">
                        <label for="min_size">Min Size (KB)</label>
                        <input type="number" id="min_size" name="min_size" value="{{ request('min_size') }}" placeholder="0">
                    </div>
                    
                    <div class="filter-group">
                        <label for="max_size">Max Size (KB)</label>
                        <input type="number" id="max_size" name="max_size" value="{{ request('max_size') }}" placeholder="10000">
                    </div>
                    
                    <div class="filter-group">
                        <label for="per_page">Images per page</label>
                        <select id="per_page" name="per_page">
                            <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                            <option value="20" {{ request('per_page') == 20 || !request('per_page') ? 'selected' : '' }}>20</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                        </select>
                    </div>
                </div>
                
                <div class="actions">
                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                    <a href="{{ route('image-management.index') }}" class="btn btn-secondary">Clear Filters</a>
                    <button type="button" class="btn btn-success" onclick="selectAll()">Select All</button>
                    <button type="button" class="btn btn-danger" onclick="deleteSelected()" id="deleteSelectedBtn" disabled>Delete Selected</button>
                    <button type="button" class="btn btn-primary" onclick="showStatistics()">View Statistics</button>
                </div>
            </form>
        </div>

        <!-- Bulk Actions -->
        <div class="bulk-actions" id="bulkActions">
            <div class="actions">
                <span id="selectedCount">0 images selected</span>
                <button type="button" class="btn btn-danger" onclick="deleteSelected()">Delete Selected</button>
                <button type="button" class="btn btn-secondary" onclick="clearSelection()">Clear Selection</button>
            </div>
        </div>

        <!-- Images Grid -->
        <div class="images-grid">
            @forelse($images as $image)
                <div class="image-card">
                    <input type="checkbox" class="image-checkbox" value="{{ $image->id }}" style="position: absolute; top: 10px; left: 10px; z-index: 10;">
                    <img src="{{ $image->url }}" alt="{{ $image->file_name }}" class="image-preview" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZjhmOWZhIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPkltYWdlIG5vdCBmb3VuZDwvdGV4dD48L3N2Zz4='">
                    <div class="image-info">
                        <div class="image-title">{{ $image->file_name }}</div>
                        <div class="image-meta">
                            <div><strong>Variant:</strong> <span class="variant-badge {{ $image->variant }}">{{ $image->variant }}</span></div>
                            <div><strong>Size:</strong> {{ number_format($image->file_size / 1024, 2) }} KB</div>
                            <div><strong>Dimensions:</strong> {{ $image->width }}x{{ $image->height }}</div>
                            @if($image->product)
                                <div><strong>Product:</strong> {{ $image->product->name }} ({{ $image->product->sku }})</div>
                            @endif
                            <div><strong>Uploaded:</strong> {{ $image->created_at->format('M d, Y H:i') }}</div>
                        </div>
                        <div class="image-actions">
                            <button class="btn btn-primary btn-sm" onclick="viewImage({{ $image->id }})">View</button>
                            <button class="btn btn-success btn-sm" onclick="downloadImage({{ $image->id }})">Download</button>
                            <button class="btn btn-danger btn-sm" onclick="deleteImage({{ $image->id }})">Delete</button>
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 4rem; color: #666;">
                    <h3>No images found</h3>
                    <p>Try adjusting your search criteria or upload some images first.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($images->hasPages())
            <div class="pagination-info">
                Showing {{ $images->firstItem() ?? 0 }} to {{ $images->lastItem() ?? 0 }} of {{ $images->total() }} images
                @if($images->total() > 0)
                    (Page {{ $images->currentPage() }} of {{ $images->lastPage() }})
                @endif
            </div>
            <div class="pagination">
                {{ $images->appends(request()->query())->links('custom-pagination') }}
            </div>
        @endif
    </div>

    <!-- Image Details Modal -->
    <div id="imageModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Image Details</h2>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div id="modalBody">
                <div class="loading">
                    <div class="spinner"></div>
                    <p>Loading image details...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Modal -->
    <div id="statsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Image Statistics</h2>
                <span class="close" onclick="closeStatsModal()">&times;</span>
            </div>
            <div id="statsBody">
                <div class="loading">
                    <div class="spinner"></div>
                    <p>Loading statistics...</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // CSRF token for AJAX requests
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Checkbox selection handling
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('image-checkbox')) {
                updateBulkActions();
            }
        });

        function updateBulkActions() {
            const checkboxes = document.querySelectorAll('.image-checkbox:checked');
            const bulkActions = document.getElementById('bulkActions');
            const selectedCount = document.getElementById('selectedCount');
            const deleteBtn = document.getElementById('deleteSelectedBtn');
            
            if (checkboxes.length > 0) {
                bulkActions.classList.add('show');
                selectedCount.textContent = `${checkboxes.length} image${checkboxes.length > 1 ? 's' : ''} selected`;
                deleteBtn.disabled = false;
            } else {
                bulkActions.classList.remove('show');
                deleteBtn.disabled = true;
            }
        }

        function selectAll() {
            const checkboxes = document.querySelectorAll('.image-checkbox');
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            
            checkboxes.forEach(cb => {
                cb.checked = !allChecked;
            });
            
            updateBulkActions();
        }

        function clearSelection() {
            const checkboxes = document.querySelectorAll('.image-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = false;
            });
            updateBulkActions();
        }

        function viewImage(imageId) {
            const modal = document.getElementById('imageModal');
            const modalBody = document.getElementById('modalBody');
            
            modal.style.display = 'block';
            modalBody.innerHTML = '<div class="loading"><div class="spinner"></div><p>Loading image details...</p></div>';
            
            fetch(`/image-management/${imageId}/info`)
                .then(response => response.json())
                .then(data => {
                    modalBody.innerHTML = `
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: start;">
                            <div>
                                <img src="${data.url}" alt="${data.file_name}" style="width: 100%; max-height: 400px; object-fit: contain; border-radius: 5px;">
                            </div>
                            <div>
                                <h3>${data.file_name}</h3>
                                <div style="margin: 1rem 0;">
                                    <p><strong>Variant:</strong> <span class="variant-badge ${data.variant}">${data.variant}</span></p>
                                    <p><strong>Size:</strong> ${data.file_size_formatted}</p>
                                    <p><strong>Dimensions:</strong> ${data.dimensions}</p>
                                    <p><strong>Created:</strong> ${data.created_at}</p>
                                    ${data.product ? `<p><strong>Product:</strong> ${data.product.name} (${data.product.sku})</p>` : ''}
                                </div>
                                <div class="actions">
                                    <button class="btn btn-success" onclick="downloadImage(${data.id})">Download</button>
                                    <button class="btn btn-danger" onclick="deleteImage(${data.id})">Delete</button>
                                </div>
                            </div>
                        </div>
                    `;
                })
                .catch(error => {
                    modalBody.innerHTML = '<div class="alert alert-danger">Error loading image details</div>';
                });
        }

        function downloadImage(imageId) {
            window.open(`/image-management/${imageId}/download`, '_blank');
        }

        function deleteImage(imageId) {
            if (confirm('Are you sure you want to delete this image?')) {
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
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error deleting image');
                });
            }
        }

        function deleteSelected() {
            const checkboxes = document.querySelectorAll('.image-checkbox:checked');
            if (checkboxes.length === 0) {
                alert('Please select images to delete');
                return;
            }
            
            if (confirm(`Are you sure you want to delete ${checkboxes.length} selected image(s)?`)) {
                const imageIds = Array.from(checkboxes).map(cb => cb.value);
                
                fetch('/image-management/bulk-delete', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ image_ids: imageIds })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`Successfully deleted ${data.deleted_count} image(s)`);
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error deleting images');
                });
            }
        }

        function showStatistics() {
            const modal = document.getElementById('statsModal');
            const statsBody = document.getElementById('statsBody');
            
            modal.style.display = 'block';
            statsBody.innerHTML = '<div class="loading"><div class="spinner"></div><p>Loading statistics...</p></div>';
            
            fetch('/image-management/statistics')
                .then(response => response.json())
                .then(data => {
                    statsBody.innerHTML = `
                        <div class="stats-grid">
                            <div class="stat-card">
                                <h3>${data.total_images.toLocaleString()}</h3>
                                <p>Total Images</p>
                            </div>
                            <div class="stat-card">
                                <h3>${data.total_size_formatted}</h3>
                                <p>Total Size</p>
                            </div>
                            <div class="stat-card">
                                <h3>${data.size_distribution.small}</h3>
                                <p>Small Images (&lt; 100KB)</p>
                            </div>
                            <div class="stat-card">
                                <h3>${data.size_distribution.medium}</h3>
                                <p>Medium Images (100KB - 1MB)</p>
                            </div>
                            <div class="stat-card">
                                <h3>${data.size_distribution.large}</h3>
                                <p>Large Images (&gt; 1MB)</p>
                            </div>
                        </div>
                        <h3>Variants Distribution</h3>
                        <div style="margin: 1rem 0;">
                            ${data.variants.map(v => `
                                <div style="display: flex; justify-content: space-between; padding: 0.5rem; background: #f8f9fa; margin: 0.25rem 0; border-radius: 3px;">
                                    <span>${v.variant}</span>
                                    <span><strong>${v.count}</strong></span>
                                </div>
                            `).join('')}
                        </div>
                    `;
                })
                .catch(error => {
                    statsBody.innerHTML = '<div class="alert alert-danger">Error loading statistics</div>';
                });
        }

        function closeModal() {
            document.getElementById('imageModal').style.display = 'none';
        }

        function closeStatsModal() {
            document.getElementById('statsModal').style.display = 'none';
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const imageModal = document.getElementById('imageModal');
            const statsModal = document.getElementById('statsModal');
            if (event.target === imageModal) {
                closeModal();
            }
            if (event.target === statsModal) {
                closeStatsModal();
            }
        }
    </script>
</body>
</html>
