<x-app-layout>
    {{-- {!! app(\App\Services\NavRenderService::class)->renderFor(auth()->user()) !!} --}}
    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="dashboard-card">
                    <p class="dashboard-card-label">Pacientes particulares</p>
                    <p class="dashboard-card-value">—</p>
                    <p class="dashboard-card-helper">
                        Pacientes sem convênio ou com tratamento fora do convênio.
                    </p>
                </div>
                <div class="dashboard-card">
                    <p class="dashboard-card-label">Pacientes de convênio</p>
                    <p class="dashboard-card-value">—</p>
                    <p class="dashboard-card-helper">
                        Atendidos via plano odontológico.
                    </p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
