<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Review;

class HomeController extends BaseController
{
    // Shared business details (single source of truth for all pages)
    private const BUSINESS_NAME = 'Apex Digital Solutions';
    private const TAGLINE = 'Smart Solutions. Better Business.';
    private const EMAIL = 'info@apexdigitalsolutions.co.za';
    private const PHONE = '011 555 0182';
    private const PHONE_INTL = '+27115550182';
    private const FOUNDER = 'Muziwake Cele';

    public function Home()
    {
        // Founder image (TODO: replace with the Apex founder image)
        $ownerImage = asset('/assets/images/mzwakhe.jpg');

        // Customize SEO data for Apex Digital Solutions home page
        $seoData = $this->mergeSeoData([
            'title' => 'Apex Digital Solutions - Smart Solutions. Better Business',
            'description' => 'Apex Digital Solutions is a digital agency based in Benoni, Gauteng, offering website development, graphic design, digital marketing and IT support to small and medium-sized businesses.',
            'keywords' => 'digital agency, website development, graphic design, digital marketing, IT support, small businesses, medium-sized businesses, Benoni, Gauteng',
            'og_title' => 'Apex Digital Solutions - Smart Solutions. Better Business.',
            'og_description' => 'Apex Digital Solutions is a digital agency based in Benoni, Gauteng, offering website development, graphic design, digital marketing and IT support to small and medium-sized businesses.',
        ]);

        // Services data for SEO and structured data
        // Note: The service icons use font-awesome icons
        $services = [
            [
                'title' => 'Basic Website Design',
                'description' => 'A professional 3–5 page website for small businesses looking to establish an online presence.',
                'icon' => 'desktop',
            ],
            [
                'title' => 'E-commerce Website',
                'description' => 'A fully functional online store with product listings, shopping cart and checkout functionality.',
                'icon' => 'shopping-cart',
            ],
            [
                'title' => 'Corporate Website',
                'description' => 'A comprehensive business website with custom layouts, service pages and contact forms.',
                'icon' => 'briefcase',
            ],
            [
                'title' => 'Landing Page Design',
                'description' => 'A conversion-focused landing page designed to generate leads and customer enquiries.',
                'icon' => 'bullhorn',
            ],
            [
                'title' => 'Website Maintenance',
                'description' => 'Monthly website updates, backups, security monitoring and general technical maintenance.',
                'icon' => 'tools',
            ],
            [
                'title' => 'Logo Design',
                'description' => 'Custom business logo with professional concepts and final high-resolution files.',
                'icon' => 'pencil-alt',
            ],
            [
                'title' => 'Corporate Branding',
                'description' => 'A complete brand identity package including logo, business cards, letterhead and brand colours.',
                'icon' => 'palette',
            ],
            [
                'title' => 'Social Media Graphics',
                'description' => 'A package of 10 custom-designed social media posts for your business.',
                'icon' => 'image',
            ],
            [
                'title' => 'Flyer Design',
                'description' => 'Professional promotional flyer design for print or digital distribution.',
                'icon' => 'file-alt',
            ],
            [
                'title' => 'Company Profile Design',
                'description' => 'A professionally designed 8–12 page company profile showcasing business services and capabilities.',
                'icon' => 'file-alt',
            ],
            [
                'title' => 'Social Media Management',
                'description' => 'Monthly content creation, scheduling and management of business social media accounts.',
                'icon' => 'image',
            ],
            [
                'title' => 'Google Ads Management',
                'description' => 'Campaign setup, keyword research, optimisation and monthly performance reporting.',
                'icon' => 'bullhorn',
            ],
            [
                'title' => 'SEO Optimisation',
                'description' => 'Website optimisation to improve search engine visibility and organic traffic.',
                'icon' => 'search',
            ],
            [
                'title' => 'Email Marketing Campaign',
                'description' => 'Design and distribution of a promotional email campaign to your customer database.',
                'icon' => 'envelope-open-text',
            ],
            [
                'title' => 'Product Photography',
                'description' => 'Professional product photography with edited, high-resolution digital images.',
                'icon' => 'image',
            ],
            [
                'title' => 'Computer Repair & Support',
                'description' => 'Computer diagnostics, troubleshooting, software installation and general repairs.',
                'icon' => 'laptop-medical',
            ],
            [
                'title' => 'Network Installation',
                'description' => 'Setup and configuration of office routers, Wi-Fi networks and connected devices.',
                'icon' => 'wifi',
            ],
            [
                'title' => 'Business Email Setup',
                'description' => 'Professional domain email configuration for your business and employees.',
                'icon' => 'envelope',
            ],
            [
                'title' => 'Cloud Backup Setup',
                'description' => 'Configuration of automated cloud backups and business data protection.',
                'icon' => 'cloud',
            ],
            [
                'title' => 'IT Consultation',
                'description' => 'One-hour business technology consultation and recommendations.',
                'icon' => 'cog',
            ],
        ];

        // Structured Data for SEO
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            'name' => self::BUSINESS_NAME,
            'alternateName' => 'Apex',
            'description' => $seoData['description'],
            'url' => $seoData['og_url'],
            'logo' => $seoData['og_image'],
            'image' => $seoData['og_image'],
            'founder' => [
                '@type' => 'Person',
                'name' => self::FOUNDER,
                'jobTitle' => 'Founder & CEO',
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Benoni',
                'addressRegion' => 'Gauteng',
                'addressCountry' => 'ZA',
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'customer service',
                'email' => self::EMAIL,
                'telephone' => self::PHONE_INTL,
                'availableLanguage' => ['English'],
            ],
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'South Africa',
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Apex Digital Solutions Services',
                'itemListElement' => array_map(function ($service) {
                    return [
                        '@type' => 'Offer',
                        'itemOffered' => [
                            '@type' => 'Service',
                            'name' => $service['title'],
                            'description' => $service['description'],
                        ],
                    ];
                }, $services),
            ],
        ];

        $reviews = Review::published()
            ->latestFirst()
            ->get(['id', 'client_name', 'service', 'rating', 'comment']);

        return Inertia::render('Home', [
            'ownerImage' => $ownerImage,
            'services' => $services,
            'reviews' => $reviews,
            'seo' => $seoData,
            'structuredData' => json_encode($structuredData),
        ]);
    }


    public function AdminAuth()
    {
        $seoData = $this->mergeSeoData([
            'title' => 'Admin Authentication - Apex Digital Solutions',
            'description' => 'Admin Authentication page for Apex Digital Solutions',
            'keywords' => 'admin login, admin authentication, Apex Digital Solutions admin',
            'og_title' => 'Admin Authentication | Apex Digital Solutions',
            'hero_image' => asset('assets/images/back-office-door.jpg'),
            'logo' => asset('assets/images/logo/apex-logo-vert.png'),
        ]);

        return Inertia::render('Admin', [
            'seo' => $seoData
        ]);
    }


    public function FaqIndex()
    {
        $seoData = $this->mergeSeoData([
            'title' => 'FAQ - Frequently Asked Questions About Our Services | Apex Digital Solutions',
            'description' => 'Get answers to common questions about our website development, graphic design, digital marketing and IT support services.',
            'keywords' => 'FAQ, website development, graphic design, digital marketing, IT support, Apex Digital Solutions',
            'og_title' => 'Frequently Asked Questions | Apex Digital Solutions',
            'og_description' => 'Find answers to your questions about our services. Professional digital support for small and medium-sized businesses.',
            'canonical_url' => config('app.url') . '/faq',
        ]);

        // Structured data for FAQ
        // (Answers about pricing/turnaround are placeholders - adjust to suit your demo)
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'What services do you offer?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'We offer website development, graphic design, digital marketing and IT support, including e-commerce websites, logo and brand design, social media management, SEO, Google Ads, network installation and cloud backup setup.'
                    ]
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Who is Apex Digital Solutions led by?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Apex Digital Solutions is led by Muziwake Cele, a seasoned professional with extensive experience in digital marketing, web development, and IT services. He is committed to delivering innovative solutions that help businesses thrive in the digital landscape.'
                    ]
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Who do you work with?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'We work with small and medium-sized businesses across South Africa, from start-ups establishing their first online presence to established companies looking to grow.'
                    ]
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Do you offer monthly or ongoing services?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Yes. We offer monthly services such as website maintenance, social media management and Google Ads management, so your business gets consistent ongoing support.'
                    ]
                ],
                [
                    '@type' => 'Question',
                    'name' => 'How do I request a quotation?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Contact us by email at info@apexdigitalsolutions.co.za or call 011 555 0182 and we will prepare a quotation tailored to your business needs.'
                    ]
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Where are you based?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'We are based in Benoni, Gauteng, and serve clients throughout South Africa.'
                    ]
                ],
            ]
        ];

        return Inertia::render('Faq', [
            'seo' => $seoData,
            'structuredData' => json_encode($structuredData),
        ]);
    }

    public function AboutUsIndex()
    {
        $logo = asset('assets/images/logo/apex-logo-vert.png');
        // TODO: replace with the Apex founder image
        $founderImage = asset('assets/images/Segale_high_res.jpeg');

        $seoData = $this->mergeSeoData([
            // Basic SEO
            'title' => 'About Us | Apex Digital Solutions',
            'description' => 'Meet Muziwake Cele, founder of Apex Digital Solutions, a Benoni-based digital agency delivering website development, graphic design, digital marketing and IT support for small and medium-sized businesses.',
            'keywords' => 'about Apex Digital Solutions, Muziwake Cele, digital agency Benoni, web development Gauteng, graphic design, digital marketing, IT support South Africa',
            'canonical_url' => url('/about-us'),

            // Open Graph (Facebook, LinkedIn, etc.)
            'og_title' => 'About Apex Digital Solutions',
            'og_description' => 'A digital agency led by Muziwake Cele, Founder & CEO, helping small and medium-sized businesses grow with smart digital solutions.',
            'og_image' => $logo,
            'og_url' => url('/about-us'),
            'og_type' => 'website',
            'og_site_name' => self::BUSINESS_NAME,

            // Twitter Card
            'twitter_card' => 'summary_large_image',
            'twitter_title' => 'About Apex Digital Solutions',
            'twitter_description' => 'A digital agency led by Muziwake Cele, Founder & CEO, helping small and medium-sized businesses grow with smart digital solutions.',
            'twitter_image' => $logo,

            // Additional SEO data
            'author' => self::BUSINESS_NAME,
            'robots' => 'index, follow',
            'revisit_after' => '7 days',
            'language' => 'en-ZA',
            'geo_region' => 'ZA-GP',
            'geo_placename' => 'Benoni, Gauteng, South Africa',

            // Breadcrumbs
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => url('/')],
                ['name' => 'About Us', 'url' => url('/about-us')]
            ],

            // Additional meta tags
            // TODO: replace with your Apex brand colour
            'theme_color' => '#178f7c',
            'msapplication_TileColor' => '#178f7c',
            'apple_mobile_web_app_capable' => 'yes',
            'apple_mobile_web_app_status_bar_style' => 'default',

            // Content freshness
            'last_modified' => now()->toISOString(),
            'published_time' => '2026-01-01T00:00:00+00:00',
            'modified_time' => now()->toISOString(),
        ]);

        // Structured Data for Schema.org
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => self::BUSINESS_NAME,
            'description' => 'Digital agency offering website development, graphic design, digital marketing and IT support to small and medium-sized businesses.',
            'url' => url('/'),
            'logo' => $logo,
            'image' => $founderImage,
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Benoni',
                'addressRegion' => 'Gauteng',
                'addressCountry' => 'ZA'
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => self::PHONE_INTL,
                'email' => self::EMAIL,
                'contactType' => 'customer service'
            ],
            'founder' => [
                '@type' => 'Person',
                'name' => self::FOUNDER,
                'jobTitle' => 'Founder & CEO',
            ],
            // TODO: replace with real Apex social profiles
            'sameAs' => [
                'https://web.facebook.com',
                'https://www.instagram.com',
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Digital & IT Services',
                'itemListElement' => [
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Website Development']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Graphic Design']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Digital Marketing']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'IT & Business Support']],
                ]
            ],
        ];

        // Business information for component use
        $businessInfo = [
            'contact' => [
                'phone' => self::PHONE,
                'whatsapp' => self::PHONE,
                'email' => self::EMAIL,
            ],
            'location' => [
                'address' => 'Benoni, Gauteng, South Africa',
            ],
            'founder' => self::FOUNDER,
            'founderTitle' => 'Founder & CEO',
            'tagline' => self::TAGLINE,
            // Mission, vision and values are placeholder copy - edit freely
            'mission' => 'Helping small and medium-sized businesses grow through smart digital solutions.',
            'vision' => 'To be the most trusted digital partner for growing businesses in South Africa.',
            'coreValues' => ['Innovation', 'Integrity', 'Quality', 'Reliability', 'Customer Focus'],
            'services' => [
                'Website Development',
                'Graphic Design',
                'Digital Marketing',
                'IT & Business Support',
            ]
        ];

        // Social media links (TODO: replace with real Apex profiles)
        $socialMedia = [
            'facebook' => 'https://web.facebook.com',
            'instagram' => 'https://www.instagram.com',
        ];

        // Images for the component
        $images = [
            'logo' => $logo,
            'founder' => $founderImage,
        ];

        return Inertia::render('AboutUS', [
            'seo' => $seoData,
            'structuredData' => $structuredData,
            'businessInfo' => $businessInfo,
            'socialMedia' => $socialMedia,
            'images' => $images
        ]);
    }

    public function ContactIndex()
    {
        // Customize SEO data for contact page
        $seoData = $this->mergeSeoData([
            'title' => 'Contact Us | Apex Digital Solutions',
            'description' => 'Contact Apex Digital Solutions to request a quotation. Call 011 555 0182 or email info@apexdigitalsolutions.co.za. Serving small and medium-sized businesses from Benoni, Gauteng, South Africa.',
            'keywords' => 'contact Apex Digital Solutions, request a quotation, digital agency Benoni, web development quote, IT support Gauteng',
            'og_title' => 'Contact Apex Digital Solutions',
            'og_description' => 'Ready to grow your business online? Get in touch today for a quotation from Apex Digital Solutions.',
            'og_type' => 'website',
            'og_url' => url('/contact'),
            'canonical_url' => url('/contact'),
            'twitter_title' => 'Contact Apex Digital Solutions',
            'twitter_description' => 'Get in touch today for a quotation from Apex Digital Solutions.',
        ]);

        // Structured Data for SEO
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'ContactPage',
            'mainEntity' => [
                '@type' => 'ProfessionalService',
                'name' => self::BUSINESS_NAME,
                'description' => 'Digital agency offering website development, graphic design, digital marketing and IT support.',
                'url' => config('app.url'),
                'telephone' => self::PHONE_INTL,
                'email' => self::EMAIL,
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => 'Benoni',
                    'addressRegion' => 'Gauteng',
                    'addressCountry' => 'ZA'
                ],
                // TODO: replace with real Apex social profiles
                'sameAs' => [
                    'https://web.facebook.com',
                    'https://www.instagram.com',
                ],
                'areaServed' => [
                    '@type' => 'Country',
                    'name' => 'South Africa'
                ],
                'serviceType' => [
                    'Website Development',
                    'Graphic Design',
                    'Digital Marketing',
                    'IT & Business Support',
                ]
            ]
        ];

        // Additional contact-specific data
        $contactInfo = [
            'phone' => self::PHONE,
            'whatsapp' => self::PHONE,
            'email' => self::EMAIL,
            'address' => 'Benoni, Gauteng, South Africa',
            'website' => 'www.apexdigitalsolutions.co.za',
            // Placeholder hours - adjust as needed
            'availability' => 'Monday to Friday, 08:00 - 17:00'
        ];

        return Inertia::render('ContactUs', [
            'seo' => $seoData,
            'structuredData' => json_encode($structuredData),
            'contactInfo' => $contactInfo,
        ]);
    }
}