@extends('layouts.root')

@section('css')

@endsection

@section('content')

<livewire:rpo.report-POInv-live/>
<livewire:charts.palm-purchase-chart-daily />

@endsection


@section('script')

@vite(['resources/js/pages/report-purchase.js','resources/js/charts/palm-purchase-chart-daily.js'])

@endsection
