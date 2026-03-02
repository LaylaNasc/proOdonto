<x-app-layout>
    <x-slot name="header"></x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-4">
                <a href="{{ route('convenios.index') }}" class="btn-secondary inline-flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Voltar</span>
                </a>
            </div>

            @if (session('error'))
                <div class="alert alert-danger mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <x-form-card title="Editar Convênio" subtitle="Atualize os dados do convênio.">
                <form method="POST"
                      action="{{ route('convenios.update', $convenio->id) }}"
                      class="form-grid"
                      id="convenioEditForm">
                    @csrf
                    @method('PUT')

                    <div class="form-col-6">
                        <x-input-label for="nome">
                            <span class="inline-flex items-center gap-2">
                                <i class="fa-solid fa-hospital"></i>
                                <span>Nome</span>
                            </span>
                        </x-input-label>

                        <x-text-input id="nome" name="nome" type="text"
                                      class="mt-1 block w-full form-input"
                                      :value="old('nome', $convenio->nome)"
                                      required autofocus
                                      placeholder="Ex.: Unimed, Amil, SulAmérica..." />

                        <x-input-error :messages="$errors->get('nome')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="ans_registro">
                            <span class="inline-flex items-center gap-2">
                                <i class="fa-solid fa-id-card-clip"></i>
                                <span>ANS (Registro)</span>
                            </span>
                        </x-input-label>

                        <x-text-input id="ans_registro" name="ans_registro" type="text"
                                      class="mt-1 block w-full form-input"
                                      :value="old('ans_registro', $convenio->ans_registro)"
                                      placeholder="Opcional (ex.: S2 306398)" />

                        <x-input-error :messages="$errors->get('ans_registro')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="telefone">
                            <span class="inline-flex items-center gap-2">
                                <i class="fa-solid fa-phone"></i>
                                <span>Telefone</span>
                            </span>
                        </x-input-label>

                        <x-text-input id="telefone" name="telefone" type="text"
                                      class="mt-1 block w-full form-input"
                                      :value="old('telefone', $convenio->telefone)"
                                      placeholder="Ex.: (71) 99999-0000" />

                        <x-input-error :messages="$errors->get('telefone')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="email">
                            <span class="inline-flex items-center gap-2">
                                <i class="fa-solid fa-envelope"></i>
                                <span>E-mail</span>
                            </span>
                        </x-input-label>

                        <x-text-input id="email" name="email" type="email"
                                      class="mt-1 block w-full form-input"
                                      :value="old('email', $convenio->email)"
                                      placeholder="Ex.: convenio@proodonto.com" />

                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="status">
                            <span class="inline-flex items-center gap-2">
                                <i class="fa-solid fa-toggle-on"></i>
                                <span>Situação</span>
                            </span>
                        </x-input-label>

                        <select id="status" name="status" class="form-select mt-1 w-full">
                            <option value="ATIVO" @selected(old('status', $convenio->status) === 'ATIVO')>Ativo</option>
                            <option value="INATIVO" @selected(old('status', $convenio->status) === 'INATIVO')>Inativo</option>
                        </select>

                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>

                    <div class="form-col-12 form-actions">
                        <a href="{{ route('convenios.index') }}" class="btn-secondary inline-flex items-center gap-2">
                            <i class="fa-solid fa-ban"></i>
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
</x-app-layout>
