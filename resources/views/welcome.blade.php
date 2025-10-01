<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <style>
            button{
                align:center;
                margin: 500px 0  200px 500px ;
                width: 300px;
                height: 50px;

            }
        </style>
    </head>

    <body>
       

        <button id="increment-button">Token</button>

    <script>

             $(document).ready(function() {
                //  var number = 0;
                //  $('#increment-button').click(function(){
              // Ensure 'token' is the correct route name
             
              
               $('#increment-button').on('click', function() {
                var printUrl = "{{ route('print1') }}";
               var printWindow = window.open(printUrl, '_blank');
                        incrementCounter();
                        window.print();
                    });
         });
    //  });
        
     </script>
    </body>
</html>
