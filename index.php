<?php
// index.php — Controller
include 'config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Prepare clean presentation data for each event card (Backend Layer)
 */
function formatEventCardData(array $row, bool $is_logged_in, int $current_user_id = 0): array
{
    $event_id     = intval($row['event_id']);
    $organizer_id = intval($row['organizer_id'] ?? 0);
    $is_organizer = ($is_logged_in && $organizer_id > 0 && $organizer_id === $current_user_id);

    $min_p       = floatval($row['min_price'] ?? 0);
    $max_p       = floatval($row['max_price'] ?? 0);
    $total_avail = max(0, intval($row['total_avail'] ?? 0));
    $total_cap   = max(0, intval($row['total_cap'] ?? $row['capacity'] ?? 0));
    $is_sold_out = ($total_avail <= 0);

    // 1. Availability Percentage
    $raw_pct = ($total_cap > 0) ? min(100, max(0, ($total_avail / $total_cap) * 100)) : 0;
    if ($total_avail >= $total_cap && $total_cap > 0) {
        $pct_left    = 100;
        $pct_display = '100';
    } elseif ($is_sold_out) {
        $pct_left    = 0;
        $pct_display = '0';
    } elseif ($raw_pct > 99) {
        $pct_left    = min(99.99, floor($raw_pct * 100) / 100);
        $pct_display = number_format($pct_left, 2);
    } else {
        $pct_left    = round($raw_pct, 1);
        $pct_display = number_format($pct_left, 1);
    }

    // 2. Ticket Tier Filter Tags
    $raw_tiers = strtolower($row['tier_names'] ?? '');
    $tier_tags = [];
    if ($min_p == 0 || strpos($raw_tiers, 'free') !== false) $tier_tags[] = 'free';
    if (
        strpos($raw_tiers, 'standard') !== false ||
        strpos($raw_tiers, 'general') !== false ||
        ($min_p > 0 && strpos($raw_tiers, 'vip') === false) ||
        ($min_p > 0 && $max_p > $min_p)
    ) {
        $tier_tags[] = 'standard';
    }
    if (strpos($raw_tiers, 'vip') !== false) $tier_tags[] = 'vip';

    // 3. Days Remaining & Urgency Badge
    $event_ts   = strtotime($row['date_time']);
    $days_until = (int) round((strtotime(date('Y-m-d', $event_ts)) - strtotime('today')) / 86400);

    if ($days_until <= 0) {
        $urgency_label = 'Happening Today';
        $urgency_class = 'bg-rose-500/20 text-rose-300 border-rose-500/40';
    } elseif ($days_until === 1) {
        $urgency_label = 'Tomorrow';
        $urgency_class = 'bg-amber-500/20 text-amber-300 border-amber-500/40';
    } elseif ($days_until <= 14) {
        $urgency_label = "In {$days_until} Days";
        $urgency_class = 'bg-amber-500/15 text-amber-300 border-amber-500/30';
    } else {
        $urgency_label = "In {$days_until} Days";
        $urgency_class = 'bg-slate-950/80 text-slate-300 border-slate-700/80';
    }

    // 4. Low-Inventory Progress Bar State
    $is_low_stock = (!$is_sold_out && ($pct_left <= 20 || $total_avail < 10));
    $bar_gradient = $is_sold_out
        ? 'from-rose-600 to-rose-500'
        : ($is_low_stock ? 'from-amber-500 to-rose-500' : 'from-blue-500 to-sky-400');

    // 5. Clean Venue Address & Map URL
    $raw_address   = $row['address'] ?? ($row['venue_name'] . ', Philippines');
    $venue_address = trim(preg_replace('/\s*\([-+]?\d+\.\d+,\s*[-+]?\d+\.\d+\)\s*$/', '', $raw_address));
    $maps_url      = 'https://www.google.com/maps?q=' . urlencode($venue_address) . '&output=embed';

    // 6. Price Badge Text & Accent
    if ($min_p == 0 && $max_p == 0) {
        $price_badge = 'FREE ADMISSION';
        $price_plain = 'Free Admission';
    } elseif ($min_p == 0) {
        $price_badge = 'FREE – ₱' . number_format($max_p, 2);
        $price_plain = $price_badge;
    } elseif ($min_p == $max_p) {
        $price_badge = '₱' . number_format($min_p, 2);
        $price_plain = $price_badge;
    } else {
        $price_badge = '₱' . number_format($min_p, 2) . ' – ₱' . number_format($max_p, 2);
        $price_plain = $price_badge;
    }
    $price_class = 'bg-sky-500/15 text-sky-300 border-sky-500/30';

    // 7. Category Detection
    if (!empty($row['category'])) {
        $category_label = trim($row['category']);
    } else {
        $haystack = strtolower($row['title'] . ' ' . $row['description']);
        if (preg_match('/\b(fair|expo|exhibit|showcase|tech|ai|software|coding|hackathon)\b/', $haystack)) {
            $category_label = 'Tech & Innovation';
        } elseif (preg_match('/\b(research|academic|symposium|paper|conference|university|college)\b/', $haystack)) {
            $category_label = 'Academic & Research';
        } elseif (preg_match('/\b(audition|casting|concert|music|festival|show|pbb|art)\b/', $haystack)) {
            $category_label = 'Entertainment & Arts';
        } elseif (preg_match('/\b(workshop|seminar|training|bootcamp|summit)\b/', $haystack)) {
            $category_label = 'Summit & Workshop';
        } else {
            $category_label = 'Featured Event';
        }
    }

    // 8. Banner Image Fallback
    if (!empty($row['banner_image'])) {
        $banner_url = $row['banner_image'];
    } elseif (stripos($row['title'], 'fair') !== false || stripos($row['title'], 'expo') !== false) {
        $banner_url = 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=900&q=80';
    } elseif (stripos($row['title'], 'research') !== false || stripos($row['title'], 'academic') !== false) {
        $banner_url = 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=900&q=80';
    } else {
        $banner_url = 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=900&q=80';
    }

    $formatted_date = date('M d, Y | h:i A', $event_ts);
    $seats_label    = number_format($total_avail) . ' of ' . number_format($total_cap) . ' left';

    return [
        'event_id'       => $event_id,
        'organizer_id'   => $organizer_id,
        'is_organizer'   => $is_organizer,
        'title'          => $row['title'],
        'description'    => $row['description'],
        'venue_name'     => $row['venue_name'],
        'formatted_date' => $formatted_date,
        'event_ts'       => $event_ts,
        'min_price'      => $min_p,
        'total_avail'    => $total_avail,
        'is_logged_in'   => $is_logged_in,
        'is_sold_out'    => $is_sold_out,
        'is_low_stock'   => $is_low_stock,
        'pct_left'       => $pct_left,
        'pct_display'    => $pct_display,
        'bar_gradient'   => $bar_gradient,
        'price_badge'    => $price_badge,
        'price_class'    => $price_class,
        'urgency_label'  => $urgency_label,
        'urgency_class'  => $urgency_class,
        'category_label' => $category_label,
        'banner_url'     => $banner_url,
        'data_tiers'     => implode(',', array_unique($tier_tags)),
        'search_blob'    => strtolower($row['title'] . ' ' . $row['venue_name'] . ' ' . $venue_address . ' ' . $category_label),
        'modal_json'     => json_encode([
            'id'            => $event_id,
            'organizer_id'  => $organizer_id,
            'is_organizer'  => $is_organizer,
            'is_sold_out'   => $is_sold_out,
            'title'         => $row['title'],
            'category'      => $category_label,
            'urgency'       => $urgency_label,
            'price_label'   => $price_plain,
            'seats_label'   => $seats_label,
            'date'          => $formatted_date,
            'organizer'     => trim(($row['first_name'] ?? 'System') . ' ' . ($row['last_name'] ?? 'Organizer')),
            'description'   => $row['description'],
            'venue_name'    => $row['venue_name'],
            'venue_address' => $venue_address,
            'maps_url'      => $maps_url,
            'banner_url'    => $banner_url,
            'is_logged_in'  => $is_logged_in,
        ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP),
    ];
}

// 1. AUTO-ARCHIVE: Mark past events as archived dynamically
$conn->query("UPDATE event SET is_archived = 1 WHERE date_time < NOW() AND is_archived = 0");

// 2. SINGLE-QUERY READ: Fetch active upcoming events + aggregated ticket stats & tier names
$query = "
    SELECT e.*, 
           v.name AS venue_name, 
           v.address, 
           u.first_name, 
           u.last_name,
           COALESCE(tt.min_price, 0) AS min_price,
           COALESCE(tt.max_price, 0) AS max_price,
           COALESCE(tt.total_avail, 0) AS total_avail,
           COALESCE(tt.total_cap, e.capacity) AS total_cap,
           COALESCE(tt.tier_names, '') AS tier_names
    FROM event e 
    JOIN venue v ON e.venue_id = v.venue_id 
    LEFT JOIN user u ON e.organizer_id = u.user_id
    LEFT JOIN (
        SELECT event_id,
               MIN(price) AS min_price,
               MAX(price) AS max_price,
               SUM(available_quantity) AS total_avail,
               SUM(total_quantity) AS total_cap,
               GROUP_CONCAT(DISTINCT LOWER(name) SEPARATOR ',') AS tier_names
        FROM ticket_type
        GROUP BY event_id
    ) tt ON e.event_id = tt.event_id
    WHERE e.is_archived = 0 AND e.date_time >= NOW()
    ORDER BY e.date_time ASC
";

$result          = $conn->query($query);
$events_list     = [];
$is_logged_in    = isset($_SESSION['user_id']);
$current_user_id = $is_logged_in ? intval($_SESSION['user_id']) : 0;

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $events_list[] = formatEventCardData($row, $is_logged_in, $current_user_id);
    }
}

$viewData = [
    'page_title'   => 'Discover Events — EventPulse',
    'events'       => $events_list,
    'active_count' => count($events_list),
];

$page_title = $viewData['page_title'];
include 'views/index_view.php';