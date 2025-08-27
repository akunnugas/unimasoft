<?php

class UserModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database; // Assuming you have a Database class that handles the PDO connection.
    }

    // Method to retrieve user data by username
    public function getUserByUsername($username)
    {
        try {
            // Prepare the SQL statement using the existing $this->db connection
            $this->db->query("SELECT * FROM user WHERE username = :username");

            // Bind the username parameter
            $this->db->bind(':username', $username);

            // Execute the query
            $this->db->execute();

            // Fetch the user data
            $user = $this->db->single();

            return $user; // Return the user data
        } catch (PDOException $e) {
            // Handle any database errors here
            echo "Database Error: " . $e->getMessage();
            return false;
        }
    }

    // Add other methods for user-related operations
}
