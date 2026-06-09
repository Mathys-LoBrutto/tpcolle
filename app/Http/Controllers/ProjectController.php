<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function show(Request $request, $id)
    {
        $user = $request->user();

        $project = Project::with('tasks.user')->findOrFail($id);

        $isUserAssigned = $project->tasks->contains('idUtilisateur', $user->idUtilisateur);

        if (!$isUserAssigned) {
            return response()->json([
                'message' => 'Accès refusé. Vous n\'êtes pas membre de ce projet.'
            ], 403);
        }

        return response()->json($project);
    }
}
