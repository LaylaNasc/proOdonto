<x-app-layout>
    @php
        $dentistasSelecionados = collect(old('dentista_ids', $paciente->dentistas->pluck('id')->toArray()))
            ->map(fn ($id) => (int) $id)
            ->toArray();

        $convenioAtual = $paciente->convenios->first();

        $convenioIdValue = old('convenios.0.convenio_id', $convenioAtual?->id);
        $numeroCarteiraValue = old('convenios.0.numero_carteira', $convenioAtual?->pivot?->numero_carteira);
        $planoValue = old('convenios.0.plano', $convenioAtual?->pivot?->plano);

        $possuiConvenio = filled($convenioIdValue) || filled($numeroCarteiraValue) || filled($planoValue);
    @endphp

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-4">
                <a href="{{ route('pacientes.index') }}"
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

            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <x-form-card
                title="Editar Paciente"
                subtitle="Atualize os dados do paciente cadastrado.">

                <form method="POST"
                      action="{{ route('pacientes.update', $paciente->id) }}"
                      class="form-grid"
                      id="pacienteEditForm">
                    @csrf
                    @method('PUT')

                    <div class="form-col-6">
                        <x-input-label for="nome" value="Nome completo" />
                        <x-text-input id="nome" name="nome" type="text"
                                      class="mt-1 block w-full form-input"
                                      :value="old('nome', $paciente->nome)"
                                      required autofocus
                                      placeholder="Ex.: Nome completo do paciente" />
                        <x-input-error :messages="$errors->get('nome')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="cpf" value="CPF" />
                        <x-text-input id="cpf" name="cpf" type="text"
                                      class="mt-1 block w-full form-input"
                                      :value="old('cpf', $paciente->cpf)"
                                      inputmode="numeric"
                                      placeholder="Somente números (11 dígitos)" />
                        <x-input-error :messages="$errors->get('cpf')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="nascimento" value="Data de nascimento" />
                        <x-text-input id="nascimento" name="nascimento" type="date"
                                      class="mt-1 block w-full form-input"
                                      :value="old('nascimento', optional($paciente->nascimento)->format('Y-m-d'))" />
                        <x-input-error :messages="$errors->get('nascimento')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="email" value="E-mail" />
                        <x-text-input id="email" name="email" type="email"
                                      class="mt-1 block w-full form-input"
                                      :value="old('email', $paciente->email)"
                                      placeholder="Ex.: paciente@email.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="telefone" value="Telefone 1" />
                        <x-text-input id="telefone" name="telefone" type="text"
                                      class="mt-1 block w-full form-input"
                                      :value="old('telefone', $paciente->telefone)"
                                      placeholder="Ex.: (71) 99999-0000" />
                        <x-input-error :messages="$errors->get('telefone')" class="mt-2" />
                    </div>

                    <div class="form-col-6">
                        <x-input-label for="telefone2" value="Telefone 2" />
                        <x-text-input id="telefone2" name="telefone2" type="text"
                                      class="mt-1 block w-full form-input"
                                      :value="old('telefone2', $paciente->telefone2)"
                                      placeholder="Ex.: (71) 98888-0000" />
                        <x-input-error :messages="$errors->get('telefone2')" class="mt-2" />
                    </div>

                    <div class="form-col-12">
                        <x-input-label value="Dentistas vinculados" />
                        <p class="text-xs text-gray-500 mt-1">
                            Selecione um ou mais dentistas que poderão atender este paciente.
                        </p>

                        <div class="roles-grid mt-3">
                            @forelse ($dentistas as $dentista)
                                <label class="role-pill">
                                    <input
                                        type="checkbox"
                                        name="dentista_ids[]"
                                        value="{{ $dentista->id }}"
                                        class="role-checkbox"
                                        @checked(in_array($dentista->id, $dentistasSelecionados))
                                    >
                                    <span class="role-pill-text">{{ $dentista->name }}</span>
                                </label>
                            @empty
                                <p class="text-sm text-gray-500">
                                    Nenhum dentista disponível para vinculação.
                                </p>
                            @endforelse
                        </div>

                        <x-input-error :messages="$errors->get('dentista_ids')" class="mt-2" />
                        <x-input-error :messages="$errors->get('dentista_ids.*')" class="mt-2" />
                    </div>

                    <div class="form-col-12">
                        <div class="flex items-center gap-2 mb-3">
                            <input type="checkbox"
                                   id="possui_convenio"
                                   name="possui_convenio"
                                   class="rounded border-gray-300"
                                   @checked($possuiConvenio)>
                            <label for="possui_convenio" class="text-sm font-medium text-gray-700">
                                Paciente possui convênio
                            </label>
                        </div>
                    </div>

                    <div class="form-col-12" id="convenioBlock" style="display: none;">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 border rounded-xl bg-gray-50">
                            <div>
                                <x-input-label for="convenios_0_convenio_id" value="Convênio" />
                                <select id="convenios_0_convenio_id"
                                        name="convenios[0][convenio_id]"
                                        class="form-select mt-1 w-full">
                                    <option value="">Selecione</option>
                                    @foreach ($convenios as $convenio)
                                        <option value="{{ $convenio->id }}"
                                            @selected((string) $convenioIdValue === (string) $convenio->id)>
                                            {{ $convenio->nome }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('convenios.0.convenio_id')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="convenios_0_plano" value="Plano / Categoria" />
                                <x-text-input id="convenios_0_plano"
                                              name="convenios[0][plano]"
                                              type="text"
                                              class="mt-1 block w-full form-input"
                                              :value="$planoValue"
                                              placeholder="Ex.: Odonto Premium" />
                                <x-input-error :messages="$errors->get('convenios.0.plano')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="convenios_0_numero_carteira" value="Número da carteira" />
                                <x-text-input id="convenios_0_numero_carteira"
                                              name="convenios[0][numero_carteira]"
                                              type="text"
                                              class="mt-1 block w-full form-input"
                                              :value="$numeroCarteiraValue"
                                              placeholder="Ex.: 123456789" />
                                <x-input-error :messages="$errors->get('convenios.0.numero_carteira')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <div class="form-col-12 form-actions">
                        <a href="{{ route('pacientes.index') }}"
                           class="btn-secondary inline-flex items-center gap-2">
                            <i class="fa-solid fa-xmark"></i>
                            <span>Cancelar</span>
                        </a>

                        <button type="submit"
                                class="btn-primary inline-flex items-center gap-2 justify-center">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Salvar alterações</span>
                        </button>
                    </div>

                </form>
            </x-form-card>
        </div>
    </div>
</x-app-layout>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const possuiConvenio = document.getElementById('possui_convenio');
        const convenioBlock = document.getElementById('convenioBlock');

        if (!possuiConvenio || !convenioBlock) {
            return;
        }

        const convenioFields = convenioBlock.querySelectorAll('select, input');

        function toggleConvenioBlock() {
            const ativo = possuiConvenio.checked;

            convenioBlock.style.display = ativo ? 'block' : 'none';

            convenioFields.forEach(field => {
                field.disabled = !ativo;

                if (!ativo) {
                    field.value = '';
                }
            });
        }

        toggleConvenioBlock();

        possuiConvenio.addEventListener('change', toggleConvenioBlock);
    });
</script>
