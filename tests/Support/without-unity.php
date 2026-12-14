<?php

/**
 * The process {@see \Unity\Testing\UnityAbsent} starts. Not a test itself.
 *
 * Declares the hook functions for real, so that the plugin's callbacks run in
 * WordPress's order, and takes everything else from the plugin's wp-mocks.
 */

declare(strict_types=1);

use BleedingDeacons\WpMocks\Bootstrap;

/** @var array{file: string, then: ?string, admin: bool, active: list<string>} $request */
$request = json_decode($argv[1], true, 512, JSON_THROW_ON_ERROR);

final class Refused extends \RuntimeException
{
}

final class Happened
{
    // Callbacks are mixed, not callable: checking one loads its class, and
    // WordPress does not do that until the hook runs.
    /** @var array<string, array<int, list<array{mixed, int}>>> */
    public static array $hooks = [];
    /** @var array<string, int> */
    public static array $fired = [];
    /** @var array<string, mixed> */
    public static array $plugin = [];
    /** @var list<string> */
    public static array $missing = [];
    /** @var list<string> */
    public static array $cleared = [];
    public static bool $admin = false;

    public static function fire(string $hook, mixed ...$args): mixed
    {
        self::$fired[$hook] = (self::$fired[$hook] ?? 0) + 1;
        $value = $args[0] ?? null;

        // Read again each time: a callback may add one for later in the same hook.
        $done = [];
        while (true) {
            $left = array_diff(array_keys(self::$hooks[$hook] ?? []), $done);
            if ($left === []) {
                return $value;
            }
            $done[] = $priority = min($left);
            foreach (self::$hooks[$hook][$priority] as [$callback, $accepted]) {
                $value = call_user_func_array($callback, array_slice($args, 0, $accepted));
            }
        }
    }
}

Happened::$admin = $request['admin'];

function add_action(string $hook, mixed $callback, int $priority = 10, int $accepted = 1): bool
{
    Happened::$hooks[$hook][$priority][] = [$callback, $accepted];
    return true;
}
function add_filter(string $hook, mixed $callback, int $priority = 10, int $accepted = 1): bool
{
    return add_action($hook, $callback, $priority, $accepted);
}
function do_action(string $hook, mixed ...$args): void
{
    Happened::fire($hook, ...$args);
}
function apply_filters(string $hook, mixed $value, mixed ...$args): mixed
{
    return $value;
}
function did_action(string $hook): int
{
    return Happened::$fired[$hook] ?? 0;
}
function has_action(string $hook, mixed $callback = false): bool
{
    return isset(Happened::$hooks[$hook]);
}
function has_filter(string $hook, mixed $callback = false): bool
{
    return has_action($hook, $callback);
}
function register_activation_hook(string $file, mixed $callback): void
{
    Happened::$plugin['activate'] = $callback;
}
function register_deactivation_hook(string $file, mixed $callback): void
{
    Happened::$plugin['deactivate'] = $callback;
}
function register_uninstall_hook(string $file, mixed $callback): void
{
}
function is_admin(): bool
{
    return Happened::$admin;
}
function wp_die(mixed $message = '', mixed $title = '', mixed $args = []): never
{
    throw new Refused((string) $message);
}
function deactivate_plugins(mixed $plugins, bool $silent = false, mixed $network = null): void
{
}
function wp_clear_scheduled_hook(string $hook, array $args = []): int
{
    Happened::$cleared[] = $hook;
    return 0;
}

function get_role(string $role): object
{
    return new class {
        public function add_cap(string $cap, bool $grant = true): void
        {
        }
        public function remove_cap(string $cap): void
        {
        }
    };
}
function add_role(string $role, string $name, array $caps = []): object
{
    return get_role($role);
}
function remove_role(string $role): void
{
}
function add_rewrite_rule(string $regex, mixed $query, string $after = 'bottom'): void
{
}
function dbDelta(mixed $queries = '', bool $execute = true): array
{
    return [];
}

foreach ($request['active'] as $function) {
    eval('function ' . preg_replace('/\W/', '', $function) . '() { throw new \RuntimeException("Not running without Unity."); }');
}

define('ABSPATH', __DIR__ . '/wordpress/');

require dirname($request['file']) . '/vendor/autoload.php';

// A plugin's own development install can know where Unity is, so its loader
// is made to forget.
foreach (\Composer\Autoload\ClassLoader::getRegisteredLoaders() as $loader) {
    $loader->unregister();
    spl_autoload_register(static function (string $class) use ($loader): void {
        if (!str_starts_with($class, 'Unity\\')) {
            $loader->loadClass($class);
        }
    });
}

Bootstrap::load(['wordpress', 'sentinel']);

class_alias(\BleedingDeacons\WpMocks\Doubles\FakeWpdb::class, 'wpdb');
$wpdb = new \wpdb();

$error = $refused = null;

try {
    require $request['file'];

    // Last, so that it only hears about what nothing else could load.
    spl_autoload_register(static function (string $class): void {
        Happened::$missing[] = $class;
    });

    foreach (['plugins_loaded', 'init'] as $hook) {
        do_action($hook);
    }
    if (Happened::$admin) {
        foreach (['admin_menu', 'admin_init', 'admin_notices'] as $hook) {
            do_action($hook);
        }
    }
    if ($request['then'] !== null && isset(Happened::$plugin[$request['then']])) {
        call_user_func(Happened::$plugin[$request['then']]);
    }
} catch (Refused $e) {
    $refused = $e->getMessage();
} catch (\Throwable $e) {
    $error = $e::class . ': ' . $e->getMessage();
}

$loggers = array_filter(
    [...get_declared_traits(), ...Happened::$missing],
    static fn (string $name): bool => str_ends_with($name, '\\HasLogger'),
);

echo "\n", json_encode(['result' => [
    'error' => $error,
    'refused' => $refused,
    'missing' => array_values(array_unique(Happened::$missing)),
    'loggers' => array_values(array_unique($loggers)),
    'cleared' => Happened::$cleared,
]], JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);
