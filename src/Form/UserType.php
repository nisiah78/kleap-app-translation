<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\CallbackTransformer;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\NotBlank;

use function count;
use function Symfony\Component\Translation\t;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('image', FileType::class, [
                'label'    => t('entity.field.image'),
                'mapped'   => false,
                'required' => false,
            ])
            ->add('email', EmailType::class, [
                'required'    => true,
                'label'       => t('user.fields.email'),
                'constraints' => [
                    new NotBlank(),
                    new Email(),
                ],
            ])
            ->add('firstname', TextType::class, [
                'required'    => true,
                'label'       => t('user.fields.firstname'),
                'constraints' => [
                    new NotBlank(),
                ],
            ])
            ->add('lastname', TextType::class, [
                'required'    => true,
                'label'       => t('user.fields.lastname'),
                'constraints' => [
                    new NotBlank(),
                ],
            ])
            ->add('roles', ChoiceType::class, [
                'required'    => true,
                'label'       => t('user.fields.role'),
                'choices'     => [
                    'ROLE_USER'        => 'ROLE_USER',
                    'ROLE_ADMIN'       => 'ROLE_ADMIN',
                    'ROLE_SUPER_ADMIN' => 'ROLE_SUPER_ADMIN',
                ],
                'constraints' => [
                    new NotBlank(),
                ],
            ])
            ->add('password', RepeatedType::class, [
                'type'            => PasswordType::class,
                'invalid_message' => 'Les mots de passes doivent correspondre.',
                'required'        => false,
                'first_options'   => ['label' => t('user.fields.password')],
                'second_options'  => ['label' => t('user.fields.password_repeat')],
            ]);

        $builder->addEventListener(FormEvents::PRE_SUBMIT, function (FormEvent $event): void {
            /** @var User $data */
            $data = $event->getData();

            if (! $data && ! $data->getId()) {
                return;
            }

            if (! $data['password']['first']) {
                unset($data['password']);
                $event->setData($data);
                $event->getForm()->remove('password');
            }
        });

        // Data transformer
        $builder->get('roles')
            ->addModelTransformer(new CallbackTransformer(
                fn($rolesArray
                ) => (is_countable($rolesArray) ? count($rolesArray) : 0) > 0 ? $rolesArray[0] : null,
                fn($rolesString) => [$rolesString]
            ));
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
