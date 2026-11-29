<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'username_hash',
        'email',
        'email_hash',
        'password',
        'fief',
        'rank',
        'avatar_url',
        'bio',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'email_hash',
        'username_hash',
    ];

    protected $appends = ['rank_label'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'email' => 'encrypted',
            'username' => 'encrypted',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (User $user) {
            if ($user->isDirty('email') && filled($user->email)) {
                $user->email_hash = self::blindIndex($user->email);
            }
            if ($user->isDirty('username') && filled($user->username)) {
                $user->username_hash = self::blindIndex($user->username);
            }
        });
    }

    /**
     * Gera um índice cego determinístico (HMAC-SHA256) para busca sem expor texto plano no banco.
     */
    public static function blindIndex(string $value): string
    {
        $normalized = mb_strtolower(trim($value));

        return hash_hmac('sha256', $normalized, (string) config('app.key'));
    }

    public static function findByLogin(string $identifier): ?self
    {
        $hash = self::blindIndex($identifier);

        return self::where('email_hash', $hash)
            ->orWhere('username_hash', $hash)
            ->first();
    }

    public function getRankLabelAttribute(): string
    {
        return match ($this->rank) {
            'gold' => 'Folha de Ouro (Mestre)',
            'silver' => 'Folha de Prata (Arqueiro Titular)',
            default => 'Folha de Bronze (Aprendiz)',
        };
    }

    public function topics(): HasMany
    {
        return $this->hasMany(ForumTopic::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(ForumReply::class);
    }

    public function bookProgress(): HasMany
    {
        return $this->hasMany(UserBookProgress::class);
    }
}
