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
<a href="#main" class="fixed -top-24 left-5 z-[100] bg-accent px-2.5 py-2.5 text-accent-foreground focus:top-2.5">Skip to content</a>
<header class="sticky top-0 z-40 border-b border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-950">
  <div class="mx-auto w-[calc(100%-2.25rem)] min-[561px]:w-[calc(100%-3.5rem)] min-[1151px]:w-[min(1240px,calc(100%-6rem))] flex h-[68px] items-center justify-between gap-6 min-[851px]:h-[82px]">
    <a href="{{ route('home') }}" aria-label="Vilkrin home"><span class="inline-flex items-center gap-[9px] font-extrabold leading-none text-2xl min-[561px]:text-[27px]"><img src="{{ asset('assets/images/vilkrin-logo.webp') }}" alt="" width="34" height="34" class="size-7 min-[561px]:size-[34px] shrink-0 object-contain"><span>VILKRIN<span class="text-accent-content">.</span></span></span></a>
    <nav class="hidden items-center gap-[17px] text-xs text-slate-500 min-[851px]:flex min-[1151px]:gap-[25px] dark:text-slate-400" aria-label="Main navigation">
      <a href="{{ route('home') }}" class="relative py-[30px] hover:text-slate-900 dark:hover:text-slate-100 text-accent-content after:absolute after:bottom-[18px] after:left-0 after:right-0 after:h-0.5 after:bg-accent" aria-current="page">Home</a>
      <a href="{{ route('about') }}" class="relative py-[30px] hover:text-slate-900 dark:hover:text-slate-100 ">About</a>
      <a href="{{ route('blog') }}" class="relative py-[30px] hover:text-slate-900 dark:hover:text-slate-100 ">Blog</a>
      <a href="{{ route('gallery') }}" class="relative py-[30px] hover:text-slate-900 dark:hover:text-slate-100 ">Gallery</a>
      {{-- <a href="{{ route('games') }}" class="relative py-[30px] hover:text-slate-900 dark:hover:text-slate-100 ">Games I Play</a>
      <a href="{{ route('schedule') }}" class="relative py-[30px] hover:text-slate-900 dark:hover:text-slate-100 ">Schedule</a> --}}
      
      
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
    <div class="flex items-center gap-2.5">
      <button type="button" data-theme-toggle class="inline-flex h-9 w-9 items-center justify-center rounded text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800" aria-label="Switch to light theme" title="Light theme"><span data-theme-icon="sun"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <circle cx="12" cy="12" r="4" />
  <path d="M12 2v2" />
  <path d="M12 20v2" />
  <path d="m4.93 4.93 1.41 1.41" />
  <path d="m17.66 17.66 1.41 1.41" />
  <path d="M2 12h2" />
  <path d="M20 12h2" />
  <path d="m6.34 17.66-1.41 1.41" />
  <path d="m19.07 4.93-1.41 1.41" />
</svg></span><span data-theme-icon="moon" class="hidden"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M20.985 12.486a9 9 0 1 1-9.473-9.472c.405-.022.617.46.402.803a6 6 0 0 0 8.268 8.268c.344-.215.825-.004.803.401" />
</svg></span></button>
      <div class="relative" data-dropdown>
        <button type="button" data-account-trigger data-dropdown-toggle class="inline-flex items-center gap-[7px] rounded-[20px] border border-slate-300 bg-slate-100 py-[5px] pr-[11px] pl-1.5 text-slate-900 hover:border-accent dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100" aria-haspopup="menu" aria-expanded="false" aria-label="Account menu">
          <span data-signed-out class="text-slate-500 dark:text-slate-400"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
  <circle cx="12" cy="7" r="4" />
</svg></span>
          <span data-signed-in class="hidden"><span data-avatar class="inline-flex size-[30px] items-center justify-center rounded-full text-[11px] font-extrabold text-accent-foreground"></span></span>
          <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 text-slate-500 dark:text-slate-400" aria-hidden="true">
  <path d="m6 9 6 6 6-6" />
