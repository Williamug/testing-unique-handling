<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
  /** @use HasFactory<\Database\Factories\UserFactory> */
  use HasFactory, Notifiable;
  use SoftDeletes;


  protected $fillable = ['tenant_id', 'name', 'email'];

  public function tenant()
  {
    return $this->belongsTo(Tenant::class);
  }

  public function scopeForTenant($query, $tenantId)
  {
    return $query->where('tenant_id', $tenantId);
  }
}
