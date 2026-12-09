<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Campus,Category,Program};
use Illuminate\Http\{RedirectResponse,Request};
use Illuminate\Support\Str;
use Illuminate\View\View;
class TaxonomyController extends Controller
{
    private function model(string $type): string { abort_unless(in_array($type,['categorias','sedes','programas'],true),404); return ['categorias'=>Category::class,'sedes'=>Campus::class,'programas'=>Program::class][$type]; }
    public function index(): View { return view('admin.catalogs.index',['categories'=>Category::orderBy('name')->get(),'campuses'=>Campus::orderBy('name')->get(),'programs'=>Program::orderBy('name')->get()]); }
    public function store(Request $r,string $type): RedirectResponse { $m=$this->model($type); $table=(new $m())->getTable(); $d=$r->validate(['name'=>'required|string|max:140|unique:'.$table.',name']); $base=Str::slug($d['name']) ?: 'catalogo'; $slug=$base; $i=2; while($m::where('slug',$slug)->exists()) $slug=$base.'-'.$i++; $m::create(['name'=>$d['name'],'slug'=>$slug]); return back()->with('success','Elemento añadido.'); }
    public function destroy(string $type,int $id): RedirectResponse { $m=$this->model($type); $m::findOrFail($id)->delete(); return back()->with('success','Elemento eliminado.'); }
}
