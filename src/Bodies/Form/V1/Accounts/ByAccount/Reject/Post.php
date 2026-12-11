<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Accounts\ByAccount\Reject;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'reason',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Whether to pause payouts on the account as part of the rejection. Defaults to `pause`. Use `none` to leave payouts enabled.
     */
    public \StripeSDK\Enums\PayoutsActionEnum $payouts_action;
    /**
     * The reason for rejecting the account. Can be `fraud_payment_method_casher`, `fraud_payment_method_tester`, `fraud_no_intent_to_fulfill`, `fraud_other`, `credit`, `terms_of_service`, or `other`.
     */
    public \StripeSDK\Enums\Reason\AccountRejectEnum $reason;
}
