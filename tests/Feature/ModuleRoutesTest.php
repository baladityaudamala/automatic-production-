<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_access_employee_task_inventory_and_attendance_routes(): void
    {
        $manager = User::factory()->create([
            'role' => 'manager',
        ]);

        $this->actingAs($manager);

        $this->get('/employees')->assertOk();
        $this->get('/tasks')->assertOk();
        $this->get('/materials')->assertOk();
        $this->get('/attendance/dashboard')->assertOk();
    }

    public function test_operator_can_access_smart_qr_scan_page(): void
    {
        $operator = User::factory()->create([
            'role' => 'operator',
        ]);

        $this->actingAs($operator);

        $this->get('/attendance/scan')->assertOk();
    }
}
