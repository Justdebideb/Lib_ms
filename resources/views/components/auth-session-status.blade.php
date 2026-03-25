@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'glass-card px-4 py-3 rounded-lg text-green-400 text-sm font-medium text-center']) }}>
        <i class="fas fa-check-circle mr-2"></i>{{ $status }}
    </div>
@endif
