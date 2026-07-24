@extends('layouts.app')

@section('title', 'Servicios')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Servicios</h3>
        <a href="{{ route('servicios.create') }}" class="btn btn-primary">Nuevo servicio</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Servicio</th>
                        <th>Precio</th>
                        <th>Estado</th>
                        <th>Registrado por</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($servicios as $servicio)
                        <tr>
                            <td>{{ $servicio->nombre }}</td>
                            <td>Bs {{ number_format($servicio->precio, 2) }}</td>
                            <td>{{ $servicio->estado }}</td>
                            <td>{{ $servicio->user->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No hay servicios registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
