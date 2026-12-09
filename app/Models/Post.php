<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
class Post extends Model
{
    protected $fillable = ['category_id','campus_id','program_id','user_id','title','slug','excerpt','body','image_path','status','featured','published_at'];
    protected function casts(): array { return ['featured'=>'boolean','published_at'=>'datetime']; }
    public function category(){ return $this->belongsTo(Category::class); }
    public function campus(){ return $this->belongsTo(Campus::class); }
    public function program(){ return $this->belongsTo(Program::class); }
    public function author(){ return $this->belongsTo(User::class, 'user_id'); }
    public function scopePubliclyVisible(Builder $query): Builder { return $query->where('status','published')->whereNotNull('published_at')->where('published_at','<=',now()); }
}
