<!DOCTYPE html>
@php $theme = rescue(fn () => \App\Services\Display::theme(), 'system', false); @endphp
<html @class(['dark' => $theme === 'dark']) data-theme="{{ $theme }}" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Apex Task')</title>
    @if ($theme === 'system')
        {{-- Runs before any style loads, so the wrong theme is never painted (G29). --}}
        <script>
            (() => {
                const dark = window.matchMedia('(prefers-color-scheme: dark)');
                const apply = () => document.documentElement.classList.toggle('dark', dark.matches);
                apply();
                dark.addEventListener('change', apply);
            })();
        </script>
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- display=block keeps icon names invisible until the icon font has loaded (walkthrough 20) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="preload" as="style"
        href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=JetBrains+Mono:wght@100..800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=JetBrains+Mono:wght@100..800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block"
        rel="stylesheet" />
    <script>
        (() => {
            if (!document.fonts) {
                return;
            }
            document.documentElement.classList.add('icons-pending');
            // No face found means the font did not arrive: the names stay hidden.
            document.fonts.load('24px "Material Symbols Outlined"').then((faces) => {
                if (faces.length > 0) {
                    document.documentElement.classList.remove('icons-pending');
                }
            });
        })();
    </script>
    <style>
        :root {
            color-scheme: light;
            --page-bg: #f7f6fb;
            --glass-bg: rgba(255, 255, 255, 0.85);
            --glass-border: rgba(196, 195, 213, 0.6);
            --sidebar-bg: rgba(251, 248, 255, 0.92);
            --scroll-thumb: #c4c3d5;
            --scroll-thumb-hover: #a3a2b5;
            --card-hover-bg: rgba(238, 236, 246, 0.9);
        }

        html.dark {
            color-scheme: dark;
            --page-bg: #09090b;
            --glass-bg: rgba(24, 24, 27, 0.8);
            --glass-border: rgba(39, 39, 42, 0.5);
            --sidebar-bg: rgba(19, 19, 27, 0.9);
            --scroll-thumb: #27272a;
            --scroll-thumb-hover: #3f3f46;
            --card-hover-bg: rgba(31, 31, 39, 0.8);
        }

        body {
            background-color: var(--page-bg);
            color: var(--color-on-surface);
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        /* The icon font's stylesheet sets `display`, which would undo the `hidden` class. */
        .material-symbols-outlined.hidden {
            display: none;
        }

        /* G53: until the icon font is there, an icon is only its name in words. */
        html.icons-pending .material-symbols-outlined {
            visibility: hidden;
            display: inline-block;
            width: 1em;
            overflow: hidden;
            white-space: nowrap;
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
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
        }

        .glass-panel {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
        }

        .sidebar-blur {
            background: var(--sidebar-bg);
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
            background: var(--scroll-thumb);
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: var(--scroll-thumb-hover);
        }

        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--scroll-thumb);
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
            background: var(--card-hover-bg);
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