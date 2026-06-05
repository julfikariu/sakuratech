<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Portfolio;

class PortfolioSeeder extends Seeder
{
    /**
     * Seed the portfolios table with data from the static partial.
     */
    public function run(): void
    {
        $portfolios = [
            [
                'title'       => 'CommerceHub',
                'description' => 'High-performance multi-vendor ecommerce platform with robust subscription logic and a fully custom checkout flow.',
                'thumb'       => 'frontend/img/ecom_admin.png',
                'link'        => '#',
                'status'      => 1,
            ],
            [
                'title'       => 'ClinicPro EMR',
                'description' => 'Comprehensive healthcare platform managing patient appointments, EMR data, and complex billing across multi-branch clinic networks.',
                'thumb'       => 'frontend/img/ecom_admin.png',
                'link'        => '#',
                'status'      => 1,
            ],
            [
                'title'       => 'EduFlow LMS',
                'description' => 'Modern Learning Management System featuring interactive courses, real-time quizzes, secure payments, and instructor analytics.',
                'thumb'       => 'frontend/img/ecom_admin.png',
                'link'        => '#',
                'status'      => 1,
            ],
            [
                'title'       => 'LogiTrack',
                'description' => 'Enterprise logistics application featuring fleet management, dynamic route optimization, and real-time live shipment tracking.',
                'thumb'       => 'frontend/img/helpdesk.png',
                'link'        => '#',
                'status'      => 1,
            ],
            [
                'title'       => 'HRSpace Core',
                'description' => 'Centralized HR management suite handling employee attendance parsing, automated payroll generation, and performance reviews.',
                'thumb'       => 'frontend/img/helpdesk.png',
                'link'        => '#',
                'status'      => 1,
            ],
            [
                'title'       => 'Eventix Platform',
                'description' => 'High-traffic event ticketing platform featuring interactive SVG seat mapping and automated QR-code based venue check-ins.',
                'thumb'       => 'frontend/img/helpdesk.png',
                'link'        => '#',
                'status'      => 1,
            ],
        ];

        foreach ($portfolios as $portfolio) {
            Portfolio::firstOrCreate(
                ['title' => $portfolio['title']],
                $portfolio
            );
        }
    }
}
