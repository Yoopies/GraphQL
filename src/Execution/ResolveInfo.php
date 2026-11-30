<?php
/*
* This file is a part of GraphQL project.
*
* @author Alexandr Viniychuk <a@viniychuk.com>
* created: 5/19/16 8:58 AM
*/

namespace Youshido\GraphQL\Execution;

use Youshido\GraphQL\Execution\Context\ExecutionContextInterface;
use Youshido\GraphQL\Field\FieldInterface;
use Youshido\GraphQL\Parser\Ast\Field;
use Youshido\GraphQL\Parser\Ast\Query;
use Youshido\GraphQL\Type\AbstractType;

class ResolveInfo
{
    /**
     * This property is to be used for DI in various scenario
     * Added to original class to keep backward compatibility
     * because of the way AbstractField::resolve has been declared
     *
     * @var mixed $container
     */
    protected $container;

    public function __construct(
        protected FieldInterface $field,
        /** @var Field[] */
        protected array $fieldASTList,
        protected ExecutionContextInterface $executionContext
    ) {
    }

    public function getExecutionContext(): ExecutionContextInterface
    {
        return $this->executionContext;
    }

    public function getField(): FieldInterface
    {
        return $this->field;
    }

    /**
     * @param string $fieldName
     *
     * @return null|Query|Field
     */
    public function getFieldAST($fieldName)
    {
        return array_find($this->getFieldASTList(), fn ($fieldAST) => $fieldAST->getName() === $fieldName);
    }

    /**
     * @return Field[]
     */
    public function getFieldASTList(): array
    {
        return $this->fieldASTList;
    }

    /**
     * @return AbstractType
     */
    public function getReturnType(): mixed
    {
        return $this->field->getType();
    }

    /**
     * Returns the container scoped to this resolution when one has been set,
     * the execution context container otherwise.
     */
    public function getContainer()
    {
        return $this->container ?? $this->executionContext->getContainer();
    }

    /**
     * Sets a container dedicated to this resolution (e.g. a service locator
     * restricted to the services declared by the resolver).
     *
     * @param mixed $container
     */
    public function setContainer($container): static
    {
        $this->container = $container;

        return $this;
    }

}
