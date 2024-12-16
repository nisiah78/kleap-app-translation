<?php

    declare(strict_types=1);

    namespace App\Configuration\Table\Action;

    use App\Configuration\Table\TableAction;

class DeleteAction extends TableAction
{
    protected string $type = 'delete';

    protected bool $confirm = true;
}
