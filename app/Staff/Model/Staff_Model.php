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

    public function updateStaff($staffId, $name, $dob, $gender, $phone, $department, $designation, $shift, $salary, $email)
    {
        $this->conn->begin_transaction();
        try {
            $staff = $this->getStaffById($staffId);
            if (!$staff) {
                $this->conn->rollback();
                return false;
            }
            $userId = $staff["userId"];

            $sql1 = "UPDATE users SET name = ?, phone = ?, email = ? WHERE id = ?";
            $stmt = $this->conn->prepare($sql1);
            $stmt->bind_param("sssi", $name, $phone, $email, $userId);
            $stmt->execute();
            $stmt->close();

            $sql2 = "UPDATE staff
                     SET name = ?, dob = ?, gender = ?, phone = ?,
                         department = ?, designation = ?, shift = ?, salary = ?
                     WHERE stuffId = ?";
            $stmt = $this->conn->prepare($sql2);
            $stmt->bind_param("sssssssdi", $name, $dob, $gender, $phone, $department, $designation, $shift, $salary, $staffId);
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
}
?>