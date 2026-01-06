@props([
    'title' => '',
    'subtitle' => null,
    'actions' => null,
])

<div class="form-card">
    <div class="form-card-header">
        <div>
            <h3 class="form-card-title">{{ $title }}</h3>
            @if($subtitle)
                <p class="form-card-subtitle">{{ $subtitle }}</p>
            @endif
        </div>

        @if($actions)
            <div class="form-card-actions">
                {{ $actions }}
            </div>
        @endif
    </div>

    <div class="form-card-body">
        {{ $slot }}
    </div>
</div>
