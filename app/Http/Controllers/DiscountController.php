<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use LaravelDiscounts\Models\Discount;
use LaravelDiscounts\Models\UserDiscount;
use LaravelDiscounts\Models\DiscountAudit;
use LaravelDiscounts\Services\DiscountService;

class DiscountController extends Controller
{
    protected DiscountService $discountService;

    public function __construct(DiscountService $discountService)
    {
        $this->discountService = $discountService;
    }

    /**
     * Get all discounts
     */
    public function index()
    {
        try {
            $discounts = Discount::orderBy('created_at', 'desc')->get();
            return response()->json($discounts);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Create a new discount
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'code' => 'required|string|unique:discounts,code',
                'name' => 'required|string',
                'type' => 'required|in:percentage,fixed',
                'value' => 'required|numeric|min:0',
                'min_order_amount' => 'nullable|numeric|min:0',
                'max_usage_per_user' => 'nullable|integer|min:1',
                'is_active' => 'boolean',
                'priority' => 'nullable|integer|min:0'
            ]);

            $discount = Discount::create($validated);
            
            return response()->json([
                'status' => 'success',
                'message' => 'Discount created successfully',
                'discount' => $discount
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create discount: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get discount by ID
     */
    public function show($id)
    {
        try {
            $discount = Discount::findOrFail($id);
            return response()->json($discount);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }
    }

    /**
     * Update discount
     */
    public function update(Request $request, $id)
    {
        try {
            $discount = Discount::findOrFail($id);
            
            $validated = $request->validate([
                'name' => 'sometimes|string',
                'type' => 'sometimes|in:percentage,fixed',
                'value' => 'sometimes|numeric|min:0',
                'min_order_amount' => 'nullable|numeric|min:0',
                'max_usage_per_user' => 'nullable|integer|min:1',
                'is_active' => 'sometimes|boolean',
                'priority' => 'nullable|integer|min:0'
            ]);

            $discount->update($validated);
            
            return response()->json([
                'status' => 'success',
                'message' => 'Discount updated successfully',
                'discount' => $discount
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update discount: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete discount
     */
    public function destroy($id)
    {
        try {
            $discount = Discount::findOrFail($id);
            $discount->delete();
            
            return response()->json([
                'status' => 'success',
                'message' => 'Discount deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete discount: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get recent activity
     */
    public function activity()
    {
        try {
            $activity = DiscountAudit::with('discount')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
                ->map(function($audit) {
                    return [
                        'action' => $audit->action,
                        'user_id' => $audit->user_id,
                        'discount_code' => $audit->discount->code ?? 'N/A',
                        'amount' => $audit->discount_amount,
                        'created_at' => $audit->created_at->diffForHumans()
                    ];
                });

            return response()->json($activity);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Test discount application
     */
    public function testApply(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_id' => 'required|integer',
                'order_amount' => 'required|numeric|min:0',
                'order_id' => 'required|string'
            ]);

            $result = $this->discountService->apply(
                $validated['user_id'],
                $validated['order_amount'],
                $validated['order_id']
            );

            return response()->json([
                'status' => 'success',
                'result' => $result
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to apply discount: ' . $e->getMessage()
            ], 500);
        }
    }
}
