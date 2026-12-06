<?php
declare(strict_types=1);

namespace Core\Sys;

final class ApiCredential
{
    private const DIGEST_PREFIX = 'rad-api-sha256-v1:';

    /** @return array{secret: string, verifier: string} */
    public static function issue(): array
    {
        // Only credentials minted here use a fast digest. Each contains 256 random bits.
        $secret = 'rad_api_' . bin2hex(random_bytes(32));

        return [
            'secret' => $secret,
            'verifier' => self::DIGEST_PREFIX . hash('sha256', $secret),
        ];
    }

    public static function verify(string $secret, string $verifier): bool
    {
        if (!str_starts_with($verifier, self::DIGEST_PREFIX)) {
            return password_verify($secret, $verifier);
        }

        return preg_match('/\Arad_api_[a-f0-9]{64}\z/', $secret) === 1
            && hash_equals($verifier, self::DIGEST_PREFIX . hash('sha256', $secret));
    }
}
