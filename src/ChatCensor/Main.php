<?php

declare(strict_types=1);

namespace ExamplePlugin;

use TerrariZ\Event\Listener;
use TerrariZ\Event\Player\PlayerChatEvent;
use TerrariZ\Plugin\PluginBase;

final class Main extends PluginBase implements Listener
{
    protected function onEnable(): void
    {
        $this->saveDefaultConfig();

        $this->getServer()
            ->getPluginManager()
            ->registerEvents($this, $this);

        $this->getLogger()->info('Chat Censoring Is Online');
    }

    public function onChat(PlayerChatEvent $event): void
    {
        $bannedWords = $this->getConfig()->get('bannedwords', []);

        $message = strtolower($event->getMessage());

        foreach ($bannedWords as $word) {
            if (str_contains($message, strtolower($word))) {
                $event->setCancelled();
                return;
            }
        }
    }

    protected function onDisable(): void
    {
        $this->getLogger()->info('Chat Censor disabled.');
    }
}