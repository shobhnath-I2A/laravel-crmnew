<?php
namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\ClientGroup;
use App\Models\EmailTemplate;
use App\Models\LandingPage;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::latest()->paginate(10);

        return view('marketing.marketing-dashboard', compact('campaigns'));
    }

    public function create()
    {
        $clientGroups = ClientGroup::all();
        $emailTemplates = EmailTemplate::all();
        $landingPages = LandingPage::all();

        return view('campaigns.create', compact(
            'clientGroups',
            'emailTemplates',
            'landingPages'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'campaign_name' => 'required|string|max:255',
            'campaign_type' => 'required',
            'client_group_id' => 'nullable|exists:client_groups,id',
            'email_template_id' => 'nullable|exists:email_templates,id',
            'landing_page_id' => 'nullable|exists:landing_pages,id',
            'subject' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'schedule_date' => 'nullable|date',
            'status' => 'required|in:draft,scheduled,running,completed,cancelled',
        ]);

        Campaign::create($validated);

        return redirect()
            ->route('campaigns.index')
            ->with('success', 'Campaign created successfully!');
    }

    public function edit(Campaign $campaign)
    {
        $clientGroups = ClientGroup::all();
        $emailTemplates = EmailTemplate::all();
        $landingPages = LandingPage::all();

        return view('campaigns.edit', compact(
            'campaign',
            'clientGroups',
            'emailTemplates',
            'landingPages'
        ));
    }

    public function update(Request $request, Campaign $campaign)
    {
        $validated = $request->validate([
            'campaign_name' => 'required|string|max:255',
            'campaign_type' => 'required',
            'client_group_id' => 'nullable|exists:client_groups,id',
            'email_template_id' => 'nullable|exists:email_templates,id',
            'landing_page_id' => 'nullable|exists:landing_pages,id',
            'subject' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'schedule_date' => 'nullable|date',
            'status' => 'required|in:draft,scheduled,running,completed,cancelled',
        ]);

        $campaign->update($validated);

        return redirect()
            ->route('campaigns.index')
            ->with('success', 'Campaign updated successfully!');
    }

    public function destroy(Campaign $campaign)
    {
        $campaign->delete();

        return redirect()
            ->route('campaigns.index')
            ->with('success', 'Campaign deleted successfully!');
    }
}
