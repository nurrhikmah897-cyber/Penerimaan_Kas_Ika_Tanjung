<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode_fakta', 'nama_fakta', 'keterangan'])]
class Fact extends Model
{
    public function ruleConditions(): HasMany
    {
        return $this->hasMany(RuleCondition::class, 'kode_fakta', 'kode_fakta');
    }
}
