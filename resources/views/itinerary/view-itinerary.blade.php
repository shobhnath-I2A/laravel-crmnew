@extends('layouts.app')
@section('content')
    </div>
    <div class="wrapper">
        @include('itinerary.partials.top-nav', ['itinerary' => $itinerary])
        <div style="padding:10px;">
            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            <div class="card" style="padding:10px; margin-top:40px;">
                <table width="100%" border="0" cellpadding="0" cellspacing="0" style="min-height:600px;">
                    <tbody>
                        <tr>
                            <td colspan="2" align="left" valign="top" style="border:1px solid #ecf0f2;">
                                <div style="height:150px; overflow:hidden; position:relative;" class="coverBanner">
                                    @if ($images->isNotEmpty())
                                        <img src="{{ '/storage/' . ltrim($images->first()->path, '/') }}" alt="{{ $images->first()->original_name }}" style="width:100%; height:auto; min-height:100%; object-fit:cover;">
                                    @endif
                                    <div style="background-color: #000000ba; color: #fff; padding: 10px 20px; font-size: 25px; position: absolute; left: 0px; bottom: 0px; width: 100%; font-weight: 600;">
                                        {{ $itinerary->name }}
                                        <a onclick="openSidebar('Edit Itinerary','{{ route('itineraries.edit', $itinerary->id) }}')" style="font-size:18px; cursor:pointer;">&nbsp;&nbsp;<i class="fa fa-pencil" aria-hidden="true"></i> </a>
                                    </div>
                                    @if (auth()->user()->canEdit('Itinerary'))
                                        <button type="button" onclick="openMediaLibrary();" style="position:absolute; right:10px; top:10px;font-size:13px;background-color:#00000082;color:#fff;cursor:pointer;padding:5px 10px;border:0;border-radius:4px;">
                                                <i class="fa fa-picture-o" aria-hidden="true"></i> &nbsp;Upload Images
                                        </button>
                                    @endif
                                </div>
                                {{-- @if ($images->isNotEmpty())
                                    <div style="display:flex;gap:10px;overflow-x:auto;padding:10px;">
                                        @foreach ($images as $image)
                                            <img src="{{ '/storage/' . ltrim($image->path, '/') }}" alt="{{ $image->original_name }}" title="{{ $image->original_name }}" style="width:100px;height:70px;object-fit:cover;border-radius:4px;">
                                        @endforeach
                                    </div>
                                @endif --}}
                                <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                    <tbody>
                                        <tr>
                                            <td width="25%" colspan="2" align="left" valign="top"
                                                style="border-right:1px solid #ecf0f2;">
                                                @php
                                                    $i = 1;
                                                @endphp
                                                @for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay())
                                                    <div class="itidaytab {{ $i == 1 ? 'activedaytab' : '' }}" id="dayid{{ $i }}" data-day="{{ $i }}" data-date="{{ $date->format('Y-m-d') }}" onclick="load_build_day_details('{{ $i }}','{{ $date->format('Y-m-d') }}')">
                                                        {{-- <div class="itidaytab {{ $i == 1 ? 'activedaytab' : '' }}" id="dayid{{ $i }}"  onclick="load_build_day_details('{{ $i }}','{{ $date->format('Y-m-d') }}');"> --}}
                                                        <strong><span>{{ $i }}</span> {{ $date->format('d M - D') }}</strong>
                                                        <i class="fa fa-chevron-right" aria-hidden="true"></i>
                                                        @php
                                                            $selectedDestinationId = $dayItems[$i]->destination_id ?? $itinerary->destinations->first()?->id;
                                                        @endphp
                                                        <select id="destinationName{{ $i }}" class="form-control" onclick="event.stopPropagation();" onchange="event.stopPropagation(); load_build_day_details('{{ $i }}','{{ $date->format('Y-m-d') }}');">
                                                            @foreach ($itinerary->destinations as $destination)
                                                                <option value="{{ $destination->id }}"
                                                                    {{ $selectedDestinationId == $destination->id ? 'selected' : '' }}>
                                                                    {{ $destination->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <div class="reorder-controls">
                                                            <button class="btn-move-up" data-day-order="1" disabled=""> <i class="fa fa-chevron-up"></i></button>
                                                            <button class="btn-move-down" data-day-order="1"> <i class="fa fa-chevron-down"></i></button>
                                                        </div>
                                                    </div>
                                                    @php $i++; @endphp
                                                @endfor
                                                <div class="itidaytab"
                                                    id="dayid100000"
                                                    data-day="100000"
                                                    onclick="load_package_terms_details()">

                                                    <strong>
                                                        <i class="fa fa-file-text-o" aria-hidden="true"></i>
                                                        &nbsp; Package Terms
                                                    </strong>

                                                    <i class="fa fa-chevron-right" aria-hidden="true"></i>
                                                </div>
                                                {{-- <div class="itidaytab" id="dayid100000" onclick="$('.itidaytab').removeClass('activedaytab'); $(this).addClass('activedaytab');">
                                                    <strong><i class="fa fa-file-text-o" aria-hidden="true"></i> &nbsp; Package Terms ddd</strong>
                                                    <i class="fa fa-chevron-right" aria-hidden="true"></i>
                                                </div> --}}
                                            </td>
                                            <td align="left" valign="top">
                                                {{-- show left itinery day wise --}}
                                                <div id="load_build_day_details">
                                                    {{-- @include('itinerary.itinerary-days-details') --}}
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                            <td width="35%" align="left" valign="top" t="" style="position:relative; background-color:#f5f7f9;">
                                <div style="padding: 15px; position: absolute; z-index: 1; width: 100%; box-sizing: border-box; padding-top: 0px; padding-right: 0px; background-color:#fff; border-bottom:1px solid #ddd;">
                                    <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                        <tbody>
                                            <tr>
                                                <td colspan="2" style="padding-right:5px;">
                                                    <input name="searchevent" type="text" id="searchevent" style="width:100%; box-sizing:border-box; padding:10px; border:1px solid #ddd;border-radius: 4px;height: 43px;" placeholder="Search" onkeyup="loadeventlibrary();"></td>
                                                <td width="50%">
                                                    <select name="eventsection" id="eventsection" style="width:100%; box-sizing:border-box; padding:10px; border:1px solid #ddd;border-radius: 4px;height: 43px;" onchange="loadeventlibrary();">
                                                        <option value="DayItinerary">Day Itinerary</option>
                                                        <option value="Accommodation">Accommodation</option>
                                                        <option value="Activity">Activity</option>
                                                        <option value="Transportation">Transportation</option>
                                                        <option value="Insurance">Insurance / Visa</option>
                                                        <option value="Meal">Meal</option>
                                                        <option value="Flight">Flight</option>
                                                        <option value="Leisure">Leisure</option>
                                                        <option value="Cruise">Cruise</option>
                                                    </select>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div style="overflow:auto; height:100%;position: absolute; width:100%;">
                                    <div style="margin-top:70px; padding-left:15px;" id="loadeventlibrary">
                                        <style>
                                           .custom_flex_wrapper { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; } .custom_flex_wrapper input { width: 48%; }
                                        </style>
                                        <div id="manualAddButtonContainer">
                                            <input type="button" id="manualAddButton" style="padding:10px;color:#fff;background-color:#23ae73;height:46px;width:100%;box-sizing:border-box;margin:15px 0 0;border-radius:4px;border:0;font-size:16px;cursor:pointer;"  value="+ Add Accommodation Manually">
                                        </div>
                                        <div style="margin-bottom:15px;color:#000;font-size:12px;font-weight:600;">
                                            Suggested Accommodation in
                                            <span id="suggestedDestinationName" style="font-weight:600;color:#0066CC;">
                                                {{ $itinerary->destinations->first()->name ?? '' }}
                                            </span>
                                        </div>
                                        <div class="daydetailsbox">
                                            <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                                <tbody>
                                                    <tr>
                                                        <td colspan="2">
                                                            <div class="eventimgclass" style="width: 50px; height: 50px;">
                                                                <img style="height:100%;" src="http://localhost:8081/API/package_image/Medhufushi_Island_Resort1718449880.jpg">
                                                            </div>
                                                        </td>
                                                        <td width="90%" style="padding-left:10px;">
                                                            <div class="eventheading">Medhufushi Island Resort</div>
                                                            <div>
                                                               <span style="color:#FF9900; "><i class="fa fa-star" aria-hidden="true"></i><i class="fa fa-star" aria-hidden="true"></i><i class="fa fa-star" aria-hidden="true"></i><i class="fa fa-star" aria-hidden="true"></i></span>
                                                            </div>
                                                        </td>
                                                        <td width="10%">
                                                            <div class="addeventbtnn" onclick="loadpop('Accommodation in day 1',this,'600px')" data-toggle="modal" data-target=".bs-example-modal-center" popaction="action=addAccommodation&amp;pid=109130&amp;d=2026-01-07&amp;packageDays=1&amp;loaddestinationidload=delhi&amp;auto=1&amp;eventobjectid=92&amp;photo=Medhufushi_Island_Resort1718449880.jpg">
                                                                <i class="fa fa-plus" aria-hidden="true"></i>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            {{-- @include('itinerary.add-itinery-days') --}}
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        @if (auth()->user()->canEdit('Itinerary'))
            <div id="mediaLibraryModal" role="dialog" aria-modal="true" aria-labelledby="mediaLibraryTitle" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,.45);align-items:center;justify-content:center;padding:16px;">
                <div style="width:600px;max-width:100%;max-height:90vh;overflow:auto;background:#fff;border-radius:5px;box-shadow:0 8px 30px rgba(0,0,0,.25);">
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid #e5e7eb;">
                        <h3 id="mediaLibraryTitle" style="margin:0;font-size:21px;">Media library</h3>
                        <button type="button" onclick="closeMediaLibrary();" aria-label="Close" style="border:0;background:transparent;font-size:24px;color:#777;cursor:pointer;">&times;</button>
                    </div>
                    <div style="padding:16px;">
                        <div style="display:flex;gap:12px;align-items:center;margin-bottom:16px;">
                            <input id="mediaLibrarySearch" type="search" placeholder="Search" aria-label="Search images" style="flex:1;min-width:0;padding:10px 12px;border:1px solid #cbd5e1;border-radius:4px;">
                            <button id="mediaUploadButton" type="button" onclick="document.getElementById('mediaUploadInput').click();" style="padding:9px 14px;border:0;border-radius:4px;background:#193b57;color:#fff;font-weight:600;cursor:pointer;white-space:nowrap;">Upload Photo</button>
                        </div>
                        <form id="mediaUploadForm" action="{{ route('itineraries.images.store', $itinerary->id) }}" method="POST" enctype="multipart/form-data" style="display:none;">
                            @csrf
                            <input id="mediaUploadInput" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple>
                        </form>
                        <div id="mediaLibraryMessage" role="status" style="display:none;margin-bottom:12px;color:#475569;"></div>
                        <div id="mediaLibraryGrid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px;">
                            @foreach ($images as $image)
                                <button type="button" data-media-id="{{ $image->id }}" data-image-name="{{ strtolower($image->original_name) }}" style="padding:4px;border:1px solid transparent;background:#fff;text-align:center;cursor:pointer;">
                                    <img src="{{ '/storage/' . ltrim($image->path, '/') }}" alt="{{ $image->original_name }}" style="display:block;width:100%;height:96px;object-fit:cover;">
                                    <span style="display:block;padding:7px 2px 2px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:13px;">{{ $image->original_name }}</span>
                                </button>
                            @endforeach
                        </div>
                        <div id="mediaLibraryEmpty" style="{{ $images->isEmpty() ? '' : 'display:none;' }}padding:12px 4px;color:#64748b;">No images yet. Upload a photo to get started.</div>
                        <div id="mediaLibraryNoResults" style="display:none;padding:12px 4px;color:#64748b;">No matching images.</div>
                    </div>
                </div>
            </div>
        @endif
        <script>
            window.itineraryContext = {
                itineraryId: {{ (int) $itinerary->id }},
                packageId: {{ (int) $package->id }},
                day: null,
                date: null,
                destinationId: null,
                destinationName: null
            };

            const mediaLibraryModal = document.getElementById('mediaLibraryModal');
            const mediaLibraryGrid = document.getElementById('mediaLibraryGrid');
            const mediaLibrarySearch = document.getElementById('mediaLibrarySearch');
            const mediaLibraryMessage = document.getElementById('mediaLibraryMessage');
            const mediaUploadForm = document.getElementById('mediaUploadForm');
            const mediaUploadInput = document.getElementById('mediaUploadInput');
            const mediaUploadButton = document.getElementById('mediaUploadButton');
            const mediaLibraryEmpty = document.getElementById('mediaLibraryEmpty');
            const mediaLibraryNoResults = document.getElementById('mediaLibraryNoResults');
            const mediaImagesUrl = "{{ url('/itineraries/' . $itinerary->id . '/images') }}";
            const dayItemImagesUrl = "{{ url('/itineraries/' . $itinerary->id . '/day-items') }}";
            const csrfToken = document.querySelector('#mediaUploadForm input[name="_token"]')?.value;
            let mediaLibraryDayItemId = null;

            function openMediaLibrary(dayItemId = null) {
                if (!mediaLibraryModal) return;
                mediaLibraryDayItemId = dayItemId ? String(dayItemId) : null;
                mediaLibraryModal.style.display = 'flex';
                mediaLibrarySearch.focus();
            }

            function closeMediaLibrary() {
                if (mediaLibraryModal) mediaLibraryModal.style.display = 'none';
            }

            function showMediaLibraryMessage(message, isError) {
                mediaLibraryMessage.textContent = message;
                mediaLibraryMessage.style.display = 'block';
                mediaLibraryMessage.style.color = isError ? '#b91c1c' : '#475569';
            }

            function filterMediaLibrary() {
                const search = mediaLibrarySearch.value.trim().toLowerCase();
                let visibleCount = 0;
                mediaLibraryGrid.querySelectorAll('[data-media-id]').forEach(card => {
                    const matches = card.dataset.imageName.includes(search);
                    card.style.display = matches ? '' : 'none';
                    if (matches) visibleCount++;
                });
                mediaLibraryEmpty.style.display = mediaLibraryGrid.querySelector('[data-media-id]') ? 'none' : 'block';
                mediaLibraryNoResults.style.display = visibleCount === 0 && mediaLibraryGrid.querySelector('[data-media-id]') ? 'block' : 'none';
            }

            function addMediaLibraryImage(image) {
                const card = document.createElement('button');
                card.type = 'button';
                card.dataset.mediaId = image.id;
                card.dataset.imageName = image.name.toLowerCase();
                card.style.cssText = 'padding:4px;border:1px solid transparent;background:#fff;text-align:center;cursor:pointer;';

                const thumbnail = document.createElement('img');
                thumbnail.src = image.url;
                thumbnail.alt = image.name;
                thumbnail.style.cssText = 'display:block;width:100%;height:96px;object-fit:cover;';

                const label = document.createElement('span');
                label.textContent = image.name;
                label.style.cssText = 'display:block;padding:7px 2px 2px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:13px;';

                card.append(thumbnail, label);
                mediaLibraryGrid.prepend(card);
                filterMediaLibrary();
            }

            mediaLibraryGrid?.addEventListener('click', async event => {
                const card = event.target.closest('[data-media-id]');
                if (!card) return;

                const dayItemId = mediaLibraryDayItemId;
                showMediaLibraryMessage(
                    dayItemId ? 'Selecting image for itinerary item...' : 'Selecting cover image...',
                    false
                );
                const body = new FormData();
                body.append('_token', csrfToken);
                const selectionUrl = dayItemId
                    ? dayItemImagesUrl + '/' + encodeURIComponent(dayItemId) + '/image'
                    : mediaImagesUrl + '/' + encodeURIComponent(card.dataset.mediaId) + '/cover';
                if (dayItemId) body.append('media_id', card.dataset.mediaId);

                try {
                    const response = await fetch(selectionUrl, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body
                    });
                    const result = await response.json();
                    if (!response.ok) throw new Error(result.message || 'Unable to select this image.');
                    if (dayItemId) {
                        const dayItemImage = document.getElementById('day-item-image-' + dayItemId)
                            || document.querySelector('[data-package-day-item-id="' + dayItemId + '"] img');
                        if (dayItemImage) dayItemImage.src = result.url;
                        closeMediaLibrary();
                    } else {
                        window.location.reload();
                    }
                } catch (error) {
                    showMediaLibraryMessage(error.message, true);
                }
            });

            mediaLibrarySearch?.addEventListener('input', filterMediaLibrary);
            mediaLibraryModal?.addEventListener('click', event => {
                if (event.target === mediaLibraryModal) closeMediaLibrary();
            });

            mediaUploadInput?.addEventListener('change', async () => {
                if (!mediaUploadInput.files.length) return;

                mediaUploadButton.disabled = true;
                showMediaLibraryMessage('Uploading photo...', false);
                try {
                    const uploadData = new FormData(mediaUploadForm);
                    if (mediaLibraryDayItemId) uploadData.append('day_item_id', mediaLibraryDayItemId);
                    const response = await fetch(mediaUploadForm.action, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        body: uploadData
                    });
                    const result = await response.json();
                    if (!response.ok) {
                        const validationMessage = result.errors ? Object.values(result.errors).flat().join(' ') : '';
                        throw new Error(validationMessage || result.message || 'Unable to upload photo.');
                    }

                    result.images.forEach(addMediaLibraryImage);
                    showMediaLibraryMessage(
                        mediaLibraryDayItemId
                            ? 'Upload complete. Select an image for this itinerary item.'
                            : 'Upload complete. Select an image to use it as the cover.',
                        false
                    );
                } catch (error) {
                    showMediaLibraryMessage(error.message, true);
                } finally {
                    mediaUploadInput.value = '';
                    mediaUploadButton.disabled = false;
                }
            });

            const manualRoutes = {
                DayItinerary: {
                    title: 'Add Day Itinerary',
                    route: "{{ route('package-days-items.create') }}",
                    text: '+ Add Day Itinerary Manually'
                },
                Accommodation: {
                    title: 'Add Accommodation',
                    route: "{{ route('package-days-items.create') }}",
                    text: '+ Add Accommodation Manually'
                },
                Activity: {
                    title: 'Add Activity',
                    route: "{{ route('package-days-items.create') }}",
                    text: '+ Add Activity Manually'
                },
                Transportation: {
                    title: 'Add Transportation',
                    route: "{{ route('package-days-items.create') }}",
                    text: '+ Add Transportation Manually'
                },
                Insurance: {
                    title: 'Add Insurance',
                    route: "{{ route('package-days-items.create') }}",
                    text: '+ Add Insurance Manually'
                },
                Meal: {
                    title: 'Add Meal',
                    route: "{{ route('package-days-items.create') }}",
                    text: '+ Add Meal Manually'
                },
                Flight: {
                    title: 'Add Flight',
                    route: "{{ route('package-days-items.create') }}",
                    text: '+ Add Flight Manually'
                },
                Leisure: {
                    title: 'Add Leisure',
                    route: "{{ route('package-days-items.create') }}",
                    text: '+ Add Leisure Manually'
                },
                Cruise: {
                    title: 'Add Cruise',
                    route: "{{ route('package-days-items.create') }}",
                    text: '+ Add Cruise Manually'
                }
            };

            function load_build_day_details(day, date) {
                const destinationSelect = document.getElementById('destinationName' + day);

                if (!destinationSelect) {
                    console.log('Destination select not found: destinationName' + day);
                    return;
                }

                const destinationId = destinationSelect.value;
                const destinationName = destinationSelect.options[destinationSelect.selectedIndex].text.trim();

                window.itineraryContext.day = day;
                window.itineraryContext.date = date;
                window.itineraryContext.destinationId = destinationId;
                window.itineraryContext.destinationName = destinationName;

                $('.itidaytab').removeClass('activedaytab');
                $('#dayid' + day).addClass('activedaytab');

                $('#suggestedDestinationName').text(destinationName);

                const url = "{{ url('/itinerary/day-details') }}" +
                    "?itinerary_id=" + encodeURIComponent(window.itineraryContext.itineraryId) +
                    "&package_id=" + encodeURIComponent(window.itineraryContext.packageId) +
                    "&day=" + encodeURIComponent(day) +
                    "&date=" + encodeURIComponent(date) +
                    "&destination_id=" + encodeURIComponent(destinationId);

                console.log('Loading day details:', url);

                $('#load_build_day_details').html('<div style="padding:20px;">Loading...</div>');
                $('#load_build_day_details').load(url, function() {
                    document.querySelectorAll('#load_build_day_details .eventimgclass[data-day-item-image-url]').forEach(container => {
                        const image = container.querySelector('img');
                        if (image) image.src = container.dataset.dayItemImageUrl;
                    });
                });

                updateManualAddButton();
            }

            function buildPopupUrl(baseUrl, type) {
                const ctx = window.itineraryContext;

                const params = new URLSearchParams({
                    itinerary_id: ctx.itineraryId || '',
                    package_id: ctx.packageId || '',
                    day: ctx.day || '',
                    date: ctx.date || '',
                    destination_id: ctx.destinationId || '',
                    item_type: type || ''
                });

                return baseUrl + '?' + params.toString();
            }

            function updateManualAddButton() {
                const type = $('#eventsection').val() || 'Accommodation';

                const config = manualRoutes[type] || {
                    title: 'Add Item',
                    route: "{{ route('package-days-items.create') }}",
                    text: '+ Add Item'
                };

                $('#manualAddButton')
                    .val(config.text)
                    .off('click')
                    .on('click', function() {
                        const popupUrl = buildPopupUrl(config.route, type);
                        openPopup(config.title, popupUrl);
                    });
            }

            function loadeventlibrary() {
                updateManualAddButton();
            }
            document.addEventListener("DOMContentLoaded", function() {
                document.querySelectorAll('.itidaytab').forEach(tab => {
                    tab.addEventListener('click', function() {
                        let day = this.dataset.day;
                        let date = this.dataset.date;
                        loadDayDetails(day, date);
                        document.querySelectorAll('.itidaytab').forEach(t => t.classList.remove(
                            'activedaytab'));
                        this.classList.add('activedaytab');
                    });
                });
            });

            document.addEventListener("DOMContentLoaded", function() {
                document.querySelector('.itidaytab')?.click();
            });
            // $(document).ready(function() {
            //     $('#eventsection').off('change').on('change', loadeventlibrary);

            //     const firstDay = $('.itidaytab').first();
            //     const firstDate = firstDay.data('date');

            //     if (firstDate) {
            //         load_build_day_details(1, firstDate);
            //     }
            // });

            // package terms
            function load_package_terms_details() {

                $('.itidaytab').removeClass('activedaytab');
                $('#dayid100000').addClass('activedaytab');

                $.ajax({
                    url: "{{ route('itinerary.package-terms') }}",
                    type: "GET",
                    data: {
                        itinerary_id: "{{ $itinerary->id }}"
                    },
                    beforeSend: function () {
                        $('#load_build_day_details').html(
                            '<div class="text-center p-4">Loading package terms...</div>'
                        );
                    },
                    success: function (response) {
                        $('#load_build_day_details').html(response);
                    },
                    error: function () {
                        $('#load_build_day_details').html(
                            '<div class="alert alert-danger">Unable to load package terms.</div>'
                        );
                    }
                });
            }
        </script>

    </div>
@endsection
