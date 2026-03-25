@extends('layouts.app')

@section('content')
    <h5 class="mb-3 fw-semibold">Cadastrar Alimento</h5>

    <div class="card shadow-sm border-0 rounded-3 p-4" style="max-width: 480px">
        <form id="cadastroAlimento">
            <div class="mb-3">
                <label class="form-label" for="nomeAlimento">Nome</label>
                <input type="text" class="form-control" id="nomeAlimento">
            </div>

            <div class="mb-3">
                <label class="form-label" for="tipoAlimento">Tipo de Alimento</label>
                <input type="text" class="form-control" id="tipoAlimento">
            </div>

            <div class="mb-3">
                <label class="form-label" for="quantidadeAlimento">Quantidade</label>
                <input type="number" class="form-control" id="quantidadeAlimento">
            </div>

            <button type="submit" class="btn btn-dark">Salvar</button>
            <a href="{{ route('listar_alimentos') }}" class="btn btn-outline-secondary ms-1">Cancelar</a>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{asset('assets/js/formulario_alimento.js')}}"></script>
@endpush
