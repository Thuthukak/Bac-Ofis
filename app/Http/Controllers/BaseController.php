<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class BaseController extends Controller
{
    /**
     * Get base SEO data that's common across all pages
     */
    protected function getBaseSeoData()
    {
        return [
            'title' => 'Apex Digital Solutions - Smart Solutions. Better Business',
            'description' => 'Apex Digital Solutions is a digital agency based in Benoni, Gauteng, offering website development, graphic design, digital marketing and IT support to small and medium-sized businesses.',
            'keywords' => 'digital agency, website development, graphic design, digital marketing, IT support, small businesses, medium-sized businesses',
            'og_title' => 'Apex Digital Solutions - Smart Solutions. Better Business.',
            'og_description' => 'Apex Digital Solutions is a digital agency based in Benoni, Gauteng, offering website development, graphic design, digital marketing and IT support to small and medium-sized businesses.',
            'og_image' => asset('assets/images/logo/apex-logo-vert.png'),
            'og_type' => 'website',
            'og_site_name' => 'Apex Digital Solutions',
            'og_url' => config('app.url'),
            'twitter_card' => 'summary_large_image',
            'canonical_url' => config('app.url'),
        ];
    }

    /**
     * Merge custom SEO data with base SEO data
     */
    protected function mergeSeoData(array $customData = [])
    {
        return array_merge($this->getBaseSeoData(), $customData);
    }

}
