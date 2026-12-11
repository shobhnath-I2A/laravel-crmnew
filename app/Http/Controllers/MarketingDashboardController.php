<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Lead;
use Illuminate\Http\Request;

class MarketingDashboardController extends Controller
{
    public function legacy(Request $request)
    {
        abort_unless($request->query('ga') === 'maketing-dashboard', 404);

        return $this->index();
    }

    public function index()
    {
        $now = now();
        $monthStart = $now->copy()->startOfMonth();
        $previousMonthStart = $monthStart->copy()->subMonth();

        $campaignCount = Campaign::query()
            ->where('created_at', '>=', $monthStart)
            ->where('created_at', '<=', $now)
            ->count();

        $previousCampaignCount = Campaign::query()
            ->where('created_at', '>=', $previousMonthStart)
            ->where('created_at', '<', $monthStart)
            ->count();

        $leadCount = Lead::query()
            ->where('created_at', '>=', $monthStart)
            ->where('created_at', '<=', $now)
            ->count();

        if ($previousCampaignCount === 0) {
            $campaignChangeLabel = $campaignCount > 0 ? 'New' : '0%';
            $campaignTrend = $campaignCount > 0 ? 'up' : 'steady';
        } else {
            $campaignChange = (int) round(
                (($campaignCount - $previousCampaignCount) / $previousCampaignCount) * 100
            );
            $campaignChangeLabel = abs($campaignChange) . '%';
            $campaignTrend = $campaignChange > 0
                ? 'up'
                : ($campaignChange < 0 ? 'down' : 'steady');
        }

        return view('marketing.marketing-dashboard', [
            'campaignChangeLabel' => $campaignChangeLabel,
            'campaignCount' => $campaignCount,
            'campaignTrend' => $campaignTrend,
            'leadCount' => $leadCount,
            'monthName' => $monthStart->format('F'),
        ]);
    }
}
