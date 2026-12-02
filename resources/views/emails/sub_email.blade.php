<html>

<head>
    <style>

    </style>
</head>

<body>

    <div class="card">

        <div class="card-content"
            style="border-style: solid;
                border-color: coral;
                padding:40px;
                text-align:center;
                margin: auto;
                width: 100%;
                border: 3px solid green;
                padding: 10px;
                height:100%;">

            <h6>Mikesh Shop</h6>
            <h2 style="margin-top:-7px;">
                

            </h2>
            
            <h3 style="margin-top:-7px;">Hi, {{ $email['name'] }}</h3>

            <p style="color:#000;text-align:center;">{{ $email['from'] }} has assigned you a staff position to manage the Shop. Set your password by tapping on the button below and login at https://expiry.codepps.online to be able to manage this account.</p>
           
            <a href="{{url('https://expiry.codepps.online/api/v1/sub_password/'.$email['id'])}}" style="text-decoration-line:none;">
                <h4 style="margin-top:-7px;margin-left:35%;width:120px;text-align:center;padding:10px;text-decoration:none;border:1px solid gray;background:rgb(80, 167, 116);color:#fff;">Set Password</h4>
            </a>

            <p>
                For any help or assistance concerning your order, you can reach us on <a
                    style="color:green;text-decoration:none;"
                    href="mailTo:support@codepps.com">support@codepps.com<a /> OR
            </p>
            <h5 style="margin-top:-5px;"> Call Us: <a style="color:green;text-decoration:none;"
                    href="tel:233203568566">233203568566<a /></h5>

        </div>
    </div>

</body>

</html>
