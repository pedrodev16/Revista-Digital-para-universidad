<?php
namespace App\Http\Controllers;
use App\Models\{Category,Campus,Post,Program};
use Illuminate\Http\Request;
use Illuminate\View\View;
class PostController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['q'=>'nullable|string|max:120','category_id'=>'nullable|integer|min:1','campus_id'=>'nullable|integer|min:1','program_id'=>'nullable|integer|min:1','date_from'=>'nullable|date','date_to'=>'nullable|date|after_or_equal:date_from']);
        $posts=Post::publiclyVisible()->with(['category','campus','program']);
        if ($q=trim((string)$request->query('q'))) $posts->where(fn($b)=>$b->where('title','like',"%$q%")->orWhere('excerpt','like',"%$q%")
            ->orWhere('body','like',"%$q%"));
        foreach (['category_id','campus_id','program_id'] as $filter) if ($request->filled($filter)) $posts->where($filter,$request->integer($filter));
        if ($request->filled('date_from')) $posts->whereDate('published_at','>=',$request->date_from);
        if ($request->filled('date_to')) $posts->whereDate('published_at','<=',$request->date_to);
        return view('posts.index',['posts'=>$posts->latest('published_at')->paginate(9)->withQueryString(),'categories'=>Category::orderBy('name')->get(),'campuses'=>Campus::orderBy('name')->get(),'programs'=>Program::orderBy('name')->get()]);
    }
    public function show(Post $post): View { abort_unless($post->status==='published' && $post->published_at && $post->published_at->isPast(),404); return view('posts.show',['post'=>$post->load(['category','campus','program','author'])]); }
}
