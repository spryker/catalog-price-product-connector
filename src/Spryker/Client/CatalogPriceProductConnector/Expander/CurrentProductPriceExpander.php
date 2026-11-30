<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\CatalogPriceProductConnector\Expander;

use Generated\Shared\Transfer\CurrentProductPriceTransfer;
use Spryker\Client\CatalogPriceProductConnector\Dependency\CatalogPriceProductConnectorToPriceProductClientInterface;
use Spryker\Client\CatalogPriceProductConnector\Dependency\CatalogPriceProductConnectorToPriceProductStorageClientInterface;

class CurrentProductPriceExpander implements CurrentProductPriceExpanderInterface
{
    protected const string KEY_ID_PRODUCT_ABSTRACT = 'id_product_abstract';

    protected const string KEY_PRICE = 'price';

    protected const string KEY_PRICES = 'prices';

    protected const string KEY_SUGGESTION_PRODUCT_ABSTRACT = 'product_abstract';

    protected const string PRICE_DIMENSION_DEFAULT_CONSTANT = '\Spryker\Shared\PriceProduct\PriceProductConstants::PRICE_DIMENSION_DEFAULT';

    public function __construct(
        protected CatalogPriceProductConnectorToPriceProductClientInterface $priceProductClient,
        protected CatalogPriceProductConnectorToPriceProductStorageClientInterface $priceProductStorageClient
    ) {
    }

    /**
     * @param array<array<string, mixed>> $products
     *
     * @return array<array<string, mixed>>
     */
    public function expandProductsWithCurrentProductPrice(array $products): array
    {
        if (!$this->isPriceProductDimensionEnabled()) {
            return $this->expandProductsWithCurrentProductPriceFromPriceMap($products);
        }

        $currentProductPriceTransfersByIdProductAbstract = [];

        foreach ($products as $key => $product) {
            $idProductAbstract = $product[static::KEY_ID_PRODUCT_ABSTRACT];
            $currentProductPriceTransfersByIdProductAbstract[$idProductAbstract] ??= $this->resolveCurrentProductPriceByIdProductAbstract($idProductAbstract);

            $products[$key] = $this->setCurrentProductPrice($product, $currentProductPriceTransfersByIdProductAbstract[$idProductAbstract]);
        }

        return $products;
    }

    /**
     * @param array<string, mixed> $suggestions
     *
     * @return array<string, mixed>
     */
    public function expandSuggestionsWithCurrentProductPrice(array $suggestions): array
    {
        if (!isset($suggestions[static::KEY_SUGGESTION_PRODUCT_ABSTRACT])) {
            return $suggestions;
        }

        $suggestions[static::KEY_SUGGESTION_PRODUCT_ABSTRACT] = $this->expandProductsWithCurrentProductPrice(
            $suggestions[static::KEY_SUGGESTION_PRODUCT_ABSTRACT],
        );

        return $suggestions;
    }

    /**
     * @param array<array<string, mixed>> $products
     *
     * @return array<array<string, mixed>>
     */
    protected function expandProductsWithCurrentProductPriceFromPriceMap(array $products): array
    {
        foreach ($products as $key => $product) {
            $products[$key] = $this->setCurrentProductPrice(
                $product,
                $this->priceProductClient->resolveProductPrice($product[static::KEY_PRICES]),
            );
        }

        return $products;
    }

    protected function resolveCurrentProductPriceByIdProductAbstract(int $idProductAbstract): CurrentProductPriceTransfer
    {
        return $this->priceProductClient->resolveProductPriceTransfer(
            $this->priceProductStorageClient->getPriceProductAbstractTransfers($idProductAbstract),
        );
    }

    /**
     * @param array<string, mixed> $product
     *
     * @return array<string, mixed>
     */
    protected function setCurrentProductPrice(array $product, CurrentProductPriceTransfer $currentProductPriceTransfer): array
    {
        $product[static::KEY_PRICE] = $currentProductPriceTransfer->getPrice();
        $product[static::KEY_PRICES] = $currentProductPriceTransfer->getPrices();

        return $product;
    }

    // Projects may still run a spryker/price-product version without price dimensions, which the module constraint allows.
    protected function isPriceProductDimensionEnabled(): bool
    {
        return defined(static::PRICE_DIMENSION_DEFAULT_CONSTANT);
    }
}
