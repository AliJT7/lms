<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use App\Models\TaskSubmission;
use App\Models\Grade;

class ApiController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Invalid login credentials'], 401);
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user
        ]);
    }

    public function tasks(Request $request)
    {
        $tasks = Task::with('lesson.subject')->paginate(15);
        return response()->json($tasks);
    }

    public function submit(Request $request)
    {
        $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'content' => 'required|string'
            // Simplified file upload for now, expecting base64 or just text submit
        ]);

        $submission = TaskSubmission::updateOrCreate(
            ['user_id' => $request->user()->id, 'task_id' => $request->task_id],
            ['content' => $request->content, 'status' => 'submitted']
        );

        return response()->json([
            'message' => 'Assignment submitted successfully',
            'submission' => $submission
        ]);
    }

    public function grades(Request $request)
    {
        $grades = Grade::with('subjects')->get();
        return response()->json($grades);
    }
}
