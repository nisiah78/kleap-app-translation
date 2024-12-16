<?php

    declare(strict_types=1);

    namespace App\Configuration\Table\Column;

    use App\Configuration\Table\Column;

class TextColumn extends Column
{
    protected string $template = 'components/table/column/text.html.twig';
}
