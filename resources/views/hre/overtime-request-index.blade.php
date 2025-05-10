@extends('layouts.root')

@section('css')
<script src="https://unpkg.com/@pdf-lib/fontkit@0.0.4"></script>
<script src="https://unpkg.com/pdf-lib@1.4.0"></script>
<script src="https://unpkg.com/downloadjs@1.4.7"></script>

@endsection

@section('content')

<livewire:hre.overtime-request-live />
<livewire:global-loading>


<div id="loading" class="font-prompt"
    style="display: none ; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(0, 0, 0, 0.7); color: white; padding: 15px 20px; border-radius: 15px; font-size: 16px; font-weight: bold;">
    กำลังสร้างเอกสาร
    <button type="button"
        class="inline-flex items-center justify-center gap-3 px-5 py-2 text-base font-semibold tracking-wide text-center align-middle duration-500 rounded-full cursor-default border-primary/10 text-primary hover:text-white">
        <div class="animate-spin w-5 h-5 border-[3px] border-current border-t-transparent rounded-full" role="status"
            aria-label="loading">
            <span class="sr-only">Loading...</span>
        </div>
        Loading...
    </button> <!-- button-end -->
</div>
@endsection


@section('script')



@endsection
