@props(['title', 'series', 'type' => 'line'])

<div class="p-4 bg-white shadow rounded-2xl">
    <h3 class="mb-2 text-lg font-semibold">{{ $title }}</h3>
    <div wire:ignore>
        <div id="{{ Str::slug($title) }}"></div>
    </div>

    <script>
        document.addEventListener('livewire:load', function () {
            const options = {
                chart: { type: '{{ $type }}', height: 250 },
                series: {!! json_encode($series) !!},
                xaxis: { categories: {!! json_encode($series[0]['categories'] ?? []) !!} }
            };
            new ApexCharts(document.querySelector("#{{ Str::slug($title) }}"), options).render();
        });
    </script>
</div>
