<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Mentor;
use App\Models\PageContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@mentorhub.com',
            'password' => Hash::make('admin123'),
            'is_admin' => true,
        ]);

        // Create Sample Mentors
        Mentor::create([
            'name' => 'John Smith',
            'designation' => 'Senior Product Manager',
            'company' => 'Google',
            'description' => 'Experienced product manager with 10+ years in tech startups and Fortune 500 companies. Specialized in product strategy, user research, and agile development.',
            'display_order' => 1,
            'is_active' => true,
        ]);

        Mentor::create([
            'name' => 'Sarah Johnson',
            'designation' => 'Lead Software Engineer',
            'company' => 'Microsoft',
            'description' => 'Full-stack developer passionate about clean code and mentoring. Expert in React, Node.js, and cloud architecture.',
            'display_order' => 2,
            'is_active' => true,
        ]);

        Mentor::create([
            'name' => 'Michael Chen',
            'designation' => 'Startup Founder & CEO',
            'company' => 'TechVenture Inc',
            'description' => 'Serial entrepreneur with 3 successful exits. Helps aspiring founders build and scale their startups.',
            'display_order' => 3,
            'is_active' => true,
        ]);

        Mentor::create([
            'name' => 'Emily Davis',
            'designation' => 'UX Design Director',
            'company' => 'Apple',
            'description' => 'Award-winning designer focused on creating intuitive and beautiful user experiences. Mentor in design thinking and user research.',
            'display_order' => 4,
            'is_active' => true,
        ]);

        // Create Page Contents
        PageContent::create([
            'section_key' => 'hero',
            'title' => 'Find Your Perfect Mentor',
            'content' => 'Connect with industry experts who can guide you on your professional journey. Get personalized mentorship from leaders at top companies.',
        ]);

        PageContent::create([
            'section_key' => 'services',
            'title' => 'Our Services',
            'content' => 'We offer one-on-one mentorship sessions, group workshops, career coaching, and startup consultation. Our mentors are carefully selected professionals with proven track records in their fields.',
        ]);

        PageContent::create([
            'section_key' => 'about',
            'title' => 'About MentorHub',
            'content' => 'MentorHub is a premier platform connecting aspiring professionals and entrepreneurs with experienced mentors from leading companies. We believe in the power of mentorship to transform careers and build successful businesses.',
        ]);

        PageContent::create([
            'section_key' => 'contact',
            'title' => 'Get In Touch',
            'content' => 'Ready to start your mentorship journey? Book an appointment with one of our expert mentors today. Fill out the form below and we\'ll get back to you within 24 hours.',
        ]);
    }
}
