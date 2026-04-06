<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Models\Blog;
use App\Models\Enquiry;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Plan;
use App\Models\Review;
use App\Models\Service;
use App\Models\Job;
use App\Models\Career;
use App\Models\Testimonial;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::where('status', 1)->get();
        $blogs = Blog::where('status', 1)->get();
        $reviews = Review::where('status', 1)->get();
        $plans = Plan::where('status', 1)->orderBy('priority', 'asc')->get();
        $faqs = Faq::where('status', 1)->get();
        return view('frontend.index', compact('services', 'blogs', 'reviews', 'plans', 'faqs'));
    }
    public function testimonialPage()
    {
        $testimonials = Testimonial::where('status', 1)->latest()->get();

        return view('frontend.testimonial', compact('testimonials'));
    }
    public function careersPage()
    {
        $careers = Career::where('status', 1)->latest()->get();
        return view('frontend.careers', compact('careers'));
    }

    public function jobApply(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'required',
            'subject' => 'required',
            'resume'  => 'required|file|mimes:pdf,doc,docx|max:5120'
        ]);

        $resumeName = null;
        $filePath   = null;

        // Upload Resume
        if ($request->hasFile('resume')) {
            $resume     = $request->file('resume');
            $resumeName = time() . '_' . $resume->getClientOriginalName();
            $resume->move(public_path('resume'), $resumeName);
            $filePath = public_path('resume/' . $resumeName);
        }

        // Store in DB
        Job::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'subject' => $request->subject,
            'resume'  => $resumeName
        ]);

        // Notification
        storeNotification(
            'New jobs received',
            'You have received a new jobs',
            'jobs',
            1
        );

        // -------------------------------------------------------
        // Send email WITH resume attachment using SMTP
        // -------------------------------------------------------
        $to = "hr@intellectaqua.com";

        Mail::send([], [], function ($message) use ($request, $filePath, $resumeName, $to) {

            $message->to($to)
                ->from('sales@intellectaqua.com', 'Intellect Aqua')
                ->replyTo($request->email, $request->name)
                ->subject('New Job Application')
                ->text(
                    "New Job Application\n\n" .
                        "Name: {$request->name}\n" .
                        "Email: {$request->email}\n" .
                        "Phone: {$request->phone}\n" .
                        "Subject: {$request->subject}\n"
                );

            // Attach Resume
            if ($filePath && file_exists($filePath)) {
                $message->attach($filePath, [
                    'as' => $resumeName,
                ]);
            }
        });

        return response()->json([
            'status'  => 200,
            'message' => 'Application submitted successfully'
        ]);
    }

    public function blog(Request $request)
    {
        $blogs = Blog::where('status', 1)->get();
        return view('frontend.blog', compact('blogs'));
    }
    public function faq(Request $request)
    {

        $faqs = Faq::where('status', 1)->get();
        return view('frontend.faq', compact('faqs'));
    }

    public function landing(Request $request, $slug)
    {
        $page = Page::where('url_slug', $slug)->first();
        if (!$page) {
            abort(404);
        }
        $services = Service::where('status', 1)->get();
        return view('frontend.landing-pages.final-landingpage', compact('services', 'page'));
    }

    public function serviceDetail($slug)
    {

        $service = Service::where('url_slug', $slug)->firstOrFail();
        $ser_category = $service->name;
        $category = null;
        $category = strtolower(str_replace(' ', '', $ser_category));
        $pages = Page::where('status', 1)->whereRaw('LOWER(REPLACE(category, " ", "")) = ?', [$category])->get();
        return view('frontend.landing-pages.services-details', compact('service', 'pages'));
    }


    public function blogDetail($id)
    {
        try {
            $blogId = decrypt($id);
        } catch (\Exception $e) {
            abort(404);
        }
        $blog = Blog::findOrFail($blogId);
        $blogs = Blog::whereNotIn('id', [$blog->id])->where('status', 1)->latest()->get();
        return view('frontend.blog-detail', compact('blog', 'blogs'));
    }

    // public function enquiryStore(Request $request)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email|max:255',
    //         'phone' => 'required|digits_between:7,15',
    //         'message' => [
    //             'required',
    //             'min:5',
    //             'max:1000',
    //             'not_regex:/<[^>]*>/'
    //         ],
    //     ]);

    //     Enquiry::create([
    //         'name'    => $validated['name'],
    //         'email'   => $validated['email'],
    //         'phone'   => $validated['phone'],
    //         'message' => $validated['message'],
    //         'type' => $request->type,
    //     ]);

    //     storeNotification(
    //         'New Enquiry Received',
    //         'You have received a new enquiry',
    //         'enquiry',
    //         1
    //     );
    //     try {
    //         $to = "sales@intellectaqua.com"; // change admin email
    //         $subject = "New Enquiry Received";

    //         $messageBody = "
    //         <h2>New Enquiry</h2>
    //         <p><strong>Name:</strong> {$validated['name']}</p>
    //         <p><strong>Email:</strong> {$validated['email']}</p>
    //         <p><strong>Phone:</strong> {$validated['phone']}</p>
    //         <p><strong>Message:</strong> {$validated['message']}</p>
    //         <p><strong>Type:</strong> {$request->type}</p>
    //     ";

    //         $headers  = "MIME-Version: 1.0" . "\r\n";
    //         $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    //         $headers .= "From: Intellect Aqua <sales@intellectaqua.com>\r\n"; // must be valid domain email
    //         $headers .= "Reply-To: {$validated['email']}\r\n";

    //         mail($to, $subject, $messageBody, $headers);

    //         // ✅ AUTO REPLY TO USER
    //         $userSubject = "Thank You for Your Enquiry";

    //         $userMessage = "
    //         <p>Hi {$validated['name']},</p>
    //         <p>Thank you for contacting us. We have received your enquiry and will get back to you soon.</p>
    //         <br>
    //         <p><strong>Your Message:</strong></p>
    //         <p>{$validated['message']}</p>
    //     ";

    //         mail($validated['email'], $userSubject, $userMessage, $headers);
    //     } catch (\Throwable $e) {
    //         Log::error('Core Mail Error: ' . $e->getMessage());
    //     }
    //     try {
    //         $response = Http::timeout(10)->post('https://webbitech.com/api/form/submit', [
    //             'name'    => $validated['name'],
    //             'email'   => $validated['email'],
    //             'phone'   => $validated['phone'],
    //             'message' => $validated['message'],
    //             'type'    => $request->type,
    //             'project_type' => "dm",
    //         ]);
    //     } catch (\Throwable $e) {
    //         Log::error('Error sending enquiry: ' . $e->getMessage());
    //     }
    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Your enquiry has been submitted successfully!'
    //     ]);
    // }
    public function enquiryStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|digits_between:7,15',
            'message' => [
                'required',
                'min:5',
                'max:1000',
                'not_regex:/<[^>]*>/'
            ],
            'captcha' => 'required|numeric'
        ]);
        // Check math captcha
        if ((int)$request->captcha !== session('math_captcha')) {
            return response()->json([
                'status' => false,
                'errors' => [
                    'captcha' => ['Wrong answer']
                ]
            ], 422);
        }

        // clear captcha
        session()->forget('math_captcha');
        Enquiry::create([
            'name'    => $validated['name'],
            'email'   => $validated['email'],
            'phone'   => $validated['phone'],
            'message' => $validated['message'],
            'type'    => $request->type,
        ]);

        storeNotification(
            'New Enquiry Received',
            'You have received a new enquiry',
            'enquiry',
            1
        );

        try {
            $to = "sales@intellectaqua.com";

            // -------------------------------------------------------
            // ADMIN MAIL (SMTP)
            // -------------------------------------------------------
            Mail::send([], [], function ($message) use ($validated, $request, $to) {

                $message->to($to)
                    ->from('sales@intellectaqua.com', 'Intellect Aqua')
                    ->replyTo($validated['email'], $validated['name'])
                    ->subject('New Enquiry Received')
                    ->html("
                    <h2>New Enquiry</h2>
                    <p><strong>Name:</strong> {$validated['name']}</p>
                    <p><strong>Email:</strong> {$validated['email']}</p>
                    <p><strong>Phone:</strong> {$validated['phone']}</p>
                    <p><strong>Message:</strong> {$validated['message']}</p>
                    <p><strong>Type:</strong> {$request->type}</p>
                ");
            });

            // -------------------------------------------------------
            // AUTO REPLY TO USER (SMTP)
            // -------------------------------------------------------
            Mail::send([], [], function ($message) use ($validated) {

                $message->to($validated['email'])
                    ->from('sales@intellectaqua.com', 'Intellect Aqua')
                    ->subject('Thank You for Your Enquiry')
                    ->html("
                    <p>Hi {$validated['name']},</p>
                    <p>Thank you for contacting us. We have received your enquiry and will get back to you soon.</p>
                    <br>
                    <p><strong>Your Message:</strong></p>
                    <p>{$validated['message']}</p>
                ");
            });
        } catch (\Throwable $e) {
            Log::error('Mail Error: ' . $e->getMessage());
        }

        // -------------------------------------------------------
        // API CALL (UNCHANGED)
        // -------------------------------------------------------
        try {
            $response = Http::timeout(10)->post('https://webbitech.com/api/form/submit', [
                'name'    => $validated['name'],
                'email'   => $validated['email'],
                'phone'   => $validated['phone'],
                'message' => $validated['message'],
                'type'    => $request->type,
                'project_type' => "dm",
            ]);
        } catch (\Throwable $e) {
            Log::error('Error sending enquiry: ' . $e->getMessage());
        }

        return response()->json([
            'status' => true,
            'message' => 'Your enquiry has been submitted successfully!'
        ]);
    }
}
