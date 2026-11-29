<?php

namespace Database\Seeders;

use App\Enums\BorrowerType;
use App\Enums\UserRole;
use App\Models\Equipment;
use App\Models\EquipmentCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['Admin User', 'admin@valex.test', UserRole::Admin, null],
            ['Staff Member', 'staff@valex.test', UserRole::Staff, null],
            ['Student Borrower', 'student@valex.test', UserRole::Borrower, BorrowerType::Student],
            ['Faculty Borrower', 'faculty@valex.test', UserRole::Borrower, BorrowerType::Faculty],
        ];

        foreach ($users as [$name, $email, $role, $type]) {
            User::updateOrCreate(['email' => $email], [
                'name' => $name,
                'password' => Hash::make('password'),
                'role' => $role,
                'borrower_type' => $type,
                'is_active' => true,
            ]);
        }

        $catalog = [
            'Laptops' => [['Dell Latitude 5440', 'LAP-001', 5, 45000], ['MacBook Air M2', 'LAP-002', 3, 62000]],
            'Cameras' => [['Canon EOS 800D', 'CAM-001', 2, 38000], ['GoPro Hero 11', 'CAM-002', 2, 21000]],
            'Audio and Visual' => [['Epson Projector EB-X06', 'AV-001', 4, 28000], ['Wireless Microphone Set', 'AV-002', 3, 9500]],
            'Laboratory' => [['Digital Multimeter', 'LAB-001', 10, 1800], ['Soldering Station', 'LAB-002', 6, 3200]],
        ];

        foreach ($catalog as $categoryName => $items) {
            $category = EquipmentCategory::firstOrCreate(['name' => $categoryName]);

            foreach ($items as [$name, $tag, $qty, $value]) {
                if (! Equipment::where('asset_tag', $tag)->exists()) {
                    Equipment::register([
                        'equipment_category_id' => $category->id,
                        'name' => $name,
                        'asset_tag' => $tag,
                        'quantity_total' => $qty,
                        'replacement_value' => $value,
                    ]);
                }
            }
        }
    }
}
