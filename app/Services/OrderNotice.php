<?php

namespace App\Services;

use Illuminate\Support\Facades\{DB,Mail,Log};

class OrderNotice
{
    public function send(int $eventId): void
    {
        $query = DB::table('order_events')->where('id',$eventId);
        if (!(clone $query)->where(function($q){
            $q->whereIn('delivery',['Waiting','Failed'])->orWhere(function($q){
                $q->where('delivery','Sending')->where('updated_at','<',now()->subMinutes(10));
            });
        })->update(['delivery'=>'Sending','updated_at'=>now()])) return;

        $event = $query->first();
        $order = DB::table('orders')->find($event->order_id);
        $subject = 'Candy Code & Coffee | '.$event->status.' | '.$order->tracking;
        try {
            $html = view('portal.email', compact('order','event'))->render();
            if (app()->isProduction() && config('mail.default')==='native') {
                $ok = mail($order->email, $subject, $html, [
                    'From'=>'Candy Code & Coffee <info@candycodecoffee.site>',
                    'Reply-To'=>'info@candycodecoffee.site',
                    'MIME-Version'=>'1.0','Content-Type'=>'text/html; charset=UTF-8',
                    'Content-Transfer-Encoding'=>'8bit',
                ]);
                if (!$ok) throw new \RuntimeException('Transport rejected message');
            } else {
                if (app()->isProduction() && config('mail.default')!=='smtp') throw new \RuntimeException('SMTP missing');
                Mail::html($html, fn($m)=>$m->to($order->email)->subject($subject));
            }
            $delivery = app()->isProduction() ? 'Accepted' : 'Test log';
        } catch (\Throwable $e) {
            $delivery = 'Failed';
            Log::warning('Order notification failed', ['event'=>$eventId,'type'=>$e::class]);
        }
        $query->update(['delivery'=>$delivery,'updated_at'=>now()]);
    }
}
