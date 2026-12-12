<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug', 'title', 'tagline', 'description', 'genre', 'platform',
        'developer', 'publisher', 'release_date', 'price', 'discount_percent',
        'rating', 'accent', 'accent2', 'featured',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
            'price' => 'integer',
            'discount_percent' => 'integer',
            'rating' => 'float',
            'featured' => 'boolean',
        ];
    }

    public function effectivePrice(): int
    {
        $d = (int) $this->discount_percent;
        return $d > 0 ? (int) round($this->price * (100 - $d) / 100) : (int) $this->price;
    }

    public function platforms(): array
    {
        return array_filter(array_map('trim', explode(',', (string) $this->platform)));
    }

    public function coverStyle(): string
    {
        [$r1, $g1, $b1] = $this->hexToRgb($this->accent ?: '#d4ff3f');
        [$r2, $g2, $b2] = $this->hexToRgb($this->accent2 ?: '#0b0d10');
        $angle = ((int) $this->id * 37) % 360;
        return sprintf('--c1:rgb(%d,%d,%d);--c2:rgb(%d,%d,%d);--angle:%ddeg;', $r1, $g1, $b1, $r2, $g2, $b2, $angle);
    }

    private function hexToRgb(string $hex): array
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function scopeDiscounted($query)
    {
        return $query->where('discount_percent', '>', 0);
    }
}
