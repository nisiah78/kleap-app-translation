<?php

    declare(strict_types=1);

    namespace App\Form\Type;

    use Symfony\Component\Form\AbstractTypeExtension;
    use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
    use Symfony\Component\Form\Extension\Core\Type\DateType;
    use Symfony\Component\Form\Extension\Core\Type\TimeType;
    use Symfony\Component\Form\FormInterface;
    use Symfony\Component\Form\FormView;
    use Symfony\Component\OptionsResolver\OptionsResolver;

class DateTypeExtension extends AbstractTypeExtension
{
    public static function getExtendedTypes(): iterable
    {
        return [DateType::class, DateTimeType::class, TimeType::class];
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $isTimeType         = TimeType::class === get_class($form->getConfig()->getType()->getInnerType()) ? '1' : '0';
        $options['html5']   = ! $isTimeType;
        $view->vars['attr'] = array_merge($options['attr'], [
            'data-controller'             => 'date',
            'data-date-timeOnly-value'    => $isTimeType,
            'data-date-format-value'      => $options['format'],
            'data-date-minhours-value'    => $options['minHours'],
            'data-date-maxhours-value'    => $options['maxHours'],
            'data-date-hoursstep-value'   => $options['hoursStep'],
            'data-date-minutesstep-value' => $options['minutesStep'],
            'data-date-startdate-value'   => $form->getData() ? $form->getData()->format('Y-m-d H:i:s') : '',
        ]);
        parent::buildView($view, $form, $options);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'widget'      => 'single_text',
            'html5'       => false,
            'format'      => 'dd.MM.yyyy',
            'minHours'    => 0,
            'maxHours'    => 24,
            'hoursStep'   => 1,
            'minutesStep' => 1,
        ]);

        parent::configureOptions($resolver);
    }
}
