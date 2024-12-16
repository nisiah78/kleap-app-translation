<?php

    declare(strict_types=1);

    namespace App\Configuration\Table\Column;

    use App\Configuration\Table\Column;

class AceColumn extends Column
{
    protected string $template = 'components/table/column/ace.html.twig';
}
