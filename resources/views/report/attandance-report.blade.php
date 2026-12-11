@extends('layouts.app')
@section('content')
</div>
<div class="wrapper">
    <div class="container-fluid">
        <div class="main-content">
            <div class="page-content">
                <div class="newboxheading">
                    <div class="newhead">
                        {{ $periodTitle }}
                        <div class="newoptionmenu">
                            <form action="{{ route('attandance-report') }}" method="GET">
                                <div class="d-flex flex-wrap align-items-center" style="gap:5px">
                                    <select name="attandancedays" class="form-control" style="width:220px">
                                        <option value="1" @selected($period === 1)>Today's Attendance</option>
                                        <option value="2" @selected($period === 2)>Last 7 Days Attendance</option>
                                        <option value="3" @selected($period === 3)>This Month Attendance</option>
                                        <option value="4" @selected($period === 4)>Last Month Attendance</option>
                                    </select>
                                    <select name="searchusers" class="form-control" style="width:190px">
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
                                    <a href="{{ route('attandance-report') }}" class="btn btn-light">Reset</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 col-xl-12" style="padding-top:34px">
                    <div class="card" style="min-height:500px">
                        <div class="card-body" style="padding:0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th colspan="7" class="text-left">{{ $rangeLabel }}</th>
                                        </tr>
                                        <tr>
                                            <th style="width:5%">Sr.</th>
                                            <th style="width:25%">Name</th>
                                            <th class="text-center">First Login Time</th>
                                            <th class="text-center">Sessions</th>
                                            <th class="text-center">Last Update</th>
                                            <th class="text-center">Type</th>
                                            <th class="text-center">Working Hours</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($attendanceRows as $row)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td><strong>{{ $row->user->name }}</strong></td>
                                                <td class="text-center">
                                                    {{ $row->firstLogin?->format('h:i A') ?? '-' }}
                                                </td>
                                                <td class="text-center">{{ $row->sessionCount }}</td>
                                                <td class="text-center">
                                                    {{ $row->lastUpdate?->format('d M Y, h:i A') ?? '-' }}
                                                </td>
                                                <td class="text-center">
                                                    @if ($row->type === 'Present')
                                                        <span class="badge badge-success">Present</span>
                                                    @else
                                                        <span class="badge badge-danger">Absent</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">{{ $row->workingHours }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted" style="padding:40px">
                                                    No users found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <p class="text-muted" style="padding:10px;margin-bottom:0">
                                Attendance tracking starts after this feature is deployed; earlier periods have no recorded attendance.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
