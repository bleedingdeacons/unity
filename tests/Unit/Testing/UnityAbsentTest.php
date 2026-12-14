<?php

declare(strict_types=1);

namespace Unity\Tests\Unit\Testing;

use Unity\Testing\UnityAbsent;

/*
 * The helper the dependent plugins use to prove they start without Unity.
 * Each case writes a small plugin and loads it in a process of its own.
 */

// No covers(): src/Testing is excluded from coverage in phpunit.xml.

beforeEach(function () {
    $this->folder = sys_get_temp_dir() . '/unity-absent-' . bin2hex(random_bytes(6));
    mkdir($this->folder . '/vendor', recursive: true);
    file_put_contents(
        $this->folder . '/vendor/autoload.php',
        '<?php require ' . var_export(dirname(__DIR__, 3) . '/vendor/autoload.php', true) . ';',
    );

    $this->plugin = function (string $code): string {
        file_put_contents($this->folder . '/plugin.php', '<?php ' . $code);

        return $this->folder . '/plugin.php';
    };
});

afterEach(function () {
    unlink($this->folder . '/plugin.php');
    unlink($this->folder . '/vendor/autoload.php');
    rmdir($this->folder . '/vendor');
    rmdir($this->folder);
});

it('finds nothing wrong with a plugin that waits for Unity', function () {
    $run = UnityAbsent::load(($this->plugin)(
        "add_action('unity/loaded', fn () => \\Unity\\Plugin::getContainer());",
    ));

    expect($run->error)->toBeNull()
        ->and($run->refused)->toBeNull()
        ->and($run->missing)->toBe([])
        ->and($run->loggers)->toBe([]);
});

it('reports a class using the trait, even when the plugin hides the error', function () {
    $code = "add_action('plugins_loaded', function () {
        try { class_exists('Unity\\\\Logger\\\\HasLogger'); } catch (\\Throwable) {}
    });";

    expect(UnityAbsent::load(($this->plugin)($code))->loggers)->toBe(['Unity\Logger\HasLogger']);
});

it('reports a plugin that fails', function () {
    $run = UnityAbsent::load(($this->plugin)(
        "add_action('plugins_loaded', function () { new class { use \\Unity\\Logger\\HasLogger; }; });",
    ));

    expect($run->error)->toContain('Unity\Logger\HasLogger')
        ->and($run->loggers)->toBe(['Unity\Logger\HasLogger']);
});

it('runs the admin hooks only for an admin page', function () {
    $file = ($this->plugin)("add_action('admin_notices', function () { echo 'Needs Unity'; });");

    expect(UnityAbsent::load($file)->output)->not->toContain('Needs Unity')
        ->and(UnityAbsent::load($file, admin: true)->output)->toContain('Needs Unity');
});

it('activates and deactivates', function () {
    $file = ($this->plugin)("
        register_activation_hook(__FILE__, function () { wp_die('Requires Unity'); });
        register_deactivation_hook(__FILE__, function () { wp_clear_scheduled_hook('daily'); });
    ");

    expect(UnityAbsent::load($file, 'activate')->refused)->toBe('Requires Unity')
        ->and(UnityAbsent::load($file, 'deactivate')->cleared)->toBe(['daily'])
        ->and(UnityAbsent::load($file)->cleared)->toBe([]);
});

it('runs callbacks in order of priority', function () {
    $run = UnityAbsent::load(($this->plugin)("
        add_action('plugins_loaded', function () { echo 'late '; }, 20);
        add_action('plugins_loaded', function () {
            echo 'early ';
            add_action('plugins_loaded', function () { echo 'added '; }, 15);
        });
    "));

    expect($run->output)->toContain('early added late ');
});

it('declares the functions of the plugins that are active', function () {
    $code = "echo function_exists('scrutiny') ? 'there' : 'absent';";

    expect(UnityAbsent::load(($this->plugin)($code))->output)->toContain('absent')
        ->and(UnityAbsent::load(($this->plugin)($code), active: ['scrutiny'])->output)->toContain('there');
});
