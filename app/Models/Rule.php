<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode_rule', 'kondisi', 'kesimpulan_kode', 'aktif'])]
class Rule extends Model
{
    protected function casts(): array
    {
        return [
            'aktif' => 'boolean',
        ];
    }

    public function conclusion(): BelongsTo
    {
        return $this->belongsTo(Conclusion::class, 'kesimpulan_kode', 'kode_kesimpulan');
    }

    public function conditions(): HasMany
    {
        return $this->hasMany(RuleCondition::class);
    }
}
