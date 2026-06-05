<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use Illuminate\Http\Request;
use App\Models\NoticeBoard;
use App\Models\DeskMsg;
use App\Models\ImageSlider;
use App\Models\HomePageIntro;
use App\Models\BestStudent;
use App\Models\ContectUs;
use App\Models\Event;
use App\Models\Faculty;
use App\Models\Fect;
use App\Models\Gallery;
use App\Models\GeneralSetting;
use App\Models\StudentRegistration;
use App\Models\Testmonial;
use App\Models\KeyValue;
use App\Models\Prospectus;
use App\Models\RazorPayPayment;
use Razorpay\Api\Api;

class WebsiteController extends Controller
{

    public function about()
    {
        return view('website.aboutus', ['about' => AboutUs::where(['page_name' => 'about'])->first()]);
    }
    public function academy_rule()
    {
        $data = KeyValue::where(['_key' => 'academy_rule'])->first();
        return view('website.academy-rule', ['academy_rule' =>  $data]);
    }
    public function academyCalender()
    {
        return view('website.calender', ['calender' => GeneralSetting::where('slug', 'academy-calender')->first()]);
    }

    public function academyTour()
    {
        return view('website.tour', ['tour' => GeneralSetting::where('slug', 'academy-tour')->first()]);
    }


    public function contectUs()
    {
        return view('website.contact');
    }

    public function contectUsStore(Request $request)
    {
        $input = $request->validate([

            'name'      => "required",
            'email'     => "nullable|email",
            'phone'     => "required|digits:10|numeric",
            'subject'   => "nullable",
            'msg'       => "required"

        ]);

        $input['ip'] = $request->ip();
        if (ContectUs::create($input))
            return redirect()->back()->with('success', 'Message Send Successfull. thank you.');

        return redirect()->back()->with('error', 'Oops!! something went wrong');
    }

    public function desk(DeskMsg $desk)
    {
        return view('website.desk', ['desk' => $desk]);
    }

    public function events()
    {
        return view('website.events', ['events' => Event::latest()->whereNotNull('publish')->get()]);
    }

    public function eventsShow(Event $event)
    {
        return view('website.events-single', ['event' => $event]);
    }

    public function faculty()
    {
        return view('website.faculty', ['facultys' => Faculty::latest()->paginate(6)]);
    }

    public function facultyShow(Faculty $faculty)
    {
        return view('website.facultyShow', ['faculty' => $faculty]);
    }

    public function gallery(Gallery $gallery)
    {
        return view('website.gallery', ['gallery' => $gallery]);
    }

    public function index()
    {
        $data['about']          = HomePageIntro::find(1);
        $data['bestStudents']   = BestStudent::latest()->whereNotNull('publish')->get();
        $data['events']         = Event::latest()->whereNotNull('publish')->get();
        $data['fects']          = Fect::latest()->get();
        $data['notices']        = NoticeBoard::where('is_publish', true)->latest()->take(4)->get();
        $data['sliders']        = ImageSlider::whereNotNull('publish')->orderBy('order', 'asc')->get();
        $data['testmonials']    = Testmonial::all();

        return view('website.index', $data);
    }

    public function noticeBoard()
    {
        return view('website.noticeBoard', ['notices' => NoticeBoard::where('is_publish', true)->latest()->get()]);
    }

    public function noticeBoardShow(NoticeBoard $notice)
    {
        $recentNotices = NoticeBoard::where('is_publish', true)
            ->where('id', '!=', $notice->id)
            ->latest()
            ->take(6)
            ->get();

        return view('website.noticeBoard-single', [
            'notice' => $notice,
            'recentNotices' => $recentNotices,
        ]);
    }

    public function prospectus()
    {
        return view('website.prospectus', ['prospectuses' => Prospectus::all()]);
    }


    public function registrationCreate()
    {
        return view('website.registration.registration');
    }

    public function registrationStore(Request $request)
    {
        $input = $request->validate([
            'classname'             => 'required',
            'phone'                 => 'required|digits:10|numeric',
            'email'                 => 'nullable|email',
            'firstname'             => 'required',
            'lastname'              => 'required',
            'fathername'            => 'required',
            'mothername'            => 'required',
            'address'               => 'required',
        ], [
            'classname.required'    => "Plaese Choose Class",
            'phone.required'        => "Phone number field is required",
            'email.required'        => "Email field is required",
            'firstname.required'    => "First name field is required",
            'lastname.required'     => "Last name field is required",
            'fathername.required'   => "Father name field is required",
            'mothername.required'   => "Mother name field is required",
            'address.required'      => "Address field is required",
        ]);
        try {
            if ($student = StudentRegistration::create($input)) {
                $api = new Api(env('RAZOR_PAY_API_KEY'), env('RAZOR_PAY_SECRET'));
                $order = $api->order->create(['receipt' => time(), 'amount' => 100, 'currency' => 'INR']);
                $data['student'] = $student;
                $data['order'] = $order;
                return view('website.registration.pay', $data);
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', "Something Went Wrong!!!");
        }
    }

    public function pay(Request $request)
    {

        $api = new Api(env('RAZOR_PAY_API_KEY'), env('RAZOR_PAY_SECRET'));
        $status = $api->payment->fetch($request->pay_id);

        $rz_status = RazorPayPayment::where('order_id', $status["id"])->first();

        if ($rz_status) {
            return redirect()->route('admission.registration')->with('error', "You Already Attemt,we will contacting you soon");
        }

        RazorPayPayment::create([
            'order_id'                  => $status["id"],
            'amount'                    => $status["amount"],
            'status'                    => $status["status"],
            'student_registration_id'   => $request->student_id
        ]);

        if ($status["status"] == "captured") {
            return redirect()->route('admission.registration')->with('success', "Thank you for your Registration. we will contacting you soon");
        } else {
            return redirect()->route('admission.registration')->with('error', "Payment failled, Please Try Again.");
        }
    }

    public function admissionProcess()
    {
        return view('website.admission.process', ['data' => GeneralSetting::where('slug', 'admission-process')->first()]);
    }

    public function feeStructure()
    {
        return view('website.admission.fee', ['data' => GeneralSetting::where('slug', 'fee-structure')->first()]);
    }

    public function studentInstruction()
    {
        return view('website.admission.instruction', ['data' => GeneralSetting::where('slug', 'student-instruction')->first()]);
    }
}
