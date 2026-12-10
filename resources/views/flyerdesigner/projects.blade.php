<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Projects - Flyer Designer</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link href="{{ asset('flyerdesigner/css/flyerdesigner.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body style="background-color:#FFFFFF;">
    <div class="left">
        <a href="{{ route('flyer-designer.index') }}"><i class="fa fa-home" aria-hidden="true"></i><div>Home</div></a>
        <a href="{{ route('flyer-designer.projects') }}" class="active"><i class="fa fa-sticky-note-o" aria-hidden="true"></i><div>Projects</div></a>
    </div>

    <div class="bodyareahome">
        <div class="bodysections">
            <h1>Projects</h1>

            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            @if ($projects->isEmpty())
                <div style="padding:100px 0;text-align:center;">
                    <div style="margin-bottom:20px;">
                        <img src="{{ asset('flyerdesigner/images/noproject.png') }}" height="128" alt="No projects">
                    </div>
                    <h1 style="font-size:22px;font-weight:700;">What would you like to create?</h1>
                    <div class="lighttext">Your story matters, spark it!</div>
                    <a href="{{ route('flyer-designer.index') }}" class="btn btn-primary btn-sm">Create a project</a>
                </div>
            @else
                <table class="table">
                    <thead class="thead-dark">
                        <tr>
                            <th width="1%">#</th>
                            <th width="30%">Name</th>
                            <th>Type</th>
                            <th>Size</th>
                            <th>Last Update</th>
                            <th width="20%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                            <tr>
                                <th>{{ $projects->firstItem() + $loop->index }}</th>
                                <td>{{ $project->name ?: 'Untitled Project' }}</td>
                                <td><span class="badge badge-primary">{{ $project->projectType ?: 'Custom' }}</span></td>
                                <td>{{ $project->pageWidth ?: '-' }} - {{ $project->pageHeight ?: '-' }}</td>
                                <td>{{ $project->updated_at ? $project->updated_at->format('d/m/Y h:i A') : '-' }}</td>
                                <td>
                                    <button type="button" class="btn btn-primary btn-sm" disabled>
                                        <i class="fa fa-pencil" aria-hidden="true"></i> Edit
                                    </button>
                                    <form action="{{ route('flyer-designer.projects.destroy', $project) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this project?');">
                                            <i class="fa fa-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-3 pageingouter">
                    <div style="float:left;font-size:13px;padding:7px 11px;border:1px solid #ededed;background:#fff;">
                        Total Records: <strong>{{ $projects->total() }}</strong>
                    </div>
                    <div class="pagingnumbers">{{ $projects->links() }}</div>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
