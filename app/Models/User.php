<?php

namespace App\Models;

use App\Models\Base\User as BaseUser;
//use Laravel\Sanctum\HasApiTokens;

class User extends BaseUser
{
	//use HasApiTokens;

	protected $hidden = [
		'password',
		'remember_token'
	];

	protected $fillable = [ 
		'name',
		'email',
		//'email_verified_at',
		'password',
		//'remember_token',
		'dob',
		'phone',
		'role',
		'language',
		'last_seen_at',
		'is_activate'
	];
}

        // 'name',
        // 'email',
        // 'password',
        // 'dob',
        // 'phone',
        // 'role',
        // 'language',
        // 'last_seen_at',
        // 'is_active'