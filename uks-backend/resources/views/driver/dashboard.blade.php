@extends('driver.layouts.app')

@section('content')
    <div class="dashboard-section py-2">
        <!-- Welcome Card -->
        <div class="card border-0 rounded-4 premium-gradient text-white mb-4 overflow-hidden position-relative pt-2">
            <div class="card-body p-4 position-relative" style="z-index: 2;">
                <p class="mb-1 opacity-75 small text-uppercase tracking-widest fw-bold">Good Day,</p>
                <h3 class="fw-bold mb-4 tracking-tight" style="font-size: 1.8rem;">{{ $driver->name }}</h3>
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white bg-opacity-25 px-3 py-2 rounded-pill d-flex align-items-center gap-2"
                        style="backdrop-filter: blur(5px); border: 1px solid rgba(255,255,255,0.1);">
                        <div class="bg-success rounded-circle animate-pulse" style="width: 8px; height: 8px;"></div>
                        <span class="small fw-bold tracking-widest text-uppercase text-white"
                            style="font-size: 0.65rem;">Online & Sound Active</span>
                    </div>
                    <div class="small fw-bold px-3 py-2 rounded-pill"
                        style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.05); font-size: 0.75rem;">
                        <i class="fa fa-parachute-box me-1"></i>
                        {{ $todayDeliveredCount ?? 0 }} Delivered
                    </div>
                </div>
            </div>
            <!-- Decorative circles -->
            <div
                style="position: absolute; top: -20px; right: -20px; width: 120px; height: 120px; background: linear-gradient(135deg, var(--primary-color) 0%, transparent 100%); border-radius: 50%; opacity: 0.4; filter: blur(20px);">
            </div>
            <div
                style="position: absolute; bottom: -30px; left: 50%; width: 150px; height: 150px; background: linear-gradient(135deg, var(--secondary-color) 0%, transparent 100%); border-radius: 50%; opacity: 0.3; filter: blur(30px);">
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="row g-3 mb-4">
            <div class="col-6">
                <div class="card border-0 rounded-4 premium-card p-3 h-100">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 38px; height: 38px;">
                            <i class="fa fa-box small"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0 tracking-tight">{{ $activeDeliveries->count() }}</h3>
                    <p class="text-muted fw-bold text-uppercase tracking-widest mt-1 mb-0" style="font-size: 0.65rem;">
                        Active Tasks</p>
                </div>
            </div>
            <div class="col-6">
                <div class="card border-0 rounded-4 premium-card p-3 h-100">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 38px; height: 38px;">
                            <i class="fa fa-wallet small"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0 tracking-tight text-success">₹{{ number_format($totalEarningsToday, 2) }}</h3>
                    <p class="text-muted fw-bold text-uppercase tracking-widest mt-1 mb-0" style="font-size: 0.65rem;">
                        Today's Pay</p>
                </div>
            </div>
        </div>

        <!-- Notification sound -->
        <audio id="notificationSound" preload="auto" loop>
            <source src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" type="audio/mpeg">
        </audio>

        <!-- Active Deliveries Tab System -->
        <div class="d-flex align-items-center justify-content-between mb-3 mt-5">
            <h5 class="fw-bold mb-0 tracking-tight">Active Tasks</h5>
            <div class="premium-tab-container">
                <ul class="nav nav-pills" id="activeTasksTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-pill fw-bold" id="ecommerce-tab" data-bs-toggle="pill"
                            data-bs-target="#ecommerce-tasks" type="button" role="tab"
                            aria-selected="true">Ecommerce</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill fw-bold" id="food-tab" data-bs-toggle="pill"
                            data-bs-target="#food-tasks" type="button" role="tab" aria-selected="false">Food</button>
                    </li>
                </ul>
            </div>
        </div>

        <div class="tab-content" id="activeTasksTabContent">
            <!-- Ecommerce Tab Pane -->
            <div class="tab-pane fade show active" id="ecommerce-tasks" role="tabpanel" aria-labelledby="ecommerce-tab">
                <div id="ecommerce-deliveries-wrapper">
                    @php
                        $groupedEcom = $ecommerceActive->groupBy(function ($item) {
                            return $item->order_id . '-' . $item->vendor_id;
                        });
                    @endphp

                    @forelse($groupedEcom as $groupKey => $deliveries)
                        @include('driver.partials.order_card', ['deliveries' => $deliveries])
                    @empty
                        <div class="text-center py-5 bg-white rounded-4 shadow-sm border border-gray-100">
                            <img src="https://cdni.iconscout.com/illustration/premium/thumb/empty-cart-2130356-1800917.png"
                                height="100" class="mb-3 opacity-50">
                            <h6 class="fw-bold text-dark">No Ecommerce tasks</h6>
                            <p class="text-muted small">Available shopping orders will appear here.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Food Tab Pane -->
            <div class="tab-pane fade" id="food-tasks" role="tabpanel" aria-labelledby="food-tab">
                <div id="food-deliveries-wrapper">
                    @php
                        $groupedFood = $foodActive->groupBy(function ($item) {
                            return $item->order_id . '-' . $item->vendor_id;
                        });
                    @endphp

                    @forelse($groupedFood as $groupKey => $deliveries)
                        @include('driver.partials.order_card', ['deliveries' => $deliveries])
                    @empty
                        <div class="text-center py-5 bg-white rounded-4 shadow-sm border border-gray-100">
                            <img src="https://cdni.iconscout.com/illustration/premium/thumb/food-delivery-8272165-6616444.png"
                                height="100" class="mb-3 opacity-50">
                            <h6 class="fw-bold text-dark">No Food tasks</h6>
                            <p class="text-muted small">Restaurant pickups will appear here.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Payment QR Modal -->
        <div class="modal fade" id="paymentQrModal" tabindex="-1" aria-labelledby="paymentQrModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold" id="paymentQrModalLabel">Scan to Pay</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center py-4">
                        <div class="mb-3">
                            <span class="badge bg-light text-dark px-3 py-2 rounded-pill fw-bold">
                                Amount: ₹<span id="qrPaymentAmount">0.00</span>
                            </span>
                        </div>
                        <div id="qrCodeContainer" class="bg-white p-3 d-inline-block rounded-3 shadow-sm mb-4">
                            <img id="paymentQrCode" src="" alt="Payment QR Code" style="width: 200px; height: 200px;">
                        </div>
                        <p class="text-muted small mb-4">Customer can scan this QR using any UPI app like GPay, PhonePe, or
                            Paytm.</p>
                        <div class="d-grid gap-3">
                            <button id="verifyPaymentBtn" onclick="verifyOnlineCollection()"
                                class="btn btn-primary py-3 rounded-3 fw-bold">
                                <i class="fa fa-sync me-2"></i> Verify Payment
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cancel Delivery Modal -->
        <div class="modal fade" id="cancelDeliveryModal" tabindex="-1" aria-labelledby="cancelDeliveryModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold text-danger" id="cancelDeliveryModalLabel"><i class="fa fa-exclamation-triangle me-2"></i> Cancel Delivery</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="cancelDeliveryForm" enctype="multipart/form-data">
                        <div class="modal-body py-4">
                            <input type="hidden" id="cancelDeliveryId" name="delivery_id">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Reason for Cancellation <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="cancelReason" name="cancel_reason" rows="3" placeholder="Explain why this delivery is being cancelled..." required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold" id="cancelImageLabel">Upload Images (Max 5)</label>
                                <input type="file" class="form-control" id="cancelImages" name="cancel_images[]" accept="image/*" multiple>
                                <small class="text-muted" id="cancelImageHelp">Evidence photos (e.g. damaged package).</small>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold" id="cancelVideoLabel">Upload Video (Max 1)</label>
                                <input type="file" class="form-control" id="cancelVideo" name="cancel_video" accept="video/*">
                                <small class="text-muted" id="cancelVideoHelp">Evidence video (Max 1 video).</small>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" id="submitCancelBtn" class="btn btn-danger py-3 rounded-3 fw-bold">
                                    Confirm Cancellation
                                </button>
                                <button type="button" class="btn btn-light py-2 rounded-3 fw-bold" data-bs-dismiss="modal">
                                    Keep Delivery
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            /* Premium Dashboard Styles */
            body {
                background-color: #f8fafc;
            }

            .premium-card {
                background-color: #ffffff;
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
                border: 1px solid rgba(0, 0, 0, 0.04) !important;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            .premium-card:active {
                transform: scale(0.99);
            }

            .premium-gradient {
                background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
                box-shadow: 0 10px 25px rgba(15, 23, 42, 0.15);
            }

            .tracking-tight {
                letter-spacing: -0.04em;
            }

            .tracking-widest {
                letter-spacing: 0.1em;
            }

            .timeline-wrapper {
                position: relative;
                padding-left: 0.5rem;
            }

            .timeline-line {
                position: absolute;
                left: 31px;
                top: 25px;
                bottom: 30px;
                width: 2px;
                background: repeating-linear-gradient(to bottom, #cbd5e1 0, #cbd5e1 4px, transparent 4px, transparent 8px);
                z-index: 0;
            }

            .timeline-item {
                position: relative;
                z-index: 1;
            }

            .animate-pulse {
                animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
            }

            @keyframes pulse {

                0%,
                100% {
                    opacity: 1;
                }

                50% {
                    opacity: .4;
                }
            }

            .rounded-circle-icon {
                box-shadow: 0 0 0 6px #ffffff;
            }

            .info-box {
                background: #f8fafc;
                border: 1px solid #f1f5f9;
            }

            .action-btn {
                transition: all 0.2s ease;
            }

            .action-btn:active {
                transform: scale(0.98);
            }

            .premium-shadow {
                box-shadow: 0 8px 20px rgba(251, 100, 27, 0.25);
            }

            .btn-primary.premium-shadow {
                box-shadow: 0 8px 20px rgba(40, 116, 240, 0.25);
            }

            .bg-primary-subtle {
                background-color: #e0f2fe !important;
            }

            .text-primary {
                color: #0284c7 !important;
            }

            .bg-success-subtle {
                background-color: #dcfce7 !important;
            }

            .text-success {
                color: #16a34a !important;
            }

            .bg-info-subtle {
                background-color: #cffafe !important;
            }

            .text-info {
                color: #0891b2 !important;
            }

            .premium-tab-container {
                background: #f1f5f9;
                padding: 4px;
                border-radius: 50px;
                display: inline-flex;
            }

            .premium-tab-container .nav-pills .nav-link {
                color: #64748b;
                padding: 8px 20px;
                font-size: 0.75rem;
                transition: all 0.3s ease;
            }

            .premium-tab-container .nav-pills .nav-link.active {
                background-color: #ffffff;
                color: #1e293b;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            }

            /* Start Shift Overlay */
            #start-shift-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
                z-index: 9999;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                text-align: center;
                padding: 20px;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            // Firebase Real-time Listener for New Assignments
            document.addEventListener('DOMContentLoaded', function () {
                // Tab state persistence
                const activeTab = localStorage.getItem('activeTasksTab');
                if (activeTab) {
                    const tabTriggerEl = document.querySelector(`#activeTasksTab button[data-bs-target="${activeTab}"]`);
                    if (tabTriggerEl) {
                        const tab = new bootstrap.Tab(tabTriggerEl);
                        tab.show();
                    }
                }

                const tabLinks = document.querySelectorAll('#activeTasksTab button[data-bs-toggle="pill"]');
                tabLinks.forEach(tab => {
                    tab.addEventListener('shown.bs.tab', function (event) {
                        localStorage.setItem('activeTasksTab', event.target.getAttribute('data-bs-target'));
                    });
                });

                const driverId = {{ $driver->id }};
                if (typeof database !== 'undefined') {
                    const notificationRef = database.ref('notifications/driver_' + driverId);
                    
                    let initialLoad = true;
                    notificationRef.on('value', (snapshot) => {
                        if (initialLoad) {
                            initialLoad = false;
                            return;
                        }
                        
                        const data = snapshot.val();
                        if (data) {
                            console.log('New assignment notification received!', data);
                            
                            // 1. Play sound
                            const audio = document.getElementById('notificationSound');
                            if (audio) {
                                audio.play().catch(e => console.log('Audio playback failed:', e));
                            }
                            
                            // 2. Refresh the UI
                            window.refreshActiveDeliveries();
                            
                            // 3. Show Persistent Modal
                            Swal.fire({
                                title: '<div class="animate-pulse mb-3"><i class="fa fa-bell fa-2x text-danger"></i></div> NEW ORDER ASSIGNED',
                                html: `
                                    <div class="p-2">
                                        <p class="h4 mb-2 fw-bold text-dark">Order #${data.order_no || 'N/A'}</p>
                                        <p class="text-muted small">The buzzer will keep sounding until you acknowledge this order. Please take action immediately.</p>
                                    </div>
                                `,
                                showCancelButton: true,
                                confirmButtonText: '<i class="fa fa-check-circle me-2"></i> Accept Order',
                                cancelButtonText: '<i class="fa fa-times-circle me-2"></i> Reject',
                                confirmButtonColor: '#16a34a',
                                cancelButtonColor: '#dc3545',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                customClass: {
                                    popup: 'rounded-4 border-0 shadow-lg',
                                    confirmButton: 'rounded-pill px-4 py-2 fw-bold',
                                    cancelButton: 'rounded-pill px-4 py-2 fw-bold'
                                }
                            }).then((result) => {
                                // Stop sound in both cases
                                if (audio) {
                                    audio.pause();
                                    audio.currentTime = 0;
                                }
                                
                                if (result.isConfirmed) {
                                    // Accepted: Just refresh to update the view
                                    window.location.reload();
                                } else if (result.dismiss === Swal.DismissReason.cancel) {
                                    // Rejected: The driver needs to use the manual cancel button on the order card
                                    // for now, we just refresh so they can see it and reject it properly with reasons.
                                    window.location.reload();
                                }
                            });
                        }
                    });
                }
            });

            // Dashboard Specific UI Logic
            window.refreshActiveDeliveries = function() {
                console.log('Refreshing active deliveries list...');
                // Refresh both tab panes to ensure Ecommerce and Food lists are updated
                $('#ecommerce-deliveries-wrapper').load(window.location.href + ' #ecommerce-deliveries-wrapper > *');
                $('#food-deliveries-wrapper').load(window.location.href + ' #food-deliveries-wrapper > *', function() {
                    console.log('Deliveries list refreshed successfully.');
                });
            }

            let currentActiveDeliveryId = null;
                    let paymentQrModal = null;
                    let onPaymentVerifiedCallback = null;

                    document.addEventListener('DOMContentLoaded', function () {
                        paymentQrModal = new bootstrap.Modal(document.getElementById('paymentQrModal'));
                    });

                    function handleCompleteDeliveryFlow(deliveryId, paymentMethod, paymentStatus, amount) {
                        if (paymentMethod === 'cod' && paymentStatus !== 'paid') {
                            Swal.fire({
                                title: 'Payment Method',
                                text: 'Choose how the customer reached to pay:',
                                icon: 'question',
                                showCancelButton: true,
                                confirmButtonText: '<i class="fa fa-qrcode me-2"></i> UPI / Online',
                                cancelButtonText: '<i class="fa fa-money-bill-wave me-2"></i> Cash',
                                confirmButtonColor: '#2874f0',
                                cancelButtonColor: '#16a34a',
                                reverseButtons: true
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // User chose UPI
                                    onPaymentVerifiedCallback = function () {
                                        requestDeliveryOtp(deliveryId);
                                    };
                                    initiateOnlinePayment(deliveryId, amount);
                                } else if (result.dismiss === Swal.DismissReason.cancel) {
                                    // User chose Cash
                                    requestDeliveryOtp(deliveryId);
                                }
                            });
                        } else {
                            // Already paid or not COD
                            requestDeliveryOtp(deliveryId);
                        }
                    }

                    function initiateOnlinePayment(deliveryId, amount) {
                        currentActiveDeliveryId = deliveryId;

                        Swal.fire({
                            title: 'Generating QR Code...',
                            text: 'Preparing secure payment link',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            willOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        fetch(`/driver/order/initiate-online-payment/${deliveryId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        })
                            .then(response => response.json())
                            .then(data => {
                                Swal.close();
                                if (data.status) {
                                    document.getElementById('qrPaymentAmount').innerText = parseFloat(data.amount).toFixed(2);
                                    document.getElementById('paymentQrCode').src = data.image_url;
                                    paymentQrModal.show();
                                } else {
                                    Swal.fire('Error!', data.message, 'error');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                Swal.fire('Error!', 'Failed to generate payment link', 'error');
                            });
                    }

                    function verifyOnlineCollection() {
                        if (!currentActiveDeliveryId) return;

                        const btn = document.getElementById('verifyPaymentBtn');
                        const originalText = btn.innerHTML;
                        btn.disabled = true;
                        btn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i> Verifying...';

                        fetch(`/driver/order/check-payment-status/${currentActiveDeliveryId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        })
                            .then(response => response.json())
                            .then(data => {
                                btn.disabled = false;
                                btn.innerHTML = originalText;

                                if (data.status && data.payment_status === 'paid') {
                                    paymentQrModal.hide();
                                    Swal.fire({
                                        title: 'Payment Confirmed!',
                                        text: 'The payment has been received successfully. Now verify the delivery code.',
                                        icon: 'success'
                                    }).then(() => {
                                        if (onPaymentVerifiedCallback) {
                                            onPaymentVerifiedCallback();
                                            onPaymentVerifiedCallback = null;
                                        } else {
                                            window.location.reload();
                                        }
                                    });
                                } else {
                                    Swal.fire('Pending', data.message || 'Payment not yet received.', 'info');
                                }
                            })
                            .catch(error => {
                                btn.disabled = false;
                                btn.innerHTML = originalText;
                                console.error('Error:', error);
                                Swal.fire('Error!', 'Failed to verify payment.', 'error');
                            });
                    }

                    function updateDeliveryStatus(deliveryId, status, lat = null, lng = null, otp = null) {
                        Swal.fire({
                            title: 'Updating Status...',
                            text: 'Please wait',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            willOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        fetch(`/driver/order/update-status/${deliveryId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                status: status,
                                latitude: lat,
                                longitude: lng,
                                otp: otp
                            })
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.status) {
                                    Swal.fire('Success!', data.message, 'success').then(() => {
                                        window.location.reload();
                                    });
                                } else {
                                    Swal.fire('Error!', data.message, 'error');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                Swal.fire('Error!', 'Something went wrong', 'error');
                            });
                    }

                    function requestDeliveryOtp(deliveryId) {
                        Swal.fire({
                            title: 'Enter Delivery Code',
                            text: 'Ask the customer for the 4-digit code sent to their mobile.',
                            input: 'text',
                            inputAttributes: {
                                maxlength: 4,
                                autocapitalize: 'off',
                                autocorrect: 'off'
                            },
                            showCancelButton: true,
                            confirmButtonText: 'Verify & Complete',
                            showLoaderOnConfirm: true,
                            preConfirm: (otp) => {
                                if (!otp || otp.length !== 4) {
                                    Swal.showValidationMessage('Please enter a valid 4-digit code');
                                    return false;
                                }
                                return otp;
                            },
                            allowOutsideClick: () => !Swal.isLoading()
                        }).then((result) => {
                            if (result.isConfirmed) {
                                updateDeliveryStatus(deliveryId, 'delivered', null, null, result.value);
                            }
                        });
                    }

                    function updateDeliveryStatusWithLocation(deliveryId, status) {
                        if ("geolocation" in navigator) {
                            Swal.fire({
                                title: 'Capturing Location...',
                                text: 'We are fetching your current coordinates to start the delivery track.',
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                willOpen: () => {
                                    Swal.showLoading();
                                }
                            });

                            navigator.geolocation.getCurrentPosition(function (position) {
                                updateDeliveryStatus(deliveryId, status, position.coords.latitude, position.coords.longitude);
                            }, function (error) {
                                Swal.fire('Location Error!', 'Please enable GPS to start delivery tracking.', 'warning');
                            }, {
                                enableHighAccuracy: true
                            });
                        } else {
                            updateDeliveryStatus(deliveryId, status);
                        }
                    }

                    let uiCancelDeliveryModal = null;
                    document.addEventListener('DOMContentLoaded', function () {
                        uiCancelDeliveryModal = new bootstrap.Modal(document.getElementById('cancelDeliveryModal'));
                        
                        document.getElementById('cancelDeliveryForm').addEventListener('submit', function(e) {
                            e.preventDefault();
                            
                            const deliveryId = document.getElementById('cancelDeliveryId').value;
                            const reason = document.getElementById('cancelReason').value;
                            const images = document.getElementById('cancelImages').files;
                            const video = document.getElementById('cancelVideo').files;
                            
                            if (!reason.trim()) {
                                Swal.fire('Error', 'Please provide a reason for cancellation.', 'error');
                                return;
                            }
                            
                            const requiresMedia = document.getElementById('cancelDeliveryForm').dataset.requiresMedia === 'true';
                            
                            if (requiresMedia) {
                                if (images.length === 0) {
                                    Swal.fire('Error', 'This is an Open Box package. Please upload at least one evidence image.', 'error');
                                    return;
                                }
                                if (video.length === 0) {
                                    Swal.fire('Error', 'This is an Open Box package. Please upload an evidence video.', 'error');
                                    return;
                                }
                            }
                            
                            if (images.length > 5) {
                                Swal.fire('Error', 'You can upload a maximum of 5 images.', 'error');
                                return;
                            }
                            
                            if (video.length > 1) {
                                Swal.fire('Error', 'You can upload a maximum of 1 video.', 'error');
                                return;
                            }
                            
                            const formData = new FormData();
                            formData.append('status', 'cancelled');
                            formData.append('cancel_reason', reason);
                            
                            for (let i = 0; i < images.length; i++) {
                                formData.append('cancel_images[]', images[i]);
                            }
                            
                            if (video.length > 0) {
                                formData.append('cancel_video', video[0]);
                            }

                            const btn = document.getElementById('submitCancelBtn');
                            const originalText = btn.innerHTML;
                            btn.disabled = true;
                            btn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i> Submitting...';

                            fetch(`/driver/order/update-status/${deliveryId}`, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: formData
                            })
                            .then(response => response.json())
                            .then(data => {
                                btn.disabled = false;
                                btn.innerHTML = originalText;
                                
                                if (data.status) {
                                    uiCancelDeliveryModal.hide();
                                    Swal.fire('Cancelled!', 'Task has been removed.', 'success').then(() => {
                                        window.location.reload();
                                    });
                                } else {
                                    Swal.fire('Error', data.message || 'Failed to cancel delivery.', 'error');
                                }
                            })
                            .catch(error => {
                                btn.disabled = false;
                                btn.innerHTML = originalText;
                                console.error('Error:', error);
                                Swal.fire('Error', 'Request failed', 'error');
                            });
                        });
                    });

                    window.cancelDeliveryModal = function(deliveryId, requiresMedia) {
                        document.getElementById('cancelDeliveryId').value = deliveryId;
                        document.getElementById('cancelReason').value = '';
                        document.getElementById('cancelImages').value = '';
                        document.getElementById('cancelVideo').value = '';
                        
                        document.getElementById('cancelDeliveryForm').dataset.requiresMedia = requiresMedia;
                        
                        const reqSpan = '<span class="text-danger">*</span>';
                        const optSpan = '<small class="text-muted fw-normal ms-2">(Optional)</small>';
                        
                        document.getElementById('cancelImageLabel').innerHTML = `Upload Images (Max 5) ${requiresMedia ? reqSpan : optSpan}`;
                        document.getElementById('cancelVideoLabel').innerHTML = `Upload Video (Max 1) ${requiresMedia ? reqSpan : optSpan}`;
                        
                        uiCancelDeliveryModal.show();
                    }
                </script>
    @endpush
@endsection