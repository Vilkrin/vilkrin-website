<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Home | Vilkrin</title>

        <meta name="description" content="Different worlds. Same good company. Variety gaming, streaming and the Vilkrin community.">
        <meta property="og:title" content="Home | Vilkrin">
        <meta property="og:description" content="Different worlds. Same good company. Variety gaming, streaming and the Vilkrin community.">
        <meta property="og:type" content="website">
        <meta name="twitter:card" content="summary_large_image">

        <link rel="icon" href="{{ asset('assets/images/favicon.png') }}" type="image/png">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->        
        @livewireStyles
        @fluxAppearance   

</head>
<body class="bg-slate-50 font-[DM_Sans,sans-serif] text-sm leading-[1.65] text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
<!-- Navigation -->
<header class="sticky top-0 z-40 border-b border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-950">

  <div class="mx-auto w-[calc(100%-2.25rem)] min-[561px]:w-[calc(100%-3.5rem)] min-[1151px]:w-[min(1240px,calc(100%-6rem))] flex h-[68px] items-center justify-between gap-6 min-[851px]:h-[82px]">
    <!-- Logo -->
    <a href="{{ route('home') }}" aria-label="Vilkrin home"><span class="inline-flex items-center gap-[9px] font-extrabold leading-none text-2xl min-[561px]:text-[27px]"><img src="{{ asset('assets/images/vilkrin-logo.webp') }}" alt="" width="34" height="34" class="size-7 min-[561px]:size-[34px] shrink-0 object-contain"><span>VILKRIN<span class="text-accent-content">.</span></span></span></a>
    <!-- Desktop Navigation -->
    <nav class="hidden items-center gap-[17px] text-xs text-slate-500 min-[851px]:flex min-[1151px]:gap-[25px] dark:text-slate-400" aria-label="Main navigation">
      <a href="{{ route('home') }}" class="relative py-[30px] {{ request()->routeIs('home') ? 'text-amber-400' : 'text-slate-300 hover:text-amber-400' }}">Home</a>
      <a href="{{ route('about') }}" class="relative py-[30px] {{ request()->routeIs('about') ? 'text-amber-400' : 'text-slate-300 hover:text-amber-400' }}">About</a>
      <a href="{{ route('blog') }}" class="relative py-[30px] {{ request()->routeIs('blog') ? 'text-amber-400' : 'text-slate-300 hover:text-amber-400' }}">Blog</a>
      <a href="{{ route('gallery') }}" class="relative py-[30px] {{ request()->routeIs('gallery') ? 'text-amber-400' : 'text-slate-300 hover:text-amber-400' }}">Gallery</a>
      {{-- <a href="{{ route('games') }}" class="relative py-[30px] hover:text-slate-900 dark:hover:text-slate-100 ">Games I Play</a>
      <a href="{{ route('schedule') }}" class="relative py-[30px] hover:text-slate-900 dark:hover:text-slate-100 ">Schedule</a> --}}
      
      <!-- Menu Dropdown -->

      <div class="relative" data-dropdown>
        <button type="button" data-dropdown-toggle class="inline-flex items-center gap-1 px-0 text-xs " aria-expanded="false" aria-haspopup="true">Explore <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="m6 9 6 6 6-6" />
</svg></button>
        <div data-dropdown-panel class="absolute right-0 top-[45px] z-20 hidden w-[230px] border border-slate-200 bg-white p-3 shadow-[0_10px_35px] shadow-slate-950/20 dark:border-slate-700 dark:bg-slate-900" role="menu"><a href="setup.html" class="flex items-center justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800 ">My Gaming Setup<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M7 7h10v10" />
  <path d="M7 17 17 7" />
</svg></a><a href="clips.html" class="flex items-center justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800 ">Clips & Highlights<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M7 7h10v10" />
  <path d="M7 17 17 7" />
</svg></a><a href="community.html" class="flex items-center justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800 ">Community<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M7 7h10v10" />
  <path d="M7 17 17 7" />
</svg></a><a href="subscribers.html" class="flex items-center justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800 ">Subscribers<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M7 7h10v10" />
  <path d="M7 17 17 7" />
