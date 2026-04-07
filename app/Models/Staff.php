<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Staff extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'position',
        'role_id',
        'salary',
        'hire_date',
        'photo',
        'status',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'hire_date' => 'date',
        'salary' => 'decimal:2',
        'password' => 'hashed',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function hasRole($roleName)
    {
        return $this->role->name === $roleName;
    }

    public function hasAnyRole($roles)
    {
        return in_array($this->role->name, (array) $roles);
    }

    public function hasPermission($permission)
    {
        if (!$this->role) {
            return false;
        }

        $permissions = json_decode($this->role->permissions, true);
        return in_array('all', $permissions) || in_array($permission, $permissions);
    }
}
