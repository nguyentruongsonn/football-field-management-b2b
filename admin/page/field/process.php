<?php
require_once("../../../class/connect.php");
$conn = new connect();

// Add Field
if(isset($_POST['add_field'])) {
    $name = $_POST['name'];
    $typeid = $_POST['typeid'];
    $location = $_POST['location'];
    $description = $_POST['description'];
    $unit = $_POST['unit'];
    $price = $_POST['price'];

    // First insert into field table
    $field_sql = "INSERT INTO field (name, typeid, location, description) VALUES ('$name', '$typeid', '$location', '$description')";
    
    if($conn->adddata($field_sql)) {
        // Get the last inserted field id
        $field_id_sql = "SELECT id FROM field ORDER BY id DESC LIMIT 1";
        $field_result = $conn->getdata($field_id_sql);
        
        if(!empty($field_result)) {
            $field_id = $field_result[0]['id'];
            
            // Then insert into price table
            $price_sql = "INSERT INTO price (fieldid, unit, price) VALUES ('$field_id', '$unit', '$price')";
            if($conn->adddata($price_sql)) {
                echo "<script>
                    alert('Thêm sân thành công!');
                    window.location.href='../../index.php?page=field';
                </script>";
            } else {
                // If price insert fails, delete the field
                $delete_sql = "DELETE FROM field WHERE id = $field_id";
                $conn->deletedata($delete_sql);
                echo "<script>
                    alert('Có lỗi xảy ra khi thêm giá!');
                    window.location.href='../../index.php?page=field';
                </script>";
            }
        } else {
            echo "<script>
                alert('Có lỗi xảy ra khi lấy ID sân!');
                window.location.href='../../index.php?page=field';
            </script>";
        }
    } else {
        echo "<script>
            alert('Có lỗi xảy ra khi thêm sân!');
            window.location.href='../../index.php?page=field';
        </script>";
    }
}

// Edit Field
if(isset($_POST['edit_field'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $typeid = $_POST['typeid'];
    $location = $_POST['location'];
    $description = $_POST['description'];
    $unit = $_POST['unit'];
    $price = $_POST['price'];

    // Update field table
    $field_sql = "UPDATE field SET 
                name = '$name',
                typeid = '$typeid',
                location = '$location',
                description = '$description'
                WHERE id = $id";
    
    if($conn->updatedata($field_sql)) {
        // Update price table
        $price_sql = "UPDATE price SET 
                    unit = '$unit',
                    price = '$price'
                    WHERE fieldid = $id";
        
        if($conn->updatedata($price_sql)) {
            echo "<script>
                alert('Cập nhật thành công!');
                window.location.href='../../index.php?page=field';
            </script>";
        } else {
            echo "<script>
                alert('Có lỗi xảy ra khi cập nhật giá!');
                window.location.href='../../index.php?page=field';
            </script>";
        }
    } else {
        echo "<script>
            alert('Có lỗi xảy ra khi cập nhật thông tin sân!');
            window.location.href='../../index.php?page=field';
        </script>";
    }
}
?> 