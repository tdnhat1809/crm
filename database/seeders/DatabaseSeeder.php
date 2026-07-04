<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create('vi_VN');

        // 1. Seed Parts
        $parts = [
            ['name' => 'Nhân sự (HR)', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Kinh doanh (Sales)', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Marketing', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Công nghệ (Tech)', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Kế toán (Accounting)', 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('parts')->insert($parts);
        $partIds = DB::table('parts')->pluck('id')->toArray();

        // 2. Seed Positions
        $positions = [
            ['name' => 'Giám đốc (Director)', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Trưởng phòng (Manager)', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Nhân viên chính thức (Staff)', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Thực tập sinh (Intern)', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Chuyên viên cao cấp (Senior)', 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('positions')->insert($positions);
        $positionIds = DB::table('positions')->pluck('id')->toArray();

        // 3. Seed Type Accounts (Roles)
        $typeAccounts = [
            ['name' => 'Quản trị viên (Admin)', 'description' => 'Toàn quyền hệ thống', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Quản lý (Manager)', 'description' => 'Quản lý bộ phận', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Nhân viên (User)', 'description' => 'Nhân viên tác nghiệp', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Khách (Guest)', 'description' => 'Chỉ xem báo cáo', 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('type_accounts')->insert($typeAccounts);
        $typeAccountIds = DB::table('type_accounts')->pluck('id')->toArray();

        // 4. Seed Teams
        $teams = [
            ['name' => 'Đội Tuyển dụng', 'part_id' => $partIds[0], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Đội Kinh doanh miền Bắc', 'part_id' => $partIds[1], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Đội Kinh doanh miền Nam', 'part_id' => $partIds[1], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Đội Phát triển phần mềm', 'part_id' => $partIds[3], 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Đội Kế toán tổng hợp', 'part_id' => $partIds[4], 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('teams')->insert($teams);
        $teamIds = DB::table('teams')->pluck('id')->toArray();

        // 5. Seed Users (50 users)
        // 5.1. Create default admin account
        $adminEmail = 'admin@company.com';
        DB::table('users')->insert([
            'name' => 'Trần Nhật Admin',
            'email' => $adminEmail,
            'password' => Hash::make('password'),
            'birthday' => '1995-10-15',
            'sex' => 0, // Nam
            'part_id' => $partIds[3], // Tech
            'position_id' => $positionIds[1], // Manager
            'type_work' => 0, // Fulltime
            'team_id' => $teamIds[3], // Tech Team
            'phone' => '0987654321',
            'address' => 'Hà Nội, Việt Nam',
            'status' => 0, // Đang làm
            'start_day' => now()->subYears(2),
            'type_account_id' => $typeAccountIds[0], // Admin role
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5.2. Create 49 random users
        $users = [];
        for ($i = 1; $i <= 49; $i++) {
            $firstName = $faker->firstName();
            $lastName = $faker->lastName();
            $name = $lastName . ' ' . $firstName;
            $email = Str::slug($lastName . $firstName) . $i . '@example.com';
            
            $users[] = [
                'name' => $name,
                'email' => $email,
                'password' => Hash::make('password'),
                'birthday' => $faker->date('Y-m-d', '2005-01-01'),
                'sex' => $faker->randomElement([0, 1]), // 0: nam, 1: nữ
                'part_id' => $faker->optional(0.9)->randomElement($partIds),
                'position_id' => $faker->optional(0.9)->randomElement($positionIds),
                'type_work' => $faker->randomElement([0, 1]), // 0: fulltime, 1: parttime
                'team_id' => $faker->optional(0.8)->randomElement($teamIds),
                'phone' => '0' . $faker->numerify('#########'),
                'address' => $faker->address(),
                'status' => $faker->randomElement([0, 0, 0, 0, 1]), // 80% đang làm, 20% nghỉ việc
                'start_day' => $faker->dateTimeBetween('-3 years', 'now'),
                'end_day' => $faker->optional(0.1)->dateTimeBetween('now', '+1 year'),
                'type_account_id' => $faker->optional(0.9)->randomElement($typeAccountIds),
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('users')->insert($users);
        $userIds = DB::table('users')->pluck('id')->toArray();

        // 6. Seed Care Customers
        $careCustomers = [];
        for ($i = 0; $i < 10; $i++) {
            $careCustomers[] = [
                'day' => $faker->date('Y-m-d'),
                'action' => $faker->randomElement(['Gọi điện tư vấn', 'Gửi email báo giá', 'Họp mặt trực tiếp', 'Demo sản phẩm']),
                'result' => $faker->randomElement(['Khách quan tâm, hẹn gặp lại', 'Khách từ chối vì giá cao', 'Đồng ý dùng thử', 'Yêu cầu gửi thêm thông tin']),
                'note' => $faker->sentence(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('care_customers')->insert($careCustomers);
        $careCustomerIds = DB::table('care_customers')->pluck('id')->toArray();

        // 7. Seed ATMs
        $atms = [
            ['name' => 'Vietcombank', 'code' => 'VCB', 'money_start' => 50000000, 'money_now' => 75000000, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Techcombank', 'code' => 'TCB', 'money_start' => 100000000, 'money_now' => 120000000, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'BIDV', 'code' => 'BIDV', 'money_start' => 30000000, 'money_now' => 15000000, 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('atms')->insert($atms);
        $atmIds = DB::table('atms')->pluck('id')->toArray();

        // 8. Seed Type Fees
        $typeFees = [
            ['name' => 'Tiền điện văn phòng', 'code' => 'F_ELEC', 'type' => 0, 'created_at' => now(), 'updated_at' => now()], // Chi
            ['name' => 'Tiền nước văn phòng', 'code' => 'F_WATER', 'type' => 0, 'created_at' => now(), 'updated_at' => now()], // Chi
            ['name' => 'Thu tiền bán hàng', 'code' => 'R_SALE', 'type' => 1, 'created_at' => now(), 'updated_at' => now()], // Thu
            ['name' => 'Phí dịch vụ tư vấn', 'code' => 'R_SERV', 'type' => 1, 'created_at' => now(), 'updated_at' => now()], // Thu
        ];
        DB::table('type_fees')->insert($typeFees);
        $typeFeeIds = DB::table('type_fees')->pluck('id')->toArray();

        // 9. Seed Salary Mechanisms
        $salaryMechanisms = [];
        foreach (array_slice($userIds, 0, 15) as $uId) {
            $salary = $faker->randomElement([8000000, 12000000, 15000000, 20000000]);
            $salaryMechanisms[] = [
                'user_id' => $uId,
                'salary' => $salary,
                'ot_day' => $faker->numberBetween(0, 5),
                'ot_hours' => $faker->numberBetween(0, 15),
                'responsibility' => $faker->randomElement([500000, 1000000, 0]),
                'enthusiasm' => $faker->randomElement([200000, 500000, 0]),
                'support' => $faker->randomElement([300000, 0]),
                'salary_keep' => $faker->randomElement([500000, 1000000, 0]),
                'salary_need_keep' => 5000000,
                'month_keep' => $faker->numberBetween(1, 12),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('salary_mechanisms')->insert($salaryMechanisms);

        // 10. Seed Recruitments
        $recruitments = [];
        for ($i = 0; $i < 5; $i++) {
            $recruitments[] = [
                'part_id' => $faker->randomElement($partIds),
                'position_id' => $faker->randomElement($positionIds),
                'number' => $faker->numberBetween(1, 5),
                'prioritize' => $faker->randomElement([0, 1, 2]),
                'deadline' => $faker->dateTimeBetween('now', '+3 months'),
                'user_id' => $faker->randomElement($userIds),
                'social' => 'Facebook, LinkedIn',
                'result' => $faker->randomElement([0, 1]),
                'status' => $faker->randomElement([0, 1, 2]),
                'obstacle' => $faker->optional(0.3)->sentence(),
                'solution' => $faker->optional(0.3)->sentence(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('recruitments')->insert($recruitments);
        $recruitmentIds = DB::table('recruitments')->pluck('id')->toArray();

        // 11. Seed Lists Recruitments (Candidates)
        $candidates = [];
        for ($i = 0; $i < 10; $i++) {
            $candidates[] = [
                'recruitment_id' => $faker->randomElement($recruitmentIds),
                'day' => $faker->dateTimeBetween('-1 month', 'now'),
                'name' => $faker->name(),
                'phone' => '0' . $faker->numerify('#########'),
                'birthday' => $faker->date('Y-m-d', '2000-01-01'),
                'interview' => $faker->randomElement([0, 1]),
                'user_id' => $faker->randomElement($userIds),
                'result' => $faker->randomElement([0, 1]),
                'day_work' => $faker->dateTimeBetween('now', '+1 month'),
                'note' => $faker->optional(0.5)->sentence(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('lists_recruitments')->insert($candidates);

        // 12. Seed Facilities
        $facilities = [];
        for ($i = 0; $i < 5; $i++) {
            $facilities[] = [
                'name' => $faker->randomElement(['Máy chiếu Sony', 'Bàn làm việc gỗ', 'Ghế công thái học', 'Tủ lạnh Panasonic', 'Điều hòa Daikin']),
                'number' => $faker->numberBetween(1, 10),
                'description' => $faker->sentence(),
                'status' => $faker->randomElement(['Mới', 'Cũ', 'Hỏng']),
                'position' => $faker->randomElement(['Phòng họp A', 'Phòng kỹ thuật', 'Khu sinh hoạt chung']),
                'need_user_id' => $faker->randomElement($userIds),
                'manager_user_id' => $faker->randomElement($userIds),
                'day' => $faker->dateTimeBetween('-6 months', 'now'),
                'note' => $faker->optional(0.3)->sentence(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('facilities')->insert($facilities);

        // 13. Seed Timesheets
        $timesheets = [];
        foreach (array_slice($userIds, 0, 20) as $uId) {
            for ($d = 1; $d <= 5; $d++) { // Seed 5 days for each user
                $timesheets[] = [
                    'user_id' => $uId,
                    'day' => now()->subDays($d)->format('Y-m-d'),
                    'number' => $faker->randomElement([1.0, 1.0, 1.0, 0.5, 0.0]), // Công làm việc
                    'hour' => $faker->randomElement([8.0, 8.0, 8.0, 4.0, 0.0]),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }
        DB::table('timesheets')->insert($timesheets);

        // 14. Seed Arranges
        $arranges = [];
        for ($i = 0; $i < 10; $i++) {
            $arranges[] = [
                'day' => $faker->dateTimeBetween('-1 month', 'now'),
                'name_arrange' => 'Sắp xếp lịch giao hàng Lô ' . $i,
                'name_customer' => $faker->name(),
                'address' => $faker->address(),
                'phone_customer' => '0' . $faker->numerify('#########'),
                'sale_user_id' => $faker->randomElement($userIds),
                'part_id' => $faker->randomElement($partIds),
                'team_id' => $faker->randomElement($teamIds),
                'user_id' => $faker->randomElement($userIds),
                'support_user_id' => $faker->randomElement($userIds),
                'type_arrange' => $faker->randomElement([0, 1]), // 0: mới, 1: cũ
                'result' => $faker->randomElement([0, 1, 2]), // 0: chưa bốc, 1: hoàn thành, 2: fail
                'reason_fail' => $faker->optional(0.2)->sentence(),
                'total_arrange' => $faker->numberBetween(10, 100),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('arranges')->insert($arranges);
        $arrangeIds = DB::table('arranges')->pluck('id')->toArray();

        // 15. Seed Customers
        $customers = [];
        for ($i = 0; $i < 15; $i++) {
            $customers[] = [
                'fullname' => $faker->name(),
                'phone' => '0' . $faker->numerify('#########'),
                'address' => $faker->address(),
                'source' => $faker->randomElement(['Facebook', 'Giới thiệu', 'Website', 'Tự tìm kiếm']),
                'classify' => $faker->randomElement([0, 1]),
                'product_sale' => $faker->randomElement(['Thiết bị A', 'Dịch vụ B', 'Giải pháp C']),
                'scale' => $faker->randomElement([0, 1, 2]),
                'care_customer_id' => $faker->randomElement($userIds),
                'information' => $faker->paragraph(),
                'potential' => $faker->randomElement([0, 1, 2]),
                'note' => $faker->optional(0.5)->sentence(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('customers')->insert($customers);
        $customerIds = DB::table('customers')->pluck('id')->toArray();

        // 16. Seed Shipments
        $shipments = [];
        for ($i = 0; $i < 8; $i++) {
            $shipments[] = [
                'car_money' => $faker->numberBetween(500000, 3000000),
                'arrange_id' => $faker->randomElement($arrangeIds),
                'customer_id' => $faker->randomElement($customerIds),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('shipments')->insert($shipments);
        $shipmentIds = DB::table('shipments')->pluck('id')->toArray();

        // 17. Seed Products
        $products = [];
        for ($i = 0; $i < 10; $i++) {
            $products[] = [
                'shipment_id' => $faker->randomElement($shipmentIds),
                'name' => $faker->randomElement(['Nhựa hạt nguyên sinh', 'Màng PP bọc hàng', 'Hạt màu công nghiệp', 'Keo dán công nghiệp']),
                'number_in' => $faker->numberBetween(100, 1000),
                'number_out' => $faker->numberBetween(50, 500),
                'price' => $faker->randomElement([50000, 120000, 250000]),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('products')->insert($products);
        $productIds = DB::table('products')->pluck('id')->toArray();

        // 18. Seed Sells
        $sells = [];
        for ($i = 0; $i < 8; $i++) {
            $sells[] = [
                'shipment_id' => $faker->randomElement($shipmentIds),
                'status' => $faker->randomElement([0, 1, 2]),
                'name' => 'Đơn bán hàng Vụ ' . $i,
                'shipment_revenue' => $faker->numberBetween(50000000, 200000000),
                'profit' => $faker->numberBetween(10000000, 50000000),
                'storage' => $faker->randomElement([0, 1]),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('sells')->insert($sells);
        $sellIds = DB::table('sells')->pluck('id')->toArray();

        // 19. Seed Sell Products
        $sellProducts = [];
        for ($i = 0; $i < 15; $i++) {
            $numSell = $faker->numberBetween(10, 100);
            $priceSell = $faker->randomElement([60000, 130000, 280000]);
            $sellProducts[] = [
                'product_id' => $faker->randomElement($productIds),
                'sell_id' => $faker->randomElement($sellIds),
                'sell_day' => $faker->date('Y-m-d'),
                'fullname_customer' => $faker->name(),
                'number_sell' => $numSell,
                'price_sell' => $priceSell,
                'revenue' => $numSell * $priceSell,
                'atm_id' => $faker->randomElement($atmIds),
                'number_product' => $faker->numberBetween(50, 200),
                'bagging' => $faker->randomElement([0, 1]),
                'number_bagging' => $faker->numberBetween(1, 5),
                'transport' => $faker->randomElement(['Xe tải công ty', 'Xe khách hàng', 'Giao hàng nhanh']),
                'note' => $faker->optional(0.3)->sentence(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('sell_products')->insert($sellProducts);

        // 20. Seed Storages
        $storages = [];
        for ($i = 0; $i < 5; $i++) {
            $storages[] = [
                'shipment_id' => $faker->randomElement($shipmentIds),
                'name_storage' => $faker->randomElement(['Kho số 1 - Hà Đông', 'Kho số 2 - Long Biên', 'Kho dự trữ trung tâm']),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('storages')->insert($storages);

        // 21. Seed Total Fees
        $totalFees = [];
        for ($i = 0; $i < 12; $i++) {
            $totalFees[] = [
                'day' => $faker->date('Y-m-d'),
                'content' => $faker->randomElement(['Thanh toán tiền điện tháng này', 'Thu tiền tạm ứng dự án', 'Mua sắm thiết bị văn phòng phẩm']),
                'money' => $faker->numberBetween(200000, 5000000),
                'type_fee_id' => $faker->randomElement($typeFeeIds),
                'atm_id' => $faker->randomElement($atmIds),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('total_fees')->insert($totalFees);
    }
}
