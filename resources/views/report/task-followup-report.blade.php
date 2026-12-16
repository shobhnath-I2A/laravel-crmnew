@extends('layouts.app')
@section('content')
</div>
<div class=wrapper>
    <div class=container-fluid>
        <div class=main-content>
            <div class=page-content>
                <div class=newboxheading>
                    <div class=newhead>Task's / Followup's Report<div class=newoptionmenu>
                            <form action="{{ route('task-followup-report') }}" method="GET">
                                <table border=0 cellpadding=0 cellspacing=0>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <input type="date" class="form-control hasDatepicker" id="startDate" name="startDate" placeholder=From value="{{ request('startDate') }}" style=width:130px>
                                            </td>
                                            <td style=padding-left:5px>
                                                <input type="date" class="form-control hasDatepicker" id="endDate" name="endDate"  placeholder=To value="{{ request('endDate') }}" style=width:130px>
                                            </td>
                                            <td style=padding-left:5px>
                                                <input name=keyword class=form-control value="{{ request('keyword') }}" placeholder="Search by name, email, mobile" style=width:150px>
                                            </td>
                                            <td style=padding-left:5px>
                                                <select name=searchusers class=form-control style=width:130px>
                                                    <option value="">All Users</option>
                                                    @foreach ($users as $user)
                                                        <option value="{{ $user->id }}" @selected(request('searchusers') == $user->id)>
                                                            {{ $user->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td style=padding-left:5px>
                                                <button type=submit class="btn btn-secondary btn-lg waves-effect waves-light" style="padding:6px 10px"><i class="fa fa-search" aria-hidden=true></i> Search</button>
                                            </td>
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
                                <div style=margin-bottom:0;padding:10px>
                                    <table width=100% border=0 cellpadding=0 cellspacing=0>
                                        <tbody>
                                            <tr>
                                                <td width=33% align=left valign=top>
                                                    <div class=statusbox style=background-color:#655be6>
                                                        <div style=margin-bottom:0;font-size:30px;line-height:38px>{{ number_format($scheduledTasks) }} </div>
                                                        Scheduled
                                                    </div>
                                                </td>
                                                <td width=33% align=left valign=top>
                                                    <div class=statusbox style=background-color:#0cb5b5>
                                                        <div style=margin-bottom:0;font-size:30px;line-height:38px>{{ number_format($doneTasks) }} </div>
                                                        Done
                                                    </div>
                                                </td>
                                                <td width=33% align=left valign=top>
                                                    <div class=statusbox style=background-color:#e45555;margin-right:0>
                                                        <div style=margin-bottom:0;font-size:30px;line-height:38px>{{ number_format($pendingTasks) }} </div>
                                                        Pending
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <table class="table table-hover mb-0" style="border:1px solid #ddd">
                                    <thead>
                                        <tr>
                                            <th width=5% align=center>&nbsp;</th>
                                            <th>Client</th>
                                            <th>Query ID </th>
                                            <th>Details</th>
                                            <th>Reminder</th>
                                            <th>Status</th>
                                            <th>Assigned</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($tasks as $task)
                                            @php
                                                $query = $task->queryData;
                                                $assignee = $task->assignedUser ?? $query?->assignedUser;
                                            @endphp
                                            <tr>
                                                <td align=center>
                                                    @if ($task->status == 0)
                                                        <i class="fa fa-clock-o text-danger" aria-hidden=true></i>
                                                    @else
                                                        <i class="fa fa-check-circle text-success" aria-hidden=true></i>
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $query->name ?? '-' }}
                                                    @if ($query?->email)
                                                        <br><small>{{ $query->email }}</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($query)
                                                        <a href="{{ route('queries.show', ['id' => $query->id, 'tab' => 'followups']) }}">
                                                            #{{ $query->id }}
                                                        </a>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $task->details ?: ($task->taskType ?: '-') }}
                                                </td>
                                                <td>
                                                    {{ $task->reminderDate ? $task->reminderDate->format('d/m/Y h:i A') : 'No reminder' }}
                                                </td>
                                                <td>
                                                    @if ($task->status == 1)
                                                        <span class="badge badge-success">Done</span>
                                                    @elseif ($task->reminderDate && $task->reminderDate->isPast())
                                                        <span class="badge badge-danger">Overdue</span>
                                                    @else
                                                        <span class="badge badge-secondary">Pending</span>
                                                    @endif
                                                </td>
                                                <td>{{ $assignee?->name ?? 'Unassigned' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                @if ($tasks->isEmpty())
                                    <div style="text-align:center;padding:40px 0;font-size:14px;color:#999">No Data</div>
                                @else
                                    <div class="mt-3" style="padding:10px;">
                                        {{ $tasks->links() }}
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
