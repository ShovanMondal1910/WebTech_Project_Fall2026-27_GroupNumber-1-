<?php
class Database
{
    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $dbname = "pharmacy management system";

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->dbname);

        if ($this->conn->connect_error)
        {
            die("Database connection failed: " . $this->conn->connect_error);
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
    public function loginDoctor($username, $password)
    {
        $sql = "SELECT userId, username, password FROM user WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt)
        {
            return null;
        }
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        if ($user && password_verify($password, $user["password"]))
        {
            return $user;
        }
        return null;
    }

    public function loginDoctorByEmail($email, $password)
    {
        // Look up the doctor row to find the linked userId
        $sql = "SELECT u.userId, u.username, u.password
                FROM doctor d
                JOIN user u ON u.userId = d.userId
                WHERE d.email = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt)
        {
            return null;
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        if ($user && password_verify($password, $user["password"]))
        {
            return $user;
        }
        return null;
    }

    public function doctorExists($username, $email, $licenseNo)
    {
        $userSql = "SELECT 1 FROM user WHERE username = ?";
        $userStmt = $this->conn->prepare($userSql);
        if ($userStmt)
        {
            $userStmt->bind_param("s", $username);
            $userStmt->execute();
            $userStmt->store_result();
            $userExists = $userStmt->num_rows > 0;
            $userStmt->close();
            if ($userExists)
            {
                return true;
            }
        }

        $docSql = "SELECT 1 FROM doctor WHERE email = ? OR licenseNo = ?";
        $docStmt = $this->conn->prepare($docSql);
        if (!$docStmt)
        {
            return false;
        }
        $docStmt->bind_param("ss", $email, $licenseNo);
        $docStmt->execute();
        $docStmt->store_result();
        $docExists = $docStmt->num_rows > 0;
        $docStmt->close();
        return $docExists;
    }

    public function createDoctor(
        $name, $dob, $gender, $phone, $email, $address,
        $licenseNo, $specialization, $degree, $designation,
        $visitingDays, $visitingHours, $consultationFee, $username, $password
    ) {
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);
        $daysString = implode(", ", $visitingDays);
        $fee = (int)$consultationFee;

        $this->conn->begin_transaction();

        try
        {
            // 1. Save credentials to user table
            $userSql = "INSERT INTO user (username, password) VALUES (?, ?)";
            $userStmt = $this->conn->prepare($userSql);
            if (!$userStmt)
            {
                throw new Exception("User prepare failed");
            }
            $userStmt->bind_param("ss", $username, $hashPassword);
            if (!$userStmt->execute())
            {
                throw new Exception("User insert failed");
            }
            $newUserId = $this->conn->insert_id;
            $userStmt->close();

            // 2. Save remaining profile data to doctor table
            $docSql = "INSERT INTO doctor (
                            userId,
                            name, dob, gender, phone, email, address,
                            licenseNo, specialization, degree, designation,
                            visitingDays, visitingHours, consultationFee
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $docStmt = $this->conn->prepare($docSql);
            if (!$docStmt)
            {
                throw new Exception("Doctor prepare failed");
            }
            $docStmt->bind_param(
                "issssssssssssi",
                $newUserId,
                $name, $dob, $gender, $phone, $email, $address,
                $licenseNo, $specialization, $degree, $designation,
                $daysString, $visitingHours, $fee
            );
            if (!$docStmt->execute())
            {
                throw new Exception("Doctor insert failed");
            }
            $docStmt->close();

            $this->conn->commit();
            return true;
        }
        catch (Throwable $e)
        {
            $this->conn->rollback();
            return false;
        }
    }
}

?>