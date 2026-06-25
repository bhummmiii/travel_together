<?php
/**
 * Returns a reliable image URL for Indian destinations.
 * Uses direct Unsplash photo IDs (stable, no API key needed).
 * Falls back to picsum.photos if needed.
 */

// Map of keywords → stable Unsplash photo IDs
$GLOBALS['destination_images'] = [
    // North India
    'delhi'          => 'photo-1587474260584-136574528ed5',
    'agra'           => 'photo-1564507592333-c60657eea523',
    'jaipur'         => 'photo-1477587458883-47145ed31459',
    'rajasthan'      => 'photo-1524492412937-b28074a5d7da',
    'varanasi'       => 'photo-1561361058-c24cecae35ca',
    'prayagraj'      => 'photo-1609766857560-5b2f679e2ac7',
    'ladakh'         => 'photo-1571401835393-8c5f35328320',
    'leh'            => 'photo-1606298246988-a46aa3fb71c9',
    'himachal'       => 'photo-1626621341517-bbf3d9990a23',
    // South India
    'kerala'         => 'photo-1602216056096-3b40cc0c9944',
    'alleppey'       => 'photo-1593693411515-c20261bcad6e',
    'munnar'         => 'photo-1607623814075-e51df1bdc82f',
    'coorg'          => 'photo-1582510003544-4d00b7f74220',
    'mysuru'         => 'photo-1599661046827-dacff0c0f09a',
    'wayanad'        => 'photo-1593435221523-9f43edbc88b5',
    'goa'            => 'photo-1512343879784-a960bf40e7f2',
    // East India
    'darjeeling'     => 'photo-1558618666-fcd25c85cd64',
    'andaman'        => 'photo-1559827291-72ebf0f13a2e',
    'port blair'     => 'photo-1559827291-72ebf0f13a2e',
    'havelock'       => 'photo-1559827260-dc66d52bef19',
    'kolkata'        => 'photo-1587474260584-136574528ed5',
    // Northeast
    'meghalaya'      => 'photo-1506905925346-21bda4d32df4',
    'shillong'       => 'photo-1551524559-8af4e6624178',
    'cherrapunji'    => 'photo-1536599018102-9f803c140fc1',
    'northeast'      => 'photo-1537996194471-e657df975ab4',
    // West
    'mumbai'         => 'photo-1570168007204-dfb528c6958f',
    'gujarat'        => 'photo-1558618047-3c8c76ca7d13',
    // Generic India fallbacks
    'india'          => 'photo-1524492412937-b28074a5d7da',
    'temple'         => 'photo-1545315003-c5ad6226c272',
    'mountain'       => 'photo-1571401835393-8c5f35328320',
    'beach'          => 'photo-1512343879784-a960bf40e7f2',
    'forest'         => 'photo-1582510003544-4d00b7f74220',
    'heritage'       => 'photo-1477587458883-47145ed31459',
    'wildlife'       => 'photo-1551524559-8af4e6624178',
    'pilgrimage'     => 'photo-1561361058-c24cecae35ca',
];

/**
 * Get a reliable image URL for a given destination/keyword string.
 * @param string $location  e.g. "Delhi, Agra, Jaipur"
 * @param int    $width
 * @param int    $height
 * @param int    $seed      Optional seed for picsum fallback variation
 * @return string  HTTPS image URL
 */
function get_destination_image(string $location, int $width = 400, int $height = 250, int $seed = 0): string {
    $map   = $GLOBALS['destination_images'];
    $lower = strtolower($location);

    // Try each keyword in the map
    foreach ($map as $keyword => $photoId) {
        if (str_contains($lower, $keyword)) {
            return "https://images.unsplash.com/{$photoId}?auto=format&fit=crop&w={$width}&h={$height}&q=75";
        }
    }

    // Fallback: picsum.photos with a consistent seed based on name
    $num = ($seed ?: (abs(crc32($location)) % 900)) + 100;
    return "https://picsum.photos/seed/{$num}/{$width}/{$height}";
}

/**
 * Get hero/carousel image URL (large format)
 */
function get_hero_image(string $keyword, int $width = 1400, int $height = 800): string {
    return get_destination_image($keyword, $width, $height);
}
