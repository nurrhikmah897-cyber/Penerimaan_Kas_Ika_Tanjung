<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['rule_id', 'kode_fakta'])]
class RuleCondition extends Model
{
    public function rule(): BelongsTo
    {
        return $this->belongsTo(Rule::class);
    }

    public function fact(): BelongsTo
    {
        return $this->belongsTo(Fact::class, 'kode_fakta', 'kode_fakta');
    }
}
