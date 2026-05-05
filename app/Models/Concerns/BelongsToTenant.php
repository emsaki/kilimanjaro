<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            $companyId = static::currentTenantId();

            if ($companyId) {
                $builder->where($builder->getModel()->getTable() . '.company_id', $companyId);
            }
        });

        static::creating(function (Model $model) {
            $companyId = static::currentTenantId();

            if ($companyId && empty($model->company_id)) {
                $model->company_id = $companyId;
            }
        });
    }

    public function scopeForCompany(Builder $query, int $companyId): Builder
    {
        return $query->withoutGlobalScope('tenant')->where($query->getModel()->getTable() . '.company_id', $companyId);
    }

    public function scopeWithoutTenant(Builder $query): Builder
    {
        return $query->withoutGlobalScope('tenant');
    }

    protected static function currentTenantId(): ?int
    {
        $user = Auth::user();

        return $user?->company_id ? (int) $user->company_id : null;
    }
}
