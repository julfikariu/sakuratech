<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $table = 'contacts';
    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
    ];


	public function scopeFiltered($query, array $filters)
	{
		if ($filters['q'] ?? false) {
			$query->where(function ($query) use ($filters) {
				$search = '%' . $filters['q'] . '%';
				$query->where('name', 'like', $search)
					->orWhere('email', 'like', $search)
					->orWhere('subject', 'like', $search)
					->orWhere('message', 'like', $search);
			});
		}
	}
}
