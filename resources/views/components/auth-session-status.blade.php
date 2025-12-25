@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-bold text-success']) }}>
        {{ $status }}
    </div>
@endif
