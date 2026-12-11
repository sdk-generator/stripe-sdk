<?php

declare(strict_types=1);

namespace StripeSDK\PathParams\V1\Accounts\ByAccount\Persons;

final class ByPerson extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'account',
        'person',
    ];

    protected const array VALIDATION = [
        'account' => [
            'maxLength' => 5000,
        ],
        'person' => [
            'maxLength' => 5000,
        ],
    ];

    public string $account {
        set {
            $this->assigning('account', $value);
            $this->account = $value;
        }
    }
    public string $person {
        set {
            $this->assigning('person', $value);
            $this->person = $value;
        }
    }

    public function __construct(string $account, string $person)
    {
        $this->account = $account;
        $this->person = $person;
        $this->validateLevel('request');
    }
}
