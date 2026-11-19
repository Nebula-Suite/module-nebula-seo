<?php

declare(strict_types=1);

namespace Nebula\Seo\Controller\LlmsTxt;

use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\Controller\Result\ForwardFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\View\Result\PageFactory;
use Magento\Store\Model\StoreManagerInterface;
use Nebula\Seo\LlmsTxt\Controller\Router;
use Nebula\Seo\SitemapRobots\Model\Config;

/**
 * The llms.txt response, plain text through the page cache like core's robots.txt. LlmsTxt\Controller\Router
 * reaches it; a request on any other path (the standard router's /nebula_sitemap/llmsTxt) gets the 404 page.
 */
class Index implements HttpGetActionInterface
{
    public const HANDLE = 'nebula_llms_txt';

    public function __construct(
        private readonly HttpRequest $request,
        private readonly PageFactory $pageFactory,
        private readonly ForwardFactory $forwardFactory,
        private readonly StoreManagerInterface $storeManager,
        private readonly Config $config
    ) {
    }

    public function execute(): ResultInterface
    {
        if (
            trim((string) $this->request->getPathInfo(), '/') !== Router::PATH
            || !$this->config->isLlmsTxtEnabled((int) $this->storeManager->getStore()->getId())
        ) {
            return $this->forwardFactory->create()->forward('noroute');
        }

        $page = $this->pageFactory->create(true);
        $page->addHandle(self::HANDLE);
        $page->setHeader('Content-Type', 'text/plain; charset=UTF-8', true);

        return $page;
    }
}
