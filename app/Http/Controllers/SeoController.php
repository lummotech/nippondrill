<?php

namespace App\Http\Controllers;

use App\Models\Kotoba;
use App\Models\ModuleSetting;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $sitemapUrl = url('/sitemap.xml');

        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /login',
            'Disallow: /api/',
            'Disallow: /hiragana-katakana/baca-kata/batch',
            'Disallow: /kanji/list',
            'Disallow: /kanji/stroke',
            'Disallow: /kanji/hafalan/batch',
            'Disallow: /kanji/menulis/batch',
            'Disallow: /kotoba/list',
            'Disallow: /kotoba/audio',
            'Disallow: /kotoba/latihan/batch',
            'Disallow: /kotoba/susun-kata/batch',
            '',
            "Sitemap: {$sitemapUrl}",
            '',
        ]);

        return response($content, 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function sitemap(): Response
    {
        $urls = [
            [
                'loc' => route('home'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
        ];

        // Only include active modules in sitemap so Google never gets 503 URLs from sitemap
        if (! ModuleSetting::isMaintenance('hiragana-katakana')) {
            $urls[] = [
                'loc' => route('hiragana-katakana.index'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ];
            $urls[] = [
                'loc' => route('hiragana-katakana.mengingat'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
            $urls[] = [
                'loc' => route('hiragana-katakana.baca-kata'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '0.8',
            ];
        }

        if (! ModuleSetting::isMaintenance('kanji')) {
            $urls[] = [
                'loc' => route('kanji.index'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ];
            foreach (['N4', 'N3', 'N2', 'N1'] as $lvl) {
                $urls[] = [
                    'loc' => route('kanji.index', ['level' => $lvl]),
                    'lastmod' => now()->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
            $urls[] = [
                'loc' => route('kanji.hafalan'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ];
            $urls[] = [
                'loc' => route('kanji.menulis'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ];
        }

        if (! ModuleSetting::isMaintenance('kotoba')) {
            $urls[] = [
                'loc' => route('kotoba.index'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ];
            foreach (Kotoba::CATEGORIES as $cat) {
                $urls[] = [
                    'loc' => route('kotoba.index', ['cat' => $cat]),
                    'lastmod' => now()->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.7',
                ];
            }
            $urls[] = [
                'loc' => route('kotoba.latihan'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ];
            $urls[] = [
                'loc' => route('kotoba.susun-kata'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $item) {
            $loc = htmlspecialchars($item['loc'], ENT_XML1, 'UTF-8');
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$loc}</loc>\n";
            $xml .= "    <lastmod>{$item['lastmod']}</lastmod>\n";
            $xml .= "    <changefreq>{$item['changefreq']}</changefreq>\n";
            $xml .= "    <priority>{$item['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= "</urlset>\n";

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
