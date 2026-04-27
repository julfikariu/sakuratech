<?php

namespace App\Models;

use App\Traits\HasAttachments;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
	use HasAttachments;

	protected $fillable = [
		'user_id',
		'company_name',
		'phone',
		'address',
		'website',
		'status',
	];

	/**
	 * Get the projects for the client.
	 *
	 * @return HasMany
	 */
	public function projects()
	{
		return $this->hasMany(Project::class);
	}

	/**
	 * Get the user that owns the client.
	 *
	 * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
	 */
	public function user()
	{
		return $this->belongsTo(User::class);
	}

	/**
	 * Get the invoices for the client.
	 *
	 * @return HasMany
	 */
	public function invoices()
	{
		return $this->hasMany(Invoice::class);
	}

	/**
	 * Get the payments for the client.
	 *
	 * @return HasMany
	 */
	public function payments()
	{
		return $this->hasMany(Payment::class);
	}

	/**
	 * Get all of the client's notes.
	 */
	public function notes(): \Illuminate\Database\Eloquent\Relations\MorphMany
	{
		return $this->morphMany(Note::class, 'noteable');
	}

	/**
	 * Get all of the client's tickets.
	 */
	public function tickets()
	{
		return $this->hasMany(Ticket::class, 'client_id');
	}

	public function scopeFiltered($query, array $filters)
	{
		if ($filters['q'] ?? false) {
			$query->where(function ($query) use ($filters) {
				$search = '%' . $filters['q'] . '%';
				$query->where('company_name', 'like', $search)
					->orWhere('phone', 'like', $search)
					->orWhere('address', 'like', $search)
					->orWhere('website', 'like', $search);
			});
		}
	}
}
