<?php

    declare(strict_types=1);

    namespace App\Configuration\Table\Column;

    use App\Configuration\Table\Column;

class JsonColumn extends Column
{
    protected string $template = 'components/table/column/json.html.twig';
}
