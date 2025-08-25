<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    // Relationship created code start
    public function role()
    {
        return $this->belongsTo(Role::class);
    }
    // Relationship created code end

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'phone',
        'address',
        'profile',
        'status',
        'is_delete'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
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

    public static function getRecords($search = null, $itemsPerPage = 10, $sortOrder = 'asc')
    {
        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'asc'; // Fallback to 'asc' if invalid
        }
    
        $query = self::where('is_delete', 0);
    
        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }
    
        // Apply sorting
        $query->orderBy('name', $sortOrder);
        
        return $query->paginate($itemsPerPage);
    }
}
