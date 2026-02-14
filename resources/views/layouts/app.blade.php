@include('sweetalert2::index')

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Perpustakaan Sekolah')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Javascript -->
    <script>
        // On page load or when changing themes, best to add inline in `head` to avoid FOUC
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia(
                '(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
</head>

<body class="bg-neutral-secondary dark:bg-gray-800">
    <!-- Navbar -->
    <header class="w-full z-20 top-0 start-0">
        <nav class="bg-neutral-primary">
            <div class="flex flex-wrap justify-between items-center mx-auto max-w-screen-xl p-4">
                <a href="{{ route('siswa.menu') }}" class="flex items-center space-x-3 rtl:space-x-reverse group">
                    <svg class="w-6 h-6 text-gray-800 dark:text-white transition-transform duration-300 group-hover:scale-110"
                        aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M11 4.717c-2.286-.58-4.16-.756-7.045-.71A1.99 1.99 0 0 0 2 6v11c0 1.133.934 2.022 2.044 2.007 2.759-.038 4.5.16 6.956.791V4.717Zm2 15.081c2.456-.631 4.198-.829 6.956-.791A2.013 2.013 0 0 0 22 16.999V6a1.99 1.99 0 0 0-1.955-1.993c-2.885-.046-4.76.13-7.045.71v15.081Z"
                            clip-rule="evenodd" />
                    </svg>
                    <span
                        class="self-center text-xl text-heading font-semibold whitespace-nowrap transition-colors duration-300">Perpustakaan
                        Sekolah</span>
                </a>
                <div class="flex items-center gap-2 rtl:space-x-reverse">
                    @guest
                        <a href="{{ route('login') }}"
                            class="text-sm font-medium text-fg-brand hover:underline transition-all duration-300 hover:text-brand-strong">Login</a>
                        <a href="{{ route('register') }}"
                            class="text-sm font-medium text-fg-brand hover:underline transition-all duration-300 hover:text-brand-strong">Register</a>
                    @endguest
                    @auth
                        <div class="flex gap-1">
                            <svg class="w-5 h-5 text-gray-800 dark:text-white my-auto transition-colors duration-300"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd"
                                    d="M12 20a7.966 7.966 0 0 1-5.002-1.756l.002.001v-.683c0-1.794 1.492-3.25 3.333-3.25h3.334c1.84 0 3.333 1.456 3.333 3.25v.683A7.966 7.966 0 0 1 12 20ZM2 12C2 6.477 6.477 2 12 2s10 4.477 10 10c0 5.5-4.44 9.963-9.932 10h-.138C6.438 21.962 2 17.5 2 12Zm10-5c-1.84 0-3.333 1.455-3.333 3.25S10.159 13.5 12 13.5c1.84 0 3.333-1.455 3.333-3.25S13.841 7 12 7Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <p class="text-heading font-medium transition-colors duration-300">{{ Auth::user()->name }}</p>
                        </div>
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-white bg-danger box-border border border-transparent hover:bg-danger-strong focus:ring-4 focus:ring-danger-medium shadow-xs font-medium leading-5 rounded-base text-sm px-3 py-1.5 focus:outline-none transition-all duration-300 transform hover:scale-[1.05] active:scale-95">Logout</button>
                        </form>
                    @endauth
                    <button id="theme-toggle" type="button"
                        class="text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 rounded-lg text-sm p-2.5 transition-all duration-300">
                        <svg id="theme-toggle-dark-icon"
                            class="hidden w-5 h-5 transition-transform duration-500 rotate-0 hover:rotate-12"
                            fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                        </svg>
                        <svg id="theme-toggle-light-icon"
                            class="hidden w-5 h-5 transition-transform duration-500 rotate-0 hover:rotate-90"
                            fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"
                                fill-rule="evenodd" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </nav>
        @auth
            <nav class="bg-neutral-secondary-soft border-y border-default">
                <div class="max-w-screen-xl px-4 py-3 mx-auto">
                    <div class="flex items-center">
                        <ul class="flex flex-row font-medium mt-0 space-x-8 rtl:space-x-reverse text-sm">
                            <li>
                                <a href="{{ route('siswa.menu') }}"
                                    class="text-heading hover:text-brand transition-all duration-300 hover:underline"
                                    aria-current="page">Siswa</a>
                            </li>
                            @if (Auth::user() && Auth::user()->role === 'admin')
                                <li>
                                    <a href="{{ route('admin.index') }}"
                                        class="text-heading hover:text-brand transition-all duration-300 hover:underline">Admin</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.data_buku') }}"
                                        class="text-heading hover:text-brand transition-all duration-300 hover:underline">Data
                                        Buku</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.data_anggota') }}"
                                        class="text-heading hover:text-brand transition-all duration-300 hover:underline">Data
                                        Anggota</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.data_transaksi') }}"
                                        class="text-heading hover:text-brand transition-all duration-300 hover:underline">Data
                                        Transaksi</a>
                                </li>
                            @else
                                <li>
                                    <a href="{{ route('siswa.pinjam') }}"
                                        class="text-heading hover:text-brand transition-all duration-300 hover:underline">Pinjam
                                        Buku</a>
                                </li>
                                <li>
                                    <a href="{{ route('siswa.pengembalian') }}"
                                        class="text-heading hover:text-brand transition-all duration-300 hover:underline">Kembalikan
                                        Buku</a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </nav>
        @endauth
    </header>

    <!-- Main Section -->
    <section class="max-w-full mx-auto">
        @yield('content')
    </section>

    <!-- Javascript -->
    <script>
        var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        // Change the icons inside the button based on previous settings
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia(
                '(prefers-color-scheme: dark)').matches)) {
            themeToggleLightIcon.classList.remove('hidden');
        } else {
            themeToggleDarkIcon.classList.remove('hidden');
        }

        var themeToggleBtn = document.getElementById('theme-toggle');

        themeToggleBtn.addEventListener('click', function() {

            // toggle icons inside button
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');

            // if set via local storage previously
            if (localStorage.getItem('color-theme')) {
                if (localStorage.getItem('color-theme') === 'light') {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                }

                // if NOT set via local storage previously
            } else {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                }
            }

        });
    </script>
</body>

</html>
