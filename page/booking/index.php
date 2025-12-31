    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
            <!-- Page Header Start -->

        <?php
            $obj = new connect();
            $sql_price = "SELECT price FROM price p JOIN field f ON p.fieldid = f.id WHERE f.id = $cate and unit = 'Giờ'";
            $result_price = $obj->getdata($sql_price);
            $price_per_hour = 0;
            if($result_price){
                $price_per_hour = $result_price[0]['price'];
            }
            $sql_price_day = "SELECT price FROM price p JOIN field f ON p.fieldid = f.id WHERE f.id = $cate AND unit = 'Ngày'";
            $result_price_day = $obj->getdata($sql_price_day);
            $price_per_day = $result_price_day ? $result_price_day[0]['price'] : 0;

            $id1 = $_SESSION['id'];
            $username = "select name from user where id = $id1 ";
            $username1 = $obj->getdata($username);

if (isset($_POST['atm'])) {
    $_SESSION['atm'] = 1;
    $_SESSION['booking_data'] = [
        'iduser' => $_POST['iduser'],
        'fieldid' => $_POST['fieldid'],
        'event_date' => $_POST['event-date'],
        'start_time' => $_POST['event-start-time'],
        'end_time' => $_POST['event-end-time'],
        'notes' => $_POST['notes'],
        'money' => $_POST['money-hidden'],
    ];
}

