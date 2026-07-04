<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'birthday',
        'sex',
        'part_id',
        'position_id',
        'type_work',
        'team_id',
        'phone',
        'address',
        'status',
        'start_day',
        'end_day',
        'type_account_id'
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

    public function part(){
        return $this->belongsTo(Part::class, 'part_id');
    }

    public function position(){
        return $this->belongsTo(Position::class, 'position_id');
    }

    public function team(){
        return $this->belongsTo(Team::class, 'team_id');
    }

    public function typeAccount(){
        return $this->belongsTo(Type_account::class, 'type_account_id');
    }


    public function salaryMechanisms()
    {
        return $this->hasMany(SalaryMechanism::class, 'user_id');
    }

    public function timesheets()
    {
        return $this->hasMany(Timesheet::class, 'user_id');
    }

    public function facilitiesNeeded()
    {
        return $this->hasMany(Facility::class, 'need_user_id');
    }

    public function facilitiesManaged()
    {
        return $this->hasMany(Facility::class, 'manager_user_id');
    }

    public function recruitments()
    {
        return $this->hasMany(Recruitment::class, 'user_id');
    }

    public function candidatesAssigned()
    {
        return $this->hasMany(ListRecruitment::class, 'user_id');
    }

    public function salesArranged()
    {
        return $this->hasMany(Arrange::class, 'sale_user_id');
    }

    public function jobsArranged()
    {
        return $this->hasMany(Arrange::class, 'user_id');
    }

    public function supportJobsArranged()
    {
        return $this->hasMany(Arrange::class, 'support_user_id');
    }

    public function customersCared()
    {
        return $this->hasMany(Customer::class, 'care_customer_id');
    }

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
