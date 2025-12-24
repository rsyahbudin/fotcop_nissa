<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Feature;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@nissafotcop.com'],
            [
                'name' => 'Admin',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $this->seedSettings();
        $this->seedCategories();
        $this->seedFeatures();
        $this->seedServices();
        $this->seedPortfolios();
        $this->seedTeamMembers();
        $this->seedTestimonials();
    }

    private function seedSettings(): void
    {
        $settings = [
            // General
            ['key' => 'site_name', 'value' => 'Nissa Fotcop', 'type' => 'text', 'group' => 'general'],
            ['key' => 'tagline', 'value' => 'Solusi Digital Printing Profesional', 'type' => 'text', 'group' => 'general'],
            ['key' => 'description', 'value' => 'Mitra percetakan digital terdepan untuk kebutuhan branding bisnis Anda. Kualitas premium dengan pengerjaan cepat dan presisi.', 'type' => 'textarea', 'group' => 'general'],
            ['key' => 'logo', 'value' => null, 'type' => 'image', 'group' => 'general'],

            // Contact
            ['key' => 'phone', 'value' => '+62 812 3456 7890', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'email', 'value' => 'hello@nissafotcop.id', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'address', 'value' => 'Jl. Percetakan Negara No. 123, Jakarta Pusat', 'type' => 'textarea', 'group' => 'contact'],
            ['key' => 'whatsapp', 'value' => '6281234567890', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'operating_hours', 'value' => 'Sen - Sab, 08:00 - 17:00', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'map_embed', 'value' => null, 'type' => 'textarea', 'group' => 'contact'],

            // Social
            ['key' => 'facebook', 'value' => 'https://facebook.com/nissafotcop', 'type' => 'url', 'group' => 'social'],
            ['key' => 'instagram', 'value' => 'https://instagram.com/nissafotcop', 'type' => 'url', 'group' => 'social'],
            ['key' => 'youtube', 'value' => null, 'type' => 'url', 'group' => 'social'],

            // Marketplace
            ['key' => 'shopee_url', 'value' => 'https://shopee.co.id/nissafotcop', 'type' => 'url', 'group' => 'marketplace'],
            ['key' => 'tokopedia_url', 'value' => 'https://tokopedia.com/nissafotcop', 'type' => 'url', 'group' => 'marketplace'],

            // Statistics
            ['key' => 'years_experience', 'value' => '8+', 'type' => 'text', 'group' => 'stats'],
            ['key' => 'projects_completed', 'value' => '10k+', 'type' => 'text', 'group' => 'stats'],
            ['key' => 'quality_rate', 'value' => '100%', 'type' => 'text', 'group' => 'stats'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }

    private function seedCategories(): void
    {
        $categories = [
            ['name' => 'Lanyards', 'slug' => 'lanyards', 'sort_order' => 1],
            ['name' => 'ID Cards', 'slug' => 'id-cards', 'sort_order' => 2],
            ['name' => 'Merchandise', 'slug' => 'merchandise', 'sort_order' => 3],
            ['name' => 'Large Format', 'slug' => 'large-format', 'sort_order' => 4],
            ['name' => 'Marketing Materials', 'slug' => 'marketing-materials', 'sort_order' => 5],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }

    private function seedFeatures(): void
    {
        $features = [
            [
                'title' => 'Premium Quality',
                'description' => 'Jaminan hasil cetak tajam, warna akurat, dan material tahan lama melalui proses QC ketat.',
                'icon' => 'verified',
                'color' => 'blue',
                'sort_order' => 1,
            ],
            [
                'title' => 'Express Printing',
                'description' => 'Mesin produksi kapasitas tinggi memastikan pesanan Anda selesai tepat waktu tanpa kompromi.',
                'icon' => 'bolt',
                'color' => 'amber',
                'sort_order' => 2,
            ],
            [
                'title' => 'Custom Design',
                'description' => 'Fleksibilitas desain penuh sesuai brand guideline. Tim kami siap membantu visualisasi ide Anda.',
                'icon' => 'palette',
                'color' => 'purple',
                'sort_order' => 3,
            ],
        ];

        foreach ($features as $feature) {
            Feature::updateOrCreate(['title' => $feature['title']], $feature);
        }
    }

    private function seedServices(): void
    {
        $lanyards = Category::where('slug', 'lanyards')->first();
        $merchandise = Category::where('slug', 'merchandise')->first();
        $largeFormat = Category::where('slug', 'large-format')->first();
        $marketing = Category::where('slug', 'marketing-materials')->first();

        $services = [
            [
                'title' => 'Marketing Materials',
                'subtitle' => 'Branding Essentials',
                'description' => 'Solusi cetak dokumen pemasaran untuk branding profesional yang memukau. Tersedia berbagai pilihan kertas premium.',
                'icon' => 'style',
                'category_id' => $marketing?->id,
                'specs' => [
                    ['label' => 'Bahan', 'value' => 'Art Carton 210-310gsm'],
                    ['label' => 'Finishing', 'value' => 'Laminasi Doff/Glossy'],
                    ['label' => 'Efek Khusus', 'value' => 'Spot UV & Hot Print Foil'],
                    ['label' => 'Ukuran', 'value' => 'Custom Size Available'],
                ],
                'sort_order' => 1,
            ],
            [
                'title' => 'Large Format Printing',
                'subtitle' => 'Outdoor & Indoor Promotion',
                'description' => 'Cetak ukuran besar untuk kebutuhan promosi outdoor maupun indoor. Tahan cuaca dengan ketajaman warna awet.',
                'icon' => 'aspect_ratio',
                'category_id' => $largeFormat?->id,
                'specs' => [
                    ['label' => 'Media', 'value' => 'Flexi China & Korea'],
                    ['label' => 'Durabilitas', 'value' => 'UV & Weather Resistant'],
                    ['label' => 'Kapasitas', 'value' => 'Lebar hingga 3.2m'],
                    ['label' => 'Finishing', 'value' => 'Eyelet / Selongsong'],
                ],
                'sort_order' => 2,
            ],
            [
                'title' => 'Custom Merchandise',
                'subtitle' => 'Corporate Gift & Souvenir',
                'description' => 'Souvenir unik untuk kebutuhan promosi perusahaan atau hadiah personal dengan metode UV printing.',
                'icon' => 'redeem',
                'category_id' => $merchandise?->id,
                'specs' => [
                    ['label' => 'Surface', 'value' => 'Keramik & Stainless Steel'],
                    ['label' => 'Teknologi', 'value' => 'UV Flatbed Printing'],
                    ['label' => 'ID Card', 'value' => 'PVC Premium Quality'],
                    ['label' => 'Warna', 'value' => 'Full Color HD'],
                ],
                'sort_order' => 3,
            ],
            [
                'title' => 'Cetak Lanyard',
                'subtitle' => 'Bahan Tisu & Polyester 2cm',
                'description' => 'Lanyard berkualitas tinggi untuk event, corporate, atau kebutuhan identitas karyawan.',
                'icon' => 'badge',
                'category_id' => $lanyards?->id,
                'specs' => [
                    ['label' => 'Bahan', 'value' => 'Tisu & Polyester'],
                    ['label' => 'Lebar', 'value' => '2cm Standard'],
                    ['label' => 'Print', 'value' => 'Full Color Sublimation'],
                    ['label' => 'Aksesoris', 'value' => 'Hook / ID Holder'],
                ],
                'sort_order' => 4,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['title' => $service['title']], $service);
        }
    }

    private function seedPortfolios(): void
    {
        $lanyards = Category::where('slug', 'lanyards')->first();
        $merchandise = Category::where('slug', 'merchandise')->first();
        $largeFormat = Category::where('slug', 'large-format')->first();

        $portfolios = [
            [
                'title' => 'Corporate Summit Kit',
                'subtitle' => 'Featured Project',
                'description' => 'Complete branding package including premium polyester lanyards, PVC ID cards, and custom booklets.',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCJwcVB9Vt8b-BU0enw7_3FPuig4jMuvV1DI1GNzkSfRjWDsl5QfIvcU_Xbb3nZEmMARsuv--6jih4imEUVXd8yZykBMPSKDeQQeukDU9GRbYKbw7USA7btU5sUAQprpPmnUCS9_t02QSH3KL6w_M4nFABqNtWlc2h0BCDSzSts_Y5Wvv9Uus5T6jxvvKmOjL_4uEQNsltbpB18JswFtltN6rzqYrvvfuyl0fF2bJVAuoM6xuFaDs232hjQ-QLqoYQllLJejzAsZRJy',
                'category_id' => $lanyards?->id,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Startup Mug Series',
                'subtitle' => 'Merchandise',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuATsZIuFmY9VoqSVfzA8vBT3Hqzpf6EdvznGnyAj3bepoPOxKRHJ9-CKPTLP4k8GcKzXnAWDisUxZeluis1Sxi8t6z8MOhgymnfnpW7aOi3IMupQJ_NRgRDrMaWTGpyugloaYS0fpEbPt0dGuUtEYpkQfT2KfH2200ukzVSKbj0iJ2x4Ba3dQ4sLFWUHy8xF2bU4-Ooe7jb6rCEPr8XHt0oSFwkhnuNnckPkO7wU6hNQQBwlPc_LG_VkSw-4VrS6rPY0977NUDmf_lt',
                'category_id' => $merchandise?->id,
                'is_featured' => false,
                'sort_order' => 2,
            ],
            [
                'title' => 'Event Banners',
                'subtitle' => 'Large Format',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBaHXoqqeC6gVNhvtr4TUgw8EieyrH5k2tNgrX-VwnEJO-7qmRGbPgCOptAgKF5dVctH5jZOK2VAQ7DY458kqLAUXPuNVbGki0ukBP2Id8pdJb7k0w_v_FmYMYAS_EB0G6mt7IhwxaGdTaVMs62TqtxtRT3Zsc-awOCOtFrMKWWQyAV9sxzUu2OXAMoEdrPRDcf3H_XQ_KnsSfwTJ7yCBxJZrWvcuyP4SkVUMrli3RYbgtBTN0K72KOrfpIsMathDqxlHDVtWHdguA7',
                'category_id' => $largeFormat?->id,
                'is_featured' => false,
                'sort_order' => 3,
            ],
        ];

        foreach ($portfolios as $portfolio) {
            Portfolio::updateOrCreate(['title' => $portfolio['title']], $portfolio);
        }
    }

    private function seedTeamMembers(): void
    {
        $members = [
            [
                'name' => 'Budi Santoso',
                'position' => 'Founder & CEO',
                'bio' => '15+ tahun pengalaman di industri percetakan offset dan digital, memimpin visi perusahaan.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Sarah Wijaya',
                'position' => 'Kepala Produksi',
                'bio' => 'Ahli dalam manajemen kualitas dan efisiensi operasional, memastikan zero defect.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Andi Pratama',
                'position' => 'Creative Lead',
                'bio' => 'Menjaga standar estetika dan membantu konsultasi desain untuk klien prioritas.',
                'sort_order' => 3,
            ],
        ];

        foreach ($members as $member) {
            TeamMember::updateOrCreate(['name' => $member['name']], $member);
        }
    }

    private function seedTestimonials(): void
    {
        $testimonials = [
            [
                'name' => 'Sarah W.',
                'position' => 'Marketing Manager',
                'content' => 'Hasil cetak brosur sangat tajam dan warnanya sesuai desain. Pelayanan cepat, order pagi sore sudah jadi!',
                'rating' => 5,
                'sort_order' => 1,
            ],
            [
                'name' => 'Budi Santoso',
                'position' => 'Event Organizer',
                'content' => 'Pesan X-Banner untuk event mendadak, sangat membantu. Kualitas bahan flexi-nya tebal dan kokoh.',
                'rating' => 5,
                'sort_order' => 2,
            ],
            [
                'name' => 'Dian P.',
                'position' => 'HR Specialist',
                'content' => 'Custom Tumbler untuk souvenir kantor hasilnya premium banget. Print UV-nya timbul dan awet. Recommended!',
                'rating' => 5,
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(['name' => $testimonial['name']], $testimonial);
        }
    }
}
