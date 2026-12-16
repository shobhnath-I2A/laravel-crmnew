@extends('layouts.app')
@section('content')
</div>
<!-- Resources -->
<div class="wrapper">
    <div class="container-fluid" style="padding-left: 25px !important; padding-right: 25px !important; padding-top: 8px !important;">
        <div class="row">
            <div class="col-xl-4">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card"
                            style="overflow: hidden; background-image: url({{ asset('assets/images/grnbx.png') }}); background-repeat: no-repeat; background-position: right top; background-size: auto 100%; position:relative;">
                            <div class="card-body" style="padding: 16px;">
                                <h2 class="morningh2">{{ $greeting }}</h2>
                                <div style="font-size:14px; font-weight:600;">{{ Auth::user()->name ?? '' }}</div>
                                <div style="position: absolute; right: 10px; top: 20px; text-align: center; line-height: 18px; font-size: 12px; color: #fff; font-weight: 700; text-transform: uppercase; width: 32%;">
                                    <span style="font-size:22px; font-weight:600;">{{ now()->format('d') }}</span>
                                    <div style="text-align:center;">{{ now()->format('D, F Y') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-xl-4">
                                        <div class="bigbtntab">
                                           <a  href="#" onclick="openSidebar('Add Client','{{ route('clients.create') }}')">
                                                <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                                    <tr>
                                                        <td colspan="2" align="center" bgcolor="#e0f5f1">
                                                           <img  src="{{ asset('assets/images/icons8-circled-user-male-skin-type-7-64.png') }}" width="20" />
                                                        </td>
                                                        <td width="75%"> Client </td>
                                                    </tr>
                                                </table>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-xl-4">
                                        <div class="bigbtntab">
                                            <a onclick="openSidebar('Create Query','{{ route('queries.create') }}')">
                                                <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                                    <tr>
                                                        <td colspan="2" align="center" bgcolor="#e0f5f1">
                                                            <img src="{{ asset('assets/images/icons8-new-copy-80.png') }}" width="20" />
                                                        </td>
                                                        <td width="75%"> Query </td>
                                                    </tr>
                                                </table>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-xl-3" style="display:none;">
                                        <div class="bigbtntab">
                                            <a href="display.html?ga=query">
                                                <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                                    <tr>
                                                        <td colspan="2" align="center" bgcolor="#f5e0ee">
                                                            <img src="{{ asset('assets/images/icons8-open-envelope-80.png') }}" width="20" />
                                                        </td>
                                                        <td width="75%">Send Email </td>
                                                    </tr>
                                                </table>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-xl-4">
                                        <div class="bigbtntab">
                                            <a  onclick="openSidebar('Create Itinerary','{{ route('itineraries.create') }}')" >
                                                <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                                    <tr>
                                                        <td colspan="2" align="center" bgcolor="#ede5fd">
                                                            <img src="{{ asset('assets/images/icons8-open-box-64.png') }}" width="20" />
                                                        </td>
                                                        <td width="75%"> Itinerary </td>
                                                    </tr>
                                                </table>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="card">
                            <a href="{{ route('queries.index') }}" style="color:#000;">
                                <div class="card-body">
                                    <div class="cardsmheading">Today's Queries</div>
                                    <div class="cardnumberbig">0 <i class="fa fa-external-link" aria-hidden="true" style="background-color:#5eaafd33; color:#3892ca;"></i></div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="card">
                            <a href="{{ route('queries.index') }}"
                                style="color:#000;">
                                <div class="card-body">
                                    <div class="cardsmheading">Total Queries</div>
                                    <div class="cardnumberbig"> {{ $totalQueries ?? 0 }} <i class="fa fa-external-link" aria-hidden="true" style="background-color:#a0a0a033; color:#6e6e6e;"></i></div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="card">
                            <a href="{{ route('queries.index') }}?statusId=8"
                                style="color:#000;">
                                <div class="card-body">
                                    <div class="cardsmheading">Proposal Sent</div>
                                    <div class="cardnumberbig">
                                        {{ $proposalSent ?? 0 }} <i class="fa fa-external-link" aria-hidden="true" style="background-color:#cc00a917; color:#cc00a9;"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="card">
                           <a href="{{ route('queries.index') }}?statusId=9" style="color:#000;">
                                <div class="card-body">
                                    <div class="cardsmheading">Total Pro. Conf</div>
                                    <div class="cardnumberbig">
                                        {{ $totalProConf ?? 0 }} <i class="fa fa-external-link" aria-hidden="true"  style="background-color:#389aca33; color:#389aca;"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="card">
                            <a href="{{ route('queries.index') }}?statusId=5"
                                style="color:#000;">
                                <div class="card-body">
                                    <div class="cardsmheading">Total Confirmed</div>
                                    <div class="cardnumberbig">
                                        {{ $totalConfirmed ?? 0 }} <i class="fa fa-external-link" aria-hidden="true"></i></div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="card">
                            <a href="{{ route('queries.index') }}?statusId=7"
                                style="color:#000;">
                                <div class="card-body">
                                    <div class="cardsmheading">Total Lost</div>
                                    <div class="cardnumberbig">
                                        {{ $totalLost ?? 0 }} <i class="fa fa-external-link" aria-hidden="true" style="background-color:#f9392f21; color:#f9392f;"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body" style="height:375px;">
                               <p class="text-muted font-weight-medium mt-1 mb-2 dashheader"> This Year Queries </p>
                                <div id="chartdiv" style="width:100%; height:310px;"></div>
                            </div>
                        </div>
                    </div>
                    <script>
                        function initializeYearQueriesChart() {
                            if (
                                typeof am4core === 'undefined' ||
                                typeof am4charts === 'undefined'
                            ) {
                                console.error('amCharts scripts are missing or have not loaded.');
                                return;
                            }

                            am4core.ready(function () {
                                if (typeof am4themes_animated !== 'undefined') {
                                    am4core.useTheme(am4themes_animated);
                                }
                                var chart = am4core.create(
                                    'chartdiv',
                                    am4charts.XYChart3D
                                );

                                // Assign the data only once.
                                chart.data = {{ \Illuminate\Support\Js::from($monthlyChart) }};

                                var categoryAxis = chart.xAxes.push(
                                    new am4charts.CategoryAxis()
                                );

                                categoryAxis.dataFields.category = 'country';
                                categoryAxis.renderer.minGridDistance = 20;
                                categoryAxis.renderer.labels.template.fontSize = 11;

                                var valueAxis = chart.yAxes.push(
                                    new am4charts.ValueAxis()
                                );

                                valueAxis.min = 0;
                                valueAxis.maxPrecision = 0;

                                var series = chart.series.push(
                                    new am4charts.ColumnSeries3D()
                                );

                                series.dataFields.valueY = 'visits';
                                series.dataFields.categoryX = 'country';
                                series.name = 'Queries';
                                series.tooltipText = '{categoryX}: [bold]{valueY}[/]';
                                series.columns.template.fillOpacity = 0.8;
                                series.columns.template.strokeWidth = 0;

                                series.columns.template.adapter.add(
                                    'fill',
                                    function (fill, target) {
                                        return target.dataItem
                                            ? chart.colors.getIndex(target.dataItem.index)
                                            : fill;
                                    }
                                );

                                chart.cursor = new am4charts.XYCursor();
                                chart.cursor.lineX.strokeOpacity = 0;
                                chart.cursor.lineY.strokeOpacity = 0;
                            });
                        }

                        // Wait for the page and its normal/deferred scripts.
                        if (document.readyState === 'complete') {
                            initializeYearQueriesChart();
                        } else {
                            window.addEventListener('load', initializeYearQueriesChart);
                        }
                    </script>
                </div>
            </div>
            <div class="col-xl-8">
                <div class="row" style="margin-left: -5px;">
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-body">
                                <p class="text-muted font-weight-medium mt-1 mb-2 dashheader">Task / Followup's</p>
                                <div style="height:281px; overflow:auto;">
                                    <div class="taskfollowuplist">
                                        @forelse ($pendingFollowups as $task)
                                            <div class="tasklist">
                                                <div class="heading">
                                                    <a href="{{ route('queries.show', ['id' => $task->queryId, 'tab' => 'followups']) }}"
                                                        style="color:#000000;">
                                                        <i class="fa fa-phone-square" aria-hidden="true"></i>
                                                        &nbsp;{{ $task->queryId }} - {{ $task->details ?: $task->taskType ?: 'Follow-up' }}
                                                    </a>
                                                </div>
                                                <div class="subline">
                                                    <span style="margin-bottom:5px; font-size:12px; color:#FF0000;">
                                                        <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                        {{ $task->reminderDate ? $task->reminderDate->format('d/m/Y-h:i A') : 'No reminder set' }}
                                                    </span>
                                                    - {{ $task->assignedUser?->name ?? 'Unassigned' }}
                                                    <span class="badge badge-danger">Pending</span>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-center text-muted">No pending follow-ups.</div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="card" id="showtodayspayment">
                            <div class="card-body">
                                <p class="text-muted font-weight-medium mt-1 mb-2 dashheader">Payment Collection
                                </p>
                                <div style="height:281px; overflow:auto;">
                                    <table class="table table-hover mb-0" style="border:1px solid #ddd;">
                                        <thead>
                                            <tr>
                                                <th>Query ID </th>
                                                <th>Amount</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($paymentCollection as $schedule)
                                                @php
                                                    $dueDate = $schedule->due_on;
                                                    $isOverdue = $dueDate->lt(today());
                                                    $isDueToday = $dueDate->isToday();
                                                    $currency = $schedule->invoice->currency;
                                                    $currencySymbol = [
                                                        'INR' => '₹',
                                                        'USD' => '$',
                                                        'EUR' => '€',
                                                        'GBP' => '£',
                                                    ][$currency] ?? $currency;
                                                @endphp
                                                <tr style="font-size:12px;">
                                                    <td align="left" valign="top">
                                                        <a href="{{ route('queries.show', $schedule->query_id) }}?tab=billing" style="color: #2b99e7 !important;">#{{ $schedule->query_id }}</a>
                                                        <br />{{ $schedule->creator ? trim($schedule->creator->name . ' ' . $schedule->creator->last_name) : 'N/A' }}<br />{{ $dueDate->format('d/m/Y') }}
                                                    </td>
                                                    <td align="left" valign="top" style="font-size:14px;">
                                                        {{ $currencySymbol }} {{ number_format($schedule->amount_minor / 100, 2) }}
                                                    </td>
                                                    <td align="left" valign="top">
                                                        @if ($isOverdue)
                                                            <span class="badge badge-danger">Overdue</span>
                                                        @elseif ($isDueToday)
                                                            <span class="badge badge-warning">Due Today</span>
                                                        @else
                                                            <span class="badge badge-secondary">Scheduled</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="3" class="text-center text-muted">No pending payments.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3">
                        <div class="card" style="padding:10px;">
                            <div class="watherbox">
                                <div style="padding:21px 0px; text-align:center;">No Data</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3">
                        <div class="card" style="padding:10px;">
                            <div class="watherbox">
                                <div style="padding:21px 0px; text-align:center;">No Data</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3">
                        <div class="card" style="padding:10px;">
                            <div class="watherbox">
                                <div style="padding:21px 0px; text-align:center;">No Data</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3">
                        <div class="card" style="padding:10px;">
                            <div class="watherbox">
                                <div style="padding:21px 0px; text-align:center;">No Data</div>
                            </div>
                        </div>
                    </div>

                   <div class="col-xl-6">
						<div class="card">
                            <div class="card-body" style="height: 365px;">
                                <p class="text-muted font-weight-medium mt-1 mb-2 dashheader">QUERIES BY STATUS</p>
                                <div id="chartdiv2" style="height:292px;"></div>
                                    <script>
                                        function initializeStatusChart() {
                                            if (
                                                typeof am4core === 'undefined' ||
                                                typeof am4charts === 'undefined'
                                            ) {
                                                console.error('amCharts scripts are missing or have not loaded.');
                                                return;
                                            }

                                            am4core.ready(function () {
                                                if (typeof am4themes_animated !== 'undefined') {
                                                    am4core.useTheme(am4themes_animated);
                                                }

                                                var chart = am4core.create('chartdiv2', am4charts.SlicedChart);
                                                chart.hiddenState.properties.opacity = 0;
                                                chart.data = {{ \Illuminate\Support\Js::from($statusChart) }};

                                                var series = chart.series.push(new am4charts.FunnelSeries());
                                                series.colors.step = 2;
                                                series.dataFields.value = 'value';
                                                series.dataFields.category = 'name';
                                                series.alignLabels = false;
                                                series.labels.template.text = '{category}: {share}%';
                                                series.labelsContainer.paddingLeft = 15;
                                                series.labelsContainer.width = 200;
                                            });
                                        }

                                        if (document.readyState === 'complete') {
                                            initializeStatusChart();
                                        } else {
                                            window.addEventListener('load', initializeStatusChart);
                                        }
                                    </script>
							    </div>
							</div>
						</div>
                    <div class="col-xl-6">
                        <div class="card">
                            <div class="card-body">
                                <p class="text-muted font-weight-medium mt-1 mb-2 dashheader">Today Tours (0)</p>
                                <div style="height:251px; overflow:auto;" class="taskfollowuplist">
                                    <div style="padding:20px; text-align:center; font-size:12px;">No Tours Today
                                    </div>
                                </div>
                                <div style=" margin-top:10px;">
                                    <a href="{{ route('tour-report') }}">
                                       <button type="button" class="btn btn-primary btn-lg" style=" width:100%;">View All Tours</button>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-xl-2">
                                <div class="watherbox">
                                    <div style="font-size:16px; font-weight:600;">
                                        <i class="fa fa-map-marker" aria-hidden="true"></i>
                                        Top Destinations
                                    </div>
                                </div>
                            </div>
                            @php
                                $destinationColors = ['#FFE1E1', '#fae4e4', '#f7e7e7', '#f7ebeb', '#f3eeee'];
                            @endphp
                            @forelse ($topDestinations as $destination)
                                <div class="col-xl-2">
                                    <a href="{{ route('queries.index') }}?startDate=&amp;endDate=&amp;keyword=&amp;page=&amp;ga=query&amp;searchcity={{ $destination->id }}&amp;searchusers=&amp;searchsource=" style="color:#000000;">
                                        <div class="card" style="margin:0px; background-color:{{ $destinationColors[$loop->index % count($destinationColors)] }};">
                                            <div class="card-body" style="text-align:center; font-size:16px; padding:7px; font-weight:600;">
                                                {{ $destination->name }} ({{ number_format($destination->query_count) }})
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @empty
                                <div class="col-xl-10">
                                    <div class="watherbox" style="padding:12px 0; text-align:center;">
                                        No destination data
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted font-weight-medium mt-1 mb-2 dashheader">SALES REPS</p>
                        <div style="height:320px; overflow:auto;">
                            <table width="100%" border="0" cellpadding="0" cellspacing="0" style=" font-size:12px;">
                                <tr>
                                    <td align="left" style="padding:5px; border-bottom:1px solid #ddd;">
                                        <strong>Name</strong>
                                    </td>
                                    <td align="center" bgcolor="#F3F3F3"
                                        style="padding:5px;  border-bottom:1px solid #ddd;">
                                        <strong>Assigned</strong>
                                    </td>
                                    <td align="center" bgcolor="#E8FFF1" style="padding:5px;  border-bottom:1px solid #ddd;"><strong>Confirmed </strong></td>
                                </tr>
                                @forelse ($topSalesReps as $salesRep)
                                    <tr>
                                        <td width="72%" align="left" style="padding:5px; border-bottom:1px solid #ddd;">
                                            {{ $loop->iteration }}. {{ $salesRep->name }}
                                        </td>
                                        <td width="28%" align="center" bgcolor="#F3F3F3"
                                            style="padding:5px; border-bottom:1px solid #ddd;">
                                            {{ number_format((int) $salesRep->assigned_queries) }}
                                        </td>
                                        <td width="28%" align="center" bgcolor="#E8FFF1"
                                            style="padding:5px; border-bottom:1px solid #ddd;">
                                            {{ number_format((int) $salesRep->confirmed_queries) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted" style="padding:10px;">
                                            No assigned queries found.
                                        </td>
                                    </tr>
                                @endforelse
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <p class="text-muted font-weight-medium mt-1 mb-2 dashheader">TOP LEAD SOURCES</p>
                        <div style="height:320px; overflow:auto;">
                            <table width="100%" border="0" cellpadding="0" cellspacing="0"
                                style=" font-size:12px;">
                                <tr>
                                    <td align="left" style="padding:5px; border-bottom:1px solid #ddd;">
                                        <strong>Name</strong>
                                    </td>
                                    <td align="center" bgcolor="#F3F3F3"
                                        style="padding:5px;  border-bottom:1px solid #ddd;"><strong>Total Queries
                                        </strong></td>
                                    <td align="center" bgcolor="#E8FFF1"
                                        style="padding:5px;  border-bottom:1px solid #ddd;"><strong>Confirmed
                                        </strong></td>
                                </tr>
                                @forelse ($topLeadSources as $leadSource)
                                    <tr>
                                        <td width="72%" align="left" style="padding:5px; border-bottom:1px solid #ddd;">
                                            {{ $loop->iteration }}. {{ $leadSource->source_name }}
                                        </td>
                                        <td width="28%" align="center" bgcolor="#F3F3F3"
                                            style="padding:5px; border-bottom:1px solid #ddd;">
                                            {{ number_format((int) $leadSource->total_queries) }}
                                        </td>
                                        <td width="28%" align="center" bgcolor="#E8FFF1"
                                            style="padding:5px; border-bottom:1px solid #ddd;">
                                            {{ number_format((int) $leadSource->confirmed_queries) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted" style="padding:10px;">
                                            No lead source data available.
                                        </td>
                                    </tr>
                                @endforelse
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <!-- sn 04-09-2025 -->
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <p class="text-muted font-weight-medium mt-1 mb-2 dashheader">Finance Report</p>
                            <!-- en 04-09-2025 Today Report -->
                            <select id="reportType"
                                class="form-control-sm btn btn-secondary btn-lg waves-effect waves-light btn-primary-gray hideinmobile"
                                style="width:auto; display:inline-block;">
                                <option value="day" selected>Today</option>
                                <option value="month">This Month</option>
                            </select>
                        </div>
                        @php
                            $formatFinanceTotals = static function ($totals) {
                                $symbols = [
                                    'INR' => '₹',
                                    'USD' => '$',
                                    'EUR' => '€',
                                    'GBP' => '£',
                                    'AED' => 'AED ',
                                    'NZD' => 'NZD ',
                                    'CAD' => 'CA$ ',
                                    'AUD' => 'A$ ',
                                ];

                                if (empty($totals)) {
                                    $totals = ['INR' => 0];
                                }

                                return collect($totals)
                                    ->map(function ($amountMinor, $currency) use ($symbols) {
                                        $symbol = $symbols[$currency] ?? ($currency . ' ');

                                        return $symbol . number_format($amountMinor / 100, 2);
                                    })
                                    ->implode(' / ');
                            };
                        @endphp
                        <div id="dayReport">
                            <div id="reportContent">
                                <div
                                    style="padding: 5px; background-color: #d2f1ff; border-radius: 5px; margin-bottom: 4px;">
                                    <table width="100%" border="0" cellpadding="5" cellspacing="0">
                                        <tr>
                                            <td><strong>Today Sales</strong></td>
                                            <td width="40%" align="right" style="font-weight:800;">
                                                {{ $formatFinanceTotals($todaySales) }}
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div
                                    style="padding: 5px; background-color: #D2FFED; border-radius: 5px; margin-bottom: 4px;">
                                    <table width="100%" border="0" cellpadding="5" cellspacing="0">
                                        <tr>
                                            <td><strong>Today Collections</strong></td>
                                            <td width="40%" align="right" style="font-weight:800;">
                                                {{ $formatFinanceTotals($todayCollections) }}
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- <p class="text-muted font-weight-medium mt-1 mb-2 dashheader">Finance Report </p> -->
                        <div id="monthReport" style="display:none;">
                            <div
                                style="padding: 5px; background-color: #d2f1ff; border-radius: 5px; margin-bottom: 4px;">
                                <table width="100%" border="0" cellpadding="5" cellspacing="0"
                                    bordercolor="#CCCCCC">
                                    <tr>
                                        <td><strong>This Month Sales</strong></td>
                                        <td width="40%" align="right" style="font-weight:800;">
                                            {{ $formatFinanceTotals($monthSales) }}
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div
                                style="padding: 5px; background-color:#eee1ff; border-radius: 5px; margin-bottom: 4px;">
                                <table width="100%" border="0" cellpadding="5" cellspacing="0"
                                    bordercolor="#CCCCCC">
                                    <tr>
                                        <td><strong>This&nbsp;Month&nbsp;Expense</strong></td>
                                        <td width="40%" align="right" style="font-weight:800;">
                                            {{ $formatFinanceTotals($monthExpenses) }}
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div
                                style="padding: 5px; background-color: #D2FFED; border-radius: 5px; margin-bottom: 4px;">
                                <table width="100%" border="0" cellpadding="5" cellspacing="0"
                                    bordercolor="#CCCCCC">
                                    <tr>
                                        <td><strong>This&nbsp;Month&nbsp;Collections</strong></td>
                                        <td width="40%" align="right" style="font-weight:800;">
                                            {{ $formatFinanceTotals($monthCollections) }}
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div style="padding: 5px; background-color:#FFE1E1; border-radius: 5px; margin-bottom: 4px;">
                            <table width="100%" border="0" cellpadding="5" cellspacing="0"
                                bordercolor="#CCCCCC">
                                <tr>
                                    <td><strong>Total&nbsp;Pending&nbsp;Collection</strong></td>
                                    <td width="40%" align="right" style="font-weight:800;">
                                        {{ $formatFinanceTotals($pendingCollections) }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div style="padding: 5px; background-color:#FFEEB3; border-radius: 5px; margin-bottom: 4px;">
                            <table width="100%" border="0" cellpadding="5" cellspacing="0"
                                bordercolor="#CCCCCC">
                                <tr>
                                    <td><strong>Total&nbsp;Supplier&nbsp;Pending </strong></td>
                                    <td width="40%" align="right" style="font-weight:800;">
                                        {{ $formatFinanceTotals($supplierPending) }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <table width="100%" border="0" cellpadding="0" cellspacing="0"
                            style="    margin-bottom: 5px; margin-top:5px;">
                            <tr>
                                <td colspan="2" style="padding-right:3px;">
                                    <div
                                        style="padding: 15px 0px; text-align: center; border: 1px solid #ddd; border-radius: 5px; margin-top: 8px; background-color: #f9f9f9;">
                                        <div style="font-size:20px; font-weight:700;">
                                            {{ $formatFinanceTotals($yearSales) }}
                                        </div>
                                        <div style="font-size:12px; font-weight:600;">{{ $reportYear }} Sales</div>
                                    </div>
                                </td>
                                <td width="50%" style="padding-left:3px;">
                                    <div
                                        style="padding: 15px 0px; text-align: center; border: 1px solid #ddd; border-radius: 5px; margin-top: 8px; background-color: #f9f9f9;">
                                        <div style="font-size:20px; font-weight:700;">
                                            {{ $formatFinanceTotals($yearCollections) }}
                                        </div>
                                        <div style="font-size:12px; font-weight:600;">{{ $reportYear }} Collections</div>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <script>
                (function () {
                    var reportType = document.getElementById('reportType');
                    var dayReport = document.getElementById('dayReport');
                    var monthReport = document.getElementById('monthReport');

                    if (!reportType || !dayReport || !monthReport) {
                        return;
                    }

                    reportType.addEventListener('change', function () {
                        var showMonth = reportType.value === 'month';
                        dayReport.style.display = showMonth ? 'none' : '';
                        monthReport.style.display = showMonth ? '' : 'none';
                    });
                })();
            </script>
        </div>
        <!-- end container-fluid -->
    </div>
    <div style="position:fixed; width:100%; height:100%; top:0; left:0; z-index:999; background-color:#00000094; display:none;" id="blackdiv"></div>
</div>
@endsection
