<?php

    declare(strict_types=1);

    namespace App\Configuration\Table;

    use Symfony\Component\ExpressionLanguage\ExpressionLanguage;

class TableAction
{
    protected string $type;

    protected bool $confirm = false;

    protected string $role;

    public function __construct(
        private readonly string $icon,
        private readonly string $label,
        private readonly string $route,
        private readonly array $routeParameters = [],
        string $role = 'PUBLIC_ACCESS',
    ) {
        if ($role) {
            $this->role = $role;
        }
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getIcon(): string
    {
        return $this->icon;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getRoute(): string
    {
        return $this->route;
    }

    public function getRouteParameters(array $context = []): array
    {
        $params             = [];
        $expressionLanguage = new ExpressionLanguage();
        foreach ($this->routeParameters as $key => $value) {
            $params[$key] = $expressionLanguage->evaluate($value, $context);
        }

        return $params;
    }

    public function isConfirm(): bool
    {
        return $this->confirm;
    }

    public function getRole(): string
    {
        return $this->role;
    }
}
