<?php

declare(strict_types=1);

namespace Nebula\Seo\LlmsTxt\Block;

use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\Framework\View\Element\Context;
use Nebula\Seo\LlmsTxt\Model\Builder;

/**
 * The whole llms.txt response body. Its cache tag puts the file in the full page cache until a
 * category or CMS page changes.
 */
class LlmsTxt extends AbstractBlock implements IdentityInterface
{
    /**
     * @param array<string, mixed> $data
     */
    public function __construct(
        Context $context,
        private readonly Builder $builder,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * @return list<string>
     */
    public function getIdentities(): array
    {
        return [Builder::CACHE_TAG];
    }

    protected function _toHtml(): string
    {
        return $this->builder->build();
    }
}
