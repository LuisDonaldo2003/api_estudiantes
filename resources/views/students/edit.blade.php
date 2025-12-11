@extends('layouts.app')

@section('title','Editar Estudiante')

@section('content')
    <form action="{{ route('students.web.update', $student['id']) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input name="name" value="{{ $student['name'] }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" value="{{ $student['email'] }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Edad</label>
            <input name="age" type="number" value="{{ $student['age'] ?? '' }}" class="form-control">
        </div>
        <button class="btn btn-primary">Actualizar</button>
        <a href="{{ route('students.web.index') }}" class="btn btn-secondary">Volver</a>
    </form>
@endsection
