<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FlyerProject;
use Illuminate\Support\Facades\Auth;

class FlyerProjectController extends Controller
{
    public function designerIndex()
    {
        $recentProjects = FlyerProject::where('userId', Auth::id())
            ->latest('id')
            ->limit(5)
            ->get();

        $projectTypes = [
            ['name' => 'Instagram Story', 'image' => 'instagramstory.PNG', 'width' => '1080', 'height' => '1920'],
            ['name' => 'Instagram Post', 'image' => 'instagrampost.PNG', 'width' => '1080', 'height' => '1080'],
            ['name' => 'Facebook Post', 'image' => 'facebookpost.PNG', 'width' => '1200', 'height' => '628'],
            ['name' => 'Emailer', 'image' => 'emailer.PNG', 'width' => '600', 'height' => '800'],
            ['name' => 'Custom Size', 'image' => 'customsize.PNG', 'width' => null, 'height' => null],
        ];

        $templates = collect(glob(public_path('flyerdesigner/background/*.{jpg,jpeg,png}', GLOB_BRACE)) ?: [])
            ->sort()
            ->take(5)
            ->map(fn (string $path) => 'flyerdesigner/background/' . basename($path))
            ->values();

        return view('flyerdesigner.index', compact('recentProjects', 'projectTypes', 'templates'));
    }

    public function designerProjects(Request $request)
    {
        $projects = FlyerProject::where('userId', Auth::id())
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        return view('flyerdesigner.projects', compact('projects'));
    }

    public function createDesignerProject(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'projectType' => 'nullable|string|max:255',
            'pageWidth' => 'nullable|string|max:50',
            'pageHeight' => 'nullable|string|max:50',
        ]);

        $project = FlyerProject::create([
            'userId' => Auth::id(),
            'name' => $validated['name'] ?: 'New ' . ($validated['projectType'] ?: 'Flyer'),
            'projectType' => $validated['projectType'] ?: null,
            'pageWidth' => $validated['pageWidth'] ?: null,
            'pageHeight' => $validated['pageHeight'] ?: null,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'data' => $project,
            ], 201);
        }

        return redirect()->route('flyer-designer.projects');
    }

    public function deleteDesignerProject(FlyerProject $flyerProject)
    {
        abort_unless((int) $flyerProject->userId === (int) Auth::id(), 403);
        $flyerProject->delete();

        return redirect()->route('flyer-designer.projects')
            ->with('success', 'Project deleted successfully.');
    }

    // Get all projects of logged-in user
    public function index()
    {
        $projects = FlyerProject::where('userId', Auth::id())
            ->orderBy('id', 'desc')
            ->paginate(20);

        return response()->json([
            'status' => true,
            'data' => $projects
        ]);
    }

    // Store new project
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'nullable|string|max:255',
            'projectType'=> 'nullable|string|max:255',
            'pageWidth'  => 'nullable|string|max:50',
            'pageHeight' => 'nullable|string|max:50',
            'flyerHTML'  => 'nullable|string',
        ]);

        $project = FlyerProject::create([
            'userId'     => Auth::id() ?? 0,
            'name'       => $validated['name'] ?? 'New Project',
            'projectType'=> $validated['projectType'] ?? null,
            'pageWidth'  => $validated['pageWidth'] ?? null,
            'pageHeight' => $validated['pageHeight'] ?? null,
            'flyerHTML'  => $validated['flyerHTML'] ?? null,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Project created successfully.',
            'data' => $project
        ], 201);
    }

    // Get single project
    public function show($id)
    {
        $project = FlyerProject::where('id', $id)
            ->where('userId', Auth::id())
            ->firstOrFail();

        return response()->json([
            'status' => true,
            'data' => $project
        ]);
    }

    // Update project
    public function update(Request $request, $id)
    {
        $project = FlyerProject::where('id', $id)
            ->where('userId', Auth::id())
            ->firstOrFail();

        $validated = $request->validate([
            'name'       => 'sometimes|nullable|string|max:255',
            'projectType'=> 'sometimes|nullable|string|max:255',
            'pageWidth'  => 'sometimes|nullable|string|max:50',
            'pageHeight' => 'sometimes|nullable|string|max:50',
            'flyerHTML'  => 'sometimes|nullable|string',
        ]);

        $project->update([
            ...$validated,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Project updated successfully.',
            'data' => $project->fresh()
        ]);
    }

    // Delete project
    public function destroy($id)
    {
        $project = FlyerProject::where('id', $id)
            ->where('userId', Auth::id())
            ->firstOrFail();

        $project->delete();

        return response()->json([
            'status' => true,
            'message' => 'Project deleted successfully.'
        ]);
    }
}
