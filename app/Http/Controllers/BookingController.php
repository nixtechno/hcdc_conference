<?php

namespace App\Http\Controllers;

use App\Models\Bookings;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Auth;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
     function __construct()
    {
        $this->middleware('permission:booking-hotel', ['only' => ['index', 'booking']]);
    }
    public function index()
    {
        $hotel = Hotel::all();
        return view('booking.index')
        ->with('hotel',$hotel);
    }

    public function booking()
    {
        // $hotel = Hotel::all();
        return view('booking.booking')
        // ->with('hotel', $hotel)
        ;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $spons = new hotel();
        $spons->hotel_name = $request->input('hotel_name');
        $spons->address = $request->input('address');
        $spons->contact_person = $request->input('contact_person');
        $spons->contact_person_mobile = $request->input('contact_person_mobile');
        $spons->project_id = 1;
        $spons->create_user_id = Auth::user()->id;
        $spons->save();
        return redirect()->action('BookingController@index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Bookings  $bookings
     * @return \Illuminate\Http\Response
     */
    public function show(Bookings $bookings)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Bookings  $bookings
     * @return \Illuminate\Http\Response
     */
    public function edit(Bookings $bookings)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Bookings  $bookings
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Bookings $bookings)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Bookings  $bookings
     * @return \Illuminate\Http\Response
     */
    public function destroy(Bookings $bookings)
    {
        //
    }
}
