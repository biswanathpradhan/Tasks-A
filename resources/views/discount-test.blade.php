<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Discounts Package Test</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 2.5em;
            font-weight: 300;
        }
        .header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
        }
        .content {
            padding: 30px;
        }
        .test-section {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            background: #f9f9f9;
        }
        .test-section h3 {
            margin-top: 0;
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            margin: 5px;
            transition: transform 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        .result {
            margin-top: 15px;
            padding: 15px;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            white-space: pre-wrap;
            max-height: 300px;
            overflow-y: auto;
        }
        .result.success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        .result.error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        .result.info {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: #667eea;
        }
        .stat-label {
            color: #666;
            margin-top: 5px;
        }
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎯 Laravel Discounts Package</h1>
            <p>Comprehensive Testing Interface</p>
        </div>
        
        <div class="content">
            <!-- Test Controls -->
            <div class="test-section">
                <h3>🧪 Test Controls</h3>
                <button class="btn" onclick="runFullTest()">Run Full Test Suite</button>
                <button class="btn" onclick="getStats()">Get Statistics</button>
                <button class="btn" onclick="cleanup()">Clean Test Data</button>
                <button class="btn" onclick="testIndividual()">Test Individual Components</button>
                
                <div class="loading" id="loading">
                    <div class="spinner"></div>
                    <p>Running tests...</p>
                </div>
                
                <div id="result" class="result" style="display: none;"></div>
            </div>

            <!-- Statistics -->
            <div class="test-section">
                <h3>📊 Package Statistics</h3>
                <div class="stats" id="stats">
                    <div class="stat-card">
                        <div class="stat-number" id="total-discounts">-</div>
                        <div class="stat-label">Total Discounts</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" id="user-discounts">-</div>
                        <div class="stat-label">User Assignments</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" id="audit-records">-</div>
                        <div class="stat-label">Audit Records</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" id="active-assignments">-</div>
                        <div class="stat-label">Active Assignments</div>
                    </div>
                </div>
            </div>

            <!-- Test Results -->
            <div class="test-section">
                <h3>📋 Test Results</h3>
                <div id="test-results">
                    <p>Click "Run Full Test Suite" to see test results here.</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        async function runFullTest() {
            showLoading(true);
            try {
                const response = await fetch('/discount-test/test');
                const data = await response.json();
                
                if (data.status === 'success') {
                    showResult('success', JSON.stringify(data, null, 2));
                    updateTestResults(data.results);
                } else {
                    showResult('error', data.message);
                }
            } catch (error) {
                showResult('error', 'Test failed: ' + error.message);
            } finally {
                showLoading(false);
                getStats(); // Refresh statistics
            }
        }

        async function getStats() {
            try {
                const response = await fetch('/discount-test/stats');
                const data = await response.json();
                
                if (data.status === 'success') {
                    document.getElementById('total-discounts').textContent = data.stats.total_discounts;
                    document.getElementById('user-discounts').textContent = data.stats.total_user_discounts;
                    document.getElementById('audit-records').textContent = data.stats.total_audit_records;
                    document.getElementById('active-assignments').textContent = data.stats.active_user_discounts;
                }
            } catch (error) {
                console.error('Failed to get stats:', error);
            }
        }

        async function cleanup() {
            if (!confirm('Are you sure you want to clean up all test data?')) {
                return;
            }
            
            showLoading(true);
            try {
                const response = await fetch('/discount-test/cleanup', { method: 'GET' });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const responseText = await response.text();
                console.log('Cleanup response:', responseText);
                
                // Check if response is HTML (error page)
                if (responseText.trim().startsWith('<!DOCTYPE') || responseText.trim().startsWith('<html')) {
                    throw new Error('Server returned HTML instead of JSON. This might be a routing or server error.');
                }
                
                const data = JSON.parse(responseText);
                
                if (data.status === 'success') {
                    showResult('success', 'Test data cleaned up successfully');
                    getStats(); // Refresh statistics
                } else {
                    showResult('error', data.message);
                }
            } catch (error) {
                console.error('Cleanup error:', error);
                showResult('error', 'Cleanup failed: ' + error.message);
            } finally {
                showLoading(false);
            }
        }

        async function testIndividual() {
            showResult('info', 'Individual component testing not implemented yet. Use the full test suite instead.');
        }

        function showResult(type, message) {
            const resultDiv = document.getElementById('result');
            resultDiv.className = `result ${type}`;
            resultDiv.textContent = message;
            resultDiv.style.display = 'block';
        }

        function showLoading(show) {
            document.getElementById('loading').style.display = show ? 'block' : 'none';
        }

        function updateTestResults(results) {
            const resultsDiv = document.getElementById('test-results');
            let html = '<h4>Test Results Summary:</h4>';
            
            if (results.discounts_created) {
                html += '<p>✅ Discounts created successfully</p>';
            }
            if (results.assignment) {
                html += '<p>✅ User assignments working</p>';
            }
            if (results.eligibility) {
                html += '<p>✅ Eligibility checking working</p>';
            }
            if (results.application) {
                html += '<p>✅ Discount application working</p>';
            }
            if (results.revocation) {
                html += '<p>✅ Discount revocation working</p>';
            }
            if (results.audit_logging) {
                html += '<p>✅ Audit logging working</p>';
            }
            
            resultsDiv.innerHTML = html;
        }

        // Load initial statistics
        getStats();
    </script>
</body>
</html>
