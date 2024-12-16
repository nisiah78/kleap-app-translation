<?php

    declare(strict_types=1);

    namespace App\Configuration\Table\Column;

    use App\Configuration\Table\Column;

class ImageColumn extends Column
{
    protected string $template = 'components/table/column/image.html.twig';
}
