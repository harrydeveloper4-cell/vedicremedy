@include('user-layout.header')
@include('user-layout.topbar')

<style>
    /* Modal Styles - Matching Admin Professional Application Modal */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1050;
        width: 100%;
        height: 100%;
        overflow-x: hidden;
        overflow-y: auto;
        outline: 0;
        background-color: rgba(0, 0, 0, 0.5);
    }
    .modal.show {
        display: block;
    }
    .modal-dialog {
        position: relative;
        width: auto;
        margin: 1.75rem auto;
        max-width: 800px;
        pointer-events: none;
    }
    .modal-dialog.modal-lg {
        max-width: 900px;
    }
    .modal-dialog-centered {
        display: flex;
        align-items: center;
        min-height: calc(100% - 3.5rem);
    }
    .modal-content {
        position: relative;
        display: flex;
        flex-direction: column;
        width: 100%;
        pointer-events: auto;
        background: linear-gradient(135deg, #1E0800 0%, #2a0f00 100%) !important;
        border: 2px solid #bb831f;
        border-radius: 10px;
        outline: 0;
    }
    .modal-header {
        border-bottom: 2px solid #bb831f;
        padding: 20px;
    }
    .modal-header h5 {
        color: #bb831f !important;
        font-weight: 700;
        font-size: 22px;
    }
    .modal-body {
        padding: 25px;
        color: #fff;
    }
    .modal-footer {
        border-top: 2px solid #bb831f;
        padding: 20px;
    }
    .info-section {
        background: rgba(187, 131, 31, 0.1);
        border-left: 4px solid #bb831f;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 5px;
    }
    .info-section h6 {
        color: #bb831f;
        font-weight: 600;
        margin-bottom: 15px;
        font-size: 16px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .info-section p {
        margin-bottom: 10px;
        color: #fff;
        font-size: 14px;
    }
    .info-section strong {
        color: #d4a853;
        font-weight: 600;
        min-width: 120px;
        display: inline-block;
    }
    .action-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        margin-top: 30px;
        padding-top: 25px;
        border-top: 2px solid #bb831f;
    }
    .btn-reschedule {
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
        border: none;
        color: #fff;
        padding: 12px 30px;
        border-radius: 5px;
        font-weight: 600;
        font-size: 16px;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .btn-reschedule:hover {
        background: linear-gradient(135deg, #ff9800 0%, #ffc107 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 193, 7, 0.4);
        color: #fff;
    }
    .btn-reject {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        border: none;
        color: #fff;
        padding: 12px 30px;
        border-radius: 5px;
        font-weight: 600;
        font-size: 16px;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .btn-reject:hover {
        background: linear-gradient(135deg, #c82333 0%, #dc3545 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
        color: #fff;
    }
    .close-btn {
        color: #fff !important;
        font-size: 28px;
        opacity: 0.8;
        transition: all 0.3s ease;
        background: transparent;
        border: none;
    }
    .close-btn:hover {
        opacity: 1;
        transform: rotate(90deg);
    }
    .form-control-custom {
        background-color: rgba(30, 8, 0, 0.8) !important;
        border: 1px solid #bb831f;
        color: #fff;
        padding: 10px;
        border-radius: 5px;
        width: 100%;
    }
    .form-control-custom:focus {
        background-color: rgba(30, 8, 0, 0.9) !important;
        border-color: #d4a853;
        outline: none;
        box-shadow: 0 0 0 3px rgba(187, 131, 31, 0.2);
        color: #fff;
    }
    .form-control-custom::placeholder {
        color: rgba(255, 255, 255, 0.5);
    }

    /* Action Dropdown Styles */
    .action-btn {
        background: linear-gradient(135deg, #bb831f 0%, #d4a853 100%);
        border: none;
        color: #fff !important;
        padding: 5px 12px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 13px;
        transition: all 0.3s ease;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }

    .action-btn:hover {
        background: linear-gradient(135deg, #d4a853 0%, #bb831f 100%);
        transform: scale(1.02);
    }

    .dropdown-menu-custom {
        background: linear-gradient(135deg, #1E0800 0%, #2a0f00 100%);
        border: 2px solid #bb831f;
        border-radius: 8px;
        padding: 5px 0;
        min-width: 180px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.6);
        margin-top: 5px;
        display: none;
        position: absolute;
        top: 100%;
        right: 0;
        z-index: 1000;
        text-align: left;
    }

    .dropdown-menu-custom.show {
        display: block;
    }

    .dropdown-item-custom {
        color: #fff !important;
        padding: 10px 15px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        border-bottom: 1px solid rgba(187, 131, 31, 0.1);
        text-decoration: none !important;
        font-size: 13px;
        cursor: pointer;
        background: transparent;
        border-top: none;
        border-left: none;
        border-right: none;
        width: 100%;
    }

    .dropdown-item-custom:last-child {
        border-bottom: none;
    }

    .dropdown-item-custom:hover {
        background: rgba(187, 131, 31, 0.2);
        color: #d4a853 !important;
    }

    .dropdown-item-custom i {
        width: 16px;
        text-align: center;
    }

    .btn-group-custom {
        position: relative;
        display: inline-block;
    }
</style>

<section class="contact-sec profile">
    
        <div class="row">
            <div class="admin-profile">
                <h2 class="grd-title">Booking List</h2>

                <!-- Search Bar -->
                <form method="GET" action="{{ route('user.booking.order') }}" class="mb-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search bookings..." class="form-control" />
                    <button type="submit" class="theme-btn1 mt-2">Search</button>
                </form>

                <div class="overflow-x-auto mt-4 ">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>City</th>
                                <th>State</th>
                                <th>Service</th>
                                <th>Service Type</th>
                                <th>Time Slot</th>
                                <th>Status</th>
                                <th>Payment Status</th>
                                <th>Paid Date</th>
                                <th>Message</th>
                                <th>Price</th>
                                <th>Created at</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                           
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>{{$order->first_name}}</td>
                                        <td>{{$order->last_name}}</td>
                                        <td>{{$order->email}}</td>
                                        <td>{{$order->phone}}</td>
                                        <td>{{$order->city}}</td>
                                        <td>{{$order->state}}</td>
                                        <td>{{$order->service->name ?? 'N/A'}}</td>
                                        <td>{{$order->service_type ?? 'N/A'}}</td>
                                        <td>{{$order->time_slot}}</td>
                                        <td>{{$order->status}}</td>
                                        <td>{{$order->payment_status}}</td>
                                        <td>{{($order->paid_date != '') ? $order->paid_date : 'Not Define'}}</td>
                                        <td>
                                            @if($order->status === 'approved' && $order->payment_status === 'paid')
                                                <span class="text-success">✅ Your booking is confirmed!</span>
                                            @elseif($order->status === 'approved' && $order->payment_status === 'unpaid')
                                                <span class="text-warning">💰 Please complete the payment to confirm.</span>
                                            
                                            @elseif($order->status === 'pending' && $order->payment_status === 'paid')
                                                <span class="text-info">🔄 Payment received, waiting for approval.</span>
                                            @elseif($order->status === 'pending' && $order->payment_status === 'unpaid')
                                                <span class="text-danger">❗ Payment required & approval pending.</span>
                                        
                                            @elseif($order->status === 'assigned' && $order->payment_status === 'paid')
                                                <span class="text-primary">📌 Assigned to a professional, stay tuned!</span>
                                            @elseif($order->status === 'assigned' && $order->payment_status === 'unpaid')
                                                <span class="text-warning">💰 Assigned, but payment is still pending.</span>
                                        
                                            @elseif($order->status === 'cancelled' && $order->payment_status === 'paid')
                                                @if($order->refundRequest && $order->refundRequest->status === 'approved')
                                                    <span class="text-success">✅ Refund approved and processed.</span>
                                                @elseif($order->refundRequest && $order->refundRequest->status === 'rejected')
                                                    <span class="text-danger">❌ Refund request rejected.</span>
                                                @elseif($order->price > 0)
                                                    <span class="text-danger">❌ Booking cancelled, refund process initiated.</span>
                                                @else
                                                    <span class="text-danger">❌ Booking cancelled successfully.</span>
                                                @endif
                                            @elseif($order->status === 'cancelled' && $order->payment_status === 'unpaid')
                                                <span class="text-danger">❌ Booking cancelled, no payment received.</span>
                                        
                                            @elseif($order->refundRequest && $order->refundRequest->status === 'pending')
                                                <span class="text-warning">⏳ Refund request received, waiting for approval.</span>
                                            @else
                                                <span class="text-muted">⚠ Unknown status, please contact support.</span>
                                            @endif
                                        </td>
                                        
                                        
                                        <td>{{$order->price}}</td>
                                        <td>{{$order->created_at}}</td>
                                        <td>
                                        @php
    $bookingDate = \Carbon\Carbon::parse($order->time_slot);
    $today = \Carbon\Carbon::now();
    $daysDiff = $today->diffInDays($bookingDate, false); 
                                                
                                            @endphp
                                            
                                            @if($order->status === 'cancelled')
                                                <span class="text-danger">Cancelled</span>
                                            
                                            @elseif($order->payment_status !== 'paid')
                                                <button class="btn btn-secondary" disabled title="Payment not completed">No Action</button>
                                            
                                            @elseif($order->status !== 'approved')
                                                <button class="btn btn-secondary" disabled title="Order not approved yet">No Action</button>
                                            
                                            @else
                                                @php
                                                    $rescheduledCount = $order->rescheduled_count ?? 0;
                                                    $canRescheduleOrRefund = $rescheduledCount < 1;
                                                @endphp
                                                
                                                @if($order->refundRequest && $order->refundRequest->status === 'pending')
                                                    <span class="text-warning"><i class="fa fa-clock"></i> Waiting for Admin</span>
                                                @elseif($canRescheduleOrRefund)
                                                    <div class="btn-group-custom dropdown">
                                                        <button type="button" class="action-btn" onclick="toggleLocalDropdown(this)">
                                                            <i class="fas fa-tasks"></i> Manage <i class="fas fa-caret-down"></i>
                                                        </button>
                                                        <div class="dropdown-menu-custom">
                                                            <button 
                                                                type="button" 
                                                                class="dropdown-item-custom openCancelModal"
                                                                data-toggle="modal" 
                                                                data-target="#cancelRescheduleModal"
                                                                data-booking-id="{{ $order->id }}"
                                                                data-booking-date="{{ $bookingDate->format('Y-m-d H:i:s') }}"
                                                                data-rescheduled-count="{{ $rescheduledCount }}">
                                                                <i class="fa fa-calendar-times"></i> Cancel / Reschedule
                                                            </button>
                                                            
                                                            @if($daysDiff >= 2 && $order->price > 0)
                                                                <button 
                                                                    type="button" 
                                                                    class="dropdown-item-custom openWithdrawModal"
                                                                    data-toggle="modal" 
                                                                    data-target="#withdrawalModal"
                                                                    data-booking-id="{{ $order->id }}"
                                                                    data-amount="{{ $order->price }}" 
                                                                    data-booking_timeslot="{{ $order->time_slot }}">
                                                                    <i class="fa fa-money-bill-wave"></i> Withdrawal Inquiry
                                                                </button>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="text-warning" title="This booking has already been rescheduled once. No further reschedule or refund allowed.">
                                                        <i class="fa fa-info-circle"></i> Already Rescheduled
                                                    </span>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach

                               
                           
                           
                        </tbody>
                    </table>
                </div>
                <!-- Pagination Links -->
                <div class="mt-3 pagination">
                    {{ $orders->links() }}
                </div>

            </div>
        </div>
 
</section>

<!-- Cancel/Reschedule Modal -->
<div class="modal" id="cancelRescheduleModal" tabindex="-1" role="dialog" aria-labelledby="cancelRescheduleModalLabel" aria-hidden="true" style="display: none;">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cancelRescheduleModalLabel">
          <i class="fa fa-calendar-times"></i> Cancel or Reschedule Booking
        </h5>
        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close" onclick="closeCancelModal()">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <!-- Booking Information -->
        <div class="info-section">
          <h6><i class="fa fa-clock"></i> Booking Information</h6>
          <p>
            <strong>Current Booking Date:</strong> <span id="currentBookingDate" style="color: #d4a853; font-weight: 600;"></span>
          </p>
        </div>

        <!-- Policy Note -->
        <div class="info-section" style="background: rgba(187, 131, 31, 0.15); border-left-color: #d4a853;">
          <p style="font-size: 15px; color: rgba(255, 255, 255, 0.9); margin-bottom: 0;">
            <i class="fa fa-info-circle" style="color: #d4a853;"></i> 
            <strong style="color: #d4a853; min-width: auto; display: inline-block;">Note:</strong> Upon cancellation, you may request a refund or reschedule the session once within the next 7 days.
          </p>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
          <button type="button" class="btn-reschedule" id="rescheduleBtn">
            <i class="fa fa-calendar"></i> Reschedule
          </button>
          <button type="button" class="btn-reject" id="cancelBtn">
            <i class="fa fa-times-circle"></i> Cancel
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Reschedule Modal -->
<div class="modal" id="rescheduleModal" tabindex="-1" role="dialog" aria-labelledby="rescheduleModalLabel" aria-hidden="true" style="display: none;">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="rescheduleModalLabel">
          <i class="fa fa-calendar-alt"></i> Reschedule Booking
        </h5>
        <button type="button" class="close close-btn" data-dismiss="modal" aria-label="Close" onclick="closeRescheduleModal()">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="rescheduleForm">
          <input type="hidden" id="rescheduleBookingId" name="booking_id">
          
          <!-- Original Booking Info -->
          <div class="info-section">
            <h6><i class="fa fa-calendar-check"></i> Current Booking Information</h6>
            <p>
              <strong>Original Booking Date:</strong> <span id="originalBookingDate" style="color: #d4a853; font-weight: 600;"></span>
            </p>
            <p style="font-size: 13px; color: rgba(255, 255, 255, 0.7); margin-top: 10px;">
              <i class="fa fa-info-circle"></i> You can reschedule this booking to a new date within 7 days from the original booking date.
            </p>
          </div>
          
          <!-- New Booking Details -->
          <div class="info-section" style="background: rgba(187, 131, 31, 0.15);">
            <h6><i class="fa fa-calendar-alt"></i> New Booking Details</h6>
            
            <div class="row" style="margin-top: 15px;">
              <div class="col-md-6">
                <label for="rescheduleDate" style="color: #d4a853; font-weight: 600; margin-bottom: 10px; display: block;">
                  <i class="fa fa-calendar"></i> Select New Date
                </label>
                <input type="date" class="form-control-custom" id="rescheduleDate" name="new_date" required>
                <small style="color: rgba(255, 255, 255, 0.6); font-size: 12px; margin-top: 5px; display: block;">
                  Must be within 7 days from original date
                </small>
              </div>
              
              <div class="col-md-6">
                <label for="rescheduleTime" style="color: #d4a853; font-weight: 600; margin-bottom: 10px; display: block;">
                  <i class="fa fa-clock"></i> Select New Time
                </label>
                <select class="form-control-custom" id="rescheduleTime" name="new_time" required>
                  <option value="">Select a time slot</option>
                </select>
                <small style="color: rgba(255, 255, 255, 0.6); font-size: 12px; margin-top: 5px; display: block;">
                  Available: 8 AM - 10 PM
                </small>
              </div>
            </div>
          </div>
          
          <div id="rescheduleError" class="alert alert-danger" style="display:none; background: rgba(220, 53, 69, 0.2); border: 1px solid #dc3545; color: #fff; padding: 12px; border-radius: 5px; margin-top: 15px;"></div>
        </form>
      </div>
      <div class="modal-footer" style="border-top: 2px solid #bb831f; padding: 20px;">
        <button type="button" class="btn btn-secondary" onclick="closeRescheduleModal()" style="background: rgba(255, 255, 255, 0.1); border: 1px solid #bb831f; color: #fff; padding: 10px 25px; border-radius: 5px;">
          <i class="fa fa-times"></i> Cancel
        </button>
        <button type="button" class="btn-reschedule" id="submitRescheduleBtn">
          <i class="fa fa-check-circle"></i> Reschedule Booking
        </button>
      </div>
    </div>
  </div>
</div>

<div class="modal" id="withdrawalModal" tabindex="-1" role="dialog" aria-labelledby="withdrawalModalLabel" aria-hidden="true" style="display: none;">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="withdrawalModalLabel">
          <i class="fa fa-money-bill-wave"></i> Withdrawal Request
        </h5>
        <button type="button" class="close close-btn" onclick="closeWithdrawalModal()">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <!-- Booking Information -->
        <div class="info-section">
          <h6><i class="fa fa-info-circle"></i> Booking Information</h6>
          <p><strong>Amount:</strong> <span id="withdrawAmount" style="color: #d4a853; font-weight: 600; font-size: 18px;"></span></p>
          <p><strong>Booking Time:</strong> <span id="withdrawTime" style="color: #d4a853;"></span></p>
        </div>

        <div class="info-section" style="background: rgba(187, 131, 31, 0.15); border-left-color: #d4a853;">
          <p style="font-size: 15px; color: rgba(255, 255, 255, 0.9); margin-bottom: 0;">
            <i class="fa fa-info-circle" style="color: #d4a853;"></i> 
            <strong style="color: #d4a853; min-width: auto; display: inline-block;">Note:</strong> This request will be sent to the admin for final approval. You will be notified once your request is reviewed.
          </p>
        </div>

        <form id="withdrawalForm">
          <input type="hidden" id="withdrawalBookingId" name="booking_id">
          <div class="form-group">
            <label for="reason" style="color: #d4a853; font-weight: 600; margin-bottom: 10px; display: block;">
              <i class="fa fa-comment"></i> Why do you want a refund?
            </label>
            <textarea class="form-control-custom" id="reason" name="reason" rows="4" required placeholder="Enter your reason for withdrawal (minimum 10 characters)"></textarea>
            <small style="color: rgba(255, 255, 255, 0.6); font-size: 13px; margin-top: 5px; display: block;">
              Please provide a detailed reason for your refund request.
            </small>
          </div>
        </form>
      </div>

      <div class="modal-footer" style="border-top: 2px solid #bb831f; padding: 20px;">
        <button type="button" class="btn btn-secondary" onclick="closeWithdrawalModal()" style="background: rgba(255, 255, 255, 0.1); border: 1px solid #bb831f; color: #fff; padding: 10px 25px; border-radius: 5px;">
          <i class="fa fa-times"></i> Cancel
        </button>
        <button type="button" class="btn-reschedule" id="submitWithdrawalBtn">
          <i class="fa fa-paper-plane"></i> Send Withdrawal Request
        </button>
      </div>

    </div>
  </div>
</div>



@include('user-layout.footer')
<!-- Bootstrap 4 CSS with Integrity -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

<!-- jQuery 3.6.0 with Integrity -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

<!-- Bootstrap Bundle JS with Integrity -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
<script>
    function toggleLocalDropdown(button) {
        const dropdown = button.nextElementSibling;
        const isOpen = dropdown.classList.contains('show');
        
        // Close all other dropdowns
        document.querySelectorAll('.dropdown-menu-custom').forEach(menu => {
            menu.classList.remove('show');
        });

        if (!isOpen) {
            dropdown.classList.add('show');
        }
    }

    // Hide dropdown when clicking outside
    document.addEventListener('click', function (event) {
        if (!event.target.closest('.btn-group-custom')) {
            document.querySelectorAll('.dropdown-menu-custom').forEach(menu => {
                menu.classList.remove('show');
            });
        }
    });

$(document).ready(function() {
    let currentBookingId = null;
    let maxRescheduleDate = null;
    let originalBookingDate = null;

    // Withdrawal Modal
    $(document).on("click", ".openWithdrawModal", function() {
        let amount = $(this).data("amount");
        let timeSlot = $(this).data("booking_timeslot");
        let bookingId = $(this).data("booking-id");

        $("#withdrawAmount").text("$" + amount);
        $("#withdrawTime").text(timeSlot);
        $("#withdrawalBookingId").val(bookingId);
        openWithdrawalModal();
    });

    // Submit Withdrawal Request
    $("#submitWithdrawalBtn").on("click", function() {
        let form = $("#withdrawalForm");
        let bookingId = $("#withdrawalBookingId").val();
        let reason = $("#reason").val();

        if (!reason || reason.length < 10) {
            alert('Please provide a detailed reason (minimum 10 characters)');
            return;
        }

        $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Submitting...');

        $.ajax({
            url: '{{ route("user.booking.withdrawal-request", ":id") }}'.replace(':id', bookingId),
            method: 'POST',
            data: {
                reason: reason,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    closeWithdrawalModal();
                    location.reload();
                }
            },
            error: function(xhr) {
                let errorMsg = 'Error submitting withdrawal request.';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMsg = xhr.responseJSON.error;
                }
                alert(errorMsg);
                $("#submitWithdrawalBtn").prop('disabled', false).html('<i class="fa fa-paper-plane"></i> Send Withdrawal Request');
            }
        });
    });

    // Cancel/Reschedule Modal
    $(document).on("click", ".openCancelModal", function() {
        currentBookingId = $(this).data("booking-id");
        let bookingDate = $(this).data("booking-date");
        let rescheduledCount = $(this).data("rescheduled-count") || 0;

        $("#currentBookingDate").text(new Date(bookingDate).toLocaleString());
        
        // Check if already rescheduled
        if (rescheduledCount >= 1) {
            $("#rescheduleBtn").prop('disabled', true).html('<i class="fa fa-calendar"></i> Already Rescheduled');
            $("#rescheduleBtn").attr('title', 'This booking has already been rescheduled once');
            $("#rescheduleBtn").css('opacity', '0.6').css('cursor', 'not-allowed');
        } else {
            $("#rescheduleBtn").prop('disabled', false).html('<i class="fa fa-calendar"></i> Reschedule');
            $("#rescheduleBtn").removeAttr('title');
            $("#rescheduleBtn").css('opacity', '1').css('cursor', 'pointer');
        }
        
        // Show modal
        openCancelModal();
    });

    // Modal open/close functions - Exposed to global scope for onclick handlers
    window.openCancelModal = function() {
        var modal = document.getElementById('cancelRescheduleModal');
        if (!modal) {
            console.error('Cancel modal element not found in DOM');
            alert('Error loading modal. Please refresh the page.');
            return;
        }
        modal.style.display = 'block';
        modal.classList.add('show');
        document.body.classList.add('modal-open');
        document.body.style.overflow = 'hidden';
    };

    window.closeCancelModal = function() {
        var modal = document.getElementById('cancelRescheduleModal');
        if (!modal) return;
        
        modal.style.display = 'none';
        modal.classList.remove('show');
        
        // Remove any modal backdrops
        var backdrop = document.querySelector('.modal-backdrop');
        if (backdrop) backdrop.remove();
        
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        document.body.style.pointerEvents = '';
    };

    window.openRescheduleModal = function() {
        var modal = document.getElementById('rescheduleModal');
        if (!modal) {
            console.error('Reschedule modal element not found in DOM');
            alert('Error loading modal. Please refresh the page.');
            return;
        }
        modal.style.display = 'block';
        modal.classList.add('show');
        document.body.classList.add('modal-open');
        document.body.style.overflow = 'hidden';
    };

    window.closeRescheduleModal = function() {
        var modal = document.getElementById('rescheduleModal');
        if (!modal) return;
        
        modal.style.display = 'none';
        modal.classList.remove('show');
        
        // Remove any modal backdrops
        var backdrop = document.querySelector('.modal-backdrop');
        if (backdrop) backdrop.remove();
        
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        document.body.style.pointerEvents = '';
        
        resetModals();
    };

    window.closeWithdrawalModal = function() {
        var modal = document.getElementById('withdrawalModal');
        if (!modal) return;
        
        // Hide modal
        modal.style.display = 'none';
        modal.classList.remove('show');
        
        // Remove modal backdrop (if exists)
        var backdrop = document.querySelector('.modal-backdrop');
        if (backdrop) {
            backdrop.remove();
        }
        
        // Restore body state
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        
        // Reset form
        var form = document.getElementById('withdrawalForm');
        if (form) form.reset();
        
        // Re-enable page interactions
        document.body.style.pointerEvents = '';
    };

    window.openWithdrawalModal = function() {
        var modal = document.getElementById('withdrawalModal');
        if (!modal) {
            console.error('Withdrawal modal element not found in DOM');
            alert('Error loading modal. Please refresh the page.');
            return;
        }
        modal.style.display = 'block';
        modal.classList.add('show');
        document.body.classList.add('modal-open');
        document.body.style.overflow = 'hidden';
    };

    // Reschedule Button Click
    $("#rescheduleBtn").on("click", function() {
        if ($(this).prop('disabled')) return;
        
        closeCancelModal();
        
        // Get booking info
        $.ajax({
            url: '{{ route("user.booking.cancel-info", ":id") }}'.replace(':id', currentBookingId),
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    originalBookingDate = new Date(response.bookingDateTime);
                    maxRescheduleDate = response.maxRescheduleDate;
                    
                    // Set min and max dates for date picker
                    let today = new Date().toISOString().split('T')[0];
                    let maxDate = maxRescheduleDate;
                    
                    $("#rescheduleDate").attr('min', today);
                    $("#rescheduleDate").attr('max', maxDate);
                    $("#rescheduleDate").val('');
                    $("#rescheduleTime").html('<option value="">Select a time slot</option>');
                    $("#originalBookingDate").text(originalBookingDate.toLocaleString());
                    $("#rescheduleBookingId").val(currentBookingId);
                    $("#rescheduleError").hide();
                    
                    openRescheduleModal();
                }
            },
            error: function(xhr) {
                alert('Error loading booking information. Please try again.');
            }
        });
    });

    // Cancel Button Click
    $("#cancelBtn").on("click", function() {
        if (!confirm('Are you sure you want to cancel this booking? This action cannot be undone.')) {
            return;
        }

        $.ajax({
            url: '{{ route("user.booking.cancel", ":id") }}'.replace(':id', currentBookingId),
            method: 'POST',
            data: {
                action: 'cancel',
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    closeCancelModal();
                    location.reload();
                }
            },
            error: function(xhr) {
                let errorMsg = 'Error cancelling booking (Status: ' + xhr.status + ').';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMsg += '\n' + xhr.responseJSON.error;
                } else if (xhr.responseText) {
                    errorMsg += '\n' + xhr.responseText.substring(0, 100);
                }
                alert(errorMsg);
            }
        });
    });

    // Date change - load available time slots
    $("#rescheduleDate").on("change", function() {
        let selectedDate = $(this).val();
        if (!selectedDate || !currentBookingId) return;

        $("#rescheduleTime").html('<option value="">Loading...</option>');

        $.ajax({
            url: '{{ route("user.booking.available-slots", ":id") }}'.replace(':id', currentBookingId),
            method: 'GET',
            data: {
                date: selectedDate
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success && response.slots.length > 0) {
                    let options = '<option value="">Select a time slot</option>';
                    response.slots.forEach(function(slot) {
                        options += '<option value="' + slot.value + '">' + slot.label + '</option>';
                    });
                    $("#rescheduleTime").html(options);
                } else {
                    $("#rescheduleTime").html('<option value="">No available slots for this date</option>');
                }
            },
            error: function(xhr) {
                let errorMsg = 'Error loading time slots.';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMsg = xhr.responseJSON.error;
                }
                $("#rescheduleTime").html('<option value="">Error loading slots</option>');
                $("#rescheduleError").text(errorMsg).show();
            }
        });
    });

    // Submit Reschedule
    $("#submitRescheduleBtn").on("click", function() {
        let form = $("#rescheduleForm");
        let selectedDate = $("#rescheduleDate").val();
        let selectedTime = $("#rescheduleTime").val();

        if (!selectedDate || !selectedTime) {
            $("#rescheduleError").text('Please select both date and time').show();
            return;
        }

        // Parse the selected time - format is "Y-m-d H:i", extract time part
        let timeOnly = '';
        if (selectedTime.includes(' ')) {
            let parts = selectedTime.split(' ');
            timeOnly = parts[1] || parts[0]; // Get time part (H:i)
        } else {
            timeOnly = selectedTime;
        }

        $(this).prop('disabled', true).text('Processing...');

        $.ajax({
            url: '{{ route("user.booking.reschedule", ":id") }}'.replace(':id', currentBookingId),
            method: 'POST',
            data: {
                new_date: selectedDate,
                new_time: timeOnly,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    closeRescheduleModal();
                    location.reload();
                }
            },
            error: function(xhr) {
                let errorMsg = 'Error rescheduling booking.';
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMsg = xhr.responseJSON.error;
                }
                $("#rescheduleError").text(errorMsg).show();
                $("#submitRescheduleBtn").prop('disabled', false).text('Reschedule Booking');
            }
        });
    });

    // Close modals when clicking outside
    window.onclick = function(event) {
        var cancelModal = document.getElementById('cancelRescheduleModal');
        var rescheduleModal = document.getElementById('rescheduleModal');
        var withdrawalModal = document.getElementById('withdrawalModal');
        if (event.target == cancelModal) {
            closeCancelModal();
        }
        if (event.target == rescheduleModal) {
            closeRescheduleModal();
        }
        if (event.target == withdrawalModal) {
            closeWithdrawalModal();
        }
    }

    // Reset modals on close
    function resetModals() {
        currentBookingId = null;
        maxRescheduleDate = null;
        originalBookingDate = null;
        var form = document.getElementById('rescheduleForm');
        if (form) form.reset();
        $("#rescheduleError").hide();
        $("#submitRescheduleBtn").prop('disabled', false).html('<i class="fa fa-check-circle"></i> Reschedule Booking');
    }

    // Diagnostic check
    console.log('jQuery loaded:', typeof $ !== 'undefined');
    console.log('Bootstrap loaded:', typeof $.fn.modal !== 'undefined');
    console.log('Modals found:', {
        cancel: !!document.getElementById('cancelRescheduleModal'),
        reschedule: !!document.getElementById('rescheduleModal'),
        withdrawal: !!document.getElementById('withdrawalModal')
    });
});
</script>
</script>