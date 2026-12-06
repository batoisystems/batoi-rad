#!/usr/bin/env php
<?php
declare(strict_types=1);

use Batoi\Rad\Distribution\HeadlessPackage;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/src/Distribution/HeadlessPackage.php';

$options = getopt('', ['directory:', 'commit:', 'released-at:', 'signing-key-file:', 'verify']);
if ($options === false) {
    throw new RuntimeException('Invalid release-index options.');
}
$directory = rtrim((string)($options['directory'] ?? ''), '/');
$commit = (string)($options['commit'] ?? '');
$version = trim((string)file_get_contents(dirname(__DIR__, 2) . '/VERSION'));
if (!is_dir($directory) || !preg_match('/^[a-f0-9]{40}$/D', $commit) || !preg_match('/^\d+\.\d+\.\d+$/D', $version)) {
    throw new RuntimeException('A release directory, source commit and stable VERSION are required.');
}

$trust = HeadlessPackage::contract()['signing'];
$public = releaseBytes((string)$trust['public_key'], SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES);
$keyId = (string)$trust['key_id'];
$standard = "batoi-rad-{$version}.zip";
$headless = 'batoi-rad-headless-app.zip';
$standardPath = $directory . '/' . $standard;
$standardBytes = releaseRead($standardPath);
$headlessHash = hash_file('sha256', $directory . '/' . $headless);
if ($headlessHash === false) {
    throw new RuntimeException('The headless release archive is missing.');
}
$standardHash = hash('sha256', $standardBytes);
$indexPath = $directory . '/latest.json';
$archiveSignaturePath = $standardPath . '.sig';
$releaseKeysPath = $directory . '/release-public-keys.json';
$keys = releaseJson(['algorithm' => 'Ed25519', 'keys' => [$keyId => base64_encode($public)]]);

if (isset($options['verify'])) {
    $index = releaseRead($indexPath);
    releaseVerify($index, $indexPath . '.sig', $public);
    releaseVerify($standardBytes, $archiveSignaturePath, $public);
    $data = json_decode($index, true, 512, JSON_THROW_ON_ERROR);
    if (($data['version'] ?? null) !== $version || ($data['source_commit'] ?? null) !== $commit
        || ($data['checksum_sha256'] ?? null) !== $standardHash
        || ($data['headless']['checksum_sha256'] ?? null) !== $headlessHash
        || ($data['trust']['key_id'] ?? null) !== $keyId || releaseRead($releaseKeysPath) !== $keys) {
        throw new RuntimeException('Release index does not match the archives, source, or release key.');
    }
    echo "Verified signed release index and standard archive for {$version}.\n";
    exit(0);
}

$secret = releaseBytes(releaseRead((string)($options['signing-key-file'] ?? '')), SODIUM_CRYPTO_SIGN_SECRETKEYBYTES);
if (!hash_equals($public, sodium_crypto_sign_publickey_from_secretkey($secret))) {
    throw new RuntimeException('Signing key does not match the authorized RAD release key.');
}
$tagTime = (string)($options['released-at'] ?? '');
if (!preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:Z|[+-]\d{2}:\d{2})$/D', $tagTime)) {
    throw new RuntimeException('The signed tag timestamp is required.');
}
$published = (new DateTimeImmutable($tagTime))->setTimezone(new DateTimeZone('UTC'))->format(DATE_ATOM);
$mirror = 'https://www.batoi.com/pub/rad';
$github = 'https://github.com/batoisystems/batoi-rad/releases';
$releaseUrl = $github . '/tag/v' . $version;
$downloadUrl = $mirror . '/releases/' . $standard;
$index = releaseJson([
    'channel' => 'stable',
    'version' => $version,
    'released_at' => $published,
    'source_commit' => $commit,
    'download_url' => $downloadUrl,
    'checksum_sha256' => $standardHash,
    'archive_signature_url' => $downloadUrl . '.sig',
    'minimum_php' => '8.3.0',
    'github_release_url' => $releaseUrl,
    'notes_url' => $releaseUrl,
    'headless' => [
        'download_url' => $github . '/download/v' . $version . '/' . $headless,
        'checksum_sha256' => $headlessHash,
    ],
    'trust' => [
        'signature_required' => true,
        'signature_algorithm' => 'Ed25519',
        'key_id' => $keyId,
        'signed_payload' => 'release-index',
        'signature_url' => $mirror . '/latest.json.sig',
        'public_key_url' => $mirror . '/release-public-keys.json',
    ],
]);
$outputs = [
    $indexPath => $index,
    $indexPath . '.sig' => base64_encode(sodium_crypto_sign_detached($index, $secret)) . "\n",
    $archiveSignaturePath => base64_encode(sodium_crypto_sign_detached($standardBytes, $secret)) . "\n",
    $releaseKeysPath => $keys,
];
sodium_memzero($secret);
foreach (array_keys($outputs) as $path) {
    if (file_exists($path)) {
        throw new RuntimeException('Release metadata already exists. Use a fresh output directory.');
    }
}
foreach ($outputs as $path => $content) {
    if (file_put_contents($path, $content) !== strlen($content)) {
        throw new RuntimeException('Unable to write ' . basename($path));
    }
}

function releaseRead(string $path): string
{
    if (!is_file($path) || filesize($path) > 12 * 1024 * 1024) {
        throw new RuntimeException('Missing or oversized release input.');
    }
    $contents = file_get_contents($path);
    if (!is_string($contents) || $contents === '') {
        throw new RuntimeException('Unreadable release input.');
    }
    return $contents;
}

function releaseBytes(string $value, int $length): string
{
    $decoded = base64_decode(trim($value), true);
    if ($decoded === false || strlen($decoded) !== $length) {
        throw new RuntimeException('Invalid release key or signature.');
    }
    return $decoded;
}

function releaseVerify(string $payload, string $signaturePath, string $public): void
{
    $signature = releaseBytes(releaseRead($signaturePath), SODIUM_CRYPTO_SIGN_BYTES);
    if (!sodium_crypto_sign_verify_detached($signature, $payload, $public)) {
        throw new RuntimeException('Invalid signature for ' . basename($signaturePath));
    }
}

function releaseJson(array $data): string
{
    return json_encode($data, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
}
