<?php

    namespace App\Form\Type;

    use Symfony\Component\Form\AbstractTypeExtension;
    use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
    use Symfony\Component\Form\Extension\Core\Type\RadioType;
    use Symfony\Component\Form\FormInterface;
    use Symfony\Component\Form\FormView;

class RadioTypeExtension extends AbstractTypeExtension
{
    public static function getExtendedTypes(): iterable
    {
        return [CheckboxType::class, RadioType::class];
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        if (true === $form->getParent()->getConfig()->getOption('expanded')) {
            $blockPrefix = $form->getParent()->getConfig()->getOptions()['block_prefix'];

            $newPrefix = $blockPrefix . '_entry';
            if ($blockPrefix && ! array_key_exists($newPrefix, $view->vars['block_prefixes'])) {
                $view->vars['block_prefixes'][] = $newPrefix;
            }
        }
    }
}
