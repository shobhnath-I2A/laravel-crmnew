@extends('layouts.app')
@section('content')
</div>
<div class=wrapper>
    <div class=container-fluid>
        <div class=main-content>
            <div class=page-content>
                <div class=newboxheading>
                    <div class=newhead>Tours Report<div class=newoptionmenu>
                            <form action="{{ route('tour-report') }}" method="GET">
                                <table border=0 cellpadding=0 cellspacing=0>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <input class="form-control hasDatepicker" id="startDate" name="startDate" readonly placeholder="From" value="{{ request('startDate') }}" style="width:130px;">
                                            </td>
                                            <td style=padding-left:5px>
                                                <input class="form-control hasDatepicker" id="endDate" name="endDate" readonly placeholder="To" value="{{ request('endDate') }}" style="width:130px">
                                            </td>
                                            <td style=padding-left:5px>
                                                <input name="keyword" class="form-control"  value="{{ request('keyword') }}" placeholder="Search by name, email, mobile" style="width:150px">
                                            </td>
                                            <td style="padding-left:5px">
                                                <select name="searchcity" class="form-control"  style="width:130px">
                                                    <option value="">All Destinations</option>
                                                    @foreach ($destinations as $destination)
                                                        <option value="{{ $destination->id }}" @selected(request('searchcity') == $destination->id)>
                                                            {{ $destination->name }}
                                                        </option>
                                                    @endforeach
                                                </select></td>
                                            <td style="padding-left:5px">
                                                <select name="searchusers" class="form-control" style="width:130px;">
                                                    <option value="">All Users</option>
                                                    @foreach ($users as $user)
                                                        <option value="{{ $user->id }}" @selected(request('searchusers') == $user->id)>
                                                            {{ $user->name }}
                                                        </option>
                                                    @endforeach
                                                </select></td>
                                            <td style="padding-left:5px">
                                                <button type=submit class="btn btn-secondary btn-lg waves-effect waves-light" style="padding:6px 10px"><i class="fa fa-search" aria-hidden=true></i>Search</button></td>
                                            <td>&nbsp;</td>
                                            <td>
                                                @if (request()->boolean('cal'))
                                                    <a href="{{ route('tour-report', request()->except(['cal', 'calMonth'])) }}" class="btn btn-secondary btn-lg waves-effect waves-light" style="padding:6px 10px">
                                                        <i class="fa fa-table" aria-hidden=true></i> List View
                                                    </a>
                                                @else
                                                    <a href="{{ route('tour-report', array_merge(request()->except('page'), ['cal' => 1])) }}" class="btn btn-secondary btn-lg waves-effect waves-light" style="padding:6px 10px">
                                                        <i class="fa fa-calendar" aria-hidden=true></i> Calendar View
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </form>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="col-md-12 col-xl-12" style="padding-top:45px">
                        <div class="card" style="min-height:500px;overflow:hidden">
                            <div class="card-body" style="padding:0">
                                <div style="margin-bottom:0;padding:10px">
                                    <table width=100% border=0 cellpadding=0 cellspacing=0>
                                        <tbody>
                                            <tr>
                                                <td width=33% align=left valign=top>
                                                    <div class="statusbox" style="background-color:#655be6">
                                                        <div style="margin-bottom:0;font-size:30px;line-height:38px">{{ number_format($totalTours) }}
                                                        </div>
                                                        Total Tours
                                                    </div>
                                                </td>
                                                <td width=33% align=left valign=top>
                                                    <div class="statusbox" style="background-color:#0cb5b5">
                                                        <div style="margin-bottom:0;font-size:30px;line-height:38px">{{ number_format($completedTours) }}
                                                        </div>
                                                        Completed Tours
                                                    </div>
                                                </td>
                                                <td width=33% align=left valign=top>
                                                    <div class="statusbox" style="background-color:#e45555;margin-right:0">
                                                        <div style="margin-bottom:0;font-size:30px;line-height:38px">{{ number_format($upcomingTours) }}
                                                        </div>
                                                        Upcoming Tours
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                @if ($calendarMode)
                                    @php
                                        $calendarStart = $calendarMonth->copy()->startOfWeek(Carbon\CarbonInterface::SUNDAY);
                                        $calendarEnd = $calendarMonth->copy()->endOfMonth()->endOfWeek(Carbon\CarbonInterface::SATURDAY);
                                        $calendarCurrent = $calendarStart->copy();
                                    @endphp
                                    <div class="d-flex justify-content-between align-items-center" style="padding:10px;">
                                        <a href="{{ route('tour-report', array_merge(request()->except(['calMonth', 'page']), ['cal' => 1, 'calMonth' => $calendarMonth->copy()->subMonth()->format('Y-m')])) }}" class="btn btn-light btn-sm">
                                            &laquo; Previous
                                        </a>
                                        <strong>{{ $calendarMonth->format('F Y') }}</strong>
                                        <a href="{{ route('tour-report', array_merge(request()->except(['calMonth', 'page']), ['cal' => 1, 'calMonth' => $calendarMonth->copy()->addMonth()->format('Y-m')])) }}" class="btn btn-light btn-sm">
                                            Next &raquo;
                                        </a>
                                    </div>
                                    <table class="table table-bordered mb-0" style="table-layout:fixed;">
                                        <thead>
                                            <tr>
                                                @foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $dayName)
                                                    <th class="text-center">{{ $dayName }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @while ($calendarCurrent->lte($calendarEnd))
                                                <tr>
                                                    @for ($day = 0; $day < 7; $day++)
                                                        @php
                                                            $cellDate = $calendarCurrent->copy();
                                                            $dayTours = $calendarTours->filter(function ($tour) use ($cellDate) {
                                                                return $tour->start_date
                                                                    && $tour->end_date
                                                                    && $cellDate->between($tour->start_date, $tour->end_date);
                                                            });
                                                            $calendarCurrent->addDay();
                                                        @endphp
                                                        <td style="height:110px;vertical-align:top;{{ $cellDate->month !== $calendarMonth->month ? 'background:#f7f7f7;' : '' }}">
                                                            <strong>{{ $cellDate->day }}</strong>
                                                            @foreach ($dayTours as $tour)
                                                                <div style="margin-top:4px;padding:3px;background:#e8f4ff;border-radius:3px;font-size:11px;overflow:hidden;">
                                                                    <a href="{{ route('queries.show', ['id' => $tour->queryId, 'tab' => 'details']) }}">
                                                                        {{ $tour->name ?: ('Query #' . $tour->queryId) }}
                                                                    </a>
                                                                </div>
                                                            @endforeach
                                                        </td>
                                                    @endfor
                                                </tr>
                                            @endwhile
                                        </tbody>
                                    </table>
                                @else
                                <table class="table table-hover mb-0" style="border:1px solid #ddd">
                                    <thead>
                                        <tr>
                                            <th>Query ID </th>
                                            <th>Package</th>
                                            <th>Client</th>
                                            <th>Status</th>
                                            <th>Assigned</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($tours as $tour)
                                            @php
                                                $query = $tour->queryData;
                                                $isCompleted = $tour->end_date && $tour->end_date->lt(today());
                                                $statusName = $isCompleted
                                                    ? 'Completed'
                                                    : ($tour->start_date && $tour->start_date->gt(today()) ? 'Upcoming' : 'In Progress');
                                            @endphp
                                            <tr>
                                                <td>
                                                    @if ($query)
                                                        <a href="{{ route('queries.show', ['id' => $query->id, 'tab' => 'details']) }}">
                                                            #{{ $query->id }}
                                                        </a>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $tour->name ?: '-' }}
                                                    @if ($tour->start_date || $tour->end_date)
                                                        <br>
                                                        <small>
                                                            {{ $tour->start_date?->format('d/m/Y') ?? '-' }}
                                                            -
                                                            {{ $tour->end_date?->format('d/m/Y') ?? '-' }}
                                                        </small>
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $query->name ?? '-' }}
                                                    @if ($query?->email)
                                                        <br><small>{{ $query->email }}</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($isCompleted)
                                                        <span class="badge badge-success">{{ $statusName }}</span>
                                                    @elseif ($statusName === 'In Progress')
                                                        <span class="badge badge-warning">{{ $statusName }}</span>
                                                    @else
                                                        <span class="badge badge-info">{{ $statusName }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $query?->assignedUser?->name ?? 'Unassigned' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                @if ($tours->isEmpty())
                                    <div style="text-align:center;padding:40px 0;font-size:14px;color:#999">No Data</div>
                                @else
                                    <div class="mt-3" style="padding:10px;">
                                        {{ $tours->links() }}
                                    </div>
                                @endif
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
