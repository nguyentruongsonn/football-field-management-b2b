<?php
$obj = new connect();

// Get all users
$sql = "SELECT * FROM user ORDER BY id asc";
$users = $obj->getdata($sql);
?>

<div class="container-fluid">
    <div class="row mb-2">
        <div class="col-12">
            <h2 class="page-title">QUẢN LÝ NGƯỜI DÙNG</h2>
        </div>
    </div>

    <!-- Add User Button -->
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-end">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="bi bi-plus-circle"></i> Thêm người dùng
            </button>
        </div>
    </div>

    <!-- Users Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tên</th>
                                    <th>Số điện thoại</th>
                                    <th>Email</th>
                                    <th>Vai trò</th>
                                    <th>Địa chỉ</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($users as $user): ?>
                                <tr>
                                    <td><?= $user['id'] ?></td>
                                    <td><?= $user['name'] ?></td>
                                    <td><?= $user['phone'] ?></td>
                                    <td><?= $user['email'] ?></td>
                                    <td>
                                        <span class="badge <?php 
                                            if($user['role'] == 'admin') {
                                                echo 'bg-danger';
                                            } else if($user['role'] == 'staff') {
                                                echo 'bg-warning text-dark';
                                            } else {
                                                echo 'bg-success';
                                            }
                                        ?>" style="width:120px;">
                                            <?= $user['role'] ?>
                                        </span>
                                    </td>
                                    <td><?= $user['address'] ?></td>
                                    <td>
                                        <button class="btn btn-primary btn-sm" onclick="editUser(<?= htmlspecialchars(json_encode($user)) ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm" onclick="deleteUser(<?= $user['id'] ?>)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Thêm người dùng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addUserForm" action="page/user/process.php" method="POST">
                    <input type="hidden" name="add_user" value="1">
                    
                    <div class="mb-3">
                        <label class="form-label">Tên</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="tel" class="form-control" name="phone" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Vai trò</label>
                        <select class="form-control" name="role" required>
                            <option value="customer">Khách hàng</option>
                            <option value="staff">Nhân viên</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Địa chỉ</label>
                        <textarea class="form-control" name="address" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" form="addUserForm" class="btn btn-primary">Lưu</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Sửa người dùng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm" action="page/user/process.php" method="POST">
                    <input type="hidden" name="edit_user" value="1">
                    <input type="hidden" name="id" id="editUserId">
                    
                    <div class="mb-3">
                        <label class="form-label">Tên</label>
                        <input type="text" class="form-control" name="name" id="editName" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="tel" class="form-control" name="phone" id="editPhone" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="editEmail" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu mới (để trống nếu không đổi)</label>
                        <input type="password" class="form-control" name="password">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Vai trò</label>
                        <select class="form-control" name="role" id="editRole" required>
                            <option value="customer">Khách hàng</option>
                            <option value="staff">Nhân viên</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Địa chỉ</label>
                        <textarea class="form-control" name="address" id="editAddress" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" form="editUserForm" class="btn btn-primary">Lưu</button>
            </div>
        </div>
    </div>
</div>

<style>
.page-title {
    color: rgb(0, 153, 61);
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
.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 0 20px rgba(0,0,0,0.05);
}
.table {
    margin-bottom: 0;
}
.table th {
    border-top: none;
    background: #f8f9fa;
    color: #32C36C;
    font-weight: 600;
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
.btn-close {
    color: white;
}
.form-label {
    color: #32C36C;
    font-weight: 500;
}
</style>

<script>
function editUser(user) {
    document.getElementById('editUserId').value = user.id;
    document.getElementById('editName').value = user.name;
    document.getElementById('editPhone').value = user.phone;
    document.getElementById('editEmail').value = user.email;
    document.getElementById('editRole').value = user.role;
    document.getElementById('editAddress').value = user.address;
    
    new bootstrap.Modal(document.getElementById('editUserModal')).show();
}

function deleteUser(id) {
    if(confirm('Bạn có chắc chắn muốn xóa người dùng này không?')) {
        window.location.href = 'page/user/process.php?delete=1&id=' + id;
    }
}
</script>
