<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Campus,Category,Post,Program};
use Illuminate\Http\{RedirectResponse,Request};
use Illuminate\Support\Str;
use Illuminate\View\View;
class PostController extends Controller
{
    public function index(Request $request): View { $request->validate(['status'=>'nullable|in:draft,published,archived']); $posts=Post::with(['category','campus','program','author'])->when($request->filled('status'),fn($q)=>$q->where('status',$request->status))->latest()->paginate(15)->withQueryString(); return view('admin.posts.index',compact('posts')); }
    public function create(): View { return view('admin.posts.form',['post'=>new Post(),'categories'=>Category::orderBy('name')->get(),'campuses'=>Campus::orderBy('name')->get(),'programs'=>Program::orderBy('name')->get()]); }
    public function store(Request $request): RedirectResponse { $post=new Post(); $this->save($request,$post); return redirect()->route('admin.noticias.index')->with('success','Noticia guardada.'); }
    public function edit(Post $noticia): View { return view('admin.posts.form',['post'=>$noticia,'categories'=>Category::orderBy('name')->get(),'campuses'=>Campus::orderBy('name')->get(),'programs'=>Program::orderBy('name')->get()]); }
    public function update(Request $request,Post $noticia): RedirectResponse { $this->save($request,$noticia); return redirect()->route('admin.noticias.index')->with('success','Noticia actualizada.'); }
    public function destroy(Post $noticia): RedirectResponse { if($noticia->image_path) \Storage::disk('public')->delete($noticia->image_path); $noticia->delete(); return back()->with('success','Noticia eliminada.'); }
    private function save(Request $request,Post $post): void
    {
        $data=$request->validate(['title'=>'required|string|max:180','excerpt'=>'nullable|string|max:500','body'=>'required|string|min:20','category_id'=>'nullable|exists:categories,id','campus_id'=>'nullable|exists:campuses,id','program_id'=>'nullable|exists:programs,id','status'=>'required|in:draft,published,archived','featured'=>'nullable|boolean','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096']);
        $data['user_id']=$request->user()->id;
        if (!$post->exists || $post->title!==$data['title']) { $base=Str::slug($data['title']) ?: 'noticia'; $slug=$base; $i=1; while(Post::where('slug',$slug)->when($post->exists,fn($query)=>$query->where('id','<>',$post->id))->exists()) $slug=$base.'-'.$i++; $data['slug']=$slug; }
        if($request->hasFile('image')) { if($post->image_path) \Storage::disk('public')->delete($post->image_path); $data['image_path']=$request->file('image')->store('noticias','public'); }
        $data['featured']=$request->boolean('featured'); $data['published_at']=$data['status']==='published'?($post->published_at ?: now()):null; $post->fill($data)->save();
    }
}
