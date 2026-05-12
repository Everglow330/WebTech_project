<?php
class User {
    private $conn;
    private $table_name = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    // --- Authentication Methods ---

    public function register($name, $email, $password, $address, $phone, $role) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO $this->table_name (name, email, password_hash, role, address, phone) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $name, $email, $hashed, $role, $address, $phone);
        return $stmt->execute();
    }

    public function emailExists($email) {
        $stmt = $this->conn->prepare("SELECT id FROM $this->table_name WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function verifyLogin($email, $password) {
        $stmt = $this->conn->prepare("SELECT id, name, password_hash, role FROM $this->table_name WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if ($user && password_verify($password, $user['password_hash'])) return $user;
        return false;
    }

    // --- Profile & Data Retrieval ---

    /**
     * FIXED: This function now exists only ONCE and contains all necessary fields.
     */
    public function getUserById($id) {
        $stmt = $this->conn->prepare("SELECT id, name, email, role, address, phone, profile_picture, password_hash FROM $this->table_name WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateProfile($id, $name, $email, $address, $phone, $profile_pic = null) {
        if ($profile_pic) {
            $stmt = $this->conn->prepare("UPDATE $this->table_name SET name=?, email=?, address=?, phone=?, profile_picture=? WHERE id=?");
            $stmt->bind_param("sssssi", $name, $email, $address, $phone, $profile_pic, $id);
        } else {
            $stmt = $this->conn->prepare("UPDATE $this->table_name SET name=?, email=?, address=?, phone=? WHERE id=?");
            $stmt->bind_param("ssssi", $name, $email, $address, $phone, $id);
        }
        return $stmt->execute();
    }

    public function checkCurrentPassword($id, $password) {
        $stmt = $this->conn->prepare("SELECT password_hash FROM $this->table_name WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        return ($res && password_verify($password, $res['password_hash']));
    }

    public function updatePassword($id, $hashed_password) {
        $stmt = $this->conn->prepare("UPDATE $this->table_name SET password_hash=? WHERE id=?");
        $stmt->bind_param("si", $hashed_password, $id);
        return $stmt->execute();
    }

    // --- Remember Me Token Methods ---

    public function storeRememberToken($u_id, $sel, $hash, $exp) {
        $stmt = $this->conn->prepare("INSERT INTO remember_tokens (user_id, selector, token_hash, expires_at) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $u_id, $sel, $hash, $exp);
        return $stmt->execute();
    }

    public function getRememberToken($sel) {
        $stmt = $this->conn->prepare("SELECT * FROM remember_tokens WHERE selector = ?");
        $stmt->bind_param("s", $sel);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function deleteToken($sel) {
        $stmt = $this->conn->prepare("DELETE FROM remember_tokens WHERE selector = ?");
        $stmt->bind_param("s", $sel);
        return $stmt->execute();
    }
}