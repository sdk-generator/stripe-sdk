<?php

declare(strict_types=1);

namespace StripeSDK\V1\Billing;

final class CreditBalanceTransactions extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/billing/credit_balance_transactions [operationId: GetBillingCreditBalanceTransactions] */
    /**
     * List credit balance transactions
     *
     * <p>Retrieve a list of credit balance transactions.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\Billing\CreditBalanceTransactions\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Billing\CreditBalanceTransactions\Get $query = null): \StripeSDK\Responses\V1\Billing\CreditBalanceTransactions\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Billing\CreditBalanceTransactions::class)->get($body, $query);
    }

    /** GET /v1/billing/credit_balance_transactions/{id} [operationId: GetBillingCreditBalanceTransactionsId] */
    /**
     * Retrieve a credit balance transaction
     *
     * <p>Retrieves a credit balance transaction.</p>
     */
    public static function getById(string $id, \StripeSDK\Bodies\Form\V1\Billing\CreditBalanceTransactions\ById\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Billing\CreditBalanceTransactions\ById\Get $query = null): \StripeSDK\DTOs\Billing\CreditBalanceTransaction|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Billing\CreditBalanceTransactions::class)->getById($id, $body, $query);
    }
}
