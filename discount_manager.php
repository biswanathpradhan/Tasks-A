<?php

require_once 'vendor/autoload.php';

use LaravelDiscounts\Services\DiscountService;
use LaravelDiscounts\Models\Discount;
use LaravelDiscounts\Models\UserDiscount;
use LaravelDiscounts\Models\DiscountAudit;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Laravel Discounts Manager ===\n\n";

$service = new DiscountService();

// Clean up existing data first
echo "0. Cleaning up existing data...\n";
DiscountAudit::query()->delete();
UserDiscount::query()->delete();
Discount::query()->delete();
echo "✓ Data cleaned up\n\n";

// 1. CREATE DISCOUNTS
echo "1. Creating Discounts...\n";

// Percentage discount
$percentageDiscount = Discount::create([
    'code' => 'WELCOME10_' . time(),
    'name' => 'Welcome 10% Off',
    'description' => '10% discount for new customers',
    'type' => 'percentage',
    'value' => 10.0,
    'min_order_amount' => 50.0,
    'max_discount_amount' => 20.0,
    'max_usage_per_user' => 1,
    'is_active' => true,
    'priority' => 1
]);
echo "✓ Created percentage discount: {$percentageDiscount->code}\n";

// Fixed amount discount
$fixedDiscount = Discount::create([
    'code' => 'SAVE5_' . time(),
    'name' => 'Save $5',
    'description' => '$5 off any order',
    'type' => 'fixed',
    'value' => 5.0,
    'min_order_amount' => 25.0,
    'max_usage_per_user' => 2,
    'is_active' => true,
    'priority' => 2
]);
echo "✓ Created fixed discount: {$fixedDiscount->code}\n";

// High priority discount
$priorityDiscount = Discount::create([
    'code' => 'VIP15_' . time(),
    'name' => 'VIP 15% Off',
    'description' => '15% off for VIP customers',
    'type' => 'percentage',
    'value' => 15.0,
    'min_order_amount' => 100.0,
    'max_usage_per_user' => 1,
    'is_active' => true,
    'priority' => 10
]);
echo "✓ Created priority discount: {$priorityDiscount->code}\n\n";

// 2. ASSIGN DISCOUNTS TO USERS
echo "2. Assigning Discounts to Users...\n";

// Assign to user 1
$user1Discount1 = $service->assign(1, $percentageDiscount->id, ['source' => 'welcome_email']);
$user1Discount2 = $service->assign(1, $fixedDiscount->id, ['source' => 'promotion']);
echo "✓ Assigned discounts to User 1\n";

// Assign to user 2
$user2Discount1 = $service->assign(2, $priorityDiscount->id, ['source' => 'vip_program']);
echo "✓ Assigned VIP discount to User 2\n\n";

// 3. CHECK ELIGIBILITY
echo "3. Checking Eligibility...\n";

$user1Eligible = $service->eligibleFor(1, 100.0);
$user2Eligible = $service->eligibleFor(2, 150.0);

echo "User 1 eligible discounts for $100 order: " . count($user1Eligible) . "\n";
echo "User 2 eligible discounts for $150 order: " . count($user2Eligible) . "\n\n";

// 4. APPLY DISCOUNTS
echo "4. Applying Discounts...\n";

// Apply to user 1's order
$user1Result = $service->apply(1, 100.0, 'ORDER-001');
echo "User 1 Order ($100):\n";
echo "  Original: \${$user1Result['original_amount']}\n";
echo "  Discount: \${$user1Result['discount_amount']}\n";
echo "  Final: \${$user1Result['final_amount']}\n";
echo "  Applied: " . count($user1Result['applied_discounts']) . " discounts\n\n";

// Apply to user 2's order
$user2Result = $service->apply(2, 150.0, 'ORDER-002');
echo "User 2 Order ($150):\n";
echo "  Original: \${$user2Result['original_amount']}\n";
echo "  Discount: \${$user2Result['discount_amount']}\n";
echo "  Final: \${$user2Result['final_amount']}\n";
echo "  Applied: " . count($user2Result['applied_discounts']) . " discounts\n\n";

// 5. UPDATE DISCOUNT
echo "5. Updating Discount...\n";
$percentageDiscount->update([
    'value' => 15.0,  // Changed from 10% to 15%
    'name' => 'Welcome 15% Off'
]);
echo "✓ Updated percentage discount to 15%\n\n";

// 6. DEACTIVATE DISCOUNT
echo "6. Deactivating Discount...\n";
$fixedDiscount->update(['is_active' => false]);
echo "✓ Deactivated fixed discount\n\n";

// 7. REVOKE DISCOUNT
echo "7. Revoking Discount...\n";
$revoked = $service->revoke(1, $percentageDiscount->id, ['reason' => 'user_request']);
echo "✓ Revoked discount from User 1: " . ($revoked ? 'Yes' : 'No') . "\n\n";

// 8. CHECK DISCOUNT AMOUNTS
echo "8. Checking Discount Amounts...\n";

// Show all discounts with their details
$allDiscounts = Discount::all();
foreach ($allDiscounts as $discount) {
    echo "Discount: {$discount->code} ({$discount->name})\n";
    echo "  Type: {$discount->type}\n";
    echo "  Value: {$discount->value}" . ($discount->type === 'percentage' ? '%' : '') . "\n";
    echo "  Min Order: \${$discount->min_order_amount}\n";
    echo "  Max Usage: {$discount->max_usage_per_user} per user\n";
    echo "  Active: " . ($discount->is_active ? 'Yes' : 'No') . "\n";
    echo "  Priority: {$discount->priority}\n\n";
}

// 9. AUDIT LOGS
echo "9. Audit Logs...\n";
$recentAudits = DiscountAudit::with('discount')
    ->orderBy('created_at', 'desc')
    ->limit(5)
    ->get();

foreach ($recentAudits as $audit) {
    echo "{$audit->action}: User {$audit->user_id}, ";
    if ($audit->discount) {
        echo "Discount {$audit->discount->code}";
    }
    if ($audit->discount_amount) {
        echo ", Amount: \${$audit->discount_amount}";
    }
    echo " ({$audit->created_at->format('Y-m-d H:i:s')})\n";
}

echo "\n";

// 10. STATISTICS
echo "10. Statistics...\n";
echo "Total Discounts: " . Discount::count() . "\n";
echo "Active Discounts: " . Discount::where('is_active', true)->count() . "\n";
echo "User Assignments: " . UserDiscount::count() . "\n";
echo "Active Assignments: " . UserDiscount::where('is_active', true)->count() . "\n";
echo "Audit Records: " . DiscountAudit::count() . "\n";

echo "\n🎉 Discount management completed successfully!\n";
