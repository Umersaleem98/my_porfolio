<?php

namespace App\Http\Controllers;

use App\Services\OrderNotice;
use Illuminate\Http\Request;
use App\Services\OrderDocument;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;

class Orders extends Controller
{
    public function form(Request $request)
    {
        $submission = (string) Str::uuid();
        $request->session()->put('submission',$submission);
        return response()->view('portal.order', compact('submission'))->header('Cache-Control','no-store');
    }

    public function create(Request $request, OrderNotice $notice)
    {
        $data = $request->validate([
            'name'=>'required|string|min:2|max:100',
            'email'=>['required','string','email:rfc','max:150','regex:/^[a-zA-Z0-9._+%-]+@[a-zA-Z0-9.-]+$/D'],
            'service'=>['required',Rule::in(config('orders.services'))],
            'brief'=>'required|string|min:15|max:4000',
            'attachment'=>['bail','nullable','file','max:5120',new OrderDocument],
            'submission'=>'required|uuid','website'=>'prohibited',
        ]);
        unset($data['website'], $data['attachment']);
        if ($data['submission']!==session('submission')) return redirect('/order')->withErrors(['submission'=>'Please try again from this new form.']);
        $data['email']=strtolower($data['email']);
        $key='order-email:'.hash('sha256',$data['email']);
        if (RateLimiter::tooManyAttempts($key,4)) return redirect('/order')->withErrors(['email'=>'Please wait before placing another order.']);
        RateLimiter::hit($key,3600);
        $data['tracking']='CCC-'.strtoupper(bin2hex(random_bytes(10)));
        $stored = null;
        try {
            $event = DB::transaction(function () use ($data, $request, &$stored) {
                $id = DB::table('orders')->insertGetId($data + ['created_at'=>now(),'updated_at'=>now()]);
                if ($request->hasFile('attachment')) {
                    $stored = OrderDocument::save($request->file('attachment'), $data['submission']);
                }
                return $this->record($id, 'Pending');
            });
        } catch (\Throwable $error) {
            if ($stored) \Illuminate\Support\Facades\File::delete($stored);
            throw $error;
        }
        $request->session()->forget('submission');
        app()->terminating(fn() => $notice->send($event));
        return redirect('/order/receipt')->with('receipt',$data['tracking']);
    }

    public function receipt()
    {
        if (!session('receipt')) return redirect('/track');
        $order=DB::table('orders')->where('tracking',session('receipt'))->first();
        return $this->summary($order,true);
    }

    public function track(Request $request)
    {
        $data=$request->validate(['tracking'=>'required|string|max:40','email'=>'required|string|email|max:150']);
        $order=DB::table('orders')->where('tracking',strtoupper($data['tracking']))
            ->where('email',strtolower($data['email']))->first();
        if (!$order) return redirect('/track')->withErrors(['tracking'=>'No match. Check your tracking ID and the email used for this order.']);
        return $this->summary($order,false);
    }

    private function summary($order,$receipt)
    {
        $events=DB::table('order_events')->where('order_id',$order->id)->orderBy('id')->get()->keyBy('status');
        return response()->view('portal.track',compact('order','events','receipt'))->header('Cache-Control','private, no-store');
    }

    private function record(int $id,string $status): int
    {
        return DB::table('order_events')->insertGetId(['order_id'=>$id,'status'=>$status,'created_at'=>now(),'updated_at'=>now()]);
    }

    public function advance(Request $request,int $id, OrderNotice $notice)
    {
        $request->validate(['status'=>['required',Rule::in(['Under process','Complete'])]]);
        $new=$request->input('status');
        $before=$new==='Complete'?'Under process':'Pending';
        $event=DB::transaction(function()use($id,$new,$before){
            if (!DB::table('orders')->where('id',$id)->where('status',$before)->update(['status'=>$new,'updated_at'=>now()])) return null;
            return $this->record($id,$new);
        });
        if (!$event) return back()->withErrors(['status'=>'This order has already changed. Please check its current status.']);
        app()->terminating(fn() => $notice->send($event));
        return back()->with('ok','Status updated. Check the email history below.');
    }

    public function retry(int $id,OrderNotice $notice)
    {
        app()->terminating(fn() => $notice->send($id));
        return back()->with('ok','Email history refreshed.');
    }
}
