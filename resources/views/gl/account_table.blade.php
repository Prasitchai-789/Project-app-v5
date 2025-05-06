<table class="min-w-full">
    <tbody>
        @foreach($data as $accID => $item)
        <tr>
            <td class="px-4 py-2 border-b">{{ $item['accountName'] }} ({{ $accID }})</td>
            <td class="px-4 py-2 text-right border-b">{{ number_format($item['summaryAmnt']->sum('total_dr'), 2) }}</td>
            <td class="px-4 py-2 text-right border-b">{{ number_format($item['summaryAmnt']->sum('total_cr'), 2) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
