<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use Illuminate\Http\Request;
use App\Models\AcademyMenu;
use App\Models\Administration;
use App\Models\MandatoryDisclosures;
use App\Models\NoticeBoard;
use App\Models\ImageSlider;
use App\Models\HomePageIntro;
use App\Models\BestStudent;
use App\Models\ContectUs;
use App\Models\Event;
use App\Models\Fact;
use App\Models\Gallery;
use App\Models\AdmissionMenu;
use App\Models\StudentRegistration;
use App\Models\Testimonial;
use App\Models\RazorPayPayment;
use Razorpay\Api\Api;

class WebsiteController extends Controller
{

    public function about()
    {
        return view('website.about-us', [
            'about'        => AboutUs::where(['page_name' => 'about'])->first(),
            'testimonials' => Testimonial::all(),
        ]);
    }
    public function academy_rule()
    {
        $data = AcademyMenu::where('menu', 'academy-rule')->firstOrFail();
        return view('website.academy-rule', ['academy_rule' => $data]);
    }
    public function academyCalender()
    {
        $data = AcademyMenu::where('menu', 'academy-calendar')->firstOrFail();
        return view('website.calender', ['calender' => $data]);
    }

    public function facility()
    {
        $data = AcademyMenu::where('menu', 'facility')->firstOrFail();
        return view('website.facility', ['facility' => $data]);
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
        $data = AcademyMenu::where('menu', 'faculty')->firstOrFail();
        return view('website.faculty', ['faculty' => $data]);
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
        $data['facts']          = Fact::latest()->get();
        $data['notices']        = NoticeBoard::where('is_publish', true)->latest()->take(4)->get();
        $data['sliders']        = ImageSlider::whereNotNull('publish')->orderBy('order', 'asc')->get();
        $data['testimonials']    = Testimonial::all();
        $data['chairman']       = Administration::where('title', 'chairman')->first();
        $data['director']       = Administration::where('title', 'director')->first();
        $data['principal']      = Administration::where('title', 'principal')->first();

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

    public function mandatoryDisclosures()
    {
        return view('website.mandatory-disclosures', [
            'disclosures' => MandatoryDisclosures::where('is_publish', true)->latest()->get(),
        ]);
    }

    public function mandatoryDisclosuresShow(MandatoryDisclosures $disclosure)
    {
        $recentDisclosures = MandatoryDisclosures::where('is_publish', true)
            ->where('id', '!=', $disclosure->id)
            ->latest()
            ->take(6)
            ->get();

        return view('website.mandatory-disclosures-single', [
            'disclosure' => $disclosure,
            'recentDisclosures' => $recentDisclosures,
        ]);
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
        return view('website.admission.process', ['data' => AdmissionMenu::where('menu', 'admission-process')->first()]);
    }

    public function studentInstruction()
    {
        return view('website.admission.instruction', ['data' => AdmissionMenu::where('menu', 'student-instruction')->first()]);
    }

    public function chairmanDesk()
    {
        $data = Administration::where('title', 'chairman')->firstOrFail();
        return view('website.chairman-desk', ['chairman' => $data]);
    }

    public function directorDesk()
    {
        $data = Administration::where('title', 'director')->firstOrFail();
        return view('website.director-desk', ['director' => $data]);
    }

    public function principalDesk()
    {
        $data = Administration::where('title', 'principal')->firstOrFail();
        return view('website.principal-desk', ['principal' => $data]);
    }
}
