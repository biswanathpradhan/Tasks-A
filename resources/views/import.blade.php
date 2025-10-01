<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="app-url" content="{{ config('app.url') }}">
    <title>Product Data Import</title>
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
            text-align: center;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .content {
            padding: 2rem;
        }

        .tabs {
            display: flex;
            margin-bottom: 2rem;
            border-bottom: 2px solid #eee;
        }

        .tab {
            padding: 1rem 2rem;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .tab.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .upload-area {
            border: 3px dashed #667eea;
            border-radius: 15px;
            padding: 3rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            background: #f8f9ff;
        }

        .upload-area.dragover {
            border-color: #4caf50;
            background: #e8f5e8;
            transform: scale(1.02);
        }

        .upload-area:hover {
            border-color: #4caf50;
            background: #e8f5e8;
        }

        .upload-icon {
            font-size: 4rem;
            color: #667eea;
            margin-bottom: 1rem;
        }

        .upload-text {
            font-size: 1.2rem;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .upload-subtext {
            color: #666;
            font-size: 0.9rem;
        }

        .file-input {
            display: none;
        }

        .progress-container {
            margin-top: 2rem;
            display: none;
        }

        .progress-bar {
            width: 100%;
            height: 20px;
            background: #eee;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #4caf50, #8bc34a);
            width: 0%;
            transition: width 0.3s ease;
        }

        .progress-text {
            text-align: center;
            margin-top: 0.5rem;
            font-weight: 500;
        }

        .results {
            margin-top: 2rem;
            padding: 1.5rem;
            background: #f8f9ff;
            border-radius: 10px;
            display: none;
        }

        .result-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #eee;
        }

        .result-item:last-child {
            border-bottom: none;
        }

        .result-label {
            font-weight: 500;
            color: #333;
        }

        .result-value {
            color: #667eea;
            font-weight: 600;
        }

        .error {
            color: #f44336;
        }

        .success {
            color: #4caf50;
        }

        .warning {
            color: #ff9800;
        }

        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            margin: 0.5rem;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .file-list {
            margin-top: 1rem;
        }

        .file-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            background: #f8f9ff;
            border-radius: 8px;
            margin-bottom: 0.5rem;
        }

        .file-info {
            flex: 1;
        }

        .file-name {
            font-weight: 500;
            color: #333;
        }

        .file-size {
            color: #666;
            font-size: 0.9rem;
        }

        .file-status {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-uploading {
            background: #fff3cd;
            color: #856404;
        }

        .status-completed {
            background: #d4edda;
            color: #155724;
        }

        .status-failed {
            background: #f8d7da;
            color: #721c24;
        }

        .chunk-progress {
            width: 100%;
            height: 6px;
            background: #eee;
            border-radius: 3px;
            margin-top: 0.5rem;
            overflow: hidden;
        }

        .chunk-fill {
            height: 100%;
            background: #4caf50;
            transition: width 0.3s ease;
        }

        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .hidden {
            display: none !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Product Data Import</h1>
            <p>Upload CSV files and images with advanced chunking and resumable uploads</p>
            <div style="margin-top: 1rem;">
                <a href="{{ route('image-management.index') }}" style="color: white; text-decoration: none; background: rgba(255,255,255,0.2); padding: 0.5rem 1rem; border-radius: 5px; margin: 0 0.5rem; transition: background 0.3s ease;" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">🖼️ Manage Images</a>
            </div>
        </div>

        <div class="content">
            <div class="tabs">
                <div class="tab active" onclick="switchTab('csv')">CSV Import</div>
                <div class="tab" onclick="switchTab('images')">Image Upload</div>
            </div>

            <!-- CSV Import Tab -->
            <div id="csv-tab" class="tab-content active">
                <div class="upload-area" onclick="document.getElementById('csv-file').click()">
                    <div class="upload-icon">📊</div>
                    <div class="upload-text">Drop your CSV file here or click to browse</div>
                    <div class="upload-subtext">Supports files up to 10MB with columns: sku, name, price, description, stock_quantity, category, brand</div>
                <div class="upload-subtext" style="color: #ff9800; margin-top: 0.5rem;">
                    <strong>Note:</strong> Large files (10,000+ records) may take several minutes to process. Please be patient.
                </div>
                </div>
                <input type="file" id="csv-file" class="file-input" accept=".csv,.txt" onchange="handleCsvFile(this)">
                
                <div class="progress-container" id="csv-progress">
                    <div class="progress-bar">
                        <div class="progress-fill" id="csv-progress-fill"></div>
                    </div>
                    <div class="progress-text" id="csv-progress-text">Processing...</div>
                </div>

                <div class="results" id="csv-results">
                    <h3>Import Results</h3>
                    <div class="result-item">
                        <span class="result-label">Total Rows:</span>
                        <span class="result-value" id="total-rows">0</span>
                    </div>
                    <div class="result-item">
                        <span class="result-label">Imported:</span>
                        <span class="result-value success" id="imported-count">0</span>
                    </div>
                    <div class="result-item">
                        <span class="result-label">Updated:</span>
                        <span class="result-value success" id="updated-count">0</span>
                    </div>
                    <div class="result-item">
                        <span class="result-label">Invalid:</span>
                        <span class="result-value error" id="invalid-count">0</span>
                    </div>
                    <div class="result-item">
                        <span class="result-label">Duplicates:</span>
                        <span class="result-value warning" id="duplicates-count">0</span>
                    </div>
                </div>
            </div>

            <!-- Image Upload Tab -->
            <div id="images-tab" class="tab-content">
                <div class="upload-area" onclick="document.getElementById('image-files').click()">
                    <div class="upload-icon">🖼️</div>
                    <div class="upload-text">Drop your images here or click to browse</div>
                    <div class="upload-subtext">Supports JPEG, PNG, GIF, WebP up to 50MB each. Images will be automatically resized to 256px, 512px, and 1024px variants.</div>
                </div>
                <input type="file" id="image-files" class="file-input" accept="image/*" multiple onchange="handleImageFiles(this)">
                
                <div class="file-list" id="image-file-list"></div>
            </div>
        </div>
    </div>

    <script>
        // Get APP_URL from meta tag
        const APP_URL = document.querySelector('meta[name="app-url"]').getAttribute('content');
        
        let currentTab = 'csv';
        let uploadQueue = [];

        function switchTab(tab) {
            // Update tab buttons
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelector(`[onclick="switchTab('${tab}')"]`).classList.add('active');
            
            // Update tab content
            document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
            document.getElementById(`${tab}-tab`).classList.add('active');
            
            currentTab = tab;
        }

        // CSV Import Functions
        function handleCsvFile(input) {
            console.log('handleCsvFile called');
            const file = input.files[0];
            console.log('Selected file:', file);
            if (!file) {
                console.log('No file selected');
                return;
            }

            const formData = new FormData();
            formData.append('csv_file', file);
            console.log('FormData created, file:', file.name, 'size:', file.size);

            showProgress('csv');
            
            fetch(`${APP_URL}/api/csv/import`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                return response.text().then(text => {
                    console.log('Raw response:', text);
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        console.error('JSON parse error:', e);
                        console.error('Response was:', text);
                        throw new Error('Invalid JSON response: ' + text.substring(0, 100));
                    }
                });
            })
            .then(data => {
                hideProgress('csv');
                if (data.success) {
                    showResults('csv', data.result);
                } else {
                    alert('Import failed: ' + data.message);
                }
            })
            .catch(error => {
                hideProgress('csv');
                console.error('Import error:', error);
                alert('Import failed: ' + error.message);
            });
        }

        function showProgress(type) {
            document.getElementById(`${type}-progress`).style.display = 'block';
            document.getElementById(`${type}-progress-fill`).style.width = '0%';
            document.getElementById(`${type}-progress-text`).textContent = 'Processing...';
            
            // Simulate progress for large files
            let progress = 0;
            const interval = setInterval(() => {
                progress += Math.random() * 10;
                if (progress > 90) progress = 90; // Don't go to 100% until actually complete
                document.getElementById(`${type}-progress-fill`).style.width = progress + '%';
                document.getElementById(`${type}-progress-text`).textContent = `Processing... ${Math.round(progress)}%`;
            }, 500);
            
            // Store interval ID for cleanup
            window.progressInterval = interval;
        }

        function hideProgress(type) {
            document.getElementById(`${type}-progress`).style.display = 'none';
            document.getElementById(`${type}-progress-fill`).style.width = '100%';
            document.getElementById(`${type}-progress-text`).textContent = 'Complete!';
            
            // Clear progress interval
            if (window.progressInterval) {
                clearInterval(window.progressInterval);
            }
        }

        function showResults(type, results) {
            document.getElementById(`${type}-results`).style.display = 'block';
            document.getElementById('total-rows').textContent = results.total;
            document.getElementById('imported-count').textContent = results.imported;
            document.getElementById('updated-count').textContent = results.updated;
            document.getElementById('invalid-count').textContent = results.invalid;
            document.getElementById('duplicates-count').textContent = results.duplicates;
        }

        // Image Upload Functions
        function handleImageFiles(input) {
            const files = Array.from(input.files);
            files.forEach(file => {
                uploadImage(file);
            });
        }

        async function uploadImage(file) {
            const fileId = Math.random().toString(36).substr(2, 9);
            const chunkSize = 1024 * 1024; // 1MB chunks
            const totalChunks = Math.ceil(file.size / chunkSize);
            
            // Calculate file checksum
            const checksum = await calculateChecksum(file);
            
            // Add to file list
            addFileToList(fileId, file, 'pending');
            
            try {
                // Initiate upload
                const initiateResponse = await fetch(`${APP_URL}/api/images/initiate`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({
                        filename: file.name,
                        mime_type: file.type,
                        file_size: file.size,
                        checksum: checksum
                    })
                });
                
                const initiateData = await initiateResponse.json();
                if (!initiateData.success) {
                    throw new Error(initiateData.message);
                }
                
                const uploadId = initiateData.data.upload_id;
                updateFileStatus(fileId, 'uploading', 0, totalChunks);
                
                // Upload chunks
                for (let chunkNumber = 0; chunkNumber < totalChunks; chunkNumber++) {
                    const start = chunkNumber * chunkSize;
                    const end = Math.min(start + chunkSize, file.size);
                    const chunk = file.slice(start, end);
                    
                    const chunkChecksum = await calculateChecksum(chunk);
                    const chunkData = await chunkToBase64(chunk);
                    
                    const chunkResponse = await fetch(`${APP_URL}/api/images/chunk`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                        },
                        body: JSON.stringify({
                            upload_id: uploadId,
                            chunk_number: chunkNumber,
                            chunk_data: chunkData,
                            chunk_checksum: chunkChecksum
                        })
                    });
                    
                    const chunkData_result = await chunkResponse.json();
                    if (!chunkData_result.success) {
                        throw new Error(chunkData_result.message);
                    }
                    
                    const progress = ((chunkNumber + 1) / totalChunks) * 100;
                    updateFileStatus(fileId, 'uploading', progress, totalChunks);
                    
                    if (chunkData_result.data.status === 'completed') {
                        updateFileStatus(fileId, 'completed', 100, totalChunks);
                        break;
                    }
                }
                
            } catch (error) {
                updateFileStatus(fileId, 'failed', 0, totalChunks, error.message);
            }
        }

        function addFileToList(fileId, file, status) {
            const fileList = document.getElementById('image-file-list');
            const fileItem = document.createElement('div');
            fileItem.className = 'file-item';
            fileItem.id = `file-${fileId}`;
            
            fileItem.innerHTML = `
                <div class="file-info">
                    <div class="file-name">${file.name}</div>
                    <div class="file-size">${formatFileSize(file.size)}</div>
                    <div class="chunk-progress">
                        <div class="chunk-fill" style="width: 0%"></div>
                    </div>
                </div>
                <div class="file-status status-${status}">${status}</div>
            `;
            
            fileList.appendChild(fileItem);
        }

        function updateFileStatus(fileId, status, progress, totalChunks, error = null) {
            const fileItem = document.getElementById(`file-${fileId}`);
            if (!fileItem) return;
            
            const statusElement = fileItem.querySelector('.file-status');
            const progressFill = fileItem.querySelector('.chunk-fill');
            
            statusElement.textContent = status;
            statusElement.className = `file-status status-${status}`;
            progressFill.style.width = `${progress}%`;
            
            if (error) {
                statusElement.textContent = `Failed: ${error}`;
                statusElement.className = 'file-status status-failed';
            }
        }

        async function calculateChecksum(file) {
            const buffer = await file.arrayBuffer();
            const hashBuffer = await crypto.subtle.digest('SHA-256', buffer);
            const hashArray = Array.from(new Uint8Array(hashBuffer));
            return hashArray.map(b => b.toString(16).padStart(2, '0')).join('');
        }

        async function chunkToBase64(chunk) {
            return new Promise((resolve) => {
                const reader = new FileReader();
                reader.onload = () => {
                    const base64 = reader.result.split(',')[1];
                    resolve(base64);
                };
                reader.readAsDataURL(chunk);
            });
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        // Drag and drop functionality
        document.addEventListener('DOMContentLoaded', function() {
            const uploadAreas = document.querySelectorAll('.upload-area');
            
            uploadAreas.forEach(area => {
                area.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    area.classList.add('dragover');
                });
                
                area.addEventListener('dragleave', function(e) {
                    e.preventDefault();
                    area.classList.remove('dragover');
                });
                
                area.addEventListener('drop', function(e) {
                    e.preventDefault();
                    area.classList.remove('dragover');
                    
                    const files = Array.from(e.dataTransfer.files);
                    if (currentTab === 'csv' && files.length > 0) {
                        const csvFile = files.find(f => f.type === 'text/csv' || f.name.endsWith('.csv'));
                        if (csvFile) {
                            const input = document.getElementById('csv-file');
                            const dataTransfer = new DataTransfer();
                            dataTransfer.items.add(csvFile);
                            input.files = dataTransfer.files;
                            handleCsvFile(input);
                        }
                    } else if (currentTab === 'images' && files.length > 0) {
                        const imageFiles = files.filter(f => f.type.startsWith('image/'));
                        imageFiles.forEach(file => uploadImage(file));
                    }
                });
            });
        });
    </script>
</body>
</html>
