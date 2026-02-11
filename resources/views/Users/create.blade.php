@extends('layouts.admin')

@section('title', 'Cadastrar Usuário')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white fw-bold">➕ Cadastrar Usuário</div>
    <div class="card-body">
        <form action="{{ route('user-store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            

            <div class="mb-3">
                <label>Nome:</label>
                <input type="text" name="name" class="form-control" placeholder="Nome completo" value="{{ old('name') }}">
                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label>E-mail:</label>
                <input type="email" name="email" class="form-control" placeholder="E-mail" value="{{ old('email') }}">
                @error('email') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label>Contato:</label>
                <input type="text" name="contato" class="form-control" placeholder="Telefone ou celular" value="{{ old('contato') }}">
                @error('contato') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label>Endereço:</label>
                <input type="text" name="endereco" class="form-control" placeholder="Endereço completo" value="{{ old('endereco') }}">
                @error('endereco') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="mb-3">
                <label>Senha:</label>
                <input type="password" name="password" class="form-control" placeholder="Senha (mínimo 6 caracteres)">
                @error('password') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Cadastrar</button>
            <a href="{{ route('user.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
