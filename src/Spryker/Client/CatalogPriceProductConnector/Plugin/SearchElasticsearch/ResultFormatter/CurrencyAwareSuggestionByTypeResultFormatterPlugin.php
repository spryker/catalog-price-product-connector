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
 * Formats the search result with the wrapped suggestion-by-type result formatter plugin and sets the current price and prices of every abstract product suggestion.
 *
 * @method \Spryker\Client\CatalogPriceProductConnector\CatalogPriceProductConnectorFactory getFactory()
 */
class CurrencyAwareSuggestionByTypeResultFormatterPlugin extends AbstractElasticsearchResultFormatterPlugin
{
    public function __construct(protected ResultFormatterPluginInterface $suggestionByTypeResultFormatterPlugin)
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
        return $this->suggestionByTypeResultFormatterPlugin->getName();
    }

    /**
     * @param array<string, mixed> $requestParameters
     *
     * @return array<string, mixed>
     */
    protected function formatSearchResult(ResultSet $searchResult, array $requestParameters): array
    {
        return $this->getFactory()
            ->createCurrentProductPriceExpander()
            ->expandSuggestionsWithCurrentProductPrice(
                $this->suggestionByTypeResultFormatterPlugin->formatResult($searchResult, $requestParameters),
            );
    }
}
