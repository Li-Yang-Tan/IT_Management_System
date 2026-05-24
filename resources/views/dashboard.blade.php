<!DOCTYPE html>
@extends('layouts.app')
@section('title', 'dashboard')
@section('content')

<html lang="en" style=""><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Enterprise IT Management Dashboard</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style>
        body {
                background-color: #F7F8F0; /* Fallback for background */
        }

        .card-shadow {
                box-shadow: 0 10px 30px rgba(53, 88, 114, 0.05);
        }

        /* Sidebar Transitions */
        #sidebar, #main-content, #header {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @media (min-width: 768px) {
                .sidebar-expanded #sidebar { width: 16rem; }
                .sidebar-expanded #main-content { margin-left: 16rem; }
                .sidebar-expanded #header { left: 16rem; }

                .sidebar-collapsed #sidebar { width: 5rem; }
                .sidebar-collapsed #main-content { margin-left: 5rem; }
                .sidebar-collapsed #header { left: 5rem; }

                .sidebar-collapsed .nav-label { display: none; }
                .sidebar-collapsed .logo-details { display: none; }
                .sidebar-collapsed .nav-item { justify-content: center; padding-left: 0; padding-right: 0; }
                .sidebar-collapsed .logo-container { padding-left: 0; padding-right: 0; justify-content: center; }
                .sidebar-collapsed #toggle-icon { transform: rotate(180deg); }
        }
