<?php

    declare(strict_types=1);

    namespace App\Configuration\Table;

    use Doctrine\Common\Collections\ArrayCollection;
    use Doctrine\Common\Collections\Collection;
    use Doctrine\ORM\EntityRepository;
    use Doctrine\ORM\QueryBuilder;

class Table
{
    private EntityRepository $contentRepository;

    private string $defaultSortField;

    private string $defaultSortDir;

    private array $criterias = [];

    /** @var Column[] */
    private array|ArrayCollection|Collection $columns;

    /** @var TableAction[] */
    private array|ArrayCollection|Collection $actions;

    private ?QueryBuilder $queryBuilder = null;

    public function __construct()
    {
        $this->columns = new ArrayCollection();
        $this->actions = new ArrayCollection();
    }

    public function getQueryBuilder(): ?QueryBuilder
    {
        return $this->queryBuilder;
    }

    public function setQueryBuilder(?QueryBuilder $queryBuilder): self
    {
        $this->queryBuilder = $queryBuilder;

        return $this;
    }

    public function getContentRepository(): EntityRepository
    {
        return $this->contentRepository;
    }

    public function setContentRepository(EntityRepository $contentRepository): self
    {
        $this->contentRepository = $contentRepository;

        return $this;
    }

    public function getDefaultSortField(): string
    {
        return $this->defaultSortField;
    }

    public function setDefaultSortField(string $defaultSortField): Table
    {
        $this->defaultSortField = $defaultSortField;

        return $this;
    }

    public function getDefaultSortDir(): string
    {
        return $this->defaultSortDir;
    }

    public function setDefaultSortDir(string $defaultSortDir): Table
    {
        $this->defaultSortDir = $defaultSortDir;

        return $this;
    }

    /** @return Column[] */
    public function getColumns(): array|ArrayCollection|Collection
    {
        return $this->columns;
    }

    public function setColumns(ArrayCollection|Collection|array $columns): Table
    {
        $this->columns = $columns;

        return $this;
    }

    /** @return TableAction[] */
    public function getActions(): array|ArrayCollection|Collection
    {
        return $this->actions;
    }

    public function setActions(ArrayCollection|Collection|array $actions): Table
    {
        $this->actions = $actions;

        return $this;
    }

    public function getCriterias(): array
    {
        return $this->criterias;
    }

    public function setCriterias(array $criterias): Table
    {
        $this->criterias = $criterias;

        return $this;
    }
}
