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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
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

        .next-badge,.prev-badge{
            text-decoration: none !important;
            color: #fff;
            background: green;
            border-radius: 800px;
            padding: 10px 20px;
            text-transform: uppercase;
            font-size: 25px;
            font-weight: bold;
            text-align: center;
            position: fixed;
            bottom: 250px;
        }
        .next-badge{
            right: 220px;
        }
        .next-badge:hover{
            background-color: black;
            transition: background-color 0.8s ease;
        }
        .prev-badge{
            left: 220px;
        }
        .prev-badge:hover{
            background-color: black;
            transition: background-color 0.8s ease;
        }
    </style>

    <!-- 2026 badge redesign — background artwork now carries the logos,
         theme line, date/venue and footer branding; only the name, role,
         pass type and QR code are overlaid dynamically. Positions are set
         in %, so they hold proportionally regardless of the card's fixed
         97mm x 138mm print size — do not switch these to fixed px/mm. -->
    <style>
        .badge2026 { position: relative; overflow: hidden; }
        .badge2026 .bg-image { height: 100%; width: 100%; top: 0; left: 0; }

        .badge-name {
            position: absolute; left: 6.4%; top: 34.5%; width: 88%;
        }
        .badge-name h4 {
            margin: 0; padding: 0; font-family: 'Poppins', sans-serif; font-weight: 800;
            font-size: 8.9mm; line-height: 1.05; color: #131313; text-transform: uppercase;
        }

        .badge-role {
            position: absolute; left: 6.4%; top: 49%; width: 82%;
        }
        .badge-role h5 {
            margin: 0 0 4px; padding: 0; font-family: 'Poppins', sans-serif; font-weight: 700;
            font-size: 3.9mm; line-height: 1.2; color: #16899c; text-transform: uppercase;
        }

        .badge-type {
            position: absolute; left: 6.4%; top: 86.3%;
            font-family: 'Poppins', sans-serif; font-weight: 800;
            font-size: 8.1mm; color: #16899c; text-transform: uppercase;
        }

        .badge-qr {
            position: absolute; left: 70.58%; top: 70.05%; width: 22.49%; height: 18.80%;
            display: grid; place-items: center;
        }
        .badge-qr svg, .badge-qr img { width: 88%; height: 88%; }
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
                }else if($name == "VIP" || $name == "SPEAKER" || $name == "DIPLOMAT"){
                    return "#979797";
                }else if($name == "VISITOR"){
                    return "#FFCC00";
                }else if($name == "BA CREW" || $name == "SUPPORT"  || $name == "TECHNICAL SUPPORT" || $name == "TEAM" || $name == "PRESS" || $name == "BREVITY ANDERSON"){
                    return "#39afd5";
                }else if($name == "EXHIBITOR" || $name == "GUEST" || $name == "LOC" ){
                    return "#6CBF31";
                }else if($name == "MEDIA"){
                    return "#39afd5";
                }else if($name == "PARTICIPANT"){
                    return "#16899c";
                }else{
                    return "#16899c";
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
        
    ?>

    @if(isset($next))
    <a href="{{ url('printBadge',$next) }}" class="next-badge"><i class="fa-solid fa-chevron-right"></i></a>
    @endif
    
    @if(isset($previous))
        <a href="{{ url('printBadge',$previous) }}" class="prev-badge"><i class="fa-solid fa-chevron-left"></i></a>
    @endif  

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
        <form id="badge-form">
            <div class="form-group">
                <label>Firstname</label>
                <input name="firstname" value="{{strtoupper($profile->firstname)}}" type="text" id="changeFN" />
            </div>
            <div class="form-group">
                <label>Lastname</label>
                <input name="lastname" value="{{strtoupper($profile->lastname)}}" type="text" id="changeLN" />
            </div>

            <div class="form-group">
                <label>Badge Type</label>
                <select name="badge_type" id="changeBT">
                    <option selected="" value="{{strtoupper($profile->type)}}">{{strtoupper($profile->type)}}</option>
                    <option value="STAFF">STAFF</option>
                    <option value="ATTENDEE">ATTENDEE</option>
                    <option value="EXHIBITOR">EXHIBITOR</option>
                    <option value="SPEAKER">SPEAKER</option>
                    <option value="VIP">VIP</option>
                    <option value="DELEGATE">DELEGATE</option>
                    <option value="MEDIA">MEDIA</option>
                    <option value="VISITOR">VISITOR</option>
                    <option value="LOC">LOC</option>
                </select>
            </div>
            <button type="button" class="btn-save" id="applyChanges">Apply Changes</button>
        </form>
    </div>

        

    <div class="pass-holder" style="padding:0;" >
      
            <div class="card-pass-holder" id="pass_holder" style="width: 97mm;height: 276mm;">
                <div class="pass-card" id="main-card">
                    <div id="holder" class="badge2026">
                        <div class="bg-image" style="background-image: url({{ asset('nmdpra/assets/badge-bg.png') }});"></div>

                        <div class="badge-name">
                            <h4 class="king">{{strtoupper($profile->firstname)}}</h4>
                            <h4 class="king">{{strtoupper($profile->lastname)}}</h4>
                        </div>

                        <div class="badge-role">
                            <h5 class="company-label">{{strtoupper($profile->organisation)}}</h5>
                            <h5 class="company-small-name">{{strtoupper($profile->position)}}</h5>
                        </div>

                        <div class="badge-type" style="color: {{ returnSomething(strtoupper($profile->type), 'color') }}">{{strtoupper($profile->type)}}</div>

                        <div class="badge-qr">
                            {!! QrCode::size(140)->color(0, 0, 0)->generate($profile->id);!!}
                        </div>
                    </div>
                </div>

                <div class="pass-card-flipped" id="flipped"></div>
                
            </div>
        
    </div>

    <!-- Pagination Links -->
    <div class="footer">
        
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


    $('#applyChanges').on('click', function(e) {
        e.preventDefault();

        let firstname = $('#changeFN').val();
        let lastname = $('#changeLN').val();
        let badge_type = $('#changeBT').val();

        $.ajax({
            url: "{{ route('save_details') }}",
            method: "POST",
            data: {
                firstname: firstname,
                lastname: lastname,
                type: badge_type,
                id: {{ $profile->id }},
                _token: "{{ csrf_token() }}"
            },
            success: function (response) {
                $('.firstname').text(lastname);
                $('.lastname').text(firstname);
                
                function getColorByName(name) {
                    const colors = {
                        "DELEGATE": "#039A35",
                        "VIP": "#979797",
                        "SPEAKER": "#979797",
                        "VISITOR": "#FFCC00",
                        "BA CREW": "#39afd5",
                        "SUPPORT": "#39afd5",
                        "TECHNICAL SUPPORT": "#39afd5",
                        "TEAM": "#39afd5",
                        "PRESS": "#39afd5",
                        "BREVITY ANDERSON": "#39afd5",
                        "EXHIBITOR": "#6CBF31",
                        "GUEST": "#6CBF31",
                        "LOC": "#6CBF31",
                        "DIPLOMAT": "#979797"
                    };
                    if(colors[name] !== null){
                        console.log(badge_type.toUpperCase())
                        $('.position-sqr').css('background',colors[name]);
                        $('.position-sqr').text(badge_type.toUpperCase())
                    }
                }
                getColorByName(badge_type.toUpperCase())

                function getAssetPath(name) {
                    const assets = {
                        "DELEGATE": "asset2024/lines/delegate.png",
                        "VIP": "asset2024/lines/vip.png",
                        "SPEAKER": "asset2024/lines/vip.png",
                        "VISITOR": "asset2024/lines/visitor.png",
                        "BA CREW": "asset2024/lines/ba.png",
                        "SUPPORT": "asset2024/lines/ba.png",
                        "TECHNICAL SUPPORT": "asset2024/lines/ba.png",
                        "TEAM": "asset2024/lines/ba.png",
                        "BREVITY ANDERSON": "asset2024/lines/ba.png",
                        "EXHIBITOR": "asset2024/lines/exhibitor.png",
                        "GUEST": "asset2024/lines/exhibitor.png",
                        "LOC": "asset2024/lines/exhibitor.png",
                        "PRESS": "asset2024/lines/exhibitor.png"
                    };

                    return assets[name];
                }
                const baseUrl = "{{ asset('') }}";
                $('.line-factor').attr('src',`${baseUrl}${getAssetPath(badge_type.toUpperCase())}`);
            },
            error: function (xhr) {
                console.log(xhr);
            }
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