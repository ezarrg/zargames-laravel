<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LibraryItem extends Model
{
    use HasFactory;

    protected $table = 'library';

    public $timestamps = false;

    protected $fillable = ['user_id', 'game_id', 'license_key', 'acquired_at'];

    protected function casts(): array
    {
        return ['acquired_at' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function game()
    {
        return $this->belongsTo(Game::class);
    }
}
