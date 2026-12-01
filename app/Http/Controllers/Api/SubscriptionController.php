<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    /**
     * Resolve the current authenticated user (Sanctum token or Web session).
     */
    protected function resolveUser(Request $request): ?User
    {
        return $request->user('sanctum')
            ?? $request->user('web')
            ?? $request->user()
            ?? auth()->guard('web')->user()
            ?? auth()->user();
    }

    /**
     * List all subscriptions for user with optional filtering.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);

        if (! $user) {
            if ($request->bearerToken()) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }
            return response()->json([], 200);
        }

        $query = Subscription::where('user_id', $user->id);

        // Filter by category
        if ($request->filled('category') && $request->category !== 'All') {
            $query->where('category', $request->category);
        }

        // Filter by status (active / inactive / all)
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Search by name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $subscriptions = $query->orderBy('created_at', 'desc')->get();

        return response()->json($subscriptions);
    }

    /**
     * Show a single subscription.
     */
    public function show(Request $request, Subscription $subscription): JsonResponse
    {
        $user = $this->resolveUser($request);

        if (! $user || $subscription->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($subscription);
    }

    /**
     * Add a new subscription.
     */
    public function store(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);

        if (! $user) {
            return response()->json(['message' => 'User not found'], 401);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'category' => 'nullable|string|max:100',
            'billing_cycle' => 'nullable|string|max:50',
            'billingCycle' => 'nullable|string|max:50',
            'renewal_date' => 'nullable|date',
            'renewalDate' => 'nullable|date',
            'next_billing_date' => 'nullable|date',
            'is_active' => 'nullable|boolean',
            'isActive' => 'nullable|boolean',
            'remind_days_before' => 'nullable|integer|min:0',
            'remindDaysBefore' => 'nullable|integer|min:0',
            'payment_method' => 'nullable|string|max:255',
            'paymentMethod' => 'nullable|string|max:255',
            'card_color' => 'nullable|string|max:50',
            'cardColor' => 'nullable|string|max:50',
            'icon_color' => 'nullable|string|max:50',
            'iconColor' => 'nullable|string|max:50',
            'logo_type' => 'nullable|string|max:50',
            'logoType' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $renewalDate = $validated['renewal_date']
            ?? $validated['renewalDate']
            ?? $validated['next_billing_date']
            ?? Carbon::now()->addMonth()->format('Y-m-d');

        $subscription = Subscription::create([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'price' => $validated['price'],
            'currency' => $validated['currency'] ?? 'USD',
            'category' => $validated['category'] ?? 'Entertainment',
            'billing_cycle' => $validated['billing_cycle'] ?? $validated['billingCycle'] ?? 'monthly',
            'renewal_date' => $renewalDate,
            'next_billing_date' => $renewalDate,
            'is_active' => $validated['is_active'] ?? $validated['isActive'] ?? true,
            'remind_days_before' => $validated['remind_days_before'] ?? $validated['remindDaysBefore'] ?? 3,
            'payment_method' => $validated['payment_method'] ?? $validated['paymentMethod'] ?? 'Visa •••• 4242',
            'card_color' => $validated['card_color'] ?? $validated['cardColor'] ?? '#F7D267',
            'icon_color' => $validated['icon_color'] ?? $validated['iconColor'] ?? '#6366f1',
            'logo_type' => $validated['logo_type'] ?? $validated['logoType'] ?? 'generic',
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json($subscription, 201);
    }

    /**
     * Update an existing subscription.
     */
    public function update(Request $request, Subscription $subscription): JsonResponse
    {
        $user = $this->resolveUser($request);

        if (! $user || $subscription->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0',
            'currency' => 'nullable|string|max:10',
            'category' => 'nullable|string|max:100',
            'billing_cycle' => 'nullable|string|max:50',
            'billingCycle' => 'nullable|string|max:50',
            'renewal_date' => 'nullable|date',
            'renewalDate' => 'nullable|date',
            'next_billing_date' => 'nullable|date',
            'is_active' => 'nullable|boolean',
            'isActive' => 'nullable|boolean',
            'remind_days_before' => 'nullable|integer|min:0',
            'remindDaysBefore' => 'nullable|integer|min:0',
            'payment_method' => 'nullable|string|max:255',
            'paymentMethod' => 'nullable|string|max:255',
            'card_color' => 'nullable|string|max:50',
            'cardColor' => 'nullable|string|max:50',
            'icon_color' => 'nullable|string|max:50',
            'iconColor' => 'nullable|string|max:50',
            'logo_type' => 'nullable|string|max:50',
            'logoType' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        $updateData = [];

        if (isset($validated['name'])) {
            $updateData['name'] = $validated['name'];
        }
        if (isset($validated['price'])) {
            $updateData['price'] = $validated['price'];
        }
        if (isset($validated['currency'])) {
            $updateData['currency'] = $validated['currency'];
        }
        if (isset($validated['category'])) {
            $updateData['category'] = $validated['category'];
        }
        if (isset($validated['billing_cycle']) || isset($validated['billingCycle'])) {
            $updateData['billing_cycle'] = $validated['billing_cycle'] ?? $validated['billingCycle'];
        }
        if (isset($validated['renewal_date']) || isset($validated['renewalDate']) || isset($validated['next_billing_date'])) {
            $date = $validated['renewal_date'] ?? $validated['renewalDate'] ?? $validated['next_billing_date'];
            $updateData['renewal_date'] = $date;
            $updateData['next_billing_date'] = $date;
        }
        if (isset($validated['is_active']) || isset($validated['isActive'])) {
            $updateData['is_active'] = $validated['is_active'] ?? $validated['isActive'];
        }
        if (isset($validated['remind_days_before']) || isset($validated['remindDaysBefore'])) {
            $updateData['remind_days_before'] = $validated['remind_days_before'] ?? $validated['remindDaysBefore'];
        }
        if (isset($validated['payment_method']) || isset($validated['paymentMethod'])) {
            $updateData['payment_method'] = $validated['payment_method'] ?? $validated['paymentMethod'];
        }
        if (isset($validated['card_color']) || isset($validated['cardColor'])) {
            $updateData['card_color'] = $validated['card_color'] ?? $validated['cardColor'];
        }
        if (isset($validated['icon_color']) || isset($validated['iconColor'])) {
            $updateData['icon_color'] = $validated['icon_color'] ?? $validated['iconColor'];
        }
        if (isset($validated['logo_type']) || isset($validated['logoType'])) {
            $updateData['logo_type'] = $validated['logo_type'] ?? $validated['logoType'];
        }
        if (array_key_exists('notes', $validated)) {
            $updateData['notes'] = $validated['notes'];
        }

        $subscription->update($updateData);

        return response()->json($subscription->fresh());
    }

    /**
     * Quick toggle active / inactive.
     */
    public function toggleActive(Request $request, Subscription $subscription): JsonResponse
    {
        $user = $this->resolveUser($request);

        if (! $user || $subscription->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $subscription->is_active = ! $subscription->is_active;
        $subscription->save();

        return response()->json([
            'message' => 'Status updated successfully',
            'subscription' => $subscription,
        ]);
    }

    /**
     * Delete a subscription.
     */
    public function destroy(Request $request, Subscription $subscription): JsonResponse
    {
        $user = $this->resolveUser($request);

        if (! $user || $subscription->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $subscription->delete();

        return response()->json([
            'message' => 'Subscription deleted successfully',
            'id' => $subscription->id,
        ]);
    }

    /**
     * Aggregated statistics for monthly insights.
     */
    public function stats(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);

        if (! $user) {
            return response()->json([
                'monthlyTotal' => 0,
                'yearlyTotal' => 0,
                'activeCount' => 0,
                'totalCount' => 0,
                'categories' => [],
            ]);
        }

        $subs = Subscription::where('user_id', $user->id)->get();

        $monthlyTotal = 0;
        foreach ($subs->where('is_active', true) as $s) {
            if ($s->billing_cycle === 'yearly') {
                $monthlyTotal += ($s->price / 12);
            } elseif ($s->billing_cycle === 'weekly') {
                $monthlyTotal += ($s->price * 4.33);
            } else {
                $monthlyTotal += $s->price;
            }
        }

        $yearlyTotal = $monthlyTotal * 12;

        $categories = [];
        $grouped = $subs->where('is_active', true)->groupBy('category');
        foreach ($grouped as $catName => $items) {
            $catMonthly = 0;
            foreach ($items as $item) {
                if ($item->billing_cycle === 'yearly') {
                    $catMonthly += ($item->price / 12);
                } elseif ($item->billing_cycle === 'weekly') {
                    $catMonthly += ($item->price * 4.33);
                } else {
                    $catMonthly += $item->price;
                }
            }
            $percentage = $monthlyTotal > 0 ? round(($catMonthly / $monthlyTotal) * 100) : 0;
            $categories[] = [
                'name' => $catName,
                'count' => $items->count(),
                'total' => round($catMonthly, 2),
                'percentage' => $percentage,
            ];
        }

        usort($categories, fn ($a, $b) => $b['total'] <=> $a['total']);

        return response()->json([
            'monthlyTotal' => round($monthlyTotal, 2),
            'yearlyTotal' => round($yearlyTotal, 2),
            'activeCount' => $subs->where('is_active', true)->count(),
            'totalCount' => $subs->count(),
            'categories' => $categories,
        ]);
    }
}
