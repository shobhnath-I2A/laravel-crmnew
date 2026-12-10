@extends('layouts.app')
@section('content')
</div>
<div class=wrapper>
    <div class=container-fluid>
        <div class=main-content>
            <div class=page-content>
                <div class=newboxheading>
                    <div class=newhead>Collection Report<div class=newoptionmenu>
                            <form action="{{ route('collect-report') }}" method="GET">
                                <table border=0 cellpadding=0 cellspacing=0>
                                    <tbody>
                                        <tr>
                                            <td><input class="form-control hasDatepicker" id=startDate name=startDate
                                                    readonly placeholder=From value="{{ request('startDate') }}" style=width:130px></td>
                                            <td style=padding-left:5px><input class="form-control hasDatepicker"
                                                    id=endDate name=endDate readonly placeholder=To value="{{ request('endDate') }}"
                                                    style=width:130px></td>
                                            <td style=padding-left:5px><input name=keyword class=form-control
                                                    value="{{ request('keyword') }}"
                                                    placeholder="query, payment, transaction id" style=width:150px>
                                            </td>
                                            <td style=padding-left:5px><select name=transectionType class=form-control
                                                    style=width:130px>
                                                    <option value="">All Type</option>
                                                    <option value="Online" @selected(request('transectionType') === 'Online')>Online</option>
                                                    <option value="Cash" @selected(request('transectionType') === 'Cash')>Cash</option>
                                                    <option value="Checks" @selected(request('transectionType') === 'Checks')>Checks</option>
                                                    <option value="NEFT" @selected(request('transectionType') === 'NEFT')>NEFT</option>
                                                    <option value="Mobile Payment" @selected(request('transectionType') === 'Mobile Payment')>Mobile Payment</option>
                                                </select></td>
                                            <td style=padding-left:5px><select name=status class=form-control
                                                    style=width:130px>
                                                    <option value="">All Status</option>
                                                    <option value="1" @selected(request('status') === '1')>Paid</option>
                                                    <option value="2" @selected(request('status') === '2')>Scheduled</option>
                                                    <option value="3" @selected(request('status') === '3')>Overdue</option>
                                                </select> </td>
                                            <td style=padding-left:5px><button type=submit
                                                    class="btn btn-secondary btn-lg waves-effect waves-light"
                                                    style="padding:6px 10px"><i class="fa fa-search" aria-hidden=true></i>
                                                    Search</button></td>
                                            <td>&nbsp;</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </form>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="col-md-12 col-xl-12" style=padding-top:45px>
                        <div class=card style=min-height:500px;overflow:hidden>
                            <div class=card-body style=padding:0>
                                <div style=padding:10px>
                                    <table width=100% border=0 cellpadding=0 cellspacing=0>
                                        <tbody>
                                            <tr>
                                                <td width=33% align=left valign=top>
                                                    <div class=statusbox style=background-color:#655be6>
                                                        <div style=margin-bottom:0;font-size:30px;line-height:38px>
                                                            ₹ {{ number_format($totalMinor / 100, 2) }}
                                                        </div>Total Amount
                                                    </div>
                                                </td>
                                                <td width=33% align=left valign=top>
                                                    <div class=statusbox style=background-color:#0cb5b5>
                                                        <div style=margin-bottom:0;font-size:30px;line-height:38px>₹ {{ number_format($receivedMinor / 100, 2) }}
                                                        </div>
                                                        Received
                                                    </div>
                                                </td>
                                                <td width=33% align=left valign=top>
                                                    <div class=statusbox style=background-color:#e45555;margin-right:0>
                                                        <div style=margin-bottom:0;font-size:30px;line-height:38px>₹ {{ number_format($pendingMinor / 100, 2) }}
                                                        </div>Pending
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <table class="table table-hover mb-0" style="border:1px solid #ddd">
                                    <thead>
                                        <tr>
                                            <th>Query ID </th>
                                            <th>Portal</th>
                                            <th>Payment ID </th>
                                            <th>Transaction ID</th>
                                            <th>Client</th>
                                            <th>Type</th>
                                            <th>Amount</th>
                                            <th>Payment Date</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($collection as $row)
                                            @php
                                                $query = $row->query;
                                            @endphp
                                            <tr>
                                                <td>
                                                    @if ($query)
                                                        <a href="{{ route('queries.show', ['id' => $query->id, 'tab' => 'billing']) }}">#{{ $query->id }}</a>
                                                    @else
                                                        #{{ $row->queryId }}
                                                    @endif
                                                </td>
                                                <td>{{ $row->portal }}</td>
                                                <td>{{ $row->paymentId }}</td>
                                                <td>{{ $row->transactionId }}</td>
                                                <td>{{ $query->name ?? '-' }}</td>
                                                <td>{{ $row->method }}</td>
                                                <td>₹ {{ number_format($row->amountMinor / 100, 2) }}</td>
                                                <td>{{ $row->date ? $row->date->format('d/m/Y - h:i A') : '-' }}</td>
                                                <td>
                                                    @if ($row->status === 'Paid')
                                                        <span class="badge badge-success">Paid</span>
                                                    @elseif ($row->status === 'Overdue')
                                                        <span class="badge badge-danger">Overdue</span>
                                                    @else
                                                        <span class="badge badge-secondary">Scheduled</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                @if ($collection->isEmpty())
                                    <div style="text-align:center;padding:40px 0;font-size:14px;color:#999">No Data</div>
                                @else
                                    <div style="float:left;font-size:13px;padding:7px 11px;">Total Records: <strong>{{ $collection->total() }}</strong></div>
                                    <div class="mt-3" style="padding:10px;">{{ $collection->links() }}</div>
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
