<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DataTables;
use DB;
use Auth;
use App\Models\Transaxtn;
use App\Exports\TransaxtnExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\User;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Mail;
use PDF;

class TransaxtnsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
     function __construct()
    {
        // $this->middleware('permission:transactions', ['only' => ['index', 'create', 'export', 'store','edit', 'update', 'account']]);
        $this->middleware('permission:transaction', ['only' => ['index']]);
        $this->middleware('permission:exchange-rate', ['only' => ['exchange_rate','exchange_acc','exchange_store']]);
        $this->middleware('permission:coupon', ['only' => ['coupon', 'coupon_sales', 'couponstore']]);
        
    }

    public function index(Request $request)
    {
      //dd(session('project_id'));
        $projects = DB::table('projects')
            ->where('id', '=', session('project_id'))
            ->first();
        if ($request->ajax()) {
            $data = Transaxtn::select('transaxtns.*','temp_profiles.title','temp_profiles.firstname','temp_profiles.lastname')
             ->join('temp_profiles','temp_profiles.id','=','transaxtns.profile_id')
            //  ->where('project_id', '=', session('project_id'))
             ->latest()->get();
            // ->join('profiles','profiles.id','=','transaxtns.profile_id')->latest()->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
      return view('financials.index',compact('projects'));
    }
    
    public function approve(){
        if (Auth::check()) {
            $data = DB::table('temp_profiles')
            // ->where('project_id', '=', session('project_id'))
            ->whereNotNull('firstname')->latest()->paginate(10);
            return view('profiles.approve', compact('data'));
        } else {
            return redirect()->action('HomeController@index');
        }
    }

    public function exchange_rate()
    {
        $projects = DB::table('projects')
        ->where('id', '=', session('project_id'))
        ->first();
        $data = DB::table('exchange_rate')
        // ->where('project_id', '=', session('project_id'))
        ->latest()->get();
        return view('financials.exchangerates',compact('projects'))
        ->with('dats', $data);
    }
    
    public function exchange_acc()
    {
        $data = DB::table('exchange_rate')->latest()->get();
        return view('financials.exchangerates_account')
        ->with('dats', $data);
    }
    
    public function exchange_store(Request $request)
    {
        DB::table('exchange_rate')->insert([
       'currency' => $request->input('type'),
       'rate' => $request->input('amount'),
       'status' => 'null',
       'user' => Auth::user()->id
                      ]);
                      
       return redirect()->action('TransaxtnsController@exchange_rate');
        
    }
    public function coupon()
    {

        $projects = DB::table('projects')
            ->where('id', '=', session('project_id'))
            ->first();
        $data = DB::table('cupon')->get();
        return view('financials.coupon',compact('projects'))
        ->with('coups', $data);
    }
    public function prices()
    {
        $coups = DB::table('prices')->get();
        $vip = DB::table('prices')->where('item','=','VIP')->count();
        $delegate = DB::table('prices')->where('item','=','DELEGATE')->count();
        $visitor = DB::table('prices')->where('item','=','VISITOR')->count();
        return view('financials.prices',compact('vip','delegate','visitor','coups'));
    }
    public function paidevents()
    {
        $all_events = DB::table('delegate_carts')
        ->Join('profiles','profiles.id','=','delegate_carts.profile_id')
        ->select('delegate_carts.amount','delegate_carts.description','profiles.firstname','profiles.lastname')
        ->orderBy('delegate_carts.id','ASC')
        // ->where('profiles.project_id',env('PROFILE_ID'))
        ->get();
        // dd($all_events);
        return view('financials.alleventpaid')->with('events',$all_events);
    }
    
    public function price_store(Request $request)
    {
        DB::table('prices')->insert([
      'item' => $request->input('event_name'),
      'amount' => $request->input('amount'),
      'create_staff_id' => Auth::user()->name,
      'status' => 0
                      ]);
                      
       return redirect()->action('TransaxtnsController@prices');
        
    }
    
    public function price_update(Request $request, $id){

        $name = $request->input('event_name');
        $amount = $request->input('amount');
        $status = $request->input('status');
        $staff = Auth::user()->name;
        DB::update('update prices set 
        item = ?,
        amount =?,
        create_staff_id =?,
        status =? where id = ?', [$name,$amount,$staff,$status,$id]);
        return back();
    }
    
    public function price_destroy($id)
    {
        DB::delete('delete from prices where id =?',[$id]);
        return back();

        Session::flash('success_msg', 'Record deleted successfully!');
    }
    
    public function coupon_sales()
    {
        
       
        $data = DB::table('cupon')->get();
        return view('financials.sales')
        ->with('coups', $data);
    }
    
     public function couponstore(Request $request)
    {
        DB::table('cupon')->insert([
       'code' => $request->input('code'),
       'amount' => $request->input('amount'),
       'status' => 'not assigned',
       'currency' => $request->input('currency'),
       'user' => Auth::user()->id
                      ]);
                      
       return redirect()->action('TransaxtnsController@coupon');
        
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('financials.create');
    }

    public function export()
    {
        return Excel::download(new TransaxtnExport, 'financials.xlsx');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        $code = $request->input('tracking_code');
        
        $check = DB::table('temp_profiles')->where('tracking_code',$code)->first();
        $email = $check->email;
        $id = $check->id;
        $confirm = $request->input('confirm');
        $trans = new Transaxtn;
        $trans->profile_id = $id;
        $trans->tracking_code = $request->input('tracking_code');
        $trans->email = $email;
        $trans->amount = $request->input('amount');
        $trans->references = $request->input('receipt');
        $trans->paymentstatus = 'success';
        $trans->gatewayresponse = 'Approved';
        $trans->paymentchannel = 'in-person';
        $trans->currency = $request->input('currency');
        $trans->ip_address = null;
        $trans->authorization_code = $request->input('receipt');
        $trans->bank = $request->input('bank');
        $trans->country_code = 'NG';
        $trans->signature = $request->input('receipt');
        $trans->payment_date = 'bank';
        $trans->project_id = 2;
        $trans->save();
        
        if($confirm == 'Yes'){
                $getdata =  DB::table('temp_profiles')->where('tracking_code', $code)
                ->whereNotNull('firstname')
                ->get();
       
                foreach($getdata as $getd) {
                $inserts[] = [ 'project_id' => $getd->project_id,
               'firstname' => $getd->firstname, 
               'lastname' => $getd->lastname , 
               'email' => $getd->email,
               'contactnumber' => $getd->contactnumber,
               'type' => $getd->type,
               'badge_count' => 0,
               'approval' => 1,
               'title' => $getd->title,
               'position' => $getd->position,
               'organisation' => $getd->organisation,
               'tracking_code' => $code,
               ];
               
                $qrCodeData = $code;
                $qrCode = QrCode::size(200)->generate($qrCodeData);
                $base64QRCode = base64_encode($qrCode);
                    
                    
                $user = [
                    'name' => $getd->lastname.' '.$getd->firstname,
                    'email' =>  $getd->email,
                    'base64QRCode' => $base64QRCode,
                ];
            
                $pdf = PDF::loadView('emails.qrcode_pdf', compact('user'));
            
                // Mail::send([], [], function ($message) use ($user, $pdf) {
                //     $message->to($user['email'])
                //         ->subject('N.I.E.S Registration Confirmation')
                //         ->attachData($pdf->output(), 'qrcode.pdf', [
                //             'mime' => 'application/pdf',
                //         ]);
                // });
                
                try {
                    Mail::send([], [], function ($message) use ($user, $pdf) {
                        $message->to($user['email'])
                            ->subject('N.I.E.S Registration Confirmation')
                            ->attachData($pdf->output(), 'qrcode.pdf', [
                                'mime' => 'application/pdf',
                            ]);
                    });
                    
                    // Email sent successfully
                    // You can log success or perform other actions here if needed
                
                } catch (\Exception $e) {
                    // An error occurred while sending the email
                    // Log the error or perform appropriate error handling
                    \Log::error('Error sending email: ' . $e->getMessage());
                    
                    // Optionally, you can notify the user about the error
                    // For example, if this is part of a web request, you can return a response
                    
                    
                    
                    // return response()->json(['error' => 'An error occurred while sending the email. Please try again later.'], 500);
                }

           
           
            }
         $end = DB::table('profiles')->insert($inserts);
          $delet = DB::table('temp_profiles')->where('tracking_code', $code)->delete();
        }
        return redirect()->action('TransaxtnsController@index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
      
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $product = Finance::find($id);
        return response()->json($product);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        Finance::find($id)->delete();

        return response()->json(['success' => 'Product deleted successfully.']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    
    public function account(Request $request)
    {
        
        if ($request->ajax()) {
            $data = DB::table('transaxtns')
        ->select('transaxtns.*','temp_profiles.title','temp_profiles.firstname','temp_profiles.lastname')
        ->join('temp_profiles','temp_profiles.id','=','transaxtns.profile_id')->latest()->get();
            // ->join('profiles','profiles.id','=','transaxtns.profile_id')->latest()->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->make(true);
        }

        return view('financials.account');
    }
    
    public function approvePayment(Request $request)
    {
        $code = $request->input('tracking_code');
        $check = DB::table('temp_profiles')->where('tracking_code',$code)->first();
        $email = $check->email;
        $id = $check->id;
        $trans = new Transaxtn;
        $trans->profile_id = $id;
        $trans->tracking_code = $request->input('tracking_code');
        $trans->email = $email;
        $trans->amount = $request->input('amount');
        $trans->references = $request->input('receipt');
        $trans->paymentstatus = 'success';
        $trans->gatewayresponse = 'Approved';
        $trans->paymentchannel = 'in-person';
        $trans->currency = $request->input('currency');
        $trans->ip_address = null;
        $trans->authorization_code = $request->input('receipt');
        $trans->bank = $request->input('bank');
        $trans->country_code = 'NG';
        $trans->signature = $request->input('receipt');
        $trans->payment_date = 'bank';
        $trans->project_id = 2;
        $trans->save();
        
        $getdata =  DB::table('temp_profiles')->where('tracking_code', $code)
        ->whereNotNull('firstname')
        ->get();

        foreach($getdata as $getd) {
            $inserts[] = [ 'project_id' => $getd->project_id,
           'firstname' => $getd->firstname, 
           'lastname' => $getd->lastname , 
           'email' => $getd->email,
           'contactnumber' => $getd->contactnumber,
           'type' => $getd->type,
           'badge_count' => 0,
           'approval' => 1,
           'title' => $getd->title,
           'position' => $getd->position,
           'organisation' => $getd->organisation,
           'tracking_code' => $code,
           ]; 
           
           
           
            $qrCodeData = $code;
            $qrCode = QrCode::size(200)->generate($qrCodeData);
            $base64QRCode = base64_encode($qrCode);
                
                
            $user = [
                'name' => $getd->lastname.' '.$getd->firstname,
                'email' =>  $getd->email,
                'base64QRCode' => $base64QRCode,
            ];
        
            $pdf = PDF::loadView('emails.qrcode_pdf', compact('user'));
        
            Mail::send([], [], function ($message) use ($user, $pdf) {
                $message->to($user['email'])
                    ->subject('N.I.E.S Registration Confirmation')
                    ->attachData($pdf->output(), 'qrcode.pdf', [
                        'mime' => 'application/pdf',
                    ]);
            });
        }
        
         $end = DB::table('profiles')->insert($inserts);
         
         $delet = DB::table('temp_profiles')->where('tracking_code', $code)->delete();
         
         return redirect()->back();
    }
}

