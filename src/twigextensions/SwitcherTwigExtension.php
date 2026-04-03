<?php

namespace ianreid\switcher\twigextensions;

use ianreid\switcher\Switcher;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;


class SwitcherTwigExtension extends AbstractExtension
{

   public function getName(): string
   {
      return 'Switcher';
   }

   public function getFunctions(): array
   {
      return [
         // legacy naming
         new TwigFunction('langSwitcher', [Switcher::getInstance()->switcherServices, 'constructLangSwitcher']),
         // new name
         new TwigFunction('getSwitcherSites', [Switcher::getInstance()->switcherServices, 'constructLangSwitcher'])
      ];
   }
}
