@extends('layouts.root')

@section('css')
<script src="//unpkg.com/alpinejs" defer></script>
<script src="//unpkg.com/@alpinejs/collapse@3.x.x/dist/cdn.min.js" defer></script>

@endsection

@section('content')

<livewire:qac.ffa-calculator-live/>
<livewire:qac.oil-moisture-calculator-live/>

@endsection


@section('script')


@endsection
