<?php

namespace App\Support;

class EmbedRenderer
{
    /**
     * Recognise a supported video/post link.
     * Returns ['provider' => ..., 'url' => canonical link, ...] or null.
     */
    public static function parse(?string $raw): ?array
    {
        $url = trim((string) $raw);
        if ($url === '' || strlen($url) > 500 || preg_match('/[\s"\'<>]/', $url)) {
            return null;
        }
        if (!preg_match('#^https?://#i', $url)) {
            $url = 'https://' . $url;
        }

        $p = parse_url($url);
        if (!$p || empty($p['host']) || !in_array(strtolower($p['scheme'] ?? ''), ['http', 'https'], true)) {
            return null;
        }

        $host = strtolower(preg_replace('/^(www|m|mobile|web)\./i', '', $p['host']));
        $path = $p['path'] ?? '';
        parse_str($p['query'] ?? '', $q);
        $v = isset($q['v']) && is_string($q['v']) ? $q['v'] : '';
        $t = isset($q['t']) && is_string($q['t']) ? $q['t'] : '';
        $m = [];

        // ---- YouTube ----
        $yt = function (string $id) use ($t) {
            $start = preg_match('/^(\d{1,5})s?$/', $t, $mm) ? (int) $mm[1] : 0;
            return [
                'provider' => 'youtube',
                'id' => $id,
                'start' => $start,
                'url' => 'https://www.youtube.com/watch?v=' . $id . ($start ? '&t=' . $start : ''),
            ];
        };
        if ($host === 'youtu.be' && preg_match('#^/([\w-]{11})(?:/|$)#', $path, $m)) {
            return $yt($m[1]);
        }
        if (in_array($host, ['youtube.com', 'youtube-nocookie.com'], true)) {
            if ($path === '/watch' && preg_match('/^[\w-]{11}$/', $v)) {
                return $yt($v);
            }
            if (preg_match('#^/(?:shorts|embed|live|v)/([\w-]{11})(?:/|$)#', $path, $m)) {
                return $yt($m[1]);
            }
        }

        // ---- X / Twitter ----
        if (in_array($host, ['twitter.com', 'x.com'], true)
            && preg_match('#^/([A-Za-z0-9_]{1,15})/status(?:es)?/(\d{5,25})(?:/|$)#', $path, $m)) {
            return ['provider' => 'twitter', 'url' => 'https://twitter.com/' . $m[1] . '/status/' . $m[2]];
        }

        // ---- Instagram ----
        if ($host === 'instagram.com'
            && preg_match('#^/(?:[A-Za-z0-9._]+/)?(p|reels?|tv)/([A-Za-z0-9_-]{5,30})(?:/|$)#', $path, $m)) {
            $type = $m[1] === 'reels' ? 'reel' : $m[1];
            return ['provider' => 'instagram', 'url' => 'https://www.instagram.com/' . $type . '/' . $m[2] . '/'];
        }

        // ---- Facebook ----
        $fb = fn (string $u, string $kind) => ['provider' => 'facebook', 'kind' => $kind, 'url' => $u];

        if ($host === 'fb.watch' && preg_match('#^/([A-Za-z0-9_-]{4,40})/?$#', $path, $m)) {
            return $fb('https://fb.watch/' . $m[1] . '/', 'video');
        }
        if ($host === 'facebook.com') {
            if (in_array($path, ['/watch', '/watch/', '/video.php'], true) && preg_match('/^\d{5,25}$/', $v)) {
                return $fb('https://www.facebook.com/watch/?v=' . $v, 'video');
            }
            if (preg_match('#^/reel/(\d{5,25})#', $path, $m)) {
                return $fb('https://www.facebook.com/reel/' . $m[1], 'video');
            }
            if (preg_match('#^/([A-Za-z0-9.\-]+)/videos/(?:[^/]+/)?(\d{5,25})#', $path, $m)) {
                return $fb('https://www.facebook.com/' . $m[1] . '/videos/' . $m[2] . '/', 'video');
            }
            if (preg_match('#^/([A-Za-z0-9.\-]+)/posts/([A-Za-z0-9_-]+)#', $path, $m)) {
                return $fb('https://www.facebook.com/' . $m[1] . '/posts/' . $m[2], 'post');
            }
            if (preg_match('#^/share/([vrp])/([A-Za-z0-9_-]+)#', $path, $m)) {
                return $fb('https://www.facebook.com/share/' . $m[1] . '/' . $m[2] . '/', $m[1] === 'p' ? 'post' : 'video');
            }
        }

        return null;
    }

    /** Turn the saved placeholders into real players for the public page. */
    public static function render(?string $html): string
    {
        $html = (string) $html;
        if ($html === '' || stripos($html, 'data-embed') === false) {
            return $html;
        }

        $used = [];
        $out = preg_replace_callback('#<figure\b([^>]*)>\s*</figure>#i', function ($m) use (&$used) {
            if (!preg_match('/data-embed="([a-z]+)"/i', $m[1], $a) || !preg_match('/data-url="([^"]*)"/i', $m[1], $u)) {
                return $m[0];
            }
            $parsed = self::parse(html_entity_decode($u[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if (!$parsed || $parsed['provider'] !== strtolower($a[1])) {
                return '';
            }
            $used[$parsed['provider']] = true;

            return self::markup($parsed);
        }, $html);

        $html = $out ?? $html;

        if (isset($used['twitter'])) {
            $html .= '<script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>';
        }
        if (isset($used['instagram'])) {
            $html .= '<script async src="https://www.instagram.com/embed.js"></script>';
        }

        return $html;
    }

    private static function markup(array $e): string
    {
        $url = htmlspecialchars($e['url'], ENT_QUOTES, 'UTF-8');

        switch ($e['provider']) {
            case 'youtube':
                $src = 'https://www.youtube-nocookie.com/embed/' . $e['id'] . '?rel=0'
                    . ($e['start'] ? '&amp;start=' . (int) $e['start'] : '');
                return '<figure class="embed-block embed-youtube"><div class="embed-frame"><iframe src="' . $src
                    . '" title="YouTube video" loading="lazy" allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div></figure>';

            case 'facebook':
                $plugin = ($e['kind'] ?? 'video') === 'post' ? 'post' : 'video';
                $src = htmlspecialchars(
                    'https://www.facebook.com/plugins/' . $plugin . '.php?href=' . rawurlencode($e['url'])
                    . '&show_text=' . ($plugin === 'post' ? 'true' : 'false') . '&width=560',
                    ENT_QUOTES,
                    'UTF-8'
                );
                $class = $plugin === 'post' ? 'embed-frame embed-tall' : 'embed-frame';
                return '<figure class="embed-block embed-facebook"><div class="' . $class . '"><iframe src="' . $src
                    . '" title="Facebook ' . $plugin . '" loading="lazy" scrolling="no" frameborder="0" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share" allowfullscreen></iframe></div></figure>';

            case 'twitter':
                return '<figure class="embed-block embed-twitter"><blockquote class="twitter-tweet" data-dnt="true"><a href="' . $url
                    . '" target="_blank" rel="noopener noreferrer">View this post on X</a></blockquote></figure>';

            case 'instagram':
                $permalink = htmlspecialchars($e['url'] . '?utm_source=ig_embed&utm_campaign=loading', ENT_QUOTES, 'UTF-8');
                return '<figure class="embed-block embed-instagram"><blockquote class="instagram-media" data-instgrm-permalink="' . $permalink
                    . '" data-instgrm-version="14"><a href="' . $url . '" target="_blank" rel="noopener noreferrer">View this post on Instagram</a></blockquote></figure>';
        }

        return '';
    }
}