<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Seed the services table with data from the static service partial.
     */
    public function run(): void
    {
        $services = [
            [
                'title'             => 'Laravel Development',
                'slug'              => 'laravel-development',
                'short_description' => 'Secure, scalable, and highly maintainable web applications powered by Laravel & PHP 8+.',
                'description'       => '<p>We specialize in building enterprise-grade web applications using the Laravel framework. Our team delivers clean, testable, and scalable code following SOLID principles and Laravel best practices.</p><ul><li>Custom MVC architecture & modular design</li><li>Authentication, authorization & role-based access</li><li>Queue management, scheduling & background jobs</li><li>Database optimization & Eloquent ORM mastery</li><li>RESTful API development & third-party integrations</li></ul><p>Whether you need a SaaS platform, CRM, or internal business tool — we build it right with Laravel.</p>',
                'icon'              => 'fas fa-code',
                'sort_order'        => 1,
                'is_featured'       => true,
                'status'            => true,
            ],
            [
                'title'             => 'API Architecture',
                'slug'              => 'api-architecture',
                'short_description' => 'Build robust REST and GraphQL APIs that seamlessly integrate and enhance application functionality.',
                'description'       => '<p>We design and build scalable API ecosystems that power web apps, mobile applications, and third-party integrations. Our APIs are well-documented, versioned, and built for performance.</p><ul><li>RESTful API design following OpenAPI standards</li><li>GraphQL API development</li><li>API authentication (OAuth2, JWT, Sanctum)</li><li>Rate limiting, caching & performance optimization</li><li>Comprehensive API documentation with Swagger/Postman</li></ul><p>From microservices to monolithic backends — we architect APIs that scale with your business.</p>',
                'icon'              => 'fas fa-cubes',
                'sort_order'        => 2,
                'is_featured'       => true,
                'status'            => true,
            ],
            [
                'title'             => 'eCommerce Solutions',
                'slug'              => 'ecommerce-solutions',
                'short_description' => 'Custom carts, payment gateways, subscriptions, and multi-vendor marketplace features.',
                'description'       => '<p>We develop fully customized eCommerce platforms that deliver a smooth shopping experience, from browsing products to checkout. Whether you need a custom shop, marketplace, subscription model, or multi-vendor system — we design everything with performance, security and scalability in mind.</p><ul><li>Custom carts, products, categories & attributes</li><li>Secure checkout, coupons, shipping & taxation</li><li>Multi-vendor marketplace support</li><li>Payment integrations (Stripe, PayPal, SSLCommerz, Mobile Banking)</li><li>Admin dashboards & business analytics</li></ul><p>Integrated with payment gateways, inventory systems, analytics, automation and CRM tools for your business growth.</p>',
                'icon'              => 'fas fa-shopping-cart',
                'sort_order'        => 3,
                'is_featured'       => true,
                'status'            => true,
            ],
            [
                'title'             => 'Admin Dashboards',
                'slug'              => 'admin-dashboards',
                'short_description' => 'Data-rich back-offices with granular role/permission systems, analytics, and dynamic exports.',
                'description'       => '<p>We build powerful admin panels and dashboards that give you full control over your business operations. Our dashboards are designed for speed, usability, and data-driven decision making.</p><ul><li>Role & permission management systems</li><li>Real-time analytics & reporting dashboards</li><li>Dynamic data exports (PDF, Excel, CSV)</li><li>Activity logs & audit trails</li><li>Custom widgets & KPI tracking</li></ul><p>From simple admin panels to complex enterprise dashboards — we deliver solutions that empower your team.</p>',
                'icon'              => 'fas fa-laptop-code',
                'sort_order'        => 4,
                'is_featured'       => true,
                'status'            => true,
            ],
            [
                'title'             => 'Quality Assurance',
                'slug'              => 'quality-assurance',
                'short_description' => 'Our QA team guarantees top-notch functionality, security, and performance for every deployment.',
                'description'       => '<p>Our dedicated QA team ensures every product we deliver meets the highest standards of quality. We combine manual testing with automated testing strategies to catch bugs before they reach production.</p><ul><li>Functional & regression testing</li><li>Performance & load testing</li><li>Security vulnerability assessments</li><li>Automated test suites (PHPUnit, Pest, Cypress)</li><li>Cross-browser & responsive testing</li></ul><p>Quality is not an afterthought — it is built into every step of our development process.</p>',
                'icon'              => 'fas fa-mobile-alt',
                'sort_order'        => 5,
                'is_featured'       => false,
                'status'            => true,
            ],
            [
                'title'             => 'UI/UX & Frontend',
                'slug'              => 'ui-ux-frontend',
                'short_description' => 'Tailwind CSS, Vue/React integrations, strict accessibility standards, and delightful micro-interactions.',
                'description'       => '<p>We create beautiful, intuitive user interfaces that delight users and drive engagement. Our frontend team combines modern design principles with cutting-edge technologies to deliver exceptional user experiences.</p><ul><li>Tailwind CSS & modern CSS frameworks</li><li>Vue.js & React.js integrations</li><li>Responsive & mobile-first design</li><li>WCAG accessibility compliance</li><li>Micro-animations & interactive elements</li></ul><p>From wireframes to pixel-perfect implementations — we bring your vision to life.</p>',
                'icon'              => 'fas fa-drafting-compass',
                'sort_order'        => 6,
                'is_featured'       => false,
                'status'            => true,
            ],
            [
                'title'             => 'DevOps & CI/CD',
                'slug'              => 'devops-ci-cd',
                'short_description' => 'Docker, GitHub Actions pipelines, AWS/Linode cloud deployments, monitoring, and automated backups.',
                'description'       => '<p>We streamline your development workflow with modern DevOps practices. From containerization to continuous deployment — we automate everything so your team can focus on building features.</p><ul><li>Docker containerization & orchestration</li><li>CI/CD pipelines (GitHub Actions, GitLab CI)</li><li>AWS, DigitalOcean & Linode cloud deployments</li><li>Server monitoring & alerting</li><li>Automated backups & disaster recovery</li></ul><p>Ship faster, break less — with our DevOps expertise.</p>',
                'icon'              => 'fas fa-sync-alt',
                'sort_order'        => 7,
                'is_featured'       => false,
                'status'            => true,
            ],
            [
                'title'             => 'Maintenance & SLA',
                'slug'              => 'maintenance-sla',
                'short_description' => 'Proactive security updates, database performance tuning, bug fixes, and dedicated SLA support.',
                'description'       => '<p>We provide ongoing maintenance and support to keep your applications running smoothly. Our SLA-backed support ensures your business never faces extended downtime.</p><ul><li>Proactive security patches & updates</li><li>Database performance tuning & optimization</li><li>Bug fixes & feature enhancements</li><li>24/7 monitoring & incident response</li><li>Dedicated SLA support plans</li></ul><p>Your application is our responsibility — we keep it fast, secure, and always available.</p>',
                'icon'              => 'fas fa-life-ring',
                'sort_order'        => 8,
                'is_featured'       => false,
                'status'            => true,
            ],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }
    }
}
