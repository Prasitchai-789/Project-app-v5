@extends('layouts.root')

@section('css')

@endsection

@section('content')

<livewire:hre.employee-dashboard-live/>
<livewire:hre.attendance-check-in-out/>

@endsection


@section('script')
@vite(['resources/js/pages/graph-employee-dashboard.js'])
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endsection


