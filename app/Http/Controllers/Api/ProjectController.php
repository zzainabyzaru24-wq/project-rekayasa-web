<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Menampilkan semua project
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Data project berhasil ditampilkan',
            'data' => Project::all()
        ], 200);
    }

    // Menampilkan detail project
    public function show($id)
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'Project tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $project
        ], 200);
    }

    // Menambahkan project
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'teknologi' => 'nullable|string|max:255',
            'image' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255'
        ]);

        $project = Project::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Project berhasil ditambahkan',
            'data' => $project
        ], 201);
    }

    // Mengubah project
    public function update(Request $request, $id)
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'Project tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'teknologi' => 'nullable|string|max:255',
            'image' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255'
        ]);

        $project->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Project berhasil diperbarui',
            'data' => $project
        ], 200);
    }

    // Menghapus project
    public function destroy($id)
    {
        $project = Project::find($id);

        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'Project tidak ditemukan'
            ], 404);
        }

        $project->delete();

        return response()->json([
            'success' => true,
            'message' => 'Project berhasil dihapus'
        ], 200);
    }
}
