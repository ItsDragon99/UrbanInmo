@props(['label', 'for', 'error' => null])

<div {{ $attributes }}>
    <label for="{{ $for }}" class="form-label">{{ $label }}</label>
    {{ $slot }}
    @error($error ?? $for)
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>
