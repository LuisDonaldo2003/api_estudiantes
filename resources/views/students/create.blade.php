@extends('layouts.app')

@section('title','Crear Estudiante')

@section('content')
    <form action="{{ route('students.web.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Edad</label>
            <input name="age" type="number" class="form-control">
        </div>
        <button class="btn btn-success">Guardar</button>
        <a href="{{ route('students.web.index') }}" class="btn btn-secondary">Volver</a>
    </form>
@endsection
