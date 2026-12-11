@extends('layouts.app')
@section('content')
</div>
<div class="wrapper">
    <div class="container-fluid">
        <div class="main-content">
            <div class="page-content">
                <div class="newboxheading">
                    <div class="newhead">
                        Notes Report
                        <div class="newoptionmenu">
                            <form action="{{ route('note-report') }}" method="GET">
                                <div class="d-flex flex-wrap align-items-center" style="gap:5px">
                                    <input type="date" class="form-control" id="startDate" name="startDate"  value="{{ request('startDate') }}" aria-label="From date" style="width:145px">
                                    <input type="date" class="form-control" id="endDate" name="endDate" value="{{ request('endDate') }}" aria-label="To date" style="width:145px">
                                    <input class="form-control" name="keyword" value="{{ request('keyword') }}"  placeholder="Search ID, name, email, mobile or note" style="width:250px">
                                    <select name="searchcity" class="form-control" style="width:160px">
                                        <option value="">All Destinations</option>
                                        @foreach ($destinations as $destination)
                                            <option value="{{ $destination->id }}" @selected(request('searchcity') == $destination->id)>
                                                {{ $destination->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <select name="searchusers" class="form-control" style="width:150px">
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
                                    <a href="{{ route('note-report') }}" class="btn btn-light">Clear</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 col-xl-12" style="padding-top:32px">
                    <div class="card" style="min-height:500px;overflow:hidden">
                        <div class="card-body" style="padding:0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Client</th>
                                            <th>Source</th>
                                            <th>Notes</th>
                                            <th>Destination</th>
                                            <th>Pax</th>
                                            <th>Status</th>
                                            <th>Assigned To</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($notes as $note)
                                            @php($query = $note->queryRecord)
                                            <tr>
                                                <td>
                                                    <a href="{{ route('queries.show', ['id' => $query->id, 'tab' => 'details']) }}">
                                                        #{{ $query->id }}
                                                    </a>
                                                </td>
                                                <td>
                                                    {{ $query->name }}
                                                    @if ($query->mobile)
                                                        <br><small>{{ $query->mobile }}</small>
                                                    @endif
                                                    @if ($query->email)
                                                        <br><small>{{ $query->email }}</small>
                                                    @endif
                                                </td>
                                                <td>{{ $query->leadSource ?: '-' }}</td>
                                                <td>
                                                    {!! nl2br(e($note->details)) !!}
                                                    <br>
                                                    <small class="text-muted">
                                                        {{ $note->date_added?->format('d M Y, h:i A') ?? '-' }}
                                                        &middot; {{ $note->author?->name ?? 'Unknown User' }}
                                                    </small>
                                                </td>
                                                <td>{{ $query->destinationCity?->name ?? $query->destination ?? '-' }}</td>
                                                <td>
                                                    {{ $query->adult ?? 0 }} Adult -
                                                    {{ $query->child ?? 0 }} Child -
                                                    {{ $query->infant ?? 0 }} Infant
                                                </td>
                                                <td>{{ $query->status?->name ?? '-' }}</td>
                                                <td>{{ $query->assignedUser?->name ?? 'Unassigned' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center text-muted" style="padding:40px">
                                                    No notes found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if ($notes->hasPages())
                                <div class="mt-3" style="padding:10px">
                                    {{ $notes->links() }}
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
