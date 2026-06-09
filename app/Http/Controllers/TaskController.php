<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function updateStatus(Request $request)
    {
        $taskId = $request->input('idTache');

        if (!$taskId) {
            return response()->json([
                'message' => 'L\'identifiant de la tâche (idTache) est requis dans le corps de la requête.'
            ], 400);
        }

        $task = Task::findOrFail($taskId);
        
        $task->etat = true;
        $task->save();

        return response()->json([
            'message' => 'L\'état de la tâche a été passé à terminée.',
            'task' => $task
        ]);
    }
}
