<?php

namespace App\Services;

use App\Models\SeoSetting;

class SeoService
{
    /**
     * Get SEO settings for a page
     */
    public static function getSettings($pageName)
    {
        return SeoSetting::where('page_name', $pageName)->first() ?? new SeoSetting();
    }

    /**
     * Generate meta tags HTML
     */
    public static function generateMetaTags($data)
    {
        $html = '';

        if (isset($data['meta_title'])) {
            $html .= '<meta name="title" content="' . htmlspecialchars($data['meta_title']) . '">' . PHP_EOL;
        }

        if (isset($data['meta_description'])) {
            $html .= '<meta name="description" content="' . htmlspecialchars($data['meta_description']) . '">' . PHP_EOL;
        }

        if (isset($data['meta_keywords'])) {
            $html .= '<meta name="keywords" content="' . htmlspecialchars($data['meta_keywords']) . '">' . PHP_EOL;
        }

        // Open Graph tags
        if (isset($data['og_title'])) {
            $html .= '<meta property="og:title" content="' . htmlspecialchars($data['og_title']) . '">' . PHP_EOL;
        }

        if (isset($data['og_description'])) {
            $html .= '<meta property="og:description" content="' . htmlspecialchars($data['og_description']) . '">' . PHP_EOL;
        }

        if (isset($data['og_image'])) {
            $html .= '<meta property="og:image" content="' . htmlspecialchars($data['og_image']) . '">' . PHP_EOL;
        }

        if (isset($data['og_url'])) {
            $html .= '<meta property="og:url" content="' . htmlspecialchars($data['og_url']) . '">' . PHP_EOL;
        }

        // Twitter Card tags
        $html .= '<meta name="twitter:card" content="summary_large_image">' . PHP_EOL;
        if (isset($data['og_title'])) {
            $html .= '<meta name="twitter:title" content="' . htmlspecialchars($data['og_title']) . '">' . PHP_EOL;
        }
        if (isset($data['og_description'])) {
            $html .= '<meta name="twitter:description" content="' . htmlspecialchars($data['og_description']) . '">' . PHP_EOL;
        }
        if (isset($data['og_image'])) {
            $html .= '<meta name="twitter:image" content="' . htmlspecialchars($data['og_image']) . '">' . PHP_EOL;
        }

        // Robots
        $robots = 'index, follow';
        if (isset($data['index']) && !$data['index']) {
            $robots = str_replace('index', 'noindex', $robots);
        }
        if (isset($data['follow']) && !$data['follow']) {
            $robots = str_replace('follow', 'nofollow', $robots);
        }
        $html .= '<meta name="robots" content="' . $robots . '">' . PHP_EOL;

        // Canonical URL
        if (isset($data['canonical'])) {
            $html .= '<link rel="canonical" href="' . htmlspecialchars($data['canonical']) . '">' . PHP_EOL;
        }

        return $html;
    }

    /**
     * Generate JSON-LD schema markup
     */
    public static function generateSchemaMarkup($type, $data)
    {
        $schema = [];

        switch ($type) {
            case 'organization':
                $schema = [
                    '@context' => 'https://schema.org',
                    '@type' => 'Organization',
                    'name' => $data['name'] ?? 'BEST Safari Tanzania',
                    'url' => $data['url'] ?? config('app.url'),
                    'logo' => $data['logo'] ?? asset('images/logo.png'),
                    'description' => $data['description'] ?? '',
                    'sameAs' => $data['sameAs'] ?? [],
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'telephone' => $data['phone'] ?? '+255-123-456-789',
                        'contactType' => 'customer service',
                        'availableLanguage' => ['English', 'Swahili'],
                    ],
                ];
                break;

            case 'tourpackage':
                $schema = [
                    '@context' => 'https://schema.org',
                    '@type' => 'TouristTrip',
                    'name' => $data['name'] ?? '',
                    'description' => $data['description'] ?? '',
                    'image' => $data['image'] ?? '',
                    'offers' => [
                        '@type' => 'Offer',
                        'priceCurrency' => 'USD',
                        'price' => $data['price'] ?? '',
                        'availability' => 'https://schema.org/InStock',
                    ],
                    'duration' => $data['duration'] ?? '',
                    'touristType' => 'Adventure Tourism',
                ];
                break;

            case 'destination':
                $schema = [
                    '@context' => 'https://schema.org',
                    '@type' => 'TouristDestination',
                    'name' => $data['name'] ?? '',
                    'description' => $data['description'] ?? '',
                    'image' => $data['image'] ?? '',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressCountry' => 'TZ',
                        'addressRegion' => $data['region'] ?? '',
                    ],
                    'geo' => [
                        '@type' => 'GeoCoordinates',
                        'latitude' => $data['latitude'] ?? '',
                        'longitude' => $data['longitude'] ?? '',
                    ],
                ];
                break;

