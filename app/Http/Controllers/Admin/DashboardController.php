<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{ContactMessage,Event,Post};
use Illuminate\View\View;
class DashboardController extends Controller { public function __invoke(): View { return view('admin.dashboard',['drafts'=>Post::where('status','draft')->count(),'published'=>Post::where('status','published')->count(),'events'=>Event::where('starts_at','>=',now())->count(),'messages'=>ContactMessage::whereNull('read_at')->count(),'recent'=>Post::with('author')->latest()->take(8)->get()]); } }
