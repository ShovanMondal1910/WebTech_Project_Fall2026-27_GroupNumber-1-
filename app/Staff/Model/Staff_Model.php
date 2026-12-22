<?php
class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "pharmacy_db";

    private $conn;
    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if($this->conn->connect_error)
        {
            die("database connection failed" . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }
    public function __destruct()
    {
        if($this->conn)
        {
            $this->conn->close();
        }
    }


    public function usernameExist($username)
    {
        $sql = "SELECT id FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function emailExist($email)
    {
        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function createStaff($name, $dob, $gender, $phone, $department, $designation, $shift, $salary, $email, $username, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $this->conn->begin_transaction();
        try
        {
            $sql1 = "INSERT INTO users (name, phone, email, username, password) VALUES (?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql1);
            $stmt->bind_param("sssss", $name, $phone, $email, $username, $hashpassword);
            $stmt->execute();
            $stmt->close();

            $userId = $this->conn->insert_id;

            $sql2 = "INSERT INTO staff (userId, name, dob, gender, phone, department, designation, shift, salary) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql2);
            $stmt->bind_param("isssssssd", $userId, $name, $dob, $gender, $phone, $department, $designation, $shift, $salary);
            $stmt->execute();
            $stmt->close();

            $this->conn->commit();
            return true;
        }
        catch(Exception $e)
        {
            $this->conn->rollback();
            return false;
        }
    }

    public function loginUser($UserName, $Password)
    {
        $sql = "SELECT id, name, username, password FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $UserName);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        if($user && password_verify($Password, $user["password"]))
        {
            return $user;
        }
        return null;
    }


    public function getStaff($userId)
    {
        $sql = "SELECT stuffId FROM staff WHERE userId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $staff = $result->fetch_assoc();
        $stmt->close();
        return $staff;
    }

    public function resetStaffPassword($username, $email, $newPassword)
    {
        $sql = "SELECT u.id FROM users u INNER JOIN staff s ON s.userId = u.id WHERE u.username = ? AND u.email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if (!$user) {
            return false;
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $updateSql = "UPDATE users SET password = ? WHERE id = ?";
        $updateStmt = $this->conn->prepare($updateSql);
        $updateStmt->bind_param("si", $hashedPassword, $user["id"]);
        $ok = $updateStmt->execute();
        $updateStmt->close();
        return $ok;
    }

    public function getAllStaff()
    {
        $sql = "SELECT s.stuffId, s.userId, s.name, s.dob, s.gender, s.phone,
                       s.department, s.designation, s.shift, s.salary,
                       u.email, u.username
                FROM staff s
                INNER JOIN users u ON s.userId = u.id
                ORDER BY s.stuffId";
        $result = $this->conn->query($sql);
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function searchStaff($keyword)
    {
        $like = "%" . $keyword . "%";
        $sql = "SELECT s.stuffId, s.userId, s.name, s.dob, s.gender, s.phone,
                       s.department, s.designation, s.shift, s.salary,
                       u.email, u.username
                FROM staff s
                INNER JOIN users u ON s.userId = u.id
                WHERE s.stuffId LIKE ? OR s.name LIKE ? OR u.username LIKE ? OR s.department LIKE ?
                ORDER BY s.stuffId";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $like, $like, $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        $stmt->close();
        return $rows;
    }

    public function getStaffById($staffId)
    {
        $sql = "SELECT s.stuffId, s.userId, s.name, s.dob, s.gender, s.phone,
                       s.department, s.designation, s.shift, s.salary,
                       u.email, u.username
                FROM staff s
                INNER JOIN users u ON s.userId = u.id
                WHERE s.stuffId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $staffId);
        $stmt->execute();
        $result = $stmt->get_result();
        $staff = $result->fetch_assoc();
        $stmt->close();
        return $staff;
    }

    public function updateStaff($staffId, $name, $phone, $shift)
    {
        $this->conn->begin_transaction();
        try {
            $staff = $this->getStaffById($staffId);
            if (!$staff) {
                $this->conn->rollback();
                return false;
            }
            $userId = $staff["userId"];

            $sql1 = "UPDATE users SET name = ?, phone = ? WHERE id = ?";
            $stmt = $this->conn->prepare($sql1);
            $stmt->bind_param("ssi", $name, $phone, $userId);
            $stmt->execute();
            $stmt->close();

            $sql2 = "UPDATE staff SET name = ?, phone = ?, shift = ? WHERE stuffId = ?";
            $stmt = $this->conn->prepare($sql2);
            $stmt->bind_param("sssi", $name, $phone, $shift, $staffId);
            $stmt->execute();
            $stmt->close();

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }

    public function deleteStaff($staffId)
    {
        $this->conn->begin_transaction();
        try {
            $staff = $this->getStaffById($staffId);
            if (!$staff) {
                $this->conn->rollback();
                return false;
            }
            $userId = $staff["userId"];

            $sql1 = "DELETE FROM staff WHERE stuffId = ?";
            $stmt = $this->conn->prepare($sql1);
            $stmt->bind_param("i", $staffId);
            $stmt->execute();
            $stmt->close();

            $sql2 = "DELETE FROM users WHERE id = ?";
            $stmt = $this->conn->prepare($sql2);
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $stmt->close();

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }

    public function getAllMedicines()
    {
        $sql = "SELECT id, name, price, stock FROM medicines ORDER BY id";
        $result = $this->conn->query($sql);
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function getMedicineById($id)
    {
        $sql = "SELECT id, name, price, stock FROM medicines WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $med = $result->fetch_assoc();
        $stmt->close();
        return $med;
    }

    public function sellMedicine($medicineId, $quantity, $staffId)
    {
        $this->conn->begin_transaction();
        try {
            $med = $this->getMedicineById($medicineId);
            if (!$med || $quantity <= 0 || $med["stock"] < $quantity) {
                $this->conn->rollback();
                return false;
            }

            $totalPrice = $med["price"] * $quantity;

            $sql1 = "INSERT INTO sellmedicine (medicine_id, medicine_name, price, quantity, total_price, staff_id)
                     VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql1);
            $stmt->bind_param("isdidi", $med["id"], $med["name"], $med["price"], $quantity, $totalPrice, $staffId);
            $stmt->execute();
            $stmt->close();

            $sql2 = "UPDATE medicines SET stock = stock - ? WHERE id = ?";
            $stmt = $this->conn->prepare($sql2);
            $stmt->bind_param("ii", $quantity, $medicineId);
            $stmt->execute();
            $stmt->close();

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }

    public function getAllSales()
    {
        $sql = "SELECT id, medicine_id, medicine_name, price, quantity, total_price, staff_id, sold_at
                FROM sellmedicine
                ORDER BY id DESC";
        $result = $this->conn->query($sql);
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function deleteSale($saleId)
    {
        $sql = "DELETE FROM sellmedicine WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $saleId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
?>