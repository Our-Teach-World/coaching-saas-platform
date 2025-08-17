<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
                'description' => 'Full access to all features and settings',
                'permissions' => [
                    'manage_users',
                    'manage_teachers',
                    'manage_students',
                    'manage_courses',
                    'manage_assignments',
                    'manage_notifications',
                    'manage_settings',
                    'view_reports',
                    'manage_attendance',
                    'manage_fees',
                ]
            ],
            [
                'name' => 'teacher',
                'display_name' => 'Teacher',
                'description' => 'Can manage courses, assignments, and students',
                'permissions' => [
                    'view_students',
                    'manage_courses',
                    'manage_assignments',
                    'grade_assignments',
                    'manage_attendance',
                    'send_notifications',
                    'view_reports',
                ]
            ],
            [
                'name' => 'student',
                'display_name' => 'Student',
                'description' => 'Can view courses, submit assignments, and receive notifications',
                'permissions' => [
                    'view_courses',
                    'submit_assignments',
                    'view_grades',
                    'view_attendance',
                    'receive_notifications',
                    'update_profile',
                ]
            ],
            [
                'name' => 'parent',
                'display_name' => 'Parent',
                'description' => 'Can view student progress and receive notifications',
                'permissions' => [
                    'view_student_progress',
                    'view_student_grades',
                    'view_student_attendance',
                    'receive_notifications',
                    'communicate_with_teachers',
                ]
            ]
        ];

        foreach ($roles as $roleData) {
            Role::updateOrCreate(
                ['name' => $roleData['name']],
                $roleData
            );
        }
    }
}
