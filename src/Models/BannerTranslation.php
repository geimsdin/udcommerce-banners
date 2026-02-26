<?php

namespace Unusualdope\BannerManager\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BannerTranslation extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'banner_translations';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'banner_id',
        'locale',
        'title',
        'description',
        'image',
        'link_url',
        'button_text',
        'alt_text',
        'additional_data',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'additional_data' => 'array',
    ];

    /**
     * Get the banner that owns the translation.
     */
    public function banner(): BelongsTo
    {
        return $this->belongsTo(Banner::class, 'banner_id');
    }
}
