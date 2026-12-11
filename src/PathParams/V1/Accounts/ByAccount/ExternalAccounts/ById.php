<?php

declare(strict_types=1);

namespace StripeSDK\PathParams\V1\Accounts\ByAccount\ExternalAccounts;

final class ById extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'account',
        'id',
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
    public string $id;

    public function __construct(string $account, string $id)
    {
        $this->account = $account;
        $this->id = $id;
        $this->validateLevel('request');
    }
}
