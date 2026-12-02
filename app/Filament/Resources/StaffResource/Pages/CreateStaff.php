<?php

namespace App\Filament\Resources\StaffResource\Pages;

use App\Filament\Resources\StaffResource;
use Filament\Actions;
use App\Models\Staff;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Mail\SubEmail;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateStaff extends CreateRecord
{
    protected static string $resource = StaffResource::class;
    protected static ?string $title = "Add A New Staff";
    
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if(!isset($data['id'])){
            $data['id'] = auth()->user()->id;
        }

        return $data;
    }

    //  return Notification::make()
    //     ->success()
    //     ->title('User registered')
    //     ->body('The user has been created successfully.');

    protected function beforeCreate(): void
    {
         $user = Staff::where('email',$this->data['email'])->first();

        if($user)//exists
        {
            //Check if Has Role
            Notification::make()
            ->warning()
            ->title('Staff Already Exists')
            ->persistent()
            ->send();

           // $this->reset();
            $this->halt();
            
            
        }
        else
        {
            //nothing
        }
    }

    protected function afterCreate(): void
    {
        // Runs after the form fields are saved to the database.
        $user = DB::table('users')->where('id',$this->record['id'])->first();

        //dd($user);/////SET STAFF ROLE
        $role = DB::table('roles')->where('name', 'Staff')->first();
        if ($user) {
             $change = DB::table('model_has_roles')->where('model_id', $user->id)->first();

             if($change)
             {
                $changed = DB::table('model_has_roles')->where('model_id', $user->id)->update(['role_id' => $role->id]);
             }
             else
             {
                $changed = DB::table('model_has_roles')->insert(['role_id' => $role->id,'model_id'=> $this->record['id'],'model_type'=>'App\Models\User']);
             }  

        //dd($change);

         } else {
       
         }
        ///////////////////////////////////////////////////////////////

        //send email to set password
        //  $sub_mail_data = [
        //     'id'=>$this->record['id'],
        //     'from'=>'Shop Admin',
        //     'name' => $this->record['name'],
        //     'email'=>$this->record['email'],
        // ];
        
        // $apiPush = Mail::to($this->record['email'])->send(new SubEmail($sub_mail_data));
        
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
                'message' => "You have been assigned a Staff Position at Mikesh Shop. Follow this link to setup your password to manage the staff account. Link = https://expiry.codepps.online/api/v1/subpassword/".$this->record['id'],
                'recipients' => [$this->record['phone']],
                // When sending SMS to Nigerian recipients, specify the use_case field
                // 'use_case' => 'transactional'
            ]),
        ]);

        $response = curl_exec($curl);
        curl_close($curl);
        
        //dd($apiPush);

        //  $apiPush = Http::post('https://codepps.online/api/v1/SubMail', $sub_mail_data);

        // //return $apiPush;
        // if ($apiPush) {
                    
        // } else {
        //     // return response()->json([
        //     //     'error' => 'Failed to connect to the API',
        //     //     'status' => $response->status(),
        //     //     'body' => $response->body(),
        //     // ]);
        // }

         Notification::make()
            ->success()
            ->title('Staff has been successfully added')
            ->persistent()
            ->send();
    }
}
