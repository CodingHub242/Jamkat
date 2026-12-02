<?php
namespace App\Http\Controllers;


use App\Models\User;
use Faker\Factory as Faker;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use PDF;
use Redirect;


use Session;

class EventController extends Controller
{
   
   public function assistant(Request $request)/////////////SubUser Set Password
   {
        $email = $request->email;
        $password = password_hash($request->password,PASSWORD_DEFAULT);//hashed password

        $SetPass = DB::table('users')->where('email', $email)->update(['password' => $password]);

        $message = "Password Successfully Set";
        $redirectUrl = "https://expiry.codepps.online"; // URL to redirect to
        echo '<script type="text/javascript">
        alert("'.$message.'");
        window.location.href = "'.$redirectUrl.'";
        </script>';
   }
   
}
