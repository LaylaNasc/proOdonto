<x-app-layout>
    <x-slot name="header">
        <div class="page-header-inner">
            <h2 class="page-title text-center">
                Gestão de Usuários
            </h2>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="user-management-container">

                {{-- Header da tabela --}}
                <div class="table-header flex items-center justify-between gap-3 flex-wrap">
                    <div class="flex-1 max-w-md w-full">
                        <div class="relative">
                            <input type="text" class="search-input w-full" placeholder="Buscar por nome ou e-mail">
                            <span class="search-icon">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>
                        </div>
                    </div>

                    <div class="flex-shrink-0">
                        <a href="{{ route('usuarios.create') }}"
                            class="btn-primary inline-flex items-center gap-2 justify-center">
                            <i class="fa-solid fa-user-plus"></i>
                            <span>Cadastrar novo usuário</span>
                        </a>
                    </div>
                </div>

                {{-- Tabela --}}
                <div class="overflow-x-auto">
                    <table class="user-table">
                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>Contato</th>
                                <th>Perfis</th>
                                <th>Situação</th>
                                <th>E-mail</th>
                                <th class="actions-col-header">Ações</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($usuarios as $usuario)
                                <tr>

                                    {{-- Nome --}}
                                    <td>
                                        <span class="font-medium text-gray-900">
                                            {{ $usuario->name }}
                                        </span>
                                    </td>

                                    {{-- Contato --}}
                                    <td>
                                        @if ($usuario->telefone)
                                            <span class="text-sm text-gray-500 flex items-center gap-2">
                                                <i class="fa-solid fa-phone"></i>
                                                {{ $usuario->telefone }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-sm">—</span>
                                        @endif
                                    </td>

                                    {{-- Perfis --}}
                                    <td>
                                        <div class="flex flex-wrap gap-1">
                                            @foreach ($usuario->roles as $role)
                                                <span class="badge badge-blue">
                                                    {{ $role->nome }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>

                                    {{-- Situação --}}
                                    <td>
                                        @if ($usuario->ativo)
                                            <span class="badge badge-green">
                                                <i class="fa-solid fa-circle-check mr-1 text-xs"></i>
                                                Ativo
                                            </span>
                                        @else
                                            <span class="badge badge-red">
                                                <i class="fa-solid fa-circle-xmark mr-1 text-xs"></i>
                                                Inativo
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Email --}}
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <i class="fa-solid fa-envelope text-gray-400 text-xs"></i>
                                            {{ $usuario->email }}
                                        </div>
                                    </td>

                                    {{-- AÇÕES --}}
                                    <td class="actions-col-cell">
                                        <div class="actions-buttons">
                                            <a href="{{ route('usuarios.edit', $usuario->id) }}"
                                                class="btn-action btn-edit">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                                Editar
                                            </a>

                                            @if ($usuario->ativo)
                                                <form action="{{ route('usuarios.inativar', $usuario->id) }}"
                                                    method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn-action btn-disable">
                                                        <i class="fa-solid fa-user-slash"></i>
                                                        Desativar
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('usuarios.ativar', $usuario->id) }}"
                                                    method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn-action btn-enable">
                                                        <i class="fa-solid fa-user-check"></i>
                                                        Ativar
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty-state">
                                        <div class="empty-state-icon">
                                            <i class="fa-solid fa-users-slash"></i>
                                        </div>
                                        <p class="text-gray-500 font-medium">
                                            Nenhum usuário cadastrado
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Paginação --}}
                @if (method_exists($usuarios, 'links'))
                    <div class="px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50">
                        {{ $usuarios->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>

</x-app-layout>
