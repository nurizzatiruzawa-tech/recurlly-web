<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriptionViewController extends Controller
{
    /**
     * Dashboard / Home screen.
     */
    public function home(Request $request): View
    {
        $user = $request->user();
        $subscriptions = $user ? $user->subscriptions()->orderBy('created_at', 'desc')->get() : collect();

        $monthlySpend = 0;
        foreach ($subscriptions->where('is_active', true) as $s) {
            if ($s->billing_cycle === 'yearly') {
                $monthlySpend += ($s->price / 12);
            } elseif ($s->billing_cycle === 'weekly') {
                $monthlySpend += ($s->price * 4.33);
            } else {
                $monthlySpend += $s->price;
            }
        }

        $upcoming = $subscriptions->where('is_active', true)
            ->sortBy('days_left')
            ->values()
            ->take(4);

        return view('dashboard', [
            'subscriptions' => $subscriptions,
            'monthlySpend' => round($monthlySpend, 2),
            'upcoming' => $upcoming,
            'activeCount' => $subscriptions->where('is_active', true)->count(),
        ]);
    }

    /**
     * Subscriptions list & manager.
     */
    public function subscriptions(Request $request): View
    {
        $user = $request->user();
        $subscriptions = $user ? $user->subscriptions()->orderBy('created_at', 'desc')->get() : collect();

        return view('subscriptions.index', [
            'subscriptions' => $subscriptions,
        ]);
    }

    /**
     * Explore Popular Apps & Plans.
     */
    public function explore(): View
    {
        return view('explore');
    }

    /**
     * Monthly Analytics & Insights.
     */
    public function insights(Request $request): View
    {
        $user = $request->user();
        $subscriptions = $user ? $user->subscriptions()->orderBy('created_at', 'desc')->get() : collect();

        $monthlySpend = 0;
        foreach ($subscriptions->where('is_active', true) as $s) {
            if ($s->billing_cycle === 'yearly') {
                $monthlySpend += ($s->price / 12);
            } elseif ($s->billing_cycle === 'weekly') {
                $monthlySpend += ($s->price * 4.33);
            } else {
                $monthlySpend += $s->price;
            }
        }

        $yearlyEstimate = $monthlySpend * 12;

        $categories = [];
        $grouped = $subscriptions->where('is_active', true)->groupBy('category');
        foreach ($grouped as $catName => $items) {
            $catTotal = 0;
            foreach ($items as $item) {
                if ($item->billing_cycle === 'yearly') {
                    $catTotal += ($item->price / 12);
                } elseif ($item->billing_cycle === 'weekly') {
                    $catTotal += ($item->price * 4.33);
                } else {
                    $catTotal += $item->price;
                }
            }
            $percentage = $monthlySpend > 0 ? round(($catTotal / $monthlySpend) * 100) : 0;
            $categories[] = [
                'name' => $catName,
                'count' => $items->count(),
                'total' => round($catTotal, 2),
                'percentage' => $percentage,
            ];
        }

        usort($categories, fn ($a, $b) => $b['total'] <=> $a['total']);

        $topSpenders = $subscriptions->where('is_active', true)
            ->sortByDesc(fn ($s) => $s->billing_cycle === 'yearly' ? $s->price / 12 : $s->price)
            ->values()
            ->take(3);

        return view('insights', [
            'monthlySpend' => round($monthlySpend, 2),
            'yearlyEstimate' => round($yearlyEstimate, 2),
            'categories' => $categories,
            'topSpenders' => $topSpenders,
            'activeCount' => $subscriptions->where('is_active', true)->count(),
        ]);
    }

    /**
     * Settings & Preferences.
     */
    public function settings(Request $request): View
    {
        return view('settings', [
            'user' => $request->user(),
        ]);
    }


}
