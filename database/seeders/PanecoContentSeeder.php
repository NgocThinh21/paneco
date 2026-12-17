<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\CompanyInfo;
use App\Models\CoreValue;
use App\Models\Employee;
use App\Models\HeroHighlight;
use App\Models\Office;
use App\Models\Project;
use App\Models\Service;
use App\Models\Software;
use Illuminate\Database\Seeder;

class PanecoContentSeeder extends Seeder
{
    public function run(): void
    {
        $company = CompanyInfo::query()->first() ?? new CompanyInfo;
        $company->fill([
            'name_vi' => 'Công ty TNHH PANECO Việt Nam',
            'name_en' => 'Paneco Viet Nam Company Limited',
            'tax_code' => '4201796727',
            'founded_date' => '2018-06-07',
            'charter_capital' => '1.000.000.000 VND',
            'legal_representative' => 'Trương Đức Kiệt',
            'phone' => '+84-936 270 853',
            'phone_2' => '0359 122 161',
            'email' => 'panconsxd@gmail.com',
            'slogan' => 'Triển khai bản vẽ kỹ thuật kết cấu thép tại Việt Nam và Nhật Bản',
            'greeting' => <<<'TEXT'
Công ty TNHH PANECO Việt Nam được thành lập vào ngày 07 tháng 6 năm 2018. Trải qua hơn 8 năm hình thành và phát triển, chúng tôi tự hào là một trong những đơn vị uy tín và chuyên sâu trong lĩnh vực triển khai bản vẽ chi tiết kết cấu thép, kiểm tra kỹ thuật và hoàn thiện hồ sơ cho các công trình dân dụng và công nghiệp tại Việt Nam và Nhật Bản.

Ngay từ những ngày đầu thành lập, PANECO Việt Nam đã xác định cho mình sứ mệnh không chỉ đơn thuần là đơn vị thực hiện kỹ thuật, mà còn là đối tác tin cậy đồng hành cùng khách hàng trong suốt hành trình xây dựng chất lượng và giá trị công trình bền vững.

Với đội ngũ kỹ sư nhiều năm kinh nghiệm, tinh thần trách nhiệm cao và sự am hiểu sâu sắc về tiêu chuẩn kỹ thuật Nhật Bản, chúng tôi không ngừng đổi mới, sáng tạo và cải tiến quy trình làm việc nhằm tối ưu hiệu suất, đảm bảo độ chính xác trong từng chi tiết bản vẽ, đồng thời nâng cao chất lượng dịch vụ theo hướng chuyên nghiệp và minh bạch.

Chúng tôi tin rằng sự hài lòng và tín nhiệm từ phía khách hàng chính là minh chứng rõ nét nhất cho uy tín và năng lực của PANECO. Chúng tôi cam kết giữ vững giá trị cốt lõi “Chính xác – Tận tâm – Chất lượng”.

Trân trọng cảm ơn Quý đối tác và Khách hàng đã luôn đồng hành cùng PANECO Việt Nam!
TEXT,
            'mission' => 'Triển khai bản vẽ chi tiết kết cấu thép, kiểm tra kỹ thuật và hoàn thiện hồ sơ cho công trình dân dụng, công nghiệp tại Việt Nam và Nhật Bản.',
            'vision' => 'Trở thành đơn vị uy tín trong lĩnh vực thiết kế, triển khai bản vẽ kết cấu thép và hỗ trợ kỹ thuật xây dựng tại Việt Nam.',
            'zalo_link' => 'https://zalo.me/0936270853',
        ]);
        $company->save();

        $banner = Banner::query()->orderBy('sort_order')->first() ?? new Banner;
        $banner->fill([
            'badge_text' => 'PANECO VIỆT NAM · THÀNH LẬP 2018',
            'badge_icon' => 'bi bi-buildings',
            'title' => 'Công ty TNHH PANECO Việt Nam',
            'description' => 'Triển khai bản vẽ chi tiết kết cấu thép, kiểm tra kỹ thuật và hoàn thiện hồ sơ cho các công trình dân dụng và công nghiệp tại Việt Nam và Nhật Bản.',
            'image' => 'banners/paneco-building.jpg',
            'button1_text' => 'Lĩnh vực hoạt động',
            'button1_link' => '#services',
            'button2_text' => 'Liên hệ Paneco',
            'button2_link' => '#contact',
            'sort_order' => 0,
            'is_active' => true,
        ]);
        $banner->save();

        foreach ([
            ['title' => 'Chính xác', 'subtitle' => 'Mọi bản vẽ kết cấu thép và thông số kỹ thuật đều được kiểm tra kỹ lưỡng theo tiêu chuẩn Nhật Bản.', 'icon' => 'bi-patch-check'],
            ['title' => 'Trung thực', 'subtitle' => 'Minh bạch trong giao tiếp, quy trình xử lý kỹ thuật và hợp tác với đối tác.', 'icon' => 'bi-shield-check'],
            ['title' => 'Đúng thời hạn', 'subtitle' => 'Tôn trọng tiến độ và giữ cam kết trong từng dự án.', 'icon' => 'bi-calendar-check'],
        ] as $order => $highlight) {
            HeroHighlight::query()->updateOrCreate(['title' => $highlight['title']], $highlight + ['sort_order' => $order, 'is_active' => true]);
        }
        foreach ([
            ['title' => 'Tạo bản vẽ kết cấu thép', 'description' => 'Triển khai bản vẽ chi tiết, Shop Drawing và hồ sơ kỹ thuật kết cấu thép theo tài liệu thiết kế của dự án.', 'icon' => 'bi-rulers'],
            ['title' => 'Thiết kế và thi công vật liệu xây dựng bằng thép', 'description' => 'Hỗ trợ triển khai các hạng mục và hồ sơ kỹ thuật liên quan đến kết cấu, vật liệu xây dựng bằng thép.', 'icon' => 'bi-buildings'],
            ['title' => 'Dịch vụ hỗ trợ thiết kế kiến trúc', 'description' => 'Phối hợp hồ sơ kiến trúc và kỹ thuật để hỗ trợ tiến độ, độ chính xác của công trình.', 'icon' => 'bi-pencil-ruler'],
        ] as $order => $service) {
            Service::query()->updateOrCreate(['title' => $service['title']], $service + ['sort_order' => $order]);
        }

        foreach ([
            ['title' => 'Dự án W', 'slug' => 'du-an-w', 'scale_value' => 700],
            ['title' => 'Dự án điện tử', 'slug' => 'du-an-dien-tu', 'scale_value' => 700],
            ['title' => 'PALTAR RDC', 'slug' => 'paltar-rdc', 'scale_value' => 2800],
            ['title' => 'AP5 xây dựng mới', 'slug' => 'ap5-xay-dung-moi', 'scale_value' => 1000],
            ['title' => 'LEXUS SHIBUYA', 'slug' => 'lexus-shibuya', 'scale_value' => 1500],
            ['title' => 'Hội phúc lợi SANKURO', 'slug' => 'hoi-phuc-loi-sankuro', 'scale_value' => 550],
            ['title' => 'Cánh tốc hành', 'slug' => 'canh-toc-hanh', 'scale_value' => 378],
            ['title' => 'Nhà máy đốt rác Hikarigaoka', 'slug' => 'nha-may-dot-rac-hikarigaoka', 'scale_value' => 575],
        ] as $order => $project) {
            Project::query()->updateOrCreate(['slug' => $project['slug']], [
                'title' => $project['title'],
                'slug' => $project['slug'],
                'category' => 'steel',
                'year' => 2018,
                'scale_value' => $project['scale_value'],
                'scale_unit' => 'tan',
                'work_detail' => 'Đơn hàng xây dựng đã nhận năm 2018',
                'description' => null,
                'thumbnail' => null,
                'is_featured' => true,
                'is_visible' => true,
            ]);
        }

        foreach ([
            ['name' => 'Trụ sở TP. Hồ Chí Minh', 'address' => '231-233 Lê Thánh Tôn, Phường Bến Thành, Quận 1, TP. Hồ Chí Minh'],
            ['name' => 'Chi nhánh Phan Rang', 'address' => '16 Nguyễn Thị Minh Khai, Phường Đô Vinh, TP. Phan Rang - Tháp Chàm, Tỉnh Ninh Thuận'],
        ] as $order => $office) {
            Office::query()->updateOrCreate(['name' => $office['name']], $office + ['sort_order' => $order]);
        }

        foreach ([
            ['name' => 'S/F REAL4', 'vendor' => 'Dotwell – Nhật Bản', 'category' => 'CAD chuyên sâu'],
            ['name' => 'Autodesk Revit', 'vendor' => 'Autodesk – Mỹ', 'category' => 'CAD chuyên sâu'],
            ['name' => 'Tekla Structures', 'vendor' => 'Trimble – Mỹ', 'category' => 'CAD chuyên sâu'],
            ['name' => 'Jisshihoushi', 'vendor' => '株式会社タイプ – Nhật Bản', 'category' => 'CAD phổ biến'],
            ['name' => 'FUTURE', 'vendor' => 'Syntech – Nhật Bản', 'category' => 'CAD phổ biến'],
            ['name' => 'AutoCAD', 'vendor' => 'Autodesk – Mỹ', 'category' => 'CAD phổ biến'],
        ] as $order => $software) {
            Software::query()->updateOrCreate(['name' => $software['name']], $software + ['sort_order' => $order]);
        }

        foreach ([
            ['full_name' => 'Nguyễn Minh Anh', 'position' => 'Trưởng nhóm kỹ thuật', 'department' => 'Kỹ thuật kết cấu', 'years_experience' => 12, 'software_skills' => 'Tekla Structures, AutoCAD', 'bio' => 'Phụ trách rà soát hồ sơ và phối hợp triển khai bản vẽ kết cấu thép.', 'photo' => 'employees/sample-01.jpg'],
            ['full_name' => 'Trần Quốc Bảo', 'position' => 'Kỹ sư kết cấu thép', 'department' => 'Kỹ thuật kết cấu', 'years_experience' => 9, 'software_skills' => 'S/F REAL4, AutoCAD', 'bio' => 'Tham gia triển khai bản vẽ chi tiết và kiểm tra thông số kỹ thuật.', 'photo' => 'employees/sample-02.jpg'],
            ['full_name' => 'Lê Hoàng Nam', 'position' => 'Kỹ sư triển khai bản vẽ', 'department' => 'Triển khai dự án', 'years_experience' => 7, 'software_skills' => 'Tekla Structures, Revit', 'bio' => 'Phối hợp hoàn thiện hồ sơ kỹ thuật cho các dự án công nghiệp.', 'photo' => 'employees/sample-03.jpg'],
            ['full_name' => 'Phạm Thùy Linh', 'position' => 'Điều phối viên dự án', 'department' => 'Điều phối dự án', 'years_experience' => 6, 'software_skills' => 'AutoCAD, Microsoft Office', 'bio' => 'Theo dõi tiến độ hồ sơ và kết nối thông tin giữa các nhóm dự án.', 'photo' => 'employees/sample-04.jpg'],
            ['full_name' => 'Võ Thành Trung', 'position' => 'Kỹ sư BIM', 'department' => 'BIM', 'years_experience' => 8, 'software_skills' => 'Autodesk Revit, Tekla Structures', 'bio' => 'Hỗ trợ phối hợp mô hình và kiểm tra tính nhất quán của hồ sơ.', 'photo' => 'employees/sample-05.jpg'],
        ] as $order => $employee) {
            Employee::query()->updateOrCreate(['full_name' => $employee['full_name']], $employee + ['sort_order' => $order, 'is_visible' => true]);
        }

        CoreValue::query()->whereIn('title', ['Chính xác', 'Tận tâm', 'Chất lượng'])->delete();
   }
}
