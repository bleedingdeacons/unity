<?php

declare(strict_types=1);

namespace Unity\Logger;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Safe logging for Unity and every plugin that requires it.
 *
 * Goes through the shared logger Sentinel deploys, and does nothing when
 * that is not there. Override logChannel() to name the plugin, and
 * logWithoutSentinel() to put the lines somewhere else on such a site.
 *
 * A class using this cannot be loaded until Unity has been. Most plugins are
 * loaded before Unity, and all of them still are when its kill switch is on,
 * so a plugin's main file may only reach such a class from `unity/loaded`
 * or `unity/register_services`. {@see \Unity\Testing\UnityAbsent} tests that.
 */
trait HasLogger
{
    private static ?\Sentinel_Log_Channel $loggerChannel = null;

    protected static function logChannel(): string
    {
        $parts = explode('\\', static::class);
        return sanitize_key(end($parts));
    }

    public static function log(): ?\Sentinel_Log_Channel
    {
        if (self::$loggerChannel === null && function_exists('wp_log')) {
            self::$loggerChannel = wp_log(static::logChannel());
        }
        return self::$loggerChannel;
    }

    /** @param array<string, mixed> $context */
    public static function logEmergency(string $message, array $context = []): void
    {
        self::writeLog('emergency', $message, $context);
    }

    /** @param array<string, mixed> $context */
    public static function logAlert(string $message, array $context = []): void
    {
        self::writeLog('alert', $message, $context);
    }

    /** @param array<string, mixed> $context */
    public static function logCritical(string $message, array $context = []): void
    {
        self::writeLog('critical', $message, $context);
    }

    /** @param array<string, mixed> $context */
    public static function logError(string $message, array $context = []): void
    {
        self::writeLog('error', $message, $context);
    }

    /** @param array<string, mixed> $context */
    public static function logWarning(string $message, array $context = []): void
    {
        self::writeLog('warning', $message, $context);
    }

    /** @param array<string, mixed> $context */
    public static function logNotice(string $message, array $context = []): void
    {
        self::writeLog('notice', $message, $context);
    }

    /** @param array<string, mixed> $context */
    public static function logInfo(string $message, array $context = []): void
    {
        self::writeLog('info', $message, $context);
    }

    /** @param array<string, mixed> $context */
    public static function logDebug(string $message, array $context = []): void
    {
        self::writeLog('debug', $message, $context);
    }

    /**
     * Where a line goes when Sentinel's logger is not there: nowhere, unless
     * the using class says otherwise.
     *
     * @param array<string, mixed> $context
     */
    protected static function logWithoutSentinel(string $level, string $message, array $context): void
    {
    }

    /** @param array<string, mixed> $context */
    private static function writeLog(string $level, string $message, array $context): void
    {
        $channel = static::log();

        if ($channel === null) {
            static::logWithoutSentinel($level, $message, $context);
            return;
        }

        match ($level) {
            'emergency' => $channel->emergency($message, $context),
            'alert' => $channel->alert($message, $context),
            'critical' => $channel->critical($message, $context),
            'error' => $channel->error($message, $context),
            'warning' => $channel->warning($message, $context),
            'notice' => $channel->notice($message, $context),
            'info' => $channel->info($message, $context),
            default => $channel->debug($message, $context),
        };
    }
}
