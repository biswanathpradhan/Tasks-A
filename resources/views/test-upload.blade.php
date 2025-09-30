<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Test CSV Upload</title>
</head>
<body>
    <h1>Test CSV Upload</h1>
    
    <form id="uploadForm" enctype="multipart/form-data">
        @csrf
        <input type="file" name="csv_file" id="csv_file" accept=".csv,.txt" required>
        <button type="submit">Upload CSV</button>
    </form>
    
    <div id="result"></div>

    <script>
        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const resultDiv = document.getElementById('result');
            
            resultDiv.innerHTML = 'Uploading...';
            
            fetch('/api/csv/import', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.text();
            })
            .then(data => {
                console.log('Raw response:', data);
                resultDiv.innerHTML = '<pre>' + data + '</pre>';
            })
            .catch(error => {
                console.error('Error:', error);
                resultDiv.innerHTML = '<pre>Error: ' + error + '</pre>';
            });
        });
    </script>
</body>
</html>
