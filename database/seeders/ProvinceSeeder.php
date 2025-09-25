<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Province;

class ProvinceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $provinces = [
            ['id' => 11, 'name' => 'Hà Nội', 'name_slug' => 'ha-noi', 'full_name' => 'Thành phố Hà Nội', 'type' => 'thanh-pho'],
            ['id' => 12, 'name' => 'Hồ Chí Minh', 'name_slug' => 'ho-chi-minh', 'full_name' => 'Thành phố Hồ Chí Minh', 'type' => 'thanh-pho'],
            ['id' => 13, 'name' => 'Đà Nẵng', 'name_slug' => 'da-nang', 'full_name' => 'Thành phố Đà Nẵng', 'type' => 'thanh-pho'],
            ['id' => 14, 'name' => 'Hải Phòng', 'name_slug' => 'hai-phong', 'full_name' => 'Thành phố Hải Phòng', 'type' => 'thanh-pho'],
            ['id' => 15, 'name' => 'Cần Thơ', 'name_slug' => 'can-tho', 'full_name' => 'Thành phố Cần Thơ', 'type' => 'thanh-pho'],
            ['id' => 16, 'name' => 'Huế', 'name_slug' => 'hue', 'full_name' => 'Thành phố Huế', 'type' => 'thanh-pho'],
            ['id' => 17, 'name' => 'An Giang', 'name_slug' => 'an-giang', 'full_name' => 'Tỉnh An Giang', 'type' => 'tinh'],
            ['id' => 18, 'name' => 'Bắc Ninh', 'name_slug' => 'bac-ninh', 'full_name' => 'Tỉnh Bắc Ninh', 'type' => 'tinh'],
            ['id' => 19, 'name' => 'Cà Mau', 'name_slug' => 'ca-mau', 'full_name' => 'Tỉnh Cà Mau', 'type' => 'tinh'],
            ['id' => 20, 'name' => 'Cao Bằng', 'name_slug' => 'cao-bang', 'full_name' => 'Tỉnh Cao Bằng', 'type' => 'tinh'],
            ['id' => 21, 'name' => 'Đắk Lắk', 'name_slug' => 'dak-lak', 'full_name' => 'Tỉnh Đắk Lắk', 'type' => 'tinh'],
            ['id' => 22, 'name' => 'Điện Biên', 'name_slug' => 'dien-bien', 'full_name' => 'Tỉnh Điện Biên', 'type' => 'tinh'],
            ['id' => 23, 'name' => 'Đồng Nai', 'name_slug' => 'dong-nai', 'full_name' => 'Tỉnh Đồng Nai', 'type' => 'tinh'],
            ['id' => 24, 'name' => 'Đồng Tháp', 'name_slug' => 'dong-thap', 'full_name' => 'Tỉnh Đồng Tháp', 'type' => 'tinh'],
            ['id' => 25, 'name' => 'Gia Lai', 'name_slug' => 'gia-lai', 'full_name' => 'Tỉnh Gia Lai', 'type' => 'tinh'],
            ['id' => 26, 'name' => 'Hà Tĩnh', 'name_slug' => 'ha-tinh', 'full_name' => 'Tỉnh Hà Tĩnh', 'type' => 'tinh'],
            ['id' => 27, 'name' => 'Hưng Yên', 'name_slug' => 'hung-yen', 'full_name' => 'Tỉnh Hưng Yên', 'type' => 'tinh'],
            ['id' => 28, 'name' => 'Khánh Hòa', 'name_slug' => 'khanh-hoa', 'full_name' => 'Tỉnh Khánh Hòa', 'type' => 'tinh'],
            ['id' => 29, 'name' => 'Lai Châu', 'name_slug' => 'lai-chau', 'full_name' => 'Tỉnh Lai Châu', 'type' => 'tinh'],
            ['id' => 30, 'name' => 'Lâm Đồng', 'name_slug' => 'lam-dong', 'full_name' => 'Tỉnh Lâm Đồng', 'type' => 'tinh'],
            ['id' => 31, 'name' => 'Lạng Sơn', 'name_slug' => 'lang-son', 'full_name' => 'Tỉnh Lạng Sơn', 'type' => 'tinh'],
            ['id' => 32, 'name' => 'Lào Cai', 'name_slug' => 'lao-cai', 'full_name' => 'Tỉnh Lào Cai', 'type' => 'tinh'],
            ['id' => 33, 'name' => 'Nghệ An', 'name_slug' => 'nghe-an', 'full_name' => 'Tỉnh Nghệ An', 'type' => 'tinh'],
            ['id' => 34, 'name' => 'Ninh Bình', 'name_slug' => 'ninh-binh', 'full_name' => 'Tỉnh Ninh Bình', 'type' => 'tinh'],
            ['id' => 35, 'name' => 'Phú Thọ', 'name_slug' => 'phu-tho', 'full_name' => 'Tỉnh Phú Thọ', 'type' => 'tinh'],
            ['id' => 36, 'name' => 'Quảng Ngãi', 'name_slug' => 'quang-ngai', 'full_name' => 'Tỉnh Quảng Ngãi', 'type' => 'tinh'],
            ['id' => 37, 'name' => 'Quảng Ninh', 'name_slug' => 'quang-ninh', 'full_name' => 'Tỉnh Quảng Ninh', 'type' => 'tinh'],
            ['id' => 38, 'name' => 'Quảng Trị', 'name_slug' => 'quang-tri', 'full_name' => 'Tỉnh Quảng Trị', 'type' => 'tinh'],
            ['id' => 39, 'name' => 'Sơn La', 'name_slug' => 'son-la', 'full_name' => 'Tỉnh Sơn La', 'type' => 'tinh'],
            ['id' => 40, 'name' => 'Tây Ninh', 'name_slug' => 'tay-ninh', 'full_name' => 'Tỉnh Tây Ninh', 'type' => 'tinh'],
            ['id' => 41, 'name' => 'Thái Nguyên', 'name_slug' => 'thai-nguyen', 'full_name' => 'Tỉnh Thái Nguyên', 'type' => 'tinh'],
            ['id' => 42, 'name' => 'Thanh Hóa', 'name_slug' => 'thanh-hoa', 'full_name' => 'Tỉnh Thanh Hóa', 'type' => 'tinh'],
            ['id' => 43, 'name' => 'Tuyên Quang', 'name_slug' => 'tuyen-quang', 'full_name' => 'Tỉnh Tuyên Quang', 'type' => 'tinh'],
            ['id' => 44, 'name' => 'Vĩnh Long', 'name_slug' => 'vinh-long', 'full_name' => 'Tỉnh Vĩnh Long', 'type' => 'tinh'],
        ];

        foreach ($provinces as $province) {
            Province::updateOrCreate(
                ['id' => $province['id']],
                $province
            );
        }
    }
}
