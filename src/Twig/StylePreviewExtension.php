<?php

    declare(strict_types=1);

    namespace App\Twig;

    use App\Entity\Kleap\StyleProperty;
    use Doctrine\Common\Collections\ArrayCollection;
    use Doctrine\Common\Collections\Collection;
    use Twig\Extension\AbstractExtension;
    use Twig\TwigFilter;

class StylePreviewExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('bodyStyles', [$this, 'bodyStyles']),
            new TwigFilter('elementStyles', [$this, 'elementStyles']),
            new TwigFilter('styleVariables', [$this, 'styleVariables']),
        ];
    }

    /**
     * @param ArrayCollection|Collection|array|StyleProperty[] $items
     */
    public function styleVariables(ArrayCollection|Collection|array $items): string
    {
        $styles = '';
        foreach ($items as $item) {
            $styles .= '--' . $item->getKey() . ': ' . $item->getValue() . ';';
        }

        return $styles;
    }

    /**
     * @param ArrayCollection|Collection|array|StyleProperty[] $items
     */
    public function bodyStyles(ArrayCollection|Collection|array $items): string
    {
        $styles = '';
        foreach ($items as $item) {
            if (str_starts_with($item->getKey(), 'body-')) {
                $styles .= str_replace('body-', '', $item->getKey()) . ': var(--' . $item->getKey() . ');';
            }
        }

        return $styles;
    }

    /**
     * @param ArrayCollection|Collection|array|StyleProperty[] $items
     */
    public function elementStyles(ArrayCollection|Collection|array $items): array
    {
        $styles = [];
        foreach ($items as $item) {
            if (! str_starts_with($item->getKey(), 'body-')) {
                $element = explode('-', $item->getKey())[0];
                if (! array_key_exists($element, $styles)) {
                    $styles[$element] = '';
                }
                $styles[$element] .= str_replace(
                    $element . '-',
                    '',
                    $item->getKey()
                ) . ': var(--' . $item->getKey() . ');';
            }
        }

        return $styles;
    }
}
