<?php
$obj = new connect();

// Get all bookings (hourly)
$sql_bookings = "SELECT b.id, b.start_time, b.end_time, b.status, b.notes, b.total_price,
                 f.name as field_name, u.name as customer_name, u.phone, b.fieldid, b.userid
                 FROM booking b 
                 JOIN field f ON b.fieldid = f.id
                 JOIN user u ON b.userid = u.id
                 ORDER BY b.start_time DESC";
$bookings = $obj->getdata($sql_bookings);

// Get all contracts
$sql_contracts = "SELECT c.id, c.start_date, c.end_date, c.payment_status, c.notes, c.total_price,
                  f.name as field_name, u.name as customer_name, u.phone, c.fieldid, c.user_contact_id
                  FROM contract c
                  JOIN field f ON c.fieldid = f.id
                  JOIN user u ON c.user_contact_id = u.id
                  ORDER BY c.start_date DESC";
$contracts = $obj->getdata($sql_contracts);

// Get all fields for dropdown
$sql_fields = "SELECT id, name FROM field ORDER BY name";
$fields = $obj->getdata($sql_fields);

// Get all users for dropdown
$sql_users = "SELECT id, name, phone FROM user WHERE role = 'customer' ORDER BY name";
$users = $obj->getdata($sql_users);
?>

<!-- Calendar Styles -->
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/vi.js'></script>

