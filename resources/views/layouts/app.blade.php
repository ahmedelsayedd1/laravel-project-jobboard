<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'Job Board') }}</title>
    @vite('resources/css/app.css') {{-- أو رابط Tailwind مباشرة --}}
</head>
<body class="bg-gray-100">

    <div class="min-h-screen flex">
        <!-- ✅ Sidebar -->
        <aside class="w-64 bg-gray-200 p-4">
            @include('layouts.sidebar')
        </aside>

        <!-- ✅ Main content -->
        <div class="flex-1 flex flex-col">
            <!-- Optional Top Nav -->
            @include('layouts.navigation')

            <!-- ✅ Page Header -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- ✅ Page Content -->
            <main class="flex-1">
                {{ $slot }}
            </main>
        </div>
    </div>

</body>
</html>

