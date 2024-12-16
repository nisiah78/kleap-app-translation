<?php

    declare(strict_types=1);

    namespace App\Twig;

    use Twig\Extension\AbstractExtension;
    use Twig\TwigFunction;

class UtilsExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('localeIcon', [$this, 'localeIcon', ['is_safe' => ['html']]]),
        ];
    }

    public function localeIcon(string $locale): string
    {
        return '<i class="flag-icon flag-icon-' . ('en' === $locale ? 'gb' : $locale) . '"></i>';
    }
}