<style>
    .fc {
        --fc-border-color: #e5e7eb;
        --fc-button-bg-color: #32C36C;
        --fc-button-border-color: #32C36C;
        --fc-button-hover-bg-color: #2aa65b;
        --fc-button-hover-border-color: #2aa65b;
        --fc-button-active-bg-color: #2aa65b;
        --fc-today-bg-color: #e8fff0;
    }
    .fc-event {
        cursor: pointer;
        border-radius: 4px;
        padding: 2px 4px;
        margin: 2px 0;
    }
    .booking-hourly {
        background: linear-gradient(45deg, #FF6B6B, #FF8E8E) !important;
        border-color: #FF6B6B !important;
        color: white !important;
    }
    .booking-contract {
        background: linear-gradient(45deg, #4ECDC4, #45B7AF) !important;
        border-color: #4ECDC4 !important;
        color: white !important;
    }
    .status-pending {
        opacity: 0.8;
        background: linear-gradient(45deg, #FFD93D, #FFE169) !important;
        border-color: #FFD93D !important;
        color: #333 !important;
    }
    .status-rejected {
        background: linear-gradient(45deg, #6C757D, #495057) !important;
        border-color: #6C757D !important;
        color: white !important;
    }
    #calendar {
        background: white;
        padding: 20px;
        border-radius: 15px;
        box-shadow: 0 0 20px rgba(0,0,0,0.05);
    }
    .fc-toolbar-title {
        font-size: 1.5rem !important;
        font-weight: 600 !important;
        color: #32C36C;
    }
    .fc-button {
        box-shadow: 0 2px 4px rgba(0,0,0,0.1) !important;
    }
    .modal-content {
        border: none;
        border-radius: 15px;
    }
    .modal-header {
        background: #32C36C;
        color: white;
        border-radius: 15px 15px 0 0;
    }
    .modal-body {
        padding: 25px;
    }
    .info-row {
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    .info-label {
        font-weight: 600;
        color: #32C36C;
        margin-right: 10px;
        min-width: 140px;
        display: inline-block;
    }
    .calendar-legend {
        margin: 20px 0;
        padding: 15px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }
    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 15px;
        border-radius: 30px;
        background: #f8f9fa;
    }
    .legend-color {
        width: 24px;
        height: 24px;
        border-radius: 6px;
    }
    .page-title {
        color:rgb(0, 153, 61);
        font-weight: 700;
        margin-bottom: 1.5rem;
        position: relative;
        padding-left: 15px;
    }
    .page-title:before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: #32C36C;
        border-radius: 2px;
    }
    .btn-close {
        color: white;
    }
    .fc-day-today {
        background: var(--fc-today-bg-color) !important;
    }
    @media (max-width: 768px) {
        .calendar-legend {
            flex-direction: column;
            gap: 10px;
        }
        .legend-item {
            width: 100%;
        }
    }
    .modal-footer {
        border-top: 1px solid #eee;
        padding: 15px 25px;
    }
    .btn-action {
        padding: 8px 20px;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s;
    }
    .btn-delete {
        background: #dc3545;
        color: white;
        border: none;
    }
    .btn-delete:hover {
        background: #bb2d3b;
        color: white;
    }
    .btn-edit {
        background: #ffc107;
        color: #000;
        border: none;
    }
    .btn-edit:hover {
        background: #ffca2c;
        color: #000;
    }
    .btn-add {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 60px;
        height: 60px;
        border-radius: 30px;
        background: #32C36C;
        color: white;
        border: none;
        font-size: 24px;
        box-shadow: 0 4px 12px rgba(50, 195, 108, 0.3);
        transition: all 0.3s;
        z-index: 1000;
    }
    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(50, 195, 108, 0.4);
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-label {
        font-weight: 500;
        color: #32C36C;
        margin-bottom: 8px;
    }
    .form-control {
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        padding: 10px 15px;
    }
    .form-control:focus {
        border-color: #32C36C;
        box-shadow: 0 0 0 3px rgba(50, 195, 108, 0.1);
    }
</style>

<!-- Add Booking Button -->
<button class="btn-add" data-bs-toggle="modal" data-bs-target="#addBookingModal">
    <i class="bi bi-plus"></i>
</button>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="page-title">QUẢN LÝ LỊCH ĐẶT SÂN</h2>
            <div class="calendar-legend">
                <div class="legend-item">
                    <div class="legend-color booking-hourly"></div>
                    <span>Đặt theo giờ</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color booking-contract"></div>
                    <span>Đặt theo hợp đồng</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color status-pending"></div>
                    <span>Chờ xác nhận</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color status-rejected"></div>
                    <span>Đã từ chối</span>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div id="calendar"></div>
        </div>
    </div>
</div>

<!-- View/Edit/Delete Modal -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eventModalLabel">Chi tiết đặt sân</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="eventModalBody">
                <!-- Content will be dynamically inserted here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-action btn-edit" id="editBookingBtn">
                    <i class="bi bi-pencil-square"></i> Sửa
                </button>
                <button type="button" class="btn btn-action btn-delete" id="deleteBookingBtn">
                    <i class="bi bi-trash"></i> Xóa
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Add Booking Modal -->
<div class="modal fade" id="addBookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Thêm lịch đặt sân</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addBookingForm">
                    <div class="form-group">
                        <label class="form-label">Loại đặt sân</label>
                        <select class="form-control" id="bookingType" name="bookingType" required>
                            <option value="hourly">Đặt theo giờ</option>
                            <option value="contract">Đặt theo hợp đồng</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Sân</label>
                        <select class="form-control" id="fieldId" name="fieldId" required>
                            <?php foreach($fields as $field): ?>
                            <option value="<?= $field['id'] ?>"><?= $field['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Khách hàng</label>
                        <select class="form-control" id="userId" name="userId" required>
                            <?php foreach($users as $user): ?>
                            <option value="<?= $user['id'] ?>"><?= $user['name'] ?> (<?= $user['phone'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div id="hourlyFields">
                        <div class="form-group">
                            <label class="form-label">Ngày</label>
                            <input type="date" class="form-control" id="bookingDate" name="bookingDate">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Giờ bắt đầu</label>
                            <input type="time" class="form-control" id="startTime" name="startTime">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Giờ kết thúc</label>
                            <input type="time" class="form-control" id="endTime" name="endTime">
                        </div>
                    </div>

                    <div id="contractFields" style="display: none;">
                        <div class="form-group">
                            <label class="form-label">Ngày bắt đầu</label>
                            <input type="date" class="form-control" id="startDate" name="startDate">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ngày kết thúc</label>
                            <input type="date" class="form-control" id="endDate" name="endDate">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Ghi chú</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-primary" id="saveBookingBtn">Lưu</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Booking Modal -->
<div class="modal fade" id="editBookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Sửa lịch đặt sân</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editBookingForm">
                    <input type="hidden" id="editBookingId" name="editBookingId">
                    <input type="hidden" id="editBookingType" name="editBookingType">
                    
                    <div class="form-group">
                        <label class="form-label">Sân</label>
                        <select class="form-control" id="editFieldId" name="editFieldId" required>
                            <?php foreach($fields as $field): ?>
                            <option value="<?= $field['id'] ?>"><?= $field['name'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Khách hàng</label>
                        <select class="form-control" id="editUserId" name="editUserId" required>
                            <?php foreach($users as $user): ?>
                            <option value="<?= $user['id'] ?>"><?= $user['name'] ?> (<?= $user['phone'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div id="editHourlyFields">
                        <div class="form-group">
                            <label class="form-label">Ngày</label>
                            <input type="date" class="form-control" id="editBookingDate" name="editBookingDate">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Giờ bắt đầu</label>
                            <input type="time" class="form-control" id="editStartTime" name="editStartTime">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Giờ kết thúc</label>
                            <input type="time" class="form-control" id="editEndTime" name="editEndTime">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Trạng thái</label>
                            <select class="form-control" id="editStatus" name="editStatus">
                                <option value="Chờ xác nhận">Chờ xác nhận</option>
                                <option value="Đã xác nhận">Đã xác nhận</option>
                                <option value="Từ chối">Từ chối</option>
                            </select>
                        </div>
                    </div>

                    <div id="editContractFields" style="display: none;">
                        <div class="form-group">
                            <label class="form-label">Ngày bắt đầu</label>
                            <input type="date" class="form-control" id="editStartDate" name="editStartDate">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ngày kết thúc</label>
                            <input type="date" class="form-control" id="editEndDate" name="editEndDate">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Trạng thái thanh toán</label>
                            <select class="form-control" id="editPaymentStatus" name="editPaymentStatus">
                                <option value="Chưa thanh toán">Chưa thanh toán</option>
                                <option value="Đã thanh toán">Đã thanh toán</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Ghi chú</label>
                        <textarea class="form-control" id="editNotes" name="editNotes" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-primary" id="updateBookingBtn">Cập nhật</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentEvent = null;
    const events = [];
    
    // Add hourly bookings
    <?php foreach($bookings as $booking): ?>
    events.push({
        id: 'booking_<?= $booking['id'] ?>',
        title: '<?= $booking['field_name'] ?> - <?= $booking['customer_name'] ?>',
        start: '<?= $booking['start_time'] ?>',
        end: '<?= $booking['end_time'] ?>',
        className: 'booking-hourly' + '<?= $booking['status'] == "Chờ xác nhận" ? " status-pending" : 
                                    ($booking['status'] == "Từ chối" ? " status-rejected" : "") ?>',
        extendedProps: {
            type: 'hourly',
            id: <?= $booking['id'] ?>,
            fieldId: <?= $booking['fieldid'] ?>,
            userId: <?= $booking['userid'] ?>,
            fieldName: '<?= $booking['field_name'] ?>',
            customerName: '<?= $booking['customer_name'] ?>',
            customerPhone: '<?= $booking['phone'] ?>',
            status: '<?= $booking['status'] ?>',
            notes: '<?= $booking['notes'] ?>',
            totalPrice: '<?= number_format($booking['total_price']) ?> VND',
            startTime: '<?= date('H:i d/m/Y', strtotime($booking['start_time'])) ?>',
            endTime: '<?= date('H:i d/m/Y', strtotime($booking['end_time'])) ?>',
            rawStartTime: '<?= $booking['start_time'] ?>',
            rawEndTime: '<?= $booking['end_time'] ?>'
        }
    });
    <?php endforeach; ?>

    // Add contract bookings
    <?php foreach($contracts as $contract): ?>
    events.push({
        id: 'contract_<?= $contract['id'] ?>',
        title: '<?= $contract['field_name'] ?> - <?= $contract['customer_name'] ?> (HĐ)',
        start: '<?= $contract['start_date'] ?>',
        end: '<?= $contract['end_date'] ?>',
        className: 'booking-contract',
        extendedProps: {
            type: 'contract',
            id: <?= $contract['id'] ?>,
            fieldId: <?= $contract['fieldid'] ?>,
            userId: <?= $contract['user_contact_id'] ?>,
            fieldName: '<?= $contract['field_name'] ?>',
            customerName: '<?= $contract['customer_name'] ?>',
            customerPhone: '<?= $contract['phone'] ?>',
            paymentStatus: '<?= $contract['payment_status'] ?>',
            notes: '<?= $contract['notes'] ?>',
            totalPrice: '<?= number_format($contract['total_price']) ?> VND',
            startDate: '<?= date('d/m/Y', strtotime($contract['start_date'])) ?>',
            endDate: '<?= date('d/m/Y', strtotime($contract['end_date'])) ?>',
            rawStartDate: '<?= $contract['start_date'] ?>',
            rawEndDate: '<?= $contract['end_date'] ?>'
        }
    });
    <?php endforeach; ?>

    // Initialize calendar
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'vi',
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        buttonText: {
            today: 'Hôm nay',
            month: 'Tháng',
            week: 'Tuần',
            day: 'Ngày'
        },
        events: events,
        eventClick: function(info) {
            currentEvent = info.event;
            const props = currentEvent.extendedProps;
            let modalContent = '';

            if (props.type === 'hourly') {
                modalContent = `
                    <div class="info-row"><span class="info-label">Loại đặt sân:</span> Theo giờ</div>
                    <div class="info-row"><span class="info-label">Sân:</span> ${props.fieldName}</div>
                    <div class="info-row"><span class="info-label">Khách hàng:</span> ${props.customerName}</div>
                    <div class="info-row"><span class="info-label">Số điện thoại:</span> ${props.customerPhone}</div>
                    <div class="info-row"><span class="info-label">Thời gian bắt đầu:</span> ${props.startTime}</div>
                    <div class="info-row"><span class="info-label">Thời gian kết thúc:</span> ${props.endTime}</div>
                    <div class="info-row"><span class="info-label">Trạng thái:</span> ${props.status}</div>
                    <div class="info-row"><span class="info-label">Ghi chú:</span> ${props.notes || 'Không có'}</div>
                    <div class="info-row"><span class="info-label">Tổng tiền:</span> ${props.totalPrice}</div>
                `;
            } else {
                modalContent = `
                    <div class="info-row"><span class="info-label">Loại đặt sân:</span> Hợp đồng</div>
                    <div class="info-row"><span class="info-label">Sân:</span> ${props.fieldName}</div>
                    <div class="info-row"><span class="info-label">Khách hàng:</span> ${props.customerName}</div>
                    <div class="info-row"><span class="info-label">Số điện thoại:</span> ${props.customerPhone}</div>
                    <div class="info-row"><span class="info-label">Ngày bắt đầu:</span> ${props.startDate}</div>
                    <div class="info-row"><span class="info-label">Ngày kết thúc:</span> ${props.endDate}</div>
                    <div class="info-row"><span class="info-label">Trạng thái thanh toán:</span> ${props.paymentStatus}</div>
                    <div class="info-row"><span class="info-label">Ghi chú:</span> ${props.notes || 'Không có'}</div>
                    <div class="info-row"><span class="info-label">Tổng tiền:</span> ${props.totalPrice}</div>
                `;
            }

            document.getElementById('eventModalBody').innerHTML = modalContent;
            new bootstrap.Modal(document.getElementById('eventModal')).show();
        }
    });
    calendar.render();

    // Handle booking type change in add modal
    document.getElementById('bookingType').addEventListener('change', function() {
        const hourlyFields = document.getElementById('hourlyFields');
        const contractFields = document.getElementById('contractFields');
        
        if (this.value === 'hourly') {
            hourlyFields.style.display = 'block';
            contractFields.style.display = 'none';
        } else {
            hourlyFields.style.display = 'none';
            contractFields.style.display = 'block';
        }
    });

    // Handle save booking button click
    document.getElementById('saveBookingBtn').addEventListener('click', function() {
        const form = document.getElementById('addBookingForm');
        const bookingType = document.getElementById('bookingType').value;
        
        if(bookingType === 'hourly') {
            form.action = 'page/calendar/process.php';
            form.method = 'POST';
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'add_booking_hourly';
            input.value = '1';
            form.appendChild(input);
            form.submit();
        } else {
            form.action = 'page/calendar/process.php';
            form.method = 'POST';
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'add_contract';
            input.value = '1';
            form.appendChild(input);
            form.submit();
        }
    });

    // Handle edit button click
    document.getElementById('editBookingBtn').addEventListener('click', function() {
        if (!currentEvent) return;
        
        const props = currentEvent.extendedProps;
        const editModal = new bootstrap.Modal(document.getElementById('editBookingModal'));
        
        // Set common fields
        document.getElementById('editBookingId').value = props.id;
        document.getElementById('editBookingType').value = props.type;
        document.getElementById('editFieldId').value = props.fieldId;
        document.getElementById('editUserId').value = props.userId;
        document.getElementById('editNotes').value = props.notes || '';

        // Set type-specific fields
        if (props.type === 'hourly') {
            document.getElementById('editHourlyFields').style.display = 'block';
            document.getElementById('editContractFields').style.display = 'none';
            
            const startDate = new Date(props.rawStartTime);
            document.getElementById('editBookingDate').value = startDate.toISOString().split('T')[0];
            document.getElementById('editStartTime').value = startDate.toTimeString().slice(0, 5);
            document.getElementById('editEndTime').value = new Date(props.rawEndTime).toTimeString().slice(0, 5);
            document.getElementById('editStatus').value = props.status;
        } else {
            document.getElementById('editHourlyFields').style.display = 'none';
            document.getElementById('editContractFields').style.display = 'block';
            
            document.getElementById('editStartDate').value = props.rawStartDate;
            document.getElementById('editEndDate').value = props.rawEndDate;
            document.getElementById('editPaymentStatus').value = props.paymentStatus;
        }

        // Hide view modal and show edit modal
        bootstrap.Modal.getInstance(document.getElementById('eventModal')).hide();
        editModal.show();
    });

    // Handle delete button click
    document.getElementById('deleteBookingBtn').addEventListener('click', function() {
        if (!currentEvent) return;
        
        const props = currentEvent.extendedProps;
        if(confirm('Bạn có chắc chắn muốn xóa lịch này không?')) {
            window.location.href = `page/calendar/process.php?delete=1&id=${props.id}&type=${props.type}`;
        }
    });

    // Handle update booking button click
    document.getElementById('updateBookingBtn').addEventListener('click', function() {
        const form = document.getElementById('editBookingForm');
        const bookingType = document.getElementById('editBookingType').value;
        
        if(bookingType === 'hourly') {
            form.action = 'page/calendar/process.php';
            form.method = 'POST';
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'edit_booking';
            input.value = '1';
            form.appendChild(input);
            form.submit();
        } else {
            form.action = 'page/calendar/process.php';
            form.method = 'POST';
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'edit_contract';
            input.value = '1';
            form.appendChild(input);
            form.submit();
        }
    });
});
</script>