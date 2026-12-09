<?php
namespace App\Http\Controllers;
use App\Models\ContactMessage;
use Illuminate\Http\{RedirectResponse,Request};
use Illuminate\Support\Facades\Mail;
class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data=$request->validate(['name'=>'required|string|max:120','email'=>'required|email:rfc|max:190','subject'=>'nullable|string|max:180','message'=>'required|string|min:10|max:5000']);
        $message=ContactMessage::create($data);
        if (config('mail.contact_to')) {
            try { Mail::raw("De: {$data['name']} <{$data['email']}>\n\n{$data['message']}",function($mail)use($data){$mail->to(config('mail.contact_to'))->subject($data['subject'] ?: 'Mensaje institucional');}); }
            catch (\Throwable $exception) { report($exception); }
        }
        return back()->with('success','Gracias. Recibimos tu mensaje y lo atenderemos pronto.');
    }
}
