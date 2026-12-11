<?php

namespace App\Http\Controllers;

use App\Models\Itinerary;
use App\Models\Lead;
use App\Models\LandingPage;
use App\Models\LeadSource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LandingPageController extends Controller
{
    public function index()
    {
        $keyword = trim((string) request('keyword'));

        $landingPages = LandingPage::query()
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where('name', 'like', '%' . $keyword . '%');
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('marketing.landing-pages', compact('landingPages', 'keyword'));
    }

    public function create()
    {
        return $this->formView(new LandingPage());
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->validationRules());
        $packageIds = $validated['packages'] ?? [];
        unset($validated['packages']);

        if ($request->hasFile('banner')) {
            $validated['banner'] = $request->file('banner')->store('landing-pages', 'public');
        }

        $validated['created_by'] = $request->user()?->id;
        $validated['updated_by'] = $request->user()?->id;

        $landingPage = DB::transaction(function () use ($validated, $packageIds) {
            $landingPage = LandingPage::create($validated);
            $landingPage->packages()->sync($packageIds);

            return $landingPage;
        });

        return redirect()
            ->route('landing-page.index')
            ->with('success', 'Landing page created successfully.');
    }

    public function edit(LandingPage $landingPage)
    {
        return $this->formView($landingPage);
    }

    public function showPublic(string $slug)
    {
        $landingPage = LandingPage::query()
            ->where('slug', $slug)
            ->where('status', true)
            ->with('packages.destinations:id,name')
            ->firstOrFail();

        return view('marketing.public-landing-page', compact('landingPage'));
    }

    public function storePublicEnquiry(Request $request, string $slug)
    {
        $landingPage = LandingPage::query()
            ->where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'mobile' => ['required', 'string', 'regex:/^[0-9+()\\-\\s]{7,20}$/'],
            'email' => ['required', 'email', 'max:255'],
            'itinerary_id' => [
                'required',
                'integer',
                Rule::exists('landing_page_packages', 'itinerary_id')
                    ->where('landing_page_id', $landingPage->id),
            ],
        ]);

        $itinerary = $landingPage->packages()
            ->with('destinations:id,name')
            ->findOrFail($validated['itinerary_id']);

        Lead::create([
            'full_name' => $validated['name'],
            'phone' => $validated['mobile'],
            'email' => $validated['email'],
            'to_city' => $itinerary->destinations->pluck('name')->implode(', ') ?: null,
            'days' => $itinerary->total_days,
            'source' => 'Landing Page',
            'campaign' => $landingPage->name,
            'description' => 'Enquiry for package: ' . $itinerary->name,
            'client_ip' => $request->ip(),
            'reference_url' => route('landing-page.public', $landingPage->slug),
            'status' => 'new',
            'priority' => 'medium',
        ]);

        return redirect()
            ->route('landing-page.public', $landingPage->slug)
            ->with('success', 'Thank you. We will contact you soon.');
    }

    public function update(Request $request, LandingPage $landingPage)
    {
        $validated = $request->validate($this->validationRules($landingPage));
        $packageIds = $validated['packages'] ?? [];
        unset($validated['packages']);

        $oldBanner = $landingPage->banner;
        if ($request->hasFile('banner')) {
            $validated['banner'] = $request->file('banner')->store('landing-pages', 'public');
        }

        $validated['updated_by'] = $request->user()?->id;

        DB::transaction(function () use ($landingPage, $validated, $packageIds) {
            $landingPage->update($validated);
            $landingPage->packages()->sync($packageIds);
        });

        if ($request->hasFile('banner') && $oldBanner) {
            Storage::disk('public')->delete($oldBanner);
        }

        return redirect()
            ->route('landing-page.index')
            ->with('success', 'Landing page updated successfully.');
    }

    private function formView(LandingPage $landingPage)
    {
        $itineraries = Itinerary::query()
            ->with('destinations:id,name')
            ->orderBy('name')
            ->get(['id', 'name', 'total_days', 'website_cost']);
        $leadSources = LeadSource::query()
            ->where('status', true)
            ->orderBy('name')
            ->get(['id', 'name']);
        $selectedPackageIds = $landingPage->exists
            ? $landingPage->packages()->pluck('itineraries.id')->map(fn ($id) => (string) $id)->all()
            : [];

        return view('marketing.landing-page-form', compact(
            'landingPage',
            'itineraries',
            'leadSources',
            'selectedPackageIds'
        ));
    }

    private function validationRules(?LandingPage $landingPage = null): array
    {
        $slugRule = Rule::unique('landing_pages', 'slug');
        if ($landingPage) {
            $slugRule->ignore($landingPage->id);
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', $slugRule],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'banner_heading' => ['nullable', 'string', 'max:255'],
            'banner_sub_heading' => ['nullable', 'string', 'max:255'],
            'enquiry_heading' => ['nullable', 'string', 'max:255'],
            'enquiry_sub_heading' => ['nullable', 'string', 'max:255'],
            'contact_number' => ['nullable', 'string', 'max:30'],
            'email_id' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'main_heading' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'lead_source' => ['nullable', 'exists:lead_sources,id'],
            'packages' => ['nullable', 'array'],
            'packages.*' => ['integer', 'distinct', 'exists:itineraries,id'],
            'facebook' => ['nullable', 'string', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'twitter' => ['nullable', 'string', 'max:255'],
            'youtube' => ['nullable', 'string', 'max:255'],
            'pinterest' => ['nullable', 'string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keyword' => ['nullable', 'string'],
            'header_script' => ['nullable', 'string'],
            'footer_script' => ['nullable', 'string'],
            'status' => ['required', 'boolean'],
        ];
    }
}
