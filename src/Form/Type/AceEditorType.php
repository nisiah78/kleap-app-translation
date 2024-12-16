<?php

    namespace App\Form\Type;

    use Symfony\Component\Form\AbstractType;
    use Symfony\Component\Form\Extension\Core\Type\TextareaType;
    use Symfony\Component\Form\FormInterface;
    use Symfony\Component\Form\FormView;
    use Symfony\Component\OptionsResolver\OptionsResolver;

class AceEditorType extends AbstractType
{
    public function getParent(): string
    {
        return TextareaType::class;
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $view->vars['readOnly'] = $options['readOnly'];
        $view->vars['language'] = $options['language'];
        $view->vars['maxLines'] = $options['maxLines'];
        $view->vars['filename'] = $options['filename'];
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'language' => 'html',
            'maxLines' => null,
            'readOnly' => 0,
            'filename' => '',
        ]);
    }
}
