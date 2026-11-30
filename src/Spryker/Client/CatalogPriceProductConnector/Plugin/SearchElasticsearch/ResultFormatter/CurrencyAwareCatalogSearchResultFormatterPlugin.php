<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\CatalogPriceProductConnector\Plugin\SearchElasticsearch\ResultFormatter;

use Elastica\ResultSet;
use Spryker\Client\SearchElasticsearch\Plugin\ResultFormatter\AbstractElasticsearchResultFormatterPlugin;
use Spryker\Client\SearchExtension\Dependency\Plugin\ResultFormatterPluginInterface;

/**
 * Formats the search result with the wrapped result formatter plugin and sets the current price and prices of every product.
 *
 * @method \Spryker\Client\CatalogPriceProductConnector\CatalogPriceProductConnectorFactory getFactory()
 */
class CurrencyAwareCatalogSearchResultFormatterPlugin extends AbstractElasticsearchResultFormatterPlugin
{
    public function __construct(protected ResultFormatterPluginInterface $rawCatalogSearchResultFormatterPlugin)
    {
    }

    /**
     * {@inheritDoc}
     * - Returns the name of the wrapped result formatter plugin.
     *
     * @api
     */
    public function getName(): string
    {
        return $this->rawCatalogSearchResultFormatterPlugin->getName();
    }

    /**
     * @param array<string, mixed> $requestParameters
     *
     * @return array<array<string, mixed>>
     */
    protected function formatSearchResult(ResultSet $searchResult, array $requestParameters): array
    {
        return $this->getFactory()
            ->createCurrentProductPriceExpander()
            ->expandProductsWithCurrentProductPrice(
                $this->rawCatalogSearchResultFormatterPlugin->formatResult($searchResult, $requestParameters),
            );
    }
}
