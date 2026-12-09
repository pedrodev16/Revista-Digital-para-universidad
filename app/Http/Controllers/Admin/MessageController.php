<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
class MessageController extends Controller
{
    public function index(): View { return view('admin.messages.index',['messages'=>ContactMessage::latest()->paginate(20)]); }
    public function read(ContactMessage $message): RedirectResponse { $message->update(['read_at'=>now()]); return back()->with('success','Mensaje marcado como revisado.'); }
}
