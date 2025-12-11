<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentApiController extends Controller
{
    public function index()
    {
        $order = request()->query('order', 'id');
        $direction = strtolower(request()->query('direction', 'asc')) === 'desc' ? 'desc' : 'asc';

        // Allow ordering only by safe columns
        $allowed = ['id', 'name', 'email', 'age', 'created_at'];
        if (! in_array($order, $allowed)) {
            $order = 'id';
        }

        return response()->json(Student::orderBy($order, $direction)->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'age' => 'nullable|integer',
        ]);

        $student = Student::create($data);

        return response()->json($student, 201);
    }

    public function show(Student $student)
    {
        return response()->json($student);
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'age' => 'nullable|integer',
        ]);

        $student->update($data);

        return response()->json($student);
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return response()->json(null, 204);
    }
}
