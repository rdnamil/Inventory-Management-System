<?php

namespace App\Models;

use App\Services\ItemImageService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['item'])]
class Item extends Model
{
    /** @use HasFactory<\Database\Factories\ItemFactory> */
    use HasFactory, SoftDeletes;

    /**
     * Remove the picture files when the record is really removed from the
     * database: always if the model does not use soft deletes, and on
     * forceDelete() if it does. A soft delete keeps the files.
     */
    protected static function booted(): void
    {
        static::deleted(function (Item $item) {
            $usesSoftDeletes = in_array(SoftDeletes::class, class_uses_recursive($item));

            if (! $usesSoftDeletes || $item->isForceDeleting()) {
                $item->deleteImages();
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function thumbnailPath(): ?string
    {
        return $this->picture
            ? ItemImageService::variantPath($this->picture, ItemImageService::THUMB_PREFIX)
            : null;
    }

    public function largePath(): ?string
    {
        return $this->picture
            ? ItemImageService::variantPath($this->picture, ItemImageService::LARGE_PREFIX)
            : null;
    }

    public function deleteImages(): void
    {
        app(ItemImageService::class)->delete($this->picture);
    }
}
