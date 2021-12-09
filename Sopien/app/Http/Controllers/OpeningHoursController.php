<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\OpeningHour;
class OpeningHoursController extends Controller
{
    //
    public function insert_oh(Request $request){

        $monStart = $request->get('oh_mon_start');
        $monEnd = $request->get('oh_mon_end');
       
        $tueStart = $request->get('oh_tue_start');
        $tueEnd = $request->get('oh_tue_end');

        $wedStart = $request->get('oh_wed_start');
        $wedEnd = $request->get('oh_wed_end');

        $thurStart = $request->get('oh_thur_start');
        $thurEnd = $request->get('oh_thur_end');

        $friStart = $request->get('oh_fri_start');
        $friEnd = $request->get('oh_fri_end');

        $satStart = $request->get('oh_sat_start');
        $satEnd = $request->get('oh_sat_end');

        $sunStart = $request->get('oh_sun_start');
        $sunEnd = $request->get('oh_sun_end');

        $form_data = array(
            'oh_mon_start' => $monStart,
            'oh_mon_end' => $monEnd,
            'oh_tue_start' => $tueStart,
            'oh_tue_end' => $tueEnd,
            'oh_wed_start' => $wedStart,
            'oh_wed_end' => $wedEnd,
            'oh_thur_start' => $thurStart,
            'oh_thur_end' => $thurEnd,
            'oh_fri_start' => $friStart,
            'oh_fri_end' => $friEnd,
            'oh_sat_start' => $satStart,
            'oh_sat_end' => $satEnd,
            'oh_sun_start' => $sunStart,
            'oh_sun_end' => $sunEnd,
           
        );

        OpeningHour::create($form_data);
        return redirect('/admin/content');
        
    }

    public function update(Request $request){
        $oh = OpeningHour::find(1);
        $oh->update($request->all());

        return redirect('/admin/content')->with('opening_hours','Opening Hours Updated Successfuly!');
    }
}
