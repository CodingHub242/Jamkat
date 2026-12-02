@php 
use App\Models\User;

foreach($SubPass as $detail)
{
    $det = User::where('id',$detail->id)->get();

    foreach($det as $d){
        if($d['password'] != '')
        {
            $stat = 'new';

            $disable = true; // or false
            $disabledAttribute = $disable ? 'disabled' : '';

            echo "<script>alert('You have already set a password for this account');</script>";
        }
        else{
            $stat = '';

            $disable = false; // or false
            $disabledAttribute = $disable ? 'disabled' : '';
        }
    }
}
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mikesh | Shop</title>
    @notifyCss
    <!-- Bootstrap CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
   
    <div class="mx-auto mt-10 ">

        <div class="bg-white p-6 rounded shadow-lg  lg:!w-[50%]  mx-auto">
            <div class=" mb-4">
                
            </div>
            <h2 class="text-4xl font-bold mb-4">Set Password</h2>
            <form id="SubForm" action="{{ url('admin/sub_changes') }}">
                @csrf
                <div class="mb-4" >
                    <label for="custemail" class="block text-gray-700 font-bold mb-2">Email : </label>
                    <input type="text" id="custemail" disabled name="custemail" class="w-full  border-gray-300 border-2 rounded p-3" value="{{$d['email']}}" style="color:darkgray;">
                </div>

                <div class="mb-4" >
                    <label for="custphone" class="block text-gray-700 font-bold mb-2">Password : </label>
                    <input type="password" id="password" name="password" <?php echo $disabledAttribute; ?> class="w-full  border-gray-300 border-2 rounded p-3" required>
                </div>

                <div class="mb-4" >
                    <label for="custphone" class="block text-gray-700 font-bold mb-2">Confirm Password : </label>
                    <input type="password" id="cpassword" name="cpassword" <?php echo $disabledAttribute; ?> class="w-full  border-gray-300 border-2 rounded p-3" required onkeyup="CheckMatch()">
                    <span id="err" style="color:maroon;"></span>
                    <span id="right" style="color:green;"></span>
                </div>

               <input type="hidden" name="email" value="{{$d['email']}}">

               

                <button style="border: 1px solid gray;background: beige;color:#000;" <?php echo $disabledAttribute; ?> onclick="CheckPass()" class="btn bg-blue-500 text-white px-4 py-2 rounded">Proceed</button>
            </form>
        </div>
    </div>
    <x-notify::notify />
    @notifyJs

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        function CheckMatch()
        {
            const pass = $('#password').val();
            const cpass = $('#cpassword').val();

            if(pass!='')
            {
                if(cpass!=pass)
                {
                    $('#err').html('Passwords Not Matching');
                    $('#right').html('');
                }
                else
                {
                    $('#err').html('');
                    $('#right').html('Passwords Matched');

                    setTimeout(() => {
                        $('#right').html('');
                    }, 1200);
                }
            }
            
        }
        function CheckPass()
        {
            const pass = $('#password').val();
            const cpass = $('#cpassword').val();
            if(pass=="")
            {
                alert("Password is required");
            }
            else if(cpass=="")
            {
                alert("Please Confirm Password");
            }
            else if(cpass!=pass)
            {
                alert("Passwords are not matching");
            }
            else{
                document.getElementById('SubForm').submit();
            }
        }
    </script>
   
</body>

</html>
