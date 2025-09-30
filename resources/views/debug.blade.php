<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Debug CSV Import</title>
</head>
<body>
    <h1>Debug CSV Import</h1>
    
    <div>
        <h2>Test API Endpoints</h2>
        <button onclick="testAPI()">Test API</button>
        <button onclick="testCSV()">Test CSV Service</button>
        <div id="results"></div>
    </div>
    
    <div>
        <h2>Test File Upload</h2>
        <input type="file" id="csvFile" accept=".csv">
        <button onclick="testUpload()">Test Upload</button>
        <div id="uploadResults"></div>
    </div>

    <script>
        function testAPI() {
            fetch('/api/test')
                .then(response => response.text())
                .then(data => {
                    document.getElementById('results').innerHTML = '<pre>' + data + '</pre>';
                })
                .catch(error => {
                    document.getElementById('results').innerHTML = '<pre>Error: ' + error + '</pre>';
                });
        }

        function testCSV() {
            fetch('/api/test-csv')
                .then(response => response.text())
                .then(data => {
                    document.getElementById('results').innerHTML = '<pre>' + data + '</pre>';
                })
                .catch(error => {
                    document.getElementById('results').innerHTML = '<pre>Error: ' + error + '</pre>';
                });
        }

        function testUpload() {
            const fileInput = document.getElementById('csvFile');
            const file = fileInput.files[0];
            
            if (!file) {
                alert('Please select a file');
                return;
            }

            const formData = new FormData();
            formData.append('csv_file', file);

            console.log('Uploading file:', file.name);
            console.log('File size:', file.size);
            console.log('File type:', file.type);

            fetch('/api/csv/import', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                return response.text();
            })
            .then(data => {
                console.log('Raw response:', data);
                document.getElementById('uploadResults').innerHTML = '<pre>' + data + '</pre>';
            })
            .catch(error => {
                console.error('Upload error:', error);
                document.getElementById('uploadResults').innerHTML = '<pre>Error: ' + error + '</pre>';
            });
        }
    </script>
</body>
</html>
