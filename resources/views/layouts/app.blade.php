<!DOCTYPE html>
<html class="dark" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Apex Task')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- display=block keeps icon names invisible until the icon font has loaded (walkthrough 20) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="preload" as="style"
        href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=JetBrains+Mono:wght@100..800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=JetBrains+Mono:wght@100..800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block"
        rel="stylesheet" />
    <style>
        body {
            background-color: #09090b;
            color: #e4e1ed;
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .gradient-button {
            background: linear-gradient(135deg, #c0c1ff 0%, #8083ff 100%);
            transition: filter 0.15s ease, box-shadow 0.15s ease;
        }

        .gradient-button:hover {
            filter: brightness(1.08);
            box-shadow: 0 0 20px rgba(192, 193, 255, 0.3);
        }

        .glass-card {
            background: rgba(24, 24, 27, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(39, 39, 42, 0.5);
        }

        .glass-panel {
            background: rgba(24, 24, 27, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(39, 39, 42, 0.5);
        }

        .sidebar-blur {
            background: rgba(19, 19, 27, 0.9);
            backdrop-filter: blur(12px);
        }

        .sidebar-item-active {
            background-color: #0566d9;
            color: #e6ecff;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
            height: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #27272a;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #3f3f46;
        }

        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #27272a;
            border-radius: 10px;
        }

        .primary-gradient {
            background: linear-gradient(135deg, #8083ff 0%, #494bd6 100%);
        }

        .login-gradient {
            background: linear-gradient(135deg, #8083ff 0%, #494bd6 100%);
        }

        .login-gradient:hover {
            filter: brightness(1.1);
        }

        .project-card-hover:hover {
            border-color: rgba(192, 193, 255, 0.4);
            background: rgba(31, 31, 39, 0.8);
        }

        .view-transition {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .active-nav-border {
            box-shadow: inset -2px 0 0 0 #c0c1ff;
        }

        .strength-bar {
            height: 4px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .focus-glow:focus-within {
            box-shadow: 0 0 0 2px rgba(192, 193, 255, 0.2);
            border-color: #c0c1ff;
        }

        @keyframes subtle-float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .animate-float {
            animation: subtle-float 6s ease-in-out infinite;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
    @stack('styles')
</head>

<body class="@yield('bodyClass', 'bg-surface text-on-surface overflow-x-hidden')">
    @yield('content')

    @include('partials.scripts')

    @stack('scripts')
</body>

</html>