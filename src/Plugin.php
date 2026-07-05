<?php

namespace Spoova\Rebase;

use spoova\mi\core\Spv;
use Composer\Composer;
use Composer\IO\IOInterface;
use Composer\Plugin\PluginInterface;
use Composer\EventDispatcher\EventSubscriberInterface;
use Composer\Script\ScriptEvents;

class Plugin implements PluginInterface, EventSubscriberInterface
{
    public function activate(Composer $composer, IOInterface $io): void
    {
        // Intentionally empty. All logic runs on post-autoload-dump,
        // once every package (including spoova/mi) is fully installed.
    }

    public function deactivate(Composer $composer, IOInterface $io): void
    {
    }

    public function uninstall(Composer $composer, IOInterface $io): void
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ScriptEvents::POST_AUTOLOAD_DUMP => 'run',
        ];
    }

    public static function run(): void
    {
        if (class_exists(Spv::class)) {
            Spv::init();
        }
    }
}