</style>
</head>
<body class="bg-background text-on-background font-body-md min-h-screen flex overflow-hidden sidebar-expanded" id="app-body">
<!-- SideNavBar -->
<nav class="bg-primary-container text-on-primary font-body-md text-body-md h-screen fixed left-0 top-0 hidden md:flex flex-col py-lg z-20 overflow-hidden h-full" id="sidebar">
<div class="logo-container px-xl mb-xl flex items-center gap-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-highest flex items-center justify-center overflow-hidden shrink-0">
<img alt="Company Logo" class="w-full h-full object-cover" data-alt="A clean, minimalist 3D rendering of an abstract geometric logo. The logo features sharp angles and smooth curves in a professional deep blue hue, set against a sterile white background. The lighting is studio-quality, creating subtle highlights and soft shadows that emphasize the high-end corporate identity of an IT infrastructure suite." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDcxzlBb1ROUXVLbuvc0YHf5HxydkusmegHUfiyzNs1WXYxxSXyAnNEa-iepdDm1bqSVtEz8lOKx4BjHFO8XcTwHPCjaFlHlQiX7QVni4eC0QIR8a1nA25rPhxWGchTZi5Ryr4Oz2sLJjUMWskHFtQjaiCqHIAOyjoAoe0M1tmkmo1E3U5z7mp9tRz6tB7rcj4idAvUlQB00QIoBzjZrkuyBaC9V69NcK_Ufir8CXxN_8DjVRlbIBzWhqZduwIj-XnWKkutQFxL62RS"/>
</div>
<div class="logo-details">
<h1 class="font-headline-md text-headline-md font-bold text-on-primary truncate">IT Manager</h1>
<p class="font-label-md text-label-md text-on-primary/70 truncate">Infrastructure Suite</p>
</div>
</div>
<ul class="flex flex-col gap-xs px-sm flex-grow">
<!-- Dashboard (Active) -->
<li class="">
<a class="nav-item flex items-center gap-md px-md py-sm bg-tertiary-container text-on-tertiary-container font-bold rounded-lg transition-all duration-200 ease-in-out" href="#">
<span class="material-symbols-outlined" style='font-variation-settings: "FILL" 1;'>dashboard</span>
<span class="nav-label whitespace-nowrap">Dashboard</span>
</a>
</li>
<!-- Users -->
<li class="">
<a class="nav-item flex items-center gap-md px-md py-sm text-on-primary/70 hover:text-on-primary hover:bg-primary-container/50 transition-colors rounded-lg transition-all duration-200 ease-in-out" href="#">
<span class="material-symbols-outlined">group</span>
<span class="nav-label whitespace-nowrap">Users</span>
</a>
</li>
<!-- Assets -->
<li class="">
<a class="nav-item flex items-center gap-md px-md py-sm text-on-primary/70 hover:text-on-primary hover:bg-primary-container/50 transition-colors rounded-lg transition-all duration-200 ease-in-out" href="#">
<span class="material-symbols-outlined">devices</span>
<span class="nav-label whitespace-nowrap">Assets</span>
</a>
</li>
<!-- Tickets -->
<li class="">
<a class="nav-item flex items-center gap-md px-md py-sm text-on-primary/70 hover:text-on-primary hover:bg-primary-container/50 transition-colors rounded-lg transition-all duration-200 ease-in-out" href="#">
<span class="material-symbols-outlined">confirmation_number</span>
<span class="nav-label whitespace-nowrap">Tickets</span>
</a>
</li>
<!-- Projects -->
<li class="">
<a class="nav-item flex items-center gap-md px-md py-sm text-on-primary/70 hover:text-on-primary hover:bg-primary-container/50 transition-colors rounded-lg transition-all duration-200 ease-in-out" href="#">
<span class="material-symbols-outlined">list_alt</span>
<span class="nav-label whitespace-nowrap">Projects</span>
</a>
</li>
<!-- Reports -->
<li class="">
<a class="nav-item flex items-center gap-md px-md py-sm text-on-primary/70 hover:text-on-primary hover:bg-primary-container/50 transition-colors rounded-lg transition-all duration-200 ease-in-out" href="#">
<span class="material-symbols-outlined">bar_chart</span>
<span class="nav-label whitespace-nowrap">Reports</span>
</a>
</li>
</ul>
<ul class="flex flex-col gap-xs px-sm mt-auto">
<!-- Settings -->
<li class="">
<a class="nav-item flex items-center gap-md px-md py-sm text-on-primary/70 hover:text-on-primary hover:bg-primary-container/50 transition-colors rounded-lg transition-all duration-200 ease-in-out" href="#">
<span class="material-symbols-outlined">settings</span>
<span class="nav-label whitespace-nowrap">Settings</span>
</a>
</li>
</ul>
</nav>
<!-- Main Content Area -->
<div class="flex-1 flex flex-col relative min-h-screen w-full transition-all duration-300 md:ml-64" id="main-content">
<!-- TopAppBar -->
<header class="bg-surface text-primary font-headline-md text-headline-md fixed top-0 right-0 left-0 h-20 border-b border-outline-variant flex items-center px-lg sm:px-xl z-10" id="header">
<div class="flex items-center w-full max-w-[1600px] mx-auto justify-between gap-xl">
<!-- Left: Title & Toggle -->
<div class="flex items-center gap-md shrink-0">
<button class="text-primary p-xs hover:bg-surface-container-high rounded-full transition-colors flex items-center justify-center md:flex hidden" id="sidebar-toggle">
<span class="material-symbols-outlined transition-transform duration-300" id="toggle-icon">menu_open</span>
</button>
<button class="md:hidden text-primary p-xs hover:bg-surface-container-high rounded-full transition-colors">
<span class="material-symbols-outlined">menu</span>
</button>
<h2 class="font-headline-lg text-headline-lg font-semibold text-primary truncate hidden sm:block">Dashboard</h2>
</div>
<!-- Middle: Search Bar -->
<div class="flex-1 max-w-2xl mx-auto hidden md:block">
<div class="relative flex items-center w-full h-12 rounded-lg bg-surface-container-low border border-outline-variant overflow-hidden focus-within:border-secondary focus-within:ring-2 focus-within:ring-secondary/30 transition-all shadow-sm">
<span class="material-symbols-outlined text-outline ml-md mr-sm text-[22px]">search</span>
<input class="w-full h-full bg-transparent border-none focus:ring-0 text-body-lg text-on-surface placeholder-outline font-body-md px-0 py-0" placeholder="Search resources, users, or tickets..." type="text"/>
</div>
</div>
<!-- Right: Actions -->
<div class="flex items-center gap-md shrink-0">
<button aria-label="Notifications" class="p-sm text-on-surface-variant hover:bg-surface-container-high rounded-full transition-colors relative">
<span class="material-symbols-outlined text-[24px]">notifications</span>
<span class="absolute top-2 right-2 w-2.5 h-2.5 bg-error rounded-full border-2 border-surface"></span>
</button>
<div class="h-8 w-px bg-outline-variant mx-xs hidden sm:block"></div>
<button class="w-10 h-10 rounded-full overflow-hidden border-2 border-outline-variant hover:border-primary transition-colors flex shrink-0">
<img alt="User Profile" class="w-full h-full object-cover" data-alt="A professional headshot of a corporate IT user. The person is warmly lit, wearing modern business casual attire against a clean, out-of-focus office background. The overall tone is bright, approachable, and highly professional, fitting for a premium enterprise software interface." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDrdYqYiKkHnYzpdJl_hwfECgA46CgBWcnG9-IQxWuABZ0CR1aaJRL2S8dUWO0hIaiebrc_hAF0cp0CGyggwq8FZAl7YPnH_ZbrMSUn5ouHAKpwzeu6wvh21RMENME179THJ-hJJrfbHJTJPs1187V1BPM8WAIe7kCkCLH6R5v2l9D0s-RFuan4b2BZ5ug7HDRS-euE42fxI6N6G-mAt5B7HKJpep-kTHnUD_GQrjP8rFrf80KQJJ02iFRPJ0FiRs0KB9B_I1Vg7gx3"/>
</button>
</div>
</div>
</header>
<!-- Scrollable Content -->
<main class="flex-1 overflow-y-auto pb-10 px-6 sm:px-8 md:px-10 pt-24">
<div class="max-w-[1600px] mx-auto w-full flex flex-col gap-10">
<!-- Row 1: KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
<!-- KPI 1 -->
<div class="bg-surface rounded-2xl p-4 sm:p-6 border border-outline-variant card-shadow flex flex-col gap-4">
<div class="flex justify-between items-start">
<p class="font-label-md text-[11px] sm:text-[13px] text-on-surface-variant uppercase tracking-wider font-semibold">Total Users</p>
<span class="material-symbols-outlined text-secondary bg-secondary-container/30 p-2 rounded-xl text-[20px] sm:text-[24px]">group</span>
</div>
<h3 class="font-headline-xl text-3xl sm:text-4xl font-bold text-on-surface mt-2">2,481</h3>
<p class="font-label-md text-[11px] sm:text-[13px] text-primary flex items-center gap-1 mt-auto font-medium">
<span class="material-symbols-outlined text-[14px] sm:text-[16px]">arrow_upward</span>
        +12% from last month
    </p>
