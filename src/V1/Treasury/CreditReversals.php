<?php

declare(strict_types=1);

namespace StripeSDK\V1\Treasury;

final class CreditReversals extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/treasury/credit_reversals [operationId: GetTreasuryCreditReversals] */
    /**
     * List all CreditReversals
     *
     * <p>Returns a list of CreditReversals.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\Treasury\CreditReversals\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Treasury\CreditReversals\Get $query = null): \StripeSDK\Responses\V1\Treasury\CreditReversals\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Treasury\CreditReversals::class)->get($body, $query);
    }

    /** POST /v1/treasury/credit_reversals [operationId: PostTreasuryCreditReversals] */
    /**
     * Create a CreditReversal
     *
     * <p>Reverses a ReceivedCredit and creates a CreditReversal object.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\Treasury\CreditReversals\Post $body): \StripeSDK\DTOs\Treasury\CreditReversal|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Treasury\CreditReversals::class)->post($body);
    }

    /** GET /v1/treasury/credit_reversals/{credit_reversal} [operationId: GetTreasuryCreditReversalsCreditReversal] */
    /**
     * Retrieve a CreditReversal
     *
     * <p>Retrieves the details of an existing CreditReversal by passing the unique CreditReversal ID from either the CreditReversal creation request or CreditReversal list</p>
     */
    public static function getByCreditReversal(string $credit_reversal, \StripeSDK\Bodies\Form\V1\Treasury\CreditReversals\ByCreditReversal\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Treasury\CreditReversals\ByCreditReversal\Get $query = null): \StripeSDK\DTOs\Treasury\CreditReversal|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Treasury\CreditReversals::class)->getByCreditReversal($credit_reversal, $body, $query);
    }
}
