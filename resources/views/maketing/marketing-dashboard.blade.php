@extends('layouts.app')
@section('content')
</div>
<div class="wrapper">
    <div class="container-fluid">
        <div class="main-content">
            <div class="page-content">
                <div class="col-md-12 col-xl-12">
                    <div class="card">
                        <div class="card-body" style="padding:20px">
                            <h4 class="card-title"
                                style="margin-top:0;padding:0 0 10px 10px">
                                Marketing Dashboard
                            </h4>
                            <div class="row">
                                <div class="col-md-3 col-sm-6">
                                    <div class="card cardgray">
                                        <div class="card-body">
                                            <p class="text-muted font-weight-medium mt-1 mb-2">
                                                {{ $monthName }}'s Campaigns
                                            </p>
                                            <h4>{{ number_format($campaignCount) }}</h4>
                                            @php
                                                $campaignBadgeClass = match ($campaignTrend) {
                                                    'up' => 'badge-soft-success',
                                                    'down' => 'badge-soft-danger',
                                                    default => 'badge-soft-secondary',
                                                };
                                            @endphp
                                            <span class="badge {{ $campaignBadgeClass }} mr-2"
                                                style="position:absolute;right:12px;bottom:12px">
                                                {{ $campaignChangeLabel }}
                                                @if ($campaignTrend === 'up')
                                                    <i class="mdi mdi-arrow-up" aria-hidden="true"></i>
                                                @elseif ($campaignTrend === 'down')
                                                    <i class="mdi mdi-arrow-down" aria-hidden="true"></i>
                                                @endif
                                                <span class="sr-only">compared with last month</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="card cardgray">
                                        <div class="card-body">
                                            <p class="text-muted font-weight-medium mt-1 mb-2">
                                                {{ $monthName }}'s Leads
                                            </p>
                                            <h4>{{ number_format($leadCount) }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