</div>
<!-- KPI 2 -->
<div class="bg-surface rounded-2xl p-4 sm:p-6 border border-outline-variant card-shadow flex flex-col gap-4">
<div class="flex justify-between items-start">
<p class="font-label-md text-[11px] sm:text-[13px] text-on-surface-variant uppercase tracking-wider font-semibold">Active Devices</p>
<span class="material-symbols-outlined text-secondary bg-secondary-container/30 p-2 rounded-xl text-[20px] sm:text-[24px]">devices</span>
</div>
<h3 class="font-headline-xl text-3xl sm:text-4xl font-bold text-on-surface mt-2">1,945</h3>
<p class="font-label-md text-[11px] sm:text-[13px] text-primary flex items-center gap-1 mt-auto font-medium">
<span class="material-symbols-outlined text-[14px] sm:text-[16px]">arrow_upward</span>
        +5% from last month
    </p>
</div>
<!-- KPI 3 -->
<div class="bg-surface rounded-2xl p-4 sm:p-6 border border-outline-variant card-shadow flex flex-col gap-4">
<div class="flex justify-between items-start">
<p class="font-label-md text-[11px] sm:text-[13px] text-on-surface-variant uppercase tracking-wider font-semibold">Open Tickets</p>
<span class="material-symbols-outlined text-error bg-error-container/30 p-2 rounded-xl text-[20px] sm:text-[24px]">confirmation_number</span>
</div>
<h3 class="font-headline-xl text-3xl sm:text-4xl font-bold text-on-surface mt-2">42</h3>
<p class="font-label-md text-[11px] sm:text-[13px] text-error flex items-center gap-1 mt-auto font-medium">
<span class="material-symbols-outlined text-[14px] sm:text-[16px]">arrow_upward</span>
        +8 new today
    </p>
</div>
<!-- KPI 4 -->
<div class="bg-surface rounded-2xl p-4 sm:p-6 border border-outline-variant card-shadow flex flex-col gap-4">
<div class="flex justify-between items-start">
<p class="font-label-md text-[11px] sm:text-[13px] text-on-surface-variant uppercase tracking-wider font-semibold">System Uptime</p>
<span class="material-symbols-outlined text-primary bg-primary-container/10 p-2 rounded-xl text-[20px] sm:text-[24px]">dns</span>
</div>
<h3 class="font-headline-xl text-3xl sm:text-4xl font-bold text-on-surface mt-2">99.98%</h3>
<p class="font-label-md text-[11px] sm:text-[13px] text-outline flex items-center gap-1 mt-auto font-medium">
<span class="material-symbols-outlined text-[14px] sm:text-[16px]">check_circle</span>
        All systems operational
    </p>
