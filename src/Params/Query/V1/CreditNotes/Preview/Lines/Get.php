<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\CreditNotes\Preview\Lines;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'invoice',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'amount' => 'amount',
            'credit_amount' => 'credit_amount',
            'effective_at' => 'effective_at',
            'email_type' => 'email_type',
            'ending_before' => 'ending_before',
            'expand' => 'expand',
            'invoice' => 'invoice',
            'limit' => 'limit',
            'lines' => 'lines',
            'memo' => 'memo',
            'metadata' => 'metadata',
            'out_of_band_amount' => 'out_of_band_amount',
            'reason' => 'reason',
            'refund_amount' => 'refund_amount',
            'refunds' => 'refunds',
            'shipping_cost' => 'shipping_cost',
            'starting_after' => 'starting_after',
        ],
    ];

    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'lines' => 'nested',
        'metadata' => 'deepObject',
        'refunds' => 'nested',
        'shipping_cost' => 'nested',
    ];

    protected const array VALIDATION = [
        'ending_before' => [
            'maxLength' => 5000,
        ],
        'invoice' => [
            'maxLength' => 5000,
        ],
        'memo' => [
            'maxLength' => 5000,
        ],
        'starting_after' => [
            'maxLength' => 5000,
        ],
    ];

    public ?int $amount;
    public ?int $credit_amount;
    public ?int $effective_at;
    public ?\StripeSDK\Enums\V1\CreditNotes\Preview\Lines\Get\Query\EmailTypeEnum $email_type;
    public ?string $ending_before {
        set {
            $this->assigning('ending_before', $value);
            $this->ending_before = $value;
        }
    }
    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    public string $invoice {
        set {
            $this->assigning('invoice', $value);
            $this->invoice = $value;
        }
    }
    public ?int $limit;
    public ?\StripeSDK\Collections\V1\CreditNotes\Preview\Lines\Get\Query\QueryLinesCollection $lines;
    public ?string $memo {
        set {
            $this->assigning('memo', $value);
            $this->memo = $value;
        }
    }
    public ?\StripeSDK\DTOs\V1\CreditNotes\Preview\Lines\Get\Query\QueryMetadataMap $metadata;
    public ?int $out_of_band_amount;
    public ?\StripeSDK\Enums\V1\CreditNotes\Preview\Lines\Get\Query\QueryReasonEnum $reason;
    public ?int $refund_amount;
    public ?\StripeSDK\Collections\V1\CreditNotes\Preview\Lines\Get\Query\QueryRefundsCollection $refunds;
    public ?\StripeSDK\DTOs\V1\CreditNotes\Preview\Lines\Get\Query\ShippingCostDTO $shipping_cost;
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }

    public function __construct(string $invoice, int|null|\SDKGenerator\Runtime\Omitted $amount = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $credit_amount = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $effective_at = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Enums\V1\CreditNotes\Preview\Lines\Get\Query\EmailTypeEnum|null|\SDKGenerator\Runtime\Omitted $email_type = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ending_before = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\V1\CreditNotes\Preview\Lines\Get\Query\QueryLinesCollection|null|\SDKGenerator\Runtime\Omitted $lines = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $memo = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\CreditNotes\Preview\Lines\Get\Query\QueryMetadataMap|null|\SDKGenerator\Runtime\Omitted $metadata = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $out_of_band_amount = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Enums\V1\CreditNotes\Preview\Lines\Get\Query\QueryReasonEnum|null|\SDKGenerator\Runtime\Omitted $reason = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $refund_amount = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\V1\CreditNotes\Preview\Lines\Get\Query\QueryRefundsCollection|null|\SDKGenerator\Runtime\Omitted $refunds = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\CreditNotes\Preview\Lines\Get\Query\ShippingCostDTO|null|\SDKGenerator\Runtime\Omitted $shipping_cost = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $starting_after = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($amount !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->amount = $amount;
        }
        if ($credit_amount !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->credit_amount = $credit_amount;
        }
        if ($effective_at !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->effective_at = $effective_at;
        }
        if ($email_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->email_type = $email_type;
        }
        if ($ending_before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ending_before = $ending_before;
        }
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        $this->invoice = $invoice;
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($lines !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->lines = $lines;
        }
        if ($memo !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->memo = $memo;
        }
        if ($metadata !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->metadata = $metadata;
        }
        if ($out_of_band_amount !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->out_of_band_amount = $out_of_band_amount;
        }
        if ($reason !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->reason = $reason;
        }
        if ($refund_amount !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->refund_amount = $refund_amount;
        }
        if ($refunds !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->refunds = $refunds;
        }
        if ($shipping_cost !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->shipping_cost = $shipping_cost;
        }
        if ($starting_after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->starting_after = $starting_after;
        }
        $this->validateLevel('request');
    }
}