if (isset($_POST['atmm'])) {
    $_SESSION['atmm'] = 1;
    $_SESSION['contract_data'] = [
        'iduser' => $_POST['iduser'],
        'fieldid' => $_POST['fieldid'],
        'start_date' => $_POST['start-time'],
        'end_date' => $_POST['end-time'],
        'notes' => $_POST['noteday'],
        'money' => $_POST['money-day-hidden'],
    ];
}



            //KHI ĐẶT LỊCH THÌ LƯU VÀO CSDL

            // if(isset($_POST['dat'])){
            //     $userid = $_POST['iduser'];
            //     $fieldid = $_POST['fieldid'];
            //     $event_date = $_POST['event-date'];
            //     $start_time = $event_date . ' ' . $_POST['event-start-time'] . ':00';
            //     $end_time = $event_date . ' ' . $_POST['event-end-time'] . ':00';
            //     $notes = $_POST['notes'];
            //     $status = "Chờ xác nhận";
            //     $total_price = $_POST['money-hidden'];

            //     $sql = "INSERT INTO booking (userid, fieldid, start_time, end_time, notes, status, total_price) 
            //             VALUES ('$userid', '$fieldid', '$start_time', '$end_time', '$notes', '$status', '$total_price')";
            //     $result = $obj->adddata($sql);

            //     if($total_price>0){
            //         $result = $obj->adddata($sql);
            //         echo "<script>alert('Đặt lịch thành công');</script>";
            //     }else{
            //         echo "<script>alert('Có lỗi khi đặt lịch');</script>";
            //     }
            // }



            // if(isset($_POST['xacnhan'])){
            //     $userid = $_POST['iduser'];
            //     $fieldid = $cate;
            //     $start_date = $_POST['start-time'];
            //     $end_date = $_POST['end-time'];
            //     $notes = $_POST['noteday'];
            //     $payment_status = "Chưa thanh toán";
            //     $company_name = $username1[0]['name'];
            //     $total_price = $_POST['money-day-hidden'];

            //     $sql = "INSERT INTO contract (company_name, user_contact_id, fieldid, start_date, end_date, total_price, payment_status, notes)
            //             VALUES ('$company_name', '$userid', '$fieldid', '$start_date', '$end_date', '$total_price', '$payment_status', '$notes')";
                
            //     if($total_price>0){
            //         $result = $obj->adddata($sql);
            //         echo "<script>alert('Đặt lịch thành công');</script>";
            //     }
            //     else{
            //         echo "<script>alert('Có lỗi khi đặt lịch');</script>";
            //     }
            // }


            
            // ?>
            <?php
                    
            $obj = new connect();
            $sql_price = "SELECT price FROM price p JOIN field f ON p.fieldid = f.id WHERE f.id = $cate";
            $result_price = $obj->getdata($sql_price);
            $price_per_hour = $result_price ? $result_price[0]['price'] : 0;

            $bookedDates = [];
            $sql_booked = "SELECT start_date, end_date FROM contract WHERE fieldid = $cate";
            $result_booked = $obj->getdata($sql_booked);
            if ($result_booked) {
                foreach ($result_booked as $b) {
                    $start_date = date('Y-m-d', strtotime($b['start_date']));
                    $end_date = date('Y-m-d', strtotime($b['end_date']));
                    $current = strtotime($start_date);
                    $end = strtotime($end_date);
                    while ($current <= $end) {
                        $bookedDates[] = date('Y-m-d', $current);
                        $current = strtotime("+1 day", $current);
                    }
                }
            }
            ?>


        <div class="container-fluid page-header py-5 mb-5">
            <div class="container py-5">
                <h1 class="display-3 text-white mb-3 animated slideInDown">DAT SAN</h1>
                <nav aria-label="breadcrumb animated slideInDown">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                        <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li>
                        <li class="breadcrumb-item text-white active" aria-current="page">About</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- Page Header End -->
        <div class="container py-2">
            <div class="btn-group mb-4">
                <button id="btn-book-multi" class="btn btn-primary">Đặt hợp đồng</button>
                <button id="btn-book-time" class="btn btn-outline-primary">Đặt giờ</button>
            </div>
        </div>

        <!-- DAT THEO GIO-->
        <div class="container py-5" id="form-book-time" style="display: none" >
            <header class="app-header">
                <h1><i class="fas fa-calendar-alt"></i></h1>
                <div class="header-controls">
                    <button id="today-btn">HÔM NAY</button>
                    <div class="view-options">
                        <button class="view-option active" data-view="day">NGÀY</button>
                        <button class="view-option" data-view="week">TUẦN</button>
                        <button class="view-option" data-view="month">THÁNG</button>
                    </div>
                    <div class="date-navigation">
                        <button id="prev-btn"><i class="fas fa-chevron-left"></i></button>
                        <h2 id="current-date">THÁNG NĂM 2025</h2>
                        <button id="next-btn"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
            </header>

            <main class="app-main">
                <form action="" method="post" enctype="multipart/form-data" style="width:100%">
                    <div class="calendar-view" id="calendar-view">
                    </div>
                </form>

                <aside class="sidebar">
                    <div class="sidebar-header">
                        <h3></h3>
                        <button id="add-event-btn" name="datlichgio" data-bs-target="#modal1" data-bs-toggle="modal"> ĐẶT LỊCH</button>
                    </div>
                    <div class="events-list" id="events-list">
                    </div>
                </aside>
            </main>

            
        </div>
        
        <!-- DAT THEO NGAY -->
        <div class="container py-5" id="form-book-multi" >
            <header class="app-header">
                <h1><i class="fas fa-calendar-alt"></i></h1>
                <button id="prev-month" class="btn btn-primary btn-sm rounded-2 px-3 py-2">Tháng trước</button>
                    <h5 id="current-month" class="m-0"></h5>
                <button id="next-month" class="btn btn-primary btn-sm rounded-2 px-3 py-2">Tháng sau</button>
            </header>

            <main class="app-main">
                <form action="" method="post" enctype="multipart/form-data" style="width:100%;">
                    <div class="calendar-view2" id="calendar-view2">
                    
                    </div>
                </form>
                <div class="sidebar">
                    <div class="sidebar-header">
                        <h3></h3>
                        <button id="add-event-btn2" data-bs-target="#datngay" data-bs-toggle="modal">ĐẶT LỊCH</button>
                    </div>

                    <div class="events-list" id="events-list">

                    </div>
                </div>
            </main>
        </div>



        <!--MODAL ĐẶT THEO GIỜ CHÍNH-->

        <div class="modal fade" id="modal1" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
            <div class="modal-dialog">
            <div class="modal-content">
                <div class=" w-100" style="max-width: 500px;">
                    <div class="card-body">
                        <div class="text-dark">
                            <h1 class="card-title h3">ĐẶT NHIỀU NGÀY</h1>
                        </div>
                        <div class="mt-4">
                <form id="event-from" method="post" action=""  enctype="application/x-www-form-urlencoded">
                        <div class="form-group">
                        <label for="event-date">Ngày</label>
                        <input type="date" id="event-date" name="event-date" required>
                    </div>
                    <div class="form-group time-group">
                        <div>
                            <label for="event-start-time">Giờ bắt đầu</label>
                            <input type="time" id="event-start-time" name="event-start-time" required>
                        </div>
                        <div>
                            <label for="event-end-time">Giờ kết thúc</label>
                            <input type="time" id="event-end-time" name="event-end-time" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="event-description">Mô tả</label>
                        <textarea id="event-description" name="notes" rows="3"></textarea>
                    </div>
                    <?php
                        if(isset($_SESSION['login']) && $_SESSION['login']==1){
                            echo "
                                <div>
                                    <input type ='text' hidden class='form-control' name='iduser' value='{$_SESSION['id']}'>
                                </div>
                            ";
                        }
                    ?>
                    <div>
                        <input type="text" value="<?=$cate?>" name="fieldid" class="form-control" hidden>
                    </div>
                        <input type="hidden" name="money-hidden" id="money-hidden">

                    <div class="form-group">
                        <select id="event-color" hidden>
                        </select>
                    </div>
                        <div class="mb-4">
                            <label for="money" class="form-label text-muted">Tổng tiền</label>
                            <input type="text" class="form-control" id="money"  name="money" disabled>
                        </div>

                        <input type="submit" class="btn btn-primary" name="qr" value="THANH TOÁN QR CODE">
                        <input type="submit" class="btn btn-primary" name="atm" value="THANH TOÁN ATM">


                </form>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- MODAL DAT THEO GIO -->
        <div class="modal " id="event-modals" style="display: none;">
            <div class="modal-content">
                <span class="close-btn">&times;</span>
                <h2>ĐẶT THEO GIỜ</h2>
                <form id="event-form" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                        <label for="event-date">Ngày</label>
                        <input type="da" id="event-date" name="event-date" required>
                    </div>
                    <div class="form-group time-group">
                        <div>
                            <label for="event-start-time">Giờ bắt đầu</label>
                            <input type="time" id="event-start-time" name="event-start-time" required>
                        </div>
                        <div>
                            <label for="event-end-time">Giờ kết thúc</label>
                            <input type="time" id="event-end-time" name="event-end-time" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="event-description">Mô tả</label>
                        <textarea id="event-description" name="notes" rows="3"></textarea>
                    </div>
                    <?php
                        if(isset($_SESSION['login']) && $_SESSION['login']==1){
                            echo "
                                <div>
                                    <input type ='text' hidden class='form-control' name='iduser' value='{$_SESSION['id']}'>
                                </div>
                            ";
                        }
                    ?>
                    <div>
                        <input type="text" value="<?=$cate?>" name="fieldid" class="form-control" hidden>
                    </div>
                        <input type="hidden" name="money" id="money-hidden">

                    <div class="form-group">
                        <select id="event-color" hidden>
                        </select>
                    </div>
                        <div class="mb-4">
                            <label for="money" class="form-label text-muted">Tổng tiền</label>
                            <input type="text" class="form-control" id="money"  name="money" disabled>
                        </div>

                        <input type="submit" name="dat" value="Dat">

                </form>
            </div>
        </div>



        <div class="modal" id="event-details-modal">
            <div class="modal-contenta">
                <span class="close-btn">&times;</span>
                <h2 id="details-title">Event Title</h2>
                <div class="event-details">
                    <p><i class="fas fa-calendar-day"></i> <span id="details-date">Date</span></p>
                    <p><i class="fas fa-clock"></i> <span id="details-time">Time</span></p>
                    <p><i class="fas fa-align-left"></i> <span id="details-description">Description</span></p>
                </div>
                <div class="event-actions">
                    <button id="edit-event-btn">Edit</button>
                    <button id="delete-event-btn">Delete</button>
                    <button id="close-details-btn">Close</button>
                </div>
            </div>
        </div>


        <!--MODAL DAT HOP DONG-->
        <div class="modal fade" id="datngay" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
            <div class="modal-dialog">
            <div class="modal-content">
                <div class=" w-100" style="max-width: 500px;">
                    <div class="card-body">
                        <div class="text-dark">
                            <h1 class="card-title h3">ĐẶT NHIỀU NGÀY</h1>
                        </div>
                        <div class="mt-4">
                            <form id="event2-form" action="" method="post"  enctype="application/x-www-form-urlencoded">

                                <div class="form-group row ">
                                    <div class="col-6 ">
                                        <label for="">Ngày bắt đầu</label>
                                        <input type="date" id="start-time" name="start-time" required>
                                    </div>
                                    <div class="col-6 ">
                                        <label for="">Ngày kết thúc</label>
                                        <input type="date" id="end-time" name="end-time" required>
                                    </div>
                                </div>
                        

                            <div class="mb-4">
                                <input type="text" value="<?=$cate?>" name="fieldid" class="form-control" hidden>
                                <label for="money-day" class="form-label text-muted">Tổng tiền</label>
                                <input type="text" class="form-control" id="money-day" name="money-day" disabled>
                                <input type="hidden" id="money-day-hidden" name="money-day-hidden">
                            </div>


                                <div class="mb-4">
                                    <label for="mota" class="form-label text-muted">Mô tả</label>
                                    <textarea id="mota" class="form-control" name="noteday" rows="3"></textarea>
                                </div>



                                <?php
                                    if(isset($_SESSION['login']) && $_SESSION['login']==1){
                                        echo "
                                            <div>
                                                <input type ='text' hidden class='form-control' name='iduser' value='{$_SESSION['id']}'>
                                            </div>
                                        ";
                                    }
                                ?>
                                <div>
                                    <input type="text" value="<?=$cate?>" name="iduser" class="form-control" hidden>
                                </div>
                                <div class="d-grid">
                                    <input type="submit" class="btn btn-primary" name="atmm" value="THANH TOÁN">
                                </div>

                            </form>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    <script>
    const bookedDates = <?= json_encode($bookedDates) ?>;
    </script>
    <script>
    const bookedDates = <?= json_encode($bookedDates) ?>;
    let pricePerHour = <?= $price_per_hour ?>;
    let pricePerDay = <?= $price_per_day ?>;
    function calculateTotalMoneyByDay() {
    const startDateStr = document.getElementById('start-time').value;
    const endDateStr = document.getElementById('end-time').value;
    const moneyInput = document.getElementById('money-day');

    if (!startDateStr || !endDateStr) {
        moneyInput.value = '0 VND';
        return;
    }

    const startDate = new Date(startDateStr);
    const endDate = new Date(endDateStr);

    if (startDate > endDate) {
        moneyInput.value = '0 VND';
        return;
    }

    let totalDays = 0;
    let current = new Date(startDate);

    while (current <= endDate) {
        const dateStr = current.toISOString().split('T')[0];
        if (!bookedDates.includes(dateStr)) {
        totalDays++;
        }
        current.setDate(current.getDate() + 1);
    }

    const total = totalDays * pricePerDay;
    moneyInput.value = total.toLocaleString() + ' VND';
    }

    // Lắng nghe cả khi nhập trực tiếp vào input
    document.getElementById('start-time').addEventListener('change', calculateTotalMoneyByDay);
    document.getElementById('end-time').addEventListener('change', calculateTotalMoneyByDay);


    </script>

    <script>
        
    document.addEventListener('DOMContentLoaded', () => {
    const bookedDates = <?= json_encode($bookedDates) ?>;
    const pricePerDay = <?= $price_per_day ?>;
    const calendarView2 = document.getElementById('calendar-view2');
    const startInput = document.getElementById('start-time');
    const endInput = document.getElementById('end-time');
    const moneyInput = document.getElementById('money-day');
    const addEventBtn2 = document.getElementById('add-event-btn2');
    const modalEl = document.getElementById('datngay');
    const bookingModal = new bootstrap.Modal(modalEl);
    const currentMonthEl = document.getElementById('current-month');

    let selectedDates = new Set();
    let currentMonth = new Date();

    const pad = n => (n < 10 ? '0' + n : n);

    function renderCalendar() {
        calendarView2.innerHTML = '';
        const year = currentMonth.getFullYear();
        const month = currentMonth.getMonth();
        currentMonthEl.textContent = `Tháng ${month + 1}/${year}`;
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        for (let day = 1; day <= daysInMonth; day++) {
        const dateStr = `${year}-${pad(month + 1)}-${pad(day)}`;
        const cell = document.createElement('div');
        cell.className = 'day-cell border text-center p-2 m-1 rounded';
        cell.style.cursor = 'pointer';
        cell.textContent = day;
        cell.setAttribute('data-date', dateStr);

        if (bookedDates.includes(dateStr)) {
            cell.classList.add('bg-danger', 'text-white');
            cell.style.pointerEvents = 'none';
        } else {
            if (selectedDates.has(dateStr)) {
            cell.classList.add('bg-primary', 'text-white');
            }
            cell.addEventListener('click', () => {
            if (selectedDates.has(dateStr)) {
                selectedDates.delete(dateStr);
                cell.classList.remove('bg-primary', 'text-white');
            } else {
                selectedDates.add(dateStr);
                cell.classList.add('bg-primary', 'text-white');
            }
            syncInputsAndMoney();
            });
        }

        calendarView2.appendChild(cell);
        }
    }

    function syncInputsAndMoney() {
        if (selectedDates.size === 0) {
        startInput.value = '';
        endInput.value = '';
        moneyInput.value = '0 VND';
        return;
        }
        const sortedDates = [...selectedDates].sort();
        startInput.value = sortedDates[0];
        endInput.value = sortedDates[sortedDates.length - 1];
        calculateTotalMoneyByDay();
    }

    function calculateTotalMoneyByDay() {
    const startDateStr = startInput.value;
    const endDateStr = endInput.value;
    const moneyHiddenInput = document.getElementById('money-day-hidden');
    const today = new Date();
    today.setHours(0,0,0,0); // reset về đầu ngày

    if (!startDateStr || !endDateStr) {
        moneyInput.value = '0 VND';
        if (moneyHiddenInput) moneyHiddenInput.value = 0;
        return;
    }

    const startDate = new Date(startDateStr);
    const endDate = new Date(endDateStr);

    // Check nếu ngày bắt đầu nhỏ hơn hôm nay
    if (startDate < today) {
        alert('Không thể đặt lịch trước ngày hiện tại.');
        startInput.value = '';
        endInput.value = '';
        moneyInput.value = '0 VND';
        if (moneyHiddenInput) moneyHiddenInput.value = 0;
        return;
    }

    if (startDate > endDate) {
        moneyInput.value = '0 VND';
        if (moneyHiddenInput) moneyHiddenInput.value = 0;
        return;
    }

    let totalDays = 0;
    let current = new Date(startDate);

    while (current <= endDate) {
        const dateStr = current.toISOString().split('T')[0];
        if (!bookedDates.includes(dateStr)) {
        totalDays++;
        }
        current.setDate(current.getDate() + 1);
    }

    const total = totalDays * pricePerDay;
    moneyInput.value = total.toLocaleString() + ' VND';
    if (moneyHiddenInput) moneyHiddenInput.value = total;
    }



    document.getElementById('prev-month').addEventListener('click', () => {
        currentMonth.setMonth(currentMonth.getMonth() - 1);
        renderCalendar();
    });

    document.getElementById('next-month').addEventListener('click', () => {
        currentMonth.setMonth(currentMonth.getMonth() + 1);
        renderCalendar();
    });

    addEventBtn2.addEventListener('click', () => {
        if (selectedDates.size === 0) {
        alert('Vui lòng chọn ít nhất một ngày!');
        return;
        }
        bookingModal.show();
        modalEl.addEventListener('shown.bs.modal', () => {
        syncInputsAndMoney();
        }, { once: true });
    });

    // Nhập tay ngày → tính lại tiền realtime
    startInput.addEventListener('change', () => {
        calculateTotalMoneyByDay();
    });
    endInput.addEventListener('change', () => {
        calculateTotalMoneyByDay();
    });

    renderCalendar();
    });


    </script>

    <script>
    let pricePerHour = <?= $price_per_hour ?>;
    document.getElementById('event-start-time').addEventListener('change', calculatePrice);
    document.getElementById('event-end-time').addEventListener('change', calculatePrice);
    document.getElementById('event-date').addEventListener('change', calculatePrice);

    function calculatePrice() {
        const eventDate = document.getElementById('event-date').value;
        const startTime = document.getElementById('event-start-time').value;
        const endTime = document.getElementById('event-end-time').value;
        const now = new Date();

        if (eventDate && startTime && endTime) {
            // Ghép ngày và giờ
            const start = new Date(`${eventDate}T${startTime}`);
            const end = new Date(`${eventDate}T${endTime}`);

            if (start < now) {
                alert('Không thể đặt lịch trước thời gian hiện tại.');
                document.getElementById('event-start-time').value = '';
                document.getElementById('event-end-time').value = '';
                document.getElementById('money').value = '0';
                return;
            }

            const hours = (end - start) / (1000 * 60 * 60);

            if (hours > 0) {
                const total = hours * pricePerHour;
                document.getElementById('money').value = total.toLocaleString() + ' VND';
                document.getElementById('money-hidden').value = total;
            } else {
                document.getElementById('money').value = '0';
                document.getElementById('money-hidden').value = 0;
            }
        }
    }

    document.getElementById('event-form').addEventListener('submit', function(e) {
    // Không preventDefault ở đây

    // Kiểm tra input bắt buộc hoặc tính tiền đã có chưa
    if (document.getElementById('money').value === '0' || document.getElementById('money').value === '') {
        alert('Vui lòng nhập thời gian hợp lệ và tính tiền!');
        e.preventDefault();  // Chỉ chặn khi invalid
        return;
    }

    // Cho phép form gửi đi bình thường (không cần this.submit() đâu)
    // Modal sẽ bị reload cùng trang nên đóng modal bằng JS không còn cần thiết
    });
    document.querySelector("input[name='qr']").addEventListener('click', function() {
    document.getElementById('event-from').action = 'index.php?page=pay';
    });

    document.querySelector("input[name='atm']").addEventListener('click', function() {
        document.getElementById('event-from').action = 'index.php?page=atm';
    });


    document.querySelector("input[name='atmm']").addEventListener('click', function() {
        document.getElementById('event2-form').action = 'index.php?page=atm2';
    });

    </script>

