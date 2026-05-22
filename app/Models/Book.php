<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use Illuminate\Support\Facades\Log;
class Book extends Model
{
    use HasFactory;
    protected $fillable=[
        'user_id',
        'title',
        'author',
        'price',
        'publication_date',
        'cover_image'
    ];
    protected $casts=[
        'publication_date'=>'date'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function scopeFilterPrice(
        $query,
        $min,
        $max
    )
    {
        return $query
        ->when($min,function($q) use($min){
            $q->where(
                'price',
                '>=',
                $min
            );
        })
        ->when($max,function($q) use($max){
            $q->where(
                'price',
                '<=',
                $max
            );
        });
    }
}
