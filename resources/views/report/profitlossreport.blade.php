@extends('layouts.app')
@section('content')
</div>
<div class="wrapper">
    <div class="container-fluid">
        <div class="main-content">
            <div class="page-content">
                <div class="newboxheading">
                    <div class="newhead">
                        Profit / Loss Report
                        <div class="newoptionmenu">
                            <form action="{{ route('profit-loss') }}" method="GET">
                                <div class="d-flex flex-wrap align-items-center" style="gap:5px">
                                    <input type="date" class="form-control" id="startDate" name="startDate" value="{{ request('startDate', $startDateValue) }}" aria-label="From date" style="width:145px">
                                    <input type="date" class="form-control" id="endDate" name="endDate" value="{{ request('endDate', $endDateValue) }}" aria-label="To date" style="width:145px">
                                    <input type="search" name="keyword" class="form-control" placeholder="Search ID, name, email or mobile" value="{{ request('keyword') }}" style="width:240px">
                                    <select name="searchcity" class="form-control" style="width:160px">
                                        <option value="">All Destinations</option>
                                        @foreach ($destinations as $destination)
                                            <option value="{{ $destination->id }}" @selected(request('searchcity') == $destination->id)>
                                                {{ $destination->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <select name="searchusers" class="form-control" style="width:160px">
                                        <option value="">All Users</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}" @selected(request('searchusers') == $user->id)>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-secondary">
                                        <i class="fa fa-search" aria-hidden="true"></i> Search
                                    </button>
                                    <a href="{{ route('profit-loss') }}" class="btn btn-light">Reset</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 col-xl-12" style="padding-top:32px">
                    <div class="card" style="min-height:500px;overflow:hidden">
                        <div class="card-body" style="padding:0">
                            <div style="padding:10px">
                                <p class="text-muted">{{ $dateRangeLabel }}</p>
                                <div class="table-responsive">
                                    <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                        <tbody>
                                            <tr>
                                                <td width="33%" valign="top">
                                                    <div class="statusbox" style="background-color:#655be6">
                                                        <div style="margin-bottom:0;font-size:30px;line-height:38px">
                                                            ₹ {{ number_format($reportBuyingMinor / 100, 2) }}
                                                        </div>
                                                        Total Buying
                                                    </div>
                                                </td>
                                                <td width="33%" valign="top">
                                                    <div class="statusbox" style="background-color:#0cb5b5">
                                                        <div style="margin-bottom:0;font-size:30px;line-height:38px">
                                                            ₹ {{ number_format($reportSellingMinor / 100, 2) }}
                                                        </div>
                                                        Total Selling
                                                    </div>
                                                </td>
                                                <td width="33%" valign="top">
                                                    <div class="statusbox" style="background-color:#e45555;margin-right:0">
                                                        <div style="margin-bottom:0;font-size:30px;line-height:38px">
                                                            ₹ {{ number_format($reportProfitMinor / 100, 2) }}
                                                        </div>
                                                        Total Profit
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Query ID</th>
                                            <th>Client</th>
                                            <th>Source</th>
                                            <th>Package</th>
                                            <th>Destination</th>
                                            <th>Pax</th>
                                            <th>Buying</th>
                                            <th>Selling</th>
                                            <th>Profit</th>
                                            <th>Assigned To</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($rows as $row)
                                            @php($query = $row->query)
                                            <tr>
                                                <td>
                                                    <a href="{{ route('queries.show', ['id' => $query->id, 'tab' => 'details']) }}">
                                                        #{{ $query->id }}
                                                    </a>
                                                </td>
                                                <td>
                                                    {{ $query->name ?: '-' }}
                                                    @if ($query->email)
                                                        <br><small>{{ $query->email }}</small>
                                                    @endif
                                                    @if ($query->mobile)
                                                        <br><small>{{ $query->mobile }}</small>
                                                    @endif
                                                </td>
                                                <td>{{ $query->leadSource ?: '-' }}</td>
                                                <td>{{ $row->package }}</td>
                                                <td>{{ $query->destinationCity?->name ?? $query->destination ?? '-' }}</td>
                                                <td>
                                                    {{ (int) $query->adult + (int) ($query->child ?? 0) + (int) ($query->infant ?? 0) }}
                                                </td>
                                                <td>{{ number_format($row->buyingMinor / 100, 2) }}</td>
                                                <td>{{ number_format($row->sellingMinor / 100, 2) }}</td>
                                                <td>{{ number_format($row->profitMinor / 100, 2) }}</td>
                                                <td>{{ $query->assignedUser?->name ?? '-' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="10" class="text-center text-muted" style="padding:40px">
                                                    No data found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if ($rows->hasPages())
                                <div class="mt-3" style="padding:10px">
                                    {{ $rows->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
