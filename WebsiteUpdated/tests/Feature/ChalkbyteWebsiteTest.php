<?php

namespace Tests\Feature;

use App\Models\ContactEnquiry;
use App\Models\Faq;
use App\Models\Feature;
use App\Models\HeroBanner;
use App\Models\User;
use App\Models\WebsiteSetting;
use Database\Seeders\ChalkbyteSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChalkbyteWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ChalkbyteSeeder::class);
    }

    /**
     * Test Homepage loads successfully with all mandatory sections.
     */
    public function test_homepage_loads_successfully_with_all_reference_sections(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Chalkbyte');
        // Hero Section
        $response->assertSee('NEXT-GEN LEARNING PLATFORM');
        $response->assertSee('Learn');
        $response->assertSee('Smarter.');
        $response->assertSee('Build');
        $response->assertSee('Your Future.');
        $response->assertSee('Trusted by 15,000+ students & learners');
        // About Us Section
        $response->assertSee('About Us');
        $response->assertSee('Empowering Learners,');
        $response->assertSee('Quality Education');
        $response->assertSee('Expert Mentors');
        $response->assertSee('Better Career Growth');
        // Why Choose Us Section
        $response->assertSee('WHY CHOOSE US');
        $response->assertSee('Expert-Led Courses');
        $response->assertSee('Flexible Learning');
        $response->assertSee('Trusted Certification');
        $response->assertSee('24/7 Support');
        // Vision & Mission Section
        $response->assertSee('OUR CORE PILLARS');
        $response->assertSee('Our Vision');
        $response->assertSee('Our Mission');
        // FAQ Section
        $response->assertSee('FREQUENTLY ASKED QUESTIONS');
        $response->assertSee('Got Questions? We Have');
        $response->assertSee('Answers.');
        $response->assertSee('How does the Chalkbyte learning model work?');
        // Join Our Team / Collaborate With Us Banner Section (before Contact Us)
        $response->assertSee('CAREERS &amp; PARTNERSHIPS', false);
        $response->assertSee('Join Our Team or Collaborate With Us');
        $response->assertSee('Join Our Team');
        $response->assertSee('Collaborate With Us');
        $response->assertDontSee('Become a Mentor');
        $response->assertDontSee('role="dialog"', false);
        $response->assertSee('href="#contact"', false);
        $response->assertSee('join_collab_banner.jpg');
        $html = $response->getContent();
        $this->assertLessThan(strpos($html, 'id="contact"'), strpos($html, 'id="join-collab"'));
        // Contact Us Section
        $response->assertSee('GET IN TOUCH');
        $response->assertSee('Contact Us');
        $response->assertSee('Send Us a Message');
        $response->assertSee('info@chalkbyte.tech');
        // Footer Section
        $response->assertSee('Quick Links');
        $response->assertSee('Our Learning');
        $response->assertSee('Stay Connected');
        $response->assertSee('Subscribe to our newsletter for latest updates.');
        $response->assertSee('2nd floor morey sadan, opp. Bajaj KTM showroom, Nagpur, Maharashtra 440001');
        $response->assertSee('info@chalkbyte.tech');
        $response->assertSee('Privacy Policy');
        $response->assertSee('Terms &amp; Conditions', false);
    }

    /**
     * Test Newsletter subscription from footer saves enquiry to database.
     */
    public function test_newsletter_subscription_saves_to_database(): void
    {
        $payload = [
            'email' => 'subscriber@example.com',
        ];

        $response = $this->postJson('/newsletter-subscribe', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('contact_enquiries', [
            'email' => 'subscriber@example.com',
            'subject' => 'Newsletter Subscription',
        ]);
    }

    /**
     * Test Contact Form submission saves into MySQL database.
     */
    public function test_contact_form_saves_enquiry_to_database(): void
    {
        $payload = [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'phone' => '+1 (800) 242-5529',
            'subject' => 'General Inquiry',
            'message' => 'Hello, this is an automated test message for Chalkbyte admissions.',
        ];

        $response = $this->post('/contact-submit', $payload);

        $response->assertStatus(302);
        $this->assertDatabaseHas('contact_enquiries', [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'subject' => 'General Inquiry',
        ]);
    }

    /**
     * Test Join Our Team and Collaborate With Us AJAX submissions save to database with tailored responses.
     */
    public function test_join_team_and_collab_ajax_submissions_save_to_database(): void
    {
        $teamResponse = $this->postJson('/contact-submit', [
            'name' => 'Jane Mentor',
            'email' => 'jane.mentor@example.com',
            'phone' => '+91 9876543210',
            'subject' => 'Join Our Team: Instructor / Subject Mentor',
            'message' => 'I have 6 years of full-stack engineering teaching experience.',
        ]);

        $teamResponse->assertStatus(200)
            ->assertJson(['success' => true]);
        $this->assertStringContainsString('applying to join', $teamResponse->json('message'));

        $this->assertDatabaseHas('contact_enquiries', [
            'email' => 'jane.mentor@example.com',
            'subject' => 'Join Our Team: Instructor / Subject Mentor',
        ]);

        $collabResponse = $this->postJson('/contact-submit', [
            'name' => 'Partner School',
            'email' => 'partner@school.edu',
            'subject' => 'Collaborate With Us: School / Institution Partnership',
            'message' => 'We would like to partner with Chalkbyte Academy for our senior students.',
        ]);

        $collabResponse->assertStatus(200)
            ->assertJson(['success' => true]);
        $this->assertStringContainsString('collaborating', $collabResponse->json('message'));

        $this->assertDatabaseHas('contact_enquiries', [
            'email' => 'partner@school.edu',
            'subject' => 'Collaborate With Us: School / Institution Partnership',
        ]);
    }

    /**
     * Test Contact Form validation works.
     */
    public function test_contact_form_requires_mandatory_fields(): void
    {
        $response = $this->post('/contact-submit', []);
        $response->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
    }

    /**
     * Test Admin authentication protection.
     */
    public function test_unauthenticated_user_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/admin/login');
    }

    /**
     * Test Authenticated Admin can access dashboard.
     */
    public function test_authenticated_admin_can_access_dashboard(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Admin Dashboard');
    }

    /**
     * Test Website header displays Web App button linking directly to React Web App admin login and /app routes work.
     */
    public function test_website_header_has_webapp_button_and_app_routes_work(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('/app/admin');
        $home->assertSee('/app/login');

        $appRoot = $this->get('/app');
        $appRoot->assertRedirect(route('webapp.admin'));

        $appAdminLogin = $this->get('/app/admin/login');
        $appAdminLogin->assertRedirect(route('webapp.admin'));

        $appAdmin = $this->get('/app/admin');
        $appAdmin->assertStatus(200);
        $appAdmin->assertSee('Chalkbyte');
        $appAdmin->assertSee('/webapp/assets/');

        $appSchoolAdmin = $this->get('/app/school-admin');
        $appSchoolAdmin->assertStatus(200);
        $appSchoolAdmin->assertSee('Chalkbyte');

        $appLogin = $this->get('/app/login');
        $appLogin->assertStatus(200);
        $appLogin->assertSee('/webapp/assets/');
    }
}
