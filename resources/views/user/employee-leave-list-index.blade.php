@extends('layouts.root')

@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/nprogress/nprogress.css" />


@endsection

@section('content')

<livewire:user.employee-leave-list/>
<livewire:global-loading>

@endsection


@section('script')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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


