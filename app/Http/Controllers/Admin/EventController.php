<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Campus,Event,Program};
use Illuminate\Http\{RedirectResponse,Request};
use Illuminate\View\View;
class EventController extends Controller
{
    public function index(): View { return view('admin.events.index',['events'=>Event::with(['campus','program'])->latest('starts_at')->paginate(15)]); }
    public function create(): View { return view('admin.events.form',['event'=>new Event(),'campuses'=>Campus::orderBy('name')->get(),'programs'=>Program::orderBy('name')->get()]); }
    public function store(Request $r): RedirectResponse { $e=new Event(); $this->save($r,$e); return redirect()->route('admin.eventos.index')->with('success','Evento guardado.'); }
    public function edit(Event $evento): View { return view('admin.events.form',['event'=>$evento,'campuses'=>Campus::orderBy('name')->get(),'programs'=>Program::orderBy('name')->get()]); }
    public function update(Request $r,Event $evento): RedirectResponse { $this->save($r,$evento); return redirect()->route('admin.eventos.index')->with('success','Evento actualizado.'); }
    public function destroy(Event $evento): RedirectResponse { $evento->delete(); return back()->with('success','Evento eliminado.'); }
    private function save(Request $r,Event $e): void { $d=$r->validate(['title'=>'required|string|max:180','description'=>'nullable|string|max:5000','venue'=>'nullable|string|max:180','campus_id'=>'nullable|exists:campuses,id','program_id'=>'nullable|exists:programs,id','starts_at'=>'required|date','ends_at'=>'nullable|date|after:starts_at']); $d['user_id']=$r->user()->id; $e->fill($d)->save(); }
}
