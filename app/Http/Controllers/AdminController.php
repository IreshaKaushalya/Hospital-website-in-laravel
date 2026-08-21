<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\News;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;
use App\Models\prescription;
use App\Models\Pharmacy;
use Illuminate\Support\Facades\Notification;
use App\Notifications\SendEmailNotification;

use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // ==========================================
    // DOCTORS SECTION
    // ==========================================

    public function addview()
    {
        if (Auth::id()) {
            if (Auth::user()->usertype == 1) {
                return view('admin.add_doctor');
            }
            return redirect()->back();
        }
        return redirect('login');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:doctors,name',
            'number' => [
                'required',
                'string',
                'regex:/^(?:0|\+94)?[1-9][0-9]{8}$/',
                'not_regex:/^0+$/',
                'unique:doctors,number',
            ],
            'speciality' => 'required|string|not_in:-----Select-----',
            'room' => 'required|string|max:50',
            'file' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'name.required' => 'Please enter the doctor\'s full name.',
            'name.unique' => 'A doctor with this name is already registered in the system.',
            'number.required' => 'Please enter the contact phone number.',
            'number.regex' => 'Please enter a valid phone number (e.g. 0771234567 or +94771234567). Dummy numbers like 000000 are not permitted.',
            'number.not_regex' => 'Phone number cannot be all zeros.',
            'number.unique' => 'This phone number is already registered for another doctor.',
            'speciality.required' => 'Please select a medical speciality.',
            'speciality.not_in' => 'Please select a valid medical speciality from the list.',
            'room.required' => 'Please enter the room number.',
            'file.required' => 'Please upload a doctor profile photo.',
            'file.image' => 'The uploaded file must be a valid image.',
            'file.mimes' => 'The image must be a file of type: jpeg, png, jpg, webp.',
            'file.max' => 'The image size must not exceed 2MB.',
        ]);

        $doctor = new Doctor;

        if ($request->hasFile('file')) {
            $image = $request->file('file');
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('doctorimage'), $imagename);
            $doctor->image = $imagename;
        }

        $doctor->name = $request->name;
        $doctor->number = $request->number;
        $doctor->room = $request->room;
        $doctor->speciality = $request->speciality;
        $doctor->save();

        return redirect()->back()->with('message', 'Doctor added successfully!');
    }

    public function showdoctor()
    {
        $data = Doctor::latest()->get();
        return view('admin.showdoctor', compact('data'));
    }

    public function deletedoctor($id)
    {
        $data = Doctor::find($id);
        if ($data) {
            $data->delete();
            return redirect()->back()->with('message', 'Doctor deleted successfully!');
        }
        return redirect()->back()->with('error', 'Doctor not found.');
    }

    public function updatedoctor($id)
    {
        $data = Doctor::find($id);
        if (!$data) {
            return redirect('showdoctor')->with('error', 'Doctor not found.');
        }
        return view('admin.update_doctor', compact('data'));
    }

    public function editdoctor(Request $request, $id)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('doctors', 'name')->ignore($id),
            ],
            'number' => [
                'required',
                'string',
                'regex:/^(?:0|\+94)?[1-9][0-9]{8}$/',
                'not_regex:/^0+$/',
                Rule::unique('doctors', 'number')->ignore($id),
            ],
            'speciality' => 'required|string|not_in:-----Select-----',
            'room' => 'required|string|max:50',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'name.required' => 'Please enter the doctor\'s full name.',
            'name.unique' => 'Another doctor with this name is already registered.',
            'number.required' => 'Please enter the contact phone number.',
            'number.regex' => 'Please enter a valid phone number (e.g. 0771234567 or +94771234567). Dummy numbers like 000000 are not permitted.',
            'number.not_regex' => 'Phone number cannot be all zeros.',
            'number.unique' => 'This phone number is already assigned to another doctor.',
            'speciality.required' => 'Please select a medical speciality.',
            'speciality.not_in' => 'Please select a valid medical speciality from the list.',
            'room.required' => 'Please enter the room number.',
            'file.image' => 'The uploaded file must be a valid image.',
            'file.max' => 'The image size must not exceed 2MB.',
        ]);

        $doctor = Doctor::find($id);
        if (!$doctor) {
            return redirect('showdoctor')->with('error', 'Doctor not found.');
        }

        $doctor->name = $request->name;
        $doctor->number = $request->number;
        $doctor->speciality = $request->speciality;
        $doctor->room = $request->room;

        if ($request->hasFile('file')) {
            $image = $request->file('file');
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('doctorimage'), $imagename);
            $doctor->image = $imagename;
        }

        $doctor->save();

        return redirect()->back()->with('message', 'Doctor details updated successfully!');
    }

    // ==========================================
    // APPOINTMENTS SECTION
    // ==========================================

    public function showappointment()
    {
        if (Auth::id()) {
            if (Auth::user()->usertype == 1) {
                $data = Appointment::latest()->get();
                return view('admin.showappointment', compact('data'));
            }
            return redirect()->back();
        }
        return redirect('login');
    }

    public function approved($id)
    {
        $data = Appointment::find($id);
        if ($data) {
            $data->status = 'approved';
            $data->save();
            return redirect()->back()->with('message', 'Appointment approved successfully!');
        }
        return redirect()->back()->with('error', 'Appointment not found.');
    }

    public function canceled($id)
    {
        $data = Appointment::find($id);
        if ($data) {
            $data->status = 'canceled';
            $data->save();
            return redirect()->back()->with('message', 'Appointment canceled.');
        }
        return redirect()->back()->with('error', 'Appointment not found.');
    }

    public function emailview($id)
    {
        $data = Appointment::find($id);
        if (!$data) {
            return redirect('showappointment')->with('error', 'Appointment not found.');
        }
        return view('admin.email_view', compact('data'));
    }

    public function sendemail(Request $request, $id)
    {
        $request->validate([
            'greeting' => 'required|string|max:255',
            'body' => 'required|string',
            'actiontext' => 'required|string|max:255',
            'actionurl' => 'required|url',
            'endpart' => 'required|string|max:255',
        ], [
            'greeting.required' => 'Please provide a greeting for the email.',
            'body.required' => 'Please provide the email body content.',
            'actiontext.required' => 'Please provide the button action text.',
            'actionurl.required' => 'Please enter a valid action URL (including https://).',
            'actionurl.url' => 'The action URL format is invalid.',
            'endpart.required' => 'Please provide a closing footer/salutation.',
        ]);

        $data = Appointment::find($id);
        if (!$data) {
            return redirect('showappointment')->with('error', 'Appointment not found.');
        }

        $details = [
            'greeting' => $request->greeting,
            'body' => $request->body,
            'actiontext' => $request->actiontext,
            'actionurl' => $request->actionurl,
            'endpart' => $request->endpart,
        ];

        Notification::send($data, new SendEmailNotification($details));

        return redirect()->back()->with('message', 'Email notification sent successfully!');
    }

    // ==========================================
    // NEWS SECTION
    // ==========================================

    public function addnews()
    {
        return view('admin.add_news');
    }

    public function upload1(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'adder' => 'required|string|max:100',
            'date' => 'required|date',
            'Hfile' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'title.required' => 'Please enter the news article title.',
            'category.required' => 'Please specify the news category.',
            'adder.required' => 'Please specify the author/editor name.',
            'date.required' => 'Please choose the publication date.',
            'Hfile.required' => 'Please upload the main news header image.',
            'Hfile.image' => 'The header image must be an image file.',
            'file.image' => 'The additional image must be an image file.',
        ]);

        $news = new News;

        if ($request->hasFile('Hfile')) {
            $Himage = $request->file('Hfile');
            $Himagename = time() . '_header.' . $Himage->getClientOriginalExtension();
            $Himage->move(public_path('newsimage'), $Himagename);
            $news->Himage = $Himagename;
        }

        if ($request->hasFile('file')) {
            $Aimage = $request->file('file');
            $Aimagename = time() . '_article.' . $Aimage->getClientOriginalExtension();
            $Aimage->move(public_path('Anewsimage'), $Aimagename);
            $news->Aimage = $Aimagename;
        } else {
            $news->Aimage = $news->Himage ?? '';
        }

        $news->category = $request->category;
        $news->title = $request->title;
        $news->adder = $request->adder;
        $news->date = $request->date;
        $news->save();

        return redirect()->back()->with('message', 'News article published successfully!');
    }

    public function shownews()
    {
        $Ndata = News::latest()->get();
        return view('admin.shownews', compact('Ndata'));
    }

    public function deletenews($id)
    {
        $Ndata = News::find($id);
        if ($Ndata) {
            $Ndata->delete();
            return redirect()->back()->with('message', 'News article deleted successfully!');
        }
        return redirect()->back()->with('error', 'News article not found.');
    }

    public function updatenews($id)
    {
        $Ndata = News::find($id);
        if (!$Ndata) {
            return redirect('shownews')->with('error', 'News article not found.');
        }
        return view('admin.update_news', compact('Ndata'));
    }

    public function editnews(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'adder' => 'required|string|max:100',
            'date' => 'required|date',
            'Hfile' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $news = News::find($id);
        if (!$news) {
            return redirect('shownews')->with('error', 'News article not found.');
        }

        $news->category = $request->category;
        $news->title = $request->title;
        $news->adder = $request->adder;
        $news->date = $request->date;

        if ($request->hasFile('Hfile')) {
            $Himage = $request->file('Hfile');
            $Himagename = time() . '_header.' . $Himage->getClientOriginalExtension();
            $Himage->move(public_path('newsimage'), $Himagename);
            $news->Himage = $Himagename;
        }

        if ($request->hasFile('file')) {
            $Aimage = $request->file('file');
            $Aimagename = time() . '_article.' . $Aimage->getClientOriginalExtension();
            $Aimage->move(public_path('Anewsimage'), $Aimagename);
            $news->Aimage = $Aimagename;
        }

        $news->save();

        return redirect()->back()->with('message', 'News article updated successfully!');
    }

    // ==========================================
    // PRESCRIPTIONS SECTION
    // ==========================================

    public function addprescription()
    {
        return view('admin.add_prescription');
    }

    public function uploadPrescription(Request $request)
    {
        $request->validate([
            'nic' => 'required|string|max:20',
            'name' => 'required|string|max:255',
            'Age' => 'required|numeric|min:0|max:150',
            'disease' => 'required|string|max:255',
            'medicine' => 'required|string',
            'date' => 'required|date',
        ], [
            'nic.required' => 'Please enter the patient\'s NIC number.',
            'name.required' => 'Please enter the patient\'s name.',
            'Age.required' => 'Please enter the patient\'s age.',
            'disease.required' => 'Please enter the diagnosed condition / illness.',
            'medicine.required' => 'Please prescribe the medicine & dosage instructions.',
            'date.required' => 'Please specify the prescription date.',
        ]);

        $prescription = new prescription;
        $prescription->date = $request->date;
        $prescription->nic = $request->nic;
        $prescription->name = $request->name;
        $prescription->Age = $request->Age;
        $prescription->disease = $request->disease;
        $prescription->medicine = $request->medicine;
        $prescription->save();

        return redirect()->back()->with('message', 'Prescription added successfully!');
    }

    public function showPrescription()
    {
        $data = prescription::latest()->get();
        return view('admin.showPrescription', compact('data'));
    }

    public function updatePrescription($id)
    {
        $data = prescription::find($id);
        if (!$data) {
            return redirect('showPrescription')->with('error', 'Prescription not found.');
        }
        return view('admin.update_prescription', compact('data'));
    }

    public function editprescription(Request $request, $id)
    {
        $request->validate([
            'nic' => 'required|string|max:20',
            'name' => 'required|string|max:255',
            'Age' => 'required|numeric|min:0|max:150',
            'disease' => 'required|string|max:255',
            'medicine' => 'required|string',
            'date' => 'required|date',
        ]);

        $prescription = prescription::find($id);
        if (!$prescription) {
            return redirect('showPrescription')->with('error', 'Prescription not found.');
        }

        $prescription->date = $request->date;
        $prescription->nic = $request->nic;
        $prescription->name = $request->name;
        $prescription->Age = $request->Age;
        $prescription->disease = $request->disease;
        $prescription->medicine = $request->medicine;
        $prescription->save();

        return redirect()->back()->with('message', 'Prescription updated successfully!');
    }

    // ==========================================
    // PHARMACY SECTION
    // ==========================================

    public function addpharmacy()
    {
        return view('admin.add_pharmacy');
    }

    public function uploadPharmacy(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'file' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'name.required' => 'Please enter the pharmacy/medicine name.',
            'phone.required' => 'Please enter the contact phone number.',
            'address.required' => 'Please enter the pharmacy address / location.',
            'file.required' => 'Please upload a photo.',
            'file.image' => 'The uploaded file must be an image.',
        ]);

        $pharmacy = new Pharmacy;

        if ($request->hasFile('file')) {
            $image = $request->file('file');
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('pharmacyimage'), $imagename);
            $pharmacy->image = $imagename;
        }

        $pharmacy->name = $request->name;
        $pharmacy->phone = $request->phone;
        $pharmacy->address = $request->address;
        $pharmacy->save();

        return redirect()->back()->with('message', 'Pharmacy item added successfully!');
    }

    public function showpharmacy()
    {
        $data = Pharmacy::latest()->get();
        return view('admin.showpharmacy', compact('data'));
    }

    public function deletePharmacy($id)
    {
        $data = Pharmacy::find($id);
        if ($data) {
            $data->delete();
            return redirect()->back()->with('message', 'Pharmacy record deleted successfully!');
        }
        return redirect()->back()->with('error', 'Pharmacy record not found.');
    }

    public function updatePharmacy($id)
    {
        $data = Pharmacy::find($id);
        if (!$data) {
            return redirect('showpharmacy')->with('error', 'Pharmacy record not found.');
        }
        return view('admin.update_pharmacy', compact('data'));
    }

    public function editPharmacy(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $pharmacy = Pharmacy::find($id);
        if (!$pharmacy) {
            return redirect('showpharmacy')->with('error', 'Pharmacy record not found.');
        }

        $pharmacy->name = $request->name;
        $pharmacy->phone = $request->phone;
        $pharmacy->address = $request->address;

        if ($request->hasFile('file')) {
            $image = $request->file('file');
            $imagename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('pharmacyimage'), $imagename);
            $pharmacy->image = $imagename;
        }

        $pharmacy->save();

        return redirect()->back()->with('message', 'Pharmacy details updated successfully!');
    }
}
