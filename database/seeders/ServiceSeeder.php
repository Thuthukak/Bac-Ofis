<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Basic Website Design',
                'description' => 'A professional 3–5 page website for small businesses looking to establish an online presence.',
                'base_price' => 4500.00,
                'is_active' => true
            ],
            [
                'name' => 'E-commerce Website',
                'description' => 'A fully functional online store with product listings, shopping cart and checkout functionality.',
                'base_price' => 12500.00,
                'is_active' => true
            ],
            [
                'name' => 'Corporate Website',
                'description' => 'A comprehensive business website with custom layouts, service pages and contact forms.',
                'base_price' => 8500.00,
                'is_active' => true
            ],
            [
                'name' => 'Landing Page Design',
                'description' => 'A conversion-focused landing page designed to generate leads and customer enquiries.',
                'base_price' => 2500.00,
                'is_active' => true
            ],
            [
                'name' => 'Website Maintenance',
                'description' => 'Monthly website updates, backups, security monitoring and general technical maintenance.',
                'base_price' => 850.00,
                'is_active' => true
            ],
            [
                'name' => 'Logo Design',
                'description' => 'Custom business logo with professional concepts and final high-resolution files.',
                'base_price' => 1800.00,
                'is_active' => true
            ],
            [
                'name' => 'Corporate Branding',
                'description' => 'A complete brand identity package including logo, business cards, letterhead and brand colours.',
                'base_price' => 3500.00,
                'is_active' => true
            ],
            [
                'name' => 'Social Media Graphics',
                'description' => 'A package of 10 custom-designed social media posts for your business.',
                'base_price' => 1200.00,
                'is_active' => true
            ],
            [
                'name' => 'Flyer Design',
                'description' => 'Professional promotional flyer design for print or digital distribution.',
                'base_price' => 650.00,
                'is_active' => true
            ],
            [
                'name' => 'Company Profile Design',
                'description' => 'A professionally designed 8–12 page company profile showcasing business services and capabilities.',
                'base_price' => 2800.00,
                'is_active' => true
            ],
            [
                'name' => 'Social Media Management',
                'description' => 'Monthly content creation, scheduling and management of business social media accounts.',
                'base_price' => 2500.00,
                'is_active' => true
            ],
            [
                'name' => 'Google Ads Management',
                'description' => 'Campaign setup, keyword research, optimisation and monthly performance reporting.',
                'base_price' => 1800.00,
                'is_active' => true
            ],
            [
                'name' => 'SEO Optimisation',
                'description' => 'Website optimisation to improve search engine visibility and organic traffic.',
                'base_price' => 2200.00,
                'is_active' => true
            ],
            [
                'name' => 'Email Marketing Campaign',
                'description' => 'Design and distribution of a promotional email campaign to your customer database.',
                'base_price' => 950.00,
                'is_active' => true
            ],
            [
                'name' => 'Product Photography',
                'description' => 'Professional product photography with edited, high-resolution digital images.',
                'base_price' => 1500.00,
                'is_active' => true
            ],
            [
                'name' => 'Computer Repair & Support',
                'description' => 'Computer diagnostics, troubleshooting, software installation and general repairs.',
                'base_price' => 650.00,
                'is_active' => true
            ],
            [
                'name' => 'Network Installation',
                'description' => 'Setup and configuration of office routers, Wi-Fi networks and connected devices.',
                'base_price' => 2500.00,
                'is_active' => true 
            ],
            [
                'name' => 'Business Email Setup',
                'description' => 'Professional domain email configuration for your business and employees.',
                'base_price' => 950.00,
                'is_active' => true 
            ],
            [
                'name' => 'Cloud Backup Setup',
                'description' => 'Configuration of automated cloud backups and business data protection..',
                'base_price' => 1200.00,
                'is_active' => true 
            ],
            [
                'name' => 'IT Consultation',
                'description' => 'One-hour business technology consultation and recommendations.',
                'base_price' => 750.00,
                'is_active' => true 
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    
    }
}