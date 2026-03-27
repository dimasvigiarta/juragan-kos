<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class TenantScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     *
     * Note: we avoid type-hinting $model here to prevent static-analyzer generic errors.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $builder
     * @param  mixed  $model
     * @return void
     */
    public function apply(Builder $builder, $model)
    {
        // Jika tidak ada user yang login (migrasi/seeder/console), jangan menambahkan where
        if (! Auth::check()) {
            return;
        }

        // Sertakan nama tabel agar aman saat melakukan join
        $builder->where($model->getTable() . '.user_id', Auth::id());
    }
}
