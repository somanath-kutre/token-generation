<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Number</title>
    <style>
         @media print {
            @page {
                size: 100mm auto;
                margin: 0;
                align:center;
                margin: 10px 150px;
                width:100mm;
                height: 300mm;
            }
            body {
                justify-content: center;
                align-items: center;
                width: 100mm;
                margin: 5mm;
                padding: 0;
                box-sizing: border-box;
            }
            h1 {
              width: 200px;
              height: 200px;
              background-color: #f0f0f0;
              margin: 50px;
              box-shadow: 10px 10px 15px rgba(0, 0, 0, 0.3); 

                justify-content: center;
                width: 100%;
                margin-left: 80px;
                font-size: 200px; /* Adjust font size as needed */
                line-height: 1.2; /* Adjust line height as needed */
            }
        }

        h1{
            height: 50%;
            margin: 10px;
           
            justify-content: center; /* Center horizontally */
            align-items: center; /* Center vertically */
            font-size: 24px; /* Adjust this value to make the font size bigger */
            text-align: center; /* Center text */
            font-size: 200px;
        }   
    </style>
</head>
<body>
    <div>
        <div style="width: 100%; display: flex; flex-direction: row">
            <div style="width: 25%">
              <img
                src="https://app.drsnshettihospital.com/img/logo.jpeg"
                alt=""
                style="width: 80%; margin-top: 25px"/>
             <p style="margin-top: 2px;" class="bold">KMC Reg. No. 21465</p>
            </div>
            <div style="width: 75%">
              <div style="margin-left: 10px">
                <p class="bold title">ASHWINI HOSPITAL</p>
                <hr style="border-bottom: 1px solid #000000; margin-top: -20px" />
                <p
                  style="
                    margin-top: -5px;
                    letter-spacing: 0.1em;
                    line-height: 1.5em;
                  "
                >
                  1264, Shivsagar Arcade, Ground Floor, Ramling Khind, <br />
                  BELAGAVI - 590 001 Ph: 0831 2429214, 2408357
                </p>
                
              </div>
            </div>
          </div>

          <h1> {{ $currentNumber }}</h1>
    </div>
    
    <script>



        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>