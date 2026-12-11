@extends('layouts.public')

@section('title', $landingPage->name)

@section('content')
    @php
        $bannerUrl = $landingPage->banner
            ? (\Illuminate\Support\Str::startsWith($landingPage->banner, ['http://', 'https://'])
                ? $landingPage->banner
                : asset('storage/' . $landingPage->banner))
            : null;
    @endphp

    <style>
        .public-landing-page { color: #1f2937; margin: 0 auto; max-width: 1200px; padding: 24px 16px 48px; }
        .public-landing-hero { align-items: flex-end; background: linear-gradient(135deg, #123c56, #127c80); background-position: center; background-size: cover; border-radius: 12px; color: #fff; display: flex; min-height: 300px; overflow: hidden; }
        .public-landing-hero-content { background: linear-gradient(transparent, rgb(0 0 0 / 65%)); padding: 32px; width: 100%; }
        .public-landing-hero h1 { font-size: clamp(28px, 5vw, 44px); font-weight: 700; margin: 0 0 8px; }
        .public-landing-main-heading { margin: 32px 0 12px; }
        .public-landing-description { line-height: 1.65; margin-bottom: 28px; white-space: pre-line; }
        .public-package-grid { display: grid; gap: 24px; grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .public-package-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; box-shadow: 0 3px 14px rgb(15 23 42 / 10%); display: flex; flex-direction: column; min-width: 0; overflow: hidden; }
        .public-package-image { align-items: center; background: linear-gradient(135deg, #dce8ed, #a9c5cb); color: #fff; display: flex; font-size: 46px; height: 210px; justify-content: center; overflow: hidden; }
        .public-package-image img { height: 100%; object-fit: cover; width: 100%; }
        .public-package-body { display: flex; flex: 1; flex-direction: column; padding: 16px; }
        .public-package-title { font-size: 16px; font-weight: 700; margin: 0 0 10px; text-transform: uppercase; }
        .public-package-meta { color: #596579; font-size: 13px; margin-bottom: 8px; }
        .public-package-price { background: #fff8c5; border-radius: 4px; font-size: 17px; font-weight: 700; margin-top: auto; padding: 12px; }
        .public-package-actions { display: flex; gap: 10px; margin-top: 12px; }
        .public-package-action { border-radius: 4px; flex: 1; font-size: 14px; padding: 10px 12px; text-align: center; text-decoration: none !important; }
        .public-package-preview { background: #ffbf00; color: #111827 !important; }
        .public-package-enquiry { background: #35c1c7; color: #073b42 !important; }
        .public-contact { border-top: 1px solid #e5e7eb; line-height: 1.7; margin-top: 40px; padding-top: 24px; }
        .public-landing-empty { background: #f8fafc; border-radius: 8px; color: #596579; padding: 28px; text-align: center; }
        .public-enquiry-backdrop { align-items: center; background: rgb(15 23 42 / 62%); display: flex; inset: 0; justify-content: center; padding: 16px; position: fixed; z-index: 2000; }
        .public-enquiry-backdrop[hidden] { display: none; }
        .public-enquiry-dialog { background: #fff; border-radius: 6px; box-shadow: 0 16px 50px rgb(0 0 0 / 28%); max-width: 440px; padding: 24px; position: relative; width: 100%; }
        .public-enquiry-close { background: transparent; border: 0; color: #64748b; font-size: 26px; line-height: 1; padding: 2px 6px; position: absolute; right: 12px; top: 10px; }
        .public-enquiry-title { font-size: 22px; margin: 0 32px 18px 0; }
        .public-enquiry-form .form-control { height: 46px; margin-bottom: 10px; }
        .public-enquiry-submit { background: #ffbf00; border: 0; border-radius: 5px; color: #111827; cursor: pointer; font-size: 15px; height: 46px; width: 100%; }
        .public-enquiry-submit:hover { background: #edb000; }
        @media (max-width: 900px) { .public-package-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 600px) { .public-package-grid { grid-template-columns: 1fr; } .public-landing-hero { min-height: 220px; } .public-landing-hero-content { padding: 22px; } }
    </style>

    <style>
        .public-site-header { background: #fff; border-bottom: 1px solid #edf0f2; margin-left: calc(50% - 50vw); width: 100vw; }
        .public-site-header-inner { align-items: center; display: flex; gap: 24px; justify-content: space-between; margin: 0 auto; max-width: 1440px; min-height: 88px; padding: 16px 32px; }
        .public-site-brand { color: #ef785f; font-size: 24px; font-weight: 800; text-decoration: none !important; }
        .public-site-nav { display: flex; gap: 34px; }
        .public-site-nav a { color: #111827; font-size: 15px; font-weight: 600; text-decoration: none; }
        .public-site-call { color: #111827; font-weight: 600; white-space: nowrap; }
        .public-site-call i { font-size: 24px; margin-right: 10px; }
        .public-landing-footer { background: #f7f7f7; margin-left: calc(50% - 50vw); width: 100vw; }
        .public-footer-content { align-items: center; display: grid; gap: 56px; grid-template-columns: minmax(0, 1fr) minmax(0, 1.3fr) minmax(0, 1.3fr); margin: 0 auto; max-width: 1440px; padding: 36px 32px 22px; }
        .public-footer-art img { display: block; height: auto; max-width: 100%; }
        .public-footer-column h2 { border-bottom: 1px solid #e1e1e1; font-size: 25px; margin: 0 0 12px; padding: 0 0 18px; }
        .public-footer-row { align-items: center; border-bottom: 1px solid #e1e1e1; display: flex; gap: 14px; min-height: 44px; }
        .public-footer-row i { color: #35c1c7; font-size: 20px; width: 22px; }
        .public-footer-hours { color: #35bfc5; font-size: 18px; margin-top: 20px; }
        .public-footer-bottom { border-top: 1px solid #d5d5d5; color: #657187; font-size: 13px; margin: 0 auto; max-width: 1300px; padding: 20px 0 24px; }
        @media (max-width: 800px) {
            .public-site-header-inner { flex-wrap: wrap; justify-content: center; }
            .public-site-nav { gap: 18px; order: 3; width: 100%; justify-content: center; }
            .public-footer-content { gap: 24px; grid-template-columns: 1fr 1fr; }
            .public-footer-art { display: none; }
            .public-footer-bottom { margin: 0 20px; }
        }
        @media (max-width: 560px) {
            .public-site-header-inner { padding: 14px 18px; }
            .public-site-nav { gap: 14px; }
            .public-site-nav a { font-size: 13px; }
            .public-footer-content { grid-template-columns: 1fr; padding: 28px 20px 16px; }
        }
    </style>

    <header class="public-site-header" id="home">
        <div class="public-site-header-inner">
            <a class="public-site-brand" href="#home">{{ $landingPage->name }}</a>
            <nav class="public-site-nav" aria-label="Main navigation">
                <a href="#home">Home</a>
                <a href="#packages">Tours Packages</a>
                <a href="#contact">Contact Us</a>
            </nav>
            <a class="public-site-call"
                href="{{ $landingPage->contact_number ? 'tel:' . preg_replace('/[^0-9+]/', '', $landingPage->contact_number) : '#contact' }}">
                <i class="fa fa-volume-control-phone" aria-hidden="true"></i>Call Us Today!
            </a>
        </div>
    </header>

    <main class="public-landing-page">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        <header class="public-landing-hero"
            @if ($bannerUrl) style="background-image: linear-gradient(0deg, rgb(0 0 0 / 62%), rgb(0 0 0 / 8%)), url('{{ $bannerUrl }}')" @endif>
            <div class="public-landing-hero-content">
                <h1>{{ $landingPage->banner_heading ?: $landingPage->name }}</h1>
                @if ($landingPage->banner_sub_heading)
                    <p class="mb-0">{{ $landingPage->banner_sub_heading }}</p>
                @endif
            </div>
        </header>

        @if ($landingPage->main_heading)
            <h2 class="public-landing-main-heading">{{ $landingPage->main_heading }}</h2>
        @endif
        @if ($landingPage->description)
            <div class="public-landing-description">{{ $landingPage->description }}</div>
        @endif

        <section id="packages" aria-label="Available packages">
            @if ($landingPage->packages->isEmpty())
                <div class="public-landing-empty">There are no packages available at this time.</div>
            @else
                <div class="public-package-grid">
                    @foreach ($landingPage->packages as $itinerary)
                        @php
                            $destinationNames = $itinerary->destinations->pluck('name')->implode(', ');
                            $days = (int) $itinerary->total_days;
                        @endphp
                        <article class="public-package-card" id="package-{{ $itinerary->id }}">
                            <div class="public-package-image" aria-hidden="true">
                                <i class="fa fa-suitcase"></i>
                            </div>
                            <div class="public-package-body">
                                <h3 class="public-package-title">{{ $itinerary->name }}</h3>
                                <div class="public-package-meta">
                                    @if ($days > 0)
                                        {{ max($days - 1, 0) }} Nights / {{ $days }} Days
                                    @else
                                        Duration details available on request
                                    @endif
                                </div>
                                @if ($destinationNames)
                                    <div class="public-package-meta">{{ $destinationNames }}</div>
                                @endif
                                @if ($itinerary->website_cost !== null)
                                    <div class="public-package-price">
                                        ₹ {{ number_format((float) $itinerary->website_cost, 2) }}
                                    </div>
                                @endif
                                <div class="public-package-actions">
                                    <a class="public-package-action public-package-preview"
                                        href="{{ route('landing-page.package-preview', ['slug' => $landingPage->slug, 'itineraryId' => $itinerary->id]) }}"
                                        target="_blank" rel="noopener">Preview</a>
                                    <button type="button" class="public-package-action public-package-enquiry"
                                        data-enquiry-open data-itinerary-id="{{ $itinerary->id }}"
                                        aria-haspopup="dialog">Enquiry</button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

    </main>

    <footer id="contact" class="public-landing-footer">
        <div class="public-footer-content">
            <div class="public-footer-art">
                <img src="{{ asset('assets/images/about-one-img-1.png') }}" alt="">
            </div>
            <section class="public-footer-column" aria-labelledby="public-footer-contact-title">
                <h2 id="public-footer-contact-title">Contact Information</h2>
                @if ($landingPage->address)
                    <div class="public-footer-row">
                        <i class="fa fa-map-marker" aria-hidden="true"></i>
                        <span>{{ $landingPage->address }}</span>
                    </div>
                @endif
                @if ($landingPage->email_id)
                    <div class="public-footer-row">
                        <i class="fa fa-envelope" aria-hidden="true"></i>
                        <a href="mailto:{{ $landingPage->email_id }}">{{ $landingPage->email_id }}</a>
                    </div>
                @endif
                @if ($landingPage->contact_number)
                    <div class="public-footer-row">
                        <i class="fa fa-phone" aria-hidden="true"></i>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $landingPage->contact_number) }}">
                            {{ $landingPage->contact_number }}
                        </a>
                    </div>
                @endif
            </section>
            <section class="public-footer-column" aria-labelledby="public-footer-hours-title">
                <h2 id="public-footer-hours-title">Working Hours</h2>
                <p class="public-footer-hours">We are always here for you 24x7 Support</p>
            </section>
        </div>
        <div class="public-footer-bottom">
            Copyright © {{ now()->year }} {{ config('app.name') }}. All Rights Reserved.
        </div>
    </footer>

    <div id="publicEnquiryModal" class="public-enquiry-backdrop" hidden>
        <section class="public-enquiry-dialog" role="dialog" aria-modal="true"
            aria-labelledby="publicEnquiryTitle">
            <button type="button" class="public-enquiry-close" data-enquiry-close aria-label="Close">&times;</button>
            <h2 id="publicEnquiryTitle" class="public-enquiry-title">Enquiry</h2>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form class="public-enquiry-form" method="POST"
                action="{{ route('landing-page.enquiries.store', $landingPage->slug) }}">
                @csrf
                <input type="text" name="name" class="form-control" placeholder="Name"
                    value="{{ old('name') }}" maxlength="255" required>
                <input type="tel" name="mobile" class="form-control" placeholder="Mobile Number"
                    value="{{ old('mobile') }}" maxlength="20" required>
                <input type="email" name="email" class="form-control" placeholder="Email"
                    value="{{ old('email') }}" maxlength="255" required>
                <select name="itinerary_id" class="form-control" required>
                    <option value="">Select Package</option>
                    @foreach ($landingPage->packages as $itinerary)
                        <option value="{{ $itinerary->id }}"
                            @selected((string) old('itinerary_id') === (string) $itinerary->id)>
                            {{ $itinerary->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="public-enquiry-submit">Submit</button>
            </form>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('publicEnquiryModal');
            const packageSelect = modal.querySelector('[name="itinerary_id"]');

            function openEnquiryModal(itineraryId) {
                if (itineraryId) {
                    packageSelect.value = itineraryId;
                }
                modal.hidden = false;
                document.body.style.overflow = 'hidden';
                modal.querySelector('[name="name"]').focus();
            }

            function closeEnquiryModal() {
                modal.hidden = true;
                document.body.style.overflow = '';
            }

            document.addEventListener('click', function (event) {
                const openButton = event.target.closest('[data-enquiry-open]');
                if (openButton) {
                    openEnquiryModal(openButton.dataset.itineraryId);
                    return;
                }

                if (event.target.closest('[data-enquiry-close]') || event.target === modal) {
                    closeEnquiryModal();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !modal.hidden) {
                    closeEnquiryModal();
                }
            });

            @if ($errors->any())
                openEnquiryModal(@json(old('itinerary_id')));
            @endif
        });
    </script>
@endsection
