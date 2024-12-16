<?php

    declare(strict_types=1);

    namespace App\Components;

    use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
    use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

    #[AsTwigComponent('Modal', template: 'components/modal.html.twig')]
class ModalComponent extends AbstractController
{
    public string $id;
}
