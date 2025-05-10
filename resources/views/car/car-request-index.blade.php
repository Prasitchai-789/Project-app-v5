@extends('layouts.root')

@section('css')
<script src="https://cdnjs.cloudflare.com/ajax/libs/howler/2.2.3/howler.min.js"></script>
<audio id="successSound">
    <source src="https://www.fesliyanstudios.com/play-mp3/4386" type="audio/mpeg">
</audio>

@endsection

@section('content')

<livewire:car.car-request-live />
<livewire:global-loading>

@endsection


@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endsection
