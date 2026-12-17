<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\View\View;

class LocalSeoController extends Controller
{
    /**
     * Direktori utama seluruh 5 layanan Local SEO: /layanan
     */
    public function servicesHub(): View
    {
        $services = collect(config('local_seo.services', []))->values();
        $regions = $this->activeRegions();

        return view('local-seo.hub', [
            'service' => null,
            'services' => $services,
            'groupedRegions' => $regions->groupBy('region_group'),
            'totalRegions' => $regions->count(),
            'seoIndexable' => (bool) config('local_seo.indexable', false),
        ]);
    }

    /**
     * Direktori area layanan per kategori LP: /layanan/{service}
     */
    public function serviceIndex(string $service): View
    {
        $serviceData = config("local_seo.services.{$service}");
        abort_if(! is_array($serviceData), 404);

        $services = collect(config('local_seo.services', []))->values();
        $regions = $this->activeRegions();

        return view('local-seo.hub', [
            'service' => $serviceData,
            'services' => $services,
            'groupedRegions' => $regions->groupBy('region_group'),
            'totalRegions' => $regions->count(),
            'seoIndexable' => (bool) config('local_seo.indexable', false),
        ]);
    }

    /**
     * Halaman Local SEO per layanan & daerah: /layanan/{service}/{region}
     */
    public function show(string $service, string $region): View
    {
        $serviceData = config("local_seo.services.{$service}");
        abort_if(! is_array($serviceData), 404);

        $regions = $this->activeRegions();
        $regionData = $regions->firstWhere('slug', strtolower($region));
        abort_if(! is_array($regionData), 404);

        $otherServices = collect(config('local_seo.services', []))
            ->reject(fn (array $item): bool => $item['slug'] === $serviceData['slug'])
            ->values();

        $otherRegions = $regions
            ->reject(fn (array $item): bool => $item['slug'] === $regionData['slug'])
            ->sortByDesc(fn (array $item): int => $item['region_group'] === $regionData['region_group'] ? 1 : 0)
            ->take(8)
            ->values();

        return view('local-seo.page', [
            'service' => $serviceData,
            'region' => $regionData,
            'otherServices' => $otherServices,
            'otherRegions' => $otherRegions,
            'seoIndexable' => (bool) config('local_seo.indexable', false),
        ]);
    }

    /**
     * Dynamic XML Sitemap (/sitemap.xml).
     * URL /layanan* hanya ditambahkan saat config('local_seo.indexable') === true.
     */
    public function sitemap(): Response
    {
        $urls = [
            ['loc' => route('home'), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => route('about'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('services'), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('portfolio'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('products.index'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('giftsets.index'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('landing.seminar-kit'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('landing.corporate-gift'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('landing.thumbler'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('landing.buku-agenda'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('landing.flashdisk'), 'changefreq' => 'weekly', 'priority' => '0.9'],
        ];

        if ((bool) config('local_seo.indexable', false)) {
            $urls[] = ['loc' => route('local.services.hub'), 'changefreq' => 'weekly', 'priority' => '0.8'];
            $services = config('local_seo.services', []);
            $regions = $this->activeRegions();

            foreach ($services as $svc) {
                $urls[] = [
                    'loc' => route('local.service.index', $svc['slug']),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
                foreach ($regions as $reg) {
                    $urls[] = [
                        'loc' => route('local.service.region', [$svc['slug'], $reg['slug']]),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                    ];
                }
            }
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    private function activeRegions()
    {
        return collect(config('local_seo.regions', []))
            ->filter(fn (array $region): bool => (bool) ($region['active'] ?? false))
            ->values();
    }
}
