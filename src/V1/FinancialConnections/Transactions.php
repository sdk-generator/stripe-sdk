<?php

declare(strict_types=1);

namespace StripeSDK\V1\FinancialConnections;

final class Transactions extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/financial_connections/transactions [operationId: GetFinancialConnectionsTransactions] */
    /**
     * List Transactions
     *
     * <p>Returns a list of Financial Connections <code>Transaction</code> objects.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\FinancialConnections\Transactions\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\FinancialConnections\Transactions\Get $query = null): \StripeSDK\Responses\V1\FinancialConnections\Transactions\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\FinancialConnections\Transactions::class)->get($body, $query);
    }

    /** GET /v1/financial_connections/transactions/{transaction} [operationId: GetFinancialConnectionsTransactionsTransaction] */
    /**
     * Retrieve a Transaction
     *
     * <p>Retrieves the details of a Financial Connections <code>Transaction</code></p>
     */
    public static function getByTransaction(string $transaction, \StripeSDK\Bodies\Form\V1\FinancialConnections\Transactions\ByTransaction\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\FinancialConnections\Transactions\ByTransaction\Get $query = null): \StripeSDK\DTOs\FinancialConnections\Transaction|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\FinancialConnections\Transactions::class)->getByTransaction($transaction, $body, $query);
    }
}
