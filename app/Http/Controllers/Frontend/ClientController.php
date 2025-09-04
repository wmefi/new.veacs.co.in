<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\LiveCmes;
use App\Models\ReportCmes;
use App\Models\Photos;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;

class ClientController extends Controller
{
    public function home()
    {
        return view('frontend.home');
    }

    public function aboutUs()
    {
        return view('frontend.aboutUs');
    }

    public function liveCmes()
    {
        $liveCmesRecs = LiveCmes::where(['visibility' => 'yes'])->get();
        return view('frontend.liveCmes', compact('liveCmesRecs'));
    }

    public function sevices()
    {
        return view('frontend.sevices');
    }

    public function photos()
    {
        $allPhotos = Photos::where(['visibility' => 'yes'])->get();
        return view('frontend.photos', compact('allPhotos'));
    }

    public function contactUs()
    {
        $contactRec = Contact::first();
        return view('frontend.contactUs', compact('contactRec'));
    }

    public function reportCmes($token)
    {
        $liveCmesRec = LiveCmes::select('id', 'token', 'cme_category')->where('token', $token)->first();
        $reportCmesData = ReportCmes::where([
            ['lcid', $liveCmesRec->id],
            ['status', '=', 'active']
        ])->get();
        return view('frontend.reportCmes', compact('liveCmesRec', 'reportCmesData'));
    }

    public function inquiry(Request $request)
    {
        $post = $request->all();
        $request->validate([
            'inquiry_name' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
            'inquiry_email' => 'required|email|max:255|unique:inquiry',
            'inquiry_subject' => 'required|string|max:255',
            'inquiry_contact_no' => 'required|numeric',
            'inquiry_message' => 'required|string',
            'captcha' => 'required',
        ], [
            'inquiry_name.required' => 'The Name field is required.',
            'inquiry_email.required' => 'The Email field is required.',
            'inquiry_email.unique' => 'The Email has already been taken.',
            'inquiry_subject.required' => 'The Subject field is required.',
            'inquiry_contact_no.required' => 'The Mobile No field is required.',
            'inquiry_contact_no.numeric' => 'The Mobile No field must be a number.',
            'inquiry_message.required' => 'The Message field is required.',
            'captcha.required' => 'The CAPTCHA field is required.',
        ]);

        $this->validateCaptcha($request);
        $post['token'] = strtoupper((string) Str::uuid());
        Inquiry::create($post);

        return redirect()->route('contactUs')->with('success', 'Inquiry details submitted successfully!');
    }

    protected function validateCaptcha(Request $request)
    {
        $request->validate([
            'captcha' => [
                'required',
                function ($attribute, $value, $fail) {
                    $sessionCaptcha = Session::get('captcha');
                    $expiresAt = Session::get('captcha_expires');

                    if (time() > strtotime($expiresAt)) {
                        $fail('The CAPTCHA field has expired.');
                        return;
                    }

                    if ($value !== $sessionCaptcha) {
                        $fail('The CAPTCHA field is Invalid.');
                        return;
                    }

                    Session::forget(['captcha', 'captcha_expires']);
                },
            ],
        ]);
    }

    public function generate()
    {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $captcha = '';
        for ($i = 0; $i < 6; $i++) {
            $captcha .= $characters[rand(0, strlen($characters) - 1)];
        }

        $expiresAt = now()->addMinutes(10);

        Session::put('captcha', $captcha);
        Session::put('captcha_expires', $expiresAt);

        $width = 200;
        $height = 50;
        $image = imagecreatetruecolor($width, $height);

        $bgColor1 = imagecolorallocate($image, rand(150, 255), rand(150, 255), rand(150, 255));
        $bgColor2 = imagecolorallocate($image, rand(150, 255), rand(150, 255), rand(150, 255));
        for ($i = 0; $i < $height; $i++) {
            $color = imagecolorallocatealpha(
                $image,
                255,
                191,
                0,
                0
            );
            imageline($image, 0, $i, $width, $i, $color);
        }

        for ($i = 0; $i < 200; $i++) {
            $noiseColor = imagecolorallocate($image, rand(100, 255), rand(100, 255), rand(100, 255));
            imagesetpixel($image, rand(0, $width), rand(0, $height), $noiseColor);
        }

        for ($i = 0; $i < 10; $i++) {
            $lineColor = imagecolorallocate($image, rand(100, 255), rand(100, 255), rand(100, 255));
            imageline($image, rand(0, $width), rand(0, $height), rand(0, $width), rand(0, $height), $lineColor);
        }

        for ($i = 0; $i < 5; $i++) {
            $arcColor = imagecolorallocate($image, rand(100, 255), rand(100, 255), rand(100, 255));
            imagearc($image, rand(0, $width), rand(0, $height), rand(50, 100), rand(50, 100), rand(0, 360), rand(0, 360), $arcColor);
        }

        $font = public_path('frontend/assets/captchafont/Arial.ttf');

        $x = 10;
        $y = 35;

        for ($i = 0; $i < strlen($captcha); $i++) {
            $char = $captcha[$i];
            $fontSize = rand(18, 24);
            $angle = rand(-20, 20);
            $textColor = imagecolorallocate($image, rand(0, 100), rand(0, 100), rand(0, 100));

            $yDistortion = $y + rand(-5, 5);
            imagettftext($image, $fontSize, $angle, $x, $yDistortion, $textColor, $font, $char);

            $x += 30;
        }

        imagefilter($image, IMG_FILTER_GAUSSIAN_BLUR);

        header('Content-Type: image/png');
        imagepng($image);
        imagedestroy($image);
    }
}
