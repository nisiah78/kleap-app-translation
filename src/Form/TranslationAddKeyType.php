<?php

    declare(strict_types=1);

    namespace App\Form;

    use App\Entity\Translation\KleapAppTranslation;
    use App\Form\Type\JsonType;
    use App\Model\LanguageModel;
    use Symfony\Component\Form\AbstractType;
    use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
    use Symfony\Component\Form\Extension\Core\Type\TextType;
    use Symfony\Component\Form\FormBuilderInterface;
    use Symfony\Component\OptionsResolver\OptionsResolver;
    use Symfony\Component\Validator\Constraints\NotBlank;

class TranslationAddKeyType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('key', TextType::class, [
                'label'       => 'The translation key ',
                'required'    => true,
                'constraints' => [
                    new NotBlank(),
                ],
            ])
            ->add('value', TextType::class, [
                'label'       => 'The translation value',
                'required'    => true,
                'constraints' => [
                    new NotBlank(),
                ],
            ])
            ->add('context', TextType::class, [
                'label'       => 'The translation context (ex : setting,...), leave value to translation to make it available anywhere ',
                'required'    => true,
                'data' => 'translation',
                'constraints' => [
                    new NotBlank(),
                ],
            ])
            ->add('language', ChoiceType::class, [
                'label'       => 'Language',
                'choices'     => LanguageModel::LANGUAGE_LIST_MATCH,
                'required'    => true,
                'constraints' => [
                    new NotBlank(),
                ],
            ]);

        parent::buildForm($builder, $options);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => KleapAppTranslation::class,
        ]);

        parent::configureOptions($resolver);
    }
}
