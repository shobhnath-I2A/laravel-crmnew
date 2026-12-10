@extends('layouts.app')
@section('content')
</div>
<div class=wrapper>
    <div class=container-fluid>
        <div class=main-content>
            <div class=page-content>
                <div class=newboxheading>
                    <div class=newhead>MIS Report<div class=newoptionmenu>
                            <form action="{{ route('mis-report') }}" method="GET">
                                <table border=0 cellpadding=0 cellspacing=0>
                                    <tbody>
                                        <tr>
                                            <td><input class="form-control hasDatepicker" id=startDate name=startDate
                                                    readonly placeholder=From value="{{ request('startDate') }}" style=width:130px></td>
                                            <td style=padding-left:5px><input class="form-control hasDatepicker"
                                                    id=endDate name=endDate readonly placeholder=To value="{{ request('endDate') }}"
                                                    style=width:130px></td>
                                            <td style=padding-left:5px><button type=submit
                                                    class="btn btn-secondary btn-lg waves-effect waves-light"
                                                    style="padding:6px 10px"><i class="fa fa-search" aria-hidden=true></i>
                                                    Search</button></td>
                                            <td><button type=submit
                                                    name=export value=1
                                                    class="btn btn-secondary btn-lg waves-effect waves-light"
                                                    style="padding:6px 10px;margin-left:10px"><i
                                                        class="fa fa-download" aria-hidden=true></i> Export
                                                    Report</button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </form>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="col-md-12 col-xl-12" style=padding-top:32px>
                        <div class=card style=overflow:hidden>
                            <div class=card-body style=padding:0>
                                <div style="padding:10px;">
                                    <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td width="33%" valign="top"><div class="statusbox" style="background-color:#655be6">₹ {{ number_format($reportSellingMinor / 100, 2) }}<br><small>Selling Cost</small></div></td>
                                            <td width="33%" valign="top"><div class="statusbox" style="background-color:#0cb5b5">₹ {{ number_format($reportBuyingMinor / 100, 2) }}<br><small>Total Buying</small></div></td>
                                            <td width="33%" valign="top"><div class="statusbox" style="background-color:#e45555;margin-right:0">₹ {{ number_format($reportProfitMinor / 100, 2) }}<br><small>Gross Profit</small></div></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class=table-responsive>
                                    <table class="table table-hover mb-0"
                                        style="border:1px solid #ddd" id=headerTable>
                                        <thead>
                                            <tr>
                                                <th>Sr. </th>
                                                <th>Booked By </th>
                                                <th>Query Date </th>
                                                <th>Email</th>
                                                <th>Mobile</th>
                                                <th>Email</th>
                                                <th> ID </th>
                                                <th>Booking Date </th>
                                                <th>Client </th>
                                                <th>Destination</th>
                                                <th>No. of Pax </th>
                                                <th>Selling Cost </th>
                                                <th>Flight Cost </th>
                                                <th>Hotel Cost </th>
                                                <th>Tour Cost </th>
                                                <th>Visa Cost </th>
                                                <th>Cruise Cost </th>
                                                <th>TCS (%) </th>
                                                <th>Total Cost </th>
                                                <th>Gross Profit </th>
                                                <th>GST</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($queries as $row)
                                                @php
                                                    $query = $row->query;
                                                    $pax = (int) $query->adult
                                                        + (int) ($query->child ?? 0)
                                                        + (int) ($query->infant ?? 0);
                                                    $bookingDate = $query->itineraries
                                                        ->pluck('start_date')
                                                        ->filter()
                                                        ->min();
                                                @endphp
                                                <tr>
                                                    <td>{{ $queries->firstItem() + $loop->index }}</td>
                                                    <td>{{ $query->assignedUser->name ?? '-' }}</td>
                                                    <td>{{ $query->created_at?->format('d-m-Y') ?? '-' }}</td>
                                                    <td>{{ $query->email ?: '-' }}</td>
                                                    <td>{{ $query->mobile ?: '-' }}</td>
                                                    <td>{{ $query->email ?: '-' }}</td>
                                                    <td>
                                                        <a href="{{ route('queries.show', ['id' => $query->id, 'tab' => 'details']) }}">
                                                            {{ $query->id }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $bookingDate ? \Carbon\Carbon::parse($bookingDate)->format('d-m-Y') : '-' }}</td>
                                                    <td>{{ $query->name ?: '-' }}</td>
                                                    <td>{{ $query->destinationCity->name ?? '-' }}</td>
                                                    <td>{{ $pax }}</td>
                                                    <td>{{ number_format($row->sellingMinor / 100, 2) }}</td>
                                                    <td>{{ number_format($row->costs['flight'] / 100, 2) }}</td>
                                                    <td>{{ number_format($row->costs['hotel'] / 100, 2) }}</td>
                                                    <td>{{ number_format($row->costs['tour'] / 100, 2) }}</td>
                                                    <td>{{ number_format($row->costs['visa'] / 100, 2) }}</td>
                                                    <td>{{ number_format($row->costs['cruise'] / 100, 2) }}</td>
                                                    <td>0</td>
                                                    <td>{{ number_format($row->buyingMinor / 100, 2) }}</td>
                                                    <td>{{ number_format($row->grossProfitMinor / 100, 2) }}</td>
                                                    <td>0</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @if ($queries->isEmpty())
                                    <div style="text-align:center;padding:40px 0;font-size:14px;color:#999">No Data</div>
                                @else
                                    <div class="mt-3" style="padding:10px;">
                                        {{ $queries->links() }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
