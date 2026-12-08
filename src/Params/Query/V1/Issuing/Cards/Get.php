<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\Issuing\Cards;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'cardholder' => 'cardholder',
            'created' => 'created',
            'ending_before' => 'ending_before',
            'exp_month' => 'exp_month',
            'exp_year' => 'exp_year',
            'expand' => 'expand',
            'last4' => 'last4',
            'limit' => 'limit',
            'personalization_design' => 'personalization_design',
            'starting_after' => 'starting_after',
            'status' => 'status',
            'type' => 'type',
        ],
    ];

    protected const array SERIALIZATION = [
        'created' => 'nested',
        'expand' => 'nested',
    ];

    protected const array VALIDATION = [
        'cardholder' => [
            'maxLength' => 5000,
        ],
        'ending_before' => [
            'maxLength' => 5000,
        ],
        'last4' => [
            'maxLength' => 5000,
        ],
        'personalization_design' => [
            'maxLength' => 5000,
        ],
        'starting_after' => [
            'maxLength' => 5000,
        ],
    ];

    public ?string $cardholder {
        set {
            $this->assigning('cardholder', $value);
            $this->cardholder = $value;
        }
    }
    public ?\StripeSDK\DTOs\V1\Issuing\Cards\Get\Query\QueryCreatedDTO $created;
    public ?string $ending_before {
        set {
            $this->assigning('ending_before', $value);
            $this->ending_before = $value;
        }
    }
    public ?int $exp_month;
    public ?int $exp_year;
    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    public ?string $last4 {
        set {
            $this->assigning('last4', $value);
            $this->last4 = $value;
        }
    }
    public ?int $limit;
    public ?string $personalization_design {
        set {
            $this->assigning('personalization_design', $value);
            $this->personalization_design = $value;
        }
    }
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }
    public ?\StripeSDK\Enums\V1\Issuing\Cards\Get\Query\QueryStatusEnum $status;
    public ?\StripeSDK\Enums\V1\Issuing\Cards\Get\Query\QueryTypeEnum $type;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $cardholder = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\Issuing\Cards\Get\Query\QueryCreatedDTO|null|\SDKGenerator\Runtime\Omitted $created = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ending_before = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $exp_month = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $exp_year = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $last4 = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $personalization_design = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $starting_after = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Enums\V1\Issuing\Cards\Get\Query\QueryStatusEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Enums\V1\Issuing\Cards\Get\Query\QueryTypeEnum|null|\SDKGenerator\Runtime\Omitted $type = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($cardholder !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->cardholder = $cardholder;
        }
        if ($created !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created = $created;
        }
        if ($ending_before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ending_before = $ending_before;
        }
        if ($exp_month !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->exp_month = $exp_month;
        }
        if ($exp_year !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->exp_year = $exp_year;
        }
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        if ($last4 !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->last4 = $last4;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($personalization_design !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->personalization_design = $personalization_design;
        }
        if ($starting_after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->starting_after = $starting_after;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        if ($type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->type = $type;
        }
        $this->validateLevel('request');
    }
}
