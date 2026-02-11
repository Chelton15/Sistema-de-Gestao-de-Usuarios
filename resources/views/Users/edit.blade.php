@extends('layouts.admin')

@section('title', 'Editar Usuário')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-bold">✏ Editar Usuário</div>
    <div class="card-body">
        <form action="{{ route('user-update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

    
            <div class="mb-3">
                <label>Nome:</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}">
                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label>E-mail:</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
                @error('email') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label>Contato:</label>
                <input type="text" name="contato" class="form-control" value="{{ old('contato', $user->contato) }}">
                @error('contato') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label>Endereço:</label>
                <input type="text" name="endereco" class="form-control" value="{{ old('endereco', $user->endereco) }}">
                @error('endereco') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label>Senha (opcional):</label>
                <input type="password" name="password" class="form-control" placeholder="Digite somente se quiser alterar">
                @error('password') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn btn-warning">Salvar Alterações</button>
            <a href="{{ route('user.show', $user->id) }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