</svg>
        </button>
        <div data-dropdown-panel class="absolute right-0 top-[45px] z-20 hidden w-60 border border-slate-200 bg-white p-3 shadow-[0_10px_35px] shadow-slate-950/20 dark:border-slate-700 dark:bg-slate-900" role="menu">
          <div data-signed-out>
            <a href="login.html" role="menuitem" class="flex justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800">Sign In</a>
            <a href="register.html" role="menuitem" class="flex justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800">Create Account</a>
            <span class="block px-2.5 pt-2 text-[10px] text-slate-500 dark:text-slate-400">Prototype menu — no real sign-in.</span>
          </div>
          <div data-signed-in class="hidden">
            <div class="mb-1.5 flex items-center gap-2.5 border-b border-slate-200 p-2.5 dark:border-slate-700">
              <span data-avatar class="inline-flex size-[30px] items-center justify-center rounded-full text-[11px] font-extrabold text-accent-foreground"></span>
              <span><strong class="block text-[13px]" data-user-name>Demo Player</strong><small class="block text-[10px] text-slate-500 dark:text-slate-400"><span data-user-handle>@demoplayer</span> · demo account</small></span>
            </div>
            <a href="profile.html" role="menuitem" class="flex justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800">My Profile</a>
            <a href="account-settings.html" role="menuitem" class="flex justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800">Account Settings</a>
            <a href="account-security.html" role="menuitem" class="flex justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800">Security</a>
            <button type="button" data-sign-out="index.html" role="menuitem" class="flex w-full items-center justify-between rounded p-2.5 text-left text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800">Sign Out <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="m16 17 5-5-5-5" />
  <path d="M21 12H9" />
  <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
</svg></button>
          </div>
        </div>
      </div>
      <button type="button" data-nav-toggle class="inline-flex h-9 w-9 items-center justify-center rounded text-slate-700 hover:bg-slate-100 min-[851px]:hidden dark:text-slate-200 dark:hover:bg-slate-800" aria-label="Open navigation" aria-expanded="false"><span data-icon-open><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M4 5h16" />
  <path d="M4 12h16" />
  <path d="M4 19h16" />
</svg></span><span data-icon-close class="hidden"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M18 6 6 18" />
  <path d="m6 6 12 12" />
</svg></span></button>
    </div>
  </div>
  <nav data-mobile-nav class="mx-auto w-[calc(100%-2.25rem)] min-[561px]:w-[calc(100%-3.5rem)] min-[1151px]:w-[min(1240px,calc(100%-6rem))] hidden max-h-[70vh] grid-cols-2 overflow-auto pt-2.5 pb-5" aria-label="Mobile navigation">
    <a href="index.html" class="flex items-center justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800 text-accent-content" aria-current="page">Home<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M7 7h10v10" />
  <path d="M7 17 17 7" />
</svg></a><a href="about.html" class="flex items-center justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800 ">About<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M7 7h10v10" />
  <path d="M7 17 17 7" />
</svg></a><a href="games.html" class="flex items-center justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800 ">Games I Play<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M7 7h10v10" />
  <path d="M7 17 17 7" />
</svg></a><a href="schedule.html" class="flex items-center justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800 ">Schedule<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M7 7h10v10" />
  <path d="M7 17 17 7" />
</svg></a><a href="setup.html" class="flex items-center justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800 ">My Gaming Setup<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M7 7h10v10" />
  <path d="M7 17 17 7" />
</svg></a><a href="gallery.html" class="flex items-center justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800 ">Photo Gallery<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M7 7h10v10" />
  <path d="M7 17 17 7" />
</svg></a><a href="blog.html" class="flex items-center justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800 ">Blog<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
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
</svg></a>
    <div data-signed-out class="col-span-2 grid grid-cols-2"><a href="login.html" class="flex items-center justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800 ">Sign In<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M7 7h10v10" />
  <path d="M7 17 17 7" />
</svg></a><a href="register.html" class="flex items-center justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800 ">Create Account<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M7 7h10v10" />
  <path d="M7 17 17 7" />
</svg></a></div>
    <div data-signed-in class="col-span-2 hidden"><div class="grid grid-cols-2"><a href="profile.html" class="flex items-center justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800 ">My Profile<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M7 7h10v10" />
  <path d="M7 17 17 7" />
</svg></a><a href="account-settings.html" class="flex items-center justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800 ">Account Settings<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M7 7h10v10" />
  <path d="M7 17 17 7" />
</svg></a><a href="account-security.html" class="flex items-center justify-between rounded p-2.5 text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800 ">Security<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M7 7h10v10" />
  <path d="M7 17 17 7" />
</svg></a><button type="button" data-sign-out="index.html" class="flex w-full items-center justify-between rounded p-2.5 text-left text-[13px] hover:bg-slate-100 dark:hover:bg-slate-800">Sign Out <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 " aria-hidden="true">
  <path d="M7 7h10v10" />
  <path d="M7 17 17 7" />
</svg></button></div></div>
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
