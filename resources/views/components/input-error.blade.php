@props(['for'])

@error($for)
    <p {{ $attributes->merge(['class' => 'form-error']) }}>{{ $message }}</p>
@enderror
