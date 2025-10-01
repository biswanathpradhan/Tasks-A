<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment - Home</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            background: white;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 600px;
            width: 90%;
        }
        h1 {
            color: #333;
            margin-bottom: 1rem;
            font-size: 2.5rem;
        }
        .subtitle {
            color: #666;
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }
        .status {
            background: #e8f5e8;
            border: 1px solid #4caf50;
            color: #2e7d32;
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
        }
        .info {
            background: #f5f5f5;
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
            text-align: left;
        }
        .info h3 {
            margin-top: 0;
            color: #333;
        }
        .info ul {
            margin: 0.5rem 0;
            padding-left: 1.5rem;
        }
        .info li {
            margin: 0.5rem 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to Assignment</h1>
        <p class="subtitle">Your Laravel application is ready!</p>
        
        <div class="status">
            <strong>✅ Application Status: Running</strong>
        </div>
        
        <div class="info">
            <h3>Application Information:</h3>
            <ul>
                <li><strong>Framework:</strong> Laravel {{ app()->version() }}</li>
                <li><strong>Environment:</strong> {{ app()->environment() }}</li>
                <li><strong>Database:</strong> MySQL (assign)</li>
                <li><strong>PHP Version:</strong> {{ phpversion() }}</li>
                <li><strong>Server Time:</strong> {{ now()->format('Y-m-d H:i:s') }}</li>
            </ul>
        </div>
        
        <div class="info">
            <h3>Next Steps:</h3>
            <ul>
                <li>Database migrations have been run</li>
                <li>Home page is configured and working</li>
                <li>Ready for development!</li>
            </ul>
        </div>
        
        <div class="info">
            <h3>Product Import System:</h3>
            <ul>
                <li><strong>CSV Import:</strong> Upload product data with upsert functionality</li>
                <li><strong>Image Upload:</strong> Chunked, resumable image uploads with variant generation</li>
                <li><strong>Features:</strong> Drag & drop, progress tracking, error handling</li>
            </ul>
            <div style="margin-top: 1rem;">
                <a href="{{ config('app.url') }}/import" class="btn" style="display: inline-block; text-decoration: none; color: white; padding: 0.8rem 1.5rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; font-weight: 500;">Try Product Import System</a>
            </div>
        </div>
    </div>
</body>
</html>
