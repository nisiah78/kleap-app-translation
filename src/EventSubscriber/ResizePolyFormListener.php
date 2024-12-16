<?php

    namespace App\EventSubscriber;

    use ArrayAccess;
    use Doctrine\Common\Util\ClassUtils;
    use Symfony\Component\Form\Exception\UnexpectedTypeException;
    use Symfony\Component\Form\Extension\Core\EventListener\ResizeFormListener;
    use Symfony\Component\Form\FormEvent;
    use Symfony\Component\Form\FormInterface;
    use Symfony\Component\PropertyAccess\PropertyAccess;
    use Symfony\Component\PropertyAccess\PropertyAccessor;
    use Traversable;

class ResizePolyFormListener extends ResizeFormListener
{
    /**
     * Stores an array of Types with the Type name as the key.
     */
    protected array $typeMap = [];

    /**
     * Stores an array of types with the Data Class as the key.
     */
    protected array $classMap = [];

    /**
     * Name of the hidden field identifying the type.
     */
    protected string $typeFieldName;

    protected PropertyAccessor $propertyAccessor;

    protected bool $useTypesOptions;

    /**
     * @param array<FormInterface> $prototypes
     */
    public function __construct(
        array $prototypes,
        array $options = [],
        bool $allowAdd = false,
        bool $allowDelete = false,
        $useTypesOptions = false
    ) {
        $this->useTypesOptions  = $useTypesOptions;
        $this->propertyAccessor = PropertyAccess::createPropertyAccessor();
        $defaultType            = null;

        foreach ($prototypes as $key => $prototype) {
            $type      = $prototype->getConfig()->getType()->getInnerType();
            $dataClass = $prototype->getConfig()->getDataClass();

            if (null === $defaultType) {
                $defaultType = $type;
            }

            $this->typeMap[$key]        = get_class($type);
            $this->classMap[$dataClass] = $type::class;
        }

        parent::__construct(get_class($defaultType), $options, $allowAdd, $allowDelete);
    }

    public function preSetData(FormEvent $event): void
    {
        $form = $event->getForm();
        $data = $event->getData();

        if (null === $data) {
            $data = [];
        }

        if (! is_array($data) && ! ($data instanceof Traversable && $data instanceof ArrayAccess)) {
            throw new UnexpectedTypeException($data, 'array or (\Traversable and \ArrayAccess)');
        }

        // First remove all rows
        foreach ($form as $name => $child) {
            $form->remove($name);
        }

        // Then add all rows again in the correct order for the incoming data
        foreach ($data as $name => $value) {
            $type = $this->getTypeForObject($value);
            $form->add($name, $type, array_replace([
                'property_path' => '[' . $name . ']',
            ], $this->getOptionsForType($type)));
        }
    }

    /**
     * Returns the form type for the supplied object. If a specific
     * form type is not found, it will return the default form type.
     */
    protected function getTypeForObject($object)
    {
        $class = get_class($object);
        $class = ClassUtils::getRealClass($class);
        $type  = $this->type;

        if (array_key_exists($class, $this->classMap)) {
            $type = $this->classMap[$class];
        }

        return $type;
    }

    protected function getOptionsForType($type)
    {
        if (true === $this->useTypesOptions) {
            return $this->options[$type] ?? [];
        }

        return $this->options;
    }

    public function preBind(FormEvent $event): void
    {
        $this->preSubmit($event);
    }

    public function preSubmit(FormEvent $event): void
    {
        $form = $event->getForm();
        $data = $event->getData();

        if (null === $data || '' === $data) {
            $data = [];
        }

        if (! is_array($data) && ! ($data instanceof Traversable && $data instanceof ArrayAccess)) {
            throw new UnexpectedTypeException($data, 'array or (\Traversable and \ArrayAccess)');
        }

        // Remove all empty rows
        if ($this->allowDelete) {
            foreach ($form as $name => $child) {
                if (! isset($data[$name])) {
                    $form->remove($name);
                }
            }
        }

        // Add all additional rows
        if ($this->allowAdd) {
            foreach ($data as $name => $value) {
                if (! $form->has($name)) {
                    $type = $value['_type'];
                    $form->add($name, $type, array_replace([
                        'property_path' => '[' . $name . ']',
                    ], $this->getOptionsForType($type)));
                }
            }
        }
    }
}
