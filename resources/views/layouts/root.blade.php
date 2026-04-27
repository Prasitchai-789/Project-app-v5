@include('layouts.root/main')

<head>
    @include('layouts.root/title-meta')
    

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/nprogress/nprogress.css" />


    @yield('css')
    <!-- Scripts -->
    @include('layouts.root/head-css')
    @livewireStyles
</head>

<body class="flex flex-col min-h-screen bg-default-100">

    @livewire('layout.top-bar')
    @livewire('layout.side-nav')

    <div class="flex flex-col flex-grow sm:ml-64">

        <main class="flex-grow pt-8 mt-10">
            <!-- Start Content-->
            @yield('content')
        </main>

        @include('layouts.root/footer')

    </div>

    @include('layouts.root/footer-scripts')


    @yield('script')

    <script>
        function nextFocusable() {
            let focusableElements = 'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])';
            let elements = [...document.querySelectorAll(focusableElements)];
            let index = elements.indexOf(document.activeElement);
            return elements[index + 1] || elements[0]; // โฟกัสไปที่ถัดไป หรือกลับไปที่แรกสุด
        }
    </script>

    @livewireScripts


</body>
<script src="https://cdn.jsdelivr.net/npm/nprogress/nprogress.js"></script>
<script>
    // เริ่มแสดงแถบโหลด
  NProgress.start();

  // สมมติโหลดเสร็จเรียก NProgress.done()
  window.onload = () => {
    NProgress.done();
  }
</script>


</html>
