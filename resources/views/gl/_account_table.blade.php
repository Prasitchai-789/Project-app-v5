<table class="min-w-full">
    <thead>
        <tr class="bg-gray-200">
            <th class="px-4 py-2 text-left">บัญชี</th>
            <th class="px-4 py-2 text-right">เดบิต</th>
            <th class="px-4 py-2 text-right">เครดิต</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $accID => $item)
        <tr>
            <td class="px-4 py-2 border-b">{{ $item['accountName'] }} ({{ $accID }})</td>
            <td class="px-4 py-2 text-right border-b">{{ number_format($item['summaryAmnt']->sum('total_dr'), 2) }}</td>
            <td class="px-4 py-2 text-right border-b">{{ number_format($item['summaryAmnt']->sum('total_cr'), 2) }}</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr class="font-bold bg-gray-50">
            <td class="px-4 py-2">รวม</td>
            <td class="px-4 py-2 text-right">{{ number_format($totalDr, 2) }}</td>
            <td class="px-4 py-2 text-right">{{ number_format($totalCr, 2) }}</td>
        </tr>
    </tfoot>
</table>
