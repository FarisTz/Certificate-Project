<!DOCTYPE html>
<html>
<head>
    <title>Certificate</title>
    <style>
        body {
            
            text-align: center;

            margin: 3%;
            

        }
        .certificate {

            height: 600px;
            padding: 10px;
            width: 90%;
            margin: 3%;

        }
        .certificate h1 {
            font-size: 34px;
            margin-bottom: 0;
        }
        .certificate h2 {
            font-size: 28px;
            margin: 5px 0;
        }
        .certificate h3 {
            font-size: 24px;
            color: #2c3e50;
        }
        .name {
            font-family:Verdana;
            font-size: 30px;
            font-weight: bold;
            margin: 20px 0;
            color: #2980b9;
        }
        .footer {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        .sign {
            width: 200px;
        }
    </style>
</head>
<body >
<div   class="certificate">
     <img src="{{ asset('backend/frame.png') }}"
         style="position:absolute; top:0; left:0; width:100%; height:90%; z-index:-1;">

        <img src="{{ asset('backend/logo.png') }}" alt="Logo" style="width:100px;height:auto;">
        <h1>THE ZANZIBAR SHIPPING CORPORATION</h1>
        <h2 style="font-family: Georgia, serif;">Certificate of Completion</h2>
        <h3>Practical Training Course</h3>

        <p>This is to certify that</p>
        <div  class="name">{{ $student->student_name }}</div>

        <p>
            Having attended and completed the practical training program on {{ App\Models\Course::find($student->course_id)->course_name }} <b>{{ \Carbon\Carbon::parse($student->start_date)->format('d F Y') }}</b>
            to <b>{{ \Carbon\Carbon::parse($student->end_date)->format('d F Y') }}</b>.
        </p>



        <div class="footer">

            <div class="sign">
                __________________<br>
                <br>
                Makame H. Makame<br>
                <i>Managing Director</i>
            </div>
            <div >
                <img style="width:70px;" src="{{ asset('backend/award.jpg') }}" alt="Award">
                 <p>SHIPCO/PTC/<b>{{ $student->id }}</b></p>
            </div>
            <div class="sign">
                __________________<br>
                <br>
                Saada Khali<br>
                <i>Training Officer</i>
            </div>

        </div>

</div>


</body>
<script>
    // Automatically print the certificate when the page loads
    window.print();
</script>
</html>
