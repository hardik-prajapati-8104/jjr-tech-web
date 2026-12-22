<?php
/**
 * All service content lives in data/services.json.
 * Used by the home page slider and service-details.php.
 */
$json = json_decode((string) file_get_contents(__DIR__ . '/../data/services.json'), true);
if (!is_array($json)) {
    error_log('services.json could not be read: ' . json_last_error_msg());
    return [];
}
$services = [];
foreach ($json as $item) {
    $slug = $item['slug'];
    unset($item['slug']);
    $services[$slug] = $item;
}
return $services;
