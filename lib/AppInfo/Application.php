<?php

namespace OCA\CustomLinks\AppInfo;

use OCP\AppFramework\App;
use OCP\INavigationManager;
use OCP\IURLGenerator;

class Application extends App
{

    public function __construct()
    {
        parent::__construct('customlinks');

        \OCP\Util::addStyle('customlinks', 'customlinks');

        $container = $this->getContainer();
        $urlGenerator = $container->get(IURLGenerator::class);
        $navManager = $container->get(INavigationManager::class);

        $configFile = __DIR__ . '/../../config/links.json';

        if (!file_exists($configFile)) {
            return;
        }

        $links = json_decode(file_get_contents($configFile), true);

        foreach ($links as $link) {
            $navManager->add(function () use ($link, $urlGenerator) {


                return [
                    'id' => 'customlinks_' . $link['id'],
                    'order' => 50,
                    'href' => $link['url'],
                    'icon' => $urlGenerator->imagePath(
                        'customlinks',
                        $link['id'] . '.svg'
                    ),
                    'target' => $link['target'] ?? '_self',
                    'name' => $link['caption'],
                    'title' => $link['title'] ?? ''
                ];
            });
        }
    }
}
