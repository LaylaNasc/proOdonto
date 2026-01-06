<x-app-layout>
    <x-slot name="header"></x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-4">
                <a href="{{ route('usuarios.index') }}" class="btn-secondary inline-flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Voltar</span>
                </a>
            </div>

            @if (session('error'))
                <div class="alert alert-danger mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <x-form-card title="Editar Usuário" subtitle="Atualize os dados do usuário, perfil e situação de acesso.">
                <form method="POST" action="{{ route('usuarios.update', $usuario->id) }}" class="form-grid"
                    data-is-admin-editado="{{ $isAdminEditado ? '1' : '0' }}">
                    @csrf
                    @method('PUT')

                    @php
                        $isAdminEditado = $usuario->isAdmin();

                        $oldRoles = old('roles');
                        $rolesSelecionadas = is_array($oldRoles)
                            ? array_map('intval', $oldRoles)
                            : $usuario->roles->pluck('id')->map(fn($v) => (int) $v)->toArray();

                        $roleDentistaId = optional($roles->firstWhere('nome', 'dentista'))->id;
                    @endphp

                    <div class="form-col-6">
                        <x-input-label for="name" value="Nome" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full form-input"
                            :value="old('name', $usuario->name)" required autofocus placeholder="Ex.: Nome completo" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="cpf" value="CPF (somente números)" />
                        <x-text-input id="cpf" name="cpf" type="text" class="mt-1 block w-full form-input"
                            :value="old('cpf', $usuario->cpf)" required placeholder="Ex.: 12345678901" />
                        <x-input-error :messages="$errors->get('cpf')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="email" value="E-mail" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full form-input"
                            :value="old('email', $usuario->email)" placeholder="Ex.: usuario@proodonto.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="telefone" value="Telefone" />
                        <x-text-input id="telefone" name="telefone" type="text" class="mt-1 block w-full form-input"
                            :value="old('telefone', $usuario->telefone)" placeholder="Ex.: (71) 99999-0000" />
                        <x-input-error :messages="$errors->get('telefone')" class="mt-2" />
                    </div>

                    @if (!$isAdminEditado)
                        <div class="form-col-12">
                            <x-input-label value="Perfis de acesso" />
                            <p class="text-xs text-gray-500 mt-1">Selecione um ou mais perfis para o usuário.</p>

                            <div class="roles-grid mt-3">
                                @foreach ($roles as $role)
                                    @continue(strtolower($role->nome) === 'admin') {{-- não exibe admin --}}
                                    <label class="role-pill">
                                        <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                                            class="role-checkbox js-role" data-role-nome="{{ strtolower($role->nome) }}"
                                            @checked(in_array((int) $role->id, $rolesSelecionadas))>
                                        <span class="role-pill-text">{{ $role->nome }}</span>
                                    </label>
                                @endforeach
                            </div>

                            <x-input-error :messages="$errors->get('roles')" class="mt-2" />
                        </div>
                    @else
                        @foreach ($usuario->roles as $roleAtual)
                            <input type="hidden" name="roles[]" value="{{ $roleAtual->id }}">
                        @endforeach
                    @endif

                    <div class="form-col-6">
                        <x-input-label for="cro_uf" value="CRO/UF (somente para dentista)" />
                        <x-text-input id="cro_uf" name="cro_uf" type="text" class="mt-1 block w-full form-input"
                            :value="old('cro_uf', $usuario->cro_uf)" placeholder="Ex.: CRO-BA 12345" />
                        <p class="text-xs text-gray-500 mt-1" id="cro-helper">
                            Se o perfil “dentista” estiver marcado, informe o CRO-UF.
                        </p>
                        <x-input-error :messages="$errors->get('cro_uf')" class="mt-2" />
                    </div>

                    @if (!$isAdminEditado)
                        <div class="form-col-6">
                            <x-input-label for="ativo" value="Situação" />
                            <select id="ativo" name="ativo" class="form-select mt-1 w-full">
                                <option value="1" @selected(old('ativo', (string) ($usuario->ativo ? 1 : 0)) === '1')>Ativo</option>
                                <option value="0" @selected(old('ativo', (string) ($usuario->ativo ? 1 : 0)) === '0')>Inativo</option>
                            </select>
                            <x-input-error :messages="$errors->get('ativo')" class="mt-2" />
                        </div>
                    @else
                        <input type="hidden" name="ativo" value="1">
                    @endif

                    <div class="form-col-6">
                        <x-input-label for="password" value="Nova senha (opcional)" />
                        <x-text-input id="password" name="password" type="password"
                            class="mt-1 block w-full form-input" placeholder="Deixe em branco para manter a atual" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="password_confirmation" value="Confirmar nova senha" />
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                            class="mt-1 block w-full form-input" placeholder="Repita a nova senha" />
                    </div>

                    <div class="form-col-12 form-actions">
                        <a href="{{ route('usuarios.index') }}" class="btn-secondary inline-flex items-center gap-2">
                            <i class="fa-solid fa-xmark"></i>
                            <span>Cancelar</span>
                        </a>

                        <button type="submit" class="btn-primary inline-flex items-center gap-2 justify-center">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Salvar alterações</span>
                        </button>
                    </div>
                </form>
            </x-form-card>
        </div>
    </div>
    <script src="/assets/js/cro-condicional-edit.js"></script>

</x-app-layout>
