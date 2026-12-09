<?php
namespace App\Http\Controllers;
use App\Models\{Event,Post};
use Illuminate\View\View;
class HomeController extends Controller
{
    public function __invoke(): View { return view('home', ['featured'=>Post::publiclyVisible()->where('featured',true)->with(['category','campus','program'])->latest('published_at')->take(3)->get(), 'posts'=>Post::publiclyVisible()->with(['category','campus','program'])->latest('published_at')->take(6)->get(), 'events'=>Event::with(['campus','program'])->where('starts_at','>=',now())->orderBy('starts_at')->take(4)->get()]); }
    public function about(): View { return view('about'); }
    public function gallery(): View { return view('gallery',['posts'=>Post::publiclyVisible()->whereNotNull('image_path')->latest('published_at')->paginate(18)]); }
}
