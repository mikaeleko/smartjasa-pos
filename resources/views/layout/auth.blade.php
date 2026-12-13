<!doctype html>
<html lang="en">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<style>
  .whatsapp-float {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 999;
    cursor: pointer;
    transition: transform 0.3s ease;
  }

  .whatsapp-float:hover {
    transform: scale(1.1);
  }
</style>
<style>
  .over-text2 {
    font-size: 1.125rem; /* This equals Tailwind's text-lg */
  }
</style>
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
<head>
    <!-- Meta-Link -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="Content-Language" content="en">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />
    <meta name="description" content="">
    <meta name="mlapplication-tap-highlight" content="no">
    <!-- FaveIcon-Link -->
    <link rel="icon" type="image/png"
        href="{{ isset($general_settings->favicon->file) && $general_settings->favicon->file ? $general_settings->favicon->file : asset('/logo/small_logo.png') }}" />
    <!-- Title -->
    <title>
        {{ isset($general_settings->site_title) && $general_settings->site_title ? $general_settings->site_title : 'Ready POS' }}
        - @yield('title')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@100..900&display=swap" rel="stylesheet">
    <!-- Bootstrap-Min-Css-Link -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" type="text/css">
    <!--Bootstrap-Icon-Css-Link -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.css') }}">
    <!-- Font-Awesome--Min-Css-Link -->
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}">
    <!-- toastr css-->
    <link rel="stylesheet" href="{{ asset('assets/css/sweetalert2.min.css') }}" type="text/css">
    <!-- Dropzone CSS -->
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
    <link rel="stylesheet" href="{{ asset('login/assets/css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>

