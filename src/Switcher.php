<?php

namespace ianreid\switcher;

use ianreid\switcher\services\SwitcherServices as Service;
use ianreid\switcher\twigextensions\SwitcherTwigExtension;

use Craft;
use craft\base\Plugin;

class Switcher extends Plugin
{
   public string $schemaVersion = '1.0.0';

   public function init(): void
   {
      parent::init();

      // Services
      $this->setComponents([
         'switcherServices' => Service::class,
      ]);
      // Twig Extension
      Craft::$app->view->registerTwigExtension(new SwitcherTwigExtension());
   }

}
