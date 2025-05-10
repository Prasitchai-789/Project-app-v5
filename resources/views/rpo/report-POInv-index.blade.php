@extends('layouts.root')

@section('css')

@endsection

@section('content')

<livewire:rpo.report-POInv-live/>
<livewire:global-loading>

@endsection


@section('script')

@vite(['resources/js/pages/report-purchase.js'])

@endsection
