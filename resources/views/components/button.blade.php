@props(['type' => 'primary'])

<button {{ $attributes->merge([
    'class' => $type === 'danger'
        ? 'btn btn-danger'
        : 'btn btn-primary'
]) }}>
    {{ $slot }}
</button>