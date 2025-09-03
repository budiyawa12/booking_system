<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'status', //0:Public, 1:Resident
        'image',
        'role'// 0:admin,1:user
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

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // public function adminlte_profile_url(){
    //     return "/profile";
    // }

    // public function adminlte_image()
    // {
    //     $userImage = Auth::user()->image;

    //     if ($userImage) {
    //         // Check if the image URL starts with 'https://'
    //         if (strpos($userImage, 'https://') === 0) {
    //             // If it starts with 'https://', return the URL directly
    //             return $userImage;
    //         } else {
    //             // Otherwise, use the default public path
    //             return asset('uploads/images/profile/' . $userImage);
    //         }
    //     } else {
    //         // Default image if no user image is set
    //         return asset('vendor/adminlte/dist/img/gravtar.jpg');
    //     }
    // }

    // public function profileImage()
    // {
    //     $userImage = $this->image;

    //     if (!empty($userImage)) {
    //         return asset('uploads/images/profile/' . $userImage);
    //     }
    //     else{
    //         return asset('vendor/adminlte/dist/img/gravtar.jpg');
    //     }
    // }
    
}
