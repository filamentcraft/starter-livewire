<div class="flex items-center justify-between gap-3">
    <span class="flex -space-x-1" aria-hidden="true">
        @foreach ([$option['colors']['background'], $option['colors']['primary'], $option['colors']['accent'], $option['colors']['ink']] as $color)
            <span class="size-4 rounded-full border border-white ring-1 ring-zinc-200 dark:border-zinc-900 dark:ring-zinc-700" style="background: {{ $color }}"></span>
        @endforeach
    </span>
    <span class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $option['headingFont'] }} · {{ $option['bodyFont'] }}</span>
</div>
