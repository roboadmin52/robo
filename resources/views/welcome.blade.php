<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title>Robobotica - Premium Concierge Services UAE</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
      @import url('https://rsms.me/inter/inter.css');
      :root {
	--tblr-font-sans-serif: 'Inter var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
      }
      body {
	font-feature-settings: "cv03", "cv04", "cv11";
      }
      .hero-bg {
          background: linear-gradient(135deg, #1d273b 0%, #0054a6 100%);
          color: white;
          padding: 100px 0;
      }
    </style>
  </head>
  <body>
    <header class="navbar navbar-expand-md navbar-light d-print-none">
      <div class="container-xl">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <h1 class="navbar-brand navbar-brand-autodark d-none-auto pe-0 pe-md-3">
          <a href=".">
            <img src="https://preview.tabler.io/static/logo.svg" width="110" height="32" alt="Tabler" class="navbar-brand-image">
          </a>
        </h1>
        <div class="navbar-nav flex-row order-md-last">
          @if (Route::has('login'))
              @auth
                  <div class="nav-item">
                      <a href="{{ url('/dashboard') }}" class="btn btn-outline-primary">Dashboard</a>
                  </div>
              @else
                  <div class="nav-item me-2">
                      <a href="{{ route('login') }}" class="nav-link">Log in</a>
                  </div>
                  @if (Route::has('register'))
                      <div class="nav-item">
                          <a href="{{ route('register') }}" class="btn btn-primary">Sign up</a>
                      </div>
                  @endif
              @endauth
          @endif
        </div>
        <div class="collapse navbar-collapse" id="navbar-menu">
          <div class="d-flex flex-column flex-md-row flex-fill align-items-stretch align-items-md-center">
            <ul class="navbar-nav">
              <li class="nav-item">
                <a class="nav-link" href="#" >
                  <span class="nav-link-title">Services</span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#" >
                  <span class="nav-link-title">Pricing</span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#" >
                  <span class="nav-link-title">About Us</span>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </header>
    <div class="page-wrapper">
      <div class="hero-bg">
        <div class="container-xl">
          <div class="row align-items-center">
            <div class="col-lg-6">
              <h1 class="display-3 fw-bold mb-4">Your Lifestyle, Managed.</h1>
              <p class="lead mb-5">Experience the ultimate concierge service in the UAE. From home management to travel planning, Robobotica handles it all.</p>
              <div class="d-flex">
                <a href="{{ route('register') }}" class="btn btn-white btn-lg fw-bold me-3">Get Started</a>
                <a href="#" class="btn btn-outline-white btn-lg">View Services</a>
              </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
              <img src="https://preview.tabler.io/static/illustrations/undraw_working_remotely_jh40.svg" alt="Hero" class="img-fluid">
            </div>
          </div>
        </div>
      </div>

      <div class="page-body">
        <div class="container-xl">
          <div class="row row-cards text-center py-5">
            <div class="col-md-4">
              <div class="card card-stacked">
                <div class="card-body">
                    <div class="mb-3">
                        <span class="bg-blue-lt avatar avatar-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l-2 0l9 -9l9 9l-2 0" /><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" /><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" /></svg>
                        </span>
                    </div>
                    <h3>Home Management</h3>
                    <p class="text-muted">Housekeeping, laundry, and maintenance handled by professionals.</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card card-stacked">
                <div class="card-body">
                    <div class="mb-3">
                        <span class="bg-green-lt avatar avatar-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M5 17h-2v-6l2 -5h9l4 5v8h-2" /><path d="M5 11h14" /><path d="M9 17l6 0" /><path d="M13 6l1 4" /></svg>
                        </span>
                    </div>
                    <h3>Auto Care</h3>
                    <p class="text-muted">Premium car wash and maintenance services at your doorstep.</p>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="card card-stacked">
                <div class="card-body">
                    <div class="mb-3">
                        <span class="bg-red-lt avatar avatar-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 10l-4 4l6 6l4 -16l-18 7l4 2l2 6l3 -4" /></svg>
                        </span>
                    </div>
                    <h3>Travel & Leisure</h3>
                    <p class="text-muted">Seamless hotel bookings and event ticket management.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <footer class="footer footer-transparent d-print-none">
        <div class="container-xl">
          <div class="row text-center align-items-center flex-row-reverse">
            <div class="col-12 col-lg-auto mt-3 mt-lg-0">
              <ul class="list-inline list-inline-dots mb-0">
                <li class="list-inline-item">
                  Copyright &copy; {{ date('Y') }}
                  <a href="." class="link-secondary">Robobotica</a>.
                  All rights reserved.
                </li>
              </ul>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </body>
</html>