</svg></a><a href="contact.html" class="flex items-center justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800 ">Contact<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M7 7h10v10" />
  <path d="M7 17 17 7" />
</svg></a></div>
      </div>
    </nav>
            <!-- Auth Buttons -->
            @if (Route::has('login'))
              @auth
            <div class="hidden md:flex"> 
                    <flux:dropdown align="end">
                        <flux:profile class="cursor-pointer"
                            :avatar="auth()->user()->getFirstMediaUrl('avatars') ?: null"
                            name="{{ auth()->user()->name }}"
                        >
                            @if (!auth()->user()->getFirstMediaUrl('avatars'))
                                <x-slot:avatar>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                </x-slot:avatar>
                            @endif
                        </flux:profile>

                        <flux:navmenu class="max-w-[12rem]">
                            <div class="px-2 py-1.5">
                                <flux:text size="sm">Signed in as</flux:text>
                                <flux:heading class="mt-1! truncate">{{ auth()->user()->name }}</flux:heading>
                                <flux:heading class="mt-1! truncate">{{ auth()->user()->email }}</flux:heading>
                            </div>

                            <flux:navmenu.separator />
                        
                            <flux:navmenu.item href="{{ route('profile.index') }}" icon="user" class="text-zinc-800 dark:text-white cursor-pointer">Account</flux:navmenu.item>

                            @can('view.member.dashboard')
                            <flux:navmenu.item href="{{ route('members.dashboard') }}" icon="user" class="text-zinc-800 dark:text-white cursor-pointer">Members Area</flux:navmenu.item>
                            @endcan
                            
                            @can('access.admin.panel')
                            <flux:navmenu.item href="{{ route('admin.dashboard') }}" icon="user" class="text-zinc-800 dark:text-white cursor-pointer">Admin Area</flux:navmenu.item>
                            @endcan

                            <flux:navmenu.separator />

                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="text-zinc-800 dark:text-white w-full cursor-pointer">
                                    {{ __('Log Out') }}
                                </flux:menu.item>
                            </form>
                        </flux:navmenu>
                    </flux:dropdown>

                    @else
                    <!-- Auth Buttons -->
                    <div class="flex items-center space-x-3">
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center rounded-md border border-slate-700/80 px-4 py-2 text-sm text-slate-200 hover:border-amber-400/50 hover:bg-amber-400/10 hover:text-amber-400 transition"
                        >
                            Login
                        </a>
                    @if (Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="inline-flex items-center rounded-md bg-gradient-to-br from-amber-400 to-amber-500 text-slate-900 px-4 py-2 text-sm font-orbitron font-medium transition hover:-translate-y-0.5 shadow-[0_0_20px_rgba(251,191,36,0.3)]"
                        >
                            Register
                        </a>
                    </div>
                  
                      @endif
                    @endauth
                    @endif


                </div>

                <!-- Mobile menu button -->
                <button id="mobile-menu-btn" class="md:hidden text-slate-300 hover:text-amber-400 transition-colors">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <!-- Mobile Navigation -->
            <div id="mobile-menu" class="hidden md:hidden bg-slate-900/95 backdrop-blur-md border-t border-slate-700">
                <div class="px-4 py-4 space-y-3">
                    <a href="#" class="flex items-center space-x-3 transition-colors py-2 text-amber-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 21v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21m0 0h4.5V3.545M12.75 21h7.5V10.75M2.25 21h1.5m18 0h-18M2.25 9l4.5-1.636M18.75 3l-1.5.545m0 6.205 3 1m1.5.5-1.5-.5M6.75 7.364V3h-3v18m3-13.636 10.5-3.819" />
                        </svg>
                        <span class="font-exo">Home</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 transition-colors py-2 text-slate-300 hover:text-amber-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                        </svg>
                        <span class="font-exo">About</span>
                    </a>
                     <a href="#" class="flex items-center space-x-3 transition-colors py-2 text-slate-300 hover:text-amber-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z" />
                        </svg>
                        <span class="font-exo">Blog</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 transition-colors py-2 text-slate-300 hover:text-amber-400">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                               <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                            </svg>
                        <span class="font-exo">Fleet Roster</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 transition-colors py-2 text-slate-300 hover:text-amber-400">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        <span class="font-exo">Join Us</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 transition-colors py-2 text-slate-300 hover:text-amber-400">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                            </svg>
                        <span class="font-exo">Contact</span>
                    </a>
                    
                    <!-- Mobile Services Section -->
                    <div class="pt-3 border-t border-slate-700">
                        <div class="text-sm font-semibold text-slate-400 mb-2 font-exo">Services</div>
                        <a href="#" class="flex items-center space-x-3 transition-colors py-2 text-slate-300 hover:text-amber-400">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            <span class="font-exo">Freight Transport</span>
                        </a>
                    </div>
                    
                    <!-- Mobile Button Items -->
                    <div class="pt-3 border-t border-slate-700 space-y-2">
                        <a href="#" class="inline-flex items-center rounded-md border border-slate-700/80 px-4 py-2 w-full justify-start text-sm text-slate-200 hover:border-amber-400/50 hover:bg-amber-400/10 hover:text-amber-400 transition">
                            <span class="font-exo">Dashboard</span>
                        </a>
                        <a href="#" class="inline-flex items-center rounded-md border border-slate-700/80 px-4 py-2 w-full justify-start text-sm text-slate-200 hover:border-amber-400/50 hover:bg-amber-400/10 hover:text-amber-400 transition">
                            <span class="font-exo">Members Area</span>
                        </a>
                    </div>
                </div>
            </div>

           </div>
  </nav>
</header>
<div data-menu-dismiss class="fixed inset-x-0 top-[82px] bottom-0 z-30 hidden"></div>

<main id="main">

  {{ $slot }}

</main>

<footer class="pt-[57px]">
  <div class="mx-auto w-[calc(100%-2.25rem)] min-[561px]:w-[calc(100%-3.5rem)] min-[1151px]:w-[min(1240px,calc(100%-6rem))] grid grid-cols-2 gap-x-6 gap-y-9 min-[851px]:grid-cols-4 min-[851px]:gap-8 min-[1151px]:gap-14">
    <div class="col-span-2 min-[561px]:col-span-1">
      <a href="{{ route('home') }}" aria-label="Vilkrin home"><span class="inline-flex items-center gap-[9px] font-extrabold leading-none text-2xl min-[561px]:text-[27px]"><img src="assets/images/vilkrin-logo.webp" alt="" width="34" height="34" class="size-7 min-[561px]:size-[34px] shrink-0 object-contain"><span>VILKRIN<span class="text-accent-content">.</span></span></span></a>
      <p class="my-[18px] text-xs text-slate-500 dark:text-slate-400">Variety gaming. New adventures.<br>A community to come home to.</p>
      <div class="flex gap-2">
        
        <a href="https://www.twitch.tv/vilkrin" target="_blank" rel="noopener noreferrer">  
        <button type="button" data-social="Twitch" class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded bg-accent text-accent-foreground hover:bg-amber-300" aria-label="Twitch profile placeholder"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
          <path d="M21 2H3v16h5v4l4-4h5l4-4V2zm-10 9V7m5 4V7" />
        </svg>
        </button>
        </a>


        <a href="https://twitter.com/vilkrin" target="_blank" rel="noopener noreferrer">
        <button type="button" data-social="Twitter" class="inline-flex h-9" w-9 cursor-pointer items-center justify-center rounded border border-slate-300 bg-slate-50 text-slate-900 hover:bg-slate-100 dark:border-slate-600 dark:bg-slate-950 dark:text-slate-100 dark:hover:bg-slate-800" aria-label="Twitter profile placeholder">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path d="M160 96C124.7 96 96 124.7 96 160L96 480C96 515.3 124.7 544 160 544L480 544C515.3 544 544 515.3 544 480L544 160C544 124.7 515.3 96 480 96L160 96zM457.1 180L353.3 298.6L475.4 460L379.8 460L305 362.1L219.3 460L171.8 460L282.8 333.1L165.7 180L263.7 180L331.4 269.5L409.6 180L457.1 180zM419.3 431.6L249.4 206.9L221.1 206.9L392.9 431.6L419.3 431.6z"/></svg>
        </button>
        </a>

      <a href="https://bsky.app/profile/vilkrin.bsky.social" target="_blank" rel="noopener noreferrer">  
      <button type="button" data-social="Discord" class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded border border-slate-300 bg-slate-50 text-slate-900 hover:bg-slate-100 dark:border-slate-600 dark:bg-slate-950 dark:text-slate-100 dark:hover:bg-slate-800" aria-label="Discord profile placeholder">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Free v7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path d="M439.8 358.7C436.5 358.3 433.1 357.9 429.8 357.4C433.2 357.8 436.5 358.3 439.8 358.7zM320 291.1C293.9 240.4 222.9 145.9 156.9 99.3C93.6 54.6 69.5 62.3 53.6 69.5C35.3 77.8 32 105.9 32 122.4C32 138.9 41.1 258 47 277.9C66.5 343.6 136.1 365.8 200.2 358.6C203.5 358.1 206.8 357.7 210.2 357.2C206.9 357.7 203.6 358.2 200.2 358.6C106.3 372.6 22.9 406.8 132.3 528.5C252.6 653.1 297.1 501.8 320 425.1C342.9 501.8 369.2 647.6 505.6 528.5C608 425.1 533.7 372.5 439.8 358.6C436.5 358.2 433.1 357.8 429.8 357.3C433.2 357.7 436.5 358.2 439.8 358.6C503.9 365.7 573.4 343.5 593 277.9C598.9 258 608 139 608 122.4C608 105.8 604.7 77.7 586.4 69.5C570.6 62.4 546.4 54.6 483.2 99.3C417.1 145.9 346.1 240.4 320 291.1z"/></svg>
      </button>
      </a>


      <a href="https://www.youtube.com/@vilkrin2403" target="_blank" rel="noopener noreferrer">        
      <button type="button" data-social="YouTube" class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded border border-slate-300 bg-slate-50 text-slate-900 hover:bg-slate-100 dark:border-slate-600 dark:bg-slate-950 dark:text-slate-100 dark:hover:bg-slate-800" aria-label="YouTube profile placeholder"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
        <path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17" />
        <path d="m10 15 5-3-5-3z" />
      </svg></button>
      </a>

      <a href="https://www.instagram.com/vilkrin/" target="_blank" rel="noopener noreferrer">
      <button type="button" data-social="Instagram" class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded border border-slate-300 bg-slate-50 text-slate-900 hover:bg-slate-100 dark:border-slate-600 dark:bg-slate-950 dark:text-slate-100 dark:hover:bg-slate-800" aria-label="Instagram profile placeholder"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
        <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
        <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
      </svg>
      </button>
      </a>

    </div>
      
    </div>
    {{-- <div><h2 class="mb-5 text-[10px] tracking-[1.4px]">EXPLORE</h2><a class="my-1.5 block text-xs text-slate-500 hover:text-accent-content dark:text-slate-400" href="index.html">Home</a><a class="my-1.5 block text-xs text-slate-500 hover:text-accent-content dark:text-slate-400" href="about.html">About</a><a class="my-1.5 block text-xs text-slate-500 hover:text-accent-content dark:text-slate-400" href="games.html">Games I Play</a><a class="my-1.5 block text-xs text-slate-500 hover:text-accent-content dark:text-slate-400" href="schedule.html">Schedule</a><a class="my-1.5 block text-xs text-slate-500 hover:text-accent-content dark:text-slate-400" href="setup.html">My Gaming Setup</a><a class="my-1.5 block text-xs text-slate-500 hover:text-accent-content dark:text-slate-400" href="gallery.html">Photo Gallery</a></div>
    <div><h2 class="mb-5 text-[10px] tracking-[1.4px]">STAY CONNECTED</h2><a class="my-1.5 block text-xs text-slate-500 hover:text-accent-content dark:text-slate-400" href="blog.html">Blog</a><a class="my-1.5 block text-xs text-slate-500 hover:text-accent-content dark:text-slate-400" href="clips.html">Clips & Highlights</a><a class="my-1.5 block text-xs text-slate-500 hover:text-accent-content dark:text-slate-400" href="community.html">Community</a><a class="my-1.5 block text-xs text-slate-500 hover:text-accent-content dark:text-slate-400" href="subscribers.html">Subscribers</a><a class="my-1.5 block text-xs text-slate-500 hover:text-accent-content dark:text-slate-400" href="contact.html">Contact</a></div>
    <div class="col-span-2 min-[561px]:col-span-1">
      <h2 class="mb-5 text-[10px] tracking-[1.4px]">A LITTLE MORE VILKRIN</h2>
      <p class="my-[18px] text-xs text-slate-500 dark:text-slate-400">A collection of downloads for eligible Twitch subscribers.</p>
      <a href="subscribers.html" class="inline-flex h-9 cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded px-4 text-sm font-medium transition-colors disabled:cursor-not-allowed disabled:opacity-50 border border-slate-300 bg-slate-50 text-slate-900 shadow-sm hover:bg-slate-100 dark:border-slate-600 dark:bg-slate-950 dark:text-slate-100 dark:hover:bg-slate-800">Subscriber area<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
      <path d="M7 7h10v10" />
      <path d="M7 17 17 7" />
      </svg></a>
      </div>
    </div> --}}
  <div class="mx-auto w-[calc(100%-2.25rem)] min-[561px]:w-[calc(100%-3.5rem)] min-[1151px]:w-[min(1240px,calc(100%-6rem))] mt-[45px] flex flex-col gap-2 border-t border-slate-200 py-[23px] text-[10px] text-slate-500 min-[561px]:flex-row min-[561px]:justify-between dark:border-slate-700 dark:text-slate-400">
    <span>© <span data-year>2026</span> Vilkrin. All rights reserved.</span>
    <span>Privacy &amp; terms · Coming soon</span>
  </div>
</footer>
<div id="social-dialog" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 p-4" role="dialog" aria-modal="true" aria-labelledby="social-title">
  <div class="relative w-full max-w-md rounded-md border border-slate-200 bg-white p-6 dark:border-slate-700 dark:bg-slate-900">
    <button type="button" data-dialog-close class="absolute top-3 right-3 inline-flex size-8 items-center justify-center rounded hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Close"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M18 6 6 18" />
  <path d="m6 6 12 12" />
</svg></button>
    <h2 id="social-title" class="font-['Barlow_Condensed',sans-serif] font-semibold leading-[1.08] tracking-normal text-slate-900 dark:text-slate-100 text-3xl"></h2>
    <p id="social-copy" class="mt-3 text-sm text-slate-500 dark:text-slate-400"></p>
    <button type="button" data-dialog-close class="inline-flex h-9 cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded px-4 text-sm font-medium transition-colors disabled:cursor-not-allowed disabled:opacity-50 bg-accent text-accent-foreground shadow hover:bg-amber-300 mt-5">Got it</button>
  </div>
</div>
<div id="notice-dialog" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 p-4" role="dialog" aria-modal="true" aria-labelledby="notice-title">
  <div class="relative w-full max-w-md rounded-md border border-slate-200 bg-white p-6 dark:border-slate-700 dark:bg-slate-900">
    <button type="button" data-dialog-close class="absolute top-3 right-3 inline-flex size-8 items-center justify-center rounded hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Close"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M18 6 6 18" />
  <path d="m6 6 12 12" />
</svg></button>
    <h2 id="notice-title" class="font-['Barlow_Condensed',sans-serif] font-semibold leading-[1.08] tracking-normal text-slate-900 dark:text-slate-100 text-3xl"></h2>
    <p id="notice-copy" class="mt-3 text-sm text-slate-500 dark:text-slate-400"></p>
    <a id="notice-action" href="subscribers-dashboard.html" class="inline-flex h-9 cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded px-4 text-sm font-medium transition-colors disabled:cursor-not-allowed disabled:opacity-50 bg-accent text-accent-foreground shadow hover:bg-amber-300 mt-5"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M7 7h10v10" />
  <path d="M7 17 17 7" />
</svg></a>
  </div>
</div>
<div id="clip-dialog" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 p-4" role="dialog" aria-modal="true" aria-labelledby="clip-title">
  <div class="relative w-[calc(100%-2rem)] max-w-[1000px] rounded-md border border-slate-200 bg-slate-50 p-6 dark:border-slate-700 dark:bg-slate-950">
    <button type="button" data-dialog-close class="absolute top-3 right-3 inline-flex size-8 items-center justify-center rounded hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Close"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M18 6 6 18" />
  <path d="m6 6 12 12" />
</svg></button>
    <h2 id="clip-title" class="font-['Barlow_Condensed',sans-serif] font-semibold leading-[1.08] tracking-normal text-slate-900 dark:text-slate-100 text-3xl"></h2>
    <p id="clip-desc" class="mt-2 text-sm text-slate-500 dark:text-slate-400"></p>
    <img id="clip-img" alt="" class="mt-4 max-h-[65vh] w-full object-contain">
    <p id="clip-note" class="mt-3 text-sm text-slate-500 dark:text-slate-400"></p>
    <button type="button" id="clip-link" class="inline-flex h-9 cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded px-4 text-sm font-medium transition-colors disabled:cursor-not-allowed disabled:opacity-50 border border-slate-300 bg-slate-50 text-slate-900 shadow-sm hover:bg-slate-100 dark:border-slate-600 dark:bg-slate-950 dark:text-slate-100 dark:hover:bg-slate-800 mt-4"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M15 3h6v6" />
  <path d="M10 14 21 3" />
  <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
</svg></button>
    <p id="clip-link-status" class="mt-3 hidden text-sm text-slate-500 dark:text-slate-400" role="status"></p>
  </div>
</div>
<div id="lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 p-4" role="dialog" aria-modal="true" aria-labelledby="lightbox-title">
  <div class="relative max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-[1100px] overflow-auto rounded bg-slate-50 p-5 min-[561px]:p-6 dark:bg-slate-950">
    <button type="button" data-dialog-close class="absolute top-3 right-3 inline-flex size-8 items-center justify-center rounded hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Close"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M18 6 6 18" />
  <path d="m6 6 12 12" />
</svg></button>
    <div class="pr-8">
      <h2 id="lightbox-title" class="font-['Barlow_Condensed',sans-serif] font-semibold leading-[1.08] tracking-normal text-slate-900 dark:text-slate-100 text-3xl break-words"></h2>
      <p id="lightbox-caption" class="mt-2 text-sm text-slate-500 dark:text-slate-400"></p>
    </div>
    <div class="mt-4 flex items-center justify-center"><img id="lightbox-img" alt="" class="max-h-[calc(100dvh-300px)] w-full object-contain min-[561px]:max-h-[calc(100dvh-250px)]"></div>
    <div class="mt-4 flex items-center justify-between gap-4">
      <button type="button" id="lightbox-prev" class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded border border-slate-300 bg-slate-50 text-slate-900 hover:bg-slate-100 dark:border-slate-600 dark:bg-slate-950 dark:text-slate-100 dark:hover:bg-slate-800" aria-label="Previous image"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="m15 18-6-6 6-6" />
</svg></button>
      <span id="lightbox-status" class="text-[10px] text-slate-500 dark:text-slate-400 text-center" role="status"></span>
      <button type="button" id="lightbox-next" class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded border border-slate-300 bg-slate-50 text-slate-900 hover:bg-slate-100 dark:border-slate-600 dark:bg-slate-950 dark:text-slate-100 dark:hover:bg-slate-800" aria-label="Next image"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="m9 18 6-6-6-6" />
</svg></button>
    </div>
  </div>
</div>
     @livewireScripts
     @fluxScripts

     {{-- <livewire:cookie-consent /> --}}

  </body>
</html>
