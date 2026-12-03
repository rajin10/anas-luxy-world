<?php

namespace App\Http\Controllers\Auth;

use App\Core\ShoppingCart\Facades\Cart;
use App\Http\Controllers\Controller;
use App\Models\CartInfo;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Session;
use Throwable;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except(['logout', 'superLogin']);
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function login(Request $request)
    // {
    //     $input = $request->all();

    //     $this->validate($request, [
    //         'username' => 'required',
    //         'password' => 'required',
    //     ]);

    //     // $fieldType = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

    //     if(auth()->attempt(array('phone' => $input['username'], 'password' => $input['password'])))
    //     {
    //         if (Auth::user()->role_id == 1) {
    //             Auth::logout();
    //               notify()->error("Username and password not match.", "Wrong");
    //         return back();
    //         }

    //         # Send SMS - Hridoy
    //         $msg = "Your have logged in successfully.\nStay with Eureka Avenue.\nThank you.";
    //         $uname = 'sunshine.com.bd@gmail.com';
    //         $upassword = "01714044180";
    //         $to = auth()->user()->phone;

    //         // Construct the URL with the parameters
    //         $url = "https://smsplus.sslwireless.com/api/v3/send-sms?" . http_build_query([
    //             "api_token" => "kzgohm6e-ibzg6yrh-potoh793-ecd5f90k-oi2qgqsm",
    //             "sid" => "EUREKAAVEOTP",
    //             "csms_id" => time(),
    //             "msisdn" => $to,
    //             "sms" => $msg
    //         ]);

    //         // Initialize cURL
    //         $curl = curl_init();

    //         // Set cURL options
    //         curl_setopt_array($curl, array(
    //             CURLOPT_URL => $url,
    //             CURLOPT_RETURNTRANSFER => true,
    //             CURLOPT_ENCODING => "",
    //             CURLOPT_MAXREDIRS => 10,
    //             CURLOPT_TIMEOUT => 30,
    //             CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    //             CURLOPT_CUSTOMREQUEST => "GET",
    //             CURLOPT_SSL_VERIFYHOST => 0,  // Disable SSL verification (for testing purposes)
    //             CURLOPT_SSL_VERIFYPEER => 0,  // Disable SSL peer verification
    //             CURLOPT_HTTPHEADER => array(
    //                 "cache-control: no-cache",
    //                 "content-type: application/json"
    //             ),
    //         ));

    //         // Execute the request and capture the response
    //         $response = curl_exec($curl);

    //         // Capture any cURL errors
    //         $err = curl_error($curl);

    //         // Close cURL
    //         curl_close($curl);

    //         // Check for errors
    //         // if ($err) {
    //         //     echo "cURL Error: " . $err;
    //         // } else {
    //         //     echo "API Response: " . $response;
    //         // }

    //         $this->cartadd();
    //           return redirect(Session::get('link'));

    //     }elseif(auth()->attempt(array('username' => $input['username'], 'password' => $input['password'])))
    //     {
    //         if (Auth::user()->role_id == 1) {
    //              Auth::logout();
    //                notify()->error("Username and password not match.", "Wrong");
    //         return back();
    //         }
    //          $this->cartadd();
    //         return redirect(Session::get('link'));

    //     }elseif(auth()->attempt(array('email' => $input['username'], 'password' => $input['password'])))
    //     {
    //         if (Auth::user()->role_id == 1) {
    //              Auth::logout();
    //                notify()->error("Username and password not match.", "Wrong");
    //         return back();
    //         }
    //          $this->cartadd();
    //         return redirect(Session::get('link'));

    //     }else{
    //         notify()->error("Username and password not match.", "Wrong");
    //         return back();
    //     }

    // }
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $input = $request->username;
        $password = $request->password;

        // Try login by phone, username, or email
        $loginFields = ['phone', 'username', 'email'];

        foreach ($loginFields as $field) {

            if (Auth::guard('web')->attempt([$field => $input, 'password' => $password])) {
                // dd($field);
                // Successful login, redirect to home or previous page
                return redirect(Session::get('link', '/'));
            }
        }

        // Failed login
        return back()->withErrors(['username' => 'Username and password not match.']);
    }

    public function cartadd()
    {
        $carts = CartInfo::where('user_id', auth()->id())->get();

        foreach ($carts as $cart) {
            $product = Product::find($cart->product_id);
            Cart::add([
                'id' => $product->id,
                'name' => $product->title,

                'qty' => $cart->qty,
                'price' => $cart->price,
                'weight' => $product->user_id,
                'options' => [
                    'slug' => $product->slug,
                    'image' => $product->image,
                    'attributes' => $cart->attr ?? null,
                    'color' => $cart->color ?? null,
                    'vendor' => $product->user_id,
                    'seller' => $product->user->name,
                ],

            ]);
        }
    }

    public function superLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $identifier = $credentials['username'];
        $user = User::query()
            ->where(function ($query) use ($identifier) {
                $query->where('phone', $identifier)
                    ->orWhere('username', $identifier)
                    ->orWhereRaw('LOWER(email) = ?', [strtolower($identifier)]);
            })
            ->first();

        if (
            ! $user ||
            ! $user->isAdmin() ||
            ! $user->status ||
            ! $user->is_approved ||
            ! Hash::check($credentials['password'], $user->password)
        ) {
            return back()
                ->withErrors(['username' => 'The provided credentials are invalid.'])
                ->onlyInput('username');
        }

        Auth::guard('web')->login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended('/admin/dashboard');
    }

    public function handleFacebookCallback()
    {

        try {
            $user = Socialite::driver('facebook')->user();
        } catch (Throwable $th) {
            throw $th;
        }
        $login = User::where('facebook_id', $user->getId())->first();
        if (! $login) {
            User::create([
                'name' => $user->getName(),
                'email' => $user->getEmail(),
                'facebook_id' => $user->getId(),
            ]);
        }
        if (Auth::loginUsingId($login->id)) {
            return redirect()->intended('/');
        }
    }
}
