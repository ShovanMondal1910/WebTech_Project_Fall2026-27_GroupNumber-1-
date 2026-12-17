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
        $daysString= implode(", ",$visitingDays);
        $fee = (int)$consultationFee;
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

    public function getDoctorByPhone($phone)
    {
        $sql  = "SELECT name, dob, gender, phone, email, address, licenseNo, specialization, degree, designation, visitingDays, visitingHours, consultationFee FROM doctor WHERE phone = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $result = $stmt->get_result();
        $doctor = $result->fetch_assoc();
        $stmt->close();
        return $doctor ?: null;
    }

    public function phoneExists($phone, $excludePhone = null)
    {
        if ($excludePhone !== null)
        {
            $sql  = "SELECT doctorId FROM doctor WHERE phone = ? AND phone != ? LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ss", $phone, $excludePhone);
        }
        else
        {
            $sql  = "SELECT doctorId FROM doctor WHERE phone = ? LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $phone);
        }
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function emailExists($email, $excludePhone = null)
    {
        if ($excludePhone !== null)
        {
            $sql  = "SELECT doctorId FROM doctor WHERE email = ? AND phone != ? LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ss", $email, $excludePhone);
        }
        else
        {
            $sql  = "SELECT doctorId FROM doctor WHERE email = ? LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $email);
        }
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function licenseExists($licenseNo, $excludePhone = null)
    {
        if ($excludePhone !== null)
        {
            $sql  = "SELECT doctorId FROM doctor WHERE licenseNo = ? AND phone != ? LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ss", $licenseNo, $excludePhone);
        }
        else
        {
            $sql  = "SELECT doctorId FROM doctor WHERE licenseNo = ? LIMIT 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $licenseNo);
        }
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function updateDoctor($searchPhone, $name, $dob, $gender, $phone, $email, $address, $licenseNo, $specialization, $degree, $designation, $visitingDays, $visitingHours, $consultationFee)
    {
        $daysString = implode(", ", $visitingDays);
        $fee        = (int)$consultationFee;

        $sql  = "UPDATE doctor SET name = ?, dob = ?, gender = ?, phone = ?, email = ?, address = ?, licenseNo = ?, specialization = ?, degree = ?, designation = ?, visitingDays = ?, visitingHours = ?, consultationFee = ? WHERE phone = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssssssssis", $name, $dob, $gender, $phone, $email, $address, $licenseNo, $specialization, $degree, $designation, $daysString, $visitingHours, $fee, $searchPhone);

        try
        {
            $success = $stmt->execute();
        }
        catch (mysqli_sql_exception $e)
        {
            $stmt->close();
            return false;
        }

        $stmt->close();
        return $success;
    }

    public function getAllDoctors($search = "")
    {
        $baseSql = "SELECT doctorId, name, dob, gender, phone, email, address, licenseNo, specialization, degree, designation, visitingDays, visitingHours, consultationFee FROM doctor";

        if ($search !== "")
        {
            $like = "%" . $search . "%";
            $sql  = $baseSql . " WHERE name LIKE ? OR phone LIKE ? OR email LIKE ? OR licenseNo LIKE ? OR specialization LIKE ? OR designation LIKE ? ORDER BY doctorId DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ssssss", $like, $like, $like, $like, $like, $like);
        }
        else
        {
            $sql  = $baseSql . " ORDER BY doctorId DESC";
            $stmt = $this->conn->prepare($sql);
        }

        $stmt->execute();
        $result  = $stmt->get_result();
        $doctors = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();
        return $doctors;
    }

    public function deleteDoctorByPhone($phone)
    {
        $findSql  = "SELECT doctorId, userId FROM doctor WHERE phone = ? LIMIT 1";
        $findStmt = $this->conn->prepare($findSql);
        $findStmt->bind_param("s", $phone);
        $findStmt->execute();
        $result = $findStmt->get_result();
        $row    = $result ? $result->fetch_assoc() : null;
        $findStmt->close();

        if (!$row)
        {
            return false;
        }

        $doctorId = (int)$row["doctorId"];
        $userId   = (int)$row["userId"];

        $this->conn->begin_transaction();

        try
        {
            $docStmt = $this->conn->prepare("DELETE FROM doctor WHERE doctorId = ?");
            $docStmt->bind_param("i", $doctorId);
            $docOk = $docStmt->execute();
            $docStmt->close();

            $userStmt = $this->conn->prepare("DELETE FROM user WHERE userId = ?");
            $userStmt->bind_param("i", $userId);
            $userOk = $userStmt->execute();
            $userStmt->close();

            if ($docOk && $userOk)
            {
                $this->conn->commit();
                return true;
            }
        }
        catch (mysqli_sql_exception $e)
        {
            $this->conn->rollback();
            return false;
        }

        $this->conn->rollback();
        return false;
    }
}
?>
