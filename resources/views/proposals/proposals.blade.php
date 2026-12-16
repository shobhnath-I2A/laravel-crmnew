<div class="card-body">
    <div style="padding:10px;">
        <style>
            .table td,
            .table th {
                vertical-align: middle;
            }

            .proposalboxouterbox .itibox .imgbox img {
                width: 100%;
                height: 200px;
                min-height: 200px;
                object-fit: cover;
                object-position: center;
            }

            .proposalboxouterbox .itibox .mark-accepted-btn {
                width: 100%;
                height: 44px;
                border: 0;
                background: #f6a623;
                color: #fff;
                font-size: 16px;
                font-weight: 600;
            }
        </style>
        <div class="overflowautomobiletable">
            <div class="querydetailinsideheading">Proposals
                <div>
                    <a class="nav-link {{ request('status', 'active') != 3 ? 'active show' : '' }}" href="{{ route('queries.show', [
                            'id' => $query->id,
                            'tab' => 'proposals',
                            'status' => 'active',
                        ]) }}">
                        <span class="d-none d-md-block">All Proposals</span>
                    </a>

                    <a class="nav-link {{ request('status') == 3 ? 'active show' : '' }}" href="{{ route('queries.show', [
                            'id' => $query->id,
                            'tab' => 'proposals',
                            'status' => 3,
                        ]) }}">
                        <span class="d-none d-md-block">Archived Proposals</span>
                    </a>
                </div>
            </div>
            <div class="proposalboxouterbox">
                @forelse($query->itineraries as $itinerary)
                    @php
                        $coverMedia = $itinerary->media
                            ->where('collection', 'itinerary_images')
                            ->first(fn ($media) => (bool) data_get($media->custom_properties, 'is_cover'))
                            ?? $itinerary->media
                                ->where('collection', 'itinerary_images')
                                ->sortBy('id')
                                ->first();
                        $coverImage = $coverMedia?->path ?? $itinerary->packageTheme?->image;
                        $coverImageUrl = $coverImage
                            ? (\Illuminate\Support\Str::startsWith($coverImage, ['http://', 'https://'])
                                ? $coverImage
                                : (\Illuminate\Support\Str::startsWith(ltrim($coverImage, '/'), 'crm/')
                                    ? asset('storage/' . ltrim($coverImage, '/'))
                                    : asset(ltrim($coverImage, '/'))))
                            : null;
                        $proposalDestinations = $itinerary->destinations->pluck('name')->filter()->join(', ');
                        if ($proposalDestinations === '') {
                            $proposalDestinations = $itinerary->queryData?->destinationCity?->name ?? '';
                        }
                    @endphp
                    <div class="itibox">
                        <div class="card">
                            <a href="{{ route('itineraries.show', $itinerary->id) }}">
                                <div class="imgbox">
                                    @if ($coverImageUrl)
                                        <img src="{{ $coverImageUrl }}" alt="{{ $itinerary->name ?? 'Proposal image' }}">
                                    @else
                                        <img src="{{ asset('assets/system/noimage.webp') }}" alt="{{ $itinerary->name ?? 'Proposal image' }}" style="object-fit:contain;padding:35px;background:#eef2f5;">
                                    @endif
                                    <div class="packname">{{ $itinerary->name ?? '' }}
                                        <div style="color:#fff; font-size:11px; margin-top:2px;">{{ $proposalDestinations }}</div>
                                    </div>
                                </div>
                            </a>
                            <div class="card-body">
                                <table width="100%" border="0" cellpadding="5" cellspacing="0">
                                    <tbody>
                                        <tr>
                                            <td align="left" valign="top">
                                                <div class="smtext">ID: <strong> <div>{{ $itinerary->id ?? '' }}</div> </strong></div>
                                                <div class="optionmenu">
                                                    <button type="button" class="optionmenu" data-toggle="dropdown" aria-expanded="false"> <i class="mdi mdi-dots-vertical"></i> </button>
                                                    <div class="dropdown-menu" style="">
                                                        <div class="leg">ACTIONS</div>
                                                        <a class="dropdown-item" target="_blank" href="https://api.whatsapp.com/send?text=http://localhost:8081/API/sharepackage/{{$itinerary->id ?? '' }}/{{ $itinerary->name ?? '' }}-.html&amp;phone=+{{ $query->mobile ?? '' }}">
                                                            <i class="fa fa-whatsapp" aria-hidden="true"></i> &nbsp;WhatsApp</a>
                                                        <a class="dropdown-item" style="cursor:pointer;" onclick="openPopup('Itinerary edit', this, '{{ route('itinery-setup.edit', $itinerary->id) }}')">
                                                            Edit Itinerary
                                                        </a>
                                                        <a href="javascript:void(0)" onclick="duplicateItinerary({{ $itinerary->id }})" class="dropdown-item"> Duplicate </a>
                                                        @if ($status == 3)
                                                            <a href="javascript:void(0)" onclick="unarchiveItinerary({{ $itinerary->id }})" class="dropdown-item"> Unarchive </a>
                                                        @else
                                                            <a href="javascript:void(0)" onclick="archiveItinerary({{ $itinerary->id }})" class="dropdown-item"> Archive </a>
                                                        @endif
                                                        @if ($itinerary->status != 1)
                                                            <form action="{{ route('itineraries.destroy', $itinerary->id) }}" method="POST" class="ajax-form delete-form" onsubmit="return confirm('Are you sure you want to delete this itinerary?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="dropdown-item"> Delete Itinerary </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td width="60%" align="left" valign="top">
                                                <div class="smtext">Pax: <strong>
                                                        <strong>
                                                            {{ $itinerary->adult ?? '' }} Adult(s) -
                                                            {{ $itinerary->child ?? '' }} Child(s)
                                                        </strong>
                                                    </strong>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td align="left" valign="top">
                                                <div class="smtext">From: <strong> <div> {{ \Carbon\Carbon::parse($itinerary->start_date)->format('d M Y') }} </div> </strong> </div>
                                            </td>
                                            <td width="60%" align="left" valign="top">
                                                <div class="smtext">To: <strong> <div> {{ \Carbon\Carbon::parse($itinerary->end_date)->format('d M Y') }} </div> </strong> </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td align="left" valign="top">
                                                <div class="smtext">By: <strong>{{ ucfirst($itinerary->addedBy?->name ?? '—') }}</strong></div>
                                            </td>
                                            <td width="60%" align="left" valign="top">
                                                <div class="smtext">Created: <strong>{{ $itinerary->created_at?->format('d/m/Y') ?? '—' }}</strong></div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" align="center" valign="top">
                                                <div style="font-size:18px; font-weight:600; border-top:1px solid #ddd; padding-top:10px; color:#000000;">
                                                    @forelse ($itinerary->proposal_hotel_options ?? [] as $option)
                                                        <div>
                                                            Option {{ $option['value'] }}: ₹
                                                            {{ number_format((float) $option['price'], fmod((float) $option['price'], 1) === 0.0 ? 0 : 2) }}
                                                        </div>
                                                    @empty
                                                        @if ($itinerary->proposal_price !== null)
                                                            Package price: ₹
                                                            {{ number_format((float) $itinerary->proposal_price, 2) }}
                                                        @endif
                                                    @endforelse
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" align="left" valign="top">
                                                @if ($itinerary->status == 1)
                                                    <button type="button" class="btn btn-success btn-lg" style="width:100%;font-weight:600;" disabled>
                                                        <i class="fa fa-check-circle"></i>
                                                        Accepted
                                                    </button>
                                                @else
                                                    <button id="acceptBtn_{{ $itinerary->id }}" type="button" class="btn mark-accepted-btn" data-hotel-options="{{ json_encode($itinerary->proposal_hotel_options) }}" onclick="openAcceptModal({{ $itinerary->id }}, this)">
                                                        Mark as Accepted
                                                    </button>
                                                @endif
                                                <a class="btn btn-info btn-lg waves-effect waves-light" style="width: 100%; background-color: #3574b3 !important; border-color: #246090 !important; color: #ffffff; font-weight: 600 !important; margin-top: 10px;"
                                                    onclick="openPopup( 'View Quotation', '{{ route('view.quotation', ['id' => $query->id, 'itinerary' => $itinerary->id]) }}')">
                                                    View Quotation
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @empty
                @endforelse
                <div class="itibox">
                    <div class="card addnewcard" style="height:509px;">
                        <a onclick="openPopup('Create itinerary', '{{ route('itineraries.create', ['queryId' => $query->id]) }}')" class="btn btn-info btn-lg"><i class="fa fa-plus" aria-hidden="true"></i> Create itinerary</a>
                        <a href="{{ route('itineraries.insert', ['queryId' => $query->id]) }}" class="btn btn-warning btn-lg" style="margin-top:20px; background-color:#005ee2; border:1px solid #005ee2; color:#fff;">
                            Insert itinerary
                        </a>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="acceptItineraryModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Alert</h5>
                            <button type="button" class="close" data-dismiss="modal">
                                &times;
                            </button>
                        </div>
                        <div class="modal-body text-center">
                            <h4>You are about to confirm an itinerary</h4>
                            <p>This action cannot be undone.</p>
                            <div style="background:#e5ffff;padding:20px;">
                                <label><strong>Select Hotel Option</strong></label>
                                <select id="acceptOption" class="form-control">
                                    <option value="">Select</option>
                                </select>
                                <input type="hidden" id="acceptItineraryId">
                            </div>
                            <button type="button" class="btn btn-success mt-3" onclick="confirmAcceptItinerary()">
                                Confirm Itinerary
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            function duplicateItinerary(id) {
                if (!confirm('Are you sure you want to duplicate this itinerary?')) {
                    return false;
                }

                $.ajax({
                    url: "{{ url('itineraries') }}/" + id + "/duplicate",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        $('#ajaxLoader').hide();
                        $('#toastMessage').html(
                            '<div class="toast-box">' + response.message + '</div>'
                        );
                        setTimeout(function() {
                            $('#toastMessage').fadeOut();
                        }, 3000);
                        closeSidebar();
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    },

                    // success: function(response) {
                    //     if (response.status === true) {
                    //         alert(response.message);
                    //         location.reload();
                    //     } else {
                    //         alert(response.message);
                    //     }
                    // },
                    error: function(xhr) {
                        $('#ajaxLoader').hide();
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                let input = $('[name="' + key + '"]');
                                input.addClass('is-invalid');
                                input.after(
                                    '<div class="validation-error text-danger">' + value[0] +
                                    '</div>'
                                );
                            });
                        }
                    }
                });
            }

            // archive itinerary
            function archiveItinerary(id) {
                if (!confirm('Are you sure you want to archive this itinerary?')) {
                    return;
                }

                $.ajax({
                    url: '/itineraries/' + id + '/archive',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        $('#ajaxLoader').hide();
                        $('#toastMessage').html(
                            '<div class="toast-box">' + response.message + '</div>'
                        );
                        setTimeout(function() {
                            $('#toastMessage').fadeOut();
                        }, 3000);
                        closeSidebar();
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    },
                    // success: function(res) {
                    //     alert(res.message);
                    //     location.reload();
                    // }
                });
            }

            function unarchiveItinerary(id) {

                if (!confirm('Are you sure you want to unarchive this itinerary?')) {
                    return;
                }

                $('#ajaxLoader').show();

                $.ajax({
                    url: '/itineraries/' + id + '/unarchive',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {

                        $('#ajaxLoader').hide();

                        $('#toastMessage').html(
                            '<div class="toast-box">' + response.message + '</div>'
                        ).show();

                        setTimeout(function() {
                            $('#toastMessage').fadeOut();
                        }, 3000);

                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    },
                    error: function(xhr) {

                        $('#ajaxLoader').hide();

                        alert(xhr.responseJSON?.message || 'Something went wrong.');
                    }
                });
            }

            function acceptItinerary(id) {
                if (!confirm('Mark this itinerary as accepted?')) {
                    return;
                }

                $.ajax({
                    url: '/itineraries/' + id + '/accept',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        $('#ajaxLoader').hide();
                        $('#toastMessage').html(
                            '<div class="toast-box">' + response.message + '</div>'
                        );
                        setTimeout(function() {
                            $('#toastMessage').fadeOut();
                        }, 3000);
                        closeSidebar();
                        setTimeout(function() {
                            location.reload();
                        }, 1500);
                    },
                    // success: function(res) {
                    //     alert(res.message);
                    //     location.reload();
                    // }
                });
            }

            function openAcceptModal(id, button) {

                $('#acceptItineraryId').val(id);
                const options = JSON.parse(button.dataset.hotelOptions || '[]');
                const optionSelect = $('#acceptOption').empty().append(
                    $('<option>').val('').text('Select')
                );

                options.forEach(function(option) {
                    optionSelect.append(
                        $('<option>').val(option.value).text(option.label)
                    );
                });

                $('#acceptItineraryModal').modal('show');
            }

            function confirmAcceptItinerary() {

                let id = $('#acceptItineraryId').val();
                let option = $('#acceptOption').val();

                if (!option) {

                    $('#toastMessage').html(
                        '<div class="toast-box toast-error">Please select hotel option.</div>'
                    ).show();

                    setTimeout(function() {
                        $('#toastMessage').fadeOut();
                    }, 3000);

                    return false;
                }

                $('#ajaxLoader').show();

                $.ajax({
                    url: '/itineraries/' + id + '/accept',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        hotel_options: option
                    },

                    success: function(response) {
                        $('#ajaxLoader').hide();
                        // Close modal
                        $('#acceptItineraryModal').modal('hide');
                        // Remove backdrop if it remains
                        $('.modal-backdrop').remove();
                        $('body').removeClass('modal-open');
                        $('body').css('padding-right', '');
                        // Show toast message
                        $('#toastMessage').html(
                            '<div class="toast-box">' + response.message + '</div>'
                        ).show();
                        setTimeout(function() {
                            $('#toastMessage').fadeOut();
                        }, 3000);
                        // Reload page
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    },

                    error: function(xhr) {
                        $('#ajaxLoader').hide();
                        if (xhr.status === 422) {
                            $('.validation-error').remove();
                            $('.is-invalid').removeClass('is-invalid');
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                let input = $('[name="' + key + '"]');
                                input.addClass('is-invalid');
                                input.after(
                                    '<div class="validation-error text-danger">' +
                                    value[0] +
                                    '</div>'
                                );
                            });

                        } else {
                            alert(
                                xhr.responseJSON?.message ||
                                'Something went wrong'
                            );
                        }
                    }
                });
            }
        </script>
    </div>
</div>
