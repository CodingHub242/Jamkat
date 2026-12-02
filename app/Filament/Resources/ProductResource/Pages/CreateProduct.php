<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected static ?string $title = 'Add New Product';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if(!isset($data['serial'])){
            $data['serial'] = 'SNYHG'.$this->generateRandomLetters();
        }

        return $data;
    }

    public function generateRandomLetters() {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < 3; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    protected function beforeCreate(): void
    {
         $prod = Product::where('serial',$this->data['serial'])->first();

        if($prod)//exists
        {
            //Check if Has Role
            Notification::make()
            ->warning()
            ->title('Product Already Exists')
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
        ///Check if item is expired 
        //Alert Staff  
        if($this->record['expiry_date'] < date('Y-m-d'))
        {
            
            $up = DB::table('products')->where('id',$this->record['id'])->update(['status'=>'Expired']);
            
            //send sms expiry
            $admins = DB::table('users')->where('role_position', 'Staff')->inRandomOrder()->limit(3)->get();

            foreach($admins as $admin){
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
                        'message' => "Receiving this alert because ".$this->record['prod_name']." with serial number ".$this->record['serial']." has expired. Login to the admin panel to view full details",
                        'recipients' => [$admin->phone],
                        
                    ]),
                ]);
        
                $response = curl_exec($curl);
                curl_close($curl);
                
            }
            
             Notification::make()
                ->warning()
                ->title('Product has Expired')
                ->persistent()
                ->send();
        }
        
        // Runs after the form fields are saved to the database.
        //  Notification::make()
        //     ->success()
        //     ->title('New Product Successfully Added')
        //     ->persistent()
        //     ->send();
    }
}
