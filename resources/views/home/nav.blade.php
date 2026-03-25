<nav class="navbar navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold fs-5 tracking-wide" href="{{ route('home') }}">Alimentos</a>
        <div class="d-flex gap-2">
            <a href="{{route('home')}}" class="btn btn-sm btn-outline-light">Início</a>
            <a href="{{route('listar_alimentos')}}" class="btn btn-sm btn-outline-light">Listar</a>
            <a href="{{route('cadastrar_alimento')}}" class="btn btn-sm btn-light fw-semibold">+ Cadastrar</a>
        </div>
    </div>
</nav>
