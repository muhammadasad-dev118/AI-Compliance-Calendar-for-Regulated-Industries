<?php

namespace Database\Seeders;

use App\Models\System\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $tenant = \App\Models\System\Tenant::updateOrCreate(
            ['slug' => 'demo'],
            ['name' => 'Demo Company']
        );

        $user = \App\Models\System\User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'tenant_id' => $tenant->id,
            ]
        );

        // Assign Super Admin role if it exists
        if (\Spatie\Permission\Models\Role::where('name', 'Super Admin')->exists()) {
            $user->assignRole('Super Admin');
        }

        // --- Generate Dummy Data for the Tenant ---

        // 1. Compliance Items
        $complianceItems = \Database\Factories\ComplianceItemFactory::new()
            ->count(8)
            ->create(['tenant_id' => $tenant->id]);

        // 2. Drivers
        $drivers = \Database\Factories\Tenant\DriverFactory::new()
            ->count(15)
            ->create(['tenant_id' => $tenant->id]);

        // 3. Trucks
        $trucks = \Database\Factories\TruckFactory::new()
            ->count(10)
            ->create(['tenant_id' => $tenant->id]);

        // Link some trucks to drivers
        foreach ($trucks->take(5) as $index => $truck) {
            $truck->update(['driver_id' => $drivers[$index]->id]);
        }

        // 4. Documents & Alerts
        foreach ($drivers->take(10) as $driver) {
            $item = $complianceItems->random();
            
            // Create a document
            \Database\Factories\DocumentFactory::new()->create([
                'tenant_id' => $tenant->id,
                'documentable_id' => $driver->id,
                'documentable_type' => get_class($driver),
                'compliance_item_id' => $item->id,
            ]);

            // Create an alert
            \Database\Factories\AlertFactory::new()->create([
                'tenant_id' => $tenant->id,
                'compliance_item_id' => $item->id,
                'alertable_id' => $driver->id,
                'alertable_type' => get_class($driver),
            ]);
        }

        foreach ($trucks->take(5) as $truck) {
            $item = $complianceItems->random();

            // Create a document
            \Database\Factories\DocumentFactory::new()->create([
                'tenant_id' => $tenant->id,
                'documentable_id' => $truck->id,
                'documentable_type' => get_class($truck),
                'compliance_item_id' => $item->id,
            ]);

            // Create an alert
            \Database\Factories\AlertFactory::new()->create([
                'tenant_id' => $tenant->id,
                'compliance_item_id' => $item->id,
                'alertable_id' => $truck->id,
                'alertable_type' => get_class($truck),
            ]);
        }
    }
}
