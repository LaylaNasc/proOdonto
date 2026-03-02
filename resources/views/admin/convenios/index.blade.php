<x-app-layout>
    <x-slot name="header">
        <div class="page-header-inner">
            <h2 class="page-title text-center">
                Gestão de Convênios
            </h2>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="user-management-container">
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
                        <a href="{{ route('convenios.create') }}"
                            class="btn-primary inline-flex items-center gap-2 justify-center">
                            <i class="fa-solid fa-handshake-angle"></i>
                            <span>Cadastrar novo convênio</span>
                        </a>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="user-table">
                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>ANS</th>
                                <th>Telefone</th>
                                <th>E-mail</th>
                                <th>Situação</th>
                                <th class="actions-col-header">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($convenios as $convenio)
                                <tr>
                                    <td>
                                        <span class="font-medium text-gray-900">{{ $convenio->nome }}</span>
                                    </td>

                                    <td>
                                        <span
                                            class="font-medium text-gray-900">{{ $convenio->ans_registro ?? '—' }}</span>
                                    </td>

                                    <td>
                                        @if ($convenio->telefone)
                                            <span class="text-sm text-gray-500 flex items-center gap-2">
                                                <i class="fa-solid fa-phone"></i>
                                                {{ $convenio->telefone }}
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-sm">—</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($convenio->email)
                                            <div class="flex items-center gap-2">
                                                <i class="fa-solid fa-envelope text-gray-400 text-xs"></i>
                                                {{ $convenio->email }}
                                            </div>
                                        @else
                                            <span class="text-gray-400 text-sm">—</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($convenio->status === 'ATIVO')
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

                                    <td class="actions-col-cell">
                                        <div class="actions-buttons">
                                            <a href="{{ route('convenios.edit', $convenio->id) }}"
                                                class="btn-action btn-edit">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                                Editar
                                            </a>

                                            @if ($convenio->status === 'ATIVO')
                                                <form action="{{ route('convenios.inativar', $convenio->id) }}"
                                                    method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn-action btn-disable">
                                                        <i class="fa-solid fa-toggle-off"></i>
                                                        Inativar
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('convenios.ativar', $convenio->id) }}"
                                                    method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn-action btn-enable">
                                                        <i class="fa-solid fa-toggle-on"></i>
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
                                            <i class="fa-solid fa-magnifying-glass-chart"></i>
                                        </div>
                                        <p class="text-gray-500 font-medium">Nenhum convênio cadastrado</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if (method_exists($convenios, 'links'))
                    <div class="px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50">
                        {{ $convenios->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
