<?php

namespace App\Models\Auth;

use Akaunting\Sortable\Traits\Sortable;
use App\Notifications\Auth\EmailChanged;
use App\Notifications\Auth\Reset;
use App\Traits\HasApiTokens;
use App\Traits\Media;
use App\Traits\Owners;
use App\Traits\Sources;
use App\Traits\Tenants;
use App\Traits\Users;
use App\Utilities\Date;
use Illuminate\Auth\SessionGuard;
use Illuminate\Contracts\Translation\HasLocalePreference;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Laratrust\Traits\LaratrustUserTrait;
use Lorisleiva\LaravelSearchString\Concerns\SearchString;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

class User extends Authenticatable implements HasLocalePreference
{
    use HasApiTokens, HasFactory, HasRelationships, LaratrustUserTrait, Media, Notifiable, Owners, SearchString, SoftDeletes, Sortable, Sources, Tenants, Users;

    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name', 'email', 'password', 'locale', 'enabled', 'landing_page', 'created_from', 'created_by'];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'enabled'               => 'boolean',
        'default_company_id'    => 'integer',
        'last_logged_in_at'     => 'datetime',
        'created_at'            => 'datetime',
        'updated_at'            => 'datetime',
        'deleted_at'            => 'datetime',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = ['password', 'remember_token'];

    /**
     * Sortable columns.
     *
     * @var array
     */
    public $sortable = ['name', 'email', 'enabled'];

    public static function boot()
    {
        parent::boot();

        static::retrieved(function ($model) {
            $model->setCompanyIds();
        });

        static::saving(function ($model) {
            $model->unsetCompanyIds();
        });

        static::updated(function ($model) {
            if ($model->wasChanged('password')) {
                $model->passwordChanged();
            }

            if ($model->wasChanged('email')) {
                $model->emailChanged((string) $model->getOriginal('email'));
            }
        });
    }

    /**
     * The email and password are the user's in every company they are in, so another user
     * changes them only when they are in all those companies too.
     *
     * @param \App\Models\Auth\User $target
     */
    public function canChangeIdentityOf($target): bool
    {
        if ($target->id === $this->id) {
            return true;
        }

        $mine = $this->withoutEvents(fn () => $this->companies()->pluck('companies.id'));
        $theirs = $target->withoutEvents(fn () => $target->companies()->pluck('companies.id'));

        return $theirs->diff($mine)->isEmpty();
    }

    /**
     * The password is changed only by the user themself, as the edit form offers it to them only.
     *
     * @param \App\Models\Auth\User $target
     */
    public function canChangePasswordOf($target): bool
    {
        return $target->id === $this->id;
    }

    /**
     * A new password ends what the old one opened: the reset links sent before and,
     * through the session.auth middleware, the sessions on other devices. The user
     * changing their own password stays logged in on the device they changed it on.
     */
    public function passwordChanged(): void
    {
        Password::broker()->deleteToken($this);

        $guard = auth()->guard();

        if (! ($guard instanceof SessionGuard) || ! $guard->check() || ($guard->id() !== $this->id) || ! request()->hasSession()) {
            return;
        }

        // The logged in user may be another copy of this one, still with the old password,
        // which session.auth would write back to the session at the end of the request
        $guard->setUser($this);

        request()->session()->put('password_hash_' . auth()->getDefaultDriver(), $this->getAuthPassword());

        // The remember cookie of this device carries the password too, so it is renewed
        $jar = $guard->getCookieJar();

        if (request()->cookies->has($guard->getRecallerName())) {
            $jar->queue($jar->forever(
                $guard->getRecallerName(),
                $this->getAuthIdentifier() . '|' . $this->getRememberToken() . '|' . $this->getAuthPassword()
            ));
        }
    }

    /**
     * The reset link and the codes to sign in are sent to the email, so the last address is told
     * that it is changed. A mail that cannot be sent does not stop the change.
     *
     * @param string $old_email
     */
    public function emailChanged(string $old_email): void
    {
        if (empty($old_email) || (mb_strtolower($old_email) === mb_strtolower((string) $this->email))) {
            return;
        }

        // The address of an invitation is corrected before anyone has used it
        if (empty($this->last_logged_in_at) && $this->hasPendingInvitation()) {
            return;
        }

        $notification = (new EmailChanged)->locale($this->locale);

        DB::afterCommit(function () use ($old_email, $notification) {
            try {
                Notification::route('mail', $old_email)->notify($notification);
            } catch (\Throwable $e) {
                report($e);
            }
        });
    }

