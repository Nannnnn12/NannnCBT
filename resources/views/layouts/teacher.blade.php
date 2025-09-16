<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>


<body class="font-poppins text-[#0A090B]">
    <div class="flex min-h-screen">

        @if (!isset($hideSidebar) || !$hideSidebar)
            @include('components.sidebar')
        @endif
        <div class="flex flex-col w-full">
            @if (!isset($hideHeader) || !$hideHeader)
                @include('components.header')
            @endif
            <div id="menu-content" class="flex flex-col w-full pb-[30px]">
                @yield('content')
            </div>

        </div>

    </div>
</body>



</html>
