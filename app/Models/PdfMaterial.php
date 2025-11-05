<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PdfMaterial extends Model
{
    use HasUuids;

    protected $fillable = ['offering_id', 'title', 'file_url', 'uploaded_by'];

    protected $dates = ['uploaded_at'];

    public function courseOffering(): BelongsTo
    {
        return $this->belongsTo(CourseOffering::class, 'offering_id');
    }
}
