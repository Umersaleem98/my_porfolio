<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Services\OrderDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB,Hash,RateLimiter};
use Illuminate\Validation\Rules\Password;

class Studio extends Controller
{
    public function login(Request $r)
    {
        $data=$r->validate(['email'=>'required|string|email|max:150','password'=>'required|string|max:256']);
        $key='studio:'.$r->ip();
        if (RateLimiter::tooManyAttempts($key,5)) return back()->withErrors(['login'=>'Please wait a minute before trying again.']);
        if (!Auth::attempt($data+['is_admin'=>true])) {
            RateLimiter::hit($key,120);
            return back()->withErrors(['login'=>'Email or password not recognized.']);
        }
        RateLimiter::clear($key);
        $r->session()->regenerate();
        $r->session()->put('version',(int)$r->user()->auth_version);
        return redirect('/admin');
    }

    public function password(Request $r)
    {
        $data=$r->validate(['current_password'=>'required|string|current_password','password'=>['required','string','confirmed','different:current_password','max:72',Password::min(12)->letters()->numbers()]]);
        $u=$r->user();
        $u->password=Hash::make($data['password']);
        $u->must_change=false;
        $u->auth_version++;
        $u->save();
        $r->session()->regenerate(true);
        $r->session()->put('version',(int)$u->auth_version);
        return redirect('/admin')->with('ok','Your password has been updated.');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/admin/login');
    }

    public function index(Request $r)
    {
        $home=$r->is('admin');
        $q=DB::table('orders')->orderByDesc('id');
        $filter=$r->validate(['status'=>'nullable|string|max:24','q'=>'nullable|string|max:100']);
        if ($filter['status']??null) $q->where('status',$filter['status']);
        if ($search=$filter['q']??null) $q->where(function($q)use($search){
            foreach (['email','name','tracking'] as $key) $q->orWhere($key,'like','%'.$search.'%');
        });
        $counts=DB::table('orders')->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n','status');
        $orders=$q->paginate($home?6:20)->withQueryString();
        $unread=Contact::whereStatus('pending')->count();
        $failed=DB::table('order_events')->whereIn('delivery',['Failed','Waiting'])->distinct()->pluck('order_id');
        return view('portal.dashboard',compact('home','orders','counts','unread','failed'));
    }

    public function detail(int $id)
    {
        $order=DB::table('orders')->find($id);
        abort_unless($order,404);
        $events=DB::table('order_events')->where('order_id',$id)->orderBy('id')->get();
        $document = OrderDocument::find($order->submission);
        return view('portal.detail',compact('order','events','document'));
    }

    public function download(int $id)
    {
        $order = DB::table('orders')->find($id);
        abort_unless($order, 404);
        $path = OrderDocument::find($order->submission);
        abort_unless($path, 404);
        return response()->download($path, 'order-'.$id.'-brief.'.pathinfo($path, PATHINFO_EXTENSION), [
            'Content-Type'=>'application/octet-stream',
            'X-Content-Type-Options'=>'nosniff',
            'Content-Security-Policy'=>"default-src 'none'; sandbox",
        ]);
    }

    public function inbox()
    {
        return view('portal.inbox',['messages'=>Contact::latest('id')->paginate(12)]);
    }

    public function read(Contact $contact)
    {
        $contact->update(['status'=>'read','read_at'=>now()]);
        return back()->with('ok','Marked as read.');
    }
}
