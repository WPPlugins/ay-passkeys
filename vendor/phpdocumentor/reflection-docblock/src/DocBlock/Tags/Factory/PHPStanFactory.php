<?php

declare (strict_types=1);
namespace AYPKVendor\phpDocumentor\Reflection\DocBlock\Tags\Factory;

use AYPKVendor\phpDocumentor\Reflection\DocBlock\Tag;
use AYPKVendor\phpDocumentor\Reflection\Types\Context;
use AYPKVendor\PHPStan\PhpDocParser\Ast\PhpDoc\PhpDocTagNode;
interface PHPStanFactory
{
    public function create(PhpDocTagNode $node, Context $context): Tag;
    public function supports(PhpDocTagNode $node, Context $context): bool;
}
