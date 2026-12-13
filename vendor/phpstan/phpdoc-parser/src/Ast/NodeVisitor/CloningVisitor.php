<?php

declare (strict_types=1);
namespace AYPKVendor\PHPStan\PhpDocParser\Ast\NodeVisitor;

use AYPKVendor\PHPStan\PhpDocParser\Ast\AbstractNodeVisitor;
use AYPKVendor\PHPStan\PhpDocParser\Ast\Attribute;
use AYPKVendor\PHPStan\PhpDocParser\Ast\Node;
final class CloningVisitor extends AbstractNodeVisitor
{
    public function enterNode(Node $originalNode): Node
    {
        $node = clone $originalNode;
        $node->setAttribute(Attribute::ORIGINAL_NODE, $originalNode);
        return $node;
    }
}
