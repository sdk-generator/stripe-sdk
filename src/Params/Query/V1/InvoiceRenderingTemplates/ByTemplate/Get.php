<?php

declare(strict_types=1);

namespace StripeSDK\Params\Query\V1\InvoiceRenderingTemplates\ByTemplate;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'expand' => 'expand',
            'version' => 'version',
        ],
    ];

    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    public ?\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    public ?int $version;

    public function __construct(\StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection|null|\SDKGenerator\Runtime\Omitted $expand = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $version = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($expand !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->expand = $expand;
        }
        if ($version !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->version = $version;
        }
        $this->validateLevel('request');
    }
}
