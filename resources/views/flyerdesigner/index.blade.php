@extends('layouts.app')
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Flyer Designer</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <link href="{{ asset('flyerdesigner/css/flyerdesigner.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body style="background-color:#FFFFFF;">
    <div class="left">
        <a href="#" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
            style="background-color:#1473e6;color:#fff;border-radius:32px;width:49px;height:49px;margin:auto;margin-bottom:10px;">
            <i class="fa fa-plus" aria-hidden="true"></i>
        </a>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="top:113px;left:4px;">
            @foreach ($projectTypes as $projectType)
                <form action="{{ route('flyer-designer.projects.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="name" value="New {{ $projectType['name'] }}">
                    <input type="hidden" name="projectType" value="{{ $projectType['name'] }}">
                    <input type="hidden" name="pageWidth" value="{{ $projectType['width'] }}">
                    <input type="hidden" name="pageHeight" value="{{ $projectType['height'] }}">
                    <button type="submit" class="dropdown-item"
                        style="width:100%;border:0;background:#fff;text-align:left;padding:8px 20px;">
                        <i class="fa fa-file-image-o" aria-hidden="true"></i> &nbsp;{{ $projectType['name'] }}
                    </button>
                </form>
            @endforeach
        </div>
        <a href="{{ route('flyer-designer.index') }}" class="active"><i class="fa fa-home" aria-hidden="true"></i><div>Home</div></a>
        <a href="{{ route('flyer-designer.projects') }}"><i class="fa fa-sticky-note-o" aria-hidden="true"></i><div>Projects</div></a>
    </div>

    <div class="bodyareahome">
        <div class="bodysections">
            <div class="lighttext">Here's a few things you can create</div>
            <h1>Tell your story with easy way!</h1>
            <div class="listtypehome">
                @foreach ($projectTypes as $projectType)
                    <form action="{{ route('flyer-designer.projects.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="name" value="New {{ $projectType['name'] }}">
                        <input type="hidden" name="projectType" value="{{ $projectType['name'] }}">
                        <input type="hidden" name="pageWidth" value="{{ $projectType['width'] }}">
                        <input type="hidden" name="pageHeight" value="{{ $projectType['height'] }}">
                        <button type="submit" style="border:0;background:none;padding:0;">
                            <img src="{{ asset('flyerdesigner/images/' . $projectType['image']) }}" alt="{{ $projectType['name'] }}">
                            <div>{{ $projectType['name'] }}</div>
                        </button>
                    </form>
                @endforeach
            </div>
        </div>

        <div class="bodysections">
            <div class="lighttext">Take your designs to the next level</div>
            <h1>Start from a beautiful template</h1>
            <div class="hometemplatelist">
                @forelse ($templates as $template)
                    <a href="{{ route('flyer-designer.projects') }}"><img src="{{ asset($template) }}" alt="Flyer template"></a>
                @empty
                    <div class="text-muted">No templates available.</div>
                @endforelse
            </div>
        </div>

        @if ($recentProjects->isNotEmpty())
            <div class="bodysections">
                <div class="lighttext">Continue where you left off</div>
                <h1>Recent projects</h1>
                @foreach ($recentProjects as $project)
                    <div style="display:inline-block;margin:8px;padding:12px;border:1px solid #ddd;border-radius:5px;">
                        <strong>{{ $project->name ?: 'Untitled Project' }}</strong>
                        <div>{{ $project->projectType ?: 'Custom' }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>
</html>
