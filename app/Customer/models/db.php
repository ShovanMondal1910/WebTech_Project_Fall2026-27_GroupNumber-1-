<?php
class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "user_db";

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

    public function userExist($UserName, $Email)
    {
        $sql = "SELECT id FROM customers WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $UserName);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function createUser($CustomerName, $DOB, $Gender, $CustomerPhone, $Address, $FilePath, $Citizen, $UserName, $Email, $Password)
    {
        $hashpassword = password_hash($Password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO customers (customer_name, dob, gender, phone, address, medical_doc, citizenship, username, email, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssssss", $CustomerName, $DOB, $Gender, $CustomerPhone, $Address, $FilePath, $Citizen, $UserName, $Email, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginUser($UserName, $Password)
    {
        $sql = "SELECT id, customer_name, username, password FROM customers WHERE username = ?";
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

    public function getCustomerByPhone($phone)
    {
        $sql = "SELECT customer_name, dob, gender, phone,email, address, medical_doc, citizenship FROM customers WHERE phone = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s",$phone);
        $stmt->execute();
        $result = $stmt->get_result();
        $customer = $result->fetch_assoc();
        $stmt->close();
        return $customer ?: null;
    }

    public function getCustomerByUsername($UserName)
    {
        $sql = "SELECT id, customer_name, dob, gender, phone, email, address, medical_doc, citizenship, username FROM customers WHERE username = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $UserName);
        $stmt->execute();
        $result = $stmt->get_result();
        $customer = $result->fetch_assoc();
        $stmt->close();
        return $customer ?: null;
    }

    public function phoneExists($phone)
    {
       $sql="SELECT id FROM customers WHERE phone = ? LIMIT 1";
       $stmt=$this->conn->prepare($sql);
       $stmt->bind_param("s",$phone);
       $stmt->execute();
       $stmt->store_result();
       $exist=$stmt->num_rows >0;
       $stmt->close();
       return $exist;
    }

    public function emailExists($email)
    {
        $sql = "SELECT id FROM customers WHERE email = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();
        return $exist;
    }

    public function updateCustomer($searchPhone, $phone, $email, $address)
    {
        $sql="UPDATE customers SET phone = ?, email = ?, address = ? WHERE phone = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss",$phone, $email, $address, $searchPhone);
        try
        {
            $success=$stmt->execute();
        }
        catch(mysqli_sql_exception $e)
        {
            $stmt->close();
            return false;
        }
        $stmt->close();
        return $success;
        
    }

    
public function deleteCustomerById($id)
{
    $findSql = "SELECT id FROM customers WHERE id = ? LIMIT 1";
    $findStmt = $this->conn->prepare($findSql);
    $findStmt->bind_param("i", $id);
    $findStmt->execute();

    $result = $findStmt->get_result();
    $row = $result ? $result->fetch_assoc() : null;
    $findStmt->close();

    if (!$row)
    {
        return false;
    }

    $customerId = (int)$row["id"];

    $this->conn->begin_transaction();

    try
    {
        $customerStmt = $this->conn->prepare(
            "DELETE FROM customers WHERE id = ?"
        );

        $customerStmt->bind_param("i", $customerId);
        $success = $customerStmt->execute();
        $customerStmt->close();

        if ($success)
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