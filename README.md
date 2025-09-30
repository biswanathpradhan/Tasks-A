# Product Data Import System

A comprehensive Laravel application for importing product data via CSV files and managing image uploads with advanced chunking and resumable functionality.

## 🚀 Features

### CSV Import System
- **Upsert Functionality**: Creates new products or updates existing ones based on SKU
- **Validation**: Comprehensive data validation with detailed error reporting
- **Duplicate Detection**: Identifies and reports duplicate SKUs within the import
- **Result Summary**: Provides detailed statistics (total, imported, updated, invalid, duplicates)
- **Large File Support**: Handles CSV files with 10,000+ rows efficiently

### Image Upload System
- **Chunked Uploads**: Files are uploaded in 1MB chunks for reliability
- **Resumable Uploads**: Failed uploads can be resumed from the last successful chunk
- **Checksum Validation**: SHA256 checksums ensure data integrity
- **Variant Generation**: Automatically creates 256px, 512px, and 1024px image variants
- **Aspect Ratio Preservation**: Variants maintain original aspect ratios
- **Concurrency Safe**: Multiple uploads can be processed simultaneously

### Frontend Interface
- **Drag & Drop**: Modern drag-and-drop interface for both CSV and image uploads
- **Progress Tracking**: Real-time progress indicators for uploads
- **Error Handling**: Comprehensive error reporting and user feedback
- **Responsive Design**: Works on desktop and mobile devices

## 📋 Requirements

- PHP 8.1+
- Laravel 12.x
- MySQL 8.0+
- Composer
- Node.js (for frontend assets)

## 🛠️ Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd assignment
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup**
   ```bash
   # Update .env with your database credentials
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=assign
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Start the development server**
   ```bash
   php artisan serve
   ```

## 🗄️ Database Schema

### Products Table
- `id` - Primary key
- `sku` - Unique product identifier
- `name` - Product name
- `description` - Product description
- `price` - Product price (decimal)
- `stock_quantity` - Available stock
- `category` - Product category
- `brand` - Product brand
- `metadata` - JSON metadata
- `is_active` - Product status
- `created_at`, `updated_at` - Timestamps

### Uploads Table
- `id` - Primary key
- `upload_id` - Unique upload identifier (UUID)
- `original_filename` - Original file name
- `mime_type` - File MIME type
- `file_size` - File size in bytes
- `checksum` - SHA256 checksum
- `total_chunks` - Total number of chunks
- `uploaded_chunks` - Number of uploaded chunks
- `chunk_checksums` - JSON array of chunk checksums
- `status` - Upload status (pending, uploading, completed, failed)
- `error_message` - Error details if failed
- `completed_at` - Completion timestamp

### Images Table
- `id` - Primary key
- `upload_id` - Foreign key to uploads
- `product_id` - Foreign key to products (nullable)
- `variant` - Image variant (original, 256px, 512px, 1024px)
- `file_path` - Storage path
- `file_name` - File name
- `width`, `height` - Image dimensions
- `file_size` - File size
- `is_primary` - Primary image flag
- `sort_order` - Display order

## 🔧 API Endpoints

### CSV Import
- `POST /api/csv/import` - Import CSV file
- `GET /api/csv/status` - Get import status

### Image Upload
- `POST /api/images/initiate` - Initiate chunked upload
- `POST /api/images/chunk` - Upload chunk
- `GET /api/images/status` - Get upload status
- `POST /api/images/link` - Link image to product

## 📊 Usage Examples

### CSV Import
```bash
curl -X POST http://localhost:8000/api/csv/import \
  -F "csv_file=@products.csv"
```

### Image Upload
```javascript
// 1. Initiate upload
const response = await fetch('/api/images/initiate', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    filename: 'product.jpg',
    mime_type: 'image/jpeg',
    file_size: 2048000,
    checksum: 'sha256hash...'
  })
});

// 2. Upload chunks
for (let chunkNumber = 0; chunkNumber < totalChunks; chunkNumber++) {
  const chunk = file.slice(chunkNumber * chunkSize, (chunkNumber + 1) * chunkSize);
  await fetch('/api/images/chunk', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      upload_id: uploadId,
      chunk_number: chunkNumber,
      chunk_data: base64Chunk,
      chunk_checksum: chunkChecksum
    })
  });
}
```

## 🧪 Testing

Run the test suite:
```bash
php artisan test
```

Run specific tests:
```bash
php artisan test tests/Feature/CsvImportServiceTest.php
```

## 📁 Project Structure

```
app/
├── Http/Controllers/Api/
│   ├── CsvImportController.php
│   └── ImageUploadController.php
├── Models/
│   ├── Product.php
│   ├── Upload.php
│   └── Image.php
└── Services/
    ├── CsvImportService.php
    └── ImageUploadService.php

database/migrations/
├── create_products_table.php
├── create_uploads_table.php
└── create_images_table.php

resources/views/
├── home.blade.php
└── import.blade.php

tests/Feature/
└── CsvImportServiceTest.php
```

## 🎯 Key Features Implemented

### ✅ CSV Import Requirements
- [x] Upsert by unique key (SKU)
- [x] Result summary with counts
- [x] Missing columns = invalid rows (doesn't stop import)
- [x] Handles large datasets (10,000+ rows)
- [x] Comprehensive validation

### ✅ Image Upload Requirements
- [x] Chunked/resumable uploads
- [x] Checksum validation
- [x] Multiple image sizes (256px, 512px, 1024px)
- [x] Aspect ratio preservation
- [x] Primary image linking
- [x] Idempotent operations
- [x] Concurrency safe

### ✅ Testing Requirements
- [x] Unit tests for upsert logic
- [x] Comprehensive test coverage
- [x] Edge case handling

## 🚀 Getting Started

1. Visit `http://localhost:8000` to see the home page
2. Click "Try Product Import System" to access the import interface
3. Upload CSV files or images using the drag-and-drop interface
4. Monitor progress and view results

## 📝 CSV Format

Required columns:
- `sku` - Product SKU (unique identifier)
- `name` - Product name
- `price` - Product price

Optional columns:
- `description` - Product description
- `stock_quantity` - Available stock
- `category` - Product category
- `brand` - Product brand

## 🔒 Security Features

- CSRF protection on all forms
- File type validation
- File size limits
- Checksum verification
- SQL injection prevention
- XSS protection

## 📈 Performance

- Chunked uploads for large files
- Database indexing on key fields
- Efficient memory usage for large CSV files
- Concurrent upload support
- Optimized image processing

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests
5. Submit a pull request

## 📄 License

This project is licensed under the MIT License.