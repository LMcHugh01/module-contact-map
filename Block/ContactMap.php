<?php declare(strict_types=1);

namespace Louismch\ContactMap\Block;

use Magento\Framework\View\Element\Template;
use Magento\Store\Model\ScopeInterface;

class ContactMap extends Template
{
    public function getMapUrl(): string
    {
        return (string) $this->_scopeConfig->getValue(
            'contact/louismch_contactmap/map_url',
            ScopeInterface::SCOPE_STORE
        );
    }
}