</div></div>
<!-- Row 2: Charts (70/30 Split) -->
<div class="grid grid-cols-1 xl:grid-cols-12 gap-8 h-auto xl:h-[480px]">
<!-- Line Chart (Left 70%) -->
<div class="xl:col-span-8 bg-surface rounded-2xl border border-outline-variant card-shadow p-8 flex flex-col h-full">
<div class="flex justify-between items-center mb-6">
<h3 class="font-headline-md text-2xl font-semibold text-on-surface">System Activity</h3>
<button class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-colors">
<span class="material-symbols-outlined">more_vert</span>
</button>
</div>
<div class="flex-1 w-full relative bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden flex items-center justify-center min-h-[300px]">
<!-- Placeholder for actual chart -->
<div class="absolute inset-0 opacity-20" style="background-image: repeating-linear-gradient(0deg, transparent, transparent 39px, #c2c7cd 40px), repeating-linear-gradient(90deg, transparent, transparent 39px, #c2c7cd 40px);"></div>
<svg class="w-full h-full absolute inset-0 text-secondary" preserveaspectratio="none" viewbox="0 0 100 100">
<path d="M0,80 Q10,70 20,85 T40,60 T60,75 T80,40 T100,50 L100,100 L0,100 Z" fill="currentColor" fill-opacity="0.1"></path>
<path d="M0,80 Q10,70 20,85 T40,60 T60,75 T80,40 T100,50" fill="none" stroke="currentColor" stroke-width="2" vector-effect="non-scaling-stroke"></path>
</svg>
<span class="relative z-10 text-outline font-label-md text-[14px] bg-surface/80 px-4 py-2 rounded-lg backdrop-blur-sm">Chart Data Visualization</span>
</div>
</div>
<!-- Pie Chart (Right 30%) -->
<div class="xl:col-span-4 bg-surface rounded-2xl border border-outline-variant card-shadow p-8 flex flex-col h-full">
<div class="flex justify-between items-center mb-6">
<h3 class="font-headline-md text-2xl font-semibold text-on-surface">Ticket Status</h3>
<button class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-colors">
<span class="material-symbols-outlined">more_vert</span>
</button>
</div>
<div class="flex-1 w-full flex flex-col items-center justify-center gap-8">
<!-- Simple CSS Pie Chart Placeholder -->
<div class="w-48 h-48 rounded-full relative" style="background: conic-gradient(#1c415a 0% 45%, #a7cbe9 45% 75%, #e2e3db 75% 100%);">
<div class="absolute inset-5 bg-surface rounded-full flex items-center justify-center shadow-inner">
<span class="font-headline-lg text-3xl text-on-surface font-bold">142</span>
</div>
</div>
<div class="flex flex-col w-full gap-3 mt-4 font-body-md text-[15px]">
<div class="flex justify-between items-center"><div class="flex items-center gap-3"><span class="w-4 h-4 rounded-full bg-primary"></span><span class="text-on-surface font-medium">Open</span></div><span class="text-on-surface-variant font-semibold">45%</span></div>
<div class="flex justify-between items-center"><div class="flex items-center gap-3"><span class="w-4 h-4 rounded-full bg-inverse-primary"></span><span class="text-on-surface font-medium">In Progress</span></div><span class="text-on-surface-variant font-semibold">30%</span></div>
<div class="flex justify-between items-center"><div class="flex items-center gap-3"><span class="w-4 h-4 rounded-full bg-surface-variant border border-outline-variant"></span><span class="text-on-surface font-medium">Closed</span></div><span class="text-on-surface-variant font-semibold">25%</span></div>
</div>
</div>
</div>
</div>
<!-- Row 3: 60/40 Split -->
<div class="grid grid-cols-1 xl:grid-cols-12 gap-8">
<!-- Timeline (Left 60%) -->
<div class="xl:col-span-7 bg-surface rounded-2xl border border-outline-variant card-shadow p-8">
<div class="flex justify-between items-center mb-8">
<h3 class="font-headline-md text-2xl font-semibold text-on-surface">Recent Activity</h3>
<a class="font-label-md text-[14px] text-primary hover:underline font-medium" href="#">View All</a>
</div>
<div class="relative pl-4">
<!-- Timeline line -->
<div class="absolute left-[19px] top-3 bottom-3 w-0.5 bg-outline-variant"></div>
<!-- Timeline Items -->
<div class="flex flex-col gap-8">
<div class="relative pl-12">
<div class="absolute left-0 top-0 w-10 h-10 rounded-full bg-surface border-2 border-primary flex items-center justify-center z-10">
<span class="material-symbols-outlined text-[18px] text-primary">person_add</span>
</div>
<p class="font-body-md text-[15px] text-on-surface leading-relaxed"><strong>Sarah Jenkins</strong> was added to group <em>Engineering</em>.</p>
<span class="font-label-md text-[13px] text-outline mt-1 block">10 mins ago</span>
</div>
<div class="relative pl-12">
<div class="absolute left-0 top-0 w-10 h-10 rounded-full bg-surface border-2 border-secondary flex items-center justify-center z-10">
<span class="material-symbols-outlined text-[18px] text-secondary">devices</span>
</div>
<p class="font-body-md text-[15px] text-on-surface leading-relaxed">New Asset <strong>MBP-2023-04</strong> registered by System.</p>
<span class="font-label-md text-[13px] text-outline mt-1 block">1 hour ago</span>
</div>
<div class="relative pl-12">
<div class="absolute left-0 top-0 w-10 h-10 rounded-full bg-surface border-2 border-error flex items-center justify-center z-10">
<span class="material-symbols-outlined text-[18px] text-error">warning</span>
</div>
<p class="font-body-md text-[15px] text-on-surface leading-relaxed">High memory usage alert on server <strong>DB-Primary-01</strong>.</p>
<span class="font-label-md text-[13px] text-outline mt-1 block">2 hours ago</span>
</div>
<div class="relative pl-12">
<div class="absolute left-0 top-0 w-10 h-10 rounded-full bg-surface border-2 border-outline flex items-center justify-center z-10">
<span class="material-symbols-outlined text-[18px] text-outline">check_circle</span>
</div>
<p class="font-body-md text-[15px] text-on-surface leading-relaxed">Weekly backup completed successfully.</p>
<span class="font-label-md text-[13px] text-outline mt-1 block">5 hours ago</span>
</div>
</div>
</div>
</div>
<!-- Quick Actions (Right 40%) -->
<div class="xl:col-span-5 bg-surface rounded-2xl border border-outline-variant card-shadow p-8 flex flex-col">
<div class="mb-8">
<h3 class="font-headline-md text-2xl font-semibold text-on-surface">Quick Actions</h3>
<p class="font-body-md text-[15px] text-on-surface-variant mt-2">Frequently used management tasks.</p>
</div>
<div class="grid grid-cols-2 gap-4 flex-1">
<button class="flex flex-col items-center justify-center gap-4 p-6 rounded-xl border border-outline-variant bg-surface hover:bg-surface-container-high hover:border-primary transition-all group min-h-[140px]">
<div class="w-14 h-14 rounded-full bg-primary-container/10 flex items-center justify-center group-hover:bg-primary-container group-hover:text-on-primary transition-colors text-primary">
<span class="material-symbols-outlined text-[28px]">add_task</span>
</div>
<span class="font-label-md text-[15px] font-semibold text-on-surface text-center">Create Ticket</span>
</button>
<button class="flex flex-col items-center justify-center gap-4 p-6 rounded-xl border border-outline-variant bg-surface hover:bg-surface-container-high hover:border-primary transition-all group min-h-[140px]">
<div class="w-14 h-14 rounded-full bg-primary-container/10 flex items-center justify-center group-hover:bg-primary-container group-hover:text-on-primary transition-colors text-primary">
<span class="material-symbols-outlined text-[28px]">person_add</span>
</div>
<span class="font-label-md text-[15px] font-semibold text-on-surface text-center">Add User</span>
</button>
<button class="flex flex-col items-center justify-center gap-4 p-6 rounded-xl border border-outline-variant bg-surface hover:bg-surface-container-high hover:border-primary transition-all group min-h-[140px]">
<div class="w-14 h-14 rounded-full bg-primary-container/10 flex items-center justify-center group-hover:bg-primary-container group-hover:text-on-primary transition-colors text-primary">
<span class="material-symbols-outlined text-[28px]">devices_other</span>
</div>
<span class="font-label-md text-[15px] font-semibold text-on-surface text-center">Register Asset</span>
</button>
<button class="flex flex-col items-center justify-center gap-4 p-6 rounded-xl border border-outline-variant bg-surface hover:bg-surface-container-high hover:border-primary transition-all group min-h-[140px]">
<div class="w-14 h-14 rounded-full bg-primary-container/10 flex items-center justify-center group-hover:bg-primary-container group-hover:text-on-primary transition-colors text-primary">
<span class="material-symbols-outlined text-[28px]">summarize</span>
</div>
<span class="font-label-md text-[15px] font-semibold text-on-surface text-center">Generate Report</span>
</button>
</div>
</div>
</div>
<!-- Row 4: Data Table -->
</div>
</main>
</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const body = document.getElementById('app-body');
        const toggleBtn = document.getElementById('sidebar-toggle');
        
        toggleBtn.addEventListener('click', () => {
            if (body.classList.contains('sidebar-expanded')) {
                body.classList.remove('sidebar-expanded');
                body.classList.add('sidebar-collapsed');
            } else {
                body.classList.remove('sidebar-collapsed');
                body.classList.add('sidebar-expanded');
            }
        });
    });
</script>
</body></html>