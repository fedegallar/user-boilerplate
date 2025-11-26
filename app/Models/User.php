<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

/**
 * @OA\Schema(
 *  schema="User",
 *  title="User",
 *  description="User model",
 *  @OA\Property(
 *     property="id",
 *    type="integer",
 *    example=1
 *  ),
 *  @OA\Property(
 *    property="name",
 *    type="string",
 *    example="John Doe"
 *  ),
 *  @OA\Property(
 *   property="password",
 *   type="string",
 *   example="PassWord12345"
 *  ),
 *  @OA\Property(
 *   property="created_at",
 *   type="string",
 *   format="date-time",
 *   example="2024-01-01T00:00:00Z"
 *  ),
 *  @OA\Property(
 *      property="updated_at",
 *      type="string",
 *      format="date-time",
 *      example="2024-01-01T00:00:00Z"
 *  )
 * )
 */
class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}
