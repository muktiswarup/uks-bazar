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
        
        @if(auth('vendor')->check())
            var vendorId = "{{ auth('vendor')->id() }}";
            var notificationsRef = database.ref('notifications/vendor_' + vendorId);
            var lastProcessedTime = Math.floor(Date.now() / 1000);
            
            notificationsRef.orderByChild('timestamp').startAt(lastProcessedTime).on('child_added', function(snapshot) {
                var data = snapshot.val();

                // Remove the record immediately after receiving it to keep Firebase storage clean
                snapshot.ref.remove();

                // Only trigger if the timestamp is very recent (last 15 seconds) to avoid alert loops on page load
                if (data && data.timestamp >= lastProcessedTime) {
                    
                    Swal.fire({
                        title: '<div class="text-primary fw-bold">New Order!</div>',
                        html: '<p class="mb-0">You have received a new order <b>#' + data.order_no + '</b></p>',
                        icon: 'success',
                        showCancelButton: true,
                        confirmButtonText: 'View Orders',
                        cancelButtonText: 'Dismiss',
                        confirmButtonColor: '#4f46e5',
                        timer: 10000,
                        timerProgressBar: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Mark as read in DB before redirecting
                            $.post("/notification-logs/mark-as-read/" + data.log_id, {
                                _token: "{{ csrf_token() }}"
                            });
                            window.location.href = "{{ route('vendor.orders.index') }}";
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