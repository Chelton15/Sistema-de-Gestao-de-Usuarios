@extends('layouts.admin')

@section('title', 'Visualizar Usuário')

@section('content')
<div class="container mt-4">

    <div class="card shadow-sm border-0 card-hover">

        {{-- Header --}}
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">👁 Detalhes do Usuário</h5>

            <div class="d-flex gap-1">
                <a href="{{ route('user.index') }}" class="btn btn-outline-secondary btn-sm">← Listar</a>
                <a href="{{ route('user.edit', $user->id) }}" class="btn btn-outline-warning btn-sm">✏ Editar</a>

                <!-- Botão Apagar -->
                <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal">
                    🗑 Apagar
                </button>

                <!-- Modal de Exclusão -->
                <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content shadow">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title">⚠ Confirmar Exclusão</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-center">
                                <p>Tem certeza que deseja apagar o usuário:</p>
                                <h5 class="fw-bold text-danger">{{ $user->name }}</h5>
                                <p class="text-muted small mt-2">Esta ação não poderá ser desfeita.</p>
                            </div>
                            <div class="modal-footer justify-content-center">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <form action="{{ route('user.destroy', $user->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Sim, Apagar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Fim Modal -->
            </div>
        </div>

        {{-- Body --}}
        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-3 fw-bold">👤 Nome:</div>
                <div class="col-md-9">{{ $user->name }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 fw-bold">📧 E-mail:</div>
                <div class="col-md-9">{{ $user->email }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 fw-bold">📞 Contacto:</div>
                <div class="col-md-9">{{ $user->contacto ?? '-' }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 fw-bold">🏠 Endereço:</div>
                <div class="col-md-9">{{ $user->endereco ?? '-' }}</div>
            </div>

            <hr>

            <div class="row mb-2">
                <div class="col-md-3 fw-bold">🗓 Cadastrado em:</div>
                <div class="col-md-9">
                    {{ $user->created_at->format('d/m/Y H:i') }} ({{ $user->created_at->diffForHumans() }})
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 fw-bold">✏ Última atualização:</div>
                <div class="col-md-9">
                    {{ $user->updated_at->format('d/m/Y H:i') }} ({{ $user->updated_at->diffForHumans() }})
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Estilos Customizados --}}
@push('styles')
<style>
    /* Efeito hover no card */
    .card-hover:hover {
        transform: scale(1.02);
        transition: 0.3s ease-in-out;
        box-shadow: 0 0.75rem 1.5rem rgba(0,0,0,.15);
    }

    /* Borda dos botões mais suave */
    .btn-outline-primary, .btn-outline-warning, .btn-outline-danger, .btn-outline-secondary {
        border-width: 1px;
    }

    /* Espaçamento mais elegante entre os elementos */
    .card-body .row {
        margin-bottom: 0.8rem;
    }
</style>
@endpush

@endsection
