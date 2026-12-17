
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brevity Anderson | Badge Design</title>
    <link rel="stylesheet" href="{{ asset('asset2024/pass.css') }}" id="cssfile">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <style>
        body {
            /* font-family: Garamond, serif; */
            font-family: 'Poppins', 'Montserrat';
            user-select: none;
            -moz-user-select: none;
            -webkit-user-select: none;
            -ms-user-select: none;
        }
        html,
        body {
            height: 100%;
        }

        #header {
            /*background-color: yellow;*/
            /*height: 100px;*/
            width: 100%;
        }

        #holder {
            height: 96.5%;
            position: relative;
            padding: 10px 20px;
            margin-top: 20px;
        }

        .footer {
            bottom: 0;
            height: 100px;
            left: 0;
            position: absolute;
            right: 0;
            overflow: auto;
        }

        .king {
            /*margin-top: -45px !important;*/
        }
        .controller{
            height: 100%;
            width: 20%;
            background: #fff;
            position: fixed;
            top: 0px;
            left: -100%;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,.2);
            transition: all .8s ease;
        }
        .controller.active{
            left: 0px;
        }
        .cancel-ctrl{
            content: 'x';
            background: #000;
            height: 20px;
            width: 20px;
            color: #fff;
            padding: 5px 8px;
            margin-bottom: 10px;
            display: block;
            text-align: center;
            font-size: 20px;
            margin: auto;
            cursor: pointer;
        }
        .controller{
            padding: 10px;
        }
        .form-group{
            margin-top: 15px;
        }
        .form-group label{
            display: block;
        }
        .form-group input,.form-group select{
            width: 80%;
            margin-top: 3px;
            border: 1px #ccc solid;
            padding: 10px 5px;
            box-shadow: none !important;
            outline: none !important;
        }
    </style>
    
</head>

