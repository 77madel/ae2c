<?php

namespace Modules\LMS\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class CourseVisibilityScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (app()->runningInConsole()) {
            return;
        }

        $user = Auth::user();

        if (! $user) {
            $builder->whereNull($builder->qualifyColumn('organization_id'));
            return;
        }

        if (function_exists('isAdmin') && isAdmin()) {
            return;
        }

        $column = $builder->qualifyColumn('organization_id');

        $builder->where(function (Builder $query) use ($user, $column) {
            $query->whereNull($column);

            $organizationId = method_exists($user, 'getAttribute') ? $user->getAttribute('organization_id') : null;
            $organizationEntityId = $user->userable_type === \Modules\LMS\Models\Auth\Organization::class
                ? $user->userable_id
                : null;

            if (function_exists('isOrganization') && isOrganization()) {
                $query->orWhere($column, $organizationEntityId ?? $organizationId ?? $user->id);
            } elseif (! empty($organizationEntityId)) {
                $query->orWhere($column, $organizationEntityId);
            } elseif (! empty($organizationId)) {
                $query->orWhere($column, $organizationId);
            }
        });
    }
}

