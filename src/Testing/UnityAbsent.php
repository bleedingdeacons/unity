<?php

declare(strict_types=1);

namespace Unity\Testing;

/**
 * Loads a plugin's main file in a process of its own with no Unity in it.
 *
 * That is how every dependent plugin runs while Unity's kill switch is on —
 * which each deploy of Unity turns on — and for as long as Unity is switched
 * off. A plugin has to get through it without reaching a class that uses
 * {@see \Unity\Logger\HasLogger}, because such a class cannot be loaded.
 *
 * Only for tests: src/Testing is left out of Unity's zip.
 */
final class UnityAbsent
{
    private const SCRIPT = '/tests/Support/without-unity.php';

    private function __construct(
        /** What the plugin threw without catching it, or null. */
        public readonly ?string $error,
        /** What it gave wp_die(), or null if it did not refuse. */
        public readonly ?string $refused,
        /** @var list<string> Classes asked for that nothing could load. */
        public readonly array $missing,
        /** @var list<string> The logger traits that were loaded or asked for. */
        public readonly array $loggers,
        /** @var list<string> The scheduled hooks that were cleared. */
        public readonly array $cleared,
        /** @var string What was printed, such as admin notices. */
        public readonly string $output,
    ) {
    }

    /**
     * Load the plugin and run WordPress's own start-up hooks.
     *
     * @param string       $file   The plugin's main file
     * @param string|null  $then   'activate' or 'deactivate', to do that afterwards
     * @param bool         $admin  Whether this is an admin page
     * @param list<string> $active Functions other plugins would have declared,
     *                             such as 'scrutiny'
     */
    public static function load(string $file, ?string $then = null, bool $admin = false, array $active = []): self
    {
        $request = json_encode(
            ['file' => $file, 'then' => $then, 'admin' => $admin, 'active' => $active],
            JSON_THROW_ON_ERROR,
        );

        // An array, so no shell reads it: this PHP, a script of ours, and what a
        // spec passed in. Never reached by a request, and not in the zip.
        // nosemgrep: php.lang.security.exec-use.exec-use
        $process = proc_open(
            [PHP_BINARY, dirname(__DIR__, 2) . self::SCRIPT, $request],
            [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
            $pipes,
        );

        if ($process === false) {
            throw new \RuntimeException('Could not start PHP.');
        }

        $out = (string) stream_get_contents($pipes[1]);
        $err = (string) stream_get_contents($pipes[2]);
        proc_close($process);

        $start = strrpos($out, "\n{\"result\":");
        $said = $start === false ? null : json_decode(substr($out, $start), true);

        if (!is_array($said) || !is_array($said['result'] ?? null)) {
            throw new \RuntimeException("No answer from the process without Unity:\n" . $out . $err);
        }

        /** @var array{error: ?string, refused: ?string, missing: list<string>, loggers: list<string>, cleared: list<string>} $result */
        $result = $said['result'];

        return new self(
            $result['error'],
            $result['refused'],
            $result['missing'],
            $result['loggers'],
            $result['cleared'],
            substr($out, 0, (int) $start),
        );
    }
}
