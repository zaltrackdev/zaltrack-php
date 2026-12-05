<?php

declare(strict_types=1);

namespace ZalTrack;

// Generated from the ZalTrack OpenAPI document. Do not edit by hand.

/**
 * One method per documented ZalTrack endpoint. Used by {@see Client}.
 */
trait Operations
{
    /**
     * @param array<string, mixed> $params
     */
    abstract protected function callOperation(string $name, array $params, ?RequestOptions $options): JsonResponse|BinaryResponse;

    /**
     * Check the price now. Asks for a check right away (1 credit), at most once per 5 minutes; earlier calls return the product unchanged. A paused product has to be resumed first. The check runs in the background; with wait=true the answer waits for it. Read last_e…
     *
     * `POST /products/{id}/check`
     *
     * @param array{id: string, wait?: bool} $params
     *   - id (required): product_id returned when the product was added
     *   - wait: Answer once the check is done (up to 45 seconds)
     */
    public function checkProduct(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('check_product', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Stop tracking a product. Removes the product and its price history.
     *
     * `DELETE /products/{id}`
     *
     * @param array{id: string} $params
     *   - id (required): product_id returned when the product was added
     */
    public function deleteProduct(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('delete_product', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Plan and remaining credits. Your plan, the credits left (monthly allowance and packs), how many products you track and the credits they use per month, the credits each alert email costs, the days of history you can read and, on the free plan, the API and MCP requests…
     *
     * `GET /account`
     *
     * @param array{} $params
     */
    public function getAccount(array $params = [], ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('get_account', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Price history of any article reference. Every price ZalTrack read for an article reference on a marketplace over the period, whoever tracks it, oldest first, with the lowest, highest and average of those prices. A price the store gave in another currency than the marketplace's i…
     *
     * `GET /history`
     *
     * @param array{article_id: string, marketplace?: string, days?: int} $params
     *   - article_id (required): Zalando article reference (NI112N022-A11)
     *   - marketplace: Zalando store, e.g. de for zalando.de
     *   - days: History period in days. The free plan reads the last 30: history_days says which period was returned.
     */
    public function getArticleHistory(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('get_article_history', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Get a product and its price history. The product's latest state and every price read of the period, oldest first. The history covers every read of this article reference on this marketplace, including those made before you added it, so a product added today can come with mont…
     *
     * `GET /products/{id}`
     *
     * @param array{id: string, days?: int} $params
     *   - id (required): product_id returned when the product was added
     *   - days: History period in days. The free plan reads the last 30: history_days says which period was returned.
     */
    public function getProduct(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('get_product', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * List tracked products. Your watchlist, newest first, with each product's latest state and its recent prices (trend). Filter with article_id (and marketplace) to know if a product is tracked, or with filter to get the same lists as the app's tabs.
     *
     * `GET /products`
     *
     * @param array{article_id?: string, marketplace?: string, filter?: string, page?: int, limit?: int} $params
     *   - article_id: Only this article reference
     *   - marketplace: Only this Zalando store
     *   - filter: Only the products of one of the app's watchlist filters. all: Every tracked product (default). drops: Cheaper now than when the product was added. target: At o…
     *   - page: Page number
     *   - limit: Products per page
     */
    public function listProducts(array $params = [], ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('list_products', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Search Zalando. Zalando search results (sponsored included), to find the article reference of a product. Free, limited to 30 searches per hour.
     *
     * `GET /search`
     *
     * @param array{query: string, marketplace?: string} $params
     *   - query (required): Keywords
     *   - marketplace: Zalando store, e.g. de for zalando.de
     */
    public function searchZalando(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('search_zalando', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Track a product. Adds an article reference or a Zalando link to your watchlist. A reference alone works only for an article ZalTrack already knows (a search result, or one added by its link before): otherwise send its link. The first check runs in the back…
     *
     * `POST /products`
     *
     * @param array{product: string, marketplace?: string, target_price?: int|float, interval_minutes?: int, wait?: bool} $params
     *   - product (required): article reference (NI112N022-A11) or Zalando product link. A reference alone works only for an article ZalTrack already knows (a search result, or one added by…
     *   - marketplace: Zalando store, e.g. de for zalando.de. A product link sets it on its own.
     *   - target_price: Email the owner when the price goes at or below this amount (on the free plan, for the first 5 products with an alert). null removes it.
     *   - interval_minutes: Minutes between two checks (1440 = daily). Checks faster than daily need a plan or a credit pack: every 60 minutes with a pack or Starter, 30 with Pro, 5 with…
     *   - wait: Answer once the first check is done (up to 45 seconds)
     */
    public function trackProduct(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('track_product', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }

    /**
     * Change alerts and checks. Target price, drop alerts, check interval, or pause. Send only what changes. On the free plan, alerts (price drop, back in stock, target price) email for the first 5 products added among the active ones with an alert set; the others stay t…
     *
     * `PATCH /products/{id}`
     *
     * @param array{id: string, target_price?: int|float, interval_minutes?: int, alert_on_drop?: bool, paused?: bool} $params
     *   - id (required): product_id returned when the product was added
     *   - target_price: Email the owner when the price goes at or below this amount (on the free plan, for the first 5 products with an alert). null removes it.
     *   - interval_minutes: Minutes between two checks (1440 = daily). Checks faster than daily need a plan or a credit pack: every 60 minutes with a pack or Starter, 30 with Pro, 5 with…
     *   - alert_on_drop: Email when the price drops or the product is back in stock (on the free plan, for the first 5 products with an alert)
     *   - paused: Stop checking (and charging) for now; false resumes, unless our team paused it (paused_by_team)
     */
    public function updateProduct(array $params, ?RequestOptions $options = null): JsonResponse
    {
        $response = $this->callOperation('update_product', $params, $options);
        \assert($response instanceof JsonResponse);

        return $response;
    }
}
