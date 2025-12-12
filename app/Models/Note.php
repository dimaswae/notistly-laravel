<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    use SoftDeletes;
    protected $fillable = ['title', 'content', 'tags', 'color', 'pinned'];
    protected $casts = ['tags' => 'array', 'pinned' => 'boolean'];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}