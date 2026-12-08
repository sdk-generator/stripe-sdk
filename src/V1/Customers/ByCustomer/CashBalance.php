<?php

declare(strict_types=1);

namespace StripeSDK\V1\Customers\ByCustomer;

final class CashBalance extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/customers/{customer}/cash_balance [operationId: GetCustomersCustomerCashBalance] */
    /**
     * Retrieve a cash balance
     *
     * <p>Retrieves a customer’s cash balance.</p>
     */
    public static function get(string $customer, \StripeSDK\Bodies\Form\V1\Customers\ByCustomer\CashBalance\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Customers\ByCustomer\CashBalance\Get $query = null): \StripeSDK\DTOs\CashBalance|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Customers\ByCustomer\CashBalance::class)->get($customer, $body, $query);
    }

    /** POST /v1/customers/{customer}/cash_balance [operationId: PostCustomersCustomerCashBalance] */
    /**
     * Update a cash balance's settings
     *
     * <p>Changes the settings on a customer’s cash balance.</p>
     */
    public static function post(string $customer, \StripeSDK\Bodies\Form\V1\Customers\ByCustomer\CashBalance\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\CashBalance|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Customers\ByCustomer\CashBalance::class)->post($customer, $body);
    }
}
