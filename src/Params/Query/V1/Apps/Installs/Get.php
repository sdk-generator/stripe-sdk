<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\Apps\Installs;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'account' => 'account',
            'app' => 'app',
            'approval_required' => 'approval_required',
            'channel' => 'channel',
            'created' => 'created',
            'created_by' => 'created_by',
            'ending_before' => 'ending_before',
            'expand' => 'expand',
            'limit' => 'limit',
            'starting_after' => 'starting_after',
            'status' => 'status',
        ],
    ];

    protected const array SERIALIZATION = [
        'created' => 'nested',
        'expand' => 'nested',
    ];

    protected const array VALIDATION = [
        'account' => [
            'maxLength' => 5000,
        ],
        'app' => [
            'maxLength' => 5000,
        ],
        'created_by' => [
            'maxLength' => 5000,
        ],
        'ending_before' => [
            'maxLength' => 5000,
        ],
        'starting_after' => [
            'maxLength' => 5000,
        ],
        'status' => [
            'maxLength' => 5000,
        ],
    ];

    public ?string $account {
        set {
            $this->assigning('account', $value);
            $this->account = $value;
        }
    }
    public ?string $app {
        set {
            $this->assigning('app', $value);
            $this->app = $value;
        }
    }
    public ?bool $approval_required;
    public ?\StripeSDK\Enums\V1\Apps\Installs\Get\Query\QueryChannelEnum $channel;
    public ?\StripeSDK\DTOs\V1\Apps\Installs\Get\Query\QueryCreatedDTO $created;
    public ?string $created_by {
        set {
            $this->assigning('created_by', $value);
            $this->created_by = $value;
        }
    }
    public ?string $ending_before {
        set {
            $this->assigning('ending_before', $value);
            $this->ending_before = $value;
        }
    }
    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    public ?int $limit;
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }
    public ?\StripeSDK\Enums\V1\Apps\Installs\Get\Query\QueryStatusEnum $status {
        set {
            $this->assigning('status', $value);
            $this->status = $value;
        }
    }

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $account = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $app = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $approval_required = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Enums\V1\Apps\Installs\Get\Query\QueryChannelEnum|null|\SDKGenerator\Runtime\Omitted $channel = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\Apps\Installs\Get\Query\QueryCreatedDTO|null|\SDKGenerator\Runtime\Omitted $created = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $created_by = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ending_before = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $starting_after = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Enums\V1\Apps\Installs\Get\Query\QueryStatusEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($account !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->account = $account;
        }
        if ($app !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->app = $app;
        }
        if ($approval_required !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->approval_required = $approval_required;
        }
        if ($channel !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->channel = $channel;
        }
        if ($created !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created = $created;
        }
        if ($created_by !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created_by = $created_by;
        }
        if ($ending_before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ending_before = $ending_before;
        }
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($starting_after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->starting_after = $starting_after;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
