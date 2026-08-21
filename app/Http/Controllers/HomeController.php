<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use App\Models\User;

use App\Models\Doctor;

use App\Models\Contact;

use App\Models\Appointment;

use App\Models\prescription;

use App\Models\News;

use App\Models\Pharmacy;

class HomeController extends Controller
{
      public function redirect()
    {
        if (Auth::id()) {
            if (Auth::user()->usertype == '0' || Auth::user()->usertype == 0) {
                $doctor = Doctor::all();
                return view('user.home', compact('doctor'));
            } else {
                $totalDoctors = Doctor::count();
                $totalAppointments = Appointment::count();
                $pendingAppointments = Appointment::where('status', 'in progress')->orWhereNull('status')->count();
                $totalPrescriptions = prescription::count();
                $recentAppointments = Appointment::latest()->take(5)->get();
                $doctors = Doctor::latest()->take(5)->get();

                return view('admin.home', compact(
                    'totalDoctors',
                    'totalAppointments',
                    'pendingAppointments',
                    'totalPrescriptions',
                    'recentAppointments',
                    'doctors'
                ));
            }
        } else {
            return redirect('login');
        }
    }
    public function index()
    {
        if(Auth::id())
        {
            return redirect('home');
        }
        else
        {
            $doctor = doctor::all();

            return view('user.home',compact('doctor'));
        }
    }

    
    public function appointment(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in to book an appointment.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'nic' => ['required', 'string', 'regex:/^(?:[0-9]{9}[vVxX]|[0-9]{12})$/'],
            'email' => 'required|email|max:255',
            'date' => 'required|date|after_or_equal:today',
            'doctor' => 'required|string|not_in:---select doctor---,-----Select-----',
            'number' => [
                'required',
                'string',
                'regex:/^(?:0|\+94)?[1-9][0-9]{8}$/',
                'not_regex:/^0+$/',
            ],
            'message' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'Please enter your full name.',
            'nic.required' => 'Please enter your National Identity Card (NIC) number.',
            'nic.regex' => 'Please enter a valid NIC number (e.g. 951234567V or 199512345678).',
            'email.required' => 'Please provide an email address.',
            'email.email' => 'Please enter a valid email address.',
            'date.required' => 'Please select an appointment date.',
            'date.after_or_equal' => 'Appointment date cannot be in the past.',
            'doctor.required' => 'Please select a specialist doctor.',
            'doctor.not_in' => 'Please select a valid doctor from the list.',
            'number.required' => 'Please enter your contact phone number.',
            'number.regex' => 'Please enter a valid 10-digit phone number (e.g., 0771234567 or +94771234567). Dummy numbers like 000000 are not permitted.',
            'number.not_regex' => 'Phone number cannot be all zeros.',
        ]);

        $data = new Appointment;
        $data->name = $request->name;
        $data->nic = $request->nic;
        $data->email = $request->email;
        $data->date = $request->date;
        $data->phone = $request->number;
        $data->doctor = $request->doctor;
        $data->message = $request->message ?? 'General Consultation';
        $data->status = 'In progress';
        $data->user_id = Auth::user()->id;
        $data->save();

        return redirect()->back()->with('message', 'Appointment request submitted successfully! Our hospital team will contact you shortly to confirm your booking.');
    }


   public function myappointment()
   {

        if(Auth::id())
        { 
            if(Auth::user()->usertype==0)
            {

            $userid=Auth::user()->id;

        $appoint=appointment::where('user_id',$userid)->get();

         return view('user.my_appointment',compact('appoint'));   

            }
            else
            {
                return redirect()->back();
            }

        }
         else
          {

            return redirect('login');
          }
           
   }




  public function mypriscription()
   {

        if(Auth::id())
        { 
            if(Auth::user()->usertype==0)
            {

            $userid=Auth::user()->nic;

            $prescription=prescription::where('nic',$userid)->get();

            return view('user.my_prescription',compact('prescription'));   

            }
            else
            {
                return redirect()->back();
            }

        }
         else
          {

            return redirect('login');
          }
           
   }





      public function cancel_appoint($id)
      {
        $data=appointment::find($id);

        $data->delete();

        return redirect()->back();
      }




      public function index1()
      {
        $pharmacy = pharmacy::all();

            return view('user.about',compact('pharmacy'));
        
      }
      



 public function doctor_details()
      {
        $doctor = doctor::all();

            return view('user.doctor_details',compact('doctor'));
        
      }

      
 public function news_details()
 {
    $news_details = news::all();

            return view('user.news_details',compact('news_details'));
   
 }

     public function index3()
      {
        if(Auth::id())
        {
            $news = news::all();

            return view('user.news',compact('news'));
        }
        else
        {
             $news = news::all();

            return view('user.news',compact('news'));   
        }
      }


    public function prescription()
    {
        $prescription = prescription::all();

        return view('user.prescription',compact('prescription'));

    }


    public function contact(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'subject' => 'required|string|max:255',
                'message' => 'required|string|max:2000',
            ], [
                'name.required' => 'Please enter your full name.',
                'email.required' => 'Please provide your email address.',
                'email.email' => 'Please enter a valid email address.',
                'subject.required' => 'Please enter the subject of your inquiry.',
                'message.required' => 'Please enter your message.',
            ]);

            $data = new Contact;
            $data->name = $request->name;
            $data->email = $request->email;
            $data->subject = $request->subject;
            $data->message = $request->message;
            $data->save();

            return redirect()->back()->with('message', 'Thank you for reaching out! Your message has been sent successfully. Our support team will get back to you shortly.');
        }

        return view('user.contact');
    }
    
   

      
}
  