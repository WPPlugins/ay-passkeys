<?php

declare (strict_types=1);
namespace AYPKVendor\phpDocumentor\Reflection\DocBlock\Tags\Factory;

use AYPKVendor\phpDocumentor\Reflection\DocBlock\DescriptionFactory;
use AYPKVendor\phpDocumentor\Reflection\DocBlock\Tag;
use AYPKVendor\phpDocumentor\Reflection\DocBlock\Tags\Template;
use AYPKVendor\phpDocumentor\Reflection\TypeResolver;
use AYPKVendor\phpDocumentor\Reflection\Types\Context;
use AYPKVendor\PHPStan\PhpDocParser\Ast\PhpDoc\PhpDocTagNode;
use AYPKVendor\PHPStan\PhpDocParser\Ast\PhpDoc\TemplateTagValueNode;
use AYPKVendor\Webmozart\Assert\Assert;
use function is_string;
/**
 * @internal This class is not part of the BC promise of this library.
 */
final class TemplateFactory implements PHPStanFactory
{
    private DescriptionFactory $descriptionFactory;
    private TypeResolver $typeResolver;
    public function __construct(TypeResolver $typeResolver, DescriptionFactory $descriptionFactory)
    {
        $this->descriptionFactory = $descriptionFactory;
        $this->typeResolver = $typeResolver;
    }
    public function create(PhpDocTagNode $node, Context $context): Tag
    {
        $tagValue = $node->value;
        Assert::isInstanceOf($tagValue, TemplateTagValueNode::class);
        $name = $tagValue->name;
        $description = $tagValue->getAttribute('description');
        if (is_string($description) === \false) {
            $description = $tagValue->description;
        }
        return new Template($name, $this->typeResolver->createType($tagValue->bound, $context), $this->typeResolver->createType($tagValue->default, $context), $this->descriptionFactory->create($description, $context));
    }
    public function supports(PhpDocTagNode $node, Context $context): bool
    {
        return $node->value instanceof TemplateTagValueNode && $node->name === '@template';
    }
}
