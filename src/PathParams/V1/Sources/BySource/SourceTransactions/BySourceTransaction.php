<?php

declare(strict_types=1);

namespace StripeSDK\PathParams\V1\Sources\BySource\SourceTransactions;

final class BySourceTransaction extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'source',
        'source_transaction',
    ];

    protected const array VALIDATION = [
        'source' => [
            'maxLength' => 5000,
        ],
        'source_transaction' => [
            'maxLength' => 5000,
        ],
    ];

    public string $source {
        set {
            $this->assigning('source', $value);
            $this->source = $value;
        }
    }
    public string $source_transaction {
        set {
            $this->assigning('source_transaction', $value);
            $this->source_transaction = $value;
        }
    }

    public function __construct(string $source, string $source_transaction)
    {
        $this->source = $source;
        $this->source_transaction = $source_transaction;
        $this->validateLevel('request');
    }
}
