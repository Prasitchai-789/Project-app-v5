@extends('layouts.root')

@section('css')


@endsection

@section('content')

<livewire:charts.palm-purchase-chart-daily />

@endsection


@section('script')

@vite(['resources/js/charts/palm-purchase-chart-daily.js'])

</script>
@endsection
