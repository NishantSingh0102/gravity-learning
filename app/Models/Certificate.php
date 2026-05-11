<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $primaryKey = 'cert_id';

    protected $fillable = [
        'c_id'
    ];

    public function course()
    {
        return $this->belongsTo(Course::class,'c_id');
    }
}