    /**
     * The user who added this one, as the owner of the other models.
     */
    public function owner()
    {
        return $this->belongsTo(user_model_class(), 'created_by', 'id')->withDefault(['name' => trans('general.na')]);
    }

    public function companies()
    {
        return $this->belongsToMany('App\Models\Common\Company', 'App\Models\Auth\UserCompany');
    }

    public function contact()
    {
        return $this->hasOne('App\Models\Common\Contact', 'user_id', 'id');
    }

    public function dashboards()
    {
        return $this->belongsToMany('App\Models\Common\Dashboard', 'App\Models\Auth\UserDashboard');
    }

    public function invitation()
    {
        return $this->hasOne('App\Models\Auth\UserInvitation', 'user_id', 'id');
    }

    public function roles()
    {
        return $this->belongsToMany(role_model_class(), 'App\Models\Auth\UserRole');
    }

    /**
     * Always capitalize the name when we retrieve it
     */
    public function getNameAttribute($value)
    {
        if (empty($value)) {
            return trans('general.na');
        }

        return ucfirst($value);
    }

    /**
     * Always return a valid picture when we retrieve it
     */
    public function getPictureAttribute($value)
    {
        // Check if we should use gravatar
        if (setting('default.use_gravatar', '0') == '1') {
            try {
                // Check for gravatar
                $url = 'https://www.gravatar.com/avatar/' . md5(strtolower($this->getAttribute('email'))) . '?size=90&d=404';

                $client = new \GuzzleHttp\Client(['verify' => \Composer\CaBundle\CaBundle::getSystemCaRootBundlePath()]);

                $client->request('GET', $url)->getBody()->getContents();

                $value = $url;
            } catch (\GuzzleHttp\Exception\RequestException $e) {
                // 404 Not Found
            }
        }

        if (!empty($value)) {
            return $value;
        } elseif (! $this->hasMedia('picture')) {
            return false;
        }

        return $this->getMedia('picture')->last();
    }

    /**
     * Always return a valid picture when we retrieve it
     */
    public function getLastLoggedAttribute($value)
    {
        // Date::setLocale('tr');

        if (!empty($value)) {
            return Date::parse($value)->diffForHumans();
        } else {
            return trans('auth.never');
        }
    }

