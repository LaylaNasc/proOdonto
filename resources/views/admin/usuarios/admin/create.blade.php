<x-app-layout>
    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-4">
                <a href="{{ route('usuarios.index') }}"
                   class="btn-secondary inline-flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Voltar</span>
                </a>
            </div>

            @if (session('error'))
                <div class="alert alert-danger mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <x-form-card
                title="Cadastrar Usuário"
                subtitle="Preencha os dados para criar uma nova conta de acesso.">

                <form method="POST"
                      action="{{ route('usuarios.store') }}"
                      class="form-grid"
                      id="userCreateForm">
                    @csrf

                    <div class="form-col-6">
                        <x-input-label for="name" value="Nome" />
                        <x-text-input id="name" name="name" type="text"
                                      class="mt-1 block w-full form-input"
                                      :value="old('name')" required autofocus
                                      placeholder="Ex.: Nome completo" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="cpf" value="CPF" />
                        <x-text-input id="cpf" name="cpf" type="text"
                                      class="mt-1 block w-full form-input"
                                      :value="old('cpf')" required
                                      inputmode="numeric"
                                      placeholder="Somente números (11 dígitos)" />
                        <x-input-error :messages="$errors->get('cpf')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="telefone" value="Telefone" />
                        <x-text-input id="telefone" name="telefone" type="text"
                                      class="mt-1 block w-full form-input"
                                      :value="old('telefone')"
                                      placeholder="Ex.: (71) 99999-0000" />
                        <x-input-error :messages="$errors->get('telefone')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="email" value="E-mail" />
                        <x-text-input id="email" name="email" type="email"
                                      class="mt-1 block w-full form-input"
                                      :value="old('email')"
                                      placeholder="Ex.: usuario@proodonto.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="cro_uf" value="CRO/UF" />
                        <x-text-input id="cro_uf" name="cro_uf" type="text"
                                      class="mt-1 block w-full form-input"
                                      :value="old('cro_uf')"
                                      placeholder="Ex.: CRO-BA 12345"
                                      autocomplete="off" />
                        <p class="text-xs text-gray-500 mt-1" id="croHint">
                            Preencha apenas se o perfil incluir Dentista.
                        </p>
                        <x-input-error :messages="$errors->get('cro_uf')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="ativo" value="Situação" />
                        <select id="ativo" name="ativo" class="form-select mt-1 w-full">
                            <option value="1" @selected(old('ativo', '1') == '1')>Ativo</option>
                            <option value="0" @selected(old('ativo') === '0')>Inativo</option>
                        </select>
                        <x-input-error :messages="$errors->get('ativo')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="password" value="Senha" />
                        <x-text-input id="password" name="password" type="password"
                                      class="mt-1 block w-full form-input"
                                      required placeholder="Defina uma senha" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="password_confirmation" value="Confirmar senha" />
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                                      class="mt-1 block w-full form-input"
                                      required placeholder="Repita a senha" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <div class="form-col-12">
                        <x-input-label value="Perfis de acesso" />
                        <p class="text-xs text-gray-500 mt-1">
                            Selecione um ou mais perfis para o usuário.
                        </p>

                        <div class="roles-grid mt-3" id="rolesGrid">
                            @foreach ($roles->where('nome', '!=', 'admin') as $role)
                                <label class="role-pill">
                                    <input
                                        type="checkbox"
                                        name="roles[]"
                                        value="{{ $role->id }}"
                                        class="role-checkbox js-role-checkbox"
                                        data-role-nome="{{ strtolower($role->nome) }}"
                                        @checked(in_array($role->id, old('roles', [])))
                                    >
                                    <span class="role-pill-text">{{ $role->nome }}</span>
                                </label>
                            @endforeach
                        </div>

                        <x-input-error :messages="$errors->get('roles')" class="mt-2" />
                    </div>

                    <div class="form-col-12 form-actions">
                        <a href="{{ route('usuarios.index') }}"
                           class="btn-secondary inline-flex items-center gap-2">
                            <i class="fa-solid fa-xmark"></i>
                            <span>Cancelar</span>
                        </a>

                        <button type="submit"
                                class="btn-primary inline-flex items-center gap-2 justify-center">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Salvar usuário</span>
                        </button>
                    </div>

                </form>
            </x-form-card>

        </div>
    </div>
</x-app-layout>
<script src="/assets/js/cro-condicional-create.js"></script>
