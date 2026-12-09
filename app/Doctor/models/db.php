<?php
class Database
{
    private $host   = "localhost";
    private $user   = "root";
    private $pass   = "";
    private $dbname = "pharmacy management system";

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->conn->connect_error)
        {
            die("Database connection failed: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if ($this->conn)
        {
            $this->conn->close();
        }
    }

    public function usernameExist($username)
    {
        $sql  = "SELECT userId FROM user WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function createDoctor($name, $dob, $gender, $phone, $email, $address,$licenseNo, $specialization, $degree, $designation,$visitingDays, $visitingHours, $consultationFee, $username, $password) {
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);
        $daysString   = implode(", ", $visitingDays);
        $fee          = (int)$consultationFee;
        $this->conn->begin_transaction();

        
        $userSql  = "INSERT INTO user (username, password) VALUES (?, ?)";
        $userStmt = $this->conn->prepare($userSql);
        $userStmt->bind_param("ss", $username, $hashPassword);
        $userStmt->execute();
        $newUserId = $this->conn->insert_id;
        $userStmt->close();

        
        $docSql  = "INSERT INTO doctor (userId, name, dob, gender, phone, email, address,licenseNo, specialization, degree, designation,visitingDays, visitingHours, consultationFee) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $docStmt = $this->conn->prepare($docSql);
        $docStmt->bind_param("issssssssssssi",$newUserId,$name, $dob, $gender, $phone, $email, $address,$licenseNo, $specialization, $degree, $designation,$daysString, $visitingHours, $fee);
        $success = $docStmt->execute();
        $docStmt->close();

        if ($success)
        {
            $this->conn->commit();
            return true;
        }

        $this->conn->rollback();
        return false;
    }

    public function loginDoctor($username, $password)
    {
        $sql  = "SELECT userId, username, password FROM user WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user["password"]))
        {
            return $user;
        }
        return null;
    }
}
?>
