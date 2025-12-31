<?php
    class connect
    {
        private function connect()
        {
            $conn = new mysqli("localhost", "root","","soccer");
            if(!$conn){
                echo 'KẾT NỐI DATABASE KHÔNG THÀNH CÔNG';
                exit();
            }
            else{
                mysqli_query($conn,"SET NAMES UTF8");
                return $conn;
            }
        }

        public function unconnect($connect){
            mysqli_close($connect);
        }

        public function query($sql, $params = []) {
            $link = $this->connect();
            
            try {
                $stmt = $link->prepare($sql);
                
                if ($stmt === false) {
                    throw new Exception("Lỗi chuẩn bị câu lệnh: " . $link->error);
                }
                
                if (!empty($params)) {
                    $types = str_repeat('s', count($params)); // Default all to string
                    $stmt->bind_param($types, ...$params);
                }
                
                if (!$stmt->execute()) {
                    throw new Exception("Lỗi thực thi câu lệnh: " . $stmt->error);
                }
                
                // For SELECT queries
                $result = $stmt->get_result();
                if ($result) {
                    $data = [];
                    while ($row = $result->fetch_assoc()) {
                        $data[] = $row;
                    }
                    $stmt->close();
                    $this->unconnect($link);
                    return $data;
                }
                
                // For INSERT, UPDATE, DELETE queries
                $affected = $stmt->affected_rows;
                $stmt->close();
                $this->unconnect($link);
                return $affected > 0;
                
            } catch (Exception $e) {
                if (isset($stmt)) {
                    $stmt->close();
                }
                $this->unconnect($link);
                throw $e;
            }
        }

        public function getdata($sql)
        {
            $link = $this->connect();
            $data = array();
            $result = $link->query($sql);
            if($result->num_rows)
            {
                while($row = $result->fetch_assoc())
                {
                    $data[] = $row;
                }
            }
            $this->unconnect($link);
            return $data;
        }

        public function deletedata($sql)
        {
            $link = $this->connect();
            if ($link->query($sql)) {
                $this->unconnect($link);
                return 1;
            } else {
                $this->unconnect($link);
                return 0;
            }
        }

        public function adddata($sql){
            $link=$this->connect();
            if($link->query($sql))
                return 1;
            else
                return 0;
        }
        public function updatedata($sql){
            $link=$this->connect();
            if($link->query($sql))
                return 1;
            else
                return 0;
        }

        public function signin($username, $password){
            $sql = "SELECT * FROM user WHERE email = ? AND password = ?";
            $result = $this->query($sql, [$username, $password]);
            
            if (!empty($result)) {
                $row = $result[0];
                $_SESSION['id'] = $row['id'];
                
                if($row['role'] == "admin") {
                    $_SESSION['phanquyen'] = 'admin';
                } elseif($row['role'] == "staff") {
                    $_SESSION['phanquyen'] = 'staff';
                } elseif($row['role'] == "customer") {
                    $_SESSION['phanquyen'] = 'customer';
                }
                
                return $row["id"];
            }
            
            return 0;
        }
        public function mdangky($name, $diachi, $sdt, $gt, $email, $password){
            $dk="INSERT INTO `user` (`id`, `role`, `name`, `phone`, `address`, `sex`, `email`, `password`) VALUES (NULL, 'customer', '$name', '$sdt', '$diachi', '$gt', '$email', '$password');";
            $link = $this->connect();
            $kq= $link->query($dk);
            return $kq;
        }

            public function checkdk($email) {
                $sql = "SELECT * FROM `user` WHERE email = '$email'";
                $link = $this->connect();

                $result = $link->query($sql);
                if ($result && $result->num_rows > 0) {
                    return true;
                } else {
                    return false;
                }
            }
    }

?>