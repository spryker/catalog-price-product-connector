<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\CatalogPriceProductConnector\Expander;

interface CurrentProductPriceExpanderInterface
{
    /**
     * @param array<array<string, mixed>> $products
     *
     * @return array<array<string, mixed>>
     */
    public function expandProductsWithCurrentProductPrice(array $products): array;

    /**
     * @param array<string, mixed> $suggestions
     *
     * @return array<string, mixed>
     */
    public function expandSuggestionsWithCurrentProductPrice(array $suggestions): array;
}
