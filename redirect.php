<?php
declare(strict_types=1);

function readDestination(string $query): string
{
    // Explicit wrapper used by the generator and supported by older direct links.
    if (strncmp($query, 'url=', 4) === 0) {
        $value = substr($query, 4);
        return strpos($value, '&') === false ? urldecode($value) : '';
    }

    // Older generated links encoded the entire destination without a parameter name.
    // A raw URL already has literal delimiters, so leave its escapes and plus signs alone.
    if (preg_match('~^(?:%5b|[a-z0-9.-]+%(?:2f|3f|23|3a))~i', $query)) {
        return rawurldecode($query);
    }

    return $query;
}

function validateDestination(string $destination): ?array
{
    $destination = trim($destination, ' ');
    if ($destination === '' || preg_match('/[\x00-\x1f\x7f]/', $destination)
        || strpos($destination, '\\') !== false) {
        return null;
    }

    $destination = str_replace(' ', '%20', $destination);
    if (!preg_match('~^https?://~i', $destination)) {
        // For a bare host, only allow an optional numeric port after its colon.
        if (!preg_match('~^(?:\[[0-9a-f:.]+\]|[a-z0-9.-]+)(?::[0-9]+)?(?:[/?#]|$)~i', $destination)) {
            return null;
        }
        $destination = 'https://' . $destination;
    }

    if (strlen($destination) > 4096 || !filter_var($destination, FILTER_VALIDATE_URL)) {
        return null;
    }

    $parts = parse_url($destination);
    if (empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])
        || (isset($parts['port']) && $parts['port'] === 0)) {
        return null;
    }

    $host = $parts['host'];
    $normalizedHost = strtolower(rtrim($host, '.'));
    $serviceHost = strtolower(rtrim($_SERVER['SERVER_NAME'] ?? '', '.'));
    if (in_array($normalizedHost, ['anonymz.io', 'www.anonymz.io', $serviceHost], true)) {
        return null;
    }

    return ['url' => $destination, 'host' => $host];
}

function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

header('Content-Type: text/html; charset=UTF-8');
header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$query = $_SERVER['QUERY_STRING'] ?? '';
$path = explode('?', $_SERVER['REQUEST_URI'] ?? '', 2)[0];
$isPreview = $path === '/preview' || $path === '/preview/';
$destination = null;
$error = 'Enter a valid HTTP or HTTPS destination on the homepage.';

if ($method !== 'GET' && $method !== 'HEAD') {
    header('Allow: GET, HEAD');
    http_response_code(405);
    $error = 'Open this link in a browser.';
} elseif (strlen($query) <= 3 * 4096 + 4) {
    $destination = validateDestination(readDestination($query));
    if ($destination === null) {
        http_response_code(400);
    }
} else {
    http_response_code(400);
    $error = 'The destination link is too long.';
}

if ($destination !== null && !$isPreview) {
    header('Location: ' . $destination['url'], true, 302);
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="referrer" content="no-referrer">
  <title><?= $destination ? 'Confirm destination' : 'Unable to redirect' ?> | AnonymZ.io</title>
  <link rel="stylesheet" href="/assets/app.css?v=2">
</head>
<body>
  <main class="container">
    <?php if ($destination): ?>
      <h1>Confirm destination</h1>
      <p>You’re about to open <strong><?= escapeHtml($destination['host']) ?></strong>.</p>
      <p class="destination-url"><code><?= escapeHtml($destination['url']) ?></code></p>
      <p>Continue only if you trust this destination.</p>
      <div class="button-group">
        <a class="button" href="<?= escapeHtml($destination['url']) ?>" rel="noreferrer nofollow">Continue to destination</a>
        <a class="text-link" href="/">Return Home</a>
      </div>
    <?php else: ?>
      <h1>Unable to redirect</h1>
      <p><?= escapeHtml($error) ?></p>
      <a class="button" href="/">Return Home</a>
    <?php endif; ?>
  </main>
</body>
</html>
