<?php
class ProfileDAO {
    private $conn;
    private $table = "profiles";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get profile with user data joined
    public function getProfileWithUser($user_id) {
        $sql = "SELECT p.*, u.name, u.last_name, u.email, u.role, u.living_place, u.birth_date 
                FROM " . $this->table . " p 
                JOIN users u ON p.user_ID = u.user_ID 
                WHERE p.user_ID = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            return $result->fetch_assoc();
        }
        return null;
    }

    // Get all profiles with user data for admin
    public function getAllProfilesWithUsers() {
        $sql = "SELECT p.*, u.name, u.last_name, u.email, u.role, u.living_place, u.birth_date 
                FROM " . $this->table . " p 
                JOIN users u ON p.user_ID = u.user_ID";
        $result = $this->conn->query($sql);
        
        $profiles = [];
        while ($row = $result->fetch_assoc()) {
            $profiles[] = $row;
        }
        return $profiles;
    }

    // Update profile data
    public function updateProfile($user_id, $nickname, $profile_photo, $bio) {
        $sql = "UPDATE " . $this->table . " SET nickname = ?, profile_photo = ?, bio = ? WHERE user_ID = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssi", $nickname, $profile_photo, $bio, $user_id);
        return $stmt->execute();
    }
}
?>