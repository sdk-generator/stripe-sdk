<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\Identity\VerificationReports;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array SERIALIZATION = [
        'created' => 'nested',
        'expand' => 'nested',
    ];

    protected const array VALIDATION = [
        'client_reference_id' => [
            'maxLength' => 5000,
        ],
        'ending_before' => [
            'maxLength' => 5000,
        ],
        'starting_after' => [
            'maxLength' => 5000,
        ],
        'verification_session' => [
            'maxLength' => 5000,
        ],
    ];

    public ?string $client_reference_id {
        set {
            $this->assigning('client_reference_id', $value);
            $this->client_reference_id = $value;
        }
    }
    public ?\StripeSDK\DTOs\V1\Identity\VerificationReports\Get\Query\QueryCreatedDTO $created;
    public ?string $ending_before {
        set {
            $this->assigning('ending_before', $value);
            $this->ending_before = $value;
        }
    }
    public ?\StripeSDK\Collections\StringMaxLength5000Array $expand;
    public ?int $limit;
    public ?string $starting_after {
        set {
            $this->assigning('starting_after', $value);
            $this->starting_after = $value;
        }
    }
    public ?\StripeSDK\Enums\Type\VerificationReportsEnum $type;
    public ?string $verification_session {
        set {
            $this->assigning('verification_session', $value);
            $this->verification_session = $value;
        }
    }

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $client_reference_id = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\DTOs\V1\Identity\VerificationReports\Get\Query\QueryCreatedDTO|null|\SDKGenerator\Runtime\Omitted $created = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $ending_before = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Collections\StringMaxLength5000Array|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $starting_after = \SDKGenerator\Runtime\Omitted::Value, \StripeSDK\Enums\Type\VerificationReportsEnum|null|\SDKGenerator\Runtime\Omitted $type = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $verification_session = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($client_reference_id !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->client_reference_id = $client_reference_id;
        }
        if ($created !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created = $created;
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
        if ($type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->type = $type;
        }
        if ($verification_session !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->verification_session = $verification_session;
        }
        $this->validateLevel('request');
    }
}
