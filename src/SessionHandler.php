<?php

namespace Klsoft\Yii3CacheSessionHandler;

use SessionHandlerInterface;
use Psr\SimpleCache\CacheInterface;
use DateInterval;

final class SessionHandler implements SessionHandlerInterface
{
    /**
     * @param CacheInterface $cache An instance of the Psr\SimpleCache\CacheInterface.
     * @param null|int|\DateInterval $ttl Optional. The TTL value for cached session data.
     */
    public function __construct(
        private CacheInterface        $cache,
        private DateInterval|int|null $ttl = null
    )
    {
    }

    /**
     * @inheritDoc
     */
    public function close(): bool
    {
        return true;
    }

    /**
     * @inheritDoc
     */
    public function destroy(string $id): bool
    {
        return $this->cache->delete($id);
    }

    /**
     * @inheritDoc
     */
    public function gc(int $max_lifetime): int|false
    {
        return true;
    }

    /**
     * @inheritDoc
     */
    public function open(string $path, string $name): bool
    {
        return true;
    }

    /**
     * @inheritDoc
     */
    public function read(string $id): string|false
    {
        $value = $this->cache->get($id);
        return $value === null ? '' : (string)$value;
    }

    /**
     * @inheritDoc
     */
    public function write(string $id, string $data): bool
    {
        return $this->cache->set($id, $data, $this->ttl);
    }
}
