<?php
class ProfileEntity {
    private $profile_ID;
    private $user_ID;
    private $nickname;
    private $profile_photo;
    private $bio;

    public function __construct($profile_ID = null, $user_ID = null, $nickname = null, $profile_photo = null, $bio = null) {
        $this->profile_ID = $profile_ID;
        $this->user_ID = $user_ID;
        $this->nickname = $nickname;
        $this->profile_photo = $profile_photo;
        $this->bio = $bio;
    }

    // Getters
    public function getProfileId() { return $this->profile_ID; }
    public function getUserId() { return $this->user_ID; }
    public function getNickname() { return $this->nickname; }
    public function getProfilePhoto() { return $this->profile_photo; }
    public function getBio() { return $this->bio; }

    // Setters
    public function setNickname($nickname) { 
        $this->nickname = $nickname;
        return true;
    }
    
    public function setProfilePhoto($profile_photo) { 
        $this->profile_photo = $profile_photo;
        return true;
    }
    
    public function setBio($bio) { 
        $this->bio = $bio;
        return true;
    }

    // Business logic
    public function hasProfilePhoto() {
        return !empty($this->profile_photo);
    }
    
    public function getProfilePhotoUrl() {
        if ($this->hasProfilePhoto()) {
            return '/user_management/' . $this->profile_photo;
        }
        return '/user_management/assets/images/default-avatar.png';
    }
}
?>