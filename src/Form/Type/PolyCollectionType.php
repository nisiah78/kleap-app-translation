<?php

    namespace App\Form\Type;

    use App\EventSubscriber\ResizePolyFormListener;
    use Symfony\Component\Form\AbstractType;
    use Symfony\Component\Form\FormBuilderInterface;
    use Symfony\Component\Form\FormInterface;
    use Symfony\Component\Form\FormView;
    use Symfony\Component\OptionsResolver\Options;
    use Symfony\Component\OptionsResolver\OptionsResolver;

class PolyCollectionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $prototypes = $this->buildPrototypes($builder, $options);
        if ($options['allow_add'] && $options['prototype']) {
            $builder->setAttribute('prototypes', $prototypes);
        }

        $useTypesOptions = ! empty($options['types_options']);

        $resizeListener = new ResizePolyFormListener(
            $prototypes,
            true === $useTypesOptions ? $options['types_options'] : $options['options'],
            $options['allow_add'],
            $options['allow_delete'],
            $useTypesOptions
        );

        $builder->addEventSubscriber($resizeListener);
    }

    protected function buildPrototypes(FormBuilderInterface $builder, array $options): array
    {
        $prototypes      = [];
        $useTypesOptions = ! empty($options['types_options']);

        foreach ($options['types'] as $label => $type) {
            $typeOptions = $options['options'];
            if ($useTypesOptions) {
                $typeOptions = $options['types_options'][$type] ?? [];
            }

            $prototype = $this->buildPrototype(
                $builder,
                $options['prototype_name'],
                $type,
                $typeOptions
            );

            $prototypes[$type] = $prototype->getForm();
        }

        return $prototypes;
    }

    protected function buildPrototype(
        FormBuilderInterface $builder,
        $name,
        $type,
        array $options
    ): FormBuilderInterface {
        return $builder->create($name, $type, array_replace([
            'label' => $name . 'label__',
        ], $options));
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $view->vars = array_replace(
            $view->vars,
            [
                'types'            => $options['types'],
                'allow_add'        => $options['allow_add'],
                'allow_delete'     => $options['allow_delete'],
                'prototype_name'   => $options['prototype_name'],
                'background_class' => $options['background_class'],
            ]
        );

        if ($form->getConfig()->hasAttribute('prototypes')) {
            $view->vars['prototypes'] = array_map(static function (FormInterface $prototype) use ($view) {
                return $prototype->createView($view);
            }, $form->getConfig()->getAttribute('prototypes'));
        }
    }

    public function finishView(FormView $view, FormInterface $form, array $options): void
    {
        if ($form->getConfig()->hasAttribute('prototypes')) {
            $multiparts = array_filter(
                $view->vars['prototypes'],
                static function (FormView $prototype) {
                    return $prototype->vars['multipart'];
                }
            );

            if ($multiparts) {
                $view->vars['multipart'] = true;
            }
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'background_class' => 'bg-white',
            'allow_add'        => false,
            'allow_delete'     => false,
            'prototype'        => true,
            'prototype_name'   => '__name__',
            'type_name'        => '_type',
            'options'          => [],
            'types_options'    => [],
        ]);

        $resolver->setRequired([
            'types',
        ]);

        $resolver->setAllowedTypes('types', 'array');
        $resolver->setNormalizer('options', $this->getOptionsNormalizer());
        $resolver->setNormalizer('types_options', $this->getTypesOptionsNormalizer());
    }

    private function getOptionsNormalizer(): callable
    {
        return static function (Options $options, $value) {
            $value['block_name'] = 'entry';

            return $value;
        };
    }

    private function getTypesOptionsNormalizer(): callable
    {
        return static function (Options $options, $value) {
            foreach ($options['types'] as $type) {
                if (isset($value[$type])) {
                    $value[$type]['block_name'] = 'entry';
                }
            }

            return $value;
        };
    }
}