            case 'article':
                $schema = [
                    '@context' => 'https://schema.org',
                    '@type' => 'BlogPosting',
                    'headline' => $data['title'] ?? '',
                    'description' => $data['description'] ?? '',
                    'image' => $data['image'] ?? '',
                    'datePublished' => $data['date_published'] ?? '',
                    'dateModified' => $data['date_modified'] ?? '',
                    'author' => [
                        '@type' => 'Person',
                        'name' => $data['author'] ?? 'BEST Safari Tanzania',
                    ],
                    'publisher' => [
                        '@type' => 'Organization',
                        'name' => 'BEST Safari Tanzania',
                        'logo' => [
                            '@type' => 'ImageObject',
                            'url' => asset('images/logo.png'),
                        ],
                    ],
                    'mainEntityOfPage' => [
                        '@type' => 'WebPage',
                        '@id' => $data['url'] ?? '',
                    ],
                ];
                break;

            case 'website':
                $schema = [
                    '@context' => 'https://schema.org',
                    '@type' => 'WebSite',
                    'name' => $data['name'] ?? 'BEST Safari Tanzania',
                    'url' => $data['url'] ?? config('app.url'),
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => [
                            '@type' => 'EntryPoint',
                            'urlTemplate' => config('app.url') . '/search?q={search_term_string}',
                        ],
                        'query-input' => 'required name=search_term_string',
                    ],
                ];
                break;

            case 'breadcrumb':
                $items = $data['items'] ?? [];
                $schema = [
                    '@context' => 'https://schema.org',
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [],
                ];
                foreach ($items as $index => $item) {
                    $schema['itemListElement'][] = [
                        '@type' => 'ListItem',
                        'position' => $index + 1,
                        'name' => $item['name'],
                        'item' => $item['url'],
                    ];
                }
                break;
        }

        return $schema ? '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>' : '';
    }

    /**
     * Generate breadcrumb schema
     */
    public static function generateBreadcrumbSchema($items)
    {
        return self::generateSchemaMarkup('breadcrumb', ['items' => $items]);
    }

    /**
     * Generate FAQ schema
     */
    public static function generateFaqSchema($faqs)
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => [],
        ];

        foreach ($faqs as $faq) {
            $schema['mainEntity'][] = [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ];
        }

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';
    }

    /**
     * Generate Local Business schema
     */
    public static function generateLocalBusinessSchema($data)
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'TravelAgency',
            'name' => $data['name'] ?? 'BEST Safari Tanzania',
            'image' => $data['image'] ?? asset('images/logo.png'),
            'url' => $data['url'] ?? config('app.url'),
            'telephone' => $data['phone'] ?? '',
            'email' => $data['email'] ?? '',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $data['address'] ?? '',
                'addressLocality' => $data['city'] ?? 'Arusha',
                'addressRegion' => $data['region'] ?? 'Arusha',
                'addressCountry' => 'TZ',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => $data['latitude'] ?? '-3.3869',
                'longitude' => $data['longitude'] ?? '36.6830',
            ],
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                'opens' => '08:00',
                'closes' => '18:00',
            ],
            'sameAs' => $data['social_links'] ?? [],
        ];

        return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';
    }
}
