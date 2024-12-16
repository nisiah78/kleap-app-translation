<?php

    declare(strict_types=1);

    namespace App\Form\Type;

    use Symfony\Bridge\Doctrine\Form\Type\EntityType;
    use Symfony\Component\Form\AbstractType;
    use Symfony\Component\Form\CallbackTransformer;
    use Symfony\Component\Form\Extension\Core\Type\TextType;
    use Symfony\Component\Form\FormBuilderInterface;
    use Symfony\Component\OptionsResolver\OptionsResolver;

class EntityOrOtherType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $newOptions = [
            'label'        => false,
            'required'     => false,
            'placeholder'  => '-',
            'class'        => $options['class'],
            'choice_label' => $options['choice_label'],
            'choice_value' => $options['choice_value'],
        ];

        if ($options['query_builder']) {
            $newOptions['query_builder'] = $options['query_builder'];
        }

        if ($options['choice_loader']) {
            $newOptions['choice_loader'] = $options['choice_loader'];
        }

        $builder
            ->add('choice', EntityType::class, $newOptions)
            ->add(
                'other',
                $options['other_control'],
                [
                    'label'    => false,
                    'required' => false,
                ]
            );

        $builder->addModelTransformer(new CallbackTransformer(
            $options['transform'],
            $options['reverseTransform'],
        ));
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'       => null,
            'class'            => null,
            'choice_label'     => null,
            'choice_value'     => null,
            'transform'        => null,
            'reverseTransform' => null,
            'other_control'    => TextType::class,
            'query_builder'    => null,
            'choice_loader'    => null,
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'entity_or_other';
    }
}
