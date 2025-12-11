@extends('layouts.app')

@section('title', 'Listado de Estudiantes')

@section('content')
    <a href="{{ route('students.web.create') }}" class="btn btn-primary mb-3">Crear Estudiante</a>

    <table class="table table-striped">
        <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Edad</th>
            <th>Acciones</th>
        </tr>
        </thead>
        <tbody>
        @forelse($students as $s)
            <tr>
                <td>{{ $s['id'] }}</td>
                <td>{{ $s['name'] }}</td>
                <td>{{ $s['email'] }}</td>
                <td>{{ $s['age'] ?? '-' }}</td>
                <td>
                    <a href="{{ route('students.web.edit', $s['id']) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('students.web.destroy', $s['id']) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Eliminar?')">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">No hay estudiantes.</td></tr>
        @endforelse
        </tbody>
    </table>
@endsection
