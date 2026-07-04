<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nhat CRM | Premium command center</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
  
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <!-- Tailwind CSS & Vite App Assets -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  
  <!-- Datatables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
  
  <!-- Custom styles -->
  <style>
    /* Styling overrides for datatables to blend with enterprise light style */
    .dataTables_wrapper {
      color: #475569 !important;
    }
    table.dataTable {
      border-collapse: separate !important;
      border-spacing: 0 8px !important;
      border: none !important;
    }
    table.dataTable tbody tr {
      background: #ffffff !important;
      border-radius: 8px !important;
    }
    table.dataTable tbody tr:hover {
      background: #f8fafc !important;
    }
    table.dataTable tbody td {
      border: none !important;
      padding: 14px 16px !important;
      color: #0f172a !important;
    }
    table.dataTable thead th {
      border: none !important;
      color: #475569 !important;
      text-transform: uppercase;
      font-size: 0.75rem !important;
      letter-spacing: 0.05em !important;
      padding: 12px 16px !important;
    }
    .dataTables_paginate .paginate_button {
      color: #475569 !important;
      border: 1px solid #e2e8f0 !important;
      background: #ffffff !important;
      border-radius: 6px !important;
    }
    .dataTables_paginate .paginate_button.current, .dataTables_paginate .paginate_button.current:hover {
      color: #ffffff !important;
      background: #0f172a !important;
      border-color: #0f172a !important;
    }
    .dataTables_filter input {
      background: #ffffff !important;
      border: 1px solid #cbd5e1 !important;
      color: #0f172a !important;
      border-radius: 6px !important;
      padding: 4px 10px !important;
    }
    .dataTables_length select {
      background: #ffffff !important;
      border: 1px solid #cbd5e1 !important;
      color: #0f172a !important;
      border-radius: 6px !important;
    }
  </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper min-h-screen flex flex-col bg-slate-50">

  <!-- Top Navbar -->
  <nav class="sticky top-0 z-40 w-full flex items-center justify-between px-6 py-3 border-b border-slate-200 bg-white/95 backdrop-blur-md">
    <!-- Left actions -->
    <div class="flex items-center gap-4">
      <button id="sidebar-toggle" class="text-slate-500 hover:text-slate-900 transition-colors">
        <i class="fas fa-bars text-lg"></i>
      </button>
      <span class="font-semibold text-slate-900 tracking-wide text-lg font-heading">NHAT CRM</span>
    </div>

    <!-- Right items -->
    <div class="flex items-center gap-6">
      <!-- Search bar -->
      <div class="relative hidden sm:block">
        <input type="text" placeholder="Tìm kiếm nhanh..." class="w-64 bg-slate-100 border border-slate-200 rounded-full px-4 py-1.5 text-xs text-slate-800 placeholder-slate-400 focus:border-slate-800 focus:outline-none transition-all">
        <i class="fas fa-search absolute right-3.5 top-2.5 text-slate-400 text-xs"></i>
      </div>

      <!-- Notifications -->
      <div class="relative">
        <button class="text-slate-500 hover:text-slate-900 transition-colors relative">
          <i class="far fa-bell text-lg"></i>
          <span class="absolute -top-1.5 -right-1.5 bg-red-500 text-[9px] text-white font-bold px-1 rounded-full">4</span>
        </button>
      </div>

      <!-- User avatar dropdown -->
      <div class="flex items-center gap-3">
        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80" alt="Avatar" class="w-8 h-8 rounded-full border border-slate-200">
        <div class="hidden md:block text-left">
          <p class="text-xs font-semibold text-slate-800">{{ auth()->check() ? auth()->user()->name : 'Guest' }}</p>
          <p class="text-[10px] text-slate-500">{{ auth()->check() && auth()->user()->typeAccount ? auth()->user()->typeAccount->name : 'Staff' }}</p>
        </div>
      </div>
    </div>
  </nav>
