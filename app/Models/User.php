<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\Administration\Log\BanLog;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Administration\Profile\AdminProfile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\System\CustomerService\CustomerServiceCard;
use App\Models\System\CustomerService\CustomerServiceMessage;
use App\Models\System\Info\AboutUs;
use App\Models\System\Info\City;
use App\Models\System\Info\ContactUs;
use App\Models\System\Info\FAQ;
use App\Models\System\Info\FaqCategory;
use App\Models\System\Info\PrivacyPolicy;
use App\Models\System\Info\Tos;
use App\Models\System\Notification\Notification;
use App\Models\System\Role\Role;
use App\Models\System\SystemSetting;
use App\Models\Users\Profile\ArchivedUser;
use App\Models\Users\Profile\LoginHistory;
use App\Models\Users\Profile\UserDevice;
use App\Models\Users\Profile\UserProfile;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $guarded = [
        'id',
        'remember_token',
        'created_at',
        'updated_at',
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

    //JWT
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    //System Info Relations

    //Scopes

    /**
     * Search users by given search criteria
     * This scope will search 'name' and email columns
     * with LIKE operator and case insensitive
     *
     * @param Builder $query
     * @param string|null $search
     */
    public function scopeSearchName(Builder $query, string|null $search)
    {
        $query->when($search, function (Builder $q) use ($search) {
            $q->where("name", 'like', '%' . strtolower($search) . '%')
                ->orWhere("phone_number", "like", "%$search%");
            if (Auth::user() && Auth::user()->role_id != 3)
                $q->orWhere("email", "like", "%$search%");
        });
    }

    /**
     * Search users by given role(s) and filter by criteria below
     * 1. User account should be completed ('name' is not null)
     * 2. User have an active account (deactive_at is null)
     * 3. User account should be verified (account_verified_at is not null)
     *
     * @param Builder $query
     * @param array $role_id
     *
     */
    public function scopeUsersSearchCriteria(Builder $query, $checkBan = true)
    {
        $query->where("role_id", 3)
            ->whereNotNull(['name', 'account_verified_at'])            //User account is completed and active
            ->whereNull("deactive_at")              //User have an active account
            ->when($checkBan, function (Builder $q) {
                $q->whereHas("profile", function ($query) {
                    $query->where("banned_until", "<", Carbon::now())
                        ->orWhereNull("banned_until");
                });
            });
    }

    // Issue Tracker Relations
    public function issues(): HasMany
    {
        return $this->hasMany(Issue::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
