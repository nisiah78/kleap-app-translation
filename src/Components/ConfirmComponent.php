<?php

    declare(strict_types=1);

    namespace App\Components;

    use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
    use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

    #[AsTwigComponent('confirm', template: 'components/confirm.html.twig')]
class ConfirmComponent extends AbstractController
{
    public string $buttonClass = '';

    public string $buttonText;

    public string $icon = 'fa-solid fa-triangle-exclamation';

    public string $url;

    public string $title = 'Confirmer la suppression';

    public string $msg = 'Etes-vous sûr de vouloir supprimer cet element ?';

    public string $okText = 'Ok';

    public string $cancelText = 'Annuler';

    public string $method = 'DELETE';

    public ?string $removeElementAfterAction = null;

    public bool $reloadPageAfterSubmit = false;
}
