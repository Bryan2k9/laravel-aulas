<?php



namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Photo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_img'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getProfileImgAttribute($value)
    {
        return $value ? asset('storage/' . $value) : asset('assets/images/user_default_icon.jpg');
    }

    public function hasLiked(Photo $photo): bool
    {
        return $this->likes()->where('photo_id', $photo->id)->exists();
    }

    public function like(Photo $photo): bool
    {
        if (!$this->hasLiked($photo)) {
            $this->likes()->create(['photo_id' => $photo->id]);
            return true;
        }

        $this->likes()->where('photo_id', $photo->id)->delete();
        return false;   
    }

    public function photos()
    {
        return $this->hasMany(Photo::class);
    }

    public function isPhotographer(): bool
    {
        return $this->role === 'photographer';
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }
}
