<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Attachment extends Model
{
    /** @use HasFactory<\Database\Factories\AttachmentFactory> */
    use HasFactory;

    protected $fillable = ['paper_id', 'file_path', 'original_name', 'uploaded_at'];

    // Relationships
    public function paper()
    {
        return $this->belongsTo(Paper::class);
    }

    // --- Accessors ---

    public function getExtensionAttribute()
    {
        return strtolower(pathinfo($this->file_path, PATHINFO_EXTENSION));
    }

    public function getIsImageAttribute()
    {
        return in_array($this->extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
    }

    public function getUrlAttribute()
    {
        return Storage::url($this->file_path);
    }

    public function getSizeInKbAttribute()
    {
        return $this->file_size ? number_format($this->file_size / 1024, 1) : null;
    }

}
