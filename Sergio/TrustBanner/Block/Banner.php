<?php

declare(strict_types=1);

namespace Sergio\TrustBanner\Block;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\UrlInterface;

class Banner extends Template
{
    private ScopeConfigInterface $scopeConfig;

    public function __construct(
        Context $context,
        ScopeConfigInterface $scopeConfig,
        array $data = []
    ) {
        $this->scopeConfig = $scopeConfig;
        parent::__construct($context, $data);
    }

    /**
     * Base URL media (/media/)
     */
    private function getMediaUrl(): string
    {
        return $this->_storeManager
            ->getStore()
            ->getBaseUrl(UrlInterface::URL_TYPE_MEDIA);
    }

    /**
     * Restituisce la sottocartella in base allo scope (default, store, ecc.)
     */
    private function getMediaScopePath(): string
    {
        // Se sei in default scope, Magento usa "default"
        return 'trustbanner/';
    }

    public function getBanners(): array
    {
        $banners = [];

        for ($i = 1; $i <= 3; $i++) {
            $icon = $this->scopeConfig->getValue(
                "trustbanner/settings/icon_$i",
                ScopeInterface::SCOPE_STORE
            );

            $text = $this->scopeConfig->getValue(
                "trustbanner/settings/text_$i",
                ScopeInterface::SCOPE_STORE
            );

            // URL corretto immagine
            $iconUrl = $icon
                ? $this->getMediaUrl() . $this->getMediaScopePath() . $icon
                : null;

            if ($text) {
                $banners[] = [
                    'icon' => $iconUrl,
                    'text' => $text
                ];
            }
        }

        return $banners;
    }
}
