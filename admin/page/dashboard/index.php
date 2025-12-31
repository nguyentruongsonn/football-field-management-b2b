<?php
$obj = new connect();

// Get total revenue from bookings and contracts separately for verification
$sql_revenue_detail = "SELECT 
    (SELECT COALESCE(SUM(total_price), 0) FROM booking) as booking_revenue,
    (SELECT COALESCE(SUM(total_price), 0) FROM contract) as contract_revenue";
$revenue_detail = $obj->getdata($sql_revenue_detail)[0];
$total_revenue = $revenue_detail['booking_revenue'] + $revenue_detail['contract_revenue'];

// Get total customers
$sql_total_customers = "SELECT COUNT(*) as total FROM user WHERE role = 'customer'";
$total_customers = $obj->getdata($sql_total_customers)[0]['total'];

// Get total bookings and contracts separately
$sql_total_bookings = "SELECT 
    (SELECT COUNT(*) FROM booking) as total_bookings,
    (SELECT COUNT(*) FROM contract) as total_contracts";
$booking_counts = $obj->getdata($sql_total_bookings)[0];
$total_bookings = $booking_counts['total_bookings'] + $booking_counts['total_contracts'];

// Get total fields
$sql_total_fields = "SELECT COUNT(*) as total FROM field";
$total_fields = $obj->getdata($sql_total_fields)[0]['total'];

// Thống kê thời gian đặt sân phổ biến
$sql_popular_hours = "SELECT 
    HOUR(start_time) as hour,
    COUNT(*) as total_bookings
    FROM booking
    GROUP BY HOUR(start_time)
    ORDER BY hour";
$popular_hours_data = $obj->getdata($sql_popular_hours);

// Thống kê top 5 khách hàng đặt nhiều nhất
$sql_top_customers = "
SELECT 
    final.customer_name,
    final.total_bookings,
    final.total_spent
FROM (
    SELECT 
        u.name as customer_name,
        (
            SELECT COUNT(*) 
            FROM booking b2 
            WHERE b2.userid = u.id
        ) + (
            SELECT COUNT(*) 
            FROM contract c2 
            WHERE c2.user_contact_id = u.id
        ) as total_bookings,
        (
            SELECT COALESCE(SUM(total_price), 0)
            FROM booking b3
            WHERE b3.userid = u.id
        ) + (
            SELECT COALESCE(SUM(total_price), 0)
            FROM contract c3
            WHERE c3.user_contact_id = u.id
        ) as total_spent
    FROM user u
    WHERE u.role = 'customer'
) final
WHERE final.total_bookings > 0
ORDER BY final.total_bookings DESC, final.total_spent DESC
LIMIT 5";
$top_customers_data = $obj->getdata($sql_top_customers);

// Debug information
echo "<!-- Debug Info:
Booking Revenue: " . number_format($revenue_detail['booking_revenue']) . "
Contract Revenue: " . number_format($revenue_detail['contract_revenue']) . "
Total Revenue: " . number_format($total_revenue) . "
Total Bookings: " . $booking_counts['total_bookings'] . "
Total Contracts: " . $booking_counts['total_contracts'] . "
-->";
?>

<style>
.dashboard-card {
    padding: 1.5rem;
    color: white;
    transition: all 0.3s ease;
}

.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

.stat-number {
    font-size: 1.8rem;
    font-weight: bold;
    margin-bottom: 0.5rem;
}

.stat-label {
    font-size: 1rem;
    opacity: 0.9;
    text-transform: uppercase;
}

.chart-container {
    margin-top: 2rem;
    background: white;
    border-radius: 10px;
    padding: 1.5rem;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    height: 450px;
}

