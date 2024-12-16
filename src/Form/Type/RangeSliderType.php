<?php

    declare(strict_types=1);

    namespace App\Form\Type;

    use Symfony\Component\Form\AbstractType;
    use Symfony\Component\Form\Extension\Core\Type\NumberType;

class RangeSliderType extends AbstractType
{
    public function getBlockPrefix(): string
    {
        return 'range_slider';
    }

    public function getParent(): string
    {
        return NumberType::class;
    }
}
