<div>
    <div wire:ignore>
        <div id="palm-purchase-chart-daily"></div>
    </div>
</div>

<script>
    const categoriesGraph = @json($chartData['labels']);
    const dataSeriesGraph = @json($chartData['series']);
</script>
