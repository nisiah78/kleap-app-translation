<?php

    declare(strict_types=1);

    namespace App\Configuration\Table\Column;

    use App\Configuration\Table\Column;

class EntityColumn extends Column
{
    protected string $template = 'components/table/column/entity.html.twig';

    public function __construct(
        protected string $name,
        protected string $label,
        protected string $field,
        string $template = null,
        protected string $align = 'left',
    ) {
        parent::__construct($name, $this->label, $template, $this->align);
    }

    public function getField(): string
    {
        return $this->field;
    }

    public function setField(string $field): void
    {
        $this->field = $field;
    }
}
