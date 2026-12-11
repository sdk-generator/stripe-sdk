<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The secret scope type.
 *
 * Used by:
 * - secret_service_resource_scope.Type
 * - V1.Apps.Secrets.Get.Query.Scope.Type
 * - V1.Apps.Secrets.Post.Scope.Type
 * - V1.Apps.Secrets.Delete.Post.Scope.Type
 * - V1.Apps.Secrets.Find.Get.Query.Scope.Type
 */
enum ResourceScopeEnum: string
{
    case Account = 'account';
    case User = 'user';
}
