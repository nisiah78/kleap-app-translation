<?php

    declare(strict_types=1);

    namespace App\Configuration\Table;

class Column
{
    protected string $template;

    public function __construct(
        protected string $name,
        protected string $label,
        string $template = null,
        protected string $align = 'left',
    ) {
        if ($template) {
            $this->template = $template;
        }
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getAlign(): string
    {
        return $this->align;
    }

    public function getTemplate(): ?string
    {
        return $this->template;
    }
}
