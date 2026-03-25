@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 fw-semibold">Alimentos</h5>
        <a href="{{ route('cadastrar_alimento') }}" class="btn btn-dark btn-sm fw-semibold">+ Cadastrar</a>
    </div>

    <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
        <table class="table table-bordered table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>Tipo</th>
                    <th>Calorias</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody id="listarComidas">
            </tbody>
        </table>
    </div>
@endsection

@push('scripts')
    <script src="{{asset('assets/js/listar_alimentos.js')}}">
    </script>

@endpush
