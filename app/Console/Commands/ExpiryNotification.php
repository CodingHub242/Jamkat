<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpiryNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:expiry-notification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notify staff workers on expired items';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expired = DB::table('products')->where('expiry_date', '<', date('Y-m-d'))->get();
        $admins = DB::table('users')->where('role_position', 'Staff')->inRandomOrder()->limit(3)->get();
        if($expired->count() > 0) {
            
            foreach($admins as $admin)
            {
                ///Send SMS to admins that products are expiring
                $curl = curl_init();
    
                curl_setopt_array($curl, [
                    CURLOPT_URL => 'https://sms.arkesel.com/api/v2/sms/send',
                    CURLOPT_HTTPHEADER => ['api-key: ZFRDQVFUVlZyQ0t1c3NsRllNc1U'],
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => http_build_query([
                        'sender' => 'ExpiryNote',
                        'message' => "Receiving this alert because 'Some Products In The Shop Are Expired' Login to the admin panel to view full details",
                        'recipients' => [$admin->phone],
                        // When sending SMS to Nigerian recipients, specify the use_case field
                        // 'use_case' => 'transactional'
                    ]),
                ]);
    
                $response = curl_exec($curl);
                curl_close($curl);
                //echo $response;
    
                //Send emails to admins that products are expiring
            }
            
        }
        else
        {
            //do nothing wait another day
        }
    }
}
