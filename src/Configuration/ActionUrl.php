<?php

    declare(strict_types=1);

    namespace App\Configuration;

    use Symfony\Component\ExpressionLanguage\ExpressionLanguage;

class ActionUrl
{
    public function __construct(
        private readonly string $route,
        private readonly array $route_parameters = [],
        private readonly bool $show_permission = true,
        private readonly ?string $template = null,
    ) {
    }

    public function showPermission(): bool
    {
        return $this->show_permission;
    }

    public function getRoute(): string
    {
        return $this->route;
    }

    public function getTemplate(): string
    {
        return $this->template;
    }

    public function getRouteParameters(array $context = []): array
    {
        $params             = [];
        $expressionLanguage = new ExpressionLanguage();
        foreach ($this->route_parameters as $key => $value) {
            $params[$key] = $expressionLanguage->evaluate($value, $context);
        }

        return $params;
    }
}
