<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Admin\Course\Course;
use App\Models\Admin\Test_Series\TestQuestion;
use App\Models\Admin\Test_Series\TestSeries;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [];

        $addUrl = function (string $loc, ?string $lastmod = null, string $changefreq = 'weekly', string $priority = '0.5') use (&$urls) {
            $urls[] = [
                'loc' => $loc,
                'lastmod' => $lastmod,
                'changefreq' => $changefreq,
                'priority' => $priority,
            ];
        };

        $addUrl(url('/'), now()->toDateString(), 'daily', '1.0');
        $addUrl(url('/courses'), now()->toDateString(), 'daily', '0.9');
        $addUrl(url('/test-series'), now()->toDateString(), 'daily', '0.9');

        Course::query()
            ->where('status', true)
            ->where('is_public', true)
            ->select(['slug', 'updated_at'])
            ->orderByDesc('updated_at')
            ->chunk(500, function ($courses) use ($addUrl) {
                foreach ($courses as $course) {
                    $addUrl(route('courses.show', $course->slug), optional($course->updated_at)->toDateString(), 'weekly', '0.8');
                }
            });

        TestSeries::query()
            ->where('status', true)
            ->where('is_public', true)
            ->select(['slug', 'updated_at'])
            ->orderByDesc('updated_at')
            ->chunk(500, function ($series) use ($addUrl) {
                foreach ($series as $testSeries) {
                    $addUrl(route('test-series.show', $testSeries->slug), optional($testSeries->updated_at)->toDateString(), 'weekly', '0.7');
                }
            });

        TestQuestion::query()
            ->where('status', true)
            ->whereHas('testSeries', function ($q) {
                $q->where('status', true)->where('is_public', true);
            })
            ->select(['id', 'slug', 'updated_at'])
            ->orderByDesc('updated_at')
            ->chunk(500, function ($questions) use ($addUrl) {
                foreach ($questions as $q) {
                    $slug = $q->slug ?: ($q->id . '-question');
                    $addUrl(route('questions.show', $slug), optional($q->updated_at)->toDateString(), 'monthly', '0.6');
                }
            });

        $xml = $this->renderSitemapXml($urls);

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    public function robots(): Response
    {
        $content = "User-agent: *\n";
        $content .= "Allow: /\n";
        $content .= "Sitemap: " . url('/sitemap.xml') . "\n";

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    private function renderSitemapXml(array $urls): string
    {
        $escape = fn ($value) => htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $out = [];
        $out[] = '<?xml version="1.0" encoding="UTF-8"?>';
        $out[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($urls as $u) {
            $out[] = '  <url>';
            $out[] = '    <loc>' . $escape($u['loc']) . '</loc>';
            if (!empty($u['lastmod'])) {
                $out[] = '    <lastmod>' . $escape($u['lastmod']) . '</lastmod>';
            }
            if (!empty($u['changefreq'])) {
                $out[] = '    <changefreq>' . $escape($u['changefreq']) . '</changefreq>';
            }
            if (!empty($u['priority'])) {
                $out[] = '    <priority>' . $escape($u['priority']) . '</priority>';
            }
            $out[] = '  </url>';
        }

        $out[] = '</urlset>';
        return implode("\n", $out) . "\n";
    }
}

