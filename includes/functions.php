<?php
// functions.php - Fungsi helper

// Format currency
function format_currency($amount) {
    if (empty($amount)) return 'Rp 0';
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

// Format date
function format_date($date) {
    if (empty($date)) return '-';
    return date('d M Y', strtotime($date));
}

// Get order status badge
function get_status_badge($status) {
    $badges = [
        'pending' => 'secondary',
        'confirmed' => 'info',
        'processing' => 'primary',
        'delivered' => 'success',
        'cancelled' => 'danger',
        'paid' => 'success'
    ];
    
    $color = $badges[$status] ?? 'secondary';
    $label = ucfirst($status);
    
    return "<span class='badge bg-$color'>$label</span>";
}

// Sanitize input
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}
?>