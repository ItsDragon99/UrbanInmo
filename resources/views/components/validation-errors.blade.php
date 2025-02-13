@if ($errors->any())
    <div {{ $attributes->merge(['class' => 'rounded-md border border-clay-200 bg-clay-50 p-3 text-sm text-clay-800 dark:border-clay-900 dark:bg-clay-950 dark:text-clay-200']) }}>
        <ul class="list-inside list-disc space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
