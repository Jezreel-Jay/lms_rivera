<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
            $data = [
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'role' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
            ],
            [
                'name' => 'John Student',
                'email' => 'john@student.com',
                'role' => 'student',
                'password' => password_hash('student123', PASSWORD_DEFAULT),
            ],
            [
                'name' => 'June Instructor',
                'email' => 'june@instructor.com',
                'role' => 'instructor',
                'password' => password_hash('instructor123', PASSWORD_DEFAULT),
            ],
        ];

        // Insert multiple records
        $this->db->table('users')->insertBatch($data);
    }
}
