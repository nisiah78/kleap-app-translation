<?php

    declare(strict_types=1);

    namespace App\Configuration\Table\Column;

    use App\Configuration\Table\Column;

class DateColumn extends Column
{
    protected string $template = 'components/table/column/date.html.twig';

    public function __construct(
        protected string $name,
        protected string $label,
        protected string $format,
        string $template = null,
        protected string $align = 'left',
    ) {
        parent::__construct($name, $this->label, $template, $this->align);
    }

    public function getFormat(): string
    {
        return $this->format;
    }
}
