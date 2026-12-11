@extends('layouts.app')
@section('content')
    </div>
    <div class="wrapper">
        <div class="container-fluid">
            <div class="main-content">
                <div class="page-content">
                    <div class="newboxheading">
                        <div class="newhead">Landing Pages<div class="newoptionmenu">
                                <div>
                                    <a href="{{ route('landing-page.create') }}">
                                        <button type="button" class="btn btn-secondary btn-lg waves-effect waves-light" style="margin-bottom:20px;">Create Landing Page</button>
                                    </a>
                                </div>
                                <div>
                                    <form action="{{ route('landing-page.index') }}" method="get">
                                        <input type="text" name="keyword" class="form-control" placeholder="Search by name" value="{{ $keyword }}" style="margin-top: 3px;">
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class=" ">
                        <div class="col-md-12 col-xl-12" style="padding-top:32px;">
                            <div class="card">
                                <div class="card-body" style="padding:0px;">
                                    @if (session('success'))
                                        <div class="alert alert-success">{{ session('success') }}</div>
                                    @endif
                                    <table class="table table-hover mb-0">
                                            <thead>
                                                <tr>
                                                    <th width="18">ID</th>
                                                    <th width="111">Template&nbsp;Name </th>
                                                    <th width="113">Banner&nbsp;Heading </th>
                                                    <th width="134">Banner&nbsp;Subheading </th>
                                                    <th width="100">Main&nbsp;Heading </th>
                                                    <th width="121">Status</th>
                                                    <th width="130">By</th>
                                                    <th width="1%">&nbsp;</th>
                                                    <th width="1%">&nbsp;</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($landingPages as $landingPage)
                                                    <tr>
                                                        <td>{{ $landingPage->id }}</td>
                                                        <td>{{ $landingPage->name }}</td>
                                                        <td>{{ $landingPage->banner_heading }}</td>
                                                        <td>{{ $landingPage->banner_sub_heading }}</td>
                                                        <td>{{ $landingPage->main_heading }}</td>
                                                        <td>
                                                            <span class="badge {{ $landingPage->status ? 'badge-success' : 'badge-secondary' }}">
                                                                {{ $landingPage->status ? 'Active' : 'Inactive' }}
                                                            </span>
                                                        </td>
                                                        <td>{{ optional($landingPage->created_at)->format('d-m-Y h:i A') }}</td>
                                                        <td>
                                                            <a class="dropdown-item neweditpan"
                                                                href="{{ route('landing-page.public', $landingPage->slug) }}"
                                                                target="_blank" rel="noopener">
                                                                <i class="fa fa-eye" aria-hidden="true"></i> View
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <a class="dropdown-item neweditpan"
                                                                href="{{ route('landing-page.edit', $landingPage) }}">
                                                                <i class="fa fa-pencil" aria-hidden="true"></i> Edit
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="9" class="text-center">No landing pages found.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    <div class="mt-3 pageingouter">
                                        <div
                                            style="float: left; font-size: 13px; padding: 7px 11px; border: 1px solid #ededed; background-color: #fff; color: #000;">
                                            Total Records: <strong>{{ $landingPages->total() }}</strong></div>
                                        {{ $landingPages->links() }}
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
