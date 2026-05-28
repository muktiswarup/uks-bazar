<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>UKS Bazar - Driver App</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #fb641b;
            --secondary-color: #2874f0;
            --dark-color: #1a1a2e;
            --light-bg: #f8f9fa;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--light-bg);
            color: #333;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: #e65a16;
            border-color: #e65a16;
        }

        .mobile-container {
            max-width: 500px;
            margin: 0 auto;
            min-height: 100vh;
            background: #fff;
            position: relative;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
        }

        .app-header {
            background: var(--dark-color);
            color: #fff;
            padding: 15px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .app-content {
            padding: 20px;
            padding-bottom: 80px; /* Space for bottom nav */
        }

        .auth-card {
            border: none;
            border-radius: 20px;
            padding: 20px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #eee;
            background: #f9f9f9;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: var(--primary-color);
            background: #fff;
        }

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 500px;
            background: #fff;
            display: flex;
            justify-content: space-around;
            padding: 10px 0;
            box-shadow: 0 -5px 15px rgba(0,0,0,0.05);
            border-radius: 20px 20px 0 0;
            z-index: 1000;
        }

        .nav-item {
            text-align: center;
            color: #888;
            text-decoration: none;
            font-size: 11px;
            font-weight: 500;
        }

        .nav-item i {
            font-size: 20px;
            display: block;
            margin-bottom: 3px;
        }

        .nav-item.active {
            color: var(--primary-color);
        }

        /* Glassmorphism effects */
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
    </style>
    @stack('styles')
</head>
<body>

    <div class="mobile-container">
        @if(Auth::guard('driver')->check())
            <header class="app-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <img src="{{ asset('assets/images/logo.png') }}" height="30" alt="">
                    <span class="fw-bold">UKS Driver</span>
                </div>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white"><i class="fa fa-bell"></i></a>
                    <form action="{{ route('driver.logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="bg-transparent border-0 text-white p-0">
                            <i class="fa fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </header>
        @endif

        <main class="app-content">
            @yield('content')
        </main>

        @if(Auth::guard('driver')->check())
            <nav class="bottom-nav">
                <a href="{{ route('driver.dashboard') }}" class="nav-item {{ Route::is('driver.dashboard') ? 'active' : '' }}">
                    <i class="fa fa-home"></i>
                    Home
                </a>
                <a href="{{ route('driver.orders') }}" class="nav-item {{ Route::is('driver.orders') ? 'active' : '' }}">
                    <i class="fa fa-box"></i>
                    Orders
                </a>
                <a href="{{ route('driver.wallet') }}" class="nav-item {{ Route::is('driver.wallet') ? 'active' : '' }}">
                    <i class="fa fa-wallet"></i>
                    Wallet
                </a>
                <a href="{{ route('driver.profile') }}" class="nav-item {{ Route::is('driver.profile') ? 'active' : '' }}">
                    <i class="fa fa-user"></i>
                    Profile
                </a>
            </nav>
        @endif
    </div>

    <!-- Firebase SDK -->
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-database-compat.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @if(Auth::guard('driver')->check())
        <audio id="notificationSound" src="https://assets.mixkit.co/active_storage/sfx/2571/2571-preview.mp3" preload="auto" loop></audio>
        <script>
            // Global Driver Notification System
            const firebaseConfig = {
                apiKey: "{{ env('FIREBASE_API_KEY') }}",
                authDomain: "{{ env('FIREBASE_AUTH_DOMAIN') }}",
                projectId: "{{ env('FIREBASE_PROJECT_ID') }}",
                databaseURL: "{{ env('FIREBASE_DATABASE_URL') }}",
                storageBucket: "{{ env('FIREBASE_STORAGE_BUCKET') }}",
                messagingSenderId: "{{ env('FIREBASE_MESSAGING_SENDER_ID') }}",
                appId: "{{ env('FIREBASE_APP_ID') }}",
                measurementId: "{{ env('FIREBASE_MEASUREMENT_ID') }}"
            };

            firebase.initializeApp(firebaseConfig);
            const database = firebase.database();
            const driverId = "{{ Auth::guard('driver')->id() }}";
            let soundEnabled = false;
            let isFirstLoad = true;
            const shiftStarted = localStorage.getItem('shift_started');

            // Shift Logic & Audio Priming
            $(document).ready(function () {
                if (!shiftStarted) {
                    Swal.fire({
                        title: 'Ready to earn?',
                        text: 'Click below to start receiving real-time orders.',
                        icon: 'info',
                        confirmButtonText: 'START SHIFT',
                        confirmButtonColor: '#fb641b',
                        allowOutsideClick: false,
                        backdrop: `linear-gradient(135deg, #1e293b 0%, #0f172a 100%)`,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            localStorage.setItem('shift_started', 'true');
                            primeAudio();
                        }
                    });
                } else {
                    document.body.addEventListener('click', function() {
                        if (!soundEnabled) primeAudio();
                    }, { once: true });
                }
            });

            function primeAudio() {
                const audio = document.getElementById('notificationSound');
                if (audio) {
                    audio.play().then(() => {
                        audio.pause();
                        audio.currentTime = 0;
                        soundEnabled = true;
                    }).catch(e => console.log('Audio init failed', e));
                }
            }

            // Global Assignment Listener
            const assignmentRef = database.ref('notifications/driver_' + driverId);
            assignmentRef.on('value', (snapshot) => {
                const data = snapshot.val();
                if (isFirstLoad) { isFirstLoad = false; return; }

                if (data && data.type === 'new_assignment') {
                    const audio = document.getElementById('notificationSound');
                    if (audio) { audio.currentTime = 0; audio.play().catch(e => {}); }

                    Swal.fire({
                        title: 'NEW ORDER ASSIGNED!',
                        text: `Order: ${data.order_no}\nCheck your dashboard now!`,
                        icon: 'warning',
                        confirmButtonText: 'ACCEPT & VIEW TASK',
                        confirmButtonColor: '#2874f0',
                        allowOutsideClick: false,
                        showClass: { popup: 'animate__animated animate__pulse animate__infinite' }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (audio) { audio.pause(); audio.currentTime = 0; }
                            // If on dashboard, refresh list. If elsewhere, go to dashboard.
                            if (window.location.pathname.includes('/driver/dashboard') || window.location.pathname === '/driver') {
                                if (typeof window.refreshActiveDeliveries === 'function') {
                                    window.refreshActiveDeliveries();
                                } else {
                                    window.location.reload();
                                }
                            } else {
                                window.location.href = "{{ route('driver.dashboard') }}";
                            }
                        }
                    });
                }
            });
        </script>
    @endif
    @stack('scripts')
</body>
</html>
