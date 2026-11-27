<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_home_page_opens_separate_hero_page(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Chalkbyte');
        $response->assertSee('gazeCanvas');
        $response->assertDontSee('sections-container');
    }

    public function test_about_page_opens_as_separate_page(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
        $response->assertSee('About Us');
        $response->assertSee('id="about"', false);
        $response->assertDontSee('id="join-collab"', false);
        $response->assertDontSee('id="main-footer"', false);
    }

    public function test_why_choose_us_page_opens_as_separate_page(): void
    {
        $response = $this->get('/why-choose-us');

        $response->assertStatus(200);
        $response->assertSee('Why Choose Us');
        $response->assertSee('id="why-choose-us"', false);
    }

    public function test_vision_mission_page_opens_as_separate_page(): void
    {
        $response = $this->get('/vision-mission');

        $response->assertStatus(200);
        $response->assertSee('Vision &amp; Mission', false);
        $response->assertSee('id="vision-mission"', false);
    }

    public function test_faq_page_opens_as_separate_page(): void
    {
        $response = $this->get('/faq');

        $response->assertStatus(200);
        $response->assertSee('FAQ');
        $response->assertSee('id="faq"', false);
        $response->assertSee('page-faq');
        $response->assertSee('faq-hero-container');
        $response->assertSee('header-home');
        $response->assertDontSee('id="main-footer"', false);
    }

    public function test_contact_page_opens_as_separate_page(): void
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);
        $response->assertSee('Contact Us');
        $response->assertSee('id="contact"', false);
        $response->assertSee('page-contact');
        $response->assertSee('contact-hero-container');
        $response->assertSee('header-home');
        $response->assertDontSee('id="main-footer"', false);
    }
}
