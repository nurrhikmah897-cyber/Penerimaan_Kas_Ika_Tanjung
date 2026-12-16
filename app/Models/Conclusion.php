<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode_kesimpulan', 'nama_kesimpulan', 'keterangan'])]
class Conclusion extends Model
{
    public function rules(): HasMany
    {
        return $this->hasMany(Rule::class, 'kesimpulan_kode', 'kode_kesimpulan');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'kesimpulan_kode', 'kode_kesimpulan');
    }
}
