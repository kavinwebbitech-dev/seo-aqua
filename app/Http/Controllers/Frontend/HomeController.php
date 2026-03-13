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
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $ip = $request->ip();
        increaseWebsiteVisits($ip);
        $services = Service::where('status', 1)->get();
        $blogs = Blog::where('status', 1)->get();
        $reviews = Review::where('status', 1)->get();
        $plans = Plan::where('status', 1)->orderBy('priority', 'asc')->get();
        $faqs = Faq::where('status', 1)->get();
        return view('frontend.index', compact('services', 'blogs', 'reviews', 'plans', 'faqs'));
    }

    // public function jobApply(Request $request)
    // {
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email',
    //         'phone' => 'required',
    //         'subject' => 'required',
    //         'resume' => 'required|file|mimes:pdf,doc,docx|max:5120'
    //     ]);

    //     $resumeName = null;
    //     $filePath = null;

    //     if ($request->hasFile('resume')) {

    //         $resume = $request->file('resume');
    //         $resumeName = time() . '_' . $resume->getClientOriginalName();

    //         $resume->move(public_path('resume'), $resumeName);

    //         $filePath = public_path('resume/' . $resumeName);
    //     }

    //     Job::create([
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'phone' => $request->phone,
    //         'subject' => $request->subject,
    //         'resume' => $resumeName
    //     ]);

    //     storeNotification(
    //         'New jobs received',
    //         'You have received a new jobs',
    //         'jobs',
    //         1
    //     );

    //     $to = "kavinwebbitech@gmail.com";
    //     $subject = "New Job Application";

    //     $message = "New Job Application\n\n";
    //     $message .= "Name: " . $request->name . "\n";
    //     $message .= "Email: " . $request->email . "\n";
    //     $message .= "Phone: " . $request->phone . "\n";
    //     $message .= "Subject: " . $request->subject . "\n";

    //     $headers = "From: noreply@" . $_SERVER['APP_NAME'];

    //     @mail($to, $subject, $message, $headers);

    //     return response()->json([
    //         'status' => 200,
    //         'message' => 'Application submitted successfully'
    //     ]);
    // }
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
 
    if ($request->hasFile('resume')) {
        $resume     = $request->file('resume');
        $resumeName = time() . '_' . $resume->getClientOriginalName();
        $resume->move(public_path('resume'), $resumeName);
        $filePath = public_path('resume/' . $resumeName);
    }
 
    Job::create([
        'name'    => $request->name,
        'email'   => $request->email,
        'phone'   => $request->phone,
        'subject' => $request->subject,
        'resume'  => $resumeName
    ]);
 
    storeNotification(
        'New jobs received',
        'You have received a new jobs',
        'jobs',
        1
    );
 
    // -------------------------------------------------------
    // Send email WITH resume attachment using MIME
    // -------------------------------------------------------
    $to      = "hr@intellectaqua.com";
    $subject = "New Job Application";
    $appName = env('APP_NAME', 'noreply');
 
    $boundary = md5(uniqid(time()));
 
    // Headers
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "From: noreply@" . $appName . "\r\n";
    $headers .= "Content-Type: multipart/mixed; boundary=\"{$boundary}\"\r\n";
 
    // Body: plain text part
    $body  = "--{$boundary}\r\n";
    $body .= "Content-Type: text/plain; charset=UTF-8\r\n";
    $body .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
    $body .= "New Job Application\r\n\r\n";
    $body .= "Name: "    . $request->name    . "\r\n";
    $body .= "Email: "   . $request->email   . "\r\n";
    $body .= "Phone: "   . $request->phone   . "\r\n";
    $body .= "Subject: " . $request->subject . "\r\n";
    $body .= "\r\n";
 
    // Body: attachment part
    if ($filePath && file_exists($filePath)) {
        $fileData     = file_get_contents($filePath);
        $encodedFile  = chunk_split(base64_encode($fileData));
        $mimeType     = mime_content_type($filePath) ?: 'application/octet-stream';
 
        $body .= "--{$boundary}\r\n";
        $body .= "Content-Type: {$mimeType}; name=\"{$resumeName}\"\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n";
        $body .= "Content-Disposition: attachment; filename=\"{$resumeName}\"\r\n\r\n";
        $body .= $encodedFile . "\r\n";
    }
 
    $body .= "--{$boundary}--";
 
    mail($to, $subject, $body, $headers);   // removed @ so errors surface in logs
 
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

    public function serviceDetail($id)
    {
        try {
            $serviceId = decrypt($id);
        } catch (\Exception $e) {
            abort(404);
        }
        $service = Service::findOrFail($serviceId);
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
        ]);

        Enquiry::create([
            'name'    => $validated['name'],
            'email'   => $validated['email'],
            'phone'   => $validated['phone'],
            'message' => $validated['message'],
            'type' => $request->type,
        ]);

        storeNotification(
            'New Enquiry Received',
            'You have received a new enquiry',
            'enquiry',
            1
        );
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
