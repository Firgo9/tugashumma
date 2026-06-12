<?php

use Illuminate\Support\Facades\Route;
use App\Models\Project;
use App\Models\User;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\Comment;
use Illuminate\Http\Request;

Route::get('/', function (Request $request) {
    $table = $request->query('table');
    $tableData = null;
    $columns = [];

    if ($table) {
        switch ($table) {
            case 'users':
                $tableData = User::all();
                $columns = ['id', 'name', 'email', 'created_at'];
                break;
            case 'project':
                $tableData = Project::all();
                $columns = ['id', 'name', 'description', 'start_date', 'end_date', 'status'];
                break;
            case 'tasks':
                $tableData = Task::with('project')->get();
                $columns = ['id', 'project_name' => 'Project', 'name', 'description', 'status', 'due_date'];
                break;
            case 'task_assigment':
                $tableData = TaskAssignment::with(['task', 'user'])->get();
                $columns = ['id', 'task_name' => 'Task', 'user_name' => 'User', 'assigned_at'];
                break;
            case 'comment':
                $tableData = Comment::with(['task', 'user'])->get();
                $columns = ['id', 'task_name' => 'Task', 'user_name' => 'User', 'comment', 'created_at'];
                break;
        }
    }

    $projects = Project::with(['tasks.assignments.user', 'tasks.comments.user'])->get();
    
    return view('welcome', compact('projects', 'table', 'tableData', 'columns'));
});

Route::get('/claim-task/{id}', function ($id) {
    $task = Task::findOrFail($id);
    $task->status = 'completed';
    $task->save();

    // Otomatis mencatat ke tabel task_assignments
    $userId = auth()->id() ?? 1; // Default ke user ID 1 (Firgo Noveldiansyah) jika belum login
    TaskAssignment::firstOrCreate([
        'task_id' => $task->id,
        'user_id' => $userId,
    ]);

    return redirect('/')->with('success', 'Tugas "' . $task->name . '" berhasil diklaim/selesai!');
});

Route::get('/reset-all-tasks', function () {
    Task::where('status', 'completed')->delete();
    return redirect('/')->with('success', 'Semua tugas yang sudah selesai berhasil dihapus!');
});

Route::post('/add-task', function (Request $request) {
    if ($request->project_id === 'new') {
        $request->validate([
            'new_project_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        $project = Project::create([
            'name' => $request->new_project_name,
            'description' => 'Proyek baru untuk tugas ' . $request->name,
            'status' => 'active',
        ]);
        $projectId = $project->id;
    } else {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);
        $projectId = $request->project_id;
    }

    Task::create([
        'name' => $request->name,
        'project_id' => $projectId,
        'description' => $request->description,
        'due_date' => $request->due_date,
        'status' => 'pending',
    ]);

    return redirect('/')->with('success', 'Tugas baru berhasil ditambahkan!');
});

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (\Illuminate\Support\Facades\Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect('/')->with('success', 'Berhasil login! Selamat datang, ' . \Illuminate\Support\Facades\Auth::user()->name);
    }

    return redirect('/')->with('error', 'Email atau password salah.');
});

Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:6|confirmed',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => \Illuminate\Support\Facades\Hash::make($request->password),
    ]);

    \Illuminate\Support\Facades\Auth::login($user);

    return redirect('/')->with('success', 'Pendaftaran berhasil! Anda otomatis login.');
});

Route::get('/logout', function (Request $request) {
    \Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/')->with('success', 'Berhasil logout.');
});
