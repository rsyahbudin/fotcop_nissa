<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('app.name', 'Nissa Fotcop') }}</title>
    <meta name="description" content="{{ $description ?? 'Solusi digital printing profesional untuk kebutuhan bisnis Anda.' }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --primary: #137fec;
            --primary-dark: #0f66bd;
        }
        body {
            font-family: 'Manrope', sans-serif;
        }
        .bg-primary { background-color: var(--primary); }
        .text-primary { color: var(--primary); }
        .border-primary { border-color: var(--primary); }
        .hover\:bg-primary-dark:hover { background-color: var(--primary-dark); }
        .shadow-glow { box-shadow: 0 0 15px rgba(19, 127, 236, 0.3); }
        .shadow-soft { box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05); }
    </style>
</head>
<body class="bg-slate-50 dark:bg-[#101922] text-slate-900 dark:text-gray-100 antialiased">
    <div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
        <x-frontend.header />

        <main class="flex-1">
            {{ $slot }}
        </main>

        <x-frontend.footer />
    </div>
</body>
</html>
