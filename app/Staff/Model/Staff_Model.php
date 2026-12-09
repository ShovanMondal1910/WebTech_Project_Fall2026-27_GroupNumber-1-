<?php
class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "section_t";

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

    // username already ache kina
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

    // email already ache kina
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

    // users table + stuff table, duto te ekshathe insert (ekta fail hole dutoi cancel)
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

            $sql2 = "INSERT INTO stuff (userId, name, dob, gender, phone, department, designation, shift, salary) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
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

    // user ta staff kina (stuff table e row ache kina)
    public function getStaff($userId)
    {
        $sql = "SELECT stuffId FROM stuff WHERE userId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $staff = $result->fetch_assoc();
        $stmt->close();
        return $staff;
    }
}
?>