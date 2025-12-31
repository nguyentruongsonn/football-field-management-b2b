<?php
    require_once("../class/connect.php");
    $conn = new connect();
    
    // Handle Delete Operation
    if(isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql = "DELETE FROM field WHERE id = $id";
        $conn->deletedata($sql);
        echo "<script>window.location.href='index.php?page=field';</script>";
    }

    // Fetch all fields
    $sql = "SELECT f.id, f.name as field_name, t.name as type_name, f.location, f.description, p.unit, p.price 
            FROM field f 
            JOIN type t ON f.typeid = t.id 
            JOIN price p ON p.fieldid = f.id";
    $result = $conn->getdata($sql);
    
    // Debug: Print the first row structure
    if(!empty($result)) {
        $first_row = $result[0];
        echo "<!-- Debug: Table Structure -->";
        echo "<!-- Available columns: " . implode(", ", array_keys($first_row)) . " -->";
    }
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12 ">
            <h2 class="text-success " ></i> QUẢN LÝ SÂN BÓNG</h2>
        </div>

    </div>
    <div class="row">
    <div class="col-md-12 text-end mb-4">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFieldModal">
                <i class="bi bi-plus-circle"></i> Thêm Sân Mới
            </button>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th width="5%">STT</th>
                            <th width="10%">Tên Sân</th>
                            <th width="10%">Loại Sân</th>
                            <th width="20%">Vị Trí</th>
                            <th width="20%">Mô Tả</th>
                            <th width="10%">Đơn Vị</th>
                            <th width="10%">Giá</th>
                            <th width="10%">Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if(!empty($result)) {
                            $stt = 1;
                            foreach($result as $row) {
                                echo "<tr>";
                                echo "<td class='text-center'>".$stt++."</td>";
                                echo "<td>".($row['field_name'] ?? '')."</td>";
                                echo "<td class='text-center'>".($row['type_name'] ?? '')."</td>";
                                echo "<td>".($row['location'] ?? '')."</td>";
                                echo "<td>".($row['description'] ?? '')."</td>";
                                echo "<td class='text-center'>".($row['unit'] ?? '')."</td>";
                                echo "<td class='text-end'>".number_format($row['price'] ?? 0)." VNĐ</td>";
                                echo "<td class='text-center'>
                                        <button class='btn btn-sm btn-primary edit-btn me-1' data-bs-toggle='modal' data-bs-target='#editFieldModal' 
                                            data-id='".($row['id'] ?? '')."' 
                                            data-name='".($row['field_name'] ?? '')."'
                                            data-type='".($row['type_name'] ?? '')."'
                                            data-location='".($row['location'] ?? '')."'
                                            data-description='".($row['description'] ?? '')."'
                                            data-unit='".($row['unit'] ?? '')."'
                                            data-price='".($row['price'] ?? '')."'>
                                            <i class='bi bi-pencil'></i>
                                        </button>
                                        <a href='index.php?page=field&action=delete&id=".($row['id'] ?? '').
                                        "' class='btn btn-sm btn-danger' onclick='return confirm(\"Bạn có chắc muốn xóa sân này không?\");'>
                                            <i class='bi bi-trash'></i>
                                        </a>
                                    </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8' class='text-center'>Không có dữ liệu</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Field Modal -->
<div class="modal fade" id="addFieldModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Thêm Sân Mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="page/field/process.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Tên Sân</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Loại Sân</label>
                        <select class="form-select" name="typeid" required>
                            <?php
                            $type_sql = "SELECT id, name FROM type";
                            $types = $conn->getdata($type_sql);
                            foreach($types as $type) {
                                echo "<option value='".$type['id']."'>".$type['name']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Vị Trí</label>
                        <input type="text" class="form-control" name="location" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mô Tả</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Đơn Vị</label>
                        <input type="text" class="form-control" name="unit" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Giá</label>
                        <input type="number" class="form-control" name="price" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" name="add_field" class="btn btn-primary">Thêm Sân</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Field Modal -->
<div class="modal fade" id="editFieldModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Sửa Thông Tin Sân</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="page/field/process.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label">Tên Sân</label>
                        <input type="text" class="form-control" name="name" id="edit_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Loại Sân</label>
                        <select class="form-select" name="typeid" id="edit_typeid" required>
                            <?php
                            foreach($types as $type) {
                                echo "<option value='".$type['id']."'>".$type['name']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Vị Trí</label>
                        <input type="text" class="form-control" name="location" id="edit_location" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mô Tả</label>
                        <textarea class="form-control" name="description" id="edit_description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Đơn Vị</label>
                        <input type="text" class="form-control" name="unit" id="edit_unit" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Giá</label>
                        <input type="number" class="form-control" name="price" id="edit_price" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" name="edit_field" class="btn btn-primary">Lưu Thay Đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle Edit Button Click
    const editButtons = document.querySelectorAll('.edit-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            const name = this.dataset.name;
            const typeid = this.dataset.typeid;
            const location = this.dataset.location;
            const description = this.dataset.description;
            const unit = this.dataset.unit;
            const price = this.dataset.price;

            document.getElementById('edit_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_typeid').value = typeid;
            document.getElementById('edit_location').value = location;
            document.getElementById('edit_description').value = description;
            document.getElementById('edit_unit').value = unit;
            document.getElementById('edit_price').value = price;
        });
    });
});
</script>