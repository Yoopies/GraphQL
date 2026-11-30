<?php
/**
 * Date: 01.12.15
 *
 * @author Portey Vasil <portey@gmail.com>
 */

namespace Youshido\GraphQL\Parser\Ast\ArgumentValue;

use Youshido\GraphQL\Parser\Ast\AbstractAst;
use Youshido\GraphQL\Parser\Ast\Interfaces\ValueInterface;
use Youshido\GraphQL\Parser\Location;

class InputObject extends AbstractAst implements ValueInterface
{

    public function __construct(protected array $object, Location $location)
    {
        parent::__construct($location);
    }

    public function getValue(): array
    {
        return $this->object;
    }

    /**
     * @param array $value
     */
    public function setValue($value): void
    {
        $this->object = $value;
    }

}