<body>
    
    <?php
        function reSizeStr($str){
            if(strlen($str) > 22){
                return 15;
            }else if(strlen($str) > 10 && strlen($str) < 17){
                return 17;
            }else if(strlen($str) > 10 && strlen($str) < 20){
                return 25;
            }else{
                return 25;
            }
        }
        
        function returnSomething($name,$function_name){
            $name = trim($name);
            if($function_name == "color"){
                if($name == "DELEGATE"){
                    return "#039A35";
                }else if($name == "VIP" || $name == "SPEAKER"){
                    return "#979797";
                }else if($name == "VISITOR"){
                    return "#FFCC00";
                }else if($name == "BA CREW" || $name == "SUPPORT"  || $name == "TECHNICAL SUPPORT" || $name == "TEAM" || $name == "PRESS" || $name == "BREVITY ANDERSON"){
                    return "#39afd5";
                }else if($name == "EXHIBITOR" || $name == "GUEST" || $name == "LOC" ){
                    return "#6CBF31";
                }
            }else if($function_name == "image"){
                if($name == "DELEGATE"){
                    return asset('asset2024/lines/delegate.png');
                }else if($name == "VIP" || $name == "SPEAKER"){
                    return asset('asset2024/lines/vip.png');
                }else if($name == "VISITOR"){
                    return asset('asset2024/lines/visitor.png');
                }else if($name == "BA CREW" || $name == "SUPPORT"  || $name == "TECHNICAL SUPPORT" || $name == "TEAM" || $name == "BREVITY ANDERSON"){
                    return asset('asset2024/lines/ba.png');
                }else if($name == "EXHIBITOR" || $name == "GUEST" || $name == "LOC" || $name == "PRESS"){
                    return asset('asset2024/lines/exhibitor.png');
                }
            }
        }
        
        function hexToRgb($profile_type){
            $profile_type = trim($profile_type);
            if($profile_type == "VIP" || $profile_type == "SPEAKER"){
                $hex = "#7f7f7f";
            }
            else if($profile_type == "DELEGATE"){
                $hex = "#039A35";
            }else{
                $hex = "#000000";
            }
            $hex = ltrim($hex, '#');
            return sscanf($hex, "%02x%02x%02x");
        }
        
        $color = hexToRgb(strtoupper($profile->type));
    ?>
    <div class="controller" id="controller">
        <span class="cancel-ctrl">&times;</span>
        
        <div class="form-group">
            <label>Change Name fontSize</label>
            <input value="50" type="number" id="fontSizeChange" step="0.5" />
        </div>
        <div class="form-group">
            <label>Change Company fontSize</label>
            <input value="12" type="number" id="CNfontSizeChange" step="0.5" />
        </div>
        <div class="form-group">
            <label>Change Position fontSize</label>
            <input value="12" type="number" id="PNfontSizeChange" step="0.5" />
        </div>
    </div>

    
    
    <div class="pass-holder" style="padding:0;" >
        <div class="card-pass-holder" id="pass_holder" style="width: 97mm;height: 276mm;">
            <div class="pass-card" id="main-card">
                <div id="holder" >
                    <div class="bg-image" style="background-image: url({{ asset('asset2024/dotted.jpg') }});"></div>
                    <div class="circle-left-pos" style="border-color: rgba(69, 164, 48, 0.764);"></div>
                    <div class="circle-bottom-pos" style="border-color: rgba(69, 164, 48, 0.764);"></div>
                    <div class="circle-right-pos"></div>
                    <div class="circle-right-bottom-pos"></div>
                    
                    <div id="body">
                        <img src="{{ asset('asset2024/modified_nies.png') }}" alt="" class="logo-divide">
                        <img src="{{ returnSomething(strtoupper(trim($profile->type)), 'image') }}" alt="" class="line-factor">
                    </div>
                    <div class="date-location-area">
                        <div class="date-children">
                            <h6 class="date-only">26<sup>th</sup> february - 1<sup>st</sup> march</h6>
                            <h4 class="year-date">2024</h4>
                            <h4 class="location-txt">abuja nigeria</h4>
                        </div>
                    </div>

                    <div class="name-area">
                        <div class="name-children">
                            <h4 class="firstname king">{{strtoupper($profile->lastname)}}</h4>
                            <h4 class="lastname king">{{strtoupper($profile->firstname)}}</h4>
                            <h5 class="position-name company-label">
                                {{strtoupper($profile->organisation)}}
                            </h5>
                            <h5 class="title-name company-small-name">
                                {{strtoupper($profile->position)}}
                            </h5>
                        </div>

                    </div>

                    <div id="header" class="tag-only">
                        <div class="tag-place">
                        {!! QrCode::size(60)->color($color[0], $color[1], $color[2])->generate($profile->id);!!}    
                        </div>
                        <div class="position-sqr" style="background: {{ returnSomething(strtoupper($profile->type), 'color') }};font-size: {{ reSizeStr(strtoupper($profile->type)) }}px">
                            {{(strtoupper($profile->type))}}
                        </div>
                    </div>
                    
                </div>
            </div>

            <div class="pass-card-flipped" id="flipped"></div>
            
        </div>
    </div>

</body>

</html>
<script src="https://reg.nigeriaenergysummit.com/jquery.min.js"></script>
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
            frameDoc.document.write(`<link href="pass.css" rel="stylesheet" type="text/css" />`);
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

    $('#pass_holder').on('dblclick',function(){
        $('#controller').addClass('active');
    })
    $('.cancel-ctrl').click(function(){
        $('#controller').removeClass('active');
    })
    
    $('#fontSizeChange').on('change',function(){
        $('.king').css('font-size',$(this).val()+'px');
    });
    
    $('#CNfontSizeChange').on('change',function(){
        var thn = $(this).val();
        $('.company-label').css('font-size',thn+'px','important');
    });

    $('#PNfontSizeChange').on('change',function(){
        var thn = $(this).val();
        $('.company-small-name').css('font-size',thn+'px','important');
    });

    $('#flipped').html($('#main-card').html());
    
</script>