<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $table = 'human';

    protected $primaryKey = 'nim';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'nim',
        'description',
        'photo',
    ];

    public function getNameAttribute(): ?string
    {
        return $this->attributes['nama'] ?? null;
    }

    public function setNameAttribute(string $value): void
    {
        $this->attributes['nama'] = $value;
    }

    public function getDescriptionAttribute(): ?string
    {
        return $this->attributes['deskripsi'] ?? null;
    }

    public function setDescriptionAttribute(string $value): void
    {
        $this->attributes['deskripsi'] = $value;
    }

    public function getPhotoAttribute(): ?string
    {
        return $this->attributes['URL_foto'] ?? null;
    }

    public function setPhotoAttribute(?string $value): void
    {
        $this->attributes['URL_foto'] = $value ?? '';
    }
}
