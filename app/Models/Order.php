<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [];

    // OrderItems bilen baglanyşyk (orderItems diýip çagyrsaňyz hem, items diýip çagyrsaňyz hem işlär ýaly iki metod hem goşduk)
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Ulanyjy (User) bilen baglanyşyk
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}