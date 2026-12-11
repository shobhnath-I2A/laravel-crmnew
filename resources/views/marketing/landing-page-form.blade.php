@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="main-content">
            <div class="page-content">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="card-title mb-0">{{ $landingPage->exists ? 'Edit' : 'Create' }} Landing Page</h4>
                            <a href="{{ route('landing-page.index') }}" class="btn btn-primary">Back</a>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form
                            action="{{ $landingPage->exists ? route('landing-page.update', $landingPage) : route('landing-page.store') }}"
                            method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @if ($landingPage->exists)
                                @method('PUT')
                            @endif

                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label for="name">Template Name</label>
                                    <input id="name" name="name" type="text" class="form-control"
                                        value="{{ old('name', $landingPage->name) }}" required>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="banner">Banner (JPG, PNG, or WebP; max 4 MB)</label>
                                    <input id="banner" name="banner" type="file" class="form-control"
                                        accept=".jpg,.jpeg,.png,.webp">
                                    @if ($landingPage->banner)
                                        <a href="{{ asset('storage/' . $landingPage->banner) }}" target="_blank" rel="noopener">
                                            View current banner
                                        </a>
                                    @endif
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="slug">URL Slug</label>
                                    <input id="slug" name="slug" type="text" class="form-control"
                                        value="{{ old('slug', $landingPage->slug) }}" required>
                                </div>

                                <div class="col-md-6 form-group">
                                    <label for="banner_heading">Banner Heading</label>
                                    <input id="banner_heading" name="banner_heading" type="text" class="form-control"
                                        value="{{ old('banner_heading', $landingPage->banner_heading) }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="banner_sub_heading">Banner Subheading</label>
                                    <input id="banner_sub_heading" name="banner_sub_heading" type="text" class="form-control"
                                        value="{{ old('banner_sub_heading', $landingPage->banner_sub_heading) }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="enquiry_heading">Enquiry Heading</label>
                                    <input id="enquiry_heading" name="enquiry_heading" type="text" class="form-control"
                                        value="{{ old('enquiry_heading', $landingPage->enquiry_heading) }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="enquiry_sub_heading">Enquiry Subheading</label>
                                    <input id="enquiry_sub_heading" name="enquiry_sub_heading" type="text" class="form-control"
                                        value="{{ old('enquiry_sub_heading', $landingPage->enquiry_sub_heading) }}">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="contact_number">Contact Number</label>
                                    <input id="contact_number" name="contact_number" type="text" class="form-control"
                                        value="{{ old('contact_number', $landingPage->contact_number) }}">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="email_id">Email</label>
                                    <input id="email_id" name="email_id" type="email" class="form-control"
                                        value="{{ old('email_id', $landingPage->email_id) }}">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="address">Address</label>
                                    <input id="address" name="address" type="text" class="form-control"
                                        value="{{ old('address', $landingPage->address) }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="main_heading">Main Heading</label>
                                    <input id="main_heading" name="main_heading" type="text" class="form-control"
                                        value="{{ old('main_heading', $landingPage->main_heading) }}">
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="description">Description</label>
                                    <textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $landingPage->description) }}</textarea>
                                </div>

                                <div class="col-md-12 form-group">
                                    <div class="border rounded">
                                        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                                            <strong>Selected Packages</strong>
                                            <button type="button" class="btn btn-primary"
                                                data-toggle="modal" data-target="#packageSelectorModal">
                                                + Select Package
                                            </button>
                                        </div>
                                        <div class="table-responsive p-3">
                                            <table class="table table-hover mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Title</th>
                                                        <th>Duration</th>
                                                        <th>Destination</th>
                                                        <th>Price</th>
                                                        <th class="text-right">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="selectedPackageRows"></tbody>
                                            </table>
                                            <div id="noSelectedPackages" class="text-muted py-2" hidden>
                                                No packages selected.
                                            </div>
                                        </div>
                                    </div>
                                    <div id="selectedPackageInputs"></div>
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="lead_source">Lead Source</label>
                                    <select id="lead_source" name="lead_source" class="form-control">
                                        <option value="">Select a lead source</option>
                                        @foreach ($leadSources as $leadSource)
                                            <option value="{{ $leadSource->id }}"
                                                @selected((string) old('lead_source', $landingPage->lead_source) === (string) $leadSource->id)>
                                                {{ $leadSource->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'twitter' => 'Twitter', 'youtube' => 'YouTube', 'pinterest' => 'Pinterest'] as $field => $label)
                                    <div class="col-md-4 form-group">
                                        <label for="{{ $field }}">{{ $label }}</label>
                                        <input id="{{ $field }}" name="{{ $field }}" type="text" class="form-control"
                                            value="{{ old($field, $landingPage->{$field}) }}">
                                    </div>
                                @endforeach
                                <div class="col-md-4 form-group">
                                    <label for="meta_title">Meta Title</label>
                                    <input id="meta_title" name="meta_title" type="text" class="form-control"
                                        value="{{ old('meta_title', $landingPage->meta_title) }}">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="meta_description">Meta Description</label>
                                    <textarea id="meta_description" name="meta_description" class="form-control" rows="3">{{ old('meta_description', $landingPage->meta_description) }}</textarea>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="meta_keyword">Meta Keywords</label>
                                    <textarea id="meta_keyword" name="meta_keyword" class="form-control" rows="3">{{ old('meta_keyword', $landingPage->meta_keyword) }}</textarea>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="header_script">Header Script</label>
                                    <textarea id="header_script" name="header_script" class="form-control" rows="4">{{ old('header_script', $landingPage->header_script) }}</textarea>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="footer_script">Footer Script</label>
                                    <textarea id="footer_script" name="footer_script" class="form-control" rows="4">{{ old('footer_script', $landingPage->footer_script) }}</textarea>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="status">Status</label>
                                    <select id="status" name="status" class="form-control" required>
                                        <option value="1" @selected((string) old('status', $landingPage->exists ? (int) $landingPage->status : 1) === '1')>Active</option>
                                        <option value="0" @selected((string) old('status', $landingPage->exists ? (int) $landingPage->status : 1) === '0')>Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                {{ $landingPage->exists ? 'Update' : 'Save' }} Landing Page
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $selectedIds = old('packages', $selectedPackageIds);
        $selectedIds = is_array($selectedIds) ? array_map('strval', $selectedIds) : [];
    @endphp
    <div class="modal fade" id="packageSelectorModal" tabindex="-1" role="dialog"
        aria-labelledby="packageSelectorTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="packageSelectorTitle">Select Package</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="search" id="packageSearch" class="form-control mb-3"
                        placeholder="Search packages by title, destination, or ID" autocomplete="off">
                    <div class="package-selector-results">
                        @forelse ($itineraries as $itinerary)
                            @php
                                $destinations = $itinerary->destinations->pluck('name')->implode(', ');
                                if ($destinations === '') {
                                    $destinations = (string) $itinerary->getRawOriginal('destinations');
                                }
                                $days = (int) $itinerary->total_days;
                                $duration = $days > 0
                                    ? max($days - 1, 0) . ' Nights / ' . $days . ' Days'
                                    : 'Duration not set';
                                $price = $itinerary->website_cost !== null
                                    ? number_format((float) $itinerary->website_cost, 2)
                                    : 'Price not set';
                            @endphp
                            <div class="package-option d-flex align-items-center justify-content-between border rounded p-3 mb-2"
                                data-package-id="{{ $itinerary->id }}"
                                data-package-name="{{ $itinerary->name }}"
                                data-package-duration="{{ $duration }}"
                                data-package-destination="{{ $destinations ?: 'Destination not set' }}"
                                data-package-price="{{ $price }}"
                                data-selected="{{ in_array((string) $itinerary->id, $selectedIds, true) ? '1' : '0' }}">
                                <div class="mr-3">
                                    <strong class="d-block">{{ $itinerary->name }}</strong>
                                    <span>Duration: {{ $duration }}</span>
                                    <span class="mx-1">|</span>
                                    <span>Location: {{ $destinations ?: 'Destination not set' }}</span>
                                    <div class="mt-1">Price: {{ $price }}</div>
                                </div>
                                <button type="button" class="btn btn-sm btn-primary" data-package-select>
                                    Select
                                </button>
                            </div>
                        @empty
                            <p class="text-muted mb-0">No packages are available.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .package-selector-results {
            max-height: 55vh;
            overflow-y: auto;
        }

        .package-option {
            min-height: 96px;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const options = Array.from(document.querySelectorAll('.package-option'));
            const selectedPackages = new Map();
            const selectedRows = document.getElementById('selectedPackageRows');
            const selectedInputs = document.getElementById('selectedPackageInputs');
            const emptyMessage = document.getElementById('noSelectedPackages');
            const search = document.getElementById('packageSearch');

            function packageFromOption(option) {
                return {
                    id: option.dataset.packageId,
                    name: option.dataset.packageName,
                    duration: option.dataset.packageDuration,
                    destination: option.dataset.packageDestination,
                    price: option.dataset.packagePrice
                };
            }

            function renderSelectedPackages() {
                selectedRows.replaceChildren();
                selectedInputs.replaceChildren();
                emptyMessage.hidden = selectedPackages.size > 0;

                selectedPackages.forEach(function (item) {
                    const row = document.createElement('tr');
                    [item.name, item.duration, item.destination, item.price].forEach(function (value) {
                        const cell = document.createElement('td');
                        cell.textContent = value;
                        row.appendChild(cell);
                    });

                    const actionCell = document.createElement('td');
                    actionCell.className = 'text-right';
                    const removeButton = document.createElement('button');
                    removeButton.type = 'button';
                    removeButton.className = 'btn btn-sm btn-outline-danger';
                    removeButton.dataset.removePackage = item.id;
                    removeButton.setAttribute('aria-label', 'Remove ' + item.name);
                    removeButton.innerHTML = '<i class="fa fa-trash" aria-hidden="true"></i>';
                    actionCell.appendChild(removeButton);
                    row.appendChild(actionCell);
                    selectedRows.appendChild(row);

                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'packages[]';
                    input.value = item.id;
                    selectedInputs.appendChild(input);
                });

                options.forEach(function (option) {
                    const button = option.querySelector('[data-package-select]');
                    const isSelected = selectedPackages.has(option.dataset.packageId);
                    button.textContent = isSelected ? 'Selected' : 'Select';
                    button.classList.toggle('btn-success', isSelected);
                    button.classList.toggle('btn-primary', !isSelected);
                });
            }

            options.forEach(function (option) {
                if (option.dataset.selected === '1') {
                    const item = packageFromOption(option);
                    selectedPackages.set(item.id, item);
                }
            });

            document.addEventListener('click', function (event) {
                const selectButton = event.target.closest('[data-package-select]');
                if (selectButton) {
                    const option = selectButton.closest('.package-option');
                    const item = packageFromOption(option);
                    selectedPackages.set(item.id, item);
                    renderSelectedPackages();
                    return;
                }

                const removeButton = event.target.closest('[data-remove-package]');
                if (removeButton) {
                    selectedPackages.delete(removeButton.dataset.removePackage);
                    renderSelectedPackages();
                }
            });

            search.addEventListener('input', function () {
                const query = search.value.trim().toLowerCase();
                options.forEach(function (option) {
                    option.hidden = !option.textContent.toLowerCase().includes(query);
                });
            });

            renderSelectedPackages();
        });
    </script>
@endsection
