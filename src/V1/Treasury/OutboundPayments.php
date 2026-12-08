<?php

declare(strict_types=1);

namespace StripeSDK\V1\Treasury;

final class OutboundPayments extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/treasury/outbound_payments [operationId: GetTreasuryOutboundPayments] */
    /**
     * List all OutboundPayments
     *
     * <p>Returns a list of OutboundPayments sent from the specified FinancialAccount.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\Treasury\OutboundPayments\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Treasury\OutboundPayments\Get $query = null): \StripeSDK\Responses\V1\Treasury\OutboundPayments\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Treasury\OutboundPayments::class)->get($body, $query);
    }

    /** POST /v1/treasury/outbound_payments [operationId: PostTreasuryOutboundPayments] */
    /**
     * Create an OutboundPayment
     *
     * <p>Creates an OutboundPayment.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\Treasury\OutboundPayments\Post $body): \StripeSDK\DTOs\Treasury\OutboundPayment|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Treasury\OutboundPayments::class)->post($body);
    }

    /** GET /v1/treasury/outbound_payments/{id} [operationId: GetTreasuryOutboundPaymentsId] */
    /**
     * Retrieve an OutboundPayment
     *
     * <p>Retrieves the details of an existing OutboundPayment by passing the unique OutboundPayment ID from either the OutboundPayment creation request or OutboundPayment list.</p>
     */
    public static function getById(string $id, \StripeSDK\Bodies\Form\V1\Treasury\OutboundPayments\ById\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Treasury\OutboundPayments\ById\Get $query = null): \StripeSDK\DTOs\Treasury\OutboundPayment|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Treasury\OutboundPayments::class)->getById($id, $body, $query);
    }
}
