<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Student;

class StudentController extends Controller
{
    protected function apiBase()
    {
        $api = env('APP_API_URL', 'http://127.0.0.1:8000');
        return rtrim($api, '/') . '/api';
    }

    protected function apiIsLocal(): bool
    {
        try {
            $api = rtrim(env('APP_API_URL', 'http://127.0.0.1:8000'), '/');
            $current = request()->getSchemeAndHttpHost();
            return $api === $current;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function index()
    {
        // Si la API está en la misma app (mismo host:port), consultar directamente con Eloquent
        if ($this->apiIsLocal()) {
            $students = Student::orderBy('id', 'asc')->get()->toArray();
            return view('students.index', compact('students'));
        }

        try {
            $resp = Http::timeout(10)->get($this->apiBase() . '/students', ['order' => 'id', 'direction' => 'asc']);
            $students = $resp->successful() ? $resp->json() : [];
        } catch (\Exception $e) {
            $students = [];
            logger()->error('Error conectando a API: ' . $e->getMessage());
        }

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        // Si la API está en la misma app, crear directamente
        if ($this->apiIsLocal()) {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:students,email',
                'age' => 'nullable|integer',
            ]);
            Student::create($data);
            return redirect()->route('students.web.index')->with('status', 'Estudiante creado');
        }

        try {
            $resp = Http::timeout(10)->post($this->apiBase() . '/students', $request->only(['name','email','age']));
            $status = $resp->successful() ? 'Estudiante creado' : 'Error al crear';
        } catch (\Exception $e) {
            logger()->error('Error conectando a API: ' . $e->getMessage());
            $status = 'Error al conectar con la API';
        }

        return redirect()->route('students.web.index')->with('status', $status);
    }

    public function edit($id)
    {
        if ($this->apiIsLocal()) {
            $student = Student::find($id);
            if (! $student) {
                return redirect()->route('students.web.index')->with('status', 'Estudiante no encontrado');
            }
            return view('students.edit', ['student' => $student->toArray()]);
        }

        try {
            $resp = Http::timeout(10)->get($this->apiBase() . '/students/' . $id);
            if (! $resp->successful()) {
                return redirect()->route('students.web.index')->with('status', 'Estudiante no encontrado');
            }
            $student = $resp->json();
        } catch (\Exception $e) {
            logger()->error('Error conectando a API: ' . $e->getMessage());
            return redirect()->route('students.web.index')->with('status', 'Error al conectar con la API');
        }

        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        if ($this->apiIsLocal()) {
            $student = Student::find($id);
            if (! $student) {
                return redirect()->route('students.index')->with('status', 'Estudiante no encontrado');
            }
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:students,email,' . $student->id,
                'age' => 'nullable|integer',
            ]);
            $student->update($data);
            return redirect()->route('students.web.index')->with('status', 'Estudiante actualizado');
        }

        try {
            $resp = Http::timeout(10)->put($this->apiBase() . '/students/' . $id, $request->only(['name','email','age']));
            $status = $resp->successful() ? 'Estudiante actualizado' : 'Error al actualizar';
        } catch (\Exception $e) {
            logger()->error('Error conectando a API: ' . $e->getMessage());
            $status = 'Error al conectar con la API';
        }

        return redirect()->route('students.web.index')->with('status', $status);
    }

    public function destroy($id)
    {
        if ($this->apiIsLocal()) {
            $student = Student::find($id);
            if ($student) {
                $student->delete();
                return redirect()->route('students.web.index')->with('status', 'Estudiante eliminado');
            }
            return redirect()->route('students.web.index')->with('status', 'Estudiante no encontrado');
        }

        try {
            $resp = Http::timeout(10)->delete($this->apiBase() . '/students/' . $id);
            $status = $resp->status() === 204 ? 'Estudiante eliminado' : 'Error al eliminar';
        } catch (\Exception $e) {
            logger()->error('Error conectando a API: ' . $e->getMessage());
            $status = 'Error al conectar con la API';
        }

        return redirect()->route('students.web.index')->with('status', $status);
    }
}
