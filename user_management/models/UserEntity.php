<?php
class UserEntity {
    private $user_ID;
    private $name;
    private $last_name;
    private $email;
    private $role;
    private $living_place;
    private $birth_date;
    private $password;

    public function __construct($user_ID = null, $name = '', $last_name = '', $email = '', $role = '', $living_place = '', $birth_date = '', $password = '') {
        $this->user_ID = $user_ID;
        $this->name = $name;
        $this->last_name = $last_name;
        $this->email = $email;
        $this->role = $role;
        $this->living_place = $living_place;
        $this->birth_date = $birth_date;
        $this->password = $password;
    }

    // Getters
    public function getId() { return $this->user_ID; }
    public function getName() { return $this->name; }
    public function getLastName() { return $this->last_name; }
    public function getFullName() { return $this->name . ' ' . $this->last_name; }
    public function getEmail() { return $this->email; }
    public function getRole() { return $this->role; }
    public function getLivingPlace() { return $this->living_place; }
    public function getBirthDate() { return $this->birth_date; }
    public function getPassword() { return $this->password; }

    // Setters with validation
    public function setName($name) { 
        if (preg_match('/^[a-zA-Z\s]+$/', $name)) {
            $this->name = $name;
            return true;
        }
        return false;
    }
    
    public function setLastName($last_name) { 
        if (preg_match('/^[a-zA-Z\s]+$/', $last_name)) {
            $this->last_name = $last_name;
            return true;
        }
        return false;
    }
    
    public function setEmail($email) { 
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->email = $email;
            return true;
        }
        return false;
    }
    
    public function setRole($role) { 
        if (in_array($role, ['user', 'influencer', 'admin'])) {
            $this->role = $role;
            return true;
        }
        return false;
    }
    
    public function setLivingPlace($living_place) { 
        $this->living_place = $living_place;
        return true;
    }
    
    public function setBirthDate($birth_date) { 
        $this->birth_date = $birth_date;
        return true;
    }
    
    public function setPassword($password) { 
        if (strlen($password) >= 6) {
            $this->password = password_hash($password, PASSWORD_DEFAULT);
            return true;
        }
        return false;
    }
    
    public function setHashedPassword($hashed_password) { 
        $this->password = $hashed_password;
        return true;
    }

    // Business logic methods
    public function isAdmin() {
        return $this->role === 'admin';
    }
    
    public function isInfluencer() {
        return $this->role === 'influencer';
    }
    
    public function getAge() {
        $birthDate = new DateTime($this->birth_date);
        $today = new DateTime();
        return $birthDate->diff($today)->y;
    }
    
    public function isAdult() {
        return $this->getAge() >= 18;
    }
    
    public function verifyPassword($password) {
        return password_verify($password, $this->password);
    }
}
?>