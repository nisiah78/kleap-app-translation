<?php

    declare(strict_types=1);

    namespace App\Configuration\Table\Action;

    use App\Configuration\ActionUrl;
    use App\Configuration\Table\TableAction;

class CustomAction extends TableAction
{
    protected string $type;

    public function __construct(
        string $icon,
        string $label,
        private readonly ActionUrl $action,
        string $role = 'PUBLIC_ACCESS',
    ) {
        parent::__construct($icon, $label, $role);
    }

    public function getAction(): ActionUrl
    {
        return $this->action;
    }

    public function getType(): string
    {
        return $this->getLabel() . $this->action->getRoute();
    }
}
