<?php
namespace App\Http\Controllers;
use App\Models\Event;
use Illuminate\View\View;
class EventController extends Controller { public function index(): View { return view('events.index',['events'=>Event::with(['campus','program'])->where('starts_at','>=',now()->startOfDay())->orderBy('starts_at')->paginate(12)]); } }