    /**
     * Always capitalize the name when we save it to the database
     */
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = ucfirst($value);
    }

    /**
     * Always hash the password when we save it to the database
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }

    /**
     * Send reset link to user via email
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new Reset($token, $this->email));
    }

    /**
     * Scope to get all rows filtered, sorted and paginated.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param $sort
     *
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCollect($query, $sort = 'name')
    {
        $request = request();
        $search = $request->get('search');

        /**
         * Modules that use the sort parameter in CRUD operations cause an error,
         * so this sort parameter set back to old value after the query is executed.
         *
         * for Custom Fields module
         */
        $request_sort = $request->get('sort');

        $query->usingSearchString($search)->sortable($sort);

        $request->merge(['sort' => $request_sort]);
        // This line disabled because broken sortable issue.
        //$request->offsetUnset('direction');
        return $query->paginate(list_limit());
    }

    /**
     * Scope to only include active users.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeEnabled($query)
    {
        return $query->where('enabled', 1);
    }

    /**
     * Scope to only customers.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeIsCustomer($query)
    {
        return $query->wherePermissionIs('read-client-portal');
    }

    /**
     * Scope to only users.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeIsNotCustomer($query)
    {
        return $query->wherePermissionIs('read-admin-panel');
    }

    /**
     * Scope to only employees.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeIsEmployee($query)
    {
        return $query->whereHasRole('employee');
    }

    /**
     * Scope to only users.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeIsNotEmployee($query)
    {
        return $query->wherePermissionIs('read-admin-panel');
    }

    public function scopeEmail($query, $email)
    {
        return $query->where('email', '=', $email);
    }

    /**
     * Scope to the users the logged in user can manage, themselves and the users
     * sharing a company with them. Users are not company scoped and the permissions
     * to manage them are not either, so without this they reach every company.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeManageable($query)
    {
        $user = user();

        if (empty($user)) {
            return app()->runningInConsole() ? $query : $query->whereRaw('1 = 0');
        }

        $company_ids = $user->withoutEvents(function () use ($user) {
            return $user->companies()->pluck('companies.id')->toArray();
        });

        return $query->where(function ($query) use ($user, $company_ids) {
            $query->whereKey($user->id)
                ->orWhereHas('companies', function ($query) use ($company_ids) {
                    $query->whereIn('companies.id', $company_ids);
                });
        });
    }

    /**
     * Attach company_ids attribute to model.
     *
     * @return void
     */
    public function setCompanyIds()
    {
        $company_ids = $this->withoutEvents(function () {
            return $this->companies->pluck('id')->toArray();
        });

        $this->setAttribute('company_ids', $company_ids);
    }

    /**
     * Detach company_ids attribute from model.
     *
     * @return void
     */
    public function unsetCompanyIds()
    {
        $this->offsetUnset('company_ids');
    }

    /**
     * Determine if user is a customer.
     *
     * @return bool
     */
    public function isCustomer()
    {
        return (bool) $this->can('read-client-portal');
    }

    /**
     * Determine if user is not a customer.
     *
     * @return bool
     */
    public function isNotCustomer()
    {
        return (bool) $this->can('read-admin-panel');
    }

    /**
     * Determine if user is a employee.
     *
     * @return bool
     */
    public function isEmployee()
    {
        return (bool) $this->hasRole('employee');
    }

    /**
     * Determine if user is not a employee.
     *
     * @return bool
     */
    public function isNotEmployee()
    {
        return (bool) ! $this->hasRole('employee');
    }

    public function scopeSource($query, $source)
    {
        return $query->where($this->qualifyColumn('created_from'), $source);
    }

    public function scopeIsOwner($query)
    {
        return $query->where($this->qualifyColumn('created_by'), user_id());
    }

    public function scopeIsNotOwner($query)
    {
        return $query->where($this->qualifyColumn('created_by'), '<>', user_id());
    }

    public function ownerKey($owner)
    {
        if ($this->isNotOwnable()) {
            return 0;
        }

        return $this->created_by;
    }

    /**
     * Get the user's preferred locale.
     *
     * @return string
     */
    public function preferredLocale()
    {
        return $this->locale;
    }

    /**
     * Get the line actions.
     *
     * @return array
     */
    public function getLineActionsAttribute()
    {
        $actions = [];

        $actions[] = [
            'title' => trans('general.show'),
            'icon' => 'visibility',
            'url' => route('users.show', $this->id),
            'permission' => 'read-auth-users',
            'attributes' => [
                'id' => 'index-line-actions-show-user-' . $this->id,
            ],
        ];

        $actions[] = [
            'title' => trans('general.edit'),
            'icon' => 'edit',
            'url' => route('users.edit', $this->id),
            'permission' => 'update-auth-users',
            'attributes' => [
                'id' => 'index-line-actions-edit-user-' . $this->id,
            ],
        ];

        if ($this->hasPendingInvitation()) {
            $actions[] = [
                'title' => trans('general.resend') . ' ' . trans_choice('general.invitations', 1),
                'icon' => 'replay',
                'url' => route('users.invite', $this->id),
                'permission' => 'update-auth-users',
                'attributes' => [
                    'id' => 'index-line-actions-resend-user-' . $this->id,
                ],
            ];
        }

        if (user()->id != $this->id) {
            $actions[] = [
                'type' => 'delete',
                'icon' => 'delete',
                'route' => 'users.destroy',
                'permission' => 'delete-auth-users',
                'attributes' => [
                    'id' => 'index-line-actions-delete-user-' . $this->id,
                ],
                'model' => $this,
            ];
        }

        return $actions;
    }

    /**
     * Create a new factory instance for the model.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    protected static function newFactory()
    {
        return \Database\Factories\User::new();
    }
}
