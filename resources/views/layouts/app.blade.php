<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>@yield('title', 'Dashboard') - Aplikasi Listrik</title>

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS (Bootstrap & Icons) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  
  <!-- === EMBEDDED TEMPLATE MAIN CSS === -->
  <style>
    /*--------------------------------------------------------------
    # General
    --------------------------------------------------------------*/
    :root { scroll-behavior: smooth; }
    body { font-family: "Open Sans", sans-serif; background: #f6f9ff; color: #444444; }
    a { color: #4154f1; text-decoration: none; }
    a:hover { color: #717ff5; text-decoration: none; }
    h1, h2, h3, h4, h5, h6 { font-family: "Nunito", sans-serif; }

    /*--------------------------------------------------------------
    # Main Content
    --------------------------------------------------------------*/
    #main { margin-top: 60px; padding: 20px 30px; transition: all 0.3s; }
    @media (max-width: 1199px) { #main { padding: 20px; } }

    /*--------------------------------------------------------------
    # Header
    --------------------------------------------------------------*/
    .logo { line-height: 1; }
    @media (min-width: 1200px) { .logo { width: 280px; } }
    .logo span { font-size: 26px; font-weight: 700; color: #012970; font-family: "Nunito", sans-serif; }
    .header { transition: all 0.5s; z-index: 997; height: 60px; box-shadow: 0px 2px 20px rgba(1, 41, 112, 0.1); background-color: #fff; padding-left: 20px; }
    .header .toggle-sidebar-btn { font-size: 32px; padding-left: 10px; cursor: pointer; color: #012970; }
    .header-nav .nav-profile { color: #012970; }
    .header-nav .nav-profile img { max-height: 36px; }
    .header-nav .nav-profile span { font-size: 14px; font-weight: 600; }
    .header-nav .dropdown-menu { border-radius: 4px; padding: 10px 0; animation: 0.3s ease-in-out; box-shadow: 0px 0px 30px rgba(1, 41, 112, 0.1); }
    .header-nav .dropdown-header h6 { font-size: 18px; margin-bottom: 0; font-weight: 600; color: #012970; }
    .header-nav .dropdown-item { font-size: 14px; padding: 10px 15px; transition: 0.3s; }
    .header-nav .dropdown-item i { margin-right: 10px; font-size: 18px; line-height: 0; }
    .header-nav .dropdown-item:hover { background-color: #f6f9ff; }

    /*--------------------------------------------------------------
    # Sidebar
    --------------------------------------------------------------*/
    .sidebar { position: fixed; top: 60px; left: 0; bottom: 0; width: 300px; z-index: 996; transition: all 0.3s; padding: 20px; overflow-y: auto; scrollbar-width: thin; scrollbar-color: #aab7cf transparent; box-shadow: 0px 0px 20px rgba(1, 41, 112, 0.1); background-color: #fff; }
    @media (max-width: 1199px) { .sidebar { left: -300px; } }
    .sidebar-nav { padding: 0; margin: 0; list-style: none; }
    .sidebar-nav li { padding: 0; margin: 0; list-style: none; }
    .sidebar-nav .nav-item { margin-bottom: 5px; }
    .sidebar-nav .nav-heading { font-size: 11px; text-transform: uppercase; color: #899bbd; font-weight: 600; margin: 10px 0 5px 15px; }
    .sidebar-nav .nav-link { display: flex; align-items: center; font-size: 15px; font-weight: 600; color: #4154f1; transition: 0.3; background: #f6f9ff; padding: 10px 15px; border-radius: 4px; }
    .sidebar-nav .nav-link i { font-size: 16px; margin-right: 10px; color: #4154f1; }
    .sidebar-nav .nav-link.collapsed { color: #012970; background: #fff; }
    .sidebar-nav .nav-link.collapsed i { color: #899bbd; }
    .sidebar-nav .nav-link:hover { color: #4154f1; background: #f6f9ff; }
    .sidebar-nav .nav-link:hover i { color: #4154f1; }
    .sidebar-nav .nav-link:not(.collapsed) { color: #4154f1; background: #f6f9ff; }
    
    /* Responsive Layout */
    @media (min-width: 1200px) {
      #main, #footer { margin-left: 300px; }
      body.toggle-sidebar #main, body.toggle-sidebar #footer { margin-left: 0; }
      body.toggle-sidebar .sidebar { left: -300px; }
    }
    @media (max-width: 1199px) {
      body.toggle-sidebar .sidebar { left: 0; }
    }

    /*--------------------------------------------------------------
    # Page Title & Cards & Footer
    --------------------------------------------------------------*/
    .pagetitle { margin-bottom: 10px; }
    .pagetitle h1 { font-size: 24px; margin-bottom: 0; font-weight: 600; color: #012970; }
    .card { margin-bottom: 30px; border: none; border-radius: 5px; box-shadow: 0px 0 30px rgba(1, 41, 112, 0.1); }
    .card-title { padding: 20px 0 15px 0; font-size: 18px; font-weight: 500; color: #012970; }
    .card-body { padding: 0 20px 20px 20px; }
    .info-card h6 { font-size: 28px; color: #012970; font-weight: 700; margin: 0; padding: 0; }
    .info-card .card-icon { font-size: 32px; line-height: 0; width: 64px; height: 64px; flex-shrink: 0; flex-grow: 0; }
    .sales-card .card-icon { color: #4154f1; background: #f6f6fe; }
    .revenue-card .card-icon { color: #2eca6a; background: #e0f8e9; }
    .customers-card .card-icon { color: #ff771d; background: #ffecdf; }
    .footer { padding: 20px 0; font-size: 14px; transition: all 0.3s; border-top: 1px solid #cddfff; }
    .footer .copyright, .footer .credits { text-align: center; color: #012970; }
  </style>
</head>

<body>
  @include('layouts.partials.header')
  @include('layouts.partials.sidebar')

  <main id="main" class="main">
    @yield('content')
  </main>

  @include('layouts.partials.footer')

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  
  {{-- SCRIPT PENTING UNTUK SIDEBAR --}}
  <script>
    (function() {
      "use strict";
      const select = (el, all = false) => {
        el = el.trim()
        if (all) {
          return [...document.querySelectorAll(el)]
        } else {
          return document.querySelector(el)
        }
      }
      const on = (type, el, listener, all = false) => {
        let selectEl = select(el, all)
        if (selectEl) {
          if (all) {
            selectEl.forEach(e => e.addEventListener(type, listener))
          } else {
            selectEl.addEventListener(type, listener)
          }
        }
      }
      if (select('.toggle-sidebar-btn')) {
        on('click', '.toggle-sidebar-btn', function(e) {
          select('body').classList.toggle('toggle-sidebar')
        })
      }
    })();
  </script>
</body>
</html>
