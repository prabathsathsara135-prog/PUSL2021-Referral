<?php
/**
 * Database connection configuration
 * Student Management System - PUSL2021 Referral Coursework (C1)
 *
 * Uses PDO with MySQL for a secure, prepared-statement based connection.
 */

class Database
{
    private string $host = "localhost";
    private string $db_name = "student_management_system";
    private string $username = "sms_user";
    private string $password = "SmsPass123!";
    private ?PDO $conn = null;

    public function getConnection(): PDO
    {
        if ($this->conn === null) {
            try {
                $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
                $this->conn = new PDO($dsn, $this->username, $this->password, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE  => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES    => false,
                ]);
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }
        }
        return $this->conn;
    }
}
