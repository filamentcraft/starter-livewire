@if ($option['screenshot'])
    <img
        src="{{ $option['screenshot'] }}"
        alt="{{ __('Preview of the :look look', ['look' => $option['label']]) }}"
        width="800"
        height="500"
        loading="lazy"
        class="aspect-[16/10] w-full rounded-lg border border-zinc-200 object-cover object-top dark:border-zinc-700"
    />
@else
    <div class="flex aspect-[16/10] w-full items-end rounded-lg border border-zinc-200 p-4 dark:border-zinc-700" style="background: {{ $option['colors']['background'] }}; color: {{ $option['colors']['ink'] }}">
        <span class="rounded-md px-3 py-1.5 text-xs font-medium" style="background: {{ $option['colors']['primary'] }}; color: {{ $option['colors']['onPrimary'] }}">
            {{ $option['label'] }}
        </span>
    </div>
@endif
