<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-danger mb-2']) }}>
    {{ $slot }}
</button>
