<?php

namespace App\Support;

use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class Seo
{
    public static function forPage(string $page, Request $request, ?BlogPost $blogPost = null): array
    {
        $canonical = $request->url();
        $image = self::absoluteAssetUrl($request, '/images/Logo.png');

        $meta = match ($page) {
            'site' => [
                'title' => 'Grāmatvedības pakalpojumi uzņēmumiem Latvijā | FinSmart',
                'description' => 'FinSmart nodrošina grāmatvedības pakalpojumus, grāmatvedību uzņēmumiem, finanšu uzskaiti un nodokļu konsultācijas visā Latvijā.',
                'keywords' => 'grāmatvedības pakalpojumi, grāmatvedība Latvijā, grāmatvedība uzņēmumiem, finanšu uzskaite, SIA grāmatvedība, FinSmart',
                'type' => 'website',
                'robots' => 'index,follow',
            ],
            'privacy' => [
                'title' => 'Privātuma politika | FinSmart',
                'description' => 'FinSmart privātuma politika par personas datu apstrādi, grāmatvedības pakalpojumiem, finanšu uzskaiti un saziņu ar klientiem Latvijā.',
                'keywords' => 'FinSmart, privātuma politika, grāmatvedība Latvijā, finanšu uzskaite, grāmatvedības pakalpojumi',
                'type' => 'website',
                'robots' => 'index,follow',
            ],
            'cookies' => [
                'title' => 'Sīkdatņu politika | FinSmart',
                'description' => 'FinSmart sīkdatņu politika skaidro, kā vietnē tiek izmantotas sīkdatnes, lai uzlabotu grāmatvedības pakalpojumu un saziņas pieredzi.',
                'keywords' => 'FinSmart, sīkdatņu politika, grāmatvedības pakalpojumi, grāmatvedība Latvijā, finanšu uzskaite',
                'type' => 'website',
                'robots' => 'index,follow',
            ],
            'contact' => [
                'title' => 'Kontakti un nodokļu konsultācijas | FinSmart',
                'description' => 'Sazinieties ar FinSmart par grāmatvedības pakalpojumiem, nodokļu konsultācijām, SIA grāmatvedību un finanšu uzskaiti uzņēmumiem Latvijā.',
                'keywords' => 'nodokļu konsultācijas, grāmatvedības pakalpojumi, SIA grāmatvedība, grāmatvedība uzņēmumiem, FinSmart',
                'type' => 'website',
                'robots' => 'index,follow',
            ],
            'admin' => [
                'title' => 'FinSmart administrēšana',
                'description' => 'FinSmart administrēšanas panelis.',
                'keywords' => 'FinSmart',
                'type' => 'website',
                'robots' => 'noindex,nofollow',
            ],
            default => [
                'title' => 'FinSmart',
                'description' => 'FinSmart grāmatvedības pakalpojumi Latvijā.',
                'keywords' => 'FinSmart, grāmatvedības pakalpojumi',
                'type' => 'website',
                'robots' => 'index,follow',
            ],
        };

        if ($page === 'blog' && $blogPost) {
            $meta = [
                'title' => self::sanitizeText($blogPost->title, 70).' | FinSmart',
                'description' => self::sanitizeText($blogPost->excerpt ?: $blogPost->content ?: $blogPost->title, 170),
                'keywords' => 'FinSmart, grāmatvedības pakalpojumi, grāmatvedība uzņēmumiem, grāmatvedība Latvijā, nodokļu konsultācijas, finanšu uzskaite, SIA grāmatvedība',
                'type' => 'article',
                'robots' => 'index,follow',
            ];

            if ($blogPost->image) {
                $image = self::absoluteAssetUrl($request, '/storage/'.$blogPost->image);
            }
        }

        return [
            ...$meta,
            'canonical' => $canonical,
            'url' => $canonical,
            'image' => $image,
            'site_name' => 'FinSmart',
            'locale' => 'lv_LV',
            'twitter_card' => 'summary_large_image',
        ];
    }

    public static function sanitizeText(?string $value, int $limit = 170): string
    {
        $plainText = preg_replace('/\s+/u', ' ', trim(strip_tags((string) $value))) ?? '';

        return Str::limit($plainText, $limit, '...');
    }

    public static function absoluteAssetUrl(Request $request, string $path): string
    {
        return rtrim($request->getSchemeAndHttpHost(), '/').'/'.ltrim($path, '/');
    }
}
