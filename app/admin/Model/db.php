<?php
class AdminDatabase{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "pharmacy_db";

    private $conn;
    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_OFF);

        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if($this->conn->connect_error)
        {
            die("database connection failed" .$this->conn->connect_error);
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

    public function emailExist($email)
    {
        $sql = "SELECT adminId FROM admins WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function phoneExist($phone)
    {
        $sql = "SELECT adminId FROM admins WHERE phone = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function adminExist($username, $email)
    {
        $sql = "SELECT adminId FROM admins WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function createAdmin($name, $dob, $gender, $phone, $address, $designation, $permissions, $username, $email, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO admins (name, dob, gender, phone, email, address, designation, permissions, username, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssssss", $name, $dob, $gender, $phone, $email, $address, $designation, $permissions, $username, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginAdmin($UserName, $Password)
    {
        $sql = "SELECT adminId, name, designation, username, password FROM admins WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $UserName);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        $stmt->close();
        if($admin && password_verify($Password, $admin["password"]))
            {
                return $admin;
            }
        return null;
    }

    public function getAllAdmins($keyword = "")
    {
        if ($keyword === "")
        {
            $sql = "SELECT adminId, name, designation, status FROM admins ORDER BY adminId";
            $stmt = $this->conn->prepare($sql);
        }
        else
        {
            $like = "%" . $keyword . "%";
            $sql = "SELECT adminId, name, designation, status FROM admins
                    WHERE name LIKE ? OR CAST(adminId AS CHAR) = ?
                    ORDER BY adminId";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ss", $like, $keyword);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $admins = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $admins;
    }

    public function getAdminById($id)
    {
        $sql = "SELECT adminId, name FROM admins WHERE adminId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        $stmt->close();
        return $admin;
    }

    public function updateAdminName($id, $name)
    {
        $sql = "UPDATE admins SET name = ? WHERE adminId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $name, $id);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function deleteAdmin($id)
    {
        $sql = "DELETE FROM admins WHERE adminId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $deleted = $stmt->affected_rows > 0;
        $stmt->close();
        return $deleted;
    }

}
?>