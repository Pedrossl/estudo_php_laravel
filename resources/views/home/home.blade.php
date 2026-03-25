@extends('layouts.app')

@section('content')
    <div class="card shadow-sm border-0 rounded-3 p-5 text-center" style="max-width: 600px; margin: 60px auto;">
        <h4 class="fw-bold mb-2">Bem-vindo ao Alimentos</h4>
        <p class="text-muted mb-4">
            Este é um projeto de estudo desenvolvido com <strong>Laravel</strong> e <strong>Bootstrap</strong>.
            O objetivo é praticar operações básicas de CRUD — cadastrar, listar, editar e excluir alimentos.
        </p>
        <a href="{{ route('listar_alimentos') }}" class="btn btn-dark">Ver alimentos</a>
    </div>
@endsection
