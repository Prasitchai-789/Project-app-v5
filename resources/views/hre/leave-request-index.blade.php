@extends('layouts.root')

@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/nprogress/nprogress.css" />

@endsection

@section('content')

<livewire:hre.leave-request-live/>
<livewire:global-loading>

@endsection


@section('script')
<script src="https://cdn.jsdelivr.net/npm/nprogress/nprogress.js"></script>
<script>
  // เริ่มแสดงแถบโหลด
  NProgress.start();

  // สมมติโหลดเสร็จเรียก NProgress.done()
  window.onload = () => {
    NProgress.done();
  }
</script>

@endsection

