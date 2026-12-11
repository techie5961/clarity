<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class UserDashboardController extends Controller
{
    // register
    public function Register(){
        return view('users.auth.register',[
            'ref' => request('ref',''),
            'category' => 'auth'
        ]);
    }
    // login 
    public function Login(){
        return view('users.auth.login',[
            'category' => 'auth'
        ]);
    }
    // dashboard
    public function Dashboard(){
        $transactions=DB::table('transactions')->where('user_id',Auth::guard('users')->user()->id)->whereNot('status','initiated');
       $transactions=$transactions->orderBy('date','desc')->paginate(5);
       $transactions->getCollection()->transform(function($each){
               $each->frame=Carbon::parse($each->date)->diffForHumans();
                return $each;
       });
        $total_earned=DB::table('transactions')->whereNot('type','deposit')->where('class','credit')->where('user_id',Auth::guard('users')->user()->id)->sum('amount');
        $total_withdrawn=DB::table('transactions')->where('type','withdrawal')->where('status','success')->where('user_id',Auth::guard('users')->user()->id)->sum('amount');
       $total_withdrawals=DB::table('transactions')->where('type','withdrawal')->where('status','success')->where('user_id',Auth::guard('users')->user()->id)->count();
        $total_downlines=DB::table('users')->where('ref',Auth::guard('users')->user()->username)->count();
        $referral_earnings=DB::table('transactions')->where('type','referral_commission')->where('user_id',Auth::guard('users')->user()->id)->sum('amount');
        return view('users.dashboard',[
            'total_earned' => $total_earned,
            'total_withdrawn' => $total_withdrawn,
            'total_withdrawals' => $total_withdrawals,
            'total_downlines' => $total_downlines,
            'referral_earnings' => $referral_earnings,
            'social_settings' => json_decode(DB::table('settings')->where('key','social_settings')->first()->value ?? '{}'),
            'general_settings' => json_decode(DB::table('settings')->where('key','general_settings')->first()->value ?? '{}'),
            'trx' => $transactions,
             'category' => 'dashboard',
             'balances' => collect(json_decode(file_get_contents(database_path('data/balances.json')))),
             'free_settings' => json_decode(DB::table('settings')->where('key','free_settings')->first()->value ?? '{}')


        ]);
    }

    // social settings
    public function SocialSettings(){
        return view('users.settings.social',[
            'socials' => json_decode(Auth::guard('users')->user()->socials ?? '{}'),
             'category' => 'settings'
        ]);
    }

    // payout settings
    public function PayoutSettings(){
        return view('users.settings.payout',[
            'bank' => json_decode(Auth::guard('users')->user()->bank ?? '{}'),
             'category' => 'settings'
        ]);
    }

    // profile settings
    public function ProfileSettings(){
        return view('users.settings.profile',[
            'package' => Auth::guard('users')->user()->package,
            'joined' => Carbon::parse(Auth::guard('users')->user()->date)->diffForHumans(),
            'category' => 'settings',
            'date' => Carbon::parse(Auth::guard('users')->user()->date)
        ]);
    }

    // security settings
    public function SecuritySettings(){
        return view('users.settings.security',[
            'category' => 'settings'
        ]);
    }

    // logout
    public function Logout(){
        Auth::guard('users')->logout();
        return redirect('users/login');
    }
    // post ads
    public function PostAds(){
    $categories=DB::table('task_categories')->orderBy('name','asc')->get();
        return view('users.ads.post',[
            'categories' => $categories,
            'category' => 'tasks'
        ]);
    }
    // recharge
    public function Recharge(){
        return view('users.recharge',[
              'bank' => json_decode(DB::table('settings')->where('key','bank_settings')->first()->value ?? '{}'),
              'category' => 'finance'
        ]);

    }

    // transactions
    public function Transactions(){
        $transactions=DB::table('transactions')->where('user_id',Auth::guard('users')->user()->id)->whereNot('status','initiated');
        if(request()->has('class')){
            $transactions=$transactions->where('class',request('class'));
        }
       $transactions=$transactions->orderBy('date','desc')->paginate(10);
       $transactions->getCollection()->transform(function($each){
        $each->date=Carbon::parse($each->date);
        return $each;
       });
        return view('users.transactions',[
            'trx' => $transactions,
            'category' => 'finance'
        ]);
    }

    // transaction receipt
    public function TransactionReceipt(){
        $trx=DB::table('transactions')->where('id',request('id'))->first();
        $trx->date_format=Carbon::parse($trx->date)->format('M d, Y');
        $trx->time_format=Carbon::parse($trx->date)->format('H:i:s');
        return view('users.receipt',[
            'data' => $trx,
            'category' => 'finance'
        ]);
    }

    // daily tasks
    public function DailyTasks(){
     
       if(!Auth::guard('users')->user()->package && (json_decode(DB::table('settings')->where('key','free_settings')->first()->value ?? '{}')->upgrade ?? 'off') == 'on'){
        return redirect('users/activate');
       }
        $tasks=DB::table('tasks')->where('status','active')->whereColumn('completed','<','slots')->whereNotIn('id',function($q){
            $q->select('task->id')->where('user_id',Auth::guard('users')->user()->id)->from('task_proofs');
        })->orderBy('date','desc')->paginate(10);
            $tasks->getCollection()->transform(function($each){
                $each->category=json_decode($each->category);
                return $each;
            });
        return view('users.tasks',[
            'tasks' => $tasks,
            'category' => 'task',
             'free_settings' => json_decode(DB::table('settings')->where('key','free_settings')->first()->value ?? '{}'),

        ]);
    }

    // task
    public function Task(){
       
        $task=DB::table('tasks')->where('id',request('id'))->first();
        return view('users.task',[
            'task' => $task,
            'category' => 'task',
             'free_settings' => json_decode(DB::table('settings')->where('key','free_settings')->first()->value ?? '{}'),
             'today_tasks' => DB::table('task_proofs')->where('user_id',Auth::guard('users')->user()->id)->whereDate('date',Carbon::today())->count()
        ]);
    }
    
    // withdraw
    public function Withdraw(){
        $wallets=collect(Wallets())->where('class','general')->all();
        $upgrade_settings=json_decode(DB::table('settings')->where('key','upgrade_settings')->first()->value ?? '{}');
        
        
       
   return view('users.withdraw',[
    'wallets' => $wallets,
    'upgrade_settings' => $upgrade_settings,
    'finance_settings' => json_decode(DB::table('settings')->where('key','finance_settings')->first()->value ?? '{}'),
    'category' => 'finance',
     'balances' => collect(json_decode(file_get_contents(database_path('data/balances.json')))),

        
        ]);
    }
    
    // upgrade account
    public function UpgradeAccount(){
        return view('users.upgrade',[
            'settings' => json_decode(DB::table('settings')->where('key','upgrade_settings')->first()->value ?? '{}'),
            'general' => json_decode(DB::table('settings')->where('key','general_settings')->first()->value ?? '{}'),
            'category' => 'finance'
        ]);
    }

    // gift code
public function GiftCode(){
    return view('users.giftcode',[
        'category' => 'dashboard'
    ]);
}

// index
public function Index(){
    return view('layout.users.index',[
        'category' => 'index',
        'social_settings' => json_decode(DB::table('settings')->where('key','social_settings')->first()->value ?? '{}'),
        
    ]);
}

// terms of service
public function TermsOfService(){
    return view('users.terms',[
        'category' => 'index'
    ]);
}

// privacy policy
public function PrivacyPolicy(){
    return view('users.privacy',[
         'category' => 'index'
    ]);
}

// referrals
public function Referrals(){
    $referrals=DB::table('users')->where('ref',Auth::guard('users')->user()->username)->orderBy('date','desc')->paginate(9);
    $referrals->getCollection()->transform(function($each){
        $each->frame=Carbon::parse($each->date)->diffForHumans();
        $each->earned=DB::table('transactions')->where('user_id',Auth::guard('users')->user()->id)->where('json->type','referral_commission')->where('json->downline',$each->username)->sum('amount');
      
        return $each;
    });
    return view('users.referrals',[
        'referrals' => $referrals,
         'category' => 'index'
    ]);
}

// daily spin
public function DailySpin(){
    //   return Auth::guard('users')->user()->last_spin;
    return view('users.dailyspin',[
        'last_spin' => Carbon::parse(Auth::guard('users')->user()->last_spin),
         'category' => 'dashboard'
    ]);
}

// marketplace
public function Marketplace(){
    $products=DB::table('products')->where('status','active')->orderBy('date','desc')->paginate(50);

    return view('users.marketplace.index',[
        'products' => $products,
         'category' => 'dashboard'
    ]);
}

// purchase product
public function PurchaseProduct(){
    $product=DB::table('products')->where('id',request('id'))->where('status','active');
    if(!$product->exists()){
        return redirect('users/marketplace');
    }
    $product=$product->first();
    return view('users.marketplace.purchase',[
        'data' => $product,
         'category' => 'dashboard'
    ]);
}
// shopping history
public function ShoppingHistory(){
   
    $purchased=DB::table('purchased_products')->where('user_id',Auth::guard('users')->user()->id)->orderBy('date','desc')->paginate(10);
    $purchased->getCollection()->transform(function($each){
                $each->frame=Carbon::parse($each->date)->diffForHumans();
                $each->product=json_decode($each->product);
                $each->status=json_decode($each->status);
                return $each;
    });
    return view('users.marketplace.purchased',[
        'purchased' => $purchased,
         'category' => 'dashboard'
    ]);
}

// airtime vtu
public function AirtimeVTU(){
     return view('users.vtu.airtime',[
         'category' => 'finance'
     ]);
}
// data vtu
public function DataVTU(){
 
    $response=Http::withToken(env('CLUBKONNECT_API_KEY'))->get('https://www.nellobytesystems.com/APIDatabundlePlansV2.asp',[
        'UserID' => env('CLUBKONNECT_USER_ID')
    ]);
    if($response->successful()){
        $data=$response->json();
    }else{
        return abort(403,'Internal Server Error');
    }
//    return $data;
    return view('users.vtu.data',[
        'plans' => $data,
         'category' => 'finance'
    ]);
}

// forgot password
public function  ForgotPassword(){
  
    return view('users.auth.forgot',[
         'category' => 'auth'
    ]);
}


public function TestMail(){
    try{
        $otp=rand(100000,999999);
        // return $otp;
        // sleep(15);
     Mail::send('users.test',[
        'otp' => $otp,
        'name' => 'Techie'
     ],function($message){
    $message->to('techie5961@gmail.com')->subject('Forgot Password');
  });
  
    return response('Email sent successfully');
    }catch(\Exception $e){
        return response($e->getMessage());
    }
 
  
}
// api token
public function APIToken(){
    try{
      
  $upgrade_settings=json_decode(DB::table('settings')->where('key','upgrade_settings')->first()->value ?? '{}');
    return view('users.apitoken',[
        'settings' => $upgrade_settings,
         'bank' => json_decode(DB::table('settings')->where('key','bank_settings')->first()->value ?? '{}'),
          'category' => 'dashboard'
     
    ]);
    }catch(\Exception $e){
        return $e;
    }
  
}

// music streaming
public function MusicStreaming(){
    $tracks=DB::table('tracklist')->whereNotIn('id',function($q){
        $q->select('track_id')->from('streams')->where('user_id',Auth::guard('users')->user()->id);
    })->orderBy('date','desc')->paginate(100);
    return view('users.streaming',[
        'tracks' => $tracks,
         'category' => 'dashboard'
    ]);
}

// task submissions
public function TaskSubmissions(){
    $data=DB::table('task_proofs')->where('user_id',Auth::guard('users')->user()->id);

    $proofs=$data->orderBy('date','desc')->paginate(10);
    $proofs->getCollection()->transform(function($each){
        $each->date=Carbon::parse($each->date);
        return $each;
    });
    return view('users.tasks.submissions',[
        'category' => 'task',
        'proofs' => $proofs
    ]);
}

// invite 
public function Invite(){
    $referrals=DB::table('users')->where('ref',Auth::guard('users')->user()->username)->limit(50)->orderBy('date','desc')->get();
    $referrals->transform(function($each){
    $each->date=carbon::parse($each->date);
    
    return $each;
    });
    return view('users.invite',[
        'category' => 'invite',
        'total_affiliate_earnings' => DB::table('transactions')->where('user_id',Auth::guard('users')->user()->id)->where('type','referral_commission')->where('status','success')->where('class','credit')->sum('amount'),
        'total_invited' => DB::table('users')->where('ref',Auth::guard('users')->user()->username)->count(),
        'total_activated' => DB::table('users')->where('ref',Auth::guard('users')->user()->username)->whereNotNull('package')->count(),
        'referrals' => $referrals
    ]);
}

// wallet
public function Wallet(){
    return view('users.wallet',[
        'category' => 'finance',
        'balances' => collect(json_decode(file_get_contents(database_path('data/balances.json')))),

    ]);
}

// tutored
public function Tutored(){
    DB::table('users')->where('id',Auth::guard('users')->user()->id)->update([
        'tutored' => true
    ]);
}

// activate
public function Activate(){
    if(isset(Auth::guard('users')->user()->package)){
        redirect(url('users/dashboard'));
    }
    $packages=DB::table('packages')->orderBy('package_cost','asc')->get();
    return view('users.activate',[
        'packages' => $packages
    ]);
}

// deposit
public function Deposit(){
    return view('users.deposit.initiate',[
        'category' => 'finance',
        'finance_settings' => json_decode(DB::table('settings')->where('key','finance_settings')->first()->value ?? '{}'),

    ]);
}

// deposit checkout
public function ManualDepositCheckout(){
    $validator=Validator::make(request()->all(),[
        'id' => 'required|numeric|exists:transactions,id,status,initiated'
    ]);
    if($validator->fails()){
        return redirect('users/deposit');
    }
    return view('users.deposit.manual',[
        'category' => 'finance',
        'trx' => DB::table('transactions')->where('id',request('id'))->first(),
        'gateway_settings' => json_decode(DB::table('settings')->where('key','gateway_settings')->first()->value ?? '{}'),

    ]);
}

// advertise
public function Advertise(){
    return view('users.advertise',[
        'category' => 'task',
        'categories' => DB::table('task_categories')->orderBy('name','asc')->get()
    ]);
}

// ads
public function Ads(){
    $ads=DB::table('tasks')->where('user_id',Auth::guard('users')->user()->id)->orderBy('date','desc')->paginate(10);
    $ads->getCollection()->transform(function($each){
        $each->date=Carbon::parse($each->date);
        return $each;
    });
    return view('users.ads',[
        'category' => 'task',
        'ads' => $ads,
        'total' => DB::table('tasks')->where('user_id',Auth::guard('users')->user()->id)->count()
    ]);
}

// buy airtime
public function BuyAirtime(){
    return view('users.vtu.airtime',[
        'category' => 'dashboard'
    ]);
}

// buy data
public function BuyData(){
    $response=Http::withToken(env('CLUBKONNECT_API_KEY'))->get('https://www.nellobytesystems.com/APIDatabundlePlansV2.asp',[
        'UserID' => env('CLUBKONNECT_USER_ID')
    ]);
    if($response->successful()){
        $plans=$response->json();
        // return $plans['MOBILE_NETWORK']['MTN'];
    }else{
        return abort(403,'Internal Server Error');
    }
    return view('users.vtu.data',[
        'category' => 'dashboard',
        'plans' => $plans
    ]);
}
}
