@extends('layouts.admin')

@section('title', 'Lista de Usuários')

@section('content')
<div class="container mt-4">

    {{-- Cabeçalho --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>📋 Lista de Usuários</h2>
        <a href="{{ route('user.create') }}" class="btn btn-primary">➕ Novo Usuário</a>
    </div>

    {{-- Flash message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Pesquisa avançada --}}
    <div class="mb-3 position-relative">
        <input type="text" id="search" class="form-control" placeholder="Pesquisar por nome ou e-mail...">
        <ul id="search-results" class="list-group position-absolute w-100" style="z-index:1000; display:none;"></ul>
    </div>

    {{-- Tabela --}}
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle" id="users-table">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Contacto</th>
                    <th>Endereço</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->contacto ?? '-' }}</td>
                        <td>{{ $user->endereco ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('user.show', $user->id) }}" class="btn btn-sm btn-primary">👁 Visualizar</a>
                            <a href="{{ route('user.edit', $user->id) }}" class="btn btn-sm btn-warning">✏ Editar</a>
                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $user->id }}">
                                🗑 Apagar
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Paginação --}}
    <div class="d-flex justify-content-center mt-3">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
</div>

{{-- Script de autocomplete avançado --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function() {
    const $input = $('#search');
    const $results = $('#search-results');
    const originalRows = $('#users-table tbody').html();

    $input.on('keyup', function() {
        let query = $(this).val().trim();

        if(!query) {
            // Restaurar tabela original quando input vazio
            $('#users-table tbody').html(originalRows);
            $results.hide();
            return;
        }

        $.ajax({
            url: "{{ route('user.search') }}",
            data: { query },
            success: function(data) {
                // Autocomplete dropdown
                let html = '';
                if(data.length) {
                    data.forEach(u => {
                        // Destaca as iniciais em negrito
                        let regex = new RegExp('('+query+')', 'ig');
                        let name = u.name.replace(regex, '<b>$1</b>');
                        let email = u.email.replace(regex, '<b>$1</b>');

                        html += `<li class="list-group-item list-group-item-action" data-link="${u.link}">
                                    ${name} - <small>${email}</small>
                                 </li>`;
                    });
                } else {
                    html = '<li class="list-group-item">Nenhum resultado</li>';
                }
                $results.html(html).show();

                // Filtra tabela principal dinamicamente
                let filteredRows = '';
                data.forEach(u => {
                    filteredRows += `<tr>
                        <td>${u.id}</td>
                        <td>${u.name}</td>
                        <td>${u.email}</td>
                        <td>-</td>
                        <td>-</td>
                        <td class="text-end">
                            <a href="${u.link}" class="btn btn-sm btn-primary">👁 Visualizar</a>
                        </td>
                    </tr>`;
                });
                $('#users-table tbody').html(filteredRows);
            }
        });
    });

    // Clicar no item da lista
    $(document).on('click', '#search-results li[data-link]', function() {
        window.location.href = $(this).data('link');
    });

    // Esconder ao clicar fora
    $(document).click(function(e) {
        if(!$(e.target).closest('#search, #search-results').length) {
            $results.hide();
        }
    });
});
</script>
@endsection
