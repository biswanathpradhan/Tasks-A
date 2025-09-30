<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use LaravelDiscounts\Services\DiscountService;
use LaravelDiscounts\Models\Discount;
use LaravelDiscounts\Models\UserDiscount;
use LaravelDiscounts\Models\DiscountAudit;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\DB;

class DiscountTestController extends Controller
{
    protected DiscountService $discountService;

    public function __construct(DiscountService $discountService)
    {
        $this->discountService = $discountService;
    }

    /**
     * Test the discount package functionality
     */
    public function testDiscounts()
    {
        try {
            // 1. Create test discounts
            $discounts = $this->createTestDiscounts();
            
            // 2. Test assignment
            $assignmentResults = $this->testAssignment($discounts);
            
            // 3. Test eligibility
            $eligibilityResults = $this->testEligibility();
            
            // 4. Test application
            $applicationResults = $this->testApplication();
            
            // 5. Test revocation
            $revocationResults = $this->testRevocation();
            
            // 6. Test audit logging
            $auditResults = $this->testAuditLogging();

            return response()->json([
                'status' => 'success',
                'message' => 'Discount package test completed successfully',
                'results' => [
                    'discounts_created' => $discounts,
                    'assignment' => $assignmentResults,
                    'eligibility' => $eligibilityResults,
                    'application' => $applicationResults,
                    'revocation' => $revocationResults,
                    'audit_logging' => $auditResults
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Test failed: ' . $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    /**
     * Create test discounts
     */
    private function createTestDiscounts()
    {
        $discounts = [];

        // Percentage discount
        $percentageDiscount = Discount::create([
            'code' => 'TEST10_' . time() . '_' . rand(1000, 9999),
            'name' => 'Test 10% Discount',
            'description' => '10% off for testing',
            'type' => 'percentage',
            'value' => 10.0,
            'min_order_amount' => 50.0,
            'max_discount_amount' => 20.0,
            'max_usage_per_user' => 2,
            'is_active' => true,
            'priority' => 1
        ]);

        // Fixed amount discount
        $fixedDiscount = Discount::create([
            'code' => 'TEST5_' . time() . '_' . rand(1000, 9999),
            'name' => 'Test $5 Discount',
            'description' => '$5 off for testing',
            'type' => 'fixed',
            'value' => 5.0,
            'min_order_amount' => 25.0,
            'max_usage_per_user' => 1,
            'is_active' => true,
            'priority' => 2
        ]);

        // High priority discount
        $priorityDiscount = Discount::create([
            'code' => 'PRIORITY15_' . time() . '_' . rand(1000, 9999),
            'name' => 'Priority 15% Discount',
            'description' => '15% off with high priority',
            'type' => 'percentage',
            'value' => 15.0,
            'min_order_amount' => 100.0,
            'max_usage_per_user' => 1,
            'is_active' => true,
            'priority' => 10
        ]);

        return [
            'percentage' => $percentageDiscount,
            'fixed' => $fixedDiscount,
            'priority' => $priorityDiscount
        ];
    }

    /**
     * Test discount assignment
     */
    private function testAssignment($discounts)
    {
        $userId = 1;
        $results = [];

        // Assign percentage discount
        $userDiscount1 = $this->discountService->assign($userId, $discounts['percentage']->id, ['source' => 'test']);
        $results['percentage_assigned'] = [
            'user_discount_id' => $userDiscount1->id,
            'user_id' => $userDiscount1->user_id,
            'discount_id' => $userDiscount1->discount_id,
            'is_active' => $userDiscount1->is_active
        ];

        // Assign fixed discount
        $userDiscount2 = $this->discountService->assign($userId, $discounts['fixed']->id, ['source' => 'test']);
        $results['fixed_assigned'] = [
            'user_discount_id' => $userDiscount2->id,
            'user_id' => $userDiscount2->user_id,
            'discount_id' => $userDiscount2->discount_id,
            'is_active' => $userDiscount2->is_active
        ];

        // Try to assign same discount again (should return existing)
        $userDiscount1Again = $this->discountService->assign($userId, $discounts['percentage']->id);
        $results['duplicate_assignment'] = [
            'same_instance' => $userDiscount1->id === $userDiscount1Again->id,
            'message' => 'Duplicate assignment returned existing user discount'
        ];

        return $results;
    }

    /**
     * Test discount eligibility
     */
    private function testEligibility()
    {
        $userId = 1;
        $results = [];

        // Test with different order amounts
        $orderAmounts = [25, 50, 75, 100, 150];
        
        foreach ($orderAmounts as $amount) {
            $eligibleDiscounts = $this->discountService->eligibleFor($userId, $amount);
            $results["order_amount_{$amount}"] = [
                'amount' => $amount,
                'eligible_count' => count($eligibleDiscounts),
                'eligible_discounts' => array_map(function($discount) {
                    return [
                        'discount_id' => $discount['discount']['id'],
                        'code' => $discount['discount']['code'],
                        'name' => $discount['discount']['name'],
                        'type' => $discount['discount']['type'],
                        'value' => $discount['discount']['value']
                    ];
                }, $eligibleDiscounts)
            ];
        }

        return $results;
    }

    /**
     * Test discount application
     */
    private function testApplication()
    {
        $userId = 1;
        $results = [];

        // Test with different order amounts
        $testOrders = [
            ['amount' => 60, 'order_id' => 'ORDER-001'],
            ['amount' => 100, 'order_id' => 'ORDER-002'],
            ['amount' => 150, 'order_id' => 'ORDER-003']
        ];

        foreach ($testOrders as $order) {
            $result = $this->discountService->apply($userId, $order['amount'], $order['order_id'], ['test' => true]);
            
            $results["order_{$order['order_id']}"] = [
                'order_id' => $order['order_id'],
                'original_amount' => $result['original_amount'],
                'discount_amount' => $result['discount_amount'],
                'final_amount' => $result['final_amount'],
                'applied_discounts_count' => count($result['applied_discounts']),
                'applied_discounts' => $result['applied_discounts']
            ];
        }

        return $results;
    }

    /**
     * Test discount revocation
     */
    private function testRevocation()
    {
        $userId = 1;
        $results = [];

        // Get a user discount to revoke
        $userDiscount = UserDiscount::where('user_id', $userId)->first();
        
        if ($userDiscount) {
            $revoked = $this->discountService->revoke($userId, $userDiscount->discount_id, ['reason' => 'test_revocation']);
            
            $results['revocation'] = [
                'user_discount_id' => $userDiscount->id,
                'discount_id' => $userDiscount->discount_id,
                'revoked' => $revoked,
                'is_active_after' => $userDiscount->fresh()->is_active
            ];
        }

        return $results;
    }

    /**
     * Test audit logging
     */
    private function testAuditLogging()
    {
        $results = [];

        // Count audit records by action
        $auditCounts = DiscountAudit::selectRaw('action, COUNT(*) as count')
            ->groupBy('action')
            ->get()
            ->pluck('count', 'action');

        $results['audit_counts'] = $auditCounts;

        // Get recent audit records
        $recentAudits = DiscountAudit::with(['discount', 'userDiscount'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($audit) {
                return [
                    'id' => $audit->id,
                    'action' => $audit->action,
                    'user_id' => $audit->user_id,
                    'discount_id' => $audit->discount_id,
                    'original_amount' => $audit->original_amount,
                    'discount_amount' => $audit->discount_amount,
                    'final_amount' => $audit->final_amount,
                    'order_id' => $audit->order_id,
                    'created_at' => $audit->created_at->toDateTimeString()
                ];
            });

        $results['recent_audits'] = $recentAudits;

        return $results;
    }

    /**
     * Clean up test data
     */
    public function cleanup()
    {
        try {
            DB::transaction(function() {
                // Delete in reverse order due to foreign key constraints
                DiscountAudit::query()->delete();
                UserDiscount::query()->delete();
                Discount::query()->delete();
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Test data cleaned up successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Cleanup failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show discount statistics
     */
    public function stats()
    {
        try {
            $stats = [
                'total_discounts' => Discount::count(),
                'active_discounts' => Discount::where('is_active', true)->count(),
                'total_user_discounts' => UserDiscount::count(),
                'active_user_discounts' => UserDiscount::where('is_active', true)->count(),
                'total_audit_records' => DiscountAudit::count(),
                'audit_by_action' => DiscountAudit::selectRaw('action, COUNT(*) as count')
                    ->groupBy('action')
                    ->get()
                    ->pluck('count', 'action'),
                'recent_activity' => DiscountAudit::with('discount')
                    ->orderBy('created_at', 'desc')
                    ->limit(10)
                    ->get()
                    ->map(function($audit) {
                        return [
                            'action' => $audit->action,
                            'discount_code' => $audit->discount->code ?? 'N/A',
                            'user_id' => $audit->user_id,
                            'amount' => $audit->discount_amount,
                            'created_at' => $audit->created_at->diffForHumans()
                        ];
                    })
            ];

            return response()->json([
                'status' => 'success',
                'stats' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get stats: ' . $e->getMessage()
            ], 500);
        }
    }
}
