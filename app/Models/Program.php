<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Donasi;


class Program extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';

    protected $fillable = [
        'kategori',
        'judul',
        'slug',
        'min_donasi',
        'custom_nominal',
        'target_dana',
        'target_waktu',
        'open_goals',
        'foto',
        'deskripsi',
    ];

    protected $casts = [
        'custom_nominal' => 'array',
        'open_goals' => 'boolean',
        'target_dana' => 'integer',
        'min_donasi' => 'integer',
        'target_waktu' => 'date',
    ];

    // full url accessor
    public function getFotoUrlAttribute()
    {
        return $this->foto ? asset('storage/' . $this->foto) : asset('assets/img/doa.jpeg');
    }

    // Relasi: 1 program punya banyak donasi
    public function donasis()
    {
        return $this->hasMany(Donasi::class);
    }
    protected static function booted()
    {
        static::creating(function ($program) {
            $program->slug = self::generateSlug($program->judul);
        });

        static::updating(function ($program) {
            if ($program->isDirty('judul')) {
                $program->slug = self::generateSlug($program->judul);
            }
        });
    }

    public static function generateSlug($judul)
    {
        $base = Str::slug($judul);
        $count = Program::where('slug', 'LIKE', "$base%")->count();

        return $count ? "{$base}-{$count}" : $base;
    }

    public function donasiOffline()
    {
        return $this->hasMany(Donasi::class);
    }

        // relasi ke donasi ONLINE
        public function donasi()
        {
            return $this->hasMany(Donasi::class, 'program_id');
        }
    
}
