@props([
    'title',
    'description',
    'action',
    'inputName',
    'inputId',
    'value' => '',
    'placeholder' => '',
    'buttonLabel',
    'buttonVariant' => 'primary',
])

<form method="POST" action="{{ $action }}" class="rounded-xl bg-[#FAF9F1] border border-[#DDD9C8] p-7 space-y-4">
    @csrf
    <div>
        <h2 class="font-serif text-xl text-[#0B192F]">{{ $title }}</h2>
        <p class="mt-1.5 text-sm text-[#5C5C54] leading-relaxed">{!! $description !!}</p>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <label for="{{ $inputId }}" class="sr-only">{{ $title }}</label>
        <x-ui.input
            :id="$inputId"
            :name="$inputName"
            type="email"
            surface="nested"
            required
            :value="old($inputName, $value)"
            :placeholder="$placeholder"
            class="flex-1"
        />
        <x-ui.button type="submit" :variant="$buttonVariant" size="md" class="shrink-0">
            {{ $buttonLabel }}
        </x-ui.button>
    </div>
</form>
