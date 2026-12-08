<?php

declare(strict_types=1);

namespace StripeSDK\V1;

final class PaymentAttemptRecords extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/payment_attempt_records [operationId: GetPaymentAttemptRecords] */
    /**
     * List Payment Attempt Records
     *
     * <p>List all the Payment Attempt Records attached to the specified Payment Record.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\PaymentAttemptRecords\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\PaymentAttemptRecords\Get $query = null): \StripeSDK\Responses\V1\PaymentAttemptRecords\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\PaymentAttemptRecords::class)->get($body, $query);
    }

    /** GET /v1/payment_attempt_records/{id} [operationId: GetPaymentAttemptRecordsId] */
    /**
     * Retrieve a Payment Attempt Record
     *
     * <p>Retrieves a Payment Attempt Record with the given ID</p>
     */
    public static function getById(string $id, \StripeSDK\Bodies\Form\V1\PaymentAttemptRecords\ById\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\PaymentAttemptRecords\ById\Get $query = null): \StripeSDK\DTOs\Payment\AttemptRecord|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\PaymentAttemptRecords::class)->getById($id, $body, $query);
    }
}
