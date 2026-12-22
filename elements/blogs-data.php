<?php
// All blog content lives in data/blogs.json (newest article first).
// Used by the home page, blogs.php and single-blog.php.
if (!function_exists('blog_url')) {
    // Each article's address is made from its title
    function blog_slug($title) { return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($title)), '-'); }
    function blog_url($title) { return 'single-blog.php?slug=' . blog_slug($title); }
}

$json = json_decode((string) file_get_contents(__DIR__ . '/../data/blogs.json'), true);
if (!is_array($json)) {
    error_log('blogs.json could not be read: ' . json_last_error_msg());
    return [];
}

return array_map(static function ($b) {
    return [
        $b['category'], $b['date'], $b['read_time'], $b['title'], $b['excerpt'], $b['image'], $b['fallback'], $b['intro'],
        array_map(static function ($s) { return [$s['heading'], $s['text']]; }, $b['sections']),
    ];
}, $json);
