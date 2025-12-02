<?php
class UserDAO {
    private $conn;
    private $table = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE - Returns UserEntity object on success
    public function create(UserEntity $user) {
        if ($this->emailExists($user->getEmail())) {
            return false;
        }

        $sql = "INSERT INTO users (name, last_name, email, role, living_place, birth_date, password) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssss", 
            $user->getName(), 
            $user->getLastName(), 
            $user->getEmail(), 
            $user->getRole(), 
            $user->getLivingPlace(), 
            $user->getBirthDate(), 
            $user->getPassword()
        );
        
        if ($stmt->execute()) {
            // Return the created user with ID
            return new UserEntity(
                $this->conn->insert_id,
                $user->getName(),
                $user->getLastName(), 
                $user->getEmail(),
                $user->getRole(),
                $user->getLivingPlace(),
                $user->getBirthDate(),
                $user->getPassword()
            );
        }
        return false;
    }

    // READ - Get all users as UserEntity objects
    public function getAll() {
        $sql = "SELECT user_ID, name, last_name, email, role, living_place, birth_date, password FROM users";
        $result = $this->conn->query($sql);
        
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = new UserEntity(
                $row['user_ID'],
                $row['name'],
                $row['last_name'],
                $row['email'],
                $row['role'],
                $row['living_place'],
                $row['birth_date'],
                $row['password']
            );
        }
        return $users;
    }

    // READ - Get user by ID
    public function getById($id) {
        $sql = "SELECT * FROM users WHERE user_ID = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            return new UserEntity(
                $row['user_ID'],
                $row['name'],
                $row['last_name'],
                $row['email'],
                $row['role'],
                $row['living_place'],
                $row['birth_date'],
                $row['password']
            );
        }
        return false;
    }

    // READ - Get user by email (for login)
    public function getByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            return new UserEntity(
                $row['user_ID'],
                $row['name'],
                $row['last_name'],
                $row['email'],
                $row['role'],
                $row['living_place'],
                $row['birth_date'],
                $row['password']
            );
        }
        return false;
    }

    // UPDATE
    public function update(UserEntity $user) {
        if ($this->emailExists($user->getEmail(), $user->getId())) {
            return false;
        }

        $sql = "UPDATE users SET name = ?, last_name = ?, email = ?, role = ?, living_place = ?, birth_date = ? 
                WHERE user_ID = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssi", 
            $user->getName(), 
            $user->getLastName(), 
            $user->getEmail(), 
            $user->getRole(), 
            $user->getLivingPlace(), 
            $user->getBirthDate(),
            $user->getId()
        );
        
        return $stmt->execute();
    }

    // UPDATE PASSWORD - NEW METHOD FOR FORGOT PASSWORD
    public function updatePassword($email, $newPassword) {
        $hashed_password = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $sql = "UPDATE users SET password = ? WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $hashed_password, $email);
        
        return $stmt->execute();
    }

    // DELETE
    public function delete($id) {
        $sql = "DELETE FROM users WHERE user_ID = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Check if email exists
    public function emailExists($email, $excludeId = null) {
        $sql = "SELECT user_ID FROM users WHERE email = ?";
        if ($excludeId) {
            $sql .= " AND user_ID != ?";
        }
        
        $stmt = $this->conn->prepare($sql);
        if ($excludeId) {
            $stmt->bind_param("si", $email, $excludeId);
        } else {
            $stmt->bind_param("s", $email);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }
}
?>