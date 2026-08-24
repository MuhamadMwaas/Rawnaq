<?php

namespace Tests\Feature;

use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Guard against raw translation keys leaking into the UI (e.g. a resource
 * label showing "resources.contact_message.plural_label" because the lang
 * file used a different key spelling).
 *
 * Scans app/ + resources/views for literal __()/trans() keys in the project
 * namespaces and asserts they exist in BOTH ar and en. Dynamic keys ending
 * with a dot (enum-built, e.g. "shop.status_") are skipped — their segments
 * are covered manually in the lang files.
 */
class TranslationCoverageTest extends TestCase
{
    private const NAMESPACES = [
        'resources', 'shop', 'common', 'whatsapp', 'pages', 'settings', 'widgets', 'languages',
    ];

    #[Test]
    public function every_referenced_key_exists_in_both_locales(): void
    {
        $keys = $this->collectReferencedKeys();

        // مفاتيح ديناميكية (بادئة تنتهي بنقطة أو شرطة سفلية، تُبنى من Enums)
        // — شرائحها مغطاة باختبار enum_dynamic_segments_exist أدناه
        $keys = array_values(array_filter(
            $keys,
            fn ($k) => ! str_ends_with($k, '.') && ! str_ends_with($k, '_'),
        ));

        $this->assertGreaterThan(100, count($keys), 'Key scan found suspiciously few keys — regex broken?');

        $missing = [];

        foreach ($keys as $key) {
            $root = Str::of($key)->before('.')->value();

            if (! in_array($root, self::NAMESPACES, true)) {
                continue;
            }

            foreach (['ar', 'en'] as $locale) {
                if (! $this->translationHas($locale, $key)) {
                    $missing[] = "{$locale}: {$key}";
                }
            }
        }

        $this->assertSame([], $missing, "Missing translation keys:\n".implode("\n", $missing));
    }

    /** Collect literal keys: __('x.y'), trans('x.y'), trans_choice('x.y'). */
    private function collectReferencedKeys(): array
    {
        $keys = [];

        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(base_path(), \FilesystemIterator::SKIP_DOTS));

        foreach ($iterator as $file) {
            /** @var \SplFileInfo $file */
            $path = $file->getPathname();

            if (! str_contains($path, implode(DIRECTORY_SEPARATOR, ['app', ''])) &&
                ! str_contains($path, implode(DIRECTORY_SEPARATOR, ['resources', 'views', '']))) {
                continue;
            }

            if (! in_array($file->getExtension(), ['php', 'js'], true)) {
                continue;
            }

            $content = file_get_contents($path);

            preg_match_all('/(?:__|trans(?:_choice)?)\(\s*[\'"]([a-zA-Z0-9_.]+)[\'"]/', $content, $matches);

            foreach ($matches[1] as $key) {
                $keys[$key] = true;
            }
        }

        return array_keys($keys);
    }

    /** شرائح المفاتيح الديناميكية المبنية من Enums — تُفحص صراحةً هنا. */
    #[Test]
    public function enum_dynamic_segments_exist(): void
    {
        $checks = [
            'shop.status_' => ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'],
            'resources.size.groups.' => ['alpha', 'numeric', 'shoes', 'one_size'],
            'resources.banner.positions.' => ['home_hero', 'home_strip', 'category_top'],
            'resources.collection.types.' => ['manual', 'automatic'],
            'resources.order.channels.' => ['whatsapp'],
            'resources.user.roles.' => ['SuperAdmin', 'admin', 'editor'],
        ];

        $missing = [];

        foreach ($checks as $prefix => $segments) {
            foreach (['ar', 'en'] as $locale) {
                foreach ($segments as $segment) {
                    if (! $this->translationHas($locale, $prefix.$segment)) {
                        $missing[] = "{$locale}: {$prefix}{$segment}";
                    }
                }
            }
        }

        $this->assertSame([], $missing, "Missing enum segment keys:\n".implode("\n", $missing));
    }

    private function translationHas(string $locale, string $key): bool
    {
        $root = Str::of($key)->before('.')->value();
        $rest = Str::of($key)->after('.')->value();

        $file = lang_path("{$locale}/{$root}.php");

        if (! file_exists($file)) {
            return false;
        }

        $node = require $file;

        foreach (explode('.', $rest) as $segment) {
            if (! is_array($node) || ! array_key_exists($segment, $node)) {
                return false;
            }

            $node = $node[$segment];
        }

        return true;
    }
}
