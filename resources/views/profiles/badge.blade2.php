<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brevity Anderson</title>
    <link rel="stylesheet" href="{{asset('pass.css')}}">
    {{-- <link href='http://fonts.googleapis.com/css?family=Merriweather' rel='stylesheet' type='text/css'> --}}
    {{-- <link href="{{ asset('assets/css/style.css')}}" rel="stylesheet"> --}}
    {{-- <link href="{{ asset('assets/css/theme.css')}}" rel="stylesheet"> --}}
    {{-- <link href="{{ asset('assets/css/ui.css')}}" rel="stylesheet"> --}}

    <style>
        body {
            /* font-family: Garamond, serif; */
            /* font-family: 'Times New Roman', serif; */
        }
    </style>
</head>

<body>
    <div class="pass-holder">
        <div class="card-pass-holder" id="pass_holder" style="width: 97mm;height: 275mm">
            <div class="pass-card">
                <img src="{{asset('oilsummit2.jpeg')}}" alt="" class="logo-divide">
                <h3 class="pass-bold-name" style="font-size: 25px bolder; margin-bottom: 0px;">&nbsp;{{$profile->title}}</h3>

                <?php
                $sett = strlen($profile->firstname . ' ' . $profile->lastname);
                if ($sett < 25) {
                    echo '<h2 class="pass-bold-name" style="font-size: 30px;letter-spacing: -2px;">' . strtoupper($profile->firstname) . '&nbsp;&nbsp;&nbsp;' . strtoupper($profile->lastname) . '</h2>';
                } elseif ($sett >= 25) {
                    echo '<h2 class="pass-bold-name" style="font-size: 24px;letter-spacing: -3px;">' . strtoupper($profile->firstname) . '<br>' . strtoupper($profile->lastname) . '</h2>';
                } else {
                    echo '<h2 class="pass-bold-name" style="font-size: 40px;letter-spacing: -3px;">' . strtoupper($profile->firstname) . '&nbsp;&nbsp;&nbsp;' . strtoupper($profile->lastname) . '</h2>';
                }
                ?>

                <?php
                $sett2 = str_word_count($profile->position);
                if ($sett2 > 2) {
                    echo '<h1 class="company-small-name">
                    <span style="font-size: 10px">' . $profile->position . '</span>
                    <br>
                   ';
                } else {
                    echo '<h1 class="company-small-name">
                    <span style="font-size: 15px">' . $profile->position . '</span>
                    <br>
                    ';
                }
                $sett3 = str_word_count($profile->organisation);
                if ($sett3 > 2) {
                    echo '
                    <span style="font-size:15px">' . $profile->organisation . '</span>
                </h1>';
                } else {
                    echo '
                    <span style="font-size:21px">' . $profile->organisation . '</span>
                </h1>';
                }

                if ($sett >= 25) {
                    echo '';
                } else {
                    echo '<br>';
                }
                if ($sett3 >= 2) {
                    echo '';
                } else {
                    echo '<br>';
                }
                ?>

                {{-- <br> --}}


                <div class="d-flex justify-content-center w-100">
                    <div class="qr-code-holder">
                        {!! QrCode::size(85)->generate($profile->id); !!}
                    </div>
                </div>
                <div class="vip-section {{$msg}}">{{$profile->type}}</div>
            </div>
            <div class="pass-card-flipped">
                <img src="{{asset('oilsummit2.jpeg')}}" alt="" class="logo-divide">
                <h3 class="pass-bold-name" style="font-size: 25px bolder; margin-bottom: 0px;">&nbsp;{{$profile->title}}</h3>

                <?php
                $sett = strlen($profile->firstname . ' ' . $profile->lastname);
                if ($sett < 25) {
                    echo '<h2 class="pass-bold-name" style="font-size: 30px;letter-spacing: -2px;">' . strtoupper($profile->firstname) . '&nbsp;&nbsp;&nbsp;' . strtoupper($profile->lastname) . '</h2>';
                } elseif ($sett >= 25) {
                    echo '<h2 class="pass-bold-name" style="font-size: 24px;letter-spacing: -3px;">' . strtoupper($profile->firstname) . '<br>' . strtoupper($profile->lastname) . '</h2>';
                } else {
                    echo '<h2 class="pass-bold-name" style="font-size: 40px;letter-spacing: -3px;">' . strtoupper($profile->firstname) . '&nbsp;&nbsp;&nbsp;' . strtoupper($profile->lastname) . '</h2>';
                }
                ?>

                <?php
                $sett2 = str_word_count($profile->position);
                if ($sett2 > 2) {
                    echo '<h1 class="company-small-name">
                    <span style="font-size: 10px">' . $profile->position . '</span>
                    <br>
                   ';
                } else {
                    echo '<h1 class="company-small-name">
                    <span style="font-size: 15px">' . $profile->position . '</span>
                    <br>
                    ';
                }
                $sett3 = str_word_count($profile->organisation);
                if ($sett3 > 2) {
                    echo '
                    <span style="font-size:15px">' . $profile->organisation . '</span>
                </h1>';
                } else {
                    echo '
                    <span style="font-size:21px">' . $profile->organisation . '</span>
                </h1>';
                }

                if ($sett >= 25) {
                    echo '';
                } else {
                    echo '<br>';
                }

                if ($sett3 >= 2) {
                    echo '';
                } else {
                    echo '<br>';
                }
                ?>
                {{-- <br> --}}


                <div class="d-flex justify-content-center w-100">
                    <div class="qr-code-holder">
                        {!! QrCode::size(85)->generate($profile->id); !!}
                    </div>
                </div>
                <div class="vip-section {{$msg}}">{{$profile->type}}</div>
            </div>
        </div>
    </div>

    <button class="btn-print" onclick="PrintContent();$('#recc')[0].click();">Print badge</button>
    <a href="{{ url('printBadge',$profile->id) }}" id="recc">_</a>
</body>

</html>
<script src="{{asset('jquery.min.js')}}"></script>
<script type="text/javascript">
    $(function() {
        $(".btn-print").click(function() {
            var contents = $("#pass_holder").html();
            var frame1 = $('<iframe />');
            frame1[0].name = "frame1";
            frame1.css({
                "position": "absolute",
                "top": "-1000000px"
            });
            $("body").append(frame1);
            var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
            frameDoc.document.open();
            frameDoc.document.write('<html style="width: 97mm;height: 275mm"><head><title>DIV Contents</title>');
            frameDoc.document.write('</head><body>');
            frameDoc.document.write(`<link href="{{asset('pass.css')}}" rel="stylesheet" type="text/css" />`);
            frameDoc.document.write(contents);
            frameDoc.document.write('</body></html>');
            frameDoc.document.close();
            setTimeout(function() {
                window.frames["frame1"].focus();
                window.frames["frame1"].print();
                frame1.remove();
            }, 500);

        });
    });
</script>