<body class="bg-gray-50 text-gray-800">
            <div>
          <!-- Navbar -->
  <nav class="bg-white shadow sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
              <a href="{{ Route::has('home') ? route('home') : '#' }}">
            <div class="logo-img text-center">
                <img src="{{ $general_settings->logo->file ?? asset('/logo/logo.png') }}" alt="">
            </div>
        </a>
      <div class="space-x-6 text-sm font-medium">
        <a href="#features" class="text-gray-700 hover:text-blue-600">Features</a>
        <a href="#how-it-works" class="text-gray-700 hover:text-blue-600">How It Works</a>
        <a href="#pricing" class="text-gray-700 hover:text-blue-600">Pricing</a>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <header class="bg-blue-600 text-white py-20 text-center px-4">
    <h1 class="text-4xl font-bold mb-4">SmartJasa - Modern POS for Retail & SMEs | Inventory, Sales Reports, Multi-Store</h1>
    <p class="text-lg max-w-2xl mx-auto mb-6">The simple, cloud-based POS system made for small shops & restaurants. Free to start. PayPal-ready.</p>
    <a href="#pricing" class="bg-white text-blue-600 font-semibold px-6 py-3 rounded-lg hover:bg-gray-100 transition">Start Free – No Credit Card Required</a>
  </header>

      <!--<h2>Login to SmartJasa</h2>-->
    <section class="login-section">
              <div>
        <img src="Heropic.png" alt="Product Preview" class="rounded-xl shadow-lg mx-auto">
              </div>
        <div class="loginCard">
            @yield('content')
        </div>
    </section>
        <a href="https://wa.me/6281317891641" class="whatsapp-float" target="_blank">
            <img src="https://img.icons8.com/color/48/000000/whatsapp--v1.png" alt="Chat on WhatsApp">
        </a>
  </section>
     
  <!-- Features Section -->
  <section id="features" class="py-16 px-6 max-w-6xl mx-auto">
    <h2 class="text-3xl font-bold text-center mb-10">Why Choose Smartjasa POS?</h2>
    <div class="grid md:grid-cols-3 gap-8">
      <div class="bg-white p-6 rounded-lg shadow-md text-center">
        <h3 class="text-xl font-semibold mb-2">🧾 Track Sales & Inventory</h3>
        <p>See what’s selling and manage your stock easily.</p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow-md text-center">
        <h3 class="text-xl font-semibold mb-2">📊 Real-Time Reports</h3>
        <p>Daily, monthly, and yearly reports — no spreadsheets needed.</p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow-md text-center">
        <h3 class="text-xl font-semibold mb-2">🌎 Access Anywhere</h3>
        <p>Your POS, available on any device with internet.</p>
      </div>
    </div>
  </section>
  
    <!-- How It Works Section -->
  <section id="how-it-works" class="py-16 bg-white px-6 max-w-6xl mx-auto">
    <h2 class="text-3xl font-bold text-center mb-10">How It Works</h2>
    <div class="grid md:grid-cols-3 gap-6 text-center">
      <div class="bg-gray-100 p-6 rounded-lg"><p><strong>1.</strong> Create your free account</p></div>
      <div class="bg-gray-100 p-6 rounded-lg"><p><strong>2.</strong> Add your products</p></div>
      <div class="bg-gray-100 p-6 rounded-lg"><p><strong>3.</strong> Start selling and track everything</p></div>
    </div>
  </section>

  <!-- Pricing Plans Section -->
  <section id="pricing" class="py-16 bg-gray-50 px-6 max-w-6xl mx-auto">
    <h2 class="text-3xl font-bold text-center mb-10">Pricing Plans</h2>
    <div class="grid md:grid-cols-3 gap-8">
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold text-blue-600 mb-4">🔹 Trial — FREE/week</h3>
        <p>The Trial plan gives new users a chance to explore all ReadyPOS features for a month at 7 days. You can set up 1 outlet and manage up to 5 products during the trial period. It’s a great way to test how ReadyPOS fits your business before choosing a paid plan. No credit card required.</p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold text-blue-600 mb-4">🔸 Basic — $4.99/month</h3>
        <p>Perfect for small or individual shop owners, the Basic plan supports 3 outlets and up to 50 products. You get full access to all POS features, making it a great starting point for managing sales, inventory, and customers efficiently. Email support is available to assist you whenever needed.</p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold text-blue-600 mb-4">⭐ Standard - $49.99/year</h3>
        <p>Designed for small to medium-sized businesses, the Standard plan allows you to manage up to three outlets and 500 products. With complete access to sales reporting, stock tracking, and all POS tools, this plan is ideal for shops that are expanding and need more flexibility. Priority email support is included to help you grow smoothly.</p>
      </div>
    </div>
    <div class="text-center mt-10">
      <a href="https://smartjasa.com/signup/" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">Start Free Now</a>
  
          <!-- Awesome Features -->
  <section class="py-16 bg-gray-100 px-6 max-w-6xl mx-auto text-center">
    <h2 class="text-3xl font-bold mb-4">Awesome Features</h2>
    <p class="mb-8">Packed with tons of useful hidden features. Some are listed below.</p>
    <img src="smartjasapos_awesome_features.png" alt="Awesome Features" class="rounded-xl shadow mx-auto">
  </section>

  <!-- Inner Modules -->
  <section class="py-16 bg-white px-6 max-w-6xl mx-auto text-center">
    <h2 class="text-3xl font-bold mb-4">Some Inner Modules</h2>
    <p class="mb-8">Smartjasa includes advanced modules to boost your efficiency.</p>
    <img src="smartjasapos_inner_modules.png" alt="Inner Modules" class="rounded-xl shadow mx-auto">
  </section>
    <!-- Footer -->
  <footer class="bg-gray-200 py-6 text-center text-sm text-gray-600">
    © 2025 Smartjasa POS. All rights reserved.
  </footer>
    </div>
    <div class="w-100 d-flex flex-column gap-1" style="z-index: 99; position: fixed; top: 0;">
        @if ($seederRun)
            <div class="alert alert-danger alert-dismissible fade show mb-0 w-100 text-center rounded-0 text-black"
                role="alert" style="padding: 10px">
                <strong><i class="fa fa-exclamation-circle" data-toggle="tooltip" data-placement="bottom"
                        title='If you do not run this seeder, you will not be able to use the system.'></i>
                    Seeder dose not run.</strong> Please run <code class="text-danger">php artisan migrate:fresh
                    --seed</code> or <a href="{{ route('seeder.run.index') }}" class="btn btn-sm common-btn"> Click
                    here</a>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"
                    id="closeAlert"></button>
            </div>
        @endif
        @if ($storageLink)
            <div class="alert alert-danger alert-dismissible fade show mb-0 w-100 text-center rounded-0 text-black"
                role="alert" style="padding: 10px">
                <strong><i class="fa fa-exclamation-circle" data-toggle="tooltip" data-placement="bottom"
                        title='If you can not install storage link, then image not found.'></i>
                    Storage link dose not exist or image not found then</strong> please run <code
                    class="text-danger">php artisan
                    storage:link</code> or <a href="{{ route('storage.install.index') }}" class="btn btn-sm common-btn">
                    Click here</a>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"
                    id="closeAlert"></button>
            </div>
        @endif
    </div>
    <!--End-Login-Section -->
    <!-- Jquery-link -->
    <script src="{{ asset('assets/scripts/jquery-3.6.3.min.js') }}"></script>
    <script src="{{ asset('assets/scripts/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('assets/scripts/sweetalert_modify.js') }}"></script>
    <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
    <!-- Bootstrap-Min-Bundil-Link -->
    <script src="{{ asset('assets/scripts/bootstrap.bundle.min.js') }}"></script>
    @if (session('success'))
        <script>
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        </script>
    @endif
    @if (session('error'))
        <script>
            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}"
            })
        </script>
    @endif

    @stack('scripts')
</body>

</html>
