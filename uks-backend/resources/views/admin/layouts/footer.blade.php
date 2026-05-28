<footer class="app-footer mt-auto py-3 text-center">
    <div class="container">
        <span class="text-muted"> Copyright ©
            <span id="footer-year"></span>
            Make with <span class="text-danger">❤️</span> by <a href="https://www.theuniqueculture.com/" target="_blank" class="footer-link text-primary fw-medium">The-Unique-Culture</a> All rights reserved
        </span>
    </div>
</footer>
<div class="app-backdrop"></div>
</div>
</div>
<script src="{{ asset('assets/js/jquery.js') }}"></script>
<script src="{{ asset('assets/js/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.js') }}"></script>
<script src="{{ asset('assets/js/conca-sidebar.js') }}"></script>
<script src="{{ asset('assets/js/conca.js') }}"></script>
<script src="{{ asset('assets/js/apexcharts.js') }}"></script>
<script src="{{ asset('assets/js/dashboard-ecommerce.js') }}"></script>
<script src="{{ asset('assets/js/profile.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('assets/js/common-sweat-alert.js') }}"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#data-table').DataTable({
            pageLength: 10,
            order: [
                [1, "asc"]
            ],
            columnDefs: [{
                orderable: false,
                targets: [0, 3, 5]
            }],

            // Fix pagination style
            pagingType: "simple_numbers",

            language: {
                search: "Search Category:",
                lengthMenu: "Show _MENU_ entries",

                // Fix broken symbols
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Prev"
                }
            }
        });

        // Select all checkbox
        $('.select-all').click(function() {
            $('.row-checkbox').prop('checked', this.checked);
        });
    });
</script>
@stack('scripts')

<!-- Firebase SDK -->
<script src="https://www.gstatic.com/firebasejs/8.10.0/firebase-app.js"></script>
<script src="https://www.gstatic.com/firebasejs/8.10.0/firebase-database.js"></script>

<script>
    // Firebase Configuration from .env
    var firebaseConfig = {
        apiKey: "{{ env('FIREBASE_API_KEY') }}",
        authDomain: "{{ env('FIREBASE_AUTH_DOMAIN') }}",
        databaseURL: "{{ env('FIREBASE_DATABASE_URL') }}",
        projectId: "{{ env('FIREBASE_PROJECT_ID') }}",
        storageBucket: "{{ env('FIREBASE_STORAGE_BUCKET') }}",
        messagingSenderId: "{{ env('FIREBASE_MESSAGING_SENDER_ID') }}",
        appId: "{{ env('FIREBASE_APP_ID') }}"
    };
    
    // Initialize Firebase if config exists
    if (firebaseConfig.apiKey) {
        firebase.initializeApp(firebaseConfig);
        var database = firebase.database();
        
        @if(auth('admin')->check())
            var notificationsRef = database.ref('notifications/admin');
            var lastProcessedTime = Math.floor(Date.now() / 1000);
            
            notificationsRef.orderByChild('timestamp').startAt(lastProcessedTime).on('child_added', function(snapshot) {
                var data = snapshot.val();
                
                // Remove the record immediately after receiving it to keep Firebase storage clean
                snapshot.ref.remove();
                
                // Extra safety check: only show if within 10 seconds of current time
                if (data && data.timestamp >= lastProcessedTime) {
                    
                    let icon = 'info';
                    let color = '#4f46e5';
                    let redirectUrl = '#';

                    switch(data.type) {
                        case 'new_order': 
                            icon = 'success'; color = '#22c55e'; 
                            redirectUrl = "{{ route('orders.index', ['type' => 'ecommerce']) }}";
                            break;
                        case 'vendor_registration': 
                            icon = 'warning'; color = '#f59e0b'; 
                            redirectUrl = "{{ route('vendors.grocery') }}";
                            break;
                        case 'driver_registration': 
                            icon = 'warning'; color = '#f59e0b'; 
                            redirectUrl = "{{ route('deliveryboys.index') }}";
                            break;
                        case 'order_cancelled': 
                            icon = 'error'; color = '#ef4444'; 
                            redirectUrl = "{{ route('orders.index', ['type' => 'ecommerce']) }}";
                            break;
                        case 'new_contact_message': 
                            icon = 'info'; color = '#3b82f6'; 
                            redirectUrl = "{{ route('contact-messages.index') }}";
                            break;
                    }
                    
                    Swal.fire({
                        title: '<div style="color:'+color+'" class="fw-bold">' + data.title + '</div>',
                        html: '<p class="mb-0">' + data.message + '</p>',
                        icon: icon,
                        showCancelButton: true,
                        confirmButtonText: 'View Details',
                        cancelButtonText: 'Dismiss',
                        confirmButtonColor: color,
                        timer: 15000,
                        timerProgressBar: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Mark as read in DB before redirecting
                            $.post("/notification-logs/mark-as-read/" + data.log_id, {
                                _token: "{{ csrf_token() }}"
                            });
                            window.location.href = redirectUrl;
                        }
                    });
                    
                    // Play notification sound
                    try {
                        var audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3');
                        audio.play();
                    } catch(e) {
                        console.log("Audio play blocked by browser");
                    }
                }
            });
        @endif
    }
</script>
</body>
</html>