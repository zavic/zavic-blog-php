<x-layouts::app.header :title="$title ?? null">
    <flux:main class="dark:bg-zinc-800/20">
        {{ $slot }}
    </flux:main>
</x-layouts::app.header>
