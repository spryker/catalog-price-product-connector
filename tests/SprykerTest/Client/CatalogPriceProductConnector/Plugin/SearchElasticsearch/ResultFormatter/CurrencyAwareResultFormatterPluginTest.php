<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Client\CatalogPriceProductConnector\Plugin\SearchElasticsearch\ResultFormatter;

use Codeception\Test\Unit;
use Elastica\Query;
use Elastica\Response;
use Elastica\Result;
use Elastica\ResultSet;
use Generated\Shared\Search\PageIndexMap;
use Generated\Shared\Transfer\CurrentProductPriceTransfer;
use Spryker\Client\Catalog\Plugin\SearchElasticsearch\ResultFormatter\RawCatalogSearchResultFormatterPlugin;
use Spryker\Client\CatalogPriceProductConnector\CatalogPriceProductConnectorDependencyProvider;
use Spryker\Client\CatalogPriceProductConnector\Dependency\CatalogPriceProductConnectorToPriceProductClientInterface;
use Spryker\Client\CatalogPriceProductConnector\Dependency\CatalogPriceProductConnectorToPriceProductStorageClientInterface;
use Spryker\Client\CatalogPriceProductConnector\Plugin\SearchElasticsearch\ResultFormatter\CurrencyAwareCatalogSearchResultFormatterPlugin;
use Spryker\Client\CatalogPriceProductConnector\Plugin\SearchElasticsearch\ResultFormatter\CurrencyAwareSuggestionByTypeResultFormatterPlugin;
use Spryker\Client\SearchExtension\Dependency\Plugin\ResultFormatterPluginInterface;
use SprykerTest\Client\CatalogPriceProductConnector\CatalogPriceProductConnectorClientTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Client
 * @group CatalogPriceProductConnector
 * @group Plugin
 * @group SearchElasticsearch
 * @group ResultFormatter
 * @group CurrencyAwareResultFormatterPluginTest
 * Add your own group annotations below this line
 */
class CurrencyAwareResultFormatterPluginTest extends Unit
{
    protected const int ID_PRODUCT_ABSTRACT = 1001;

    protected const int CURRENT_PRICE = 1999;

    protected const array CURRENT_PRICES = ['DEFAULT' => 1999, 'ORIGINAL' => 2499];

    protected const string SUGGESTION_KEY_PRODUCT_ABSTRACT = 'product_abstract';

    protected const string SUGGESTION_KEY_CATEGORY = 'category';

    protected CatalogPriceProductConnectorClientTester $tester;

    public function testCurrencyAwareCatalogSearchResultFormatterPluginSetsCurrentPriceOfEveryProduct(): void
    {
        // Arrange
        $this->mockPriceClientsResolvingCurrentPrice();
        $plugin = new CurrencyAwareCatalogSearchResultFormatterPlugin(new RawCatalogSearchResultFormatterPlugin());

        // Act
        $products = $plugin->formatResult($this->createResultSet([['id_product_abstract' => static::ID_PRODUCT_ABSTRACT]]));

        // Assert
        $this->assertSame(static::CURRENT_PRICE, $products[0]['price']);
        $this->assertSame(static::CURRENT_PRICES, $products[0]['prices']);
    }

    public function testCurrencyAwareCatalogSearchResultFormatterPluginReturnsNameOfWrappedPlugin(): void
    {
        // Arrange
        $plugin = new CurrencyAwareCatalogSearchResultFormatterPlugin(new RawCatalogSearchResultFormatterPlugin());

        // Act
        $name = $plugin->getName();

        // Assert
        $this->assertSame(RawCatalogSearchResultFormatterPlugin::NAME, $name);
    }

    public function testCurrencyAwareSuggestionByTypeResultFormatterPluginSetsCurrentPriceOfAbstractProductSuggestionsOnly(): void
    {
        // Arrange
        $this->mockPriceClientsResolvingCurrentPrice();
        $categorySuggestions = [['name' => 'Cameras']];
        $plugin = new CurrencyAwareSuggestionByTypeResultFormatterPlugin($this->createSuggestionResultFormatterPluginStub([
            static::SUGGESTION_KEY_PRODUCT_ABSTRACT => [['id_product_abstract' => static::ID_PRODUCT_ABSTRACT]],
            static::SUGGESTION_KEY_CATEGORY => $categorySuggestions,
        ]));

        // Act
        $suggestions = $plugin->formatResult($this->createResultSet([]));

        // Assert
        $this->assertSame(static::CURRENT_PRICE, $suggestions[static::SUGGESTION_KEY_PRODUCT_ABSTRACT][0]['price']);
        $this->assertSame($categorySuggestions, $suggestions[static::SUGGESTION_KEY_CATEGORY]);
    }

    public function testCurrencyAwareSuggestionByTypeResultFormatterPluginReturnsSuggestionsUnchangedWithoutAbstractProductSuggestions(): void
    {
        // Arrange
        $suggestions = [static::SUGGESTION_KEY_CATEGORY => [['name' => 'Cameras']]];
        $plugin = new CurrencyAwareSuggestionByTypeResultFormatterPlugin($this->createSuggestionResultFormatterPluginStub($suggestions));

        // Act
        $formattedSuggestions = $plugin->formatResult($this->createResultSet([]));

        // Assert
        $this->assertSame($suggestions, $formattedSuggestions);
    }

    protected function mockPriceClientsResolvingCurrentPrice(): void
    {
        $priceProductStorageClientMock = $this->createMock(CatalogPriceProductConnectorToPriceProductStorageClientInterface::class);
        $priceProductStorageClientMock->method('getPriceProductAbstractTransfers')->willReturn([]);

        $priceProductClientMock = $this->createMock(CatalogPriceProductConnectorToPriceProductClientInterface::class);
        $priceProductClientMock->method('resolveProductPriceTransfer')->willReturn(
            (new CurrentProductPriceTransfer())->setPrice(static::CURRENT_PRICE)->setPrices(static::CURRENT_PRICES),
        );

        $this->tester->setDependency(CatalogPriceProductConnectorDependencyProvider::CLIENT_PRICE_PRODUCT_STORAGE, $priceProductStorageClientMock);
        $this->tester->setDependency(CatalogPriceProductConnectorDependencyProvider::CLIENT_PRICE_PRODUCT, $priceProductClientMock);
    }

    /**
     * The wrapped suggestion-by-type formatter is a collaborator owned by another module, so a stub with a fixed output stands in for it.
     *
     * @param array<string, mixed> $suggestions
     */
    protected function createSuggestionResultFormatterPluginStub(array $suggestions): ResultFormatterPluginInterface
    {
        $pluginStub = $this->createStub(ResultFormatterPluginInterface::class);
        $pluginStub->method('formatResult')->willReturn($suggestions);

        return $pluginStub;
    }

    /**
     * @param array<array<string, mixed>> $searchResultData
     */
    protected function createResultSet(array $searchResultData): ResultSet
    {
        $results = array_map(
            fn (array $data): Result => new Result(['_source' => [PageIndexMap::SEARCH_RESULT_DATA => $data]]),
            $searchResultData,
        );

        return new ResultSet(new Response([]), new Query(), $results);
    }
}
