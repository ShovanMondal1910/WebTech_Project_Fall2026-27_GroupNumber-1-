<?php
class AdminDatabase{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "admin_bd";

    private $conn;
    public function __construct()
    {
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

    public function adminExist($username, $email)
    {
        $sql = "SELECT adminId FROM admins WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows()>0;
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


}


?>