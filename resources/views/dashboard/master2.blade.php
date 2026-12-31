<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="../assets/" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>@yield('admin_title')</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('uploads/c2.png') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />


    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{ asset('newdash/assets/vendor/fonts/boxicons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('newdash/assets/vendor/css/core.css') }}"
        class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('newdash/assets/vendor/css/theme-default.css') }}"
        class="template-customizer-theme-css" />

    {{-- //js pdf + js img --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>


    <link rel="stylesheet" href="{{ asset('newdash/assets/css/demo.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('newdash/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('newdash/assets/vendor/libs/apex-charts/apex-charts.css') }}" />
    <!-- Helpers -->
    <script src="{{ asset('newdash/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('newdash/assets/js/config.js') }}"></script>

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


    {{-- mask the field --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    <script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>





    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <style>
        .menu-item.active.badge {
            border: 2px solid rgb(255, 255, 255);
        }
    </style>

</head>

<body>


    <style>
        .loader-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .loader {
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid #2b2b2b;
            ;
            border-radius: 50%;
            width: 170px;
            height: 170px;
            animation: spin 1s linear infinite;
        }

        .loader-wrapper img {
            position: absolute;
            z-index: 1;
            height: 140px;
            width: auto;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Hide loader after animation ends */
        .loader-wrapper.hidden {
            display: none;
        }
    </style>

    <div class="loader-wrapper" id="loader">
        <img src="{{ asset('uploads/c2.png') }}" alt="Loader Image">
        <div class="loader"></div>
    </div>


    <script>
        // Wait for the window to load fully
        window.addEventListener("load", () => {
            setTimeout(() => {
                const loader = document.getElementById("loader");
                if (loader) {
                    loader.classList.add("hidden");
                }
            }, 600); // Display loader for at least 2 seconds
        });
    </script>





    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->

            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="{{ url('/admin') }}" target="_BLANK" class="app-brand-link">

                        <img src="{{ asset('uploads/c2.png') }}" height="35px" width="35px" alt="">
                        <span class="fw-bolder ms-2 text-dark">Aftab Mobiles</span>
                    </a>

                    <a href="javascript:void(0);"
                        class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
                        <i class="bx bx-chevron-left bx-sm align-middle"></i>
                    </a>
                </div>

                <div class="menu-inner-shadow"></div>

                <ul class="menu-inner py-1">
                    <!-- Dashboard -->
                    <li class="menu-item {{ Request::is('admin') ? 'active' : '' }}">
                        <a href="{{ url('/admin') }}"
                            class="menu-link {{ !Request::is('admin') ? 'text-dark' : '' }}">
                            <i class="menu-icon tf-icons bx bx-home-circle"></i>
                            <div data-i18n="Analytics">Dashboard</div>
                        </a>
                    </li>


                    <li class="menu-header small text-uppercase text-dark fw-bold">
                        <span class="menu-header-text">Stocks</span>
                    </li>

                    <li class="menu-item {{ Request::is('admin/stocks*') ? 'active open' : '' }}">
                        <a href="javascript:void(0);"
                            class="menu-link menu-toggle {{ !Request::is('admin/stocks*') ? 'text-dark' : '' }}">
                            <i class="menu-icon tf-icons bx bx-cube-alt"></i>
                            <div>Stocks</div>
                        </a>

                        <ul class="menu-sub">

                            <!-- Apple Phones -->
                            <li
                                class="menu-item {{ Request::is('admin/stocks/apple*', 'admin/stocks/*/apple*') ? 'active' : '' }}">
                                <a href="{{ url('admin/stocks/apple') }}"
                                    class="menu-link {{ !Request::is('admin/stocks/apple*', 'admin/stocks/*/apple*') ? 'text-dark' : '' }}">
                                    <div>Apple Phones</div>
                                </a>
                            </li>

                            <!-- Other Phones -->
                            <li
                                class="menu-item {{ Request::is('admin/stocks/others*', 'admin/stocks/*/others*') ? 'active' : '' }}">
                                <a href="{{ url('admin/stocks/others') }}"
                                    class="menu-link {{ !Request::is('admin/stocks/others*', 'admin/stocks/*/others*') ? 'text-dark' : '' }}">
                                    <div>Other Phones</div>
                                </a>
                            </li>

                        </ul>
                    </li>






                    <li class="menu-header small text-uppercase text-dark fw-bold">
                        <span class="menu-header-text">List Invoices</span>
                    </li>

                    <li class="menu-item {{ Request::is('admin/invoices/*') ? 'active open' : '' }}">
                        <a href="javascript:void(0);"
                            class="menu-link menu-toggle {{ !Request::is('admin/invoices/*') ? 'text-dark' : '' }}">
                            <i class="menu-icon tf-icons bx bx-receipt"></i>
                            <div data-i18n="Misc">List Invoices</div>
                        </a>

                        <ul class="menu-sub">
                            <li class="menu-item {{ Request::is('admin/invoices/apple') ? 'active' : '' }}">
                                <a href="{{ url('admin/invoices/apple') }}"
                                    class="menu-link {{ !Request::is('admin/invoices/apple') ? 'text-dark' : '' }}">
                                    <div data-i18n="Error">Apple Phones</div>
                                </a>
                            </li>

                            <li class="menu-item {{ Request::is('admin/invoices/others') ? 'active' : '' }}">
                                <a href="{{ url('admin/invoices/others') }}"
                                    class="menu-link {{ !Request::is('admin/invoices/others') ? 'text-dark' : '' }}">
                                    <div data-i18n="Under Maintenance">Other Phones</div>
                                </a>
                            </li>
                        </ul>
                    </li>







                    <!-- Accounts -->
                    <li
                        class="menu-header small text-uppercase fw-bold {{ Request::is('admin/accounts*') ? '' : 'text-dark' }}">
                        <span class="menu-header-text">Accounts | Cash</span>
                    </li>
                    <li
                        class="menu-item {{ Request::is('admin/accounts') || Request::is('admin/accounts/create') ? 'active' : '' }}">
                        <a href="{{ url('admin/accounts') }}"
                            class="menu-link {{ Request::is('admin/accounts*') ? '' : 'text-dark' }} d-flex align-items-center">
                            <i class="menu-icon tf-icons bx bx-user"></i>
                            <div data-i18n="Support" class="flex-grow-1">Accounts</div>
                            @php $totalAccounts = DB::table('accounts')->count(); @endphp
                            <span
                                class="badge badge-center rounded-pill bg-primary w-px-20 h-px-20 ms-auto">{{ $totalAccounts }}</span>
                        </a>
                    </li>
                    <li
                        class="menu-item {{ Request::is('admin/cash-received') || Request::is('admin/cash-received/create') ? 'active' : '' }}">
                        <a href="{{ url('admin/cash-received') }}"
                            class="menu-link {{ Request::is('admin/cash-received*') ? '' : 'text-dark' }} d-flex align-items-center">
                            <i class="menu-icon tf-icons bx bx-money"></i>
                            <div data-i18n="Support">Received Amounts</div>
                        </a>
                    </li>


                    <!-- Dealers -->
                    <li class="menu-header small text-uppercase text-dark fw-bold"><span
                            class="menu-header-text">Dealers</span></li>
                    <li
                        class="menu-item {{ Request::is('admin/dealers') || Request::is('admin/dealers/create') ? 'active' : '' }}">
                        <a href="{{ url('admin/dealers') }}"
                            class="menu-link {{ !(Request::is('admin/dealers') || Request::is('admin/dealers/create')) ? 'text-dark' : '' }}">
                            <i class="menu-icon tf-icons bx bx-group"></i>
                            <div data-i18n="Support">Dealers</div>
                        </a>
                    </li>


                    <!-- Device Info -->
                    <li class="menu-header small text-uppercase text-dark fw-bold"><span
                            class="menu-header-text">Device
                            Info</span></li>
                    <li class="menu-item {{ Request::is('admin/check-model') ? 'active' : '' }}">
                        <a href="{{ url('admin/check-model') }}"
                            class="menu-link {{ !Request::is('admin/check-model') ? 'text-dark' : '' }}">
                            <i class="menu-icon tf-icons bx bx-info-circle"></i>
                            <div data-i18n="Support">Check Device Info</div>

                        </a>
                    </li>



















                    <!-- Months -->
                    <li class="menu-header small text-uppercase text-dark fw-bold"><span
                            class="menu-header-text">Months |
                            Expenses | Stats</span></li>
                    <li
                        class="menu-item {{ Request::is('admin/close-month') || Request::is('admin/close-month/create') ? 'active' : '' }}">
                        <a href="{{ url('admin/close-month') }}"
                            class="menu-link {{ !(Request::is('admin/close-month') || Request::is('admin/close-month/create')) ? 'text-dark' : '' }}">
                            <i class="menu-icon tf-icons bx bx-calendar-check"></i>
                            <div data-i18n="Support" class="small">Start Month / Expenses</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admin/profit-stats') ? 'active' : '' }}">
                        <a href="{{ url('admin/profit-stats') }}"
                            class="menu-link {{ !Request::is('admin/profit-stats') ? 'text-dark' : '' }}">
                            <i class="menu-icon tf-icons bx bx-line-chart"></i>
                            <div data-i18n="Support">Profit / Stats</div>
                        </a>
                    </li>














                    <li class="menu-header small text-uppercase text-dark fw-bold"><span
                            class="menu-header-text">Actions</span></li>
                    <div class="px-3">
                        <a href="{{ route('export.database') }}" class="btn btn-primary w-100">
                            Export Back Up
                        </a>
                        <a href="{{ route('send.database.backup') }}" class="btn btn-primary w-100 mt-2">
                            Send Backup To Mail
                        </a>


                        <a href="{{ url('/logout') }}" class="btn btn-primary w-100 mt-2 mb-4">Log Out</a>
                    </div>


                </ul>
            </aside>
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->

                @php
                    $expiry = \Carbon\Carbon::parse('2027-02-04 23:59:59', 'Asia/Karachi');
                    $showTimer = now()->lt($expiry);
                @endphp

                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
                    id="layout-navbar">

                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                            <i class="bx bx-menu bx-sm"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">

                        <!-- Title -->
                        <div class="navbar-nav align-items-center">
                            <div class="nav-item d-flex align-items-center">
                                <h3
                                    class="fw-normal d-none d-lg-block text-dark mt-3 animated-underline animate-on-load">
                                    Aftab Mobiles | INVENTORY MANAGEMENT SYSTEM
                                </h3>
                            </div>
                        </div>
                        <!-- /Title -->

                        <ul class="navbar-nav flex-row align-items-center ms-auto">

                            @if ($showTimer)
                                <!-- Expiry Timer -->
                                <li class="nav-item me-2 me-md-3" id="expItem">
                                    <div class="exp-timer" id="expTimer"
                                        data-expiry="{{ $expiry->getTimestampMs() }}"
                                        data-now="{{ now()->getTimestampMs() }}">
                                        <span class="exp-dot"></span>

                                        <div class="exp-days">
                                            <strong id="expDays">--</strong>
                                            <small id="expDaysLabel">days left</small>
                                        </div>

                                        <div class="exp-info d-none d-md-block">
                                            <div class="exp-clock">
                                                <span id="expH">00</span><i>:</i><span
                                                    id="expM">00</span><i>:</i><span id="expS">00</span>
                                            </div>
                                            <small>Expires {{ $expiry->format('d M Y') }}</small>
                                        </div>
                                    </div>
                                </li>
                                <!--/ Expiry Timer -->
                            @endif

                            <!-- User -->
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);"
                                    data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <img src="{{ asset('uploads/c2.png') }}" alt
                                            class="w-px-40 h-auto rounded-circle" />
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar avatar-online">
                                                        <img src="{{ asset('uploads/c2.png') }}" alt
                                                            class="w-px-40 h-auto rounded-circle" />
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <span
                                                        class="fw-semibold d-block">{{ auth()->user()->name }}</span>
                                                    <small class="text-muted">Admin</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ url('admin/change-password') }}">
                                            <i class="bx bx-key me-2"></i>
                                            <span class="align-middle">Change Password</span>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ url('/logout') }}">
                                            <i class="bx bx-power-off me-2"></i>
                                            <span class="align-middle">Log Out</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <!--/ User -->
                        </ul>
                    </div>
                </nav>

                <style>
                    /* Title animation */
                    .animate-on-load {
                        opacity: 0;
                        transform: translateY(20px);
                        animation: slideUpFade 1.2s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
                    }

                    @keyframes slideUpFade {
                        to {
                            opacity: 1;
                            transform: translateY(0);
                        }
                    }

                    .animated-underline {
                        position: relative;
                        display: inline-block;
                        font-family: Georgia, 'Times New Roman', Times, serif;
                        word-spacing: 6px;
                        letter-spacing: 1px;
                        cursor: pointer;
                    }

                    .animated-underline::after {
                        content: "";
                        position: absolute;
                        left: 0;
                        bottom: -6px;
                        width: 100%;
                        height: 3px;
                        background-color: #000;
                        transform: scaleX(0);
                        transform-origin: left;
                        transition: transform 0.8s ease-in-out;
                    }

                    .animated-underline:hover::after {
                        transform: scaleX(1);
                    }
                </style>

                @if ($showTimer)
                    <style>
                        .exp-timer {
                            --exp: #16a34a;
                            position: relative;
                            overflow: hidden;
                            display: flex;
                            align-items: center;
                            gap: 10px;
                            padding: 5px 14px;
                            border: 1.5px solid var(--exp);
                            border-radius: 50px;
                            background: #fff;
                            line-height: 1.1;
                            white-space: nowrap;
                            animation: expIn .8s ease both;
                        }

                        .exp-timer.is-warning {
                            --exp: #f59e0b;
                        }

                        .exp-timer.is-danger {
                            --exp: #dc2626;
                            animation: expIn .8s ease both, expGlow 1.4s ease-in-out .8s infinite;
                        }

                        .exp-timer::after {
                            content: "";
                            position: absolute;
                            top: 0;
                            left: -60%;
                            width: 40%;
                            height: 100%;
                            background: linear-gradient(100deg, transparent, rgba(150, 150, 150, .22), transparent);
                            transform: skewX(-20deg);
                            animation: expShine 3.5s ease-in-out infinite;
                            pointer-events: none;
                        }

                        .exp-dot {
                            width: 9px;
                            height: 9px;
                            border-radius: 50%;
                            background: var(--exp);
                            animation: expPulse 1.6s infinite;
                        }

                        .exp-days {
                            text-align: center;
                        }

                        .exp-days strong {
                            display: block;
                            font-size: 20px;
                            color: var(--exp);
                        }

                        .exp-timer small {
                            display: block;
                            font-size: 10px;
                            color: #6b7280;
                        }

                        .exp-info {
                            padding-left: 10px;
                            border-left: 1px solid #e5e7eb;
                        }

                        .exp-clock {
                            font-size: 15px;
                            font-weight: 700;
                            color: #111;
                            font-variant-numeric: tabular-nums;
                        }

                        .exp-clock i {
                            font-style: normal;
                            margin: 0 2px;
                            animation: expBlink 1s steps(2, start) infinite;
                        }

                        .exp-clock span {
                            display: inline-block;
                        }

                        .exp-clock span.tick,
                        .exp-days strong.tick {
                            animation: expTick .35s ease;
                        }

                        @keyframes expIn {
                            from {
                                opacity: 0;
                                transform: translateY(-12px);
                            }

                            to {
                                opacity: 1;
                                transform: none;
                            }
                        }

                        @keyframes expShine {
                            0% {
                                left: -60%;
                            }

                            60%,
                            100% {
                                left: 130%;
                            }
                        }

                        @keyframes expPulse {
                            0% {
                                box-shadow: 0 0 0 0 var(--exp);
                            }

                            70%,
                            100% {
                                box-shadow: 0 0 0 8px transparent;
                            }
                        }

                        @keyframes expBlink {
                            to {
                                visibility: hidden;
                            }
                        }

                        @keyframes expTick {
                            from {
                                opacity: .2;
                                transform: translateY(-5px);
                            }

                            to {
                                opacity: 1;
                                transform: none;
                            }
                        }

                        @keyframes expGlow {
                            50% {
                                box-shadow: 0 0 14px rgba(220, 38, 38, .55);
                            }
                        }

                        @media (prefers-reduced-motion: reduce) {

                            .exp-timer,
                            .exp-timer *,
                            .exp-timer::after {
                                animation: none !important;
                            }
                        }
                    </style>

                    <script>
                        (function() {
                            const box = document.getElementById('expTimer');
                            if (!box) return;

                            const expiry = Number(box.dataset.expiry);
                            const serverNow = Number(box.dataset.now);
                            const start = performance.now();
                            const el = id => document.getElementById(id);
                            const pad = n => String(n).padStart(2, '0');
                            let timer;

                            function set(id, value) {
                                const node = el(id);
                                if (node.textContent === value) return;
                                node.textContent = value;
                                node.classList.remove('tick');
                                void node.offsetWidth; // restart animation
                                node.classList.add('tick');
                            }

                            function update() {
                                const diff = expiry - (serverNow + performance.now() - start);

                                // expired: remove the timer, navbar goes back to normal
                                if (diff <= 0) {
                                    clearInterval(timer);
                                    el('expItem').remove();
                                    return;
                                }

                                const total = Math.floor(diff / 1000);
                                const days = Math.floor(total / 86400);

                                set('expDays', String(days));
                                set('expH', pad(Math.floor(total / 3600) % 24));
                                set('expM', pad(Math.floor(total / 60) % 60));
                                set('expS', pad(total % 60));
                                el('expDaysLabel').textContent = days === 1 ? 'day left' : 'days left';

                                box.classList.toggle('is-danger', days <= 7);
                                box.classList.toggle('is-warning', days > 7 && days <= 30);
                            }

                            timer = setInterval(update, 1000);
                            update();
                        })();
                    </script>
                @endif

                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <div class="py-2 px-0">
                        @include('alert')
                        @yield('content2')
                    </div>

                    <!-- Footer -->
                    <footer class="content-footer footer bg-footer-theme">
                        <div
                            class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                            <div class="mb-2 mb-md-0">
                                © Aftab Mobiles
                                <script>
                                    document.write(new Date().getFullYear());
                                </script>
                                , Developed By
                                <a href="https://wa.link/ehud9w" target="_blank"
                                    class="footer-link fw-bolder text-dark">JH
                                    Developers</a>
                            </div>
                            <div>


                                <div class="d-none d-lg-block">
                                    <a href="{{ url('/admin') }}" class="footer-link me-4">Dashboard</a>
                                    <a href="{{ url('admin/invoices') }}" class="footer-link me-4">List
                                        Invoices</a>

                                    <a href="{{ url('admin/change-password') }}" class="footer-link me-4">Change
                                        Password</a>
                                </div>

                            </div>
                        </div>
                    </footer>
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->


    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{ asset('newdash/assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('newdash/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('newdash/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('newdash/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>

    <script src="{{ asset('newdash/assets/vendor/js/menu.js') }}"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('newdash/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('newdash/assets/js/main.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('newdash/assets/js/dashboards-analytics.js') }}"></script>


    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
</body>

</html>
