<?php

namespace App\Rules;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Contracts\Validation\Rule;

/**
 * An email address no account of either type holds yet.
 *
 * The two account tables are separate, so `unique:users` alone would let a
 * homeowner register an address an officer already signs in with, and the
 * unified login would then have to guess which account was meant.
 */
class EmailAvailable implements Rule
{
    /** @var string */
    private $message = '';

    /** @var string|null The account class whose address is being edited */
    private $ignoreModel;

    /** @var int|null The account being edited */
    private $ignoreId;

    /**
     * @param  string|null  $ignoreModel  Admin::class or User::class while editing
     * @param  int|null     $ignoreId     The account being edited
     */
    public function __construct(?string $ignoreModel = null, ?int $ignoreId = null)
    {
        $this->ignoreModel = $ignoreModel;
        $this->ignoreId = $ignoreId;
    }

    /**
     * Determine if the email address is free on both account tables.
     *
     * @param  string  $attribute
     * @param  mixed   $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $email = strtolower(trim((string) $value));

        if ($email === '') {
            return false;
        }

        if ($this->taken(User::class, $email) || $this->taken(Admin::class, $email)) {
            $this->message = 'That email address is already registered to another account.';

            return false;
        }

        return true;
    }

    /**
     * Whether the account table already holds the address, apart from the
     * account being edited.
     */
    private function taken(string $model, string $email): bool
    {
        return $model::query()
            ->whereRaw('LOWER(email) = ?', [$email])
            ->when($this->ignoreModel === $model && $this->ignoreId !== null, function ($query) {
                $query->where('id', '!=', $this->ignoreId);
            })
            ->exists();
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return $this->message ?: 'That email address is already registered.';
    }
}
