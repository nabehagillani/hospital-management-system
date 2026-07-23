<?php
/**
 * Small set of global helper functions used throughout the views.
 */

/** Escape output for safe HTML rendering (XSS protection). */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Build an absolute URL under APP_URL. */
function url(string $path = ''): string
{
    return APP_URL . '/' . ltrim($path, '/');
}

/** Build a URL to a public asset (css/js/img). */
function asset(string $path): string
{
    return APP_URL . '/assets/' . ltrim($path, '/');
}

/** Generate (once) and return the CSRF token for the current session. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Echo a hidden CSRF input field, ready to drop inside a <form>. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

/** Verify a submitted CSRF token, aborting the request if it doesn't match. */
function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        die('Invalid or expired form submission (CSRF check failed). Please go back and try again.');
    }
}

/** Format a number as PKR currency. */
function money($amount): string
{
    return 'Rs. ' . number_format((float) $amount, 2);
}

/** Human friendly date, e.g. 12 Jul 2026. */
function fdate($date): string
{
    if (!$date) return '-';
    return date('d M Y', strtotime($date));
}

/** Human friendly date + time. */
function fdatetime($date): string
{
    if (!$date) return '-';
    return date('d M Y, h:i A', strtotime($date));
}

/** A colored Bootstrap badge for a status string. */
function statusBadge(string $status): string
{
    $map = [
        'pending'     => 'warning',
        'confirmed'   => 'info',
        'completed'   => 'success',
        'cancelled'   => 'danger',
        'paid'        => 'success',
        'unpaid'      => 'danger',
        'partial'     => 'warning',
        'available'   => 'success',
        'occupied'    => 'danger',
        'maintenance' => 'secondary',
        'admitted'    => 'info',
        'discharged'  => 'success',
        'active'      => 'success',
        'inactive'    => 'secondary',
    ];
    $color = $map[$status] ?? 'secondary';
    return '<span class="badge bg-' . $color . '-subtle text-' . $color . ' border border-' . $color . '-subtle">' . ucfirst($status) . '</span>';
}

/** Redirect back with a flash message — used inside controllers. */
function old(string $key, $default = '')
{
    return e($_SESSION['old'][$key] ?? $default);
}
