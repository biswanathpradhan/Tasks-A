<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="app-url" content="{{ config('app.url') }}">
    <title>Discount Dashboard v2.0</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container {
            max-width: 1400px;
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
        .content {
            padding: 30px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .card {
            background: #f9f9f9;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
        }
        .card h3 {
            margin-top: 0;
            color: #333;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            margin: 5px;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        .btn-danger {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
        }
        .btn-success {
            background: linear-gradient(135deg, #51cf66 0%, #40c057 100%);
        }
        .discount-item {
            background: white;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 15px;
            margin: 10px 0;
        }
        .discount-code {
            font-weight: bold;
            color: #667eea;
            font-size: 1.1em;
        }
        .discount-type {
            background: #e3f2fd;
            color: #1976d2;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.8em;
            margin-left: 10px;
        }
        .discount-amount {
            font-size: 1.2em;
            font-weight: bold;
            color: #2e7d32;
        }
        .status-active {
            color: #2e7d32;
            font-weight: bold;
        }
        .status-inactive {
            color: #d32f2f;
            font-weight: bold;
        }
        .form-group {
            margin: 15px 0;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin: 20px 0;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎯 Discount Dashboard</h1>
            <p>Manage and monitor your discount system</p>
        </div>
        
        <div class="content">
            <!-- Statistics -->
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number" id="total-discounts">-</div>
                    <div class="stat-label">Total Discounts</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="active-discounts">-</div>
                    <div class="stat-label">Active Discounts</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="user-assignments">-</div>
                    <div class="stat-label">User Assignments</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="audit-records">-</div>
                    <div class="stat-label">Audit Records</div>
                </div>
            </div>

            <div class="grid">
                <!-- All Discounts -->
                <div class="card">
                    <h3>📋 All Discounts</h3>
                    <div id="discounts-list">
                        <p>Loading discounts...</p>
                    </div>
                    <button class="btn" onclick="loadDiscounts()">Refresh</button>
                </div>

                <!-- Create New Discount -->
                <div class="card">
                    <h3>➕ Create New Discount</h3>
                    <form id="create-discount-form">
                        <div class="form-group">
                            <label>Code:</label>
                            <input type="text" id="discount-code" placeholder="e.g., WELCOME10" required>
                        </div>
                        <div class="form-group">
                            <label>Name:</label>
                            <input type="text" id="discount-name" placeholder="e.g., Welcome 10% Off" required>
                        </div>
                        <div class="form-group">
                            <label>Type:</label>
                            <select id="discount-type" required>
                                <option value="percentage">Percentage</option>
                                <option value="fixed">Fixed Amount</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Value:</label>
                            <input type="number" id="discount-value" step="0.01" placeholder="10.00" required>
                        </div>
                        <div class="form-group">
                            <label>Min Order Amount:</label>
                            <input type="number" id="min-order" step="0.01" placeholder="50.00">
                        </div>
                        <div class="form-group">
                            <label>Max Usage Per User:</label>
                            <input type="number" id="max-usage" placeholder="1">
                        </div>
                        <button type="submit" class="btn">Create Discount</button>
                    </form>
                </div>

                <!-- Test Discount Application -->
                <div class="card">
                    <h3>🧪 Test Discount Application</h3>
                    <form id="test-application-form">
                        <div class="form-group">
                            <label>User ID:</label>
                            <input type="number" id="test-user-id" placeholder="1" required>
                        </div>
                        <div class="form-group">
                            <label>Order Amount:</label>
                            <input type="number" id="test-order-amount" step="0.01" placeholder="100.00" required>
                        </div>
                        <div class="form-group">
                            <label>Order ID:</label>
                            <input type="text" id="test-order-id" placeholder="ORDER-123" required>
                        </div>
                        <button type="submit" class="btn">Test Application</button>
                    </form>
                    <div id="test-result" style="margin-top: 15px; padding: 10px; background: #f0f0f0; border-radius: 4px; display: none;"></div>
                </div>

                <!-- Recent Activity -->
                <div class="card">
                    <h3>📊 Recent Activity</h3>
                    <div id="recent-activity">
                        <p>Loading activity...</p>
                    </div>
                    <button class="btn" onclick="loadActivity()">Refresh</button>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <h3>⚡ Quick Actions</h3>
                <button class="btn btn-success" onclick="loadStats()">Refresh Statistics</button>
                <button class="btn btn-danger" onclick="cleanupData()">Clean Test Data</button>
                <a href="{{ config('app.url') }}/discounts" class="btn">Advanced Testing</a>
            </div>
        </div>
    </div>

    <script>
        // Get APP_URL from meta tag
        const APP_URL = document.querySelector('meta[name="app-url"]').getAttribute('content');
        
        // Force refresh cache
        console.log('Dashboard v2.0 loaded at:', new Date().toISOString());
        
        // Load initial data
        loadStats();
        loadDiscounts();
        loadActivity();

        // Create discount form
        document.getElementById('create-discount-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = {
                code: document.getElementById('discount-code').value,
                name: document.getElementById('discount-name').value,
                type: document.getElementById('discount-type').value,
                value: parseFloat(document.getElementById('discount-value').value),
                min_order_amount: parseFloat(document.getElementById('min-order').value) || null,
                max_usage_per_user: parseInt(document.getElementById('max-usage').value) || 1,
                is_active: true,
                priority: 1
            };

            try {
                const response = await fetch(`${APP_URL}/api/discounts`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(formData)
                });

                if (response.ok) {
                    alert('Discount created successfully!');
                    loadDiscounts();
                    loadStats();
                } else {
                    alert('Failed to create discount');
                }
            } catch (error) {
                alert('Error: ' + error.message);
            }
        });

        // Test application form
        document.getElementById('test-application-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const userId = document.getElementById('test-user-id').value;
            const orderAmount = parseFloat(document.getElementById('test-order-amount').value);
            const orderId = document.getElementById('test-order-id').value;

            try {
                const response = await fetch(`${APP_URL}/api/discounts/test-apply`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ user_id: userId, order_amount: orderAmount, order_id: orderId })
                });

                const result = await response.json();
                
                const resultDiv = document.getElementById('test-result');
                resultDiv.style.display = 'block';
                
                if (result.status === 'success') {
                    const data = result.result;
                    resultDiv.innerHTML = `
                        <h4>Test Result:</h4>
                        <p><strong>Original Amount:</strong> $${data.original_amount || 'N/A'}</p>
                        <p><strong>Discount Amount:</strong> $${data.discount_amount || 'N/A'}</p>
                        <p><strong>Final Amount:</strong> $${data.final_amount || 'N/A'}</p>
                        <p><strong>Applied Discounts:</strong> ${data.applied_discounts?.length || 0}</p>
                    `;
                } else {
                    resultDiv.innerHTML = `<h4>Error:</h4><p>${result.message}</p>`;
                }
            } catch (error) {
                alert('Error: ' + error.message);
            }
        });

        async function loadStats() {
            try {
                const response = await fetch(`${APP_URL}/discount-test/stats`);
                const data = await response.json();
                
                if (data.status === 'success') {
                    document.getElementById('total-discounts').textContent = data.stats.total_discounts;
                    document.getElementById('active-discounts').textContent = data.stats.active_discounts;
                    document.getElementById('user-assignments').textContent = data.stats.total_user_discounts;
                    document.getElementById('audit-records').textContent = data.stats.total_audit_records;
                }
            } catch (error) {
                console.error('Failed to load stats:', error);
            }
        }

        async function loadDiscounts() {
            try {
                const response = await fetch(`${APP_URL}/api/discounts`);
                const discounts = await response.json();
                
                const container = document.getElementById('discounts-list');
                container.innerHTML = '';
                
                discounts.forEach(discount => {
                    const discountDiv = document.createElement('div');
                    discountDiv.className = 'discount-item';
                    discountDiv.innerHTML = `
                        <div class="discount-code">${discount.code}</div>
                        <div>${discount.name}</div>
                        <div>
                            <span class="discount-amount">${discount.value}${discount.type === 'percentage' ? '%' : ''}</span>
                            <span class="discount-type">${discount.type}</span>
                        </div>
                        <div>Min Order: $${discount.min_order_amount || 0}</div>
                        <div>Max Usage: ${discount.max_usage_per_user} per user</div>
                        <div class="${discount.is_active ? 'status-active' : 'status-inactive'}">
                            ${discount.is_active ? 'Active' : 'Inactive'}
                        </div>
                    `;
                    container.appendChild(discountDiv);
                });
            } catch (error) {
                document.getElementById('discounts-list').innerHTML = '<p>Error loading discounts</p>';
            }
        }

        async function loadActivity() {
            try {
                const response = await fetch(`${APP_URL}/api/discounts/activity`);
                const activity = await response.json();
                
                const container = document.getElementById('recent-activity');
                container.innerHTML = '';
                
                activity.forEach(item => {
                    const activityDiv = document.createElement('div');
                    activityDiv.innerHTML = `
                        <div><strong>${item.action}</strong> - User ${item.user_id}</div>
                        <div>Discount: ${item.discount_code}</div>
                        <div>Amount: $${item.amount || 'N/A'}</div>
                        <div>Time: ${item.created_at}</div>
                        <hr>
                    `;
                    container.appendChild(activityDiv);
                });
            } catch (error) {
                document.getElementById('recent-activity').innerHTML = '<p>Error loading activity</p>';
            }
        }


        async function cleanupData() {
            if (!confirm('Are you sure you want to clean up all test data?')) {
                return;
            }
            
            try {
                console.log('Starting cleanup...');
                const response = await fetch(`${APP_URL}/discount-test/cleanup?t=` + Date.now(), { 
                    method: 'GET',
                    cache: 'no-cache'
                });
                
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const responseText = await response.text();
                console.log('Raw response:', responseText);
                
                // Check if response is HTML (error page)
                if (responseText.trim().startsWith('<!DOCTYPE') || responseText.trim().startsWith('<html')) {
                    throw new Error('Server returned HTML instead of JSON. This might be a routing or server error.');
                }
                
                const result = JSON.parse(responseText);
                console.log('Parsed result:', result);
                
                if (result.status === 'success') {
                    alert('Data cleaned up successfully!');
                    loadStats();
                    loadDiscounts();
                } else {
                    alert('Cleanup failed: ' + result.message);
                }
            } catch (error) {
                console.error('Cleanup error:', error);
                alert('Cleanup failed: ' + error.message);
            }
        }

    </script>
</body>
</html>
