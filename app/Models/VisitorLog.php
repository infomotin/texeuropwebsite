<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitorLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'ip', 'country', 'city', 'user_agent', 'url', 'referer',
        'method', 'device_type', 'browser', 'os', 'visited_at',
    ];

    protected $casts = [
        'visited_at' => 'datetime',
    ];

    public function scopeRecent($query, int $limit = 100)
    {
        return $query->latest('visited_at')->limit($limit);
    }

    public static function getStats(): array
    {
        $total = static::count();
        $today = static::whereDate('visited_at', today())->count();
        $uniqueIps = static::distinct('ip')->count('ip');
        $uniqueToday = static::whereDate('visited_at', today())->distinct('ip')->count('ip');

        return compact('total', 'today', 'uniqueIps', 'uniqueToday');
    }
}
