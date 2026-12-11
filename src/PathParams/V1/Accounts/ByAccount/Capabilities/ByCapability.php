<?php

declare(strict_types=1);

namespace StripeSDK\PathParams\V1\Accounts\ByAccount\Capabilities;

final class ByCapability extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'account',
        'capability',
    ];

    protected const array VALIDATION = [
        'account' => [
            'maxLength' => 5000,
        ],
    ];

    public string $account {
        set {
            $this->assigning('account', $value);
            $this->account = $value;
        }
    }
    public string $capability;

    public function __construct(string $account, string $capability)
    {
        $this->account = $account;
        $this->capability = $capability;
        $this->validateLevel('request');
    }
}
