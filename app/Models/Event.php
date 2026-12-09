<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Event extends Model { protected $fillable = ['campus_id','program_id','user_id','title','description','venue','starts_at','ends_at']; protected function casts(): array { return ['starts_at'=>'datetime','ends_at'=>'datetime']; } public function campus(){return $this->belongsTo(Campus::class);} public function program(){return $this->belongsTo(Program::class);} }
