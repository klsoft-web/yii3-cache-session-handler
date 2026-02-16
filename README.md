# YII3-CACHE-SESSION-HANDLER

The package implements the SessionHandlerInterface using the PSR-16 cache for storage.

See also:

 - [YII3-CACHE-REDIS](https://github.com/klsoft-web/yii3-cache-redis) - The package provides the [PSR-16](https://www.php-fig.org/psr/psr-16/) cache using the [Redis](https://github.com/phpredis/phpredis) PHP extension

## Requirement

- PHP 8.1 or higher.

## Installation

```bash
composer require klsoft/yii3-cache-session-handler
```

## How to use

### Configure the SessionInterface.

Example:

```php
use Yiisoft\Session\SessionInterface;
use Yiisoft\Session\Session;
use Klsoft\Yii3CacheSessionHandler\SessionHandler;
use Yiisoft\Cache\CacheInterface;
use Yiisoft\Cache\Cache;
use Klsoft\Yii3CacheRedis\RedisCache;

return [
    // ...
    SessionInterface::class => [
        'class' => Session::class,
        '__construct()' => [
            'options' => $params['session']['options'] ?? [],
            'handler' => new SessionHandler(
                new RedisCache(
                    new Redis([
                        'host' => $params['redisHost'],
                        'port' => $params['redisPort'],
                        'database' => $params['redisDatabaseSession']
                    ])
                )
            )
        ]
    ],
    CacheInterface::class => [
        'class' => Cache::class,
        '__construct()' => [
            'handler' => new RedisCache(
                new Redis([
                    'host' => $params['redisHost'],
                    'port' => $params['redisPort'],
                    'database' => $params['redisDatabaseCache']
                ])
            )
        ]
    ],
];
```
