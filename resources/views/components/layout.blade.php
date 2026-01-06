<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="h-full bg-[#0B0F2B] text-gray-100 antialiased relative overflow-x-hidden">

    <div class="fixed inset-0 z-0 pointer-events-none">
        
        <div class="absolute inset-0 bg-gradient-to-br from-[#0D1235] to-[#141A4A] opacity-80"></div>

        <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-[#1A1F5C] rounded-full mix-blend-screen filter blur-[100px] opacity-50 animate-pulse"></div>

        <div class="absolute bottom-[-10%] right-[-10%] w-[500px] h-[500px] bg-[#1A1F5C] rounded-full mix-blend-screen filter blur-[120px] opacity-40"></div>
        
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-[#1A1F5C] rounded-full mix-blend-screen filter blur-[150px] opacity-20"></div>
    </div>
    <div class="relative z-10 min-h-full flex flex-col">
        
        <x-navbar/>

        <main class="flex-grow">
            {{ $slot }}
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>
</html>