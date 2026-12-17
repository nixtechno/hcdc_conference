<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brevity Anderson</title>
    <link rel="stylesheet" href="{{asset('pass.css')}}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <style>
body {
  /* font-family: Garamond, serif; */
  font-family: Arial, sans-serif;
  
/*  #footer {*/
/*    position: fixed;*/
/*    bottom: 0;*/
/*    width: 100%;*/
/*    padding-bottom:0;*/
/*    margin-bottom:0;*/
/*}*/

}
html,body{
    height: 100%
}

#header{
    /*background-color: yellow;*/
    /*height: 100px;*/
    width: 100%;
}

#holder {
    min-height: 100%;
    position:relative;
}

#body {
    padding-bottom: 100px;
}

#footer{
    bottom: 0;
    height: 100px;
    left: 0;
    position: absolute;
    right: 0;
    overflow:auto;
}
.king{
    /*margin-top: -45px !important;*/
}
</style>
<?php
function reSizeStr($str){
    if(strlen($str) > 22){
        return 32.5;
    }else if(strlen($str) > 17){
        return 40;
    }else if(strlen($str) > 10){
        return 43;
    }else{
        return 45;
    }
}
?>
</head>
<body>
    <div class="pass-holder" style="margin,padding:0;">
        <div class="card-pass-holder" id="pass_holder" style="width: 97mm;height: 276mm;padding-bottom,padding-bottom:200px">
            <div class="pass-card"><br><br>
                <div id="holder">
                    <div id="header">
                       <br><br><br><br><br><br><br><br><br>
                    </div>
                    <div id="body">
                        <center>
                            <p class="postall">
                                <span  class="pass-bold-name king" style="font-size: <?php echo reSizeStr($profile->lastname); ?>px;">
                                    <span style="font-weight: 700;">{{strtoupper($profile->lastname)}}</span>
                                    &nbsp;<span>{{strtoupper($profile->firstname)}}</span>
                                </span>
                                <br/>
                                <span class="" style="font-size: 13px;padding:5px">{{strtoupper($profile->position)}}</span><br>
                                <span class="company-small-name" style="font-size: 19px;font-weight:700;">{{strtoupper($profile->organisation)}}</span>
                            </p>
                            {!! QrCode::size(60)->generate($profile->id);!!}
                            <br>
                            <!--<div class="pass-bold-name profile_tag" style="font-size: 25px;font-weight: 700;">{{(strtoupper($profile->type))}}</div>-->
                            <br>
                        </center>
                    </div>
                    <div id="footer" style="background-color: #fff">
                    </div>
                </div>
            </div>
            <div class="pass-card-flipped"><br><br>
                <div id="holder">
                    <div id="header">
                       <br><br><br><br><br><br><br><br><br>
                    </div>
                    <div id="body">
                        <center>
                            <p class="postall">
                                <span  class="pass-bold-name king" style="font-size: <?php echo reSizeStr($profile->lastname); ?>px;">
                                    <span style="font-weight: 700;">{{strtoupper($profile->lastname)}}</span>
                                    &nbsp;<span>{{strtoupper($profile->firstname)}}</span>
                                </span>
                                <br/>
                                <span class="" style="font-size: 13px;padding:5px">{{strtoupper($profile->position)}}</span><br>
                                <span class="company-small-name" style="font-size: 19px;font-weight:700;">{{strtoupper($profile->organisation)}}</span>
                            </p>
                            {!! QrCode::size(60)->generate($profile->id);!!}
                            <br>
                            <!--<div class="pass-bold-name profile_tag" style="font-size: 25px;font-weight: 700;">{{(strtoupper($profile->type))}}</div>-->
                            <br>
                        </center>
                    </div>
                    <div id="footer" style="background-color: #fff"></div>
                </div>
            </div>
        </div>
    </div>

    <!--<button class="btn-print" onclick="PrintContent();$('#recc')[0].click();">Print badge</button>-->
    {{-- <a href="{{ url('printBadge',$profile->id) }}" id="recc">_</a> --}}
</body>
</html>
<script src="{{asset('jquery.min.js')}}"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.5/jspdf.min.js"></script>  
<script type="text/javascript">
    $(function () {
        $(".btn-print").click(function () {
            var contents = $("#pass_holder").html();
            var frame1 = $('<iframe />');
            frame1[0].name = "frame1";
            frame1.css({ "position": "absolute", "top": "-1000000px" });
            $("body").append(frame1);
            var frameDoc = frame1[0].contentWindow ? frame1[0].contentWindow : frame1[0].contentDocument.document ? frame1[0].contentDocument.document : frame1[0].contentDocument;
            frameDoc.document.open();
            frameDoc.document.write('<html style="width: 97mm;height: 276mm"><head><title>DIV Contents</title>');
            frameDoc.document.write('</head><body>');
            frameDoc.document.write(`<link href="{{asset('pass.css')}}" rel="stylesheet" type="text/css" />`);
            frameDoc.document.write(contents);
            frameDoc.document.write('</body></html>');
            frameDoc.document.close();
            setTimeout(function () {
                window.frames["frame1"].focus();
                window.frames["frame1"].print();
                frame1.remove();
            }, 500);
             
        });
    });
</script>