.small-chart {
    height: 350px;
}
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-6">
            <div class="card bg-primary">
                <div class="dashboard-card">
                    <div class="dashboard-card-left d-flex justify-content-start">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <div class="dashboard-card-right d-flex justify-content-end">
                        <div class="row">
                            <div class="d-flex align-items-start">
                                <div class="stat-number"><?php echo number_format($total_revenue, 0, ',', '.') ?> VND</div>
                            </div>
                            <div class="d-flex align-items-end">
                                <div class="stat-label">DOANH THU</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="card bg-danger">
                <div class="dashboard-card">
                    <div class="dashboard-card-left d-flex justify-content-start">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="dashboard-card-right d-flex justify-content-end">
                        <div class="row">
                            <div class="d-flex align-items-start">
                                <div class="stat-number"><?php echo number_format($total_customers, 0, ',', '.') ?></div>
                            </div>
                            <div class="d-flex align-items-end">
                                <div class="stat-label">TỔNG KHÁCH HÀNG</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="card" style="background-color: #4e73df;">
                <div class="dashboard-card">
                    <div class="dashboard-card-left d-flex justify-content-start">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="dashboard-card-right d-flex justify-content-end">
                        <div class="row">
                            <div class="d-flex align-items-start">
                                <div class="stat-number"><?php echo number_format($total_bookings) ?></div>
                            </div>
                            <div class="d-flex align-items-end">
                                <div class="stat-label">TỔNG LỊCH ĐẶT SÂN</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6">
            <div class="card bg-warning">
                <div class="dashboard-card">
                    <div class="dashboard-card-left d-flex justify-content-start">
                        <i class="bi bi-flag"></i>
                    </div>
                    <div class="dashboard-card-right d-flex justify-content-end">
                        <div class="row">
                            <div class="d-flex align-items-start">
                                <div class="stat-number"><?php echo number_format($total_fields) ?></div>
                            </div>
                            <div class="d-flex align-items-end">
                                <div class="stat-label">TỔNG SÂN BANH</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-6">
            <div class="chart-container">
                <h4 class="mb-4">Thời Gian Đặt Sân Phổ Biến</h4>
                <canvas id="hourlyChart"></canvas>
            </div>
        </div>
        <div class="col-6">
            <div class="chart-container">
                <h4 class="mb-4">Top 5 Khách Hàng</h4>
                <canvas id="customerChart"></canvas>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-6">
            <div class="chart-container">
                <h4 class="mb-4">Thống Kê Đặt Sân Theo Loại</h4>
                <?php
                $sql = "SELECT t.name as type_name, COUNT(*) as total
                        FROM booking b
                        INNER JOIN field f ON b.fieldid = f.id
                        INNER JOIN type t ON f.typeid = t.id
                        GROUP BY t.name";
                $result = $obj->getdata($sql);

                $san5 = $san7 = $san11 = 0;
                foreach ($result as $row) {
                    if ($row['type_name'] == '5') {
                        $san5 = $row['total'];
                    } elseif ($row['type_name'] == '7') {
                        $san7 = $row['total'];
                    } elseif ($row['type_name'] == '11') {
                        $san11 = $row['total'];
                    }
                }
                ?>
                <canvas id="courtChart"></canvas>
            </div>
        </div>
        <div class="col-6">
            <div class="chart-container">
                <h4 class="mb-4">Thống Kê Doanh Thu Theo Tháng</h4>
                <?php
                // Lấy doanh thu theo tháng từ booking và contract
                $sql_monthly_revenue = "SELECT 
                    MONTH(start_time) as month,
                    SUM(total_price) as revenue
                    FROM booking 
                    WHERE YEAR(start_time) = YEAR(CURRENT_DATE())
                    GROUP BY MONTH(start_time)
                    UNION ALL
                    SELECT 
                    MONTH(start_date) as month,
                    SUM(total_price) as revenue
                    FROM contract
                    WHERE YEAR(start_date) = YEAR(CURRENT_DATE())
                    GROUP BY MONTH(start_date)";
                
                $monthly_data = $obj->getdata($sql_monthly_revenue);
                
                // Khởi tạo mảng 12 tháng với doanh thu = 0
                $monthly_revenue = array_fill(1, 12, 0);
                
                // Cộng dồn doanh thu từ cả booking và contract
                foreach ($monthly_data as $row) {
                    $month = $row['month'];
                    $monthly_revenue[$month] += $row['revenue'];
                }
                ?>
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Biểu đồ thời gian đặt sân phổ biến
new Chart(document.getElementById('hourlyChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_map(function($hour) { 
            return $hour . ':00'; 
        }, array_column($popular_hours_data, 'hour'))); ?>,
        datasets: [{
            label: 'Số lượt đặt',
            data: <?php echo json_encode(array_column($popular_hours_data, 'total_bookings')); ?>,
            backgroundColor: '#2196F3'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Số lượt đặt sân'
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Giờ trong ngày'
                }
            }
        }
    }
});

// Biểu đồ top 5 khách hàng
new Chart(document.getElementById('customerChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_column($top_customers_data, 'customer_name')); ?>,
        datasets: [{
            label: 'Số lần đặt sân',
            data: <?php echo json_encode(array_column($top_customers_data, 'total_bookings')); ?>,
            backgroundColor: '#FF9800',
            yAxisID: 'y'
        }, {
            label: 'Tổng chi tiêu (VNĐ)',
            data: <?php echo json_encode(array_column($top_customers_data, 'total_spent')); ?>,
            backgroundColor: '#4CAF50',
            yAxisID: 'y1'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                position: 'left',
                title: {
                    display: true,
                    text: 'Số lần đặt sân'
                }
            },
            y1: {
                beginAtZero: true,
                position: 'right',
                title: {
                    display: true,
                    text: 'Tổng chi tiêu (VNĐ)'
                },
                grid: {
                    drawOnChartArea: false
                }
            }
        },
        plugins: {
            title: {
                display: true,
                text: 'Top 5 Khách Hàng Thân Thiết'
            }
        }
    }
});

// Biểu đồ loại sân
new Chart(document.getElementById('courtChart'), {
    type: 'pie',
    data: {
        labels: ['Sân 5 người', 'Sân 7 người', 'Sân 11 người'],
        datasets: [{
            label: 'Số lượt đặt',
            data: [<?php echo $san5; ?>, <?php echo $san7; ?>, <?php echo $san11; ?>],
            backgroundColor: [
                '#dc3545',
                'blue',
                '#32C36C'
            ],
            borderColor: [
                '#dc3545',
                'blue',
                '#32C36C'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            },
            title: {
                display: true,
                text: 'Tỉ lệ đặt sân theo loại',
                font: {
                    size: 20
                }
            }
        }
    }
});

// Biểu đồ doanh thu theo tháng
new Chart(document.getElementById('revenueChart'), {
    type: 'bar',
    data: {
        labels: ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'],
        datasets: [{
            label: 'Doanh thu (VNĐ)',
            data: [<?php echo implode(',', $monthly_revenue); ?>],
            backgroundColor: 'rgba(54, 162, 235, 0.5)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return value.toLocaleString('vi-VN') + ' VNĐ';
                    }
                }
            }
        },
        plugins: {
            title: {
                display: true,
                text: 'Doanh Thu Theo Tháng Năm ' + new Date().getFullYear(),
                font: {
                    size: 20
                }
            }
        }
    }
});
</script>
