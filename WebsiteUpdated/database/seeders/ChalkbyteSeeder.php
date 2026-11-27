<?php

namespace Database\Seeders;

use App\Models\AboutSection;
use App\Models\ContactEnquiry;
use App\Models\Faq;
use App\Models\Feature;
use App\Models\HeroBanner;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\VisionMission;
use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ChalkbyteSeeder extends Seeder
{
    /**
     * Seed initial content for Chalkbyte LMS.
     */
    public function run(): void
    {
        // 1. Ensure default Admin user
        User::updateOrCreate(
            ['email' => 'admin@chalkbyte.com'],
            [
                'name' => 'Chalkbyte Administrator',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        // Also keep demo admin
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Demo Admin',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Website Settings
        WebsiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'site_name' => 'Chalkbyte',
                'tagline' => 'Learn Smarter. Build Your Future.',
                'logo' => null,
                'favicon' => null,
                'primary_color' => '#0866F5',
                'secondary_color' => '#1479FF',
                'email' => 'info@chalkbyte.tech',
                'phone' => '+1 (800) 242-5529',
                'address' => '2nd floor morey sadan, opp. Bajaj KTM showroom, Nagpur, Maharashtra 440001',
                'map_iframe' => null,
                'facebook_url' => 'https://facebook.com/chalkbyte',
                'twitter_url' => 'https://x.com/chalkbyte',
                'linkedin_url' => 'https://linkedin.com/company/chalkbyte',
                'instagram_url' => 'https://instagram.com/chalkbyte_edu',
                'youtube_url' => 'https://youtube.com/@chalkbyte',
                'footer_text' => 'Empowering learners with industry-focused education, practical skills, and career-transforming opportunities.',
                'meta_title' => 'Chalkbyte | Learn Smarter. Build Your Future.',
                'meta_description' => 'Join Chalkbyte and develop industry-ready skills with expert mentors, practical projects, flexible learning, and career-focused education.',
            ]
        );

        // 3. Hero Banner
        HeroBanner::updateOrCreate(
            ['id' => 1],
            [
                'badge_text' => 'NEXT-GEN LEARNING PLATFORM',
                'heading' => 'Learn Smarter. Build Your Future.',
                'subheading' => 'Master in-demand skills through modern learning and mentorship.',
                'description' => 'Join over 15,000 ambitious learners elevating their career trajectory. Gain hands-on project experience with personalized guidance from senior engineers and domain leaders.',
                'primary_btn_text' => 'Get Started →',
                'primary_btn_url' => '#contact',
                'secondary_btn_text' => 'Discover More →',
                'secondary_btn_url' => '#about',
                'image' => 'images/hero_3d_phone_model_isolated.png',
                'stat_badge_1_value' => '15,000+',
                'stat_badge_1_label' => 'Active Learners',
                'stat_badge_2_value' => '4.9 / 5.0',
                'stat_badge_2_label' => 'Trusted by 15,000+ students & learners',
                'is_active' => true,
            ]
        );

        // 4. About Us Section
        AboutSection::updateOrCreate(
            ['id' => 1],
            [
                'badge_title' => 'About Us',
                'heading' => 'Empowering Learners, Building Better Futures',
                'description' => 'Chalkbyte is a modern online learning platform dedicated to helping students, professionals, and lifelong learners achieve their goals through quality education.',
                'secondary_description' => null,
                'image' => 'images/about_3d_scene_hd.png',
                'stat_1_number' => '15,000+',
                'stat_1_label' => 'Graduated Students',
                'stat_2_number' => '250+',
                'stat_2_label' => 'Industry Mentors',
                'stat_3_number' => '94%',
                'stat_3_label' => 'Career Placement Rate',
                'is_active' => true,
            ]
        );

        // 5. Why Choose Us (Features)
        $features = [
            [
                'title' => 'Expert-Led Courses',
                'description' => 'Learn directly from seasoned industry practitioners with curriculum built for practical mastery.',
                'icon' => 'play',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Flexible Learning',
                'description' => 'Study on your own schedule with self-paced modules, recorded archives, and cloud workspaces.',
                'icon' => 'bar-chart',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Trusted Certification',
                'description' => 'Earn cryptographically verifiable credentials recognized by high-growth global technology employers.',
                'icon' => 'shield-check',
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => '24/7 Support',
                'description' => 'Get round-the-clock technical and academic guidance through dedicated mentors and community TAs.',
                'icon' => 'headphones',
                'display_order' => 4,
                'is_active' => true,
            ],
        ];

        Feature::truncate();
        foreach ($features as $feature) {
            Feature::create($feature);
        }

        // 6. Vision & Mission
        VisionMission::updateOrCreate(
            ['id' => 1],
            [
                'badge_title' => 'OUR CORE PILLARS',
                'heading' => 'Driven by Vision. Powered by Our Mission.',
                'subheading' => 'Our foundational philosophy centers on bridging skill gaps and enabling transformative career opportunities for all.',
                'vision_title' => 'Our Vision',
                'vision_subtitle' => 'Where we are guiding the future',
                'vision_description' => 'To be the world’s most trusted and transformative educational platform, empowering every learner regardless of geography to unlock economic opportunity through high-impact skills.',
                'vision_image' => 'images/vm_eye_icon_perfect.png',
                'vision_points' => [
                    'Global accessibility without geographic barriers',
                    'Lifelong upskilling pathways',
                    'Fostering diverse tech talent',
                ],
                'mission_title' => 'Our Mission',
                'mission_subtitle' => 'How we deliver value every day',
                'mission_description' => 'To deliver rigorous, accessible, and outcome-oriented education by combining top-tier industry practitioners with cutting-edge learning technologies and compassionate student support.',
                'mission_image' => 'images/vm_target_icon_perfect.png',
                'mission_points' => [
                    'Curriculum co-created with high-growth employers',
                    'Zero-compromise instructional quality and practical rigor',
                    'Guaranteed portfolio development with demonstrable code',
                ],
                'is_active' => true,
            ]
        );

        // 7. FAQs
        $faqs = [
            [
                'question' => 'How does the Chalkbyte learning model work?',
                'answer' => 'Chalkbyte delivers a hybrid model combining self-paced video modules, interactive cloud-based labs, weekly live mentor sessions, and capstone team projects. You learn at your own pace with continuous guidance from senior industry practitioners.',
                'category' => 'General',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'question' => 'Do I receive a verified certificate upon course completion?',
                'answer' => 'Yes! Students who successfully complete their courses and assessments receive a verified certificate from Chalkbyte.',
                'category' => 'Certificates',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'question' => 'Can I access course materials while working a full-time job?',
                'answer' => 'Absolutely. Our flexible learning platform allows you to access course materials anytime, anywhere, making it ideal for working professionals.',
                'category' => 'Schedule',
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'question' => 'What prerequisites are required before enrolling?',
                'answer' => 'Our foundational tracks require zero prior programming or design experience. For intermediate and advanced cohorts, recommended prerequisites are listed clearly on each syllabus page, alongside complimentary primer lessons.',
                'category' => 'Admissions',
                'display_order' => 4,
                'is_active' => true,
            ],
            [
                'question' => 'What kind of mentor support is included?',
                'answer' => 'Students receive direct access to industry mentors through weekly 1-on-1 code reviews, weekly group office hours, and our 24/7 student community Discord/Slack channels with dedicated teaching assistants.',
                'category' => 'Mentorship',
                'display_order' => 5,
                'is_active' => true,
            ],
            [
                'question' => 'What is the refund and cancellation policy?',
                'answer' => 'We offer a 100% no-questions-asked money-back guarantee within the first 14 days of cohort enrollment. If you feel Chalkbyte is not the right fit for your career goals, simply reach out to support for a prompt refund.',
                'category' => 'Billing',
                'display_order' => 6,
                'is_active' => true,
            ],
        ];

        Faq::truncate();
        foreach ($faqs as $faq) {
            Faq::create($faq);
        }

        // 8. Sample Contact Enquiries
        $enquiries = [
            [
                'name' => 'Jonathan Myers',
                'email' => 'j.myers@techcorp.io',
                'phone' => '+1 (555) 789-0123',
                'subject' => 'General Inquiry',
                'message' => 'Hello Chalkbyte Team! We are looking to upskill a cohort of 25 junior software engineers in advanced Laravel and cloud architecture. Could you please share corporate pricing and syllabus customization options?',
                'status' => 'new',
                'is_read' => false,
                'admin_notes' => null,
            ],
            [
                'name' => 'Ananya Deshmukh',
                'email' => 'ananya.deshmukh@gmail.com',
                'phone' => '+91 98765 43210',
                'subject' => 'Course Information',
                'message' => 'Hi, I am an undergraduate computer science student eager to join the upcoming winter cohort. Are there merit-based scholarships available for college students?',
                'status' => 'new',
                'is_read' => false,
                'admin_notes' => null,
            ],
            [
                'name' => 'Alex Morgan',
                'email' => 'alex@domain.com',
                'phone' => '+1 (800) 242-5529',
                'subject' => 'Admissions',
                'message' => 'I would like to speak with an admissions counselor regarding enrollment for the next term.',
                'status' => 'resolved',
                'is_read' => true,
                'admin_notes' => 'Contacted via email.',
            ],
        ];

        ContactEnquiry::truncate();
        foreach ($enquiries as $enquiry) {
            ContactEnquiry::create($enquiry);
        }
    }
}
