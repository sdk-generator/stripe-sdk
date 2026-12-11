<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Billing\Alerts;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'usage_threshold' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'alert_type',
        'title',
    ];

    protected const array VALIDATION = [
        'title' => [
            'maxLength' => 256,
        ],
    ];

    /**
     * The type of alert to create.
     */
    public \StripeSDK\Enums\AlertTypeEnum $alert_type;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The title of the alert.
     */
    public string $title {
        set {
            $this->assigning('title', $value);
            $this->title = $value;
        }
    }
    /**
     * The configuration of the usage threshold.
     */
    public \StripeSDK\DTOs\V1\Billing\Alerts\Post\UsageThresholdDTO $usage_threshold;
}
