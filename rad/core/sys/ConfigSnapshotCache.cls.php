<?php
declare(strict_types=1);

namespace Core\Sys;

final class ConfigSnapshotCache
{
    private string $file;
    private int $ttl;

    public function __construct(private string $directory, array $database, int $ttl)
    {
        $identity = [
            (string)($database['host'] ?? ''),
            (string)($database['port'] ?? ''),
            (string)($database['socket'] ?? ''),
            (string)($database['name'] ?? ''),
        ];
        $this->file = $directory . '/' . hash('sha256', serialize($identity)) . '.json';
        $this->ttl = max(0, min(60, $ttl));
    }

    public function remember(callable $read): array
    {
        if ($this->ttl === 0 || ($stream = $this->open()) === null) {
            return $read();
        }

        try {
            if (!flock($stream, LOCK_SH)) {
                return $read();
            }
            $settings = $this->readSnapshot($stream);
            if ($settings !== null) {
                return $settings;
            }

            // Another worker may have refreshed the file while we waited for the exclusive lock.
            if (!flock($stream, LOCK_UN) || !flock($stream, LOCK_EX)) {
                return $read();
            }
            $settings = $this->readSnapshot($stream);
            if ($settings !== null) {
                return $settings;
            }

            $loadedAt = time();
            $settings = $read();
            $encoded = json_encode(['loaded_at' => $loadedAt, 'settings' => $settings]);
            if ($encoded !== false && @ftruncate($stream, 0)) {
                rewind($stream);
                @fwrite($stream, $encoded);
                @fflush($stream);
            }
            return $settings;
        } finally {
            fclose($stream);
        }
    }

    public function invalidateAround(callable $write): mixed
    {
        clearstatcache(true, $this->file);
        if ($this->ttl === 0 && !is_file($this->file)) {
            return $write();
        }

        $stream = $this->open();
        if ($stream === null) {
            throw new \RuntimeException('Cannot open the configuration snapshot for invalidation.');
        }
        try {
            // Hold the lock from invalidation through commit so a reader cannot refill with old settings.
            if (!flock($stream, LOCK_EX) || !@ftruncate($stream, 0) || !@fflush($stream)) {
                throw new \RuntimeException('Cannot invalidate the configuration snapshot.');
            }
            return $write();
        } finally {
            fclose($stream);
        }
    }

    /** @return resource|null */
    private function open()
    {
        if (!is_dir($this->directory)) {
            @mkdir($this->directory, 0700);
        }
        $mode = @fileperms($this->directory);
        if ($mode === false || !is_dir($this->directory) || ($mode & 0077) !== 0
            || is_link($this->directory) || is_link($this->file)) {
            return null;
        }

        $stream = @fopen($this->file, 'c+b');
        if ($stream === false) {
            return null;
        }
        $stat = fstat($stream);
        if ($stat === false || (($stat['mode'] & 0077) !== 0 && !@chmod($this->file, 0600))) {
            fclose($stream);
            return null;
        }
        return $stream;
    }

    /** @param resource $stream */
    private function readSnapshot($stream): ?array
    {
        rewind($stream);
        $raw = stream_get_contents($stream, 1024 * 1024 + 1);
        $snapshot = $raw !== false && strlen($raw) <= 1024 * 1024 ? json_decode($raw, true) : null;
        if (!is_int($snapshot['loaded_at'] ?? null)
            || !is_array($snapshot['settings']['sys'] ?? null)
            || !is_array($snapshot['settings']['app'] ?? null)) {
            return null;
        }
        $age = time() - $snapshot['loaded_at'];
        return $age >= 0 && $age < $this->ttl ? $snapshot['settings'] : null;
    }
}
