<!-- resources/views/print-view.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print View</title>
    <style>
        /* Add any custom styles for printing */
        body {
            font-family: Arial, sans-serif;
        }
    </style>
    
</head>
<body>
 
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
</body>
</html>
