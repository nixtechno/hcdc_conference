<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Nips Event Center</title>
        <link rel="stylesheet" href="assets2/css/bootstrap.min.css">
        <link rel="stylesheet" href="assets2/css/zoom-svg.min.css">
        <style>
            .sidebar-controller{
                margin: 0px;
                padding: 0px;
                position: relative;
            }
            .sidebar{
                width: 300px;
                background: rgba(255, 255, 255, 0.96);
                box-shadow: 0px 8px 16px 0px rgba(0,0,0,.2);
                height: 100%;
                top: 0px;
                left: -20px;
                position: fixed;
                z-index: 999;
            }
            body::-webkit-scrollbar {
                width: 9px;
                background: transparent;
            }
            body::-webkit-scrollbar-thumb {
                background-color: #1c3557;
                border-radius: 10px;
            }
            /* sidebar menu css tyles */
            .sidebar a {
                padding: 15px 10px 15px 20px;
                text-decoration: none;
                font-size: 25px;
                color: #818181;
                background: rgba(255, 255, 255, 0.96);
                display: block;
                text-align: left;
                font-size: 15px;
                border-top: solid 0.8px #e9e9e9;
                margin-left: 15px;
                text-transform: uppercase;
            }

            .sidebar a:hover {
                background: lemonchiffon;
            }
            @media screen and (max-height: 450px) {
                .sidebar {padding-top: 15px;}
                .sidebar a {font-size: 18px;}
            }

            /* glow */
            .glow{
                animation: glow 2s infinite ease;
            }
            .glowLarge{
                animation: glowLarge 2s infinite ease;
            }
            .glowAva{
                animation: glowAva 2s infinite ease;
            }
            @keyframes glow {
                0% {
                    fill: black;
                }
                25% {
                    fill: black;
                }
                50% {
                    fill: red;
                }
                100% {
                    fill: black;
                }
            }

            
            @keyframes glowLarge {
                0% {
                    fill: black;
                }
                25% {
                    fill: black;
                }
                50% {
                    fill: #2ea311;
                }
                100% {
                    fill: black;
                }
            }

            
            @keyframes glowAva {
                0% {
                    fill: black;
                }
                25% {
                    fill: black;
                }
                50% {
                    fill: #86027b;
                }
                100% {
                    fill: black;
                }
            }
            .select_block.selected{
                background: lemonchiffon;
            }
            .select_blockb.selected{
                background: lemonchiffon;   
            }
            .select_blockc.selected{
                background: lemonchiffon;   
            }
            .select_blockd.selected{
                background: lemonchiffon;   
            }
            .select_blocke.selected{
                background: lemonchiffon;   
            }

            /* description panel */
            .room_desc{
                width: 300px;
                background: rgba(255, 255, 255, 0.96);
                box-shadow: 0px 8px 16px 0px rgba(0,0,0,.2);
                height: 100%;
                top: 0px;
                left: -500px;
                position: fixed;
                z-index: 999;
                transition: .4s ease;
                padding: 10px 30px
            }
            .room_desc.active{
                left: -20px
            }
            .close-desc{
                margin-bottom: 50px;
                color: #fff;
                background: black;
                padding: 5px 12px;
                border-radius: 20px;
                position: absolute;
                right: 15px;
                cursor: pointer
            }
            #side_desc{
                margin-top: 50px;
                font-weight: bold;
                text-transform: capitalize
            }
            
        </style>
    </head>
    <body style="background: #ccc">
        <div class="col-lg-12">
            <div class="row">
                <section class="col-lg-12 d-flex justify-content-center">
                    <section class="col-lg-3 col-sm-3 sidebar-controller">
                        <div class="sidebar" id="replace_res">
                            <a href="#" data-selected="false" class="select_ava">Available rooms</a>
                            <a href="#" data-selected="false" class="select_block">A1 - A7 blocks</a>
                            <a href="#" data-selected="false" class="select_blockb">B1 - B30 blocks</a>
                            <a href="#" data-selected="false" class="select_blockc">B31 - B42 blocks</a>
                            <a href="#" data-selected="false" class="select_blockd">B43 - B49,B53 - B55 blocks</a>
                            <a href="#" data-selected="false" class="select_blocke">B56 - B64 blocks</a>
                        </div>
                        <div class="room_desc" id="room_desc">
                            <span class="close-desc">x</span>
                            <div id="side_desc">
                                sadasdasd
                            </div>
                        </div>
                    </section>
                    <form action="#" method="POST" id="svgForm">
                    <section class="col-lg-9 col-sm-9">
                        <?xml version="1.0" encoding="UTF-16"?>
                            <!DOCTYPE svg PUBLIC "-//W3C//DTD SVG 1.1//EN" "http://www.w3.org/Graphics/SVG/1.1/DTD/svg11.dtd">
                            <!-- Creator: CorelDRAW X7 -->
                                <!-- a block inputs -->
                                
                <?php 
                    $block1 = CheckAllStoreBlock('a5')[0]['status'];
                    if($block1 == 'occupied'){
                ?>
                <input value="occupied" hidden class="form-control" type="text" id="block_a5" name="block_a5">
                <?php } else{?>
                <input hidden class="form-control" type="text" id="block_a5" name="block_a5">
                <?php }?>
                
                <?php 
                    $block1 = CheckAllStoreBlock('a4')[0]['status'];
                    if($block1 == 'occupied'){
                ?>
                <input hidden value="occupied" class="form-control" type="text" id="block_a4" name="block_a4">
                <?php } else{?>
                <input hidden class="form-control" type="text" id="block_a4" name="block_a4">
                <?php }?>

                <?php 
                    $block1 = CheckAllStoreBlock('a3')[0]['status'];
                    if($block1 == 'occupied'){
                ?>
                <input hidden value="occupied" class="form-control" type="text" id="block_a3" name="block_a3">
                <?php } else{?>
                <input hidden class="form-control" type="text" id="block_a3" name="block_a3">
                <?php }?>

                <?php 
                    $block1 = CheckAllStoreBlock('a2')[0]['status'];
                    if($block1 == 'occupied'){
                ?>
                <input hidden value="occupied" class="form-control" type="text" id="block_a2" name="block_a2">
                <?php } else{?>
                <input hidden class="form-control" type="text" id="block_a2" name="block_a2">
                <?php }?>

                <?php 
                    $block1 = CheckAllStoreBlock('a1')[0]['status'];
                    if($block1 == 'occupied'){
                ?>
                <input hidden value="occupied" class="form-control" type="text" id="block_a1" name="block_a1">
                <?php } else{?>
                <input hidden class="form-control" type="text" id="block_a1" name="block_a1">
                <?php }?>
                
                <?php 
                    $block1 = CheckAllStoreBlock('a6')[0]['status'];
                    if($block1 == 'occupied'){
                ?>
                <input value="occupied" hidden class="form-control" type="text" id="block_a6" name="block_a6">
                <?php } else{?>
                <input hidden class="form-control" type="text" id="block_a6" name="block_a6">
                <?php }?>

                
                <?php 
                    $block1 = CheckAllStoreBlock('a7')[0]['status'];
                    if($block1 == 'occupied'){
                ?>
                <input hidden value="occupied" class="form-control" type="text" id="block_a7" name="block_a7">
                <?php } else{?>
                <input hidden class="form-control" type="text" id="block_a7" name="block_a7">
                <?php }?>
                <!-- a block inputs -->

                                <!-- b1 - b10 block input controls -->
                                <input hidden class="form-control" type="text" id="block_b1" name="block_b1">
                                <input hidden class="form-control" type="text" id="block_b2" name="block_b2">
                                <input hidden class="form-control" type="text" id="block_b3" name="block_b3">
                                <input hidden class="form-control" type="text" id="block_b4" name="block_b4">
                                <input hidden class="form-control" type="text" id="block_b5" name="block_b5">
                                <input hidden class="form-control" type="text" id="block_b6" name="block_b6">
                                <input hidden class="form-control" type="text" id="block_b7" name="block_b7">
                                <input hidden class="form-control" type="text" id="block_b8" name="block_b8">
                                <input hidden class="form-control" type="text" id="block_b9" name="block_b9">
                                <input hidden class="form-control" type="text" id="block_b10" name="block_b10">
                                <!-- b1 - b10 block input controls -->

                                <!-- b11 - b15 input controls -->
                                <input hidden class="form-control" type="text" id="block_b11" name="block_b11">
                                <input hidden class="form-control" type="text" id="block_b12" name="block_b12">
                                <input hidden class="form-control" type="text" id="block_b13" name="block_b13">
                                <input hidden class="form-control" type="text" id="block_b14" name="block_b14">
                                <input hidden class="form-control" type="text" id="block_b15" name="block_b15">
                                <!-- b11 - b15 input controls -->

                                <!-- b16 - b30 input controls -->
                                <input hidden class="form-control" type="text" id="block_b16" name="block_b16">
                                <input hidden class="form-control" type="text" id="block_b17" name="block_b17">
                                <input hidden class="form-control" type="text" id="block_b18" name="block_b18">
                                <input hidden class="form-control" type="text" id="block_b19" name="block_b19">
                                <input hidden class="form-control" type="text" id="block_b20" name="block_b20">
                                <input hidden class="form-control" type="text" id="block_b21" name="block_b21">
                                <input hidden class="form-control" type="text" id="block_b22" name="block_b22">
                                <input hidden class="form-control" type="text" id="block_b23" name="block_b23">
                                <input hidden class="form-control" type="text" id="block_b24" name="block_b24">
                                <input hidden class="form-control" type="text" id="block_b25" name="block_b25">
                                <input hidden class="form-control" type="text" id="block_b26" name="block_b26">
                                <input hidden class="form-control" type="text" id="block_b27" name="block_b27">
                                <input hidden class="form-control" type="text" id="block_b28" name="block_b28">
                                <input hidden class="form-control" type="text" id="block_b29" name="block_b29">
                                <input hidden class="form-control" type="text" id="block_b30" name="block_b30">
                                <!-- b16 - b30 input controls -->

                                <!-- b31 - b42 input controls -->
                                <input hidden class="form-control" type="text" id="block_b31" name="block_b31">
                                <input hidden class="form-control" type="text" id="block_b32" name="block_b32">
                                <input hidden class="form-control" type="text" id="block_b33" name="block_b33">
                                <input hidden class="form-control" type="text" id="block_b34" name="block_b34">
                                <input hidden class="form-control" type="text" id="block_b35" name="block_b35">
                                <input hidden class="form-control" type="text" id="block_b36" name="block_b36">
                                <input hidden class="form-control" type="text" id="block_b37" name="block_b37">
                                <input hidden class="form-control" type="text" id="block_b38" name="block_b38">
                                <input hidden class="form-control" type="text" id="block_b39" name="block_b39">
                                <input hidden class="form-control" type="text" id="block_b40" name="block_b40">
                                <input hidden class="form-control" type="text" id="block_b41" name="block_b41">
                                <input hidden class="form-control" type="text" id="block_b42" name="block_b42">
                                <!-- b30 - b42 input controls -->

                                <!-- b43 -  b55 input controls -->
                                <input hidden class="form-control" type="text" id="block_b43" name="block_b43">
                                <input hidden class="form-control" type="text" id="block_b44" name="block_b44">
                                <input hidden class="form-control" type="text" id="block_b45" name="block_b45">
                                <input hidden class="form-control" type="text" id="block_b46" name="block_b46">
                                <input hidden class="form-control" type="text" id="block_b47" name="block_b47">
                                <input hidden class="form-control" type="text" id="block_b49" name="block_b49">

                                
                                <input hidden class="form-control" type="text" id="block_b53" name="block_b53">
                                <input hidden class="form-control" type="text" id="block_b54" name="block_b54">
                                <input hidden class="form-control" type="text" id="block_b55" name="block_b55">
                                <!-- b43 -  b55 input controls -->
                        
                                <!-- b56 - b61 input controls -->
                                <input hidden class="form-control" type="text" id="block_b56" name="block_b56">
                                <input hidden class="form-control" type="text" id="block_b57" name="block_b57">
                                <input hidden class="form-control" type="text" id="block_b58" name="block_b58">
                                <input hidden class="form-control" type="text" id="block_b59" name="block_b59">
                                <input hidden class="form-control" type="text" id="block_b60" name="block_b60">
                                <input hidden class="form-control" type="text" id="block_b61" name="block_b61">
                                <input hidden class="form-control" type="text" id="block_b62" name="block_b62">
                                <input hidden class="form-control" type="text" id="block_b63" name="block_b63">
                                <input hidden class="form-control" type="text" id="block_b64" name="block_b64">
                                <!-- b56 - b61 input controls -->

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    xml:space="preserve"
                                    width="10in"
                                    height="12.8in"
                                    version="1.1"
                                    style="
                                        shape-rendering: geometricPrecision;
                                        text-rendering: geometricPrecision;
                                        image-rendering: optimizeQuality;
                                        fill-rule: evenodd;
                                        clip-rule: evenodd;
                                        margin-top: -250px;
                                        margin-left: -50px;
                                        margin-bottom: -250px
                                    "
                                    viewBox="0 0 8268 11784"
                                    xmlns:xlink="http://www.w3.org/1999/xlink"
                                    id="mapsvg"
                                >
                                <defs>
                                <style type="text/css">
                                <![CDATA[
                                    .str2 {stroke:black;stroke-width:1.38583}
                                    .str1 {stroke:white;stroke-width:1.38583}
                                    .str0 {stroke:white;stroke-width:0.830709}
                                    .fil25 {fill:none}
                                    .fil33 {fill:black}
                                    .fil12 {fill:#00CFCF}
                                    .fil18 {fill:#00CFCF}
                                    .fil22 {fill:#22A8BD}
                                    .fil13 {fill:#48484A}
                                    .fil23 {fill:#4D4D4D}
                                    .fil9 {fill:#523BC0}
                                    .fil31 {fill:#666666}
                                    .fil32 {fill:#666666}
                                    .fil29 {fill:#6666CC}
                                    .fil30 {fill:#6666CC}
                                    .fil5 {fill:#68DE68}
                                    .fil6 {fill:#68DE68}
                                    .fil17 {fill:gray}
                                    .fil19 {fill:gray}
                                    .fil15 {fill:#82D040}
                                    .fil16 {fill:#82D140}
                                    .fil11 {fill:#9488CB}
                                    .fil26 {fill:#9999FF}
                                    .fil27 {fill:#9999FF}
                                    .fil8 {fill:#9A9A9A}
                                    .fil28 {fill:#B3B3B3}
                                    .fil24 {fill:#B6B6B6}
                                    .fil21 {fill:#C900A8}
                                    .fil10 {fill:#D5D5D5}
                                    .fil20 {fill:#D6D6D6}
                                    .fil0 {fill:#E6E6E6}
                                    .fil1 {fill:#ED7B17}
                                    .fil2 {fill:#ED7B17}
                                    .fil7 {fill:#FC9D29}
                                    .fil14 {fill:white}
                                    .fil3 {fill:white}
                                    .fil4 {fill:white;fill-rule:nonzero}
                                ]]> 

                                    
                                    .a_block:hover{
                                        fill: #523BC0;
                                    }
                                    .a_block{
                                        fill: #929292;
                                        transition: .3s ease
                                    }

                                    
                                    .b_block:hover{
                                        fill: #523BC0;
                                    }
                                    .b_block{
                                        fill: #9e8b80;
                                        transition: .3s ease
                                    }

                                    .c_block:hover{
                                        fill: #523BC0;
                                    }
                                    .c_block{
                                        fill: #22A8BD;
                                        transition: .3s ease
                                    }
                                    .d_block:hover{
                                        fill: #645b8f;
                                    }
                                    .d_block{
                                        fill: #cc8d17;
                                        transition: .3s ease
                                    }
                                    .e_block:hover{
                                        fill: #645b8f;
                                    }
                                    .e_block{
                                        fill: #cc17c3;
                                        transition: .3s ease
                                    }
                                </style>
                                </defs>
                            <g id="Layer_x0020_1">
                                <metadata id="CorelCorpID_0Corel-Layer" />
                                <rect class="fil0" x="561" y="4275" width="6611" height="3097" />
                                <polygon class="fil0" points="561,7372 561,4275 242,5858 " />
                                <rect class="fil1" x="2934" y="3582" width="3635" height="541" />
                                <rect class="fil2" x="2362" y="4094" width="4706" height="181" />
                                <path
                                class="fil3"
                                d="M4599 3806c0,-30 18,-56 35,-67 29,-18 55,-4 70,15 34,42 23,118 -32,132l7 120c16,4 33,5 50,5 20,-1 32,-5 49,-9l5 -106c-9,-5 -23,-7 -33,-22 -7,-10 -4,-31 -4,-47 2,-32 7,-65 10,-97l11 0 0 120 11 0 0 -119 12 -1 0 116c0,4 0,4 4,4 7,0 7,0 7,-4l0 -116 12 0 0 116c0,6 4,4 11,4 2,-28 0,-88 0,-120 11,0 9,-1 10,14l5 45c2,20 4,41 4,62 0,27 -13,36 -38,45l5 91c12,-3 34,-25 43,-33 12,-12 20,-28 29,-46 37,-73 10,-168 -54,-216 -108,-79 -256,-17 -281,103 -12,60 3,115 43,159 14,15 34,29 54,40l6 -107c-8,-3 -16,-6 -22,-10 -20,-16 -29,-44 -29,-71z"
                                />
                                <path
                                class="fil4"
                                d="M4424 4115c0,8 -2,14 -6,20 -5,6 -11,9 -18,9 -1,0 -4,0 -6,-1 -3,0 -5,0 -7,0 -1,0 -3,0 -5,0 -3,1 -5,1 -6,1 0,0 -1,-1 -1,-1 0,-3 0,-8 1,-14 0,-5 0,-10 0,-13 0,-3 0,-7 0,-14 -1,-6 -1,-10 -1,-13 0,-1 1,-1 1,-1 1,0 3,0 5,0 2,0 3,0 4,0 1,0 2,0 4,0 2,0 3,0 4,0 10,0 17,1 21,5 3,2 6,6 8,10 1,4 2,8 2,12zm-10 0c0,-5 -1,-10 -5,-14 -3,-3 -8,-5 -13,-5 -5,0 -7,0 -6,0 -3,0 -5,0 -5,1 0,2 0,5 0,10 0,4 0,7 0,9 0,2 0,5 0,9 0,4 0,7 0,9 0,1 2,1 5,2 0,0 2,0 6,0 3,0 6,-1 7,-1 3,-1 5,-3 6,-5 4,-4 5,-9 5,-15z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M4468 4136c0,0 0,1 0,1 0,1 -1,2 -1,2 0,1 0,3 0,4 0,1 -1,1 -1,1 0,0 -1,0 -2,0 -3,-1 -8,-1 -15,-1 -2,0 -5,0 -9,0 -3,1 -6,1 -8,1 -1,0 -2,-1 -2,-2 0,-3 1,-7 1,-13 0,-6 0,-10 0,-13 0,-3 0,-9 0,-17 0,-2 0,-6 -1,-10l0 0c0,-1 1,-1 1,-1 2,0 5,0 9,0 3,0 6,0 8,0 2,0 5,0 8,0 4,0 6,0 8,0 1,0 2,0 2,1 1,3 1,6 1,6 0,1 0,1 -1,1 -2,0 -6,0 -10,0 -5,0 -8,0 -10,0 -3,0 -4,0 -5,0 0,1 0,2 0,5l0 6c0,1 0,2 0,3 0,0 1,1 2,1 0,0 0,0 1,0 1,0 1,0 1,0 6,0 10,0 14,-1 2,0 4,0 6,0 1,0 1,0 1,1 0,1 0,2 0,4 -1,1 -1,3 -1,4 0,0 0,0 -1,0 0,0 -1,0 -3,0 -2,0 -5,0 -10,0 -5,0 -8,0 -9,0 -1,0 -1,1 -1,2 0,-1 0,1 0,3l0 6c0,2 0,4 1,5 0,0 2,1 5,1l4 0c2,0 7,-1 16,-1l0 0c1,-1 1,0 1,1z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M4512 4135c0,4 0,6 -1,8 0,1 0,1 -1,1 -2,0 -5,0 -9,0 -4,-1 -7,-1 -9,-1 -2,0 -4,0 -8,0 -4,1 -7,1 -8,1 -1,0 -1,-1 -1,-1 0,-3 0,-8 0,-14 0,-5 0,-10 0,-13 0,-3 0,-7 0,-14 0,-6 -1,-10 -1,-13 0,-1 1,-1 1,-1 1,0 2,0 3,0 1,0 1,0 2,0 0,0 1,0 2,0 1,0 2,0 2,0 1,0 1,0 1,1 0,2 0,7 0,12 0,6 0,10 0,13 0,1 0,3 0,6 0,3 0,5 0,7 0,5 0,8 0,8 10,0 17,0 22,0 1,0 1,0 2,-1 1,0 2,0 2,0 1,0 1,0 1,1z"
                                />
                                <path
                                id="3"
                                class="fil4"
                                d="M4554 4136c0,0 0,1 0,1 0,1 0,2 -1,2 0,1 0,3 0,4 0,1 -1,1 -1,1 0,0 -1,0 -2,0 -3,-1 -8,-1 -15,-1 -2,0 -5,0 -9,0 -3,1 -6,1 -8,1 -1,0 -2,-1 -2,-2 0,-3 1,-7 1,-13 0,-6 0,-10 0,-13 0,-3 0,-9 0,-17 0,-2 0,-6 -1,-10l0 0c0,-1 1,-1 1,-1 2,0 5,0 9,0 4,0 6,0 8,0 2,0 5,0 8,0 4,0 6,0 8,0 1,0 2,0 2,1 1,3 1,6 1,6 0,1 0,1 -1,1 -2,0 -6,0 -10,0 -5,0 -8,0 -10,0 -3,0 -4,0 -5,0 0,1 0,2 0,5l0 6c0,1 0,2 0,3 0,0 1,1 2,1 0,0 1,0 1,0 1,0 1,0 1,0 6,0 10,0 14,-1 2,0 4,0 6,0 1,0 1,0 1,1 0,1 0,2 0,4 0,1 -1,3 -1,4 0,0 0,0 -1,0 0,0 -1,0 -3,0 -2,0 -5,0 -10,0 -5,0 -7,0 -9,0 -1,0 -1,1 -1,2 0,-1 0,1 0,3l0 6c0,2 0,4 1,5 1,0 2,1 5,1l4 0c2,0 7,-1 16,-1l0 0c1,-1 1,0 1,1z"
                                />
                                <path
                                id="4"
                                class="fil4"
                                d="M4609 4142c0,0 0,1 -1,1 0,0 -1,-1 -3,-2 -1,0 -2,-1 -3,-1 -5,3 -10,5 -17,5 -8,0 -14,-3 -19,-9 -5,-6 -7,-12 -7,-20 0,-8 2,-15 7,-21 5,-6 11,-8 19,-8 4,0 8,1 12,2 4,2 7,5 9,8 0,1 0,1 0,2 0,0 -1,1 -2,3 -2,2 -3,3 -4,3 0,0 -1,0 -2,-2 -2,-2 -3,-4 -5,-5 -2,-1 -5,-2 -8,-2 -5,0 -9,2 -12,6 -3,4 -4,9 -4,14 0,5 1,9 4,13 3,4 8,7 12,7 5,0 10,-2 14,-4 0,-1 0,-4 -1,-8 0,-3 0,-6 0,-8 0,0 0,0 1,0 0,0 1,0 2,0 1,0 2,0 2,0 1,0 1,0 2,0 1,0 2,0 3,0 0,0 1,0 1,1 0,1 0,2 -1,4 0,2 0,4 0,5 0,3 1,9 1,15l0 1z"
                                />
                                <path
                                id="5"
                                class="fil4"
                                d="M4664 4143c0,0 0,1 -1,1 0,0 -1,0 -2,-1 -1,0 -2,0 -2,0 -1,0 -1,0 -2,0 -1,1 -2,1 -3,1 0,0 -1,-2 -2,-6 -2,-4 -3,-7 -4,-7 -1,0 -3,0 -8,0l-6 0c-4,0 -6,0 -7,0 -1,0 -2,3 -3,7 -1,4 -2,6 -3,6l-9 0c0,0 -1,-1 -1,-1 0,0 0,-1 1,-2l10 -27c1,-2 3,-8 7,-18 1,-2 2,-4 3,-8 1,-1 1,-1 2,-1 0,0 1,0 2,0 1,0 2,0 2,0 1,0 1,0 2,0 1,0 2,0 2,0 1,0 1,0 1,1 1,2 4,10 10,24 7,21 11,31 11,31zm-18 -22c0,-1 -2,-4 -4,-10 -2,-6 -4,-10 -4,-12 -6,14 -9,21 -9,22 0,1 1,1 3,2 1,0 2,0 4,0l4 0c4,0 6,-1 6,-2z"
                                />
                                <path
                                id="6"
                                class="fil4"
                                d="M4706 4095c0,1 0,1 -1,1 0,0 -5,0 -14,0 0,8 0,14 0,19 0,3 0,8 0,14 1,6 1,11 1,14 0,0 -1,1 -1,1 -1,0 -2,0 -3,-1 -1,0 -1,0 -2,0 0,0 -1,0 -2,0 -1,1 -2,1 -2,1 -1,0 -1,-1 -1,-1 0,-3 0,-8 0,-14 0,-6 1,-11 1,-14 0,-4 -1,-11 -1,-19 -7,0 -12,0 -15,0 0,0 0,0 0,0 0,0 0,-1 0,-2 0,-1 0,-2 0,-2 0,-1 1,-2 1,-4 0,0 0,0 1,0l0 0c10,0 16,0 19,0 2,0 7,0 13,0 4,0 6,-1 5,-1 1,0 1,1 1,1 0,0 0,1 0,4 0,0 0,1 0,2 0,0 0,1 0,1z"
                                />
                                <path
                                id="7"
                                class="fil4"
                                d="M4749 4136c0,0 0,1 -1,1 0,1 0,2 0,2 0,1 0,3 -1,4 0,1 0,1 -1,1 0,0 0,0 -1,0 -3,-1 -8,-1 -15,-1 -2,0 -5,0 -9,0 -4,1 -7,1 -9,1 -1,0 -1,-1 -1,-2 0,-3 0,-7 0,-13 1,-6 1,-10 1,-13 0,-3 0,-9 -1,-17 0,-2 0,-6 0,-10l0 0c0,-1 0,-1 1,-1 2,0 5,0 8,0 4,0 7,0 9,0 1,0 4,0 8,0 3,0 6,0 8,0 1,0 2,0 2,1 0,3 0,6 0,6 0,1 0,1 0,1 -3,0 -6,0 -11,0 -4,0 -8,0 -10,0 -2,0 -4,0 -4,0 -1,1 -1,2 -1,5l0 6c0,1 0,2 0,3 0,0 1,1 2,1 1,0 1,0 2,0 0,0 1,0 1,0 5,0 10,0 14,-1 2,0 3,0 6,0 0,0 1,0 1,1 0,1 -1,2 -1,4 0,1 0,3 0,4 0,0 0,0 -1,0 -1,0 -2,0 -4,0 -1,0 -5,0 -10,0 -4,0 -7,0 -8,0 -1,0 -2,1 -2,2 0,-1 0,1 0,3l0 6c0,2 0,4 1,5 1,0 3,1 5,1l5 0c2,0 7,-1 15,-1l1 0c0,-1 1,0 1,1z"
                                />
                                <path
                                id="8"
                                class="fil4"
                                d="M4819 4134c0,1 0,1 -1,2 -5,6 -11,9 -19,9 -8,0 -14,-3 -19,-9 -4,-5 -7,-12 -7,-20 0,-8 3,-15 7,-21 5,-6 11,-9 19,-9 8,0 15,3 19,9 1,0 1,1 1,1 0,0 -1,2 -2,4 -2,2 -3,3 -3,3 0,0 -1,0 -2,-2 -2,-1 -3,-2 -5,-3 -2,-1 -5,-2 -7,-2 -6,0 -10,2 -13,6 -2,3 -4,8 -4,13 0,6 2,10 4,14 3,4 7,6 13,6 2,0 5,0 7,-2 2,-1 3,-2 5,-3 1,-2 2,-2 2,-2 0,0 1,1 3,3 1,2 2,3 2,3z"
                                />
                                <path
                                id="9"
                                class="fil4"
                                d="M4872 4143c0,0 0,1 0,1 -1,0 -2,0 -3,-1 -1,0 -1,0 -2,0 0,0 -1,0 -2,0 -1,1 -2,1 -2,1 -1,0 -2,-2 -3,-6 -1,-4 -3,-7 -4,-7 -1,0 -3,0 -7,0l-7 0c-4,0 -6,0 -7,0 -1,0 -2,3 -3,7 -1,4 -2,6 -3,6l-9 0c0,0 -1,-1 -1,-1 0,0 1,-1 1,-2l10 -27c1,-2 3,-8 8,-18 0,-2 1,-4 3,-8 0,-1 0,-1 1,-1 0,0 1,0 2,0 1,0 2,0 2,0 1,0 1,0 2,0 1,0 2,0 3,0 0,0 0,0 1,1 0,2 3,10 9,24 8,21 11,31 11,31zm-18 -22c0,-1 -1,-4 -4,-10 -2,-6 -3,-10 -4,-12 -6,14 -8,21 -8,22 0,1 1,1 3,2 0,0 1,0 3,0l4 0c4,0 6,-1 6,-2z"
                                />
                                <path
                                id="10"
                                class="fil4"
                                d="M4914 4095c0,1 0,1 0,1 -1,0 -6,0 -14,0 -1,8 -1,14 -1,19 0,3 0,8 1,14 0,6 0,11 0,14 0,0 -1,1 -1,1 -1,0 -1,0 -2,-1 -1,0 -2,0 -3,0 0,0 -1,0 -2,0 -1,1 -2,1 -2,1 -1,0 -1,-1 -1,-1 0,-3 0,-8 0,-14 1,-6 1,-11 1,-14 0,-4 0,-11 -1,-19 -7,0 -12,0 -15,0 0,0 0,0 0,0 0,0 0,-1 0,-2 0,-1 1,-2 1,-2 0,-1 0,-2 0,-4 0,0 1,0 1,0l0 0c10,0 16,0 19,0 3,0 7,0 13,0 4,0 6,-1 5,-1 1,0 1,1 1,1 0,0 0,1 0,4 0,0 0,1 0,2 0,0 0,1 0,1z"
                                />
                                <path
                                id="11"
                                class="fil4"
                                d="M4957 4136c0,0 0,1 0,1 -1,1 -1,2 -1,2 0,1 0,3 0,4 -1,1 -1,1 -1,1 -1,0 -1,0 -2,0 -3,-1 -8,-1 -15,-1 -2,0 -5,0 -9,0 -4,1 -7,1 -9,1 -1,0 -1,-1 -1,-2 0,-3 0,-7 1,-13 0,-6 0,-10 0,-13 0,-3 0,-9 0,-17 -1,-2 -1,-6 -1,-10l0 0c0,-1 0,-1 1,-1 2,0 5,0 8,0 4,0 7,0 9,0 2,0 4,0 8,0 3,0 6,0 8,0 1,0 2,0 2,1 0,3 1,6 1,6 0,1 -1,1 -1,1 -2,0 -6,0 -10,0 -5,0 -8,0 -11,0 -2,0 -3,0 -4,0 0,1 -1,2 -1,5l0 6c0,1 0,2 0,3 1,0 1,1 2,1 1,0 1,0 2,0 0,0 1,0 1,0 5,0 10,0 14,-1 2,0 4,0 6,0 0,0 1,0 1,1 0,1 0,2 -1,4 0,1 0,3 0,4 0,0 0,0 -1,0 0,0 -2,0 -4,0 -1,0 -4,0 -10,0 -4,0 -7,0 -8,0 -1,0 -2,1 -2,2 0,-1 0,1 0,3l0 6c0,2 1,4 2,5 0,0 2,1 4,1l5 0c2,0 7,-1 15,-1l1 0c1,-1 1,0 1,1z"
                                />
                                <path
                                id="12"
                                class="fil4"
                                d="M5006 4143c0,0 0,1 0,1 -1,0 -2,0 -3,-1 -1,0 -2,0 -2,0 -1,0 -2,0 -3,0 -1,1 -2,1 -2,1 -1,0 -1,-1 -1,-1 -1,-2 -4,-8 -8,-17 0,-1 -1,-2 -3,-2 0,0 -1,0 -3,0 -4,0 -6,0 -7,0 0,0 -1,1 -1,2 0,2 0,5 1,9 0,3 0,6 0,8 0,0 0,1 -1,1 0,0 -1,0 -2,0 -1,-1 -2,-1 -3,-1 0,0 -1,0 -2,0 -1,1 -1,1 -2,1 -1,0 -1,-1 -1,-1 0,-3 0,-8 1,-14 0,-6 0,-10 0,-13 0,-8 0,-17 -1,-27l0 0c0,-1 0,-1 2,-1 2,0 5,0 10,0 4,-1 8,-1 10,-1 6,0 11,2 14,5 4,3 6,7 6,13 0,4 0,7 -1,9 -2,3 -4,5 -7,7 0,0 0,1 0,1 0,0 1,4 4,11 4,6 5,10 5,10zm-11 -36c0,-5 -1,-8 -4,-10 -2,-1 -6,-1 -11,-1 -4,0 -6,0 -7,1 0,1 0,5 0,11l0 8c0,0 0,0 1,0 0,0 1,0 2,0 3,0 5,0 8,0 8,0 11,-3 11,-9z"
                                />
                                <path
                                id="13"
                                class="fil4"
                                d="M5022 4143c0,0 0,1 -1,1 0,0 -1,0 -2,-1 -1,0 -2,0 -2,0 -1,0 -1,0 -2,0 -1,1 -2,1 -2,1 -1,0 -1,-1 -1,-1 0,-3 0,-8 0,-14 0,-6 0,-11 0,-14 0,-3 0,-7 0,-13 0,-6 0,-10 0,-13 0,-1 0,-1 0,-1 1,0 2,0 3,0 1,0 2,0 2,0 1,0 1,0 2,0 1,0 2,0 2,0 1,0 1,0 1,1 0,2 0,7 0,13 0,6 0,10 0,13 0,3 0,8 0,14 0,6 0,11 0,14z"
                                />
                                <path
                                id="14"
                                class="fil4"
                                d="M5081 4089c0,3 0,7 0,13 -1,7 -1,11 -1,14 0,3 0,7 0,13 0,6 0,10 0,13 0,1 0,2 -1,2 0,0 -1,0 -1,-1 -1,0 -2,0 -2,0 -1,0 -1,0 -2,0 -1,1 -2,1 -2,1 -1,0 -1,-1 -2,-2 -6,-7 -14,-19 -26,-34 -2,-3 -3,-4 -3,-4 0,0 0,0 0,1 0,5 0,11 0,19 0,8 0,14 0,18 0,1 0,2 -1,2 0,0 -1,0 -2,-1 -1,0 -1,0 -2,0 0,0 -1,0 -2,0 -1,1 -2,1 -2,1 -1,0 -1,-1 -1,-1 0,-3 0,-8 0,-13 1,-6 1,-11 1,-14 0,-3 0,-9 -1,-17 0,-2 0,-5 0,-10l0 0c0,-1 0,-1 1,-1 2,0 3,0 4,0 0,0 1,0 2,0 1,-1 2,-1 2,-1 0,0 1,1 1,1 6,9 16,21 28,38 1,1 1,1 2,2 0,-1 0,-4 0,-8 0,-3 0,-9 0,-15 0,-7 -1,-13 -1,-16 0,-1 1,-1 1,-1 1,0 1,0 2,0 1,0 2,0 3,0 0,0 1,0 2,0 1,0 2,0 2,0 1,0 1,0 1,1z"
                                />
                                <path
                                id="15"
                                class="fil4"
                                d="M5138 4142c0,0 0,1 -1,1 0,0 -1,-1 -3,-2 -1,0 -2,-1 -3,-1 -5,3 -10,5 -17,5 -8,0 -14,-3 -19,-9 -5,-6 -7,-12 -7,-20 0,-8 2,-15 7,-21 5,-6 11,-8 19,-8 4,0 8,1 12,2 4,2 7,5 9,8 0,1 0,1 0,2 0,0 -1,1 -2,3 -2,2 -3,3 -4,3 0,0 -1,0 -2,-2 -2,-2 -4,-4 -5,-5 -2,-1 -5,-2 -8,-2 -5,0 -9,2 -12,6 -3,4 -4,9 -4,14 0,5 1,9 4,13 3,4 7,7 12,7 5,0 10,-2 14,-4 0,-1 0,-4 -1,-8 0,-3 0,-6 0,-8 0,0 0,0 1,0 0,0 1,0 2,0 1,0 2,0 2,0 1,0 1,0 2,0 1,0 2,0 3,0 0,0 1,0 1,1 0,1 -1,2 -1,4 0,2 0,4 0,5 0,3 1,9 1,15l0 1z"
                                />
                                <g id="_1585339347856">
                                <rect class="fil2" x="7174" y="4275" width="796" height="3077" />
                                <rect class="fil5" x="7245" y="4359" width="666" height="673" />
                                <rect class="fil5" x="7245" y="6617" width="666" height="673" />
                                </g>
                                <g id="_1585339346096">
                                <rect class="fil6" x="739" y="3072" width="1240" height="337" />
                                <path
                                    class="fil4"
                                    d="M993 3205c-1,0 -1,1 -1,2 -1,0 -1,1 -1,2 0,0 0,0 -1,0 0,0 0,0 -1,-1 -2,0 -3,0 -4,0 -2,0 -3,1 -3,3 0,1 1,2 2,3 3,1 5,2 5,2 2,2 3,4 3,6 0,3 -2,5 -4,7 -2,1 -5,2 -8,2 -1,0 -2,0 -2,0 0,-1 0,-2 0,-3 0,0 -1,-1 -1,-1 0,-1 0,-1 0,-1 0,0 0,0 0,0 1,0 1,0 2,0 1,0 1,0 1,0 5,0 7,-1 7,-4 0,-1 -1,-2 -3,-3 -3,-2 -4,-3 -5,-3 -1,-1 -2,-3 -2,-5 0,-3 1,-5 2,-6 2,-1 4,-2 6,-2 2,0 3,0 4,0 2,1 3,1 3,2 0,0 1,0 1,0z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M1018 3213c0,3 -1,6 -3,8 -1,2 -4,2 -7,2 0,0 -2,0 -3,0 -2,0 -3,0 -4,0 0,0 0,1 0,1 0,1 0,2 0,3 0,2 0,3 0,3 0,1 0,1 0,1 -1,0 -1,0 -1,0 -1,0 -1,0 -2,0 0,0 0,0 -1,0 0,0 -1,0 -1,0 0,0 0,-1 0,-1 0,-1 0,-4 0,-6 0,-3 0,-5 0,-7 0,-4 0,-8 0,-13l0 0c0,-1 0,-1 0,-1 1,0 2,0 3,0 2,0 3,0 4,0 0,0 1,0 2,0 2,0 2,0 3,0 3,0 5,1 7,3 2,2 3,4 3,7zm-5 1c0,-2 -1,-4 -2,-5 -1,-1 -2,-2 -4,-2 -1,0 -2,0 -3,0 -2,0 -3,0 -3,0 0,1 0,3 0,7 0,1 0,2 0,3 0,1 0,2 0,2 0,0 0,0 0,0 1,1 3,1 6,1 2,0 4,-1 5,-2 1,-1 1,-3 1,-4z"
                                />
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M1039 3227c0,0 0,0 0,1 0,0 0,0 0,0 0,1 0,2 0,3 0,0 0,0 -1,0 0,0 0,0 -1,0 -1,0 -4,-1 -7,-1 -1,0 -2,1 -4,1 -2,0 -4,0 -5,0 0,0 0,-1 0,-1 0,-1 0,-4 0,-7 0,-2 0,-5 0,-6 0,-2 0,-4 0,-9 0,-1 0,-2 0,-4l0 0c0,-1 0,-1 0,-1 1,0 3,0 4,0 2,0 4,0 4,0 1,0 3,0 4,0 2,0 4,0 4,0 1,0 1,0 1,1 1,1 1,2 1,3 0,0 0,0 -1,0 -1,0 -2,0 -5,0 -2,0 -4,0 -5,0 -1,0 -2,0 -2,0 0,1 0,1 0,3l0 2c0,1 0,2 0,2 0,0 0,0 1,0 0,0 0,0 0,0 1,0 1,0 1,0 3,0 5,0 7,0 1,0 2,0 3,0 0,0 0,0 0,0 0,1 0,2 0,2 0,1 0,2 0,2 0,1 0,1 -1,1 0,0 0,0 -1,0 -1,-1 -3,-1 -5,-1 -2,0 -4,0 -4,1 -1,0 -1,0 -1,0 0,0 0,1 0,2l0 3c0,1 0,2 0,2 1,1 2,1 3,1l2 0c1,0 3,0 8,-1l0 0c0,0 0,0 0,1z"
                                />
                                <path
                                    id="3"
                                    class="fil4"
                                    d="M1067 3230c0,1 -1,1 -1,1 0,0 -1,0 -1,0 0,0 -1,0 -1,0 0,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,-1 -2,-3 0,-2 -1,-3 -1,-3 -1,0 -2,0 -4,0l-3 0c-2,0 -4,0 -4,0 0,0 -1,1 -1,3 -1,2 -1,3 -2,3l-4 0c0,0 -1,0 -1,-1 0,0 1,0 1,-1l5 -13c0,-1 1,-4 3,-9 1,-1 1,-2 2,-4 0,0 0,0 0,0 1,0 1,0 2,0 0,0 0,0 1,0 0,0 0,0 1,0 0,0 1,0 1,0 0,0 0,0 0,0 1,1 2,5 5,12 4,10 6,15 6,15zm-9 -10c-1,-1 -1,-2 -2,-5 -1,-3 -2,-5 -3,-6 -2,7 -4,10 -4,11 0,0 1,0 2,0 0,0 1,0 2,0l2 0c2,0 3,0 3,0z"
                                />
                                <path
                                    id="4"
                                    class="fil4"
                                    d="M1091 3230c0,0 0,1 -1,1l-4 0c-1,0 -2,-2 -3,-5 -2,-2 -3,-4 -3,-5 0,-1 -1,-1 -1,-1 0,-1 -1,-1 -1,-1 0,0 -1,0 -1,0 -2,0 -3,0 -3,0 0,1 0,3 0,6 0,2 0,4 0,5 0,0 0,1 0,1 0,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -2,0 0,0 0,-1 0,-1 0,-1 0,-3 0,-6 0,-3 0,-5 0,-7 0,-1 0,-4 0,-7 0,-3 0,-5 0,-7 0,0 0,0 0,0 1,0 1,0 2,0 0,0 0,0 1,0 0,0 0,0 1,0 0,0 1,0 1,0 0,0 0,0 0,0 0,2 0,3 0,5 0,3 0,4 0,5 0,1 0,1 0,1 0,1 1,1 1,1 2,0 4,-1 6,-2 1,0 1,-2 2,-4 1,-2 2,-4 2,-5 0,-1 1,-1 1,-1 0,0 1,0 2,0 2,0 2,0 2,1 0,0 0,1 -1,3 0,2 -1,4 -2,6 -1,1 -2,2 -3,3 -1,0 -1,1 -1,1 0,0 1,1 2,3 1,2 1,4 2,5 1,1 2,2 4,4 0,0 0,1 0,1z"
                                />
                                <path
                                    id="5"
                                    class="fil4"
                                    d="M1112 3227c0,0 0,0 -1,1 0,0 0,0 0,0 0,1 0,2 0,3 0,0 0,0 -1,0 0,0 0,0 0,0 -2,0 -4,-1 -8,-1 -1,0 -2,1 -4,1 -2,0 -3,0 -4,0 -1,0 -1,-1 -1,-1 0,-1 0,-4 0,-7 0,-2 0,-5 0,-6 0,-2 0,-4 0,-9 0,-1 0,-2 0,-4l0 0c0,-1 0,-1 0,-1 1,0 3,0 5,0 1,0 3,0 4,0 1,0 2,0 4,0 1,0 3,0 4,0 0,0 1,0 1,1 0,1 0,2 0,3 0,0 0,0 0,0 -2,0 -3,0 -5,0 -3,0 -4,0 -6,0 -1,0 -1,0 -2,0 0,1 0,1 0,3l0 2c0,1 0,2 0,2 0,0 0,0 1,0 0,0 0,0 1,0 0,0 0,0 0,0 3,0 5,0 7,0 1,0 2,0 3,0 0,0 1,0 1,0 0,1 -1,2 -1,2 0,1 0,2 0,2 0,1 0,1 0,1 -1,0 -1,0 -2,0 -1,-1 -2,-1 -5,-1 -2,0 -4,0 -4,1 -1,0 -1,0 -1,0 0,0 0,1 0,2l0 3c0,1 0,2 1,2 0,1 1,1 2,1l2 0c1,0 4,0 8,-1l0 0c0,0 1,0 1,1z"
                                />
                                <path
                                    id="6"
                                    class="fil4"
                                    d="M1136 3230c0,1 0,1 0,1 -1,0 -1,0 -2,0 0,0 0,0 -1,0 0,0 0,0 -1,0 0,0 -1,0 -1,0 0,0 -1,-1 -1,-1 0,-1 -1,-4 -3,-8 -1,-1 -1,-1 -2,-1 0,0 -1,0 -2,0 -1,0 -2,0 -3,0 0,0 0,0 0,1 0,1 0,2 0,4 0,2 0,3 0,4 0,1 0,1 0,1 -1,0 -1,0 -2,0 0,0 -1,0 -1,0 0,0 0,0 -1,0 0,0 -1,0 -1,0 0,0 0,-1 0,-1 0,-1 0,-3 0,-6 0,-3 0,-5 0,-7 0,-4 0,-9 0,-13l0 -1c0,0 0,0 0,0 2,0 3,0 5,0 3,0 4,0 6,0 2,0 5,1 7,2 1,2 2,4 2,7 0,1 0,3 0,4 -1,1 -2,2 -3,3 -1,1 -1,1 -1,1 0,0 1,2 3,5 1,4 2,5 2,5zm-5 -17c0,-3 -1,-4 -3,-5 -1,-1 -2,-1 -5,-1 -2,0 -3,0 -3,1 0,0 0,2 0,5l0 4c0,0 0,0 0,0 0,0 1,0 1,0 1,0 3,0 4,0 4,0 6,-1 6,-4z"
                                />
                                <path
                                    id="7"
                                    class="fil4"
                                    d="M1147 3204c0,0 0,1 0,1 0,3 -2,8 -3,14 -1,2 -2,5 -3,9 0,1 0,3 -1,5 0,0 0,0 0,0 -2,-1 -3,-1 -3,-1 0,0 0,0 0,0 0,-1 0,-1 0,-1 1,-3 2,-8 4,-14 1,-3 2,-8 3,-14 0,0 0,0 1,0 0,0 0,0 1,1 1,0 1,0 1,0z"
                                />
                                <path
                                    id="8"
                                    class="fil4"
                                    d="M1172 3213c0,0 -1,3 -4,8 -2,3 -3,6 -5,9 0,0 0,1 -1,1l-4 0c0,0 0,-1 0,-1 0,0 -2,-3 -5,-9 -2,-5 -4,-7 -4,-8 0,-1 0,-2 0,-5 0,-2 0,-3 0,-4 0,-1 1,-1 1,-1 0,0 1,0 1,0 1,0 1,0 1,0 0,0 1,0 1,0 1,0 1,0 1,0 1,0 1,0 1,0 0,1 0,3 0,5 -1,2 -1,4 -1,5 0,1 2,5 6,12 2,-2 3,-4 4,-6 2,-4 3,-6 3,-6 0,-1 0,-3 0,-5 0,-2 -1,-4 -1,-5 0,0 1,0 1,0 0,0 1,0 1,0 1,0 1,0 1,0 0,0 1,0 1,0 1,0 1,0 1,0 1,0 1,0 1,0 0,0 0,1 0,1 0,1 0,3 0,5 0,1 0,3 0,4z"
                                />
                                <path
                                    id="9"
                                    class="fil4"
                                    d="M1180 3230c0,0 0,1 0,1 0,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,-1 -1,-1 0,-1 0,-4 0,-7 0,-3 0,-5 0,-6 0,-2 0,-4 0,-7 0,-3 0,-5 0,-6 0,-1 0,-1 1,-1 0,0 0,0 1,0 0,0 1,0 1,0 0,0 0,0 1,0 0,0 1,0 1,0 0,0 0,0 0,0 0,2 0,4 0,7 0,3 0,5 0,7 0,1 0,3 0,6 0,3 0,6 0,7z"
                                />
                                <path
                                    id="10"
                                    class="fil4"
                                    d="M1207 3213c0,3 -1,6 -3,8 -1,2 -4,2 -7,2 -1,0 -2,0 -3,0 -2,0 -3,0 -4,0 0,0 0,1 0,1 0,1 0,2 0,3 0,2 0,3 0,3 0,1 0,1 0,1 -1,0 -1,0 -2,0 0,0 -1,0 -1,0 0,0 0,0 -1,0 0,0 -1,0 -1,0 0,0 0,-1 0,-1 0,-1 0,-4 0,-6 0,-3 0,-5 0,-7 0,-4 0,-8 0,-13l0 0c0,-1 0,-1 0,-1 1,0 2,0 3,0 2,0 3,0 3,0 1,0 2,0 3,0 1,0 2,0 3,0 3,0 5,1 7,3 2,2 3,4 3,7zm-5 1c0,-2 -1,-4 -2,-5 -1,-1 -2,-2 -4,-2 -1,0 -2,0 -3,0 -2,0 -3,0 -3,0 0,1 0,3 0,7 0,1 0,2 0,3 0,1 0,2 0,2 0,0 0,0 0,0 1,1 3,1 6,1 2,0 3,-1 4,-2 1,-1 2,-3 2,-4z"
                                />
                                <path
                                    class="fil4"
                                    d="M995 3272c0,2 0,3 0,4 0,0 0,0 -1,0 -1,0 -2,0 -4,0 -2,0 -3,0 -4,0 -1,0 -3,0 -4,0 -2,0 -4,0 -5,0 0,0 0,0 0,0 0,-2 0,-4 0,-7 0,-3 0,-5 0,-6 0,-2 0,-4 0,-7 0,-3 0,-5 0,-7 0,0 0,0 0,0 1,0 1,0 1,0 1,0 1,0 2,0 0,0 0,0 1,0 0,0 1,0 1,0 0,0 0,0 0,0 0,1 0,3 0,6 0,3 0,5 0,7 0,0 0,1 0,3 0,1 0,2 0,3 0,3 0,4 0,4 5,0 9,0 11,0 0,0 1,0 1,0 0,0 1,-1 1,-1 0,0 0,1 0,1z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M1024 3262c0,4 -2,8 -4,10 -3,3 -6,5 -10,5 -4,0 -7,-2 -9,-5 -3,-2 -4,-6 -4,-10 0,-4 1,-7 4,-10 2,-3 5,-4 9,-4 4,0 7,1 10,4 2,3 4,6 4,10zm-5 0c0,-2 -1,-5 -2,-6 -2,-2 -4,-3 -7,-3 -2,0 -4,1 -6,3 -2,2 -2,4 -2,6 0,3 0,5 2,7 2,2 4,3 6,3 3,0 5,-1 7,-3 1,-2 2,-4 2,-7z"
                                />
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M1049 3249c0,2 0,4 0,7 0,3 0,5 0,7 0,0 0,1 0,2 0,1 0,2 0,2 0,3 0,5 -1,6 0,1 -2,3 -4,3 -2,0 -4,1 -6,1 -5,0 -8,-1 -9,-3 -1,-1 -2,-3 -2,-7 0,0 0,-1 0,-2 0,-1 0,-2 0,-2 0,-2 0,-5 0,-9 0,-1 0,-3 0,-5 0,0 0,0 0,0 0,0 0,0 0,0 1,0 2,0 3,0 1,0 1,0 2,0 0,0 0,0 0,0 0,2 0,5 0,9 0,4 0,7 0,9 0,2 0,4 1,4 1,1 3,2 5,2 2,0 4,-1 5,-1 1,-1 1,-2 1,-4 0,-2 0,-6 0,-10 0,-4 0,-7 0,-9 0,0 0,0 1,0 0,0 0,0 1,0 1,0 1,0 1,0 0,0 0,0 1,0 0,0 1,0 1,0 0,0 0,0 0,0z"
                                />
                                <path
                                    id="3"
                                    class="fil4"
                                    d="M1078 3249c0,1 0,4 0,7 0,3 0,5 0,7 0,1 0,3 0,6 0,3 0,5 0,6 0,1 0,1 -1,1 0,0 0,0 0,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 -3,-4 -7,-10 -13,-18 -1,-1 -1,-1 -1,-2 -1,0 -1,1 -1,1 0,2 0,5 0,9 0,4 1,7 1,9 0,1 -1,1 -1,1 0,0 0,0 -1,0 0,0 -1,0 -1,0 0,0 -1,0 -1,0 0,0 -1,0 -1,0 0,0 -1,0 -1,0 0,-2 1,-4 1,-7 0,-3 0,-5 0,-6 0,-2 0,-5 0,-9 0,-1 0,-3 0,-5l0 0c-1,0 0,0 0,0 1,0 1,0 2,0 0,0 1,0 1,-1 0,0 1,0 1,0 0,0 0,1 1,1 3,4 7,10 13,18 1,1 1,1 1,1 0,0 0,-2 0,-3 0,-2 0,-5 0,-8 0,-4 0,-6 0,-8 0,0 0,0 0,0 1,0 1,0 1,0 1,0 1,0 2,0 0,0 0,0 1,0 0,0 1,0 1,0 0,0 0,0 0,0z"
                                />
                                <path
                                    id="4"
                                    class="fil4"
                                    d="M1106 3275c0,0 0,1 0,1 0,0 -1,-1 -1,-1 -1,0 -2,-1 -2,-1 -2,2 -5,3 -8,3 -4,0 -8,-2 -10,-5 -2,-2 -4,-6 -4,-10 0,-4 2,-7 4,-10 2,-3 6,-4 10,-4 2,0 3,0 5,1 2,1 4,3 5,4 0,1 0,1 0,1 0,0 0,1 -1,2 -1,1 -2,1 -2,1 0,0 0,0 -1,-1 -1,-1 -2,-2 -3,-2 -1,-1 -2,-1 -3,-1 -3,0 -5,1 -6,3 -2,2 -3,4 -3,6 0,3 1,5 3,7 1,2 3,3 6,3 2,0 4,0 6,-2 0,0 0,-1 0,-4 0,-1 0,-2 0,-3 0,0 0,-1 0,-1 0,0 1,0 1,0 1,1 1,1 1,1 1,0 1,0 2,-1 0,0 0,0 1,0 0,0 0,1 0,1 0,1 0,1 0,2 0,1 0,2 0,2 0,2 0,5 0,8l0 0z"
                                />
                                <path
                                    id="5"
                                    class="fil4"
                                    d="M1128 3272c0,0 0,1 0,1 0,1 0,1 0,1 0,0 0,1 0,2 -1,0 -1,0 -1,0 0,0 0,0 -1,0 -1,0 -4,0 -7,0 -1,0 -3,0 -5,0 -1,0 -3,0 -4,0 0,0 -1,0 -1,0 0,-2 1,-4 1,-7 0,-3 0,-5 0,-7 0,-1 0,-4 0,-8 0,-1 0,-3 -1,-5l0 0c0,0 1,0 1,0 1,0 2,0 4,0 2,0 3,0 4,0 1,0 2,0 4,0 2,0 3,0 4,0 1,0 1,0 1,0 0,2 1,3 1,3 0,1 -1,1 -1,1 -1,0 -3,0 -5,0 -2,-1 -4,-1 -5,-1 -1,0 -2,1 -2,1 0,0 0,1 0,2l0 3c0,1 0,1 0,1 0,1 0,1 1,1 0,0 0,0 0,0 1,0 1,0 1,0 2,0 5,0 7,0 1,0 2,0 3,0 0,0 0,0 0,0 0,0 0,1 0,2 0,1 0,1 0,2 0,0 0,0 -1,0 0,0 -1,0 -2,0 0,0 -2,0 -5,0 -2,0 -3,0 -4,0 0,0 0,0 -1,1 1,0 1,0 1,1l0 3c0,2 0,2 0,3 0,0 1,0 3,0l2 0c1,0 3,0 7,0l1 0c0,0 0,0 0,0z"
                                />
                                <path
                                    class="fil4"
                                    d="M998 3313c0,2 -1,4 -2,5 -1,2 -3,2 -5,2 0,0 -1,0 -3,0 -1,0 -2,0 -3,0 0,0 -1,0 -2,0 -1,0 -2,0 -3,0 0,0 0,0 0,0 0,-1 0,-3 0,-6 0,-2 0,-4 0,-5 0,-1 0,-3 0,-6 0,-2 0,-4 0,-5 0,-1 0,-1 0,-1 1,0 3,0 5,0 2,0 3,0 4,0 3,0 4,1 6,2 1,1 2,2 2,4 0,1 0,2 0,3 -1,1 -1,1 -2,2 0,0 -1,0 -1,0 0,0 1,0 1,0 1,1 1,2 2,2 0,1 1,2 1,3zm-5 -9c0,-2 -1,-3 -2,-3 -1,-1 -2,-1 -4,-1 -2,0 -3,0 -3,1 0,0 0,1 0,1 0,1 0,2 0,2 0,0 0,1 0,1 0,1 0,1 0,1 0,1 1,1 4,1 3,0 5,-1 5,-3zm1 9c0,-1 -1,-2 -2,-3 -1,0 -2,0 -4,0 -2,0 -4,0 -4,0l0 3c0,0 0,1 0,2 0,1 0,1 0,2 0,0 1,0 1,0 1,0 2,0 3,0 2,0 3,0 4,-1 1,0 2,-1 2,-3z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M1014 3309c0,2 0,3 0,3 0,1 -1,3 -4,7 -3,3 -4,6 -5,6 0,0 -1,1 -4,1 0,0 0,0 0,0 0,-1 -1,-1 -1,-2 0,0 0,-1 0,-1 0,0 0,0 1,0 1,0 2,-1 2,-1 0,0 1,0 1,-1 1,-1 1,-1 1,-1 0,-1 -1,-2 -3,-4 -1,-2 -2,-3 -2,-4 -1,0 -1,-1 -1,-3 0,0 0,-1 0,-2 0,-1 0,-1 0,-2 0,0 1,0 1,0 0,0 1,0 1,0 1,0 2,0 2,0 0,0 0,0 0,0 0,1 0,1 0,2 0,0 0,1 0,1 0,1 0,2 0,3 0,1 1,2 2,3 1,2 2,3 2,3 0,0 1,-1 2,-3 1,-1 1,-2 1,-3 0,0 1,-1 1,-3 0,0 -1,-1 -1,-1 0,-1 0,-1 0,-2 0,0 0,0 1,0 0,0 0,0 1,0 1,0 1,0 2,0 0,0 0,1 0,4z"
                                />
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M1029 3320c0,0 0,0 0,0 0,0 -1,0 -1,0 0,0 -1,0 -1,0 0,0 0,0 -1,0 0,0 -1,0 -1,0 0,0 0,0 0,0 0,-1 0,-3 0,-6 0,-2 0,-4 0,-5 0,-2 0,-3 0,-6 0,-2 0,-4 0,-5 0,-1 0,-1 0,-1 0,0 1,0 1,0 1,0 1,0 1,0 0,0 1,0 1,0 0,0 1,0 1,0 0,0 0,0 0,1 0,1 0,3 0,5 0,3 0,4 0,6 0,1 0,3 0,5 0,3 0,5 0,6z"
                                />
                                <path
                                    id="3"
                                    class="fil4"
                                    d="M1047 3320c0,0 0,0 0,0 -1,0 -1,0 -2,0 -1,0 -1,0 -1,0 -1,0 -1,0 -1,0 0,-1 0,-2 0,-3 0,-1 0,-2 0,-2 0,-1 0,-1 0,-2 0,-1 0,-2 0,-2 0,-1 0,-2 0,-3 -1,0 -1,-1 -3,-1 0,0 -1,1 -2,1 -1,1 -1,2 -1,2l0 10c0,0 -1,0 -1,0 0,0 -1,0 -1,0 -1,0 -2,0 -2,0 0,0 0,0 0,0 0,-1 0,-2 0,-4 0,-2 0,-3 0,-4 0,-2 0,-4 -1,-6 0,0 0,0 0,-1 0,0 0,0 0,0 0,0 1,0 2,0 1,0 2,0 2,0 0,0 0,0 0,0 0,1 0,1 1,2 0,0 1,-1 2,-2 1,0 2,-1 3,-1 2,0 4,1 4,2 1,1 1,2 1,4 0,1 0,1 0,2 0,1 0,1 0,1 0,1 0,2 0,4 0,1 0,2 0,3z"
                                />
                                <path
                                    id="4"
                                    class="fil4"
                                    d="M1064 3309c0,2 0,3 0,3 0,1 -1,2 -2,4 -2,3 -3,4 -3,4 -1,0 -1,0 -2,0 -1,0 -1,0 -1,0 -1,0 -2,-1 -3,-3 -2,-3 -3,-4 -3,-5 0,0 0,-1 0,-3 0,0 0,-1 0,-2 0,-1 0,-1 0,-2 0,0 0,0 0,0 0,0 1,0 2,0 0,0 1,0 1,0 0,0 1,0 1,0 0,1 0,1 0,2 -1,0 -1,1 -1,1 0,1 0,2 1,3 0,0 0,1 1,3 1,2 2,3 2,3 0,0 1,-1 2,-3 1,-1 1,-2 2,-3 0,0 0,-1 0,-3 0,0 0,0 0,-1 -1,-1 -1,-1 -1,-2 0,0 1,0 1,0 0,0 1,0 1,0 1,0 1,0 2,0 0,0 0,1 0,4z"
                                />
                                <path
                                    id="5"
                                    class="fil4"
                                    d="M1071 3301c0,1 0,2 -2,2 -1,0 -2,-1 -2,-2 0,-1 0,-1 1,-2 0,0 1,0 1,0 1,0 1,0 2,0 0,1 0,1 0,2zm0 4c0,1 0,2 0,4 0,2 0,3 0,4 0,1 0,2 0,3 0,2 0,3 0,4 0,0 0,0 0,0l-3 0c-1,0 -1,0 -1,0 0,-1 0,-2 0,-4 0,-1 0,-2 0,-3 0,-1 0,-2 0,-4 0,-2 0,-3 0,-4 0,0 0,0 0,0 1,0 1,0 1,0 1,0 1,0 1,0 0,0 1,0 1,0 0,0 1,0 1,0 0,0 0,0 0,0z"
                                />
                                <path
                                    id="6"
                                    class="fil4"
                                    d="M1084 3317c0,1 0,1 0,1 0,1 -1,1 -1,1 0,0 0,1 0,1 0,0 0,0 0,0 -1,0 -2,0 -4,0 -3,0 -4,-1 -4,-3 0,-1 0,-2 0,-4 0,-2 0,-3 0,-4 0,-1 0,-1 0,-1 -1,0 -1,0 -2,0 0,0 0,-1 0,-1 0,-1 0,-1 0,-1 0,-1 0,-1 1,-1 0,0 0,0 0,0 1,0 1,0 1,-1 0,0 0,-1 0,-2 0,0 0,-1 0,-2 0,0 0,-1 1,-1 0,0 1,0 3,1 0,0 0,0 0,0 0,1 0,1 0,2 0,1 0,2 0,2 0,1 0,1 0,1l4 0c0,0 0,0 0,0 0,0 0,0 0,1 0,0 0,0 0,0 0,0 0,1 0,1 0,0 0,1 0,1 0,0 0,0 0,0 -1,0 -1,0 -2,0 -1,0 -2,0 -2,0 0,0 0,0 0,1 0,1 0,2 0,3l0 3c0,1 0,1 0,2 0,0 1,0 2,0 0,0 0,0 1,0 1,0 1,0 1,0 1,0 1,0 1,0z"
                                />
                                <path
                                    id="7"
                                    class="fil4"
                                    d="M1102 3305c0,1 0,1 0,1 -1,2 -1,4 -1,6 0,0 0,3 1,8l0 0c0,0 -1,0 -1,0 0,0 -1,0 -1,0 -1,0 -1,0 -2,0 0,0 0,0 0,-1 0,0 0,-1 0,-1 0,0 -1,0 -1,1 -1,0 -1,1 -2,1 -1,0 -2,1 -3,1 -2,0 -3,-1 -5,-3 -1,-1 -2,-3 -2,-6 0,-2 1,-4 2,-6 2,-1 3,-2 6,-2 1,0 3,1 4,2 0,0 1,0 1,1 0,0 0,0 0,0 0,0 0,-1 0,-1 1,-1 1,-1 1,-1 0,0 1,0 2,0 0,0 1,0 1,0zm-4 7c0,-1 -1,-2 -2,-3 0,-1 -1,-2 -3,-2 -1,0 -2,1 -3,2 -1,1 -1,2 -1,3 0,2 0,3 1,4 1,1 2,1 3,1 2,0 3,0 3,-1 1,-1 2,-2 2,-4z"
                                />
                                <path
                                    id="8"
                                    class="fil4"
                                    d="M1114 3317c0,1 0,1 0,1 0,1 -1,1 -1,1 0,0 0,1 0,1 0,0 0,0 0,0 -1,0 -2,0 -4,0 -3,0 -4,-1 -4,-3 0,-1 0,-2 0,-4 0,-2 0,-3 0,-4 0,-1 0,-1 0,-1 -1,0 -1,0 -2,0 0,0 0,-1 0,-1 0,-1 0,-1 0,-1 0,-1 0,-1 1,-1 0,0 0,0 0,0 1,0 1,0 1,-1 0,0 0,-1 0,-2 0,0 0,-1 0,-2 0,0 0,-1 1,-1 0,0 1,0 3,1 0,0 0,0 0,0 0,1 0,1 0,2 0,1 0,2 0,2 0,1 0,1 0,1l4 0c0,0 0,0 0,0 0,0 0,0 0,1 0,0 0,0 0,0 0,0 0,1 0,1 0,0 0,1 0,1 0,0 0,0 0,0 -1,0 -1,0 -2,0 -1,0 -2,0 -2,0 0,0 0,0 0,1 0,1 0,2 0,3l0 3c0,1 0,1 0,2 0,0 1,0 2,0 0,0 0,0 1,0 1,0 1,0 1,0 1,0 1,0 1,0z"
                                />
                                <path
                                    id="9"
                                    class="fil4"
                                    d="M1120 3301c0,1 -1,2 -2,2 -2,0 -2,-1 -2,-2 0,-1 0,-1 0,-2 1,0 1,0 2,0 1,0 1,0 2,0 0,1 0,1 0,2zm0 4c0,1 0,2 0,4 0,2 0,3 0,4 0,1 0,2 0,3 0,2 0,3 0,4 0,0 0,0 0,0l-4 0c0,0 0,0 0,0 0,-1 0,-2 0,-4 0,-1 0,-2 0,-3 0,-1 0,-2 0,-4 0,-2 0,-3 0,-4 0,0 0,0 0,0 0,0 1,0 1,0 0,0 1,0 1,0 0,0 0,0 1,0 0,0 1,0 1,0 0,0 0,0 0,0z"
                                />
                                <path
                                    id="10"
                                    class="fil4"
                                    d="M1138 3312c0,3 -1,5 -2,6 -2,2 -4,3 -6,3 -2,0 -4,-1 -5,-3 -2,-1 -3,-3 -3,-6 0,-2 1,-4 3,-5 1,-2 3,-3 5,-3 2,0 4,1 6,3 1,1 2,3 2,5zm-3 0c0,-1 -1,-2 -2,-3 0,-1 -1,-2 -3,-2 -1,0 -2,1 -3,2 -1,1 -1,2 -1,3 0,2 0,3 1,4 1,1 2,1 3,1 2,0 3,0 3,-1 1,-1 2,-2 2,-4z"
                                />
                                <path
                                    id="11"
                                    class="fil4"
                                    d="M1155 3320c0,0 0,0 0,0 -1,0 -1,0 -2,0 -1,0 -1,0 -2,0 0,0 0,0 0,0 0,-1 0,-2 0,-3 0,-1 0,-2 0,-2 0,-1 0,-1 0,-2 0,-1 0,-2 0,-2 0,-1 0,-2 0,-3 -1,0 -2,-1 -3,-1 0,0 -1,1 -2,1 -1,1 -2,2 -2,2l0 10c0,0 0,0 0,0 0,0 -1,0 -2,0 0,0 -1,0 -1,0 0,0 0,0 0,0 0,-1 0,-2 0,-4 0,-2 0,-3 0,-4 0,-2 -1,-4 -1,-6 0,0 0,0 0,-1 0,0 0,0 0,0 0,0 1,0 2,0 1,0 2,0 2,0 0,0 0,0 0,0 0,1 0,1 0,2 1,0 2,-1 2,-2 2,0 3,-1 4,-1 2,0 3,1 4,2 1,1 1,2 1,4 0,1 0,1 0,2 0,1 0,1 0,1 0,1 0,2 0,4 0,1 0,2 0,3z"
                                />
                                <path
                                    id="12"
                                    class="fil4"
                                    d="M1188 3309c0,3 -1,6 -3,8 -2,3 -5,4 -8,4 -3,0 -6,-1 -8,-4 -2,-2 -3,-5 -3,-8 0,-3 1,-6 3,-9 2,-2 5,-3 8,-3 3,0 6,1 8,3 2,3 3,6 3,9zm-4 0c0,-2 -1,-4 -2,-6 -1,-2 -3,-2 -5,-2 -2,0 -4,1 -5,2 -2,2 -2,4 -2,6 0,2 0,4 2,5 1,2 3,3 5,3 2,0 4,-1 5,-3 1,-1 2,-3 2,-5z"
                                />
                                <path
                                    id="13"
                                    class="fil4"
                                    d="M1205 3320c0,0 0,0 0,0 -1,0 -1,0 -2,0 -1,0 -1,0 -2,0 0,0 0,0 0,0 0,-1 0,-2 0,-3 0,-1 0,-2 0,-2 0,-1 0,-1 0,-2 0,-1 0,-2 0,-2 0,-1 0,-2 0,-3 -1,0 -2,-1 -3,-1 0,0 -1,1 -2,1 -1,1 -2,2 -2,2l0 10c0,0 0,0 0,0 0,0 -1,0 -1,0 -1,0 -2,0 -2,0 0,0 0,0 0,0 0,-1 0,-2 0,-4 0,-2 0,-3 0,-4 0,-2 -1,-4 -1,-6 0,0 0,0 0,-1 0,0 0,0 0,0 0,0 1,0 2,0 1,0 2,0 2,0 0,0 0,0 0,0 0,1 0,1 0,2 1,0 2,-1 3,-2 1,0 2,-1 3,-1 2,0 3,1 4,2 1,1 1,2 1,4 0,1 0,1 0,2 0,1 0,1 0,1 0,1 0,2 0,4 0,1 0,2 0,3z"
                                />
                                <path
                                    id="14"
                                    class="fil4"
                                    d="M1212 3298l0 0c0,4 0,7 0,10 0,2 0,3 0,6 0,3 0,5 0,6 0,0 0,0 0,0l-3 0c-1,0 -1,0 -1,0 0,-1 0,-3 0,-6 0,-3 0,-4 0,-6 0,-1 0,-3 0,-5 0,-2 0,-4 0,-5 0,-1 0,-1 0,-1 1,0 1,0 1,0 1,0 1,0 1,0 0,0 1,0 1,0 0,0 1,0 1,0 0,0 0,0 0,1z"
                                />
                                <path
                                    id="15"
                                    class="fil4"
                                    d="M1229 3309c0,2 0,3 0,3 0,1 -1,3 -4,7 -3,3 -4,6 -5,6 0,0 -1,1 -4,1 0,0 0,0 0,0 0,-1 -1,-1 -1,-2 0,0 0,-1 0,-1 0,0 0,0 1,0 1,0 2,-1 2,-1 0,0 1,0 1,-1 1,-1 1,-1 1,-1 0,-1 -1,-2 -3,-4 -1,-2 -2,-3 -2,-4 -1,0 -1,-1 -1,-3 0,0 0,-1 0,-2 0,-1 0,-1 0,-2 0,0 1,0 1,0 0,0 1,0 1,0 1,0 2,0 2,0 0,0 0,0 0,0 0,1 0,1 0,2 0,0 0,1 0,1 0,1 0,2 0,3 0,1 1,2 2,3 1,2 2,3 2,3 0,0 1,-1 2,-3 1,-1 1,-2 1,-3 0,0 1,-1 1,-3 0,0 -1,-1 -1,-1 0,-1 0,-1 0,-2 0,0 0,0 1,0 0,0 0,0 1,0 1,0 1,0 2,0 0,0 0,1 0,4z"
                                />
                                </g>
                                <g id="_1585339344560">
                                <path
                                    class="fil4"
                                    d="M1135 3787c0,1 0,1 -1,2 -7,8 -15,12 -25,12 -11,0 -19,-4 -25,-12 -6,-7 -9,-16 -9,-26 0,-11 3,-20 9,-27 6,-8 14,-12 25,-12 11,0 19,4 25,11 0,1 0,1 0,2 0,0 -1,2 -2,5 -2,3 -3,4 -4,4 0,0 -1,0 -3,-2 -2,-2 -4,-4 -6,-5 -3,-2 -6,-2 -10,-2 -7,0 -12,2 -16,7 -3,5 -5,11 -5,18 0,7 2,13 5,18 4,6 9,8 16,8 4,0 7,-1 10,-2 2,-1 4,-3 6,-5 2,-2 3,-3 3,-3 1,0 2,2 4,5 2,2 3,4 3,4z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M1210 3763c0,10 -3,19 -10,26 -7,8 -15,12 -26,12 -10,0 -19,-4 -25,-12 -7,-7 -10,-16 -10,-26 0,-11 3,-20 10,-27 7,-8 15,-12 25,-12 11,0 19,4 26,12 7,7 10,16 10,27zm-13 -1c0,-6 -2,-12 -6,-18 -4,-5 -10,-8 -17,-8 -6,0 -12,3 -16,9 -5,5 -7,11 -7,18 0,6 2,12 7,17 4,6 10,9 16,9 7,0 13,-3 17,-9 4,-5 6,-11 6,-18z"
                                />
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M1285 3727c0,4 -1,10 -1,18 0,8 0,14 0,18 0,4 0,10 0,17 0,8 0,14 0,18 0,1 0,1 -1,1 -1,0 -2,0 -3,0 -1,0 -2,0 -2,0 -1,0 -2,0 -3,0 -1,0 -2,0 -2,0 -1,0 -2,0 -3,-1 -7,-11 -18,-26 -34,-46 -2,-3 -4,-5 -4,-5 0,0 0,1 0,2 0,5 0,14 0,24 0,11 0,19 0,25 0,1 0,1 -1,1 -1,0 -1,0 -3,0 -1,0 -2,0 -2,0 -1,0 -2,0 -3,0 -1,0 -2,0 -3,0 -1,0 -1,0 -1,-1 0,-4 0,-9 0,-17 1,-8 1,-14 1,-18 0,-4 0,-11 -1,-22 0,-3 0,-8 0,-13l0 -1c0,0 0,-1 1,-1 2,0 4,0 5,0 1,0 2,0 3,0 1,-1 2,-1 3,-1 0,0 1,1 1,2 8,11 21,27 37,49 1,1 2,2 2,2 1,-1 1,-4 1,-10 0,-4 0,-11 -1,-20 0,-9 0,-16 0,-20 0,-2 0,-2 1,-2 0,0 1,0 3,0 1,0 2,0 3,0 0,0 1,0 3,0 1,0 2,0 2,0 1,0 2,0 2,1z"
                                />
                                <path
                                    id="3"
                                    class="fil4"
                                    d="M1346 3737c0,0 0,1 -1,1 -3,0 -7,-1 -13,-1 -6,0 -11,0 -14,0l-4 0c-2,0 -3,0 -4,0 0,0 -1,1 -1,3l0 13c0,2 1,3 2,3 3,0 8,0 15,0 7,0 12,0 16,0 0,0 1,0 1,0 0,1 0,2 0,3 -1,1 -1,2 -1,3 0,0 0,1 1,3 0,1 0,2 0,2 0,1 -1,1 -1,1 -3,0 -7,0 -11,0 -5,0 -9,0 -11,0 -5,0 -8,0 -8,0 -2,0 -3,1 -3,2 0,3 1,8 1,14 0,6 0,11 0,14 0,1 0,1 -1,1 -1,0 -2,0 -3,0 -2,0 -3,0 -4,0 0,0 -1,0 -2,0 -1,0 -2,0 -3,0 -1,0 -1,0 -1,-1 0,-4 0,-10 0,-17 1,-8 1,-14 1,-18 0,-3 -1,-15 -1,-35l0 -1c0,0 0,-1 1,-1 0,0 2,0 7,0 5,0 10,0 15,0 6,0 14,0 24,-1 1,0 2,1 2,2 0,1 0,2 0,4 1,3 1,5 1,6z"
                                />
                                <path
                                    id="4"
                                    class="fil4"
                                    d="M1403 3789c0,0 -1,1 -1,2 0,1 0,2 0,3 -1,1 -1,3 -1,5 0,1 -1,1 -2,1 0,0 -1,0 -2,0 -4,-1 -10,-1 -19,-1 -3,0 -7,0 -12,0 -5,0 -9,0 -12,0 -1,0 -1,0 -1,-1 0,-4 0,-10 0,-18 1,-8 1,-14 1,-17 0,-4 0,-12 -1,-23 0,-3 0,-7 0,-12l0 -1c0,-1 0,-1 1,-1 3,0 6,0 11,0 5,0 9,0 11,0 2,0 6,0 11,0 4,0 8,0 10,0 2,0 3,0 3,1 1,5 1,8 1,9 0,1 0,1 -1,1 -3,0 -8,0 -14,0 -6,-1 -10,-1 -13,-1 -3,0 -5,0 -6,1 0,1 -1,3 -1,6l0 8c0,2 0,3 0,4 1,1 2,1 3,1 0,0 1,0 2,0 1,0 1,0 2,0 6,0 13,0 18,0 2,0 5,-1 8,-1 0,0 1,0 1,1 0,1 0,3 -1,5 0,3 0,4 0,6 0,0 -1,0 -2,0 0,0 -2,0 -4,0 -2,0 -7,0 -14,0 -5,0 -9,0 -10,0 -2,0 -3,1 -3,2 0,0 0,1 0,4l0 8c0,4 1,6 2,7 1,0 3,1 6,1l6 0c3,0 9,-1 21,-2l1 0c0,0 1,1 1,2z"
                                />
                                <path
                                    id="5"
                                    class="fil4"
                                    d="M1467 3799c0,0 0,0 0,0 -1,0 -2,0 -3,0 -2,0 -3,0 -3,0 -1,0 -2,0 -4,0 -1,0 -2,0 -3,0 -1,0 -1,0 -2,-1 -1,-2 -4,-10 -10,-22 0,-1 -1,-2 -3,-2 -1,0 -2,0 -5,0 -5,0 -8,0 -9,0 0,0 -1,1 -1,2 0,3 0,7 1,11 0,5 0,9 0,11 0,1 0,1 -1,1 -1,0 -2,0 -3,0 -2,0 -3,0 -4,0 0,0 -1,0 -2,0 -1,0 -2,0 -3,0 -1,0 -1,0 -1,-1 0,-4 0,-10 0,-17 1,-8 1,-14 1,-18 0,-11 -1,-23 -1,-35l0 -1c-1,-1 0,-1 2,-1 3,0 7,0 13,0 6,-1 11,-1 14,-1 7,0 14,2 18,6 6,4 8,10 8,17 0,6 -1,10 -2,13 -1,3 -4,6 -8,9 -1,0 -1,0 -1,1 0,0 2,5 6,14 4,9 6,13 6,14zm-14 -48c0,-6 -2,-10 -5,-12 -3,-2 -8,-3 -15,-3 -6,0 -8,1 -9,2 0,2 0,7 0,15l0 10c0,0 0,0 1,0 0,0 1,0 3,0 3,0 7,1 11,1 9,0 14,-5 14,-13z"
                                />
                                <path
                                    id="6"
                                    class="fil4"
                                    d="M1524 3789c0,0 0,1 0,2 -1,1 -1,2 -1,3 0,1 0,3 -1,5 0,1 0,1 -1,1 0,0 -1,0 -2,0 -4,-1 -11,-1 -20,-1 -2,0 -6,0 -11,0 -6,0 -9,0 -12,0 -1,0 -2,0 -2,-1 0,-4 1,-10 1,-18 0,-8 1,-14 1,-17 0,-4 -1,-12 -1,-23 0,-3 0,-7 -1,-12l0 -1c0,-1 1,-1 2,-1 2,0 6,0 11,0 5,0 8,0 11,0 2,0 6,0 10,0 5,0 8,0 11,0 1,0 2,0 2,1 1,5 2,8 2,9 0,1 -1,1 -2,1 -3,0 -7,0 -13,0 -6,-1 -11,-1 -14,-1 -3,0 -4,0 -5,1 -1,1 -1,3 -1,6l0 8c0,2 0,3 0,4 0,1 1,1 3,1 0,0 1,0 1,0 1,0 2,0 2,0 7,0 13,0 19,0 2,0 4,-1 7,-1 1,0 1,0 1,1 0,1 0,3 0,5 0,3 -1,4 -1,6 0,0 0,0 -1,0 -1,0 -2,0 -5,0 -2,0 -6,0 -13,0 -6,0 -9,0 -11,0 -1,0 -2,1 -2,2 0,0 0,1 0,4l0 8c0,4 0,6 1,7 1,0 3,1 7,1l6 0c2,0 9,-1 20,-2l1 0c1,0 1,1 1,2z"
                                />
                                <path
                                    id="7"
                                    class="fil4"
                                    d="M1598 3727c0,4 0,10 0,18 -1,8 -1,14 -1,18 0,4 0,10 0,17 1,8 1,14 1,18 0,1 -1,1 -2,1 0,0 -1,0 -2,0 -1,0 -2,0 -3,0 0,0 -1,0 -2,0 -1,0 -2,0 -3,0 0,0 -1,0 -2,-1 -7,-11 -19,-26 -34,-46 -3,-3 -4,-5 -4,-5 -1,0 -1,1 -1,2 0,5 0,14 0,24 1,11 1,19 1,25 0,1 -1,1 -1,1 -1,0 -2,0 -3,0 -1,0 -2,0 -3,0 0,0 -1,0 -3,0 -1,0 -2,0 -2,0 -1,0 -2,0 -2,-1 0,-4 0,-9 1,-17 0,-8 0,-14 0,-18 0,-4 0,-11 0,-22 0,-3 0,-8 -1,-13l0 -1c0,0 1,-1 2,-1 2,0 4,0 5,0 0,0 1,0 3,0 1,-1 2,-1 2,-1 1,0 1,1 2,2 8,11 20,27 37,49 1,1 1,2 2,2 0,-1 0,-4 0,-10 0,-4 0,-11 0,-20 0,-9 -1,-16 -1,-20 0,-2 1,-2 1,-2 1,0 2,0 3,0 2,0 3,0 3,0 1,0 2,0 3,0 1,0 2,0 3,0 1,0 1,0 1,1z"
                                />
                                <path
                                    id="8"
                                    class="fil4"
                                    d="M1667 3787c0,1 0,1 -1,2 -7,8 -15,12 -25,12 -11,0 -19,-4 -25,-12 -6,-7 -9,-16 -9,-26 0,-11 3,-20 9,-27 6,-8 15,-12 25,-12 11,0 19,4 25,11 0,1 1,1 1,2 0,0 -1,2 -3,5 -2,3 -3,4 -4,4 0,0 -1,0 -3,-2 -2,-2 -4,-4 -6,-5 -3,-2 -6,-2 -10,-2 -7,0 -12,2 -16,7 -3,5 -5,11 -5,18 0,7 2,13 5,18 4,6 9,8 16,8 4,0 7,-1 10,-2 2,-1 4,-3 7,-5 1,-2 2,-3 3,-3 0,0 1,2 3,5 2,2 3,4 3,4z"
                                />
                                <path
                                    id="9"
                                    class="fil4"
                                    d="M1723 3789c0,0 -1,1 -1,2 0,1 0,2 0,3 -1,1 -1,3 -1,5 0,1 -1,1 -2,1 0,0 -1,0 -1,0 -5,-1 -11,-1 -20,-1 -3,0 -7,0 -12,0 -5,0 -9,0 -11,0 -2,0 -2,0 -2,-1 0,-4 0,-10 0,-18 1,-8 1,-14 1,-17 0,-4 0,-12 -1,-23 0,-3 0,-7 0,-12l0 -1c0,-1 0,-1 1,-1 3,0 6,0 11,0 5,0 9,0 11,0 3,0 6,0 11,0 4,0 8,0 10,0 2,0 3,0 3,1 1,5 1,8 1,9 0,1 0,1 -1,1 -3,0 -8,0 -14,0 -6,-1 -10,-1 -13,-1 -3,0 -5,0 -6,1 0,1 -1,3 -1,6l0 8c0,2 0,3 0,4 1,1 2,1 3,1 0,0 1,0 2,0 1,0 1,0 2,0 6,0 13,0 18,0 2,0 5,-1 8,-1 0,0 1,0 1,1 0,1 0,3 -1,5 0,3 0,4 0,6 0,0 -1,0 -2,0 0,0 -2,0 -4,0 -2,0 -7,0 -14,0 -5,0 -9,0 -10,0 -2,0 -3,1 -3,2 0,0 0,1 0,4l0 8c0,4 1,6 2,7 1,0 3,1 6,1l6 0c3,0 9,-1 21,-2l1 0c0,0 1,1 1,2z"
                                />
                                <path
                                    id="10"
                                    class="fil4"
                                    d="M1824 3798c0,1 -1,1 -2,1 0,0 -1,0 -3,0 -1,0 -2,0 -2,0 -1,0 -2,0 -3,0 -2,0 -3,0 -3,0 -1,0 -2,0 -2,-1 0,-3 0,-8 1,-14 0,-6 0,-11 0,-14 0,-2 -1,-2 -1,-3 -1,0 -7,0 -18,0 -11,0 -18,0 -19,0 0,1 -1,1 -1,3 0,3 0,7 1,14 0,6 0,10 0,14 0,1 -1,1 -2,1 0,0 -1,0 -3,0 -1,0 -2,0 -2,0 -1,0 -2,0 -3,0 -2,0 -2,0 -3,0 -1,0 -1,0 -1,-1 0,-4 0,-10 0,-17 0,-8 1,-14 1,-18 0,-4 -1,-10 -1,-18 0,-8 0,-14 0,-18 0,-1 0,-1 1,-1 1,0 2,0 3,0 1,0 2,0 3,0 0,0 1,0 3,0 1,0 2,0 3,0 0,0 1,0 1,1 0,3 0,7 -1,13 0,6 0,11 0,14 0,1 0,1 1,2 1,0 7,0 19,0 11,0 17,0 18,0 1,-1 1,-1 1,-3 0,-3 0,-7 0,-13 0,-6 0,-10 0,-13 0,-1 0,-1 1,-1 0,0 1,0 3,0 1,0 2,0 3,0 0,0 1,0 2,0 2,0 3,0 3,0 1,0 2,0 2,1 0,4 -1,10 -1,18 0,8 0,14 0,18 0,4 0,10 0,18 1,7 1,13 1,17z"
                                />
                                <path
                                    id="11"
                                    class="fil4"
                                    d="M1899 3799c0,0 -1,0 -2,0 0,0 -1,0 -2,0 -2,0 -3,0 -3,0 -1,0 -2,0 -3,0 -2,0 -3,0 -3,0 -1,0 -3,-2 -4,-8 -2,-5 -3,-8 -5,-8 -1,0 -4,0 -10,0l-8 0c-5,0 -9,0 -9,0 -2,0 -3,3 -5,8 -1,6 -2,8 -3,8l-12 0c-1,0 -1,0 -1,0 0,-1 0,-2 1,-3l13 -35c1,-3 4,-11 10,-24 1,-3 2,-6 4,-10 0,-2 1,-2 1,-2 1,0 2,0 3,0 2,0 3,0 3,0 1,0 2,0 3,0 1,0 2,-1 3,-1 0,0 1,1 1,2 1,2 5,13 12,32 11,27 16,41 16,41zm-24 -29c-1,-1 -2,-6 -5,-14 -3,-8 -5,-13 -6,-15 -8,18 -11,28 -11,29 0,1 1,2 4,2 0,0 2,0 5,0l5 0c5,0 8,-1 8,-2z"
                                />
                                <path
                                    id="12"
                                    class="fil4"
                                    d="M1955 3788c0,5 -1,8 -1,10 0,1 -1,2 -2,2 -3,0 -6,0 -12,-1 -5,0 -9,0 -11,0 -3,0 -6,0 -11,0 -5,0 -9,0 -11,0 -1,0 -1,0 -1,-1 0,-4 0,-10 0,-17 0,-8 0,-14 0,-18 0,-4 0,-10 0,-18 -1,-8 -1,-14 -1,-18 0,-1 1,-1 2,-1 0,0 1,0 2,0 2,0 3,0 3,0 1,0 2,0 3,0 2,0 3,0 3,0 1,0 1,0 1,1 0,4 0,9 0,17 0,7 0,13 0,16 0,2 0,5 0,9 0,3 0,6 0,8 0,8 0,12 1,12 12,0 22,-1 29,-1 0,0 1,-1 2,-1 1,0 2,0 2,0 1,0 2,0 2,1z"
                                />
                                <path
                                    id="13"
                                    class="fil4"
                                    d="M2010 3788c0,5 0,8 -1,10 0,1 -1,2 -2,2 -2,0 -6,0 -11,-1 -5,0 -9,0 -12,0 -2,0 -6,0 -11,0 -5,0 -8,0 -11,0 -1,0 -1,0 -1,-1 0,-4 0,-10 0,-17 1,-8 1,-14 1,-18 0,-4 0,-10 -1,-18 0,-8 0,-14 0,-18 0,-1 0,-1 1,-1 1,0 2,0 3,0 1,0 2,0 3,0 0,0 1,0 3,0 1,0 2,0 3,0 1,0 1,0 1,1 0,4 0,9 0,17 -1,7 -1,13 -1,16 0,2 0,5 0,9 0,3 0,6 0,8 0,8 0,12 1,12 13,0 23,-1 29,-1 1,0 1,-1 3,-1 1,0 1,0 2,0 1,0 1,0 1,1z"
                                />
                                <rect class="fil7" x="563" y="3394" width="1798" height="881" />
                                <path
                                    class="fil4"
                                    d="M1075 3835c0,1 -1,1 -1,2 -7,7 -15,11 -25,11 -10,0 -18,-3 -24,-11 -6,-7 -8,-15 -8,-26 0,-10 2,-18 8,-25 6,-8 14,-12 24,-12 11,0 19,4 24,11 1,0 1,1 1,1 0,1 -1,3 -3,6 -1,2 -3,4 -3,4 0,0 -1,-1 -3,-3 -2,-2 -4,-3 -6,-4 -3,-2 -6,-3 -9,-3 -7,0 -12,3 -16,8 -3,4 -5,10 -5,17 0,7 2,13 5,17 4,6 9,8 16,8 3,0 6,-1 9,-2 2,-1 4,-3 6,-5 2,-1 3,-2 3,-2 0,0 2,1 4,4 2,2 3,4 3,4z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M1147 3811c0,10 -3,19 -10,26 -6,8 -15,11 -25,11 -9,0 -18,-3 -24,-11 -7,-7 -10,-16 -10,-26 0,-10 3,-18 10,-25 6,-8 15,-12 24,-12 10,0 19,4 25,12 7,7 10,15 10,25zm-12 0c0,-6 -2,-12 -6,-17 -5,-5 -10,-8 -17,-8 -6,0 -11,3 -16,8 -4,5 -6,11 -6,17 0,7 2,13 6,18 5,5 10,7 16,7 7,0 12,-2 17,-7 4,-5 6,-11 6,-18z"
                                />
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M1219 3777c0,4 0,10 -1,18 0,7 0,13 0,17 0,4 0,9 0,17 0,7 0,12 0,16 0,1 0,2 -1,2 -1,0 -1,0 -2,0 -2,0 -2,-1 -3,-1 0,0 -1,1 -2,1 -1,0 -2,0 -3,0 0,0 -1,-1 -2,-2 -7,-10 -18,-24 -33,-44 -2,-3 -4,-4 -4,-5 0,0 0,1 0,2 0,6 0,13 0,24 0,10 0,18 0,23 0,1 0,2 -1,2 0,0 -1,0 -3,0 -1,0 -2,-1 -2,-1 -1,0 -2,1 -3,1 -1,0 -2,0 -3,0 0,0 -1,-1 -1,-1 0,-4 0,-10 1,-17 0,-7 0,-13 0,-17 0,-4 0,-11 0,-22 0,-3 0,-7 -1,-12l0 -1c0,0 1,-1 1,-1 3,0 4,0 6,0 0,0 1,0 2,0 1,0 2,-1 3,-1 0,0 1,1 1,2 8,11 20,26 36,47 1,1 1,2 2,3 0,-2 0,-5 0,-10 0,-4 0,-11 0,-20 0,-9 -1,-15 -1,-19 0,-2 1,-2 1,-2 1,0 2,0 3,0 1,0 2,0 3,0 1,0 1,0 3,0 1,0 2,0 3,0 0,0 1,0 1,1z"
                                />
                                <path
                                    id="3"
                                    class="fil4"
                                    d="M1278 3786c0,1 0,1 -1,1 -3,0 -7,0 -13,0 -6,0 -10,-1 -13,0l-4 0c-2,0 -3,0 -3,0 -1,0 -1,1 -1,3l0 12c0,2 0,4 1,4 3,0 8,-1 15,-1 6,0 11,0 15,0 0,0 1,0 1,0 0,1 0,2 0,3 -1,1 -1,2 -1,3 0,0 0,1 1,2 0,2 0,2 0,3 0,0 -1,1 -1,1 -3,0 -6,0 -11,-1 -5,0 -8,0 -11,0 -4,0 -6,0 -7,0 -2,1 -2,1 -2,2 0,3 0,8 0,14 0,6 0,10 0,13 0,1 0,2 -1,2 -1,0 -2,0 -3,0 -1,0 -2,-1 -3,-1 -1,0 -2,1 -3,1 -1,0 -2,0 -2,0 -1,0 -2,-1 -2,-1 0,-4 1,-10 1,-17 0,-8 0,-13 0,-17 0,-4 0,-15 -1,-34l0 -1c0,0 1,-1 2,-1 0,0 2,0 6,0 5,1 10,1 15,0 6,0 14,0 23,-1 1,0 2,1 2,2 0,1 0,2 0,4 1,3 1,5 1,5z"
                                />
                                <path
                                    id="4"
                                    class="fil4"
                                    d="M1332 3837c0,0 0,1 0,2 0,1 -1,2 -1,2 0,1 0,3 0,6 0,0 -1,0 -2,0 0,0 -1,0 -2,0 -4,0 -10,-1 -19,-1 -2,0 -6,0 -11,1 -5,0 -9,0 -11,0 -1,0 -2,-1 -2,-2 0,-3 1,-9 1,-17 0,-7 1,-13 1,-17 0,-4 -1,-11 -1,-21 0,-3 0,-7 -1,-12l0 -1c0,-1 1,-1 2,-1 2,0 6,0 10,0 5,0 9,0 11,0 2,0 6,0 10,0 5,0 8,0 10,0 2,0 3,0 3,1 0,5 1,8 1,9 0,0 -1,1 -1,1 -3,0 -7,0 -13,-1 -6,0 -10,0 -13,0 -3,0 -5,0 -6,1 0,1 -1,3 -1,5l0 8c0,2 0,3 0,4 1,1 2,1 3,1 0,0 1,0 2,0 1,0 1,0 2,0 6,0 12,0 17,0 2,0 5,0 8,-1 0,0 1,1 1,1 0,1 -1,3 -1,5 0,2 0,4 0,5 0,1 -1,1 -2,1 0,0 -2,0 -4,0 -2,0 -6,-1 -13,-1 -5,0 -9,1 -10,1 -2,0 -3,0 -3,2 0,0 0,1 0,4l0 7c0,4 1,6 2,7 1,0 3,1 6,1l6 0c2,0 9,-1 20,-2l0 0c1,0 1,1 1,2z"
                                />
                                <path
                                    id="5"
                                    class="fil4"
                                    d="M1395 3846c0,1 0,1 -1,1 -1,0 -2,0 -3,0 -1,0 -2,-1 -3,-1 -1,0 -2,1 -3,1 -1,0 -2,0 -3,0 -1,0 -1,-1 -2,-1 -1,-3 -4,-10 -9,-22 -1,-1 -2,-2 -4,-2 0,0 -2,0 -4,0 -5,0 -8,0 -9,0 0,0 -1,1 -1,3 0,2 0,6 1,10 0,5 0,9 0,11 0,1 0,1 -1,1 -1,0 -2,0 -3,0 -2,0 -3,-1 -3,-1 -1,0 -2,1 -3,1 -1,0 -2,0 -3,0 0,0 -1,-1 -1,-1 0,-4 0,-10 1,-17 0,-8 0,-13 0,-17 0,-11 0,-22 -1,-34l0 -1c0,-1 1,-1 2,-1 3,0 7,0 13,0 6,0 10,0 13,0 8,0 14,1 18,5 5,4 8,9 8,17 0,5 -1,9 -2,11 -2,4 -4,6 -8,9 -1,1 -1,1 -1,1 0,1 2,5 6,14 4,8 6,13 6,13zm-14 -45c0,-7 -2,-11 -5,-13 -3,-1 -8,-2 -14,-2 -6,0 -8,0 -9,1 0,2 0,7 0,15l0 10c0,0 0,0 1,0 0,0 1,0 3,0 3,0 6,0 10,0 9,0 14,-4 14,-11z"
                                />
                                <path
                                    id="6"
                                    class="fil4"
                                    d="M1449 3837c0,0 0,1 0,2 0,1 0,2 0,2 -1,1 -1,3 -1,6 0,0 -1,0 -2,0 0,0 0,0 -1,0 -5,0 -11,-1 -20,-1 -2,0 -6,0 -11,1 -5,0 -8,0 -11,0 -1,0 -2,-1 -2,-2 0,-3 1,-9 1,-17 1,-7 1,-13 1,-17 0,-4 0,-11 -1,-21 0,-3 0,-7 0,-12l-1 -1c0,-1 1,-1 2,-1 2,0 6,0 10,0 5,0 9,0 11,0 2,0 6,0 10,0 5,0 8,0 10,0 2,0 3,0 3,1 1,5 1,8 1,9 0,0 0,1 -1,1 -3,0 -7,0 -13,-1 -6,0 -10,0 -13,0 -3,0 -5,0 -5,1 -1,1 -2,3 -2,5l0 8c0,2 0,3 1,4 0,1 1,1 2,1 1,0 1,0 2,0 1,0 1,0 2,0 6,0 12,0 17,0 2,0 5,0 8,-1 0,0 1,1 1,1 0,1 0,3 -1,5 0,2 0,4 0,5 0,1 -1,1 -2,1 0,0 -1,0 -4,0 -2,0 -6,-1 -13,-1 -5,0 -9,1 -10,1 -2,0 -2,0 -3,2 0,0 0,1 0,4l0 7c0,4 1,6 2,7 1,0 3,1 6,1l6 0c2,0 9,-1 20,-2l0 0c1,0 1,1 1,2z"
                                />
                                <path
                                    id="7"
                                    class="fil4"
                                    d="M1521 3777c0,4 0,10 -1,18 0,7 0,13 0,17 0,4 0,9 0,17 0,7 0,12 0,16 0,1 0,2 -1,2 -1,0 -1,0 -2,0 -1,0 -2,-1 -3,-1 0,0 -1,1 -2,1 -1,0 -2,0 -3,0 0,0 -1,-1 -2,-2 -7,-10 -18,-24 -33,-44 -2,-3 -3,-4 -4,-5 0,0 0,1 0,2 0,6 0,13 0,24 0,10 0,18 0,23 0,1 0,2 -1,2 0,0 -1,0 -2,0 -2,0 -2,-1 -3,-1 -1,0 -1,1 -3,1 -1,0 -2,0 -2,0 -1,0 -2,-1 -2,-1 0,-4 1,-10 1,-17 0,-7 0,-13 0,-17 0,-4 0,-11 0,-22 0,-3 0,-7 -1,-12l0 -1c0,0 1,-1 2,-1 2,0 4,0 5,0 0,0 1,0 2,0 2,0 2,-1 3,-1 0,0 1,1 2,2 7,11 19,26 35,47 1,1 2,2 2,3 0,-2 0,-5 0,-10 0,-4 0,-11 0,-20 0,-9 0,-15 0,-19 0,-2 0,-2 1,-2 0,0 1,0 2,0 2,0 2,0 3,0 1,0 2,0 3,0 1,0 2,0 3,0 0,0 1,0 1,1z"
                                />
                                <path
                                    id="8"
                                    class="fil4"
                                    d="M1587 3835c0,1 0,1 -1,2 -6,7 -14,11 -24,11 -10,0 -18,-3 -24,-11 -6,-7 -9,-15 -9,-26 0,-10 3,-18 9,-25 6,-8 14,-12 24,-12 10,0 18,4 24,11 0,0 1,1 1,1 0,1 -1,3 -3,6 -2,2 -3,4 -3,4 -1,0 -2,-1 -3,-3 -2,-2 -4,-3 -6,-4 -3,-2 -6,-3 -10,-3 -6,0 -11,3 -15,8 -3,4 -5,10 -5,17 0,7 2,13 5,17 4,6 9,8 15,8 4,0 7,-1 10,-2 2,-1 4,-3 6,-5 2,-1 3,-2 3,-2 0,0 1,1 3,4 2,2 3,4 3,4z"
                                />
                                <path
                                    id="9"
                                    class="fil4"
                                    d="M1641 3837c0,0 0,1 -1,2 0,1 0,2 0,2 0,1 -1,3 -1,6 0,0 -1,0 -1,0 -1,0 -1,0 -2,0 -4,0 -11,-1 -19,-1 -3,0 -7,0 -12,1 -4,0 -8,0 -11,0 -1,0 -1,-1 -1,-2 0,-3 0,-9 0,-17 1,-7 1,-13 1,-17 0,-4 0,-11 -1,-21 0,-3 0,-7 0,-12l0 -1c0,-1 0,-1 1,-1 2,0 6,0 11,0 4,0 8,0 10,0 2,0 6,0 10,0 5,0 8,0 11,0 1,0 2,0 2,1 1,5 1,8 1,9 0,0 0,1 -1,1 -3,0 -7,0 -13,-1 -6,0 -10,0 -13,0 -3,0 -5,0 -5,1 -1,1 -1,3 -1,5l0 8c0,2 0,3 0,4 0,1 1,1 2,1 1,0 1,0 2,0 1,0 1,0 2,0 6,0 12,0 18,0 2,0 4,0 7,-1 1,0 1,1 1,1 0,1 0,3 0,5 -1,2 -1,4 -1,5 0,1 0,1 -1,1 -1,0 -2,0 -5,0 -2,0 -6,-1 -13,-1 -5,0 -9,1 -10,1 -1,0 -2,0 -2,2 0,0 0,1 0,4l0 7c0,4 0,6 1,7 1,0 3,1 7,1l5 0c2,0 9,-1 20,-2l1 0c0,0 1,1 1,2z"
                                />
                                <path
                                    id="10"
                                    class="fil4"
                                    d="M1738 3846c0,0 0,1 -1,1 -1,0 -2,0 -3,0 -1,0 -2,-1 -3,-1 0,0 -1,1 -3,1 -1,0 -2,0 -3,0 0,0 -1,-1 -1,-1 0,-3 0,-8 1,-14 0,-6 0,-11 0,-14 0,-1 -1,-2 -1,-2 -1,0 -7,0 -18,0 -10,0 -16,0 -17,0 -1,0 -1,1 -1,2 0,3 0,8 0,14 0,6 0,10 0,13 0,1 0,2 -1,2 -1,0 -2,0 -3,0 -1,0 -2,-1 -3,-1 -1,0 -1,1 -3,1 -1,0 -2,0 -2,0 -1,0 -2,-1 -2,-1 0,-4 1,-10 1,-17 0,-7 0,-13 0,-17 0,-4 0,-10 0,-17 0,-8 -1,-14 -1,-18 0,-1 1,-1 2,-1 0,0 1,0 2,0 2,0 3,0 3,0 1,0 2,0 3,0 1,0 2,0 3,0 1,0 1,0 1,1 0,3 0,7 0,13 -1,6 -1,10 -1,13 0,1 1,1 1,2 1,0 7,0 18,0 11,0 17,0 18,0 1,-1 1,-1 1,-3 0,-2 0,-7 0,-12 0,-6 -1,-10 -1,-13 0,-1 1,-1 2,-1 0,0 1,0 2,0 2,0 3,0 3,0 1,0 2,0 3,0 1,0 2,0 3,0 1,0 1,0 1,1 0,4 0,10 0,18 -1,7 -1,13 -1,17 0,4 0,10 1,17 0,7 0,13 0,17z"
                                />
                                <path
                                    id="11"
                                    class="fil4"
                                    d="M1810 3846c0,1 0,1 -1,1 0,0 -1,0 -3,0 -1,0 -2,0 -2,0 -1,0 -2,0 -3,0 -2,0 -3,0 -3,0 -1,0 -2,-3 -4,-8 -1,-5 -3,-8 -4,-8 -1,0 -5,0 -10,0l-8 0c-5,0 -8,0 -9,0 -1,0 -3,3 -4,8 -2,5 -3,8 -4,8l-11 0c0,0 -1,0 -1,-1 0,0 0,-1 1,-2l12 -34c2,-3 5,-11 10,-24 1,-2 2,-5 4,-9 0,-2 1,-2 1,-2 1,0 2,0 3,0 2,0 2,0 3,0 1,0 2,0 3,0 1,0 2,0 3,0 0,0 0,0 1,1 1,2 5,13 12,31 9,26 14,39 14,39zm-23 -28c0,0 -2,-5 -5,-13 -3,-7 -4,-12 -5,-15 -7,18 -11,27 -11,28 0,1 1,2 4,2 0,0 2,0 5,0l5 0c5,0 7,0 7,-2z"
                                />
                                <path
                                    id="12"
                                    class="fil4"
                                    d="M1864 3836c0,5 0,8 -1,10 0,1 0,1 -1,1 -3,0 -7,0 -12,0 -4,0 -8,-1 -11,-1 -2,0 -6,1 -10,1 -5,0 -8,0 -11,0 -1,0 -1,-1 -1,-1 0,-4 0,-10 0,-17 1,-8 1,-13 1,-17 0,-4 -1,-10 -1,-17 0,-8 0,-14 0,-18 0,-1 0,-1 1,-1 1,0 1,0 3,0 1,0 2,0 3,0 0,0 1,0 2,0 2,0 3,0 3,0 1,0 1,0 1,1 0,4 0,9 0,16 0,7 0,13 0,16 0,2 0,5 0,8 0,4 0,6 0,8 0,8 0,11 0,11 13,0 22,0 29,0 0,0 1,-1 2,-1 1,0 2,0 2,0 1,0 1,0 1,1z"
                                />
                                <path
                                    id="13"
                                    class="fil4"
                                    d="M1918 3836c0,5 -1,8 -1,10 0,1 -1,1 -2,1 -2,0 -6,0 -11,0 -5,0 -9,-1 -11,-1 -3,0 -6,1 -11,1 -4,0 -8,0 -10,0 -1,0 -2,-1 -2,-1 0,-4 1,-10 1,-17 0,-8 0,-13 0,-17 0,-4 0,-10 0,-17 -1,-8 -1,-14 -1,-18 0,-1 1,-1 1,-1 1,0 2,0 3,0 1,0 2,0 3,0 1,0 2,0 3,0 1,0 2,0 3,0 0,0 1,0 1,1 0,4 0,9 -1,16 0,7 0,13 0,16 0,2 0,5 0,8 0,4 0,6 0,8 0,8 0,11 1,11 12,0 22,0 28,0 0,0 1,-1 2,-1 1,0 2,0 3,0 0,0 1,0 1,1z"
                                />
                                </g>
                                <g id="_1585339337264">
                                <path
                                    class="fil8"
                                    d="M437 6030c5,-4 8,-10 11,-14 31,-40 27,-28 38,-38 -13,-5 -19,-13 -26,-24 -5,-7 -18,-23 -21,-29 2,-3 3,-3 5,-6l16 -21c11,-12 10,-15 29,-21 -11,-6 -22,-9 -31,-22l-20 -36c5,-4 7,-7 11,-13l22 -28 15 -10c-25,-7 -39,-40 -49,-47l0 309z"
                                />
                                <path
                                    class="fil8"
                                    d="M453 5816l10 8c2,1 2,1 4,2l33 42c-2,5 -7,11 -10,17 -3,7 -6,11 -10,17 -7,12 -16,17 -31,22 7,4 10,4 16,8 8,6 16,18 23,26 4,5 6,10 11,14 -2,4 -1,3 -5,8 -8,10 -24,35 -33,42 -3,2 -6,3 -9,5 8,4 7,3 15,10l34 41c2,-11 0,-64 0,-78 -1,-46 0,-111 0,-159l0 -69c0,-6 2,-5 0,-7 -4,11 1,2 -9,15l-8 10c-13,15 -11,16 -31,26z"
                                />
                                <path
                                    class="fil9"
                                    d="M576 5879l14 0c2,8 -1,13 2,16 3,-4 10,-10 14,-13l30 -30c6,-5 11,-7 15,-15 -16,-13 -56,-55 -61,-59l0 17 -16 1c-2,8 -1,32 -1,43 1,10 -1,33 3,40z"
                                />
                                <path
                                    class="fil8"
                                    d="M437 5715c5,-4 9,-9 12,-14l25 -28c4,-4 10,-7 17,-10 -22,-5 -45,-46 -53,-50l-1 102z"
                                />
                                <path
                                    class="fil8"
                                    d="M447 5712c6,1 13,6 16,9 3,3 11,10 13,13 5,6 20,25 25,28l-1 -101c-17,13 -23,38 -53,51z"
                                />
                                <path
                                    class="fil9"
                                    d="M521 5761c0,5 12,3 23,3 -7,7 -23,7 -23,15 0,5 10,3 15,3 7,0 14,1 20,0l1 -5 -23 -1 23 -10 0 -8c-7,-1 -14,0 -21,0 -4,0 -15,-3 -15,3z"
                                />
                                <path
                                    class="fil9"
                                    d="M521 5868l0 5 23 1c-8,8 -26,6 -22,18l34 1 1 -6 -23 0 23 -11 0 -8 -36 0z"
                                />
                                <path
                                    class="fil9"
                                    d="M541 5819l10 0 0 6c-6,4 -11,3 -10,-6zm-20 0l13 0c1,8 -6,7 -13,8l0 7c6,-1 12,-2 16,-5 1,1 9,9 16,2 5,-4 4,-11 3,-18l-35 -1 0 7z"
                                />
                                <path
                                    class="fil9"
                                    d="M536 5847l13 2 -13 4 0 -6zm-6 -1c0,13 -1,7 -6,10 -5,2 -3,1 -3,7l36 -8 0 -9 -36 -9c0,9 0,7 9,9z"
                                />
                                <path
                                    class="fil9"
                                    d="M521 5753l6 0 0 -12 9 0 0 11 6 0c0,-14 0,-11 8,-11 1,9 -3,12 6,12l0 -18c-6,-1 -20,-1 -26,-1 -12,0 -9,-2 -9,19z"
                                />
                                <path
                                    class="fil9"
                                    d="M521 5944l6 0 1 -13 8 0 0 11c9,0 7,-1 7,-11l7 0c0,10 -2,12 6,12l1 -18 -36 -1 0 20z"
                                />
                                <path
                                    class="fil9"
                                    d="M522 5920l6 -1c-6,-21 23,-17 23,-6 0,4 -3,7 2,7 0,0 6,3 4,-8 -1,-8 -6,-12 -13,-14 -15,-4 -28,6 -22,22z"
                                />
                                <path
                                    class="fil9"
                                    d="M550 5794c-7,0 -24,-1 -29,1l0 5 27 1 2 4c1,3 -2,4 7,4l0 -22 -7 -1 0 8z"
                                />
                                <path class="fil10" d="M551 5825l0 -6 -10 0c-1,9 4,10 10,6z" />
                                <polygon class="fil10" points="536,5853 549,5849 536,5847 " />
                                <path
                                    class="fil11"
                                    d="M592 5895c-3,-3 0,-8 -2,-16l-14 0c4,2 7,1 13,1l0 17c5,-1 1,1 3,-2z"
                                />
                                </g>
                                <g id="_1585339335728">
                                <?php 
                                    $block1 = CheckAllStoreBlock('a1')[0]['status'];
                                    if($block1 == 'occupied'){
                                ?>
                                <rect id="a1" style="fill: red" data-set="true" class="a_block block_svg_1" x="1781" y="4275" width="223" height="230" />
                                <?php } else{?>
                                <rect id="a1" data-set="false" class="a_block block_svg_1" x="1781" y="4275" width="223" height="230" />
                                <?php }?>

                                <path
                                    class="fil4"
                                    d="M1877 4416l-13 0 0 4c0,0 0,0 0,0 -1,1 -1,2 -1,2 0,1 1,2 3,2 0,1 1,1 1,1 0,1 0,1 0,2 0,1 0,2 0,2 0,0 0,0 -1,0l-13 0c-1,0 -1,0 -1,-1 0,-2 1,-3 2,-4 1,0 1,-1 2,-2l9 -45c0,-1 0,-1 0,-2 0,0 -1,-1 -2,-2 -1,0 -1,-1 -1,-2 0,-1 0,-2 0,-2 0,-1 1,-1 2,-1l19 0c1,0 2,1 2,1 1,1 1,3 2,6 0,1 0,2 0,3l8 42c1,2 2,3 3,4 1,1 1,1 1,1 0,0 0,1 0,2 0,1 0,2 0,2 0,0 -1,0 -2,0l-22 0c0,0 -1,0 -1,-1 0,-1 1,-2 1,-2 0,-1 0,-1 1,-1 1,-1 2,-2 2,-2 0,-1 0,-3 -1,-7zm-6 -33l-6 29 11 0 -5 -29z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M1911 4385c-3,0 -6,1 -8,1 -1,0 -2,-1 -2,-2l0 -1c0,-1 1,-1 1,-1 0,-1 1,-1 2,-1 2,-1 4,-2 7,-3 2,-2 5,-4 8,-7 2,-2 3,-3 3,-3 1,0 1,0 2,0l4 0 0 55c0,0 1,1 2,1 1,1 1,1 2,1 0,1 0,2 0,3 0,1 -1,1 -2,1l-22 0c-1,0 -2,0 -2,0 0,0 -1,-1 -1,-2 0,-1 1,-2 1,-2 0,0 1,-1 2,-1 2,0 3,-1 3,-2l0 -37z"
                                />
                                </g>
                                <?php 
                                    $block2 = CheckAllStoreBlock('a6')[0]['status'];
                                    if($block2 == 'occupied'){
                                ?>
                                <rect id="a6" class="a_block block_svg_1" data-set="true" style="fill:red" x="836" y="5998" width="645" height="410" />
                                <?php } else{?>
                                    <rect id="a6" class="a_block block_svg_1" data-set="false" x="836" y="5998" width="645" height="410" />
                                <?php }?>
                                
                                
                                <path
                                class="fil4"
                                d="M1112 6250l-17 0 -1 6c0,0 0,0 0,1 -1,1 -1,2 -1,3 0,2 1,3 4,4 1,1 1,2 2,2 0,1 0,2 0,4 0,2 0,3 0,3 0,1 -1,1 -2,1l-18 0c-1,0 -2,-1 -2,-4 0,-2 1,-4 3,-6 1,-1 2,-3 2,-4l13 -83c1,-1 1,-3 1,-4 0,-1 -1,-2 -3,-3 -1,-1 -2,-2 -2,-4 0,-3 1,-4 1,-5 0,0 1,-1 2,-1l27 0c2,0 3,1 3,3 1,1 2,4 2,10 1,2 1,4 1,6l12 77c0,4 2,7 4,8 0,1 1,1 1,2 0,0 0,1 0,3 0,2 0,3 0,4 -1,0 -1,1 -2,1l-32 0c0,0 -1,-1 -1,-3 0,-2 0,-4 0,-4 1,-1 1,-1 2,-2 2,-1 3,-3 3,-4 0,-2 -1,-6 -2,-11zm-8 -63l-8 54 16 0 -8 -54z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M1175 6198c5,-5 9,-7 14,-7 7,0 12,3 17,10 5,6 7,16 7,28 0,14 -3,24 -9,33 -5,9 -13,13 -23,13 -7,0 -12,-2 -17,-5 -5,-4 -8,-10 -11,-17 -3,-8 -5,-18 -5,-31 0,-15 3,-27 7,-36 4,-10 10,-16 18,-20 8,-4 17,-6 26,-6 2,0 4,0 5,0 1,0 1,1 1,2 0,4 0,6 0,6 -1,1 -2,1 -4,1 -4,0 -9,1 -13,3 -5,2 -8,5 -10,9 -2,4 -3,9 -3,17zm11 10c0,-1 0,-3 -1,-4 -1,-1 -2,-1 -4,-1 -3,0 -5,2 -5,8l0 50c0,1 0,2 1,3 1,1 3,2 4,2 2,0 3,-1 4,-2 1,-2 1,-5 1,-9l0 -47z"
                                />
                                <?php 
                                    $block2 = CheckAllStoreBlock('a7')[0]['status'];
                                    if($block2 == 'occupied'){
                                ?>
                                <rect id="a7" data-set="true" style="fill: red" class="a_block block_svg_1" x="836" y="6530" width="645" height="316" />
                                <?php } else{?>
                                    <rect id="a7" data-set="false" class="a_block block_svg_1" x="836" y="6530" width="645" height="316" />
                                <?php }?>

                                
                                <path
                                class="fil4"
                                d="M1112 6728l-17 0 -1 7c0,0 0,0 0,0 -1,2 -1,3 -1,4 0,2 1,3 4,4 1,1 1,2 2,2 0,1 0,2 0,3 0,2 0,4 0,4 0,0 -1,1 -2,1l-18 0c-1,0 -2,-2 -2,-4 0,-2 1,-4 3,-6 1,-1 2,-3 2,-5l13 -82c1,-2 1,-3 1,-4 0,-1 -1,-2 -3,-4 -1,0 -2,-1 -2,-3 0,-3 1,-4 1,-5 0,-1 1,-1 2,-1l27 0c2,0 3,1 3,2 1,2 2,5 2,10 1,2 1,4 1,6l12 78c0,3 2,6 4,8 0,1 1,1 1,2 0,0 0,1 0,2 0,3 0,4 0,5 -1,0 -1,1 -2,1l-32 0c0,0 -1,-1 -1,-3 0,-2 0,-4 0,-4 1,-1 1,-2 2,-2 2,-1 3,-3 3,-4 0,-2 -1,-6 -2,-12zm-8 -62l-8 54 16 0 -8 -54z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M1196 6661l-30 0c-2,0 -4,2 -5,5 -1,2 -1,3 -2,4 0,0 -2,1 -7,1 -1,0 -2,-1 -2,-2l0 -1 2 -24c1,-2 1,-3 1,-3 1,-1 2,-1 4,-1l54 0c1,0 2,0 2,0 0,1 0,1 0,2l0 3c0,1 0,3 -2,6 -3,6 -7,16 -11,31 -4,14 -7,29 -7,46 0,7 1,11 1,12 1,2 2,3 3,4 1,0 2,1 2,4 0,2 0,4 -1,4 0,0 -1,1 -2,1l-30 0c-1,0 -2,-1 -2,-1 0,0 -1,-2 -1,-4 0,-2 1,-3 1,-4 0,0 1,-1 2,-1 1,-1 1,-1 2,-2 0,-1 0,-2 0,-4 0,-6 1,-15 4,-25 3,-10 7,-20 13,-30l11 -21z"
                                />
                                <?php 
                                    $block2 = CheckAllStoreBlock('a4')[0]['status'];
                                    if($block2 == 'occupied'){
                                ?>
                                <rect class="a_block block_svg_1" style="fill: red" data-set="true" id="a4" x="782" y="5146" width="305" height="410" />
                                <?php } else{?>
                                    <rect class="a_block block_svg_1" data-set="false" id="a4" x="782" y="5146" width="305" height="410" />
                                <?php }?>

                                
                                
                                <?php 
                                    $block2 = CheckAllStoreBlock('a5')[0]['status'];
                                    if($block2 == 'occupied'){
                                ?>
                                <rect class="a_block block_svg_1" style="fill: red" data-set="true" id="a5" x="1208" y="5146" width="305" height="410" />
                                <?php } else{?>
                                <rect class="a_block block_svg_1" data-set="false" id="a5" x="1208" y="5146" width="305" height="410" />
                                <?php }?>

                                <path
                                class="fil4"
                                d="M898 5399l-17 0 0 6c0,1 0,1 -1,1 0,1 0,2 0,3 0,2 1,3 3,5 1,0 2,1 2,1 0,1 0,2 0,4 0,1 0,3 0,3 0,0 -1,0 -1,0l-18 0c-1,0 -2,-1 -2,-3 0,-2 1,-4 3,-6 1,-1 2,-3 2,-4l13 -80c0,-1 0,-2 0,-3 0,-1 -1,-3 -3,-4 -1,0 -1,-1 -1,-3 0,-3 0,-4 0,-5 1,0 1,-1 3,-1l25 0c2,0 3,1 4,3 0,1 1,4 2,9 0,2 0,4 0,6l12 74c0,4 1,7 3,9 1,0 1,0 2,1 0,0 0,1 0,2 0,3 0,4 -1,5 0,0 -1,0 -2,0l-30 0c-1,0 -1,0 -1,-2 0,-2 0,-4 0,-4 1,-1 1,-1 2,-2 2,-1 3,-2 3,-4 0,-1 -1,-5 -2,-11zm-8 -60l-8 52 15 0 -7 -52z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M987 5383l5 0c2,0 3,1 3,1 1,1 1,2 1,3l0 4c0,1 0,2 -1,2 0,1 -1,1 -2,1l-6 0 0 13c0,3 1,5 3,6 2,1 2,2 2,4l0 3c0,1 0,2 0,2 0,0 -1,0 -3,0l-28 0c-1,0 -2,0 -3,0 0,-1 0,-2 0,-5 0,-2 1,-3 2,-4 2,-1 3,-2 3,-4l0 -15 -27 0c-2,0 -3,0 -3,0 0,-1 0,-2 0,-3l0 -8c0,0 0,-1 0,-2 0,0 1,-2 3,-5l38 -60c1,-2 1,-2 2,-3 1,0 3,0 6,0 2,0 4,0 4,0 0,0 1,1 1,3l0 67zm-24 -33l-21 33 21 0 0 -33z"
                                />
                                <path
                                class="fil4"
                                d="M1324 5399l-17 0 -1 6c0,1 0,1 0,1 0,1 -1,2 -1,3 0,2 2,3 4,5 1,0 1,1 2,1 0,1 0,2 0,4 0,1 0,3 0,3 0,0 -1,0 -2,0l-17 0c-1,0 -2,-1 -2,-3 0,-2 1,-4 2,-6 2,-1 3,-3 3,-4l13 -80c0,-1 0,-2 0,-3 0,-1 -1,-3 -3,-4 -1,0 -1,-1 -1,-3 0,-3 0,-4 0,-5 0,0 1,-1 2,-1l26 0c2,0 3,1 3,3 1,1 2,4 2,9 1,2 1,4 1,6l11 74c1,4 2,7 4,9 1,0 1,0 1,1 0,0 0,1 0,2 0,3 0,4 0,5 0,0 -1,0 -2,0l-30 0c-1,0 -1,0 -1,-2 0,-2 0,-4 0,-4 0,-1 1,-1 2,-2 2,-1 2,-2 2,-4 0,-1 0,-5 -1,-11zm-8 -60l-8 52 15 0 -7 -52z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M1368 5314l32 0c2,0 3,0 3,-1 1,0 2,-1 2,-1 1,0 1,0 3,0 1,0 3,0 3,0 1,0 1,1 1,2 0,0 0,1 0,2l-2 15c0,1 0,2 0,2 -1,1 -1,1 -3,1l-32 0 -1 21c5,-3 10,-5 15,-5 9,0 16,4 22,10 6,7 9,16 9,26 0,11 -4,20 -10,27 -7,7 -15,11 -25,11 -8,0 -14,-3 -18,-8 -5,-5 -7,-10 -7,-16 0,-3 1,-6 3,-8 1,-3 4,-4 7,-4 2,0 5,1 6,3 2,2 3,4 3,7 0,2 0,3 -1,5 0,3 -1,4 -1,5 0,2 1,3 2,5 1,1 3,2 6,2 2,0 3,-1 5,-2 1,-1 2,-2 3,-5 0,-2 0,-6 0,-12l0 -12c0,-9 0,-16 -2,-19 -1,-3 -4,-5 -7,-5 -5,0 -8,3 -10,9 -1,2 -1,3 -2,3 0,0 -1,1 -2,1l-3 0c-2,0 -3,-1 -3,-2 0,-1 0,-1 0,-2l4 -55z"
                                />
                                <?php 
                                    $block2 = CheckAllStoreBlock('a3')[0]['status'];
                                    if($block2 == 'occupied'){
                                ?>
                                <rect style="fill: red" class="a_block block_svg_1" data-set="true" id="a3"  x="1208" y="4508" width="305" height="410" />
                                <?php } else{?>
                                <rect class="a_block block_svg_1" data-set="false" id="a3"  x="1208" y="4508" width="305" height="410" />
                                <?php }?>

                                
                                <?php 
                                    $block2 = CheckAllStoreBlock('a2')[0]['status'];
                                    if($block2 == 'occupied'){
                                ?>
                                <rect style="fill: red" class="a_block block_svg_1" data-set="true" data-value='A2' id="a2" x="782" y="4508" width="305" height="410" />
                                <?php } else{?>
                                <rect class="a_block block_svg_1" data-set="false" data-value='A2' id="a2" x="782" y="4508" width="305" height="410" />
                                <?php }?>

                                <path
                                    style="fill: #fff;"
                                d="M898 4761l-17 0 0 6c0,0 0,0 -1,1 0,1 0,2 0,3 0,2 1,3 3,4 1,1 2,1 2,2 0,1 0,2 0,3 0,2 0,3 0,3 0,1 -1,1 -1,1l-18 0c-1,0 -2,-1 -2,-3 0,-3 1,-5 3,-6 1,-1 2,-3 2,-5l13 -79c0,-1 0,-2 0,-3 0,-2 -1,-3 -3,-4 -1,-1 -1,-2 -1,-4 0,-2 0,-4 0,-4 1,-1 1,-1 3,-1l25 0c2,0 3,1 4,2 0,2 1,5 2,10 0,2 0,4 0,6l12 74c0,4 1,6 3,8 1,1 1,1 2,1 0,1 0,2 0,3 0,2 0,4 -1,4 0,1 -1,1 -2,1l-30 0c-1,0 -1,-1 -1,-2 0,-3 0,-4 0,-5 1,0 1,-1 2,-1 2,-1 3,-3 3,-4 0,-2 -1,-5 -2,-11zm-8 -61l-8 53 15 0 -7 -53z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M947 4764l34 0c1,0 2,-1 3,-2 1,-1 2,-3 3,-6 0,-2 0,-3 1,-3 1,0 2,-1 4,-1 2,0 4,1 4,2 0,1 0,1 0,2 -1,1 -1,4 -2,8 -1,5 -1,10 -2,13 -1,4 -2,6 -2,7 0,0 -1,0 -3,0l-54 0 0 -16c0,-2 2,-5 6,-8 2,-2 6,-7 13,-16 7,-8 12,-15 14,-21 2,-5 3,-13 3,-22 0,-7 -1,-12 -2,-14 -2,-3 -4,-4 -7,-4 -2,0 -3,1 -5,2 -1,1 -1,3 -1,5 0,1 0,2 0,4 0,2 0,4 0,5 0,5 -1,8 -3,10 -1,2 -4,3 -7,3 -3,0 -5,-1 -7,-3 -2,-3 -3,-6 -3,-9 0,-7 3,-13 8,-18 6,-5 13,-8 22,-8 9,0 16,3 22,9 6,6 9,13 9,22 0,5 -1,10 -3,15 -2,4 -5,8 -9,12 -3,4 -9,8 -16,14 -9,7 -16,13 -20,18z"
                                />
                                <path
                                class="fil4"
                                d="M1324 4761l-17 0 -1 6c0,0 0,0 0,1 0,1 -1,2 -1,3 0,2 2,3 4,4 1,1 1,1 2,2 0,1 0,2 0,3 0,2 0,3 0,3 0,1 -1,1 -2,1l-17 0c-1,0 -2,-1 -2,-3 0,-3 1,-5 2,-6 2,-1 3,-3 3,-5l13 -79c0,-1 0,-2 0,-3 0,-2 -1,-3 -3,-4 -1,-1 -1,-2 -1,-4 0,-2 0,-4 0,-4 0,-1 1,-1 2,-1l26 0c2,0 3,1 3,2 1,2 2,5 2,10 1,2 1,4 1,6l11 74c1,4 2,6 4,8 1,1 1,1 1,1 0,1 0,2 0,3 0,2 0,4 0,4 0,1 -1,1 -2,1l-30 0c-1,0 -1,-1 -1,-2 0,-3 0,-4 0,-5 0,0 1,-1 2,-1 2,-1 2,-3 2,-4 0,-2 0,-5 -1,-11zm-8 -61l-8 53 15 0 -7 -53z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M1396 4725c16,5 24,14 24,29 0,6 -1,12 -4,16 -3,5 -7,9 -12,11 -6,3 -11,4 -17,4 -8,0 -14,-2 -19,-7 -5,-5 -7,-11 -7,-17 0,-3 1,-6 2,-8 2,-3 4,-4 7,-4 3,0 6,1 7,3 2,2 3,5 3,8 0,1 -1,3 -1,6 0,1 0,2 0,3 0,2 0,4 1,5 2,2 3,2 5,2 3,0 6,-1 7,-3 1,-2 2,-6 2,-12 0,-1 0,-2 0,-4l-1 -16c-1,-4 -2,-6 -3,-8 -2,-1 -3,-2 -5,-2 -2,-1 -5,-1 -8,-1l-2 0c-2,0 -2,0 -2,-2l-1 -3c0,0 0,0 0,-1 0,-2 1,-3 3,-3 6,0 9,0 12,-1 2,-1 3,-2 4,-4 1,-2 1,-6 1,-12 0,-9 0,-14 -1,-17 -1,-3 -3,-4 -6,-4 -1,0 -3,0 -4,1 -2,1 -2,3 -2,5 0,1 0,2 0,5 1,3 1,5 1,7 0,2 -1,4 -2,6 -2,1 -4,2 -7,2 -3,0 -5,-1 -7,-3 -1,-3 -2,-6 -2,-9 0,-7 2,-12 7,-17 5,-4 11,-7 20,-7 9,0 16,3 21,9 5,6 8,12 8,19 0,6 -2,10 -5,15 -4,4 -9,7 -15,9l-2 0z"
                                />
                                <g id="_1585339329648">
                                <path
                                    class="fil13"
                                    d="M2268 4332l0 -9c3,0 6,0 9,0 5,1 6,1 7,0l-56 -43 -1 0 -55 42c-2,1 0,-1 -2,2 25,0 14,-1 17,8 1,2 0,1 1,2 3,3 60,1 72,1 5,0 7,2 8,-3z"
                                />
                                <g>
                                    <path
                                    class="fil13"
                                    d="M2264 4356l2 2c0,0 0,0 0,0 0,1 1,2 1,2 8,15 8,13 15,13l0 -26 -6 0 0 18c-1,-3 -10,-16 -11,-18l-7 0 0 26 6 0 0 -17z"
                                    />
                                    <path
                                    class="fil13"
                                    d="M2151 4373l6 0 0 -18 11 18 7 0 0 -26 -6 0 0 18c-3,-4 -7,-13 -11,-18l-7 0 0 26z"
                                    />
                                    <path
                                    class="fil13"
                                    d="M2210 4352c4,0 9,-1 8,3 0,4 -4,4 -8,4l0 -7zm10 9c10,-10 1,-14 -10,-14 -9,1 -6,1 -6,26l6 0c2,-8 -3,-12 6,-9l3 9 6 0c-1,-6 -2,-8 -5,-12z"
                                    />
                                    <path
                                    class="fil13"
                                    d="M2241 4352l3 10 -7 0 4 -10zm-4 14c9,0 7,0 9,3 0,1 1,3 1,4l6 0c0,-4 -6,-21 -8,-26l-9 1 -8 25 6 0 3 -7z"
                                    />
                                    <polygon
                                    class="fil13"
                                    points="2135,4352 2146,4352 2146,4347 2128,4347 2128,4373 2146,4373 2147,4368 2135,4368 2135,4362 2145,4362 2145,4358 2135,4358 2135,4355 "
                                    />
                                    <polygon
                                    class="fil13"
                                    points="2319,4352 2331,4352 2330,4347 2313,4347 2313,4373 2331,4373 2331,4368 2320,4368 2319,4362 2330,4362 2330,4358 2320,4358 2319,4355 "
                                    />
                                    <path
                                    class="fil13"
                                    d="M2309 4348c-6,-1 -12,-1 -16,2 -4,2 -7,6 -7,12 1,9 10,12 18,11 4,0 5,0 4,-4 -1,0 -1,0 -1,0l-5 -1c-2,0 -3,0 -5,0 -7,-3 -6,-20 10,-15l2 -5z"
                                    />
                                    <polygon
                                    class="fil13"
                                    points="2193,4352 2200,4352 2200,4349 2200,4347 2179,4348 2178,4352 2186,4352 2186,4373 2193,4373 "
                                    />
                                </g>
                                </g>
                                <g id="_1585336151648">
                                <path
                                    class="fil3"
                                    d="M7311 5748l14 0c0,-5 0,-9 0,-14 0,-8 -1,-9 1,-11l66 87 0 2 -64 85c-3,3 1,1 -4,3 0,-38 1,-21 -13,-26 -3,-1 -1,0 -3,-2 -4,-4 -1,-93 -2,-111 0,-8 -2,-11 5,-13z"
                                />
                                <g>
                                    <path
                                    class="fil3"
                                    d="M7260 5755l3 -3c0,-1 1,-1 1,-1 0,0 2,-1 3,-2 23,-12 20,-12 20,-22l-40 0 0 9 27 0c-4,1 -24,15 -27,17l0 11 40 0 0 -9 -27 0z"
                                    />
                                    <path
                                    class="fil3"
                                    d="M7287 5930l0 -9 -28 0 28 -17 0 -11 -40 0 0 9 27 0c-6,6 -20,11 -27,18l0 10 40 0z"
                                    />
                                    <path
                                    class="fil3"
                                    d="M7254 5838c0,-7 -1,-13 6,-12 5,0 5,6 5,12l-11 0zm14 -16c-15,-15 -22,-1 -21,16 0,14 1,10 40,10l0 -10c-12,-2 -19,4 -14,-9l14 -5 0 -10c-10,2 -12,4 -19,8z"
                                    />
                                    <path
                                    class="fil3"
                                    d="M7255 5791l15 -5 0 10 -15 -5zm22 5c0,-13 -1,-11 5,-13 1,-1 3,-2 5,-2l0 -10c-6,0 -33,10 -40,13l0 13 40 13 0 -9 -10 -5z"
                                    />
                                    <polygon
                                    class="fil3"
                                    points="7254,5956 7254,5938 7247,5938 7247,5966 7287,5965 7287,5937 7280,5937 7280,5955 7270,5956 7270,5939 7263,5939 7263,5955 7258,5956 "
                                    />
                                    <polygon
                                    class="fil3"
                                    points="7254,5668 7254,5650 7247,5651 7247,5678 7287,5678 7287,5650 7280,5649 7280,5668 7270,5668 7270,5652 7263,5651 7263,5668 7258,5668 "
                                    />
                                    <path
                                    class="fil3"
                                    d="M7248 5684c-2,10 -2,18 3,26 3,5 10,11 19,10 14,-2 19,-16 18,-28 -1,-7 -2,-8 -7,-6 -1,1 -1,1 -1,1l0 8c0,3 0,5 -1,7 -5,11 -31,11 -24,-15l-7 -3z"
                                    />
                                    <polygon
                                    class="fil3"
                                    points="7255,5865 7255,5853 7249,5853 7247,5854 7247,5887 7255,5888 7255,5876 7287,5875 7287,5865 "
                                    />
                                </g>
                                </g>
                                <g id="_1585336148608">
                                <path
                                    class="fil13"
                                    d="M2534 4332l0 -9c3,0 6,0 9,0 5,1 6,1 7,0l-56 -43 -1 0 -55 42c-2,1 0,-1 -1,2 24,0 13,-1 16,8 1,2 0,1 1,2 3,3 60,1 72,1 5,0 7,2 8,-3z"
                                />
                                <g>
                                    <path
                                    class="fil13"
                                    d="M2530 4356l2 2c0,0 0,0 0,0 0,1 1,2 1,2 8,15 8,13 15,13l0 -26 -6 0 0 18c-1,-3 -10,-16 -11,-18l-7 0 0 26 6 0 0 -17z"
                                    />
                                    <path
                                    class="fil13"
                                    d="M2417 4373l6 0 0 -18 11 18 7 0 0 -26 -6 0 0 18c-3,-4 -7,-13 -11,-18l-7 0 0 26z"
                                    />
                                    <path
                                    class="fil13"
                                    d="M2476 4352c4,0 9,-1 8,3 0,4 -4,4 -8,4l0 -7zm10 9c10,-10 1,-14 -10,-14 -9,1 -6,1 -6,26l6 0c2,-8 -3,-12 6,-9l3 9 6 0c-1,-6 -2,-8 -5,-12z"
                                    />
                                    <path
                                    class="fil13"
                                    d="M2507 4352l3 10 -7 0 4 -10zm-4 14c9,0 7,0 9,3 0,1 1,3 1,4l6 0c0,-4 -6,-21 -8,-26l-8 1 -9 25 6 0 3 -7z"
                                    />
                                    <polygon
                                    class="fil13"
                                    points="2401,4352 2412,4352 2412,4347 2394,4347 2394,4373 2412,4373 2413,4368 2401,4368 2401,4362 2411,4362 2411,4358 2401,4358 2401,4355 "
                                    />
                                    <polygon
                                    class="fil13"
                                    points="2585,4352 2597,4352 2596,4347 2579,4347 2579,4373 2597,4373 2597,4368 2586,4368 2585,4362 2596,4362 2596,4358 2586,4358 2585,4355 "
                                    />
                                    <path
                                    class="fil13"
                                    d="M2575 4348c-6,-1 -12,-1 -16,2 -4,2 -7,6 -7,12 1,9 10,12 18,11 4,0 5,0 4,-4 -1,0 -1,0 -1,0l-5 -1c-2,0 -3,0 -5,0 -7,-3 -6,-20 10,-15l2 -5z"
                                    />
                                    <polygon
                                    class="fil13"
                                    points="2459,4352 2466,4352 2467,4349 2466,4347 2445,4348 2444,4352 2452,4352 2452,4373 2459,4373 "
                                    />
                                </g>
                                </g>
                                <g id="_1585336145952">
                                <path
                                    class="fil13"
                                    d="M5249 4336l1 -9c3,0 6,0 9,0 5,0 6,1 7,-1l-56 -42 -2 0 -54 41c-2,2 0,0 -2,3 25,0 14,-1 17,8 1,2 0,0 1,2 3,2 59,1 72,1 5,0 7,1 7,-3z"
                                />
                                <g>
                                    <path
                                    class="fil13"
                                    d="M5245 4359l2 2c0,0 1,1 1,1 0,0 0,1 1,2 7,14 8,13 14,13l0 -26 -6 0 0 17c0,-3 -9,-15 -11,-17l-6 0 0 26 5 0 0 -18z"
                                    />
                                    <path
                                    class="fil13"
                                    d="M5133 4377l5 0 1 -18 11 18 6 0 1 -26 -6 0 0 17c-4,-4 -7,-12 -12,-17l-6 0 0 26z"
                                    />
                                    <path
                                    class="fil13"
                                    d="M5192 4355c4,0 8,0 8,4 -1,3 -4,3 -8,3l0 -7zm10 10c10,-10 1,-15 -10,-14 -9,0 -6,1 -6,26l6 0c1,-8 -3,-12 6,-9l3 9 6 0c-1,-7 -3,-8 -5,-12z"
                                    />
                                    <path
                                    class="fil13"
                                    d="M5222 4356l3 10 -6 0 3 -10zm-3 14c8,0 7,-1 8,3 1,1 1,3 2,4l6 0c0,-4 -7,-21 -8,-26l-9 0 -8 26 6 0 3 -7z"
                                    />
                                    <polygon
                                    class="fil13"
                                    points="5116,4356 5128,4355 5128,4351 5110,4351 5110,4377 5128,4377 5128,4372 5117,4372 5116,4366 5127,4366 5127,4361 5117,4361 5116,4358 "
                                    />
                                    <polygon
                                    class="fil13"
                                    points="5301,4356 5312,4356 5312,4351 5295,4351 5295,4377 5313,4377 5313,4372 5301,4372 5301,4366 5311,4366 5312,4361 5301,4361 5301,4358 "
                                    />
                                    <path
                                    class="fil13"
                                    d="M5290 4352c-5,-2 -11,-2 -16,1 -3,2 -7,7 -6,12 1,10 10,13 18,12 4,0 4,-1 3,-5 0,0 0,0 0,0l-5 0c-2,0 -4,0 -5,-1 -7,-3 -7,-20 10,-15l1 -4z"
                                    />
                                    <polygon
                                    class="fil13"
                                    points="5175,4356 5182,4356 5182,4352 5182,4351 5160,4351 5160,4356 5168,4356 5168,4377 5174,4377 "
                                    />
                                </g>
                                </g>
                                <g id="_1585336140384">
                                <path
                                    class="fil13"
                                    d="M6964 4333l0 -9c3,0 6,0 9,0 5,0 6,1 7,-1l-56 -42 -1 0 -55 41c-2,2 0,-1 -2,2 25,0 14,0 17,9 1,2 0,0 1,2 3,2 60,1 72,1 5,0 7,1 8,-3z"
                                />
                                <g>
                                    <path
                                    class="fil13"
                                    d="M6959 4356l2 2c1,0 1,0 1,1 0,0 1,1 1,2 8,14 8,13 14,12l0 -25 -5 0 0 17c-1,-3 -10,-16 -11,-17l-7 0 0 26 6 -1 -1 -17z"
                                    />
                                    <path
                                    class="fil13"
                                    d="M6847 4374l6 0 0 -19 11 18 7 1 0 -26 -6 0 0 17c-4,-4 -7,-13 -11,-17l-7 0 0 26z"
                                    />
                                    <path
                                    class="fil13"
                                    d="M6906 4352c4,0 8,-1 8,4 0,3 -4,3 -8,3l0 -7zm10 9c10,-9 1,-14 -10,-13 -9,0 -6,0 -6,25l6 1c1,-8 -3,-13 6,-10l3 10 6 0c-1,-7 -2,-8 -5,-13z"
                                    />
                                    <path
                                    class="fil13"
                                    d="M6936 4353l3 9 -6 0 3 -9zm-3 14c8,0 7,-1 9,3 0,1 0,2 1,4l6 0c0,-4 -7,-22 -8,-26l-9 0 -8 26 6 -1 3 -6z"
                                    />
                                    <polygon
                                    class="fil13"
                                    points="6831,4352 6842,4352 6842,4348 6824,4348 6824,4374 6842,4374 6842,4369 6831,4369 6831,4363 6841,4363 6841,4358 6831,4358 6831,4355 "
                                    />
                                    <polygon
                                    class="fil13"
                                    points="7015,4352 7027,4352 7026,4348 7009,4348 7009,4374 7027,4374 7027,4369 7015,4369 7015,4363 7026,4363 7026,4358 7015,4358 7015,4355 "
                                    />
                                    <path
                                    class="fil13"
                                    d="M7005 4348c-6,-1 -12,-1 -17,2 -3,2 -7,7 -6,12 1,10 10,13 18,12 4,-1 5,-1 3,-5 0,0 0,0 0,0l-5 0c-2,0 -3,0 -5,-1 -7,-3 -7,-20 10,-15l2 -5z"
                                    />
                                    <polygon
                                    class="fil13"
                                    points="6889,4353 6896,4353 6896,4349 6896,4348 6874,4348 6874,4353 6882,4353 6882,4374 6888,4373 "
                                    />
                                </g>
                                </g>
                                <g id="_1585336139264">
                                <rect
                                    class="fil7"
                                    transform="matrix(1.73792 0.870502 -1.12405 2.24411 1949.51 4676.13)"
                                    width="148"
                                    height="190"
                                />
                                <g>
                                    <path
                                    class="fil3"
                                    d="M1993 4884l-43 -1 0 41c0,0 0,0 0,0l-44 1c0,7 0,14 0,21 0,3 1,17 0,19l-43 0c-2,5 0,53 0,62l-10 0 195 0 0 -184 -54 0 0 36c0,1 0,2 0,3l-1 2z"
                                    />
                                    <path
                                    class="fil3"
                                    d="M2048 5027l-195 0 10 0c0,-9 -2,-57 0,-62 -2,1 -1,1 -1,4 0,11 0,55 0,59 4,0 40,0 47,0l137 0c2,0 -2,0 1,0l1 -1z"
                                    />
                                    <path
                                    class="fil3"
                                    d="M1993 4884l1 -2c0,-1 0,-2 0,-3l0 -36 54 0c0,0 -1,-1 -1,0 0,0 0,-1 0,-1l-26 0c-6,0 -23,-1 -28,1l0 41z"
                                    />
                                    <path
                                    class="fil3"
                                    d="M1906 4965c1,-2 0,-16 0,-19 0,-7 0,-14 0,-21 -1,2 0,16 0,19 0,7 0,14 0,21z"
                                    />
                                    <path
                                    class="fil3"
                                    d="M1950 4924c0,0 0,0 0,0l0 -41c-1,2 0,-1 0,2 0,1 0,2 0,3l0 36z"
                                    />
                                </g>
                                </g>
                                <g id="_1585336136000">
                                <rect
                                    class="fil7"
                                    transform="matrix(-2.01957 1.01158 1.30621 2.6078 2040.14 6386.37)"
                                    width="148"
                                    height="190"
                                />
                                <g>
                                    <path
                                    class="fil3"
                                    d="M1989 6627l50 0 1 47c0,0 0,1 0,1l50 0c0,8 0,16 0,24 0,4 -1,20 1,23l49 1c2,5 1,61 1,71l11 0 -226 0 0 -214 63 0 0 42c0,1 0,2 0,3l0 2z"
                                    />
                                    <path
                                    class="fil3"
                                    d="M1926 6794l226 0 -11 0c0,-10 1,-66 -1,-71 3,1 2,0 2,4 0,12 0,64 0,68 -5,1 -47,0 -55,0l-159 0c-3,0 2,1 -1,0l-1 -1z"
                                    />
                                    <path
                                    class="fil3"
                                    d="M1989 6627l0 -2c0,-1 0,-2 0,-3l0 -42 -63 0c0,0 0,0 1,0 0,0 0,0 0,0l30 -1c7,0 27,-1 32,1l0 47z"
                                    />
                                    <path
                                    class="fil3"
                                    d="M2091 6722c-2,-3 -1,-19 -1,-23 0,-8 0,-16 0,-24 2,3 1,19 1,23 0,8 0,16 0,24z"
                                    />
                                    <path
                                    class="fil3"
                                    d="M2040 6675c0,0 0,-1 0,-1l-1 -47c1,2 1,-2 1,2 0,1 0,3 0,3l0 43z"
                                    />
                                </g>
                                </g>
                                <rect
                                class="fil6"
                                transform="matrix(4.78779 2.31973 -1.16627 2.40712 2611.08 4447.57)"
                                width="4.16535"
                                height="377.083"
                                />
                                <rect
                                class="fil6"
                                transform="matrix(-4.78779 2.31973 1.16627 2.40712 2178.51 6230.16)"
                                width="4.16535"
                                height="377.083"
                                />
                                <polygon
                                class="fil6"
                                points="2293,5542 2816,4269 2816,4270 3377,4270 3377,5633 2816,5633 2816,5633 "
                                />
                                <polygon
                                class="fil6"
                                points="2293,6115 2816,7372 2816,7371 3377,7371 3377,6025 2816,6025 2816,6025 "
                                />
                                <polygon
                                class="fil4"
                                points="2670,5387 2607,5360 2612,5348 2676,5374 "
                                />
                                <polygon
                                id="1"
                                class="fil4"
                                points="2681,5362 2617,5335 2622,5323 2675,5314 2633,5297 2638,5285 2702,5311 2696,5324 2644,5332 2686,5350 "
                                />
                                <polygon
                                id="2"
                                class="fil4"
                                points="2707,5297 2643,5271 2661,5227 2672,5232 2659,5263 2674,5269 2685,5242 2696,5247 2685,5273 2712,5285 "
                                />
                                <path
                                id="3"
                                class="fil4"
                                d="M2697 5233c-7,-3 -12,-6 -15,-10 -3,-3 -5,-6 -7,-9 -1,-4 -2,-8 -2,-11 0,-5 1,-10 3,-15 4,-9 10,-15 18,-19 8,-3 18,-2 28,2 10,4 17,10 21,18 3,8 3,17 -1,26 -4,10 -10,16 -18,19 -8,3 -17,3 -27,-1zm5 -14c7,3 13,4 18,2 5,-2 9,-5 11,-10 2,-5 2,-10 0,-15 -3,-5 -8,-9 -15,-12 -7,-3 -13,-3 -18,-2 -5,2 -9,5 -11,11 -2,5 -2,10 0,15 3,4 7,8 15,11z"
                                />
                                <path
                                id="4"
                                class="fil4"
                                d="M2757 5174l-63 -26 11 -27c3,-7 6,-12 8,-14 2,-3 5,-5 9,-5 4,-1 8,0 11,1 5,2 8,5 10,9 2,4 3,9 1,15 3,-2 6,-3 8,-4 3,-1 7,-2 14,-3l15 -3 -6 15 -18 4c-6,1 -10,2 -12,3 -2,0 -3,1 -4,2 -1,2 -2,4 -4,7l-1 2 27 11 -6 13zm-31 -28l4 -9c3,-7 4,-11 4,-12 0,-2 0,-4 -1,-5 -1,-1 -2,-3 -4,-3 -2,-1 -4,-1 -6,-1 -2,1 -4,2 -5,4 0,1 -2,4 -4,9l-4 10 16 7z"
                                />
                                <polygon
                                id="5"
                                class="fil4"
                                points="2784,5110 2720,5084 2728,5064 2776,5071 2738,5042 2746,5022 2809,5049 2804,5061 2754,5040 2799,5073 2794,5086 2739,5077 2789,5098 "
                                />
                                <path
                                id="6"
                                class="fil4"
                                d="M2838 4979l-6 14 -17 -1 -10 26 12 11 -6 13 -53 -51 6 -13 74 1zm-35 13l-27 -1 20 18 7 -17z"
                                />
                                <polygon
                                id="7"
                                class="fil4"
                                points="2844,4964 2791,4942 2783,4961 2772,4956 2793,4906 2804,4910 2796,4929 2849,4951 "
                                />
                                <polygon
                                id="8"
                                class="fil4"
                                points="2860,4924 2796,4898 2802,4885 2865,4912 "
                                />
                                <path
                                id="9"
                                class="fil4"
                                d="M2838 4889c-7,-3 -12,-6 -15,-10 -3,-3 -5,-6 -7,-9 -1,-4 -2,-7 -2,-11 0,-5 1,-9 3,-15 4,-9 10,-15 18,-18 8,-4 18,-3 28,1 10,4 17,11 20,19 4,8 4,16 0,26 -4,9 -10,15 -18,18 -8,4 -17,3 -27,-1zm5 -14c7,3 13,4 18,2 5,-1 9,-5 11,-10 2,-5 2,-10 0,-15 -3,-5 -8,-9 -15,-12 -7,-3 -13,-3 -18,-2 -5,2 -9,6 -11,11 -2,5 -2,10 0,15 3,5 7,8 15,11z"
                                />
                                <polygon
                                id="10"
                                class="fil4"
                                points="2898,4830 2835,4804 2840,4791 2893,4783 2851,4765 2856,4753 2919,4780 2914,4793 2862,4801 2903,4818 "
                                />
                                <path
                                id="11"
                                class="fil4"
                                d="M2913 4736l4 -13c4,1 8,1 11,-1 3,-1 5,-4 7,-8 1,-4 2,-7 1,-10 -1,-3 -3,-5 -5,-6 -1,0 -3,-1 -4,0 -2,0 -3,1 -5,3 -1,2 -3,5 -7,9 -5,7 -9,11 -12,12 -5,3 -10,3 -15,1 -4,-2 -6,-4 -8,-7 -2,-3 -3,-6 -4,-10 0,-4 1,-9 3,-14 4,-8 8,-13 13,-16 5,-2 11,-2 17,0l-5 13c-3,-1 -6,-1 -8,1 -3,1 -4,3 -6,7 -2,4 -2,7 -1,10 0,1 1,3 3,3 1,1 3,1 4,0 2,-1 6,-4 10,-10 4,-6 7,-10 10,-12 3,-2 6,-4 9,-4 4,-1 7,0 11,1 4,2 7,4 9,8 3,3 4,7 4,11 0,4 -1,9 -4,15 -3,8 -7,13 -13,16 -5,3 -12,3 -19,1z"
                                />
                                <polygon
                                id="12"
                                class="fil4"
                                points="2965,4668 2912,4646 2904,4665 2894,4660 2915,4610 2925,4614 2918,4633 2970,4655 "
                                />
                                <path
                                id="13"
                                class="fil4"
                                d="M3002 4577l-5 14 -17 0 -11 25 13 11 -6 14 -53 -51 5 -14 74 1zm-34 13l-28 -1 20 19 8 -18z"
                                />
                                <polygon
                                id="14"
                                class="fil4"
                                points="3005,4570 2942,4544 2947,4531 3000,4523 2958,4505 2962,4493 3026,4520 3021,4533 2969,4541 3010,4558 "
                                />
                                <path
                                id="15"
                                class="fil4"
                                d="M2968 4480l10 -24c2,-5 4,-9 6,-11 2,-4 6,-6 10,-7 3,-2 8,-3 12,-2 5,0 10,1 16,4 5,2 10,5 13,7 4,4 7,8 8,12 2,3 2,7 2,11 -1,3 -2,7 -4,12l-10 24 -63 -26zm16 -9l42 18 4 -10c1,-3 2,-6 2,-8 1,-2 1,-4 0,-6 -1,-2 -2,-4 -5,-6 -2,-2 -6,-4 -11,-6 -5,-2 -9,-3 -12,-3 -3,-1 -5,0 -7,1 -2,1 -4,2 -6,4 -1,2 -3,5 -5,11l-2 5z"
                                />
                                <g id="_1585336134688">
                                <path
                                    class="fil14"
                                    d="M2935 6280l43 0 0 44 45 0 0 -44 43 0 1 0 0 -44 -39 0c-2,0 -4,1 -5,0l0 -44 -44 0 -1 44 -43 0 -1 0 1 44z"
                                />
                                <path
                                    class="fil4"
                                    d="M2926 6371l2 0c1,0 1,0 1,0 1,1 1,2 1,3l1 14c0,0 0,0 0,0 0,1 0,2 0,2 -1,1 -1,1 -3,1 -1,0 -2,0 -2,-1 -1,-1 -1,-2 -2,-5 -1,-5 -3,-8 -5,-8 -2,0 -3,2 -3,6l0 46c0,3 1,5 3,5 3,0 4,-3 4,-8 0,-1 1,-2 1,-3 1,-1 2,-1 4,-1 1,0 2,0 2,1 1,0 1,1 1,2 0,4 -1,7 -4,10 -3,3 -6,4 -10,4 -3,0 -7,-1 -10,-3 -3,-3 -5,-6 -7,-12 -2,-5 -3,-12 -3,-20 0,-8 1,-14 2,-19 2,-4 4,-8 7,-10 3,-3 6,-4 10,-4 2,0 4,0 5,1 1,1 1,1 2,1 0,0 1,0 1,-1 1,-1 1,-1 2,-1z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M2954 6433l3 0c1,0 2,0 3,-1 1,-1 2,-3 3,-7 0,-1 0,-2 1,-2 0,0 1,-1 3,-1 1,0 2,1 2,1 1,0 1,0 1,1 0,0 0,1 0,2l-2 10c0,1 -1,1 -1,2 0,0 -1,0 -2,0l-30 0c-1,0 -2,-1 -2,-2 0,-1 0,-2 1,-2 0,0 0,-1 1,-1 1,0 2,-2 2,-4l0 -49c0,-1 0,-2 -1,-2 -1,0 -2,-1 -2,-1 0,-1 -1,-1 -1,-2 0,-2 1,-2 1,-3 0,0 0,0 1,0l21 0c1,0 2,0 2,0 0,1 0,2 0,3 0,1 0,2 0,2 0,0 -1,1 -1,1 -2,0 -3,1 -3,3l0 52z"
                                />
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M2972 6375l0 -2c0,-1 0,-1 1,-1l22 0c1,0 2,0 2,0 0,0 0,1 0,2 0,1 0,2 0,3 0,0 -1,0 -1,0 -2,1 -3,2 -3,4l0 49c0,1 1,2 2,2 1,1 1,1 2,1 0,1 0,1 0,2l0 1c0,1 0,2 0,2 -1,0 -1,0 -2,0l-22 0c-1,0 -1,0 -1,-1 0,-2 0,-3 0,-3 0,-1 0,-1 1,-1 2,-1 3,-2 3,-3l0 -48c0,-2 0,-2 -1,-3 0,-1 -1,-1 -2,-2 0,0 -1,0 -1,0 0,-1 0,-1 0,-2z"
                                />
                                <path
                                    id="3"
                                    class="fil4"
                                    d="M3011 6401l0 28c0,2 0,3 2,3 1,1 2,1 2,2 0,2 0,4 0,4 -1,0 -1,0 -2,0l-12 0c-1,0 -1,0 -1,-1 0,0 0,-1 0,-3 0,0 0,-1 1,-1 2,-1 2,-2 2,-2l0 -49c0,-1 0,-2 0,-2 0,-1 -1,-2 -2,-2 0,0 -1,-1 -1,-1 0,0 -1,-1 -1,-2 0,-2 1,-3 2,-3l13 0 15 32 0 -24c0,-1 -1,-2 -2,-2 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-2 0,-1 0,-2 0,-2 0,0 1,0 1,0l13 0c1,0 1,1 1,3 0,1 0,1 0,2 0,0 -1,0 -1,0 -1,1 -2,1 -2,1 -1,1 -1,1 -1,2l0 58 -7 0 -18 -37z"
                                />
                                <path
                                    id="4"
                                    class="fil4"
                                    d="M3042 6375l0 -2c0,-1 1,-1 2,-1l22 0c1,0 1,0 1,0 1,0 1,1 1,2 0,1 0,2 -1,3 0,0 0,0 -1,0 -2,1 -3,2 -3,4l0 49c0,1 1,2 2,2 1,1 2,1 2,1 0,1 0,1 0,2l0 1c0,1 0,2 0,2 0,0 -1,0 -1,0l-23 0c-1,0 -1,0 -1,-1 0,-2 0,-3 0,-3 0,-1 1,-1 2,-1 2,-1 2,-2 2,-3l0 -48c0,-2 0,-2 0,-3 0,-1 -1,-1 -2,-2 -1,0 -1,0 -2,0 0,-1 0,-1 0,-2z"
                                />
                                <path
                                    id="5"
                                    class="fil4"
                                    d="M3100 6371l2 0c1,0 1,0 2,0 0,1 0,2 0,3l1 14c0,0 0,0 0,0 0,1 0,2 0,2 -1,1 -1,1 -2,1 -2,0 -3,0 -3,-1 -1,-1 -1,-2 -2,-5 -1,-5 -3,-8 -5,-8 -2,0 -3,2 -3,6l0 46c0,3 1,5 3,5 3,0 4,-3 4,-8 1,-1 1,-2 1,-3 1,-1 2,-1 4,-1 1,0 2,0 2,1 1,0 1,1 1,2 0,4 -1,7 -4,10 -2,3 -6,4 -10,4 -3,0 -7,-1 -10,-3 -2,-3 -5,-6 -7,-12 -2,-5 -3,-12 -3,-20 0,-8 1,-14 3,-19 1,-4 4,-8 6,-10 3,-3 6,-4 10,-4 2,0 4,0 6,1 0,1 1,1 1,1 0,0 1,0 1,-1 1,-1 2,-1 2,-1z"
                                />
                                </g>
                                <rect
                                class="fil3"
                                transform="matrix(-8.60562E-014 -3.57527 -1.63056 4.77314E-014 3262.19 6489.79)"
                                width="4.16535"
                                height="377.083"
                                />
                                <rect
                                class="fil3"
                                transform="matrix(-7.09499E-014 -3.57527 -1.34433 4.77314E-014 3269.61 7006.07)"
                                width="4.16535"
                                height="377.083"
                                />
                                <path
                                class="fil4"
                                d="M2878 6555l0 18c0,1 0,2 0,2 0,0 0,0 1,1 0,0 1,1 1,2 0,1 0,2 -1,2 0,1 0,1 -1,1l-15 0c-1,0 -1,-1 -1,-2 0,-1 0,-2 0,-2 0,-1 0,-1 0,-1 2,-1 2,-2 2,-3l0 -42c0,-2 0,-3 -1,-3 -1,0 -1,-1 -1,-1 -1,0 -1,-1 -1,-2 0,-1 1,-2 2,-2l20 0c4,0 7,1 10,4 4,3 5,7 5,12 0,7 -4,12 -11,14 7,2 10,6 10,13l0 8c0,1 0,2 1,2 1,0 1,1 1,2 0,1 0,2 0,3 0,0 -1,0 -2,0l-9 0c-1,0 -2,-1 -3,-2 -1,-1 -1,-3 -1,-5l0 -14c0,-3 -2,-5 -5,-5l-1 0zm0 -28l0 24 2 0c3,0 4,-2 4,-7l0 -12c0,-2 -1,-3 -1,-4 -1,-1 -2,-1 -4,-1l-1 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M2918 6527l0 21 2 0c1,0 1,0 2,-1 0,0 0,-1 0,-2 1,-1 1,-2 1,-3 0,0 1,0 1,0 2,0 3,0 3,0 0,0 1,1 1,2l0 12c0,1 -1,1 -1,1 0,1 -1,1 -2,1 -1,0 -1,0 -2,-1 0,0 0,-1 0,-2 -1,-2 -1,-2 -1,-3 0,0 -1,0 -1,0l-3 0 0 25 2 0c1,0 2,-1 2,-1 1,-1 1,-3 2,-6 1,-1 1,-2 2,-3 0,0 1,0 2,0 1,0 2,0 2,1 0,1 0,1 0,2l-1 8c-1,1 -1,2 -1,2 0,1 -1,1 -2,1l-24 0c0,0 -1,0 -1,0 0,-1 0,-2 0,-3 0,-1 0,-1 1,-2 2,0 2,-1 2,-2l0 -45c0,0 0,-1 -1,-1 -1,-1 -2,-1 -2,-1 0,-1 0,-1 0,-2 0,-1 0,-2 0,-2 0,0 1,0 2,0l23 0c0,0 1,0 1,0 0,0 0,1 1,1l1 10c1,0 1,0 1,1 0,0 -1,1 -2,1 -1,0 -2,-1 -3,-1 0,0 -1,-1 -1,-2 -1,-2 -1,-4 -2,-5 -1,0 -1,-1 -2,-1l-2 0z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M2949 6524c0,0 0,0 1,-1 0,-1 1,-1 2,-1 0,0 1,0 2,0 0,0 0,1 0,1l2 13c0,0 0,1 0,1 0,0 0,1 0,1 0,0 -1,0 -2,0 -1,0 -2,0 -2,0 -1,-1 -1,-2 -2,-4 -3,-5 -4,-8 -6,-8 -1,0 -2,1 -2,3 0,2 2,6 6,12 4,7 6,12 8,16 1,3 2,6 2,10 0,5 -2,8 -4,11 -2,2 -4,4 -7,4 -2,0 -4,-1 -5,-2 -1,0 -1,0 -2,0 0,0 0,0 0,0 -1,1 -2,2 -3,2 -1,0 -1,-1 -1,-1 -1,0 -1,0 -1,-1l-2 -12c0,-2 0,-2 0,-3 0,0 1,-1 2,-1 2,0 3,1 3,1 0,1 1,2 1,3 2,6 5,9 7,9 1,0 1,0 2,-1 0,-1 0,-1 0,-2 0,-2 0,-3 -1,-5 -1,-3 -3,-5 -4,-7 -4,-7 -7,-11 -8,-15 -2,-4 -3,-7 -3,-11 0,-4 1,-8 3,-10 2,-3 4,-4 7,-4 2,0 4,1 7,2z"
                                />
                                <path
                                id="3"
                                class="fil4"
                                d="M2969 6527l-1 0c-1,0 -1,0 -2,1 0,1 0,2 -1,6 0,1 0,2 -1,2 0,0 -1,1 -2,1 -1,0 -1,0 -2,-1 0,0 0,0 0,-1 0,-1 0,-1 0,-2l0 -8c0,-1 1,-2 1,-2 0,0 1,0 2,0l26 0c1,0 2,0 2,0 0,0 0,1 0,2l1 8c0,0 0,1 0,1 0,1 0,2 0,2 0,0 -1,1 -2,1 -1,0 -2,-1 -2,-1 -1,0 -1,-1 -1,-2 -1,-2 -1,-4 -1,-5 -1,-2 -2,-2 -2,-2l-1 0 0 46c0,1 0,2 1,3 1,0 1,0 1,1 1,0 1,1 1,2 0,1 0,1 -1,2 0,0 0,0 -1,0l-16 0c-1,0 -1,0 -1,0 0,-1 -1,-1 -1,-3 0,-1 1,-2 2,-2 0,0 1,-1 1,-1 0,0 0,-1 0,-1l0 -47z"
                                />
                                <path
                                id="4"
                                class="fil4"
                                d="M3011 6555l0 18c0,1 0,2 0,2 0,0 0,0 1,1 1,0 1,1 1,2 0,1 0,2 0,2 -1,1 -1,1 -2,1l-15 0c-1,0 -1,-1 -1,-2 0,-1 0,-2 0,-2 0,-1 0,-1 1,-1 1,-1 1,-2 1,-3l0 -42c0,-2 0,-3 -1,-3 -1,0 -1,-1 -1,-1 0,0 -1,-1 -1,-2 0,-1 1,-2 2,-2l20 0c4,0 7,1 11,4 3,3 4,7 4,12 0,7 -3,12 -11,14 7,2 10,6 10,13l0 8c0,1 1,2 1,2 1,0 1,1 1,2 0,1 0,2 0,3 0,0 -1,0 -2,0l-9 0c-1,0 -2,-1 -3,-2 -1,-1 -1,-3 -1,-5l0 -14c0,-3 -2,-5 -4,-5l-2 0zm0 -28l0 24 2 0c3,0 4,-2 4,-7l0 -12c0,-2 0,-3 -1,-4 -1,-1 -2,-1 -4,-1l-1 0z"
                                />
                                <path
                                id="5"
                                class="fil4"
                                d="M3053 6522c4,0 7,1 9,3 3,3 5,6 7,10 1,5 2,10 2,17 0,8 -1,15 -5,21 -3,6 -7,9 -13,9 -6,0 -10,-3 -13,-9 -3,-5 -5,-12 -5,-21 0,-9 2,-16 5,-22 3,-5 8,-8 13,-8zm3 8c0,-3 -1,-4 -3,-4 -1,0 -1,0 -2,1 0,1 -1,2 -1,3l0 43c0,2 1,3 1,4 1,0 1,1 2,1 1,0 2,-1 2,-2 1,0 1,-1 1,-2l0 -44z"
                                />
                                <path
                                id="6"
                                class="fil4"
                                d="M3093 6522c4,0 7,1 9,3 3,3 5,6 7,10 1,5 2,10 2,17 0,8 -1,15 -5,21 -3,6 -7,9 -13,9 -6,0 -10,-3 -13,-9 -3,-5 -5,-12 -5,-21 0,-9 2,-16 5,-22 3,-5 8,-8 13,-8zm3 8c0,-3 -1,-4 -3,-4 -1,0 -1,0 -2,1 0,1 -1,2 -1,3l0 43c0,2 1,3 1,4 1,0 1,1 2,1 1,0 2,-1 2,-2 1,0 1,-1 1,-2l0 -44z"
                                />
                                <path
                                id="7"
                                class="fil4"
                                d="M3141 6523l13 0c1,0 1,0 1,0 1,0 1,1 1,2 0,1 0,2 0,2 -1,0 -1,1 -2,1 0,0 -1,1 -1,1 0,0 0,1 0,2l0 42c0,1 0,2 0,2 0,0 1,0 1,1 1,0 2,1 2,1 0,2 -1,3 -1,4 0,0 0,0 -1,0l-16 0c-1,0 -1,-1 -1,-2 0,-1 0,-2 0,-2 0,-1 1,-1 1,-1 1,-1 2,-1 2,-2l0 -31 -7 25 -4 0 -6 -24 0 30c0,1 0,1 1,2 1,0 2,1 2,3 0,1 -1,2 -2,2l-8 0c-1,0 -1,-1 -1,-2 0,-1 0,-2 1,-3 1,0 1,0 1,-1 0,0 0,-1 0,-1l0 -42c0,-1 0,-2 0,-3 0,0 -1,-1 -1,-1 -1,0 -1,-1 -1,-1l0 -2c0,-1 0,-2 0,-2 0,0 0,0 1,0l13 0 6 22 6 -22z"
                                />
                                <path
                                id="8"
                                class="fil4"
                                d="M3174 6524c0,0 1,0 2,-1 0,-1 1,-1 1,-1 0,0 1,0 2,0 0,0 1,1 1,1l2 13c0,0 0,1 0,1 0,0 0,1 -1,1 0,0 0,0 -1,0 -2,0 -3,0 -3,0 0,-1 -1,-2 -2,-4 -2,-5 -4,-8 -6,-8 -1,0 -1,1 -1,3 0,2 1,6 5,12 4,7 7,12 8,16 1,3 2,6 2,10 0,5 -1,8 -3,11 -2,2 -5,4 -8,4 -1,0 -3,-1 -5,-2 0,0 -1,0 -1,0 0,0 -1,0 -1,0 0,1 -1,2 -3,2 0,0 -1,-1 -1,-1 0,0 0,0 0,-1l-2 -12c0,-2 0,-2 0,-3 0,0 0,-1 1,-1 2,0 3,1 3,1 1,1 1,2 2,3 2,6 4,9 6,9 1,0 2,0 2,-1 1,-1 1,-1 1,-2 0,-2 -1,-3 -2,-5 -1,-3 -2,-5 -4,-7 -4,-7 -6,-11 -8,-15 -1,-4 -2,-7 -2,-11 0,-4 1,-8 3,-10 1,-3 4,-4 6,-4 2,0 5,1 7,2z"
                                />
                                <path
                                class="fil4"
                                d="M2974 6901l13 0c1,0 1,0 1,1 1,0 1,0 1,1 0,1 0,1 0,2 -1,0 -1,0 -2,1 0,0 -1,0 -1,0 0,1 0,1 0,2l0 34c0,0 0,1 0,1 0,0 0,0 1,1 1,0 2,1 2,1 0,2 -1,2 -1,3 0,0 0,0 -1,0l-16 0c-1,0 -1,-1 -1,-2 0,0 0,-1 0,-1 0,-1 0,-1 1,-1 1,-1 1,-1 1,-2l0 -24 -6 19 -4 0 -7 -19 0 24c0,1 1,1 2,2 1,0 1,1 1,2 0,1 0,2 -1,2l-8 0c-1,0 -2,-1 -2,-2 0,-1 1,-1 1,-2 1,0 1,0 1,-1 1,0 1,0 1,-1l0 -33c0,-1 0,-2 -1,-2 0,-1 0,-1 -1,-1 -1,-1 -1,-1 -1,-1l0 -2c0,-1 0,-1 0,-1 0,-1 1,-1 1,-1l14 0 6 18 6 -18z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M3008 6938l-9 0 -1 3c0,0 0,0 0,0 0,0 0,1 0,1 0,1 1,2 2,2 0,0 1,1 1,1 0,0 0,1 0,1 0,1 0,1 0,2 0,0 0,0 -1,0l-10 0c0,0 0,-1 0,-1 0,-1 0,-2 1,-3 1,-1 1,-1 1,-2l7 -34c0,0 0,-1 0,-1 0,-1 0,-1 -1,-2 -1,0 -1,-1 -1,-1 0,-1 0,-2 0,-2 0,-1 1,-1 1,-1l14 0c1,0 2,1 2,1 1,1 1,2 1,4 0,1 1,2 1,3l6 32c0,1 1,2 2,3 0,0 0,0 0,1 1,0 1,0 1,1 0,1 0,1 -1,2 0,0 0,0 -1,0l-16 0c-1,0 -1,0 -1,-1 0,-1 0,-2 0,-2 1,0 1,0 1,-1 1,0 2,-1 2,-1 0,-1 0,-3 -1,-5zm-4 -26l-5 23 9 0 -4 -23z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M3043 6945l2 0c1,0 2,-1 3,-1 0,-1 1,-3 2,-5 0,-1 0,-2 1,-2 0,0 1,0 2,0 1,0 2,0 2,0 0,0 0,1 0,1 0,0 0,1 0,1l-1 7c0,1 0,1 -1,2 0,0 0,0 -1,0l-24 0c-1,0 -2,-1 -2,-2 0,0 0,-1 0,-1 1,0 1,0 1,-1 2,0 2,-1 2,-3l0 -34c0,-1 0,-1 -1,-1 -1,-1 -1,-1 -1,-1 -1,-1 -1,-1 -1,-2 0,-1 0,-1 1,-1 0,-1 0,-1 1,-1l17 0c0,0 1,0 1,1 0,0 0,1 0,2 0,0 0,1 0,1 0,0 0,0 -1,1 -1,0 -2,0 -2,1l0 38z"
                                />
                                <path
                                id="3"
                                class="fil4"
                                d="M3074 6905l0 16 2 0c1,0 2,0 2,0 0,0 1,-1 1,-1 0,-2 0,-3 0,-3 1,0 1,0 1,0 2,0 3,0 4,0 0,0 0,0 0,1l0 10c0,0 0,1 0,1 -1,0 -1,0 -3,0 -1,0 -1,0 -1,0 -1,0 -1,-1 -1,-2 0,-1 -1,-2 -1,-2 0,0 -1,0 -1,0l-3 0 0 20 2 0c1,0 2,-1 2,-1 1,-1 2,-2 3,-5 0,-1 0,-2 1,-2 0,0 1,0 2,0 2,0 2,0 2,1 0,0 0,0 0,1l-1 6c0,2 -1,2 -1,3 0,0 0,0 -1,0l-25 0c0,0 -1,0 -1,0 0,-1 0,-1 0,-2 0,-1 0,-2 1,-2 1,0 2,-1 2,-2l0 -36c0,0 0,0 -2,-1 0,0 -1,0 -1,0 0,-1 0,-1 0,-2 0,-1 0,-1 0,-1 0,-1 1,-1 1,-1l24 0c1,0 1,0 1,1 1,0 1,0 1,1l2 7c0,0 0,1 0,1 0,0 -1,1 -2,1 -1,0 -2,0 -2,-1 -1,0 -1,-1 -2,-2 -1,-1 -1,-2 -2,-3 0,-1 -1,-1 -2,-1l-2 0z"
                                />
                                <path
                                class="fil4"
                                d="M2959 7276l0 18c0,1 0,1 2,2 0,0 1,0 1,0 0,0 0,1 0,1 0,2 0,2 0,2 0,1 -1,1 -2,1l-16 0c-1,0 -2,-1 -2,-1 0,0 -1,-1 -1,-2 0,0 0,-1 1,-1 0,0 0,0 1,0 1,-1 1,-1 1,-1 1,0 1,-1 1,-1l0 -35c0,-1 0,-1 -1,-1 0,0 0,-1 -1,-1 -1,0 -1,-1 -1,-1 0,-1 0,-1 0,-2 0,-1 1,-1 2,-1l23 0c0,0 1,0 1,0 0,0 0,1 1,2 0,0 0,0 0,0l1 6c0,1 1,1 1,2 0,0 -1,0 -2,0 -2,0 -3,0 -3,0 -1,-1 -1,-2 -2,-4 -1,-1 -1,-2 -2,-2 0,0 -1,0 -2,0 0,0 -1,0 -1,0l0 16 1 0c1,0 2,0 2,0 1,-1 1,-1 1,-2 1,-1 1,-2 1,-2 0,0 1,-1 2,-1 1,0 2,1 2,1 0,0 0,0 0,1l0 10c0,0 0,1 0,1 0,0 -1,0 -2,0 -1,0 -2,0 -2,0 0,-1 -1,-2 -1,-3 0,-1 -1,-2 -3,-2l-1 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M2989 7257l0 16 3 0c1,0 1,0 2,0 0,-1 0,-1 0,-2 1,-1 1,-2 1,-2 0,-1 0,-1 1,-1 2,0 3,0 3,1 0,0 0,0 0,1l0 10c0,0 0,1 0,1 0,0 -1,0 -2,0 -1,0 -2,0 -2,0 0,-1 0,-1 -1,-2 0,-1 0,-2 0,-2 -1,0 -1,-1 -2,-1l-3 0 0 20 2 0c2,0 2,0 3,0 0,-1 1,-3 2,-5 0,-1 1,-2 1,-2 1,0 2,-1 3,-1 1,0 2,1 2,2 0,0 0,0 0,1l-2 6c0,1 0,2 0,2 0,0 -1,1 -2,1l-24 0c-1,0 -1,-1 -1,-1 -1,0 -1,-1 -1,-2 0,0 1,-1 2,-1 1,-1 2,-1 2,-2l0 -36c0,0 -1,-1 -2,-1 -1,0 -1,-1 -1,-1 0,0 0,-1 0,-1 0,-1 0,-2 0,-2 0,0 0,0 1,0l24 0c0,0 1,0 1,0 0,0 0,1 0,1l2 8c0,0 0,0 0,1 0,0 0,0 -1,0 -2,0 -2,0 -3,0 0,0 -1,-1 -1,-2 -1,-2 -2,-3 -2,-3 -1,-1 -1,-1 -2,-1l-3 0z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M3031 7253l13 0c1,0 2,0 2,0 0,1 0,1 0,2 0,1 0,1 0,1 0,1 -1,1 -1,1 -1,1 -1,1 -2,1 0,0 0,1 0,1l0 35c0,0 0,0 0,1 0,0 1,0 2,0 0,1 1,1 1,2 0,1 0,2 0,2 0,1 -1,1 -2,1l-16 0c-1,0 -1,-1 -1,-2 0,-1 0,-1 0,-2 0,0 1,0 1,-1 1,0 2,0 2,-1l0 -24 -7 19 -4 0 -6 -19 0 24c0,1 0,1 1,2 1,0 2,1 2,2 0,1 -1,2 -2,2l-8 0c-1,0 -1,-1 -1,-2 0,-1 0,-2 1,-2 0,0 1,-1 1,-1 0,0 0,-1 0,-1l0 -33c0,-1 0,-2 0,-3 0,0 -1,0 -2,-1 0,0 -1,0 -1,-1l0 -1c0,-1 0,-1 1,-2 0,0 0,0 1,0l13 0 6 18 6 -18z"
                                />
                                <path
                                id="3"
                                class="fil4"
                                d="M3065 7290l-9 0 0 2c0,0 0,0 0,1 -1,0 -1,1 -1,1 0,1 1,1 2,2 1,0 1,0 1,1 0,0 0,0 0,1 0,1 0,1 0,1 0,1 0,1 -1,1l-9 0c-1,0 -1,-1 -1,-2 0,-1 0,-2 1,-2 1,-1 2,-2 2,-2l7 -34c0,-1 0,-1 0,-2 0,0 -1,-1 -2,-1 0,0 -1,-1 -1,-2 0,-1 0,-1 1,-2 0,0 0,0 1,0l14 0c1,0 1,0 2,1 0,1 0,2 1,4 0,1 0,2 0,3l6 31c0,2 1,3 2,4 1,0 1,0 1,0 0,0 0,1 0,1 0,1 0,2 0,2 0,0 -1,1 -1,1l-17 0c0,0 0,-1 0,-1 0,-1 0,-2 0,-2 0,0 0,-1 1,-1 1,0 1,-1 1,-2 0,0 0,-2 -1,-4zm-4 -26l-4 22 8 0 -4 -22z"
                                />
                                <path
                                id="4"
                                class="fil4"
                                d="M3101 7296l2 0c1,0 2,0 2,-1 1,0 1,-2 2,-4 0,-1 1,-2 1,-2 1,0 1,0 2,0 1,0 2,0 2,0 1,0 1,0 1,1 0,0 0,0 0,1l-2 7c0,1 0,1 0,1 0,0 -1,1 -2,1l-24 0c-1,0 -1,-1 -1,-2 0,-1 0,-1 0,-1 0,-1 0,-1 1,-1 1,0 2,-1 2,-3l0 -34c0,-1 -1,-1 -2,-2 0,0 -1,0 -1,-1 0,0 0,0 0,-1 0,-1 0,-1 0,-2 0,0 1,0 1,0l17 0c1,0 1,0 1,0 1,1 1,1 1,2 0,1 0,1 0,2 -1,0 -1,0 -2,0 -1,1 -1,1 -1,2l0 37z"
                                />
                                <path
                                id="5"
                                class="fil4"
                                d="M3131 7257l0 16 3 0c1,0 1,0 1,0 1,-1 1,-1 1,-2 0,-1 1,-2 1,-2 0,-1 0,-1 1,-1 2,0 3,0 3,1 0,0 0,0 0,1l0 10c0,0 0,1 0,1 0,0 -1,0 -2,0 -1,0 -2,0 -2,0 0,-1 -1,-1 -1,-2 0,-1 0,-2 -1,-2 0,0 0,-1 -1,-1l-3 0 0 20 2 0c1,0 2,0 3,0 0,-1 1,-3 2,-5 0,-1 1,-2 1,-2 1,0 1,-1 3,-1 1,0 2,1 2,2 0,0 0,0 0,1l-2 6c0,1 0,2 0,2 0,0 -1,1 -2,1l-24 0c-1,0 -1,-1 -2,-1 0,0 0,-1 0,-2 0,0 1,-1 2,-1 1,-1 2,-1 2,-2l0 -36c0,0 -1,-1 -2,-1 -1,0 -1,-1 -1,-1 -1,0 -1,-1 -1,-1 0,-1 0,-2 1,-2 0,0 0,0 1,0l23 0c1,0 1,0 2,0 0,0 0,1 0,1l2 8c0,0 0,0 0,1 0,0 0,0 -1,0 -2,0 -3,0 -3,0 -1,0 -1,-1 -1,-2 -1,-2 -2,-3 -2,-3 -1,-1 -2,-1 -2,-1l-3 0z"
                                />
                                <g id="_1585336129952">
                                <path
                                    class="fil14"
                                    d="M2993 6737c0,-6 4,-12 10,-12l14 0c4,0 6,2 8,5 2,2 3,5 3,10 0,8 0,17 0,25l-7 0 0 38 -22 0 0 -38 -6 0 0 -28zm15 -36c3,-1 7,0 9,1 5,4 7,11 3,16 -8,12 -26,1 -19,-13 2,-2 4,-3 7,-4zm-76 56c1,11 3,22 8,31 3,4 5,8 8,12 5,6 7,8 12,12 1,1 2,2 3,3 7,5 11,6 19,10 20,9 46,6 64,-3 6,-3 14,-8 18,-12 1,-2 3,-4 5,-5 2,-2 3,-4 4,-6 2,-1 3,-4 4,-6 8,-12 14,-31 12,-46 -2,-26 -13,-42 -25,-54 -3,-2 -9,-6 -12,-8 -22,-15 -54,-16 -78,-3 -9,4 -17,11 -22,17 -3,3 -6,6 -8,11 -8,12 -14,31 -12,47z"
                                />
                                <path
                                    class="fil15"
                                    d="M2993 6765l6 0 0 38 22 0 0 -38 7 0c0,-8 0,-17 0,-25 0,-5 -1,-8 -3,-10 -2,-3 -4,-5 -8,-5l-14 0c-6,0 -10,6 -10,12l0 28z"
                                />
                                <path
                                    class="fil15"
                                    d="M3008 6701c-3,1 -5,2 -7,4 -7,14 11,25 19,13 4,-5 2,-12 -3,-16 -2,-1 -6,-2 -9,-1z"
                                />
                                </g>
                                <g id="_1585336131072">
                                <path
                                    class="fil14"
                                    d="M3011 7156c1,-4 3,-9 4,-13 2,-5 3,-9 4,-14 3,-7 6,-20 15,-20 10,0 12,11 15,21l9 26 -16 0 0 32 -16 0 0 -32 -15 0zm21 -72c5,-1 11,3 13,9 2,5 -1,12 -8,14 -12,3 -23,-16 -5,-23zm0 -28c-24,0 -43,12 -55,24 -1,1 -1,1 -2,2l-5 6c0,1 -1,2 -2,3 -2,3 -5,8 -7,12 -4,11 -7,20 -7,33 0,32 21,61 46,72 23,10 46,11 69,0 50,-24 60,-90 22,-128 -16,-16 -36,-24 -59,-24z"
                                />
                                <path
                                    class="fil16"
                                    d="M3011 7156l15 0 0 32 16 0 0 -32 16 0 -9 -26c-3,-10 -5,-21 -15,-21 -9,0 -12,13 -15,20 -1,5 -2,9 -4,14 -1,4 -3,9 -4,13z"
                                />
                                <path
                                    class="fil16"
                                    d="M3032 7084c-18,7 -7,26 5,23 7,-2 10,-9 8,-14 -2,-6 -8,-10 -13,-9z"
                                />
                                </g>
                                <rect class="b_block block_svg_2" id="b2" data-set="false" x="3372" y="4862" width="142" height="182" />
                                <g id="_1585336129408">
                                <rect class="b_block block_svg_2" id="b3" data-set="false" x="3372" y="4596" width="142" height="182" />
                                <path
                                    class="fil4"
                                    d="M3405 4663l19 0c4,0 6,0 8,0 2,1 4,1 5,2 2,1 3,3 4,4 1,2 1,4 1,6 0,2 0,4 -1,6 -2,2 -3,3 -5,4 3,1 5,3 6,5 2,2 3,4 3,7 0,2 -1,4 -2,6 -1,2 -2,4 -4,5 -2,1 -4,2 -6,2 -2,0 -6,1 -12,1l-16 0 0 -48zm9 8l0 11 7 0c3,0 6,0 7,0 1,0 3,-1 4,-2 0,-1 1,-2 1,-4 0,-1 0,-2 -1,-3 -1,-1 -2,-2 -4,-2 -1,0 -4,0 -8,0l-6 0zm0 19l0 13 9 0c4,0 6,-1 7,-1 1,0 2,-1 3,-2 1,-1 2,-2 2,-4 0,-1 -1,-2 -1,-3 -1,-1 -2,-2 -3,-3 -2,0 -4,0 -9,0l-8 0z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M3450 4698l9 -1c1,2 1,4 3,5 1,1 2,2 4,2 2,0 3,-1 5,-2 1,-2 2,-4 2,-6 0,-2 -1,-4 -2,-6 -1,-1 -3,-2 -5,-2 -1,0 -2,1 -4,1l1 -7c3,0 4,-1 6,-2 1,-1 2,-3 2,-4 0,-2 -1,-3 -2,-4 -1,-1 -2,-2 -4,-2 -1,0 -2,1 -3,2 -2,1 -2,3 -3,5l-8 -2c1,-3 2,-5 3,-7 1,-1 3,-3 5,-4 2,-1 4,-1 7,-1 4,0 8,1 11,4 2,2 3,5 3,8 0,4 -2,8 -7,10 3,1 5,2 7,4 1,2 2,4 2,7 0,5 -2,8 -5,11 -3,3 -6,4 -11,4 -4,0 -8,-1 -11,-3 -2,-3 -4,-6 -5,-10z"
                                />
                                </g>
                                <rect class="b_block block_svg_2 str0" id="b1" data-set="false" x="3372" y="5128" width="142" height="182" />
                                <path
                                class="fil4"
                                d="M3405 5195l19 0c4,0 6,0 8,0 2,1 4,1 5,2 2,1 3,3 4,4 1,2 1,4 1,6 0,2 0,4 -1,6 -2,2 -3,3 -5,4 3,1 5,3 6,5 2,2 3,4 3,7 0,2 -1,4 -2,6 -1,2 -2,4 -4,5 -2,1 -4,2 -6,2 -2,0 -6,1 -12,1l-16 0 0 -48zm9 8l0 11 7 0c3,0 6,0 7,0 1,0 3,-1 4,-2 0,-1 1,-2 1,-4 0,-1 0,-2 -1,-3 -1,-1 -2,-2 -4,-2 -1,0 -4,0 -8,0l-6 0zm0 19l0 13 9 0c4,0 6,-1 7,-1 1,0 2,-1 3,-2 1,-1 2,-2 2,-4 0,-1 -1,-2 -1,-3 -1,-1 -2,-2 -3,-3 -2,0 -4,0 -9,0l-8 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M3474 5243l-9 0 0 -35c-3,3 -7,6 -12,7l0 -8c3,-1 5,-2 8,-5 3,-2 5,-4 6,-7l7 0 0 48z"
                                />
                                <path
                                class="fil4"
                                d="M3405 4929l19 0c4,0 6,0 8,0 2,1 4,1 5,2 2,1 3,3 4,4 1,2 1,4 1,6 0,2 0,4 -1,6 -2,2 -3,3 -5,4 3,1 5,3 6,5 2,2 3,4 3,7 0,2 -1,4 -2,6 -1,2 -2,4 -4,5 -2,1 -4,2 -6,2 -2,0 -6,1 -12,1l-16 0 0 -48zm9 8l0 11 7 0c3,0 6,0 7,0 1,0 3,-1 4,-2 0,-1 1,-2 1,-4 0,-1 0,-2 -1,-3 -1,-1 -2,-2 -4,-2 -1,0 -4,0 -8,0l-6 0zm0 19l0 13 9 0c4,0 6,-1 7,-1 1,0 2,-1 3,-2 1,-1 2,-2 2,-4 0,-1 -1,-2 -1,-3 -1,-1 -2,-2 -3,-3 -2,0 -4,0 -9,0l-8 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M3482 4968l0 9 -32 0c0,-4 1,-7 3,-10 1,-2 5,-6 10,-11 4,-4 7,-6 8,-8 1,-2 1,-3 1,-5 0,-2 0,-4 -1,-5 -1,-1 -3,-2 -5,-2 -2,0 -3,1 -4,2 -1,1 -2,3 -2,6l-9 -1c0,-5 2,-9 5,-11 3,-2 6,-3 10,-3 5,0 9,1 12,4 2,2 4,5 4,9 0,2 -1,4 -2,6 0,2 -2,4 -3,6 -1,2 -3,4 -6,6 -3,3 -5,5 -6,6 0,0 -1,1 -2,2l19 0z"
                                />
                                <rect class="e_block block_svg_6" data-set="false" id="b63" x="3381" y="6438" width="176" height="226" />
                                <rect class="e_block block_svg_6" data-set="false" id="b64" x="3381" y="6108" width="176" height="226" />
                                <path
                                class="fil4"
                                d="M3415 6198l18 0c3,0 6,0 8,1 1,0 3,1 4,2 2,1 3,2 4,3 1,2 1,4 1,6 0,2 0,4 -1,5 -2,2 -3,3 -5,4 3,1 5,2 6,4 2,2 2,4 2,7 0,2 0,4 -1,6 -1,2 -2,3 -4,5 -2,1 -4,1 -6,2 -1,0 -5,0 -11,0l-15 0 0 -45zm9 8l0 10 6 0c3,0 6,0 6,0 2,0 3,-1 4,-2 1,-1 1,-2 1,-3 0,-2 0,-3 -1,-4 -1,0 -2,-1 -3,-1 -1,0 -4,0 -8,0l-5 0zm0 17l0 12 8 0c4,0 6,0 7,0 1,0 2,-1 3,-2 1,-1 1,-2 1,-3 0,-2 0,-3 -1,-4 -1,-1 -1,-1 -3,-2 -1,0 -4,-1 -8,-1l-7 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M3487 6209l-8 1c0,-2 -1,-3 -2,-4 -1,0 -2,-1 -3,-1 -2,0 -3,1 -5,3 -1,1 -2,5 -2,10 2,-3 5,-4 8,-4 3,0 7,1 9,4 3,3 4,6 4,11 0,4 -1,8 -4,11 -3,2 -6,4 -10,4 -5,0 -9,-2 -12,-5 -2,-4 -4,-10 -4,-18 0,-8 2,-14 5,-18 3,-3 7,-5 11,-5 4,0 7,1 9,3 2,2 3,5 4,8zm-19 19c0,3 0,5 2,6 1,2 2,3 4,3 2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-3 -1,-5 -2,-7 -1,-1 -3,-2 -4,-2 -2,0 -3,1 -5,2 -1,1 -1,3 -1,6z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M3510 6243l0 -9 -19 0 0 -7 20 -29 7 0 0 29 5 0 0 7 -5 0 0 9 -8 0zm0 -16l0 -16 -11 16 11 0z"
                                />
                                <rect class="e_block block_svg_6" data-set="false" id="b62" x="3381" y="6769" width="176" height="226" />
                                <path
                                class="fil4"
                                d="M3413 6857l20 0c4,0 7,0 9,0 2,0 4,1 5,2 2,1 3,3 4,4 1,2 1,4 1,6 0,2 0,4 -1,6 -2,2 -3,4 -6,5 3,1 6,2 7,4 2,2 3,5 3,8 0,2 -1,4 -2,6 -1,2 -2,4 -4,5 -2,2 -4,2 -7,3 -1,0 -5,0 -12,0l-17 0 0 -49zm10 8l0 11 7 0c4,0 6,0 7,0 2,0 3,-1 4,-2 1,-1 2,-2 2,-4 0,-1 -1,-2 -2,-3 0,-1 -2,-2 -3,-2 -1,0 -4,0 -9,0l-6 0zm0 19l0 14 10 0c3,0 5,0 6,-1 2,0 3,-1 4,-2 1,-1 1,-2 1,-4 0,-1 0,-3 -1,-4 0,-1 -1,-1 -3,-2 -1,0 -4,-1 -9,-1l-8 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M3493 6869l-9 1c0,-2 -1,-4 -2,-4 -1,-1 -2,-2 -3,-2 -2,0 -4,1 -5,3 -2,2 -3,5 -3,11 2,-3 5,-4 9,-4 4,0 7,1 10,4 3,3 4,7 4,12 0,5 -1,9 -4,12 -3,3 -7,5 -12,5 -5,0 -9,-2 -12,-6 -3,-4 -5,-10 -5,-19 0,-9 2,-16 5,-20 3,-4 8,-6 13,-6 4,0 7,1 9,3 3,3 5,6 5,10zm-21 20c0,3 0,6 2,8 1,1 3,2 5,2 1,0 3,-1 4,-2 1,-1 2,-4 2,-7 0,-3 -1,-5 -2,-7 -1,-1 -3,-2 -5,-2 -2,0 -3,1 -4,2 -2,1 -2,4 -2,6z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M3532 6897l0 9 -34 0c1,-3 2,-6 4,-9 1,-3 5,-7 10,-12 4,-4 7,-7 8,-8 1,-2 2,-4 2,-6 0,-2 -1,-4 -2,-5 -1,-1 -2,-2 -4,-2 -2,0 -4,1 -5,2 -1,1 -2,3 -2,6l-10 -1c1,-5 3,-9 6,-11 3,-3 6,-4 11,-4 5,0 9,2 11,4 3,3 5,6 5,10 0,2 -1,4 -2,6 0,3 -2,5 -3,7 -2,1 -4,3 -7,6 -3,3 -5,5 -5,6 -1,1 -2,1 -2,2l19 0z"
                                />
                                <path
                                class="fil4"
                                d="M3410 6526l20 0c4,0 6,1 8,1 2,0 4,1 5,2 2,1 3,2 4,4 1,2 2,4 2,6 0,2 -1,4 -2,6 -1,2 -3,3 -5,4 3,1 5,3 7,5 1,2 2,4 2,7 0,2 0,5 -1,7 -1,2 -3,3 -5,5 -1,1 -4,2 -6,2 -2,0 -6,0 -12,0l-17 0 0 -49zm10 9l0 11 6 0c4,0 7,0 8,0 1,0 3,-1 4,-2 1,-1 1,-2 1,-4 0,-1 0,-3 -1,-4 -1,0 -2,-1 -4,-1 -1,0 -4,0 -8,0l-6 0zm0 19l0 13 9 0c4,0 6,0 7,0 1,0 3,-1 4,-2 0,-1 1,-3 1,-4 0,-2 0,-3 -1,-4 -1,-1 -2,-2 -3,-2 -2,-1 -4,-1 -9,-1l-8 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M3489 6538l-9 1c0,-1 -1,-3 -2,-4 -1,-1 -2,-1 -3,-1 -2,0 -4,1 -5,3 -2,1 -3,5 -3,11 2,-3 5,-4 9,-4 4,0 7,1 10,4 3,3 4,7 4,12 0,5 -2,9 -4,12 -3,3 -7,4 -12,4 -5,0 -9,-2 -12,-6 -3,-3 -5,-10 -5,-18 0,-9 2,-16 5,-20 4,-4 8,-6 13,-6 4,0 7,1 9,3 3,2 4,5 5,9zm-21 21c0,3 1,5 2,7 1,2 3,2 5,2 1,0 3,0 4,-2 1,-1 2,-3 2,-6 0,-3 -1,-6 -2,-7 -1,-2 -3,-2 -5,-2 -2,0 -3,0 -4,2 -2,1 -2,3 -2,6z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M3495 6562l9 -1c0,3 1,4 2,6 2,1 3,1 5,1 2,0 4,0 5,-2 1,-1 2,-3 2,-6 0,-2 -1,-4 -2,-5 -1,-2 -3,-2 -5,-2 -1,0 -2,0 -4,0l1 -7c3,0 5,-1 6,-2 1,-1 2,-3 2,-5 0,-1 -1,-3 -2,-4 -1,-1 -2,-1 -4,-1 -1,0 -3,1 -4,2 -1,1 -1,2 -2,5l-8 -2c0,-3 1,-5 2,-7 2,-2 3,-3 5,-4 3,-1 5,-2 8,-2 4,0 8,2 11,5 2,2 3,5 3,8 0,4 -2,8 -7,10 3,1 5,2 7,4 2,2 2,5 2,8 0,4 -1,8 -4,11 -3,3 -7,4 -12,4 -4,0 -8,-1 -11,-4 -3,-2 -5,-5 -5,-10z"
                                />

                                <g id="_1912427717408">
                                    <g>
                                     <rect class="e_block block_svg_6" data-set="false" id="b61" x="4095" y="7161" width="217" height="198"/>
                                     <path class="fil4" d="M4127 7221l28 0c5,0 9,0 12,0 3,1 5,2 7,4 2,1 4,3 5,6 2,3 2,6 2,9 0,4 0,7 -2,10 -2,3 -4,5 -7,7 4,1 7,4 9,7 3,3 4,7 4,12 0,3 -1,7 -2,10 -2,4 -4,6 -6,8 -3,2 -6,3 -10,4 -2,0 -7,0 -16,0l-24 0 0 -77zm14 13l0 17 9 0c6,0 9,0 10,0 3,0 5,-1 6,-3 1,-1 2,-3 2,-6 0,-2 -1,-4 -2,-5 -1,-2 -3,-3 -5,-3 -1,0 -5,0 -12,0l-8 0zm0 30l0 21 13 0c5,0 8,0 10,0 2,-1 3,-2 5,-3 1,-2 2,-4 2,-7 0,-2 -1,-4 -2,-6 -1,-2 -2,-3 -4,-3 -2,-1 -6,-2 -13,-2l-11 0z"/>
                                     <path id="1" class="fil4" d="M4238 7240l-13 1c0,-3 -1,-5 -2,-6 -1,-2 -3,-2 -5,-2 -3,0 -5,1 -7,4 -2,3 -3,9 -4,17 4,-4 8,-6 12,-6 6,0 11,2 15,7 3,5 5,11 5,18 0,8 -2,15 -6,20 -4,4 -9,7 -16,7 -7,0 -12,-3 -17,-9 -4,-6 -6,-16 -6,-30 0,-15 2,-25 7,-31 4,-7 10,-10 18,-10 5,0 9,2 13,5 3,3 5,8 6,15zm-30 32c0,5 1,9 3,11 2,3 5,4 7,4 2,0 4,-1 6,-3 2,-2 3,-6 3,-10 0,-6 -1,-9 -3,-12 -2,-2 -4,-3 -7,-3 -2,0 -4,1 -6,3 -2,2 -3,6 -3,10z"/>
                                     <path id="2" class="fil4" d="M4281 7298l-14 0 0 -56c-4,5 -10,9 -17,11l0 -13c4,-1 8,-4 12,-7 4,-4 6,-8 8,-13l11 0 0 78z"/>
                                     <rect class="e_block block_svg_6" data-set="false" id="b60" x="4346" y="7161" width="217" height="198"/>
                                     <path class="fil4" d="M4378 7221l27 0c6,0 10,0 13,0 2,1 5,2 7,4 2,1 4,3 5,6 1,3 2,6 2,9 0,4 -1,7 -2,10 -2,3 -5,5 -8,7 5,1 8,4 10,7 2,3 3,7 3,12 0,3 0,7 -2,10 -1,4 -3,6 -6,8 -2,2 -5,3 -9,4 -2,0 -8,0 -17,0l-23 0 0 -77zm14 13l0 17 9 0c5,0 9,0 10,0 2,0 4,-1 6,-3 1,-1 2,-3 2,-6 0,-2 -1,-4 -2,-5 -1,-2 -3,-3 -5,-3 -2,0 -6,0 -12,0l-8 0zm0 30l0 21 13 0c5,0 8,0 9,0 2,-1 4,-2 5,-3 2,-2 2,-4 2,-7 0,-2 0,-4 -1,-6 -1,-2 -3,-3 -5,-3 -2,-1 -6,-2 -12,-2l-11 0z"/>
                                     <path id="1" class="fil4" d="M4489 7240l-13 1c0,-3 -1,-5 -2,-6 -2,-2 -3,-2 -6,-2 -2,0 -5,1 -7,4 -1,3 -3,9 -3,17 3,-4 7,-6 12,-6 6,0 10,2 14,7 4,5 6,11 6,18 0,8 -2,15 -6,20 -4,4 -10,7 -16,7 -7,0 -13,-3 -17,-9 -5,-6 -7,-16 -7,-30 0,-15 3,-25 7,-31 5,-7 11,-10 18,-10 6,0 10,2 13,5 4,3 6,8 7,15zm-30 32c0,5 1,9 3,11 2,3 4,4 7,4 2,0 4,-1 6,-3 1,-2 2,-6 2,-10 0,-6 -1,-9 -2,-12 -2,-2 -4,-3 -7,-3 -3,0 -5,1 -6,3 -2,2 -3,6 -3,10z"/>
                                     <path id="2" class="fil4" d="M4520 7220c6,0 12,3 15,8 5,7 7,17 7,32 0,15 -2,25 -7,32 -3,5 -9,8 -15,8 -7,0 -12,-3 -16,-9 -4,-6 -6,-16 -6,-31 0,-15 2,-25 6,-32 4,-5 9,-8 16,-8zm0 13c-2,0 -3,0 -4,1 -2,1 -3,3 -3,6 -1,4 -2,11 -2,20 0,9 1,15 2,19 0,3 1,6 3,7 1,1 2,1 4,1 1,0 3,0 4,-1 1,-1 2,-3 3,-6 1,-4 1,-11 1,-20 0,-9 0,-15 -1,-19 -1,-3 -2,-6 -3,-7 -1,-1 -3,-1 -4,-1z"/>
                                     <rect class="e_block block_svg_6" data-set="false" id="b59" x="4596" y="7161" width="217" height="198"/>
                                     <path class="fil4" d="M4629 7221l27 0c5,0 10,0 12,0 3,1 5,2 7,4 2,1 4,3 6,6 1,3 2,6 2,9 0,4 -1,7 -3,10 -2,3 -4,5 -7,7 4,1 7,4 10,7 2,3 3,7 3,12 0,3 -1,7 -2,10 -2,4 -4,6 -6,8 -3,2 -6,3 -9,4 -3,0 -8,0 -17,0l-23 0 0 -77zm13 13l0 17 10 0c5,0 8,0 10,0 2,0 4,-1 5,-3 2,-1 2,-3 2,-6 0,-2 0,-4 -2,-5 -1,-2 -2,-3 -5,-3 -1,0 -5,0 -12,0l-8 0zm0 30l0 21 13 0c5,0 8,0 10,0 2,-1 4,-2 5,-3 1,-2 2,-4 2,-7 0,-2 -1,-4 -2,-6 -1,-2 -2,-3 -4,-3 -2,-1 -6,-2 -12,-2l-12 0z"/>
                                     <path id="1" class="fil4" d="M4695 7278l13 -1c1,3 2,6 3,8 2,2 4,3 7,3 3,0 5,-1 7,-4 2,-2 3,-6 3,-11 0,-5 -1,-9 -3,-11 -2,-3 -5,-4 -8,-4 -3,0 -7,2 -10,6l-10 -2 6 -40 35 0 0 13 -25 0 -2 14c3,-2 6,-3 9,-3 6,0 11,3 15,7 4,5 6,12 6,19 0,7 -1,12 -5,18 -4,6 -10,10 -18,10 -7,0 -12,-2 -16,-6 -4,-4 -6,-9 -7,-16z"/>
                                     <path id="2" class="fil4" d="M4749 7280l12 -1c1,3 1,5 3,6 1,2 3,2 5,2 3,0 5,-1 7,-4 2,-3 3,-9 3,-18 -3,5 -7,7 -12,7 -5,0 -10,-2 -14,-7 -4,-5 -6,-11 -6,-19 0,-7 2,-14 6,-19 4,-4 10,-7 16,-7 7,0 13,3 17,9 5,6 7,17 7,31 0,14 -2,24 -7,30 -5,7 -11,10 -18,10 -5,0 -10,-2 -13,-5 -3,-3 -5,-8 -6,-15zm29 -32c0,-5 -1,-9 -3,-11 -2,-3 -4,-4 -6,-4 -3,0 -5,1 -6,3 -2,2 -3,6 -3,10 0,5 1,9 3,12 1,2 4,3 6,3 3,0 5,-1 7,-3 1,-3 2,-6 2,-10z"/>
                                     <rect class="e_block block_svg_6" data-set="false" id="b58" x="4847" y="7161" width="217" height="198"/>
                                     <path class="fil4" d="M4879 7221l28 0c5,0 9,0 12,0 2,1 5,2 7,4 2,1 4,3 5,6 2,3 2,6 2,9 0,4 -1,7 -2,10 -2,3 -4,5 -7,7 4,1 7,4 9,7 3,3 4,7 4,12 0,3 -1,7 -2,10 -2,4 -4,6 -6,8 -3,2 -6,3 -10,4 -2,0 -8,0 -16,0l-24 0 0 -77zm14 13l0 17 9 0c6,0 9,0 10,0 3,0 4,-1 6,-3 1,-1 2,-3 2,-6 0,-2 -1,-4 -2,-5 -1,-2 -3,-3 -5,-3 -2,0 -5,0 -12,0l-8 0zm0 30l0 21 13 0c5,0 8,0 9,0 2,-1 4,-2 5,-3 2,-2 2,-4 2,-7 0,-2 0,-4 -1,-6 -1,-2 -3,-3 -4,-3 -2,-1 -6,-2 -13,-2l-11 0z"/>
                                     <path id="1" class="fil4" d="M4946 7278l13 -1c0,3 1,6 3,8 2,2 4,3 6,3 3,0 6,-1 7,-4 2,-2 3,-6 3,-11 0,-5 -1,-9 -3,-11 -1,-3 -4,-4 -7,-4 -4,0 -7,2 -10,6l-11 -2 7 -40 35 0 0 13 -25 0 -2 14c3,-2 6,-3 9,-3 6,0 11,3 15,7 4,5 6,12 6,19 0,7 -2,12 -5,18 -5,6 -11,10 -19,10 -6,0 -11,-2 -15,-6 -4,-4 -7,-9 -7,-16z"/>
                                     <path id="2" class="fil4" d="M5010 7256c-3,-1 -6,-4 -7,-6 -2,-3 -3,-6 -3,-10 0,-6 2,-10 6,-14 3,-4 8,-6 15,-6 6,0 11,2 15,6 4,4 5,8 5,14 0,4 0,7 -2,10 -2,3 -4,5 -7,6 4,2 7,5 9,8 2,3 3,7 3,12 0,7 -2,13 -6,17 -4,5 -10,7 -16,7 -7,0 -12,-2 -16,-6 -5,-4 -7,-10 -7,-18 0,-4 1,-8 2,-11 2,-4 5,-7 9,-9zm3 -15c0,3 1,6 2,7 2,2 3,3 6,3 2,0 4,-1 6,-3 1,-1 2,-4 2,-7 0,-3 -1,-5 -2,-6 -2,-2 -4,-3 -6,-3 -2,0 -4,1 -6,3 -1,1 -2,4 -2,6zm-1 34c0,4 0,7 2,9 2,3 5,4 7,4 3,0 5,-1 7,-3 2,-3 3,-6 3,-10 0,-4 -1,-7 -3,-9 -2,-2 -4,-3 -7,-3 -3,0 -5,1 -7,3 -2,3 -2,6 -2,9z"/>
                                     <rect class="e_block block_svg_6" data-set="false" id="b57" x="5098" y="7161" width="217" height="198"/>
                                     <path class="fil4" d="M5130 7221l27 0c6,0 10,0 12,0 3,1 5,2 8,4 2,1 3,3 5,6 1,3 2,6 2,9 0,4 -1,7 -3,10 -1,3 -4,5 -7,7 5,1 8,4 10,7 2,3 3,7 3,12 0,3 0,7 -2,10 -1,4 -3,6 -6,8 -2,2 -5,3 -9,4 -2,0 -8,0 -17,0l-23 0 0 -77zm14 13l0 17 9 0c5,0 9,0 10,0 2,0 4,-1 5,-3 2,-1 2,-3 2,-6 0,-2 0,-4 -1,-5 -1,-2 -3,-3 -6,-3 -1,0 -5,0 -11,0l-8 0zm0 30l0 21 13 0c5,0 8,0 9,0 2,-1 4,-2 5,-3 1,-2 2,-4 2,-7 0,-2 0,-4 -1,-6 -1,-2 -3,-3 -5,-3 -2,-1 -6,-2 -12,-2l-11 0z"/>
                                     <path id="1" class="fil4" d="M5196 7278l13 -1c1,3 2,6 4,8 2,2 4,3 6,3 3,0 5,-1 7,-4 2,-2 3,-6 3,-11 0,-5 -1,-9 -3,-11 -2,-3 -4,-4 -7,-4 -4,0 -7,2 -10,6l-11 -2 7 -40 34 0 0 13 -24 0 -3 14c3,-2 6,-3 9,-3 6,0 11,3 15,7 4,5 6,12 6,19 0,7 -1,12 -4,18 -5,6 -11,10 -19,10 -6,0 -12,-2 -16,-6 -4,-4 -6,-9 -7,-16z"/>
                                     <path id="2" class="fil4" d="M5249 7235l0 -13 45 0 0 10c-3,5 -7,11 -11,18 -4,8 -7,16 -9,25 -2,9 -3,17 -3,23l-12 0c0,-10 2,-21 6,-33 3,-11 8,-21 14,-30l-30 0z"/>
                                     <rect class="e_block block_svg_6" data-set="false" id="b56" x="5350" y="7161" width="217" height="198"/>
                                     <path class="fil4" d="M5382 7221l28 0c5,0 9,0 12,0 2,1 5,2 7,4 2,1 4,3 5,6 2,3 2,6 2,9 0,4 -1,7 -2,10 -2,3 -4,5 -7,7 4,1 7,4 9,7 3,3 4,7 4,12 0,3 -1,7 -2,10 -2,4 -4,6 -6,8 -3,2 -6,3 -10,4 -2,0 -8,0 -16,0l-24 0 0 -77zm14 13l0 17 9 0c6,0 9,0 10,0 3,0 4,-1 6,-3 1,-1 2,-3 2,-6 0,-2 -1,-4 -2,-5 -1,-2 -3,-3 -5,-3 -2,0 -5,0 -12,0l-8 0zm0 30l0 21 13 0c5,0 8,0 9,0 3,-1 4,-2 5,-3 2,-2 2,-4 2,-7 0,-2 0,-4 -1,-6 -1,-2 -3,-3 -4,-3 -2,-1 -6,-2 -13,-2l-11 0z"/>
                                     <path id="1" class="fil4" d="M5449 7278l13 -1c0,3 1,6 3,8 2,2 4,3 6,3 3,0 6,-1 7,-4 2,-2 3,-6 3,-11 0,-5 -1,-9 -3,-11 -1,-3 -4,-4 -7,-4 -4,0 -7,2 -10,6l-11 -2 7 -40 35 0 0 13 -25 0 -2 14c3,-2 6,-3 9,-3 6,0 11,3 15,7 4,5 6,12 6,19 0,7 -2,12 -5,18 -5,6 -11,10 -19,10 -6,0 -11,-2 -15,-6 -4,-4 -7,-9 -7,-16z"/>
                                     <path id="2" class="fil4" d="M5546 7240l-12 1c-1,-3 -2,-5 -3,-6 -1,-2 -3,-2 -5,-2 -3,0 -5,1 -7,4 -2,3 -3,9 -4,17 4,-4 8,-6 13,-6 5,0 10,2 14,7 4,5 6,11 6,18 0,8 -3,15 -7,20 -4,4 -9,7 -15,7 -7,0 -13,-3 -18,-9 -4,-6 -6,-16 -6,-30 0,-15 2,-25 7,-31 4,-7 10,-10 18,-10 5,0 9,2 13,5 3,3 5,8 6,15zm-30 32c0,5 1,9 3,11 2,3 5,4 7,4 3,0 5,-1 6,-3 2,-2 3,-6 3,-10 0,-6 -1,-9 -3,-12 -2,-2 -4,-3 -6,-3 -3,0 -5,1 -7,3 -2,2 -3,6 -3,10z"/>
                                    </g>
                                    <g>
                                     <path class="fil9" d="M3811 7352l53 0c-4,-7 -16,-14 -17,-19l0 -62c23,0 15,-1 28,-13 10,24 9,17 -1,37 -5,11 -13,25 -17,36 7,0 14,1 17,-4 4,-8 17,-40 21,-43 1,6 1,12 2,18 0,7 0,10 7,11 12,0 26,0 37,0 -2,-16 -15,-12 -32,-12 -1,-8 -1,-22 -3,-28 -2,-7 -6,-15 -8,-22l11 0c2,3 4,9 6,12 4,6 7,5 10,0 0,-4 -8,-18 -10,-20 -6,-6 -18,-4 -27,-4 -12,0 -15,1 -21,10 -9,11 -7,12 -19,10 -2,-2 -1,-9 -1,-12l0 -36c6,-1 51,0 63,0 5,0 19,-2 20,1l0 86c2,1 8,1 11,6 2,2 4,9 5,12l-16 0c0,4 0,9 0,13 0,6 1,6 4,9 4,4 11,10 13,14l16 0 0 -153 -152 0 0 153z"/>
                                     <path class="fil20" d="M3871 7217c13,-4 20,17 6,21 -13,3 -19,-16 -6,-21zm-23 42c12,2 10,1 19,-10 6,-9 9,-10 21,-10 9,0 21,-2 27,4 2,2 10,16 10,20 -3,5 -6,6 -10,0 -2,-3 -4,-9 -6,-12l-11 0c2,7 6,15 8,22 2,6 2,20 3,28 17,0 30,-4 32,12 -11,0 -25,0 -37,0 -7,-1 -7,-4 -7,-11 -1,-6 -1,-12 -2,-18 -4,3 -17,35 -21,43 -3,5 -10,4 -17,4 4,-11 12,-25 17,-36 10,-20 11,-13 1,-37 -13,12 -5,13 -28,13l0 62c1,5 13,12 17,19l12 0c-4,-6 -16,-14 -17,-18 9,0 15,-1 21,5 4,5 8,9 12,13l55 0c-2,-4 -9,-10 -13,-14 -3,-3 -4,-3 -4,-9 0,-4 0,-9 0,-13l16 0c-1,-3 -3,-10 -5,-12 -3,-5 -9,-5 -11,-6l0 -86c-6,-2 -71,-1 -82,-1l0 48z"/>
                                     <path class="fil9" d="M3871 7217c-13,5 -7,24 6,21 14,-4 7,-25 -6,-21z"/>
                                     <path class="fil9" d="M3876 7352l16 0c-4,-4 -8,-8 -12,-13 -6,-6 -12,-5 -21,-5 1,4 13,12 17,18z"/>
                                     <path class="fil11" d="M3848 7259l0 -48c11,0 76,-1 82,1 -1,-3 -15,-1 -20,-1 -12,0 -57,-1 -63,0l0 36c0,3 -1,10 1,12z"/>
                                    </g>
                                    <g>
                                     <path class="fil9" d="M5682 7352l53 0c-4,-7 -16,-14 -17,-19l0 -62c23,0 15,-1 28,-13 10,24 9,17 -1,37 -5,11 -13,25 -17,36 7,0 14,1 17,-4 4,-8 17,-40 21,-43 0,6 1,12 2,18 0,7 0,10 7,11 12,0 26,0 37,0 -2,-16 -15,-12 -32,-12 -1,-8 -1,-22 -3,-28 -2,-7 -6,-15 -8,-22l11 0c2,3 4,9 6,12 4,6 7,5 10,0 0,-4 -8,-18 -10,-20 -6,-6 -18,-4 -27,-4 -12,0 -15,1 -21,10 -9,11 -7,12 -19,10 -2,-2 -1,-9 -1,-12l0 -36c6,-1 51,0 63,0 5,0 19,-2 20,1l0 86c2,1 8,1 11,6 2,2 4,9 5,12l-16 0c0,4 0,9 0,13 0,6 1,6 4,9 4,4 11,10 13,14l16 0 0 -153 -152 0 0 153z"/>
                                     <path class="fil20" d="M5742 7217c13,-4 20,17 6,21 -13,3 -19,-16 -6,-21zm-23 42c12,2 10,1 19,-10 6,-9 9,-10 21,-10 9,0 21,-2 27,4 2,2 10,16 10,20 -3,5 -6,6 -10,0 -2,-3 -4,-9 -6,-12l-11 0c2,7 6,15 8,22 2,6 2,20 3,28 17,0 30,-4 32,12 -11,0 -25,0 -37,0 -7,-1 -7,-4 -7,-11 -1,-6 -2,-12 -2,-18 -4,3 -17,35 -21,43 -3,5 -10,4 -17,4 4,-11 12,-25 17,-36 10,-20 11,-13 1,-37 -13,12 -5,13 -28,13l0 62c1,5 13,12 17,19l12 0c-4,-6 -16,-14 -17,-18 9,0 15,-1 21,5 4,5 8,9 12,13l55 0c-2,-4 -9,-10 -13,-14 -3,-3 -4,-3 -4,-9 0,-4 0,-9 0,-13l16 0c-1,-3 -3,-10 -5,-12 -3,-5 -9,-5 -11,-6l0 -86c-6,-2 -71,-1 -82,-1l0 48z"/>
                                     <path class="fil9" d="M5742 7217c-13,5 -7,24 6,21 14,-4 7,-25 -6,-21z"/>
                                     <path class="fil9" d="M5747 7352l16 0c-4,-4 -8,-8 -12,-13 -6,-6 -12,-5 -21,-5 1,4 13,12 17,18z"/>
                                     <path class="fil11" d="M5719 7259l0 -48c11,0 76,-1 82,1 -1,-3 -15,-1 -20,-1 -12,0 -57,-1 -63,0l0 36c0,3 -1,10 1,12z"/>
                                    </g>
                                   </g>

                                <rect class="fil7 str1" x="6114" y="6813" width="985" height="547" />
                                <path
                                class="fil4"
                                d="M6396 6988l-3 -18c0,-2 -1,-3 -3,-5 -1,-1 -1,-2 -1,-3l0 -5c0,-1 0,-2 2,-2l29 0c1,0 1,0 1,1 1,0 1,1 1,3 0,2 0,4 -1,4 0,1 0,1 -1,2 -2,1 -3,1 -3,2 0,1 1,3 1,5l8 45 9 -47c0,0 0,-1 0,-1 0,-3 -1,-4 -4,-5 -1,-1 -2,-2 -2,-5 0,-1 0,-1 0,-2l0 0c0,-1 1,-2 3,-2l16 0c1,0 2,0 2,1 0,0 1,1 1,2 0,1 -1,1 -1,2l0 2c0,1 -1,2 -2,3 -1,1 -2,2 -3,4l-17 93c0,4 -1,6 -1,7 -1,1 -1,1 -3,1l-11 0c-2,0 -2,-1 -3,-4 0,-1 0,-1 0,-1l-9 -50 -9 51c0,2 0,3 -1,3 0,1 -1,1 -2,1l-12 0c-1,0 -2,-2 -3,-7 0,-1 0,-2 0,-2l-17 -92c0,-1 -1,-3 -3,-4 -1,0 -2,-1 -2,-3l0 -5c0,-1 1,-2 2,-2l28 0c1,0 2,0 2,1 0,0 0,2 0,3 0,2 0,4 0,4 0,1 0,1 -1,2 -1,1 -2,2 -2,3 0,1 1,2 1,4l9 48 5 -32z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6482 6972c9,0 16,4 22,11 6,8 9,20 9,36 0,16 -3,29 -9,38 -6,8 -14,13 -23,13 -6,0 -11,-2 -16,-6 -4,-4 -8,-9 -10,-16 -3,-7 -4,-16 -4,-27 0,-16 3,-29 8,-37 6,-8 14,-12 23,-12zm5 17c0,-6 -2,-8 -5,-8 -4,0 -6,3 -6,10l0 59c0,7 2,10 5,10 4,0 6,-3 6,-10l0 -61z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6545 6991c0,-1 1,-3 2,-6 1,-6 3,-10 5,-11 2,-2 3,-2 6,-2 2,0 4,1 6,4 1,2 2,6 2,10 0,8 -2,13 -7,13 -3,0 -5,-2 -6,-5 -1,-1 -2,-2 -2,-2 -2,0 -4,2 -4,7l0 56c0,2 1,3 3,4 2,1 2,2 2,4l0 3c0,1 0,2 0,2 0,1 -1,1 -2,1l-27 0c-2,0 -2,-1 -2,-3l0 -4c0,-1 0,-2 1,-2 1,-1 2,-2 2,-4l0 -71c0,-1 0,-3 -2,-3 -1,-1 -1,-2 -2,-2 0,0 0,-2 0,-4 0,-1 0,-2 1,-3 0,0 1,0 2,0l19 0c1,0 2,0 2,0 0,1 1,2 1,4l0 14z"
                                />
                                <path
                                id="3"
                                class="fil4"
                                d="M6598 7038l0 19c0,1 1,2 2,3 1,0 1,1 1,2l0 4c0,2 -1,3 -2,3l-26 0c-1,0 -2,-1 -2,-3l0 -4c0,-1 0,-1 2,-3 1,0 1,-1 2,-1 0,-1 0,-1 0,-2l0 -84c0,-3 -1,-6 -3,-7 -1,0 -1,-1 -1,-1 0,-1 0,-1 0,-3 0,-3 0,-5 0,-5 0,-1 1,-1 2,-1l22 0c2,0 2,0 3,1 0,0 0,1 0,2l0 61 13 -29c1,-2 1,-4 1,-4 0,-2 -1,-3 -3,-4 -1,0 -2,-1 -2,-1 0,-1 0,-2 0,-4 0,-2 0,-3 0,-4 1,0 1,0 3,0l19 0c1,0 2,1 2,3 0,2 -1,4 -1,5 0,0 -1,1 -3,2 -2,1 -3,2 -4,4l-5 10 15 58c0,2 1,3 3,4 1,1 1,2 1,3l0 4c0,2 -1,3 -2,3l-19 0c-3,0 -4,-2 -5,-5l-8 -36 -5 10z"
                                />
                                <path
                                id="4"
                                class="fil4"
                                d="M6680 6974l4 20c0,0 0,1 0,1 0,2 -1,2 -4,2 -2,0 -3,0 -4,0 0,-1 -1,-2 -2,-4 -1,-2 -3,-5 -6,-7 -2,-3 -4,-5 -6,-5 -1,0 -1,0 -2,1 0,1 -1,2 -1,2 0,3 4,10 11,21 6,9 10,17 12,23 2,5 3,11 3,18 0,8 -2,13 -5,18 -3,4 -7,6 -11,6 -3,0 -6,-1 -9,-3 -1,-1 -2,-2 -3,-2 -1,0 -1,1 -1,2 0,1 -1,2 -1,2 0,1 -2,1 -4,1 -1,0 -2,-1 -3,-1 0,0 0,-1 -1,-2l-3 -20c0,-1 0,-2 0,-2 0,-1 1,-2 4,-2 2,0 3,0 4,1 0,0 1,1 2,3 4,8 7,12 11,12 2,0 3,-1 3,-4 0,-2 -1,-5 -3,-8 -1,-4 -4,-9 -9,-17 -5,-8 -8,-14 -10,-20 -2,-5 -3,-11 -3,-16 0,-8 1,-13 4,-17 4,-4 7,-5 12,-5 2,0 5,0 8,2 2,1 3,1 3,1 1,0 2,0 2,-1 0,-1 0,-2 1,-2 0,0 2,0 3,0 2,0 2,0 3,0 0,0 0,1 1,2z"
                                />
                                <path
                                id="5"
                                class="fil4"
                                d="M6718 6982c7,-7 14,-10 19,-10 4,0 8,1 11,4 3,3 4,7 4,12l0 67c0,2 1,3 2,4 1,1 2,2 2,4 0,3 0,4 -1,5 0,0 -1,1 -2,1l-18 0c-1,0 -3,-1 -4,-4 -1,-2 -2,-5 -2,-8l0 -65c0,-1 0,-3 -1,-4 -1,-1 -2,-1 -3,-1 -2,0 -4,1 -7,3l0 65c0,2 1,3 2,4 2,2 2,3 2,3 0,4 0,6 0,6 0,0 -1,1 -3,1l-25 0c-1,0 -2,-1 -2,-1 -1,0 -1,-1 -1,-3 0,-2 0,-3 0,-4 1,0 1,-1 2,-2 1,-1 2,-2 2,-4l0 -86c0,-3 -1,-5 -3,-5 -1,-1 -2,-1 -2,-2l0 -5c0,-1 1,-2 2,-2l24 0c1,0 2,1 2,3l0 24z"
                                />
                                <path
                                id="6"
                                class="fil4"
                                d="M6792 6972c9,0 17,4 23,11 5,8 8,20 8,36 0,16 -3,29 -9,38 -6,8 -13,13 -22,13 -6,0 -12,-2 -16,-6 -5,-4 -8,-9 -11,-16 -2,-7 -3,-16 -3,-27 0,-16 2,-29 8,-37 6,-8 13,-12 22,-12zm5 17c0,-6 -1,-8 -5,-8 -3,0 -5,3 -5,10l0 59c0,7 2,10 5,10 4,0 5,-3 5,-10l0 -61z"
                                />
                                <path
                                id="7"
                                class="fil4"
                                d="M6857 6979c3,-2 6,-4 8,-5 2,-2 5,-2 8,-2 7,0 13,3 16,11 3,7 5,19 5,36 0,10 0,19 -2,26 -1,7 -3,13 -7,17 -4,4 -8,7 -13,7 -6,0 -11,-4 -15,-10l0 16c0,1 1,2 3,3 2,1 3,2 3,3l0 3c0,1 0,2 -1,2 0,0 -1,0 -2,0l-27 0c-2,0 -3,0 -3,-1l0 -3c0,-2 1,-3 3,-4 1,0 1,-1 1,-2l0 -91c0,-2 -1,-3 -2,-4 -1,-1 -1,-1 -1,-2 0,0 -1,-1 -1,-2l0 -2c0,-1 1,-2 1,-2 0,0 1,0 2,0l21 0c2,0 3,0 3,0 0,0 0,1 0,3l0 3zm11 14c0,-3 0,-5 -1,-7 -2,-1 -3,-2 -4,-2 -1,0 -3,1 -4,2 -1,1 -2,3 -2,4l0 59c0,1 1,3 2,4 2,2 3,2 5,2 3,0 4,-2 4,-6l0 -56z"
                                />
                                <path
                                id="8"
                                class="fil4"
                                d="M6491 7216l-17 0 -1 6c0,0 0,0 0,1 -1,1 -1,2 -1,3 0,2 1,3 3,5 1,0 2,1 2,1 1,1 1,2 1,4 0,2 0,3 -1,3 0,1 0,1 -1,1l-19 0c-1,0 -1,-1 -1,-3 0,-3 1,-5 2,-7 2,-1 3,-3 3,-4l13 -83c0,-1 0,-3 0,-3 0,-2 -1,-3 -3,-4 0,-1 -1,-2 -1,-4 0,-3 0,-4 0,-5 1,0 1,-1 3,-1l27 0c1,0 2,1 3,3 1,1 1,4 2,10 0,2 1,4 1,6l11 77c1,4 2,7 4,9 1,0 1,0 2,1 0,0 0,1 0,3 0,2 0,3 -1,4 0,0 -1,1 -2,1l-31 0c-1,0 -1,-1 -1,-3 0,-2 0,-4 0,-4 0,-1 1,-1 2,-2 2,-1 3,-2 3,-4 0,-2 -1,-5 -2,-11zm-8 -63l-8 54 15 0 -7 -54z"
                                />
                                <path
                                id="9"
                                class="fil4"
                                d="M6553 7162c0,-1 1,-3 2,-6 1,-6 3,-9 5,-11 2,-2 3,-2 6,-2 2,0 4,1 6,4 1,2 2,6 2,10 0,8 -2,13 -7,13 -3,0 -5,-2 -6,-5 -1,-1 -2,-2 -2,-2 -2,0 -4,2 -4,7l0 56c0,2 1,3 3,4 2,1 2,2 2,4l0 3c0,1 0,2 0,2 0,1 -1,1 -2,1l-27 0c-2,0 -2,-1 -2,-3l0 -4c0,-1 0,-2 1,-2 1,-1 2,-2 2,-4l0 -71c0,-1 0,-3 -2,-3 -1,-1 -1,-1 -2,-2 0,0 0,-2 0,-4 0,-1 0,-2 1,-3 0,0 1,0 2,0l19 0c1,0 2,0 2,0 0,1 1,2 1,4l0 14z"
                                />
                                <path
                                id="10"
                                class="fil4"
                                d="M6602 7190l0 29c0,4 1,7 2,9 2,2 4,3 6,3 3,0 6,-1 8,-4 3,-3 4,-7 4,-13 0,-3 0,-4 1,-5 0,0 2,-1 5,-1 2,0 4,1 5,1 0,1 1,2 1,4 0,7 -3,14 -7,19 -5,6 -11,9 -19,9 -9,0 -16,-4 -23,-12 -6,-8 -9,-20 -9,-37 0,-16 3,-28 9,-37 5,-8 13,-12 22,-12 8,0 15,3 19,10 5,8 8,18 8,31l0 6 -32 0zm10 -9l0 -23c0,-4 -2,-6 -5,-6 -3,0 -5,2 -5,6l0 23 10 0z"
                                />
                                <path
                                id="11"
                                class="fil4"
                                d="M6667 7153c6,-7 12,-10 19,-10 5,0 9,1 12,4 2,4 4,8 4,12l0 68c0,1 0,2 1,3 1,1 2,3 2,5 0,2 0,4 -1,4 0,1 -1,1 -2,1l-19 0c-3,-3 -5,-6 -5,-10l0 -67c0,-3 -1,-5 -4,-5 -2,0 -4,1 -7,3l0 66c0,1 1,3 3,4 1,0 1,1 1,3l0 3c0,2 -1,3 -3,3l-25 0c-1,0 -2,0 -3,-1 0,0 0,-1 0,-2l0 -3c0,-1 0,-2 1,-3 1,-1 2,-1 2,-2 1,-1 1,-2 1,-5l0 -69c0,-1 -1,-2 -3,-3 0,-1 -1,-1 -1,-2l0 -4c0,-2 1,-2 2,-2l23 0c1,0 2,0 2,0 0,0 0,1 0,2l0 7z"
                                />
                                <path
                                id="12"
                                class="fil4"
                                d="M6747 7172l0 -14c0,-4 -1,-6 -4,-6 -5,0 -7,3 -7,9 0,3 0,5 -1,7 -1,1 -2,2 -5,3 -2,1 -5,2 -8,2 -6,0 -9,-4 -9,-10 0,-6 3,-11 8,-15 5,-3 12,-5 20,-5 6,0 11,0 15,2 4,1 8,4 11,8 2,3 3,7 3,11l0 64c1,1 1,1 3,3 0,0 1,1 1,3 0,2 0,3 -1,4 0,0 -2,1 -4,2 -2,0 -4,1 -7,1 -4,0 -7,-1 -9,-2 -3,-2 -5,-4 -6,-8 -4,4 -7,7 -10,8 -2,1 -5,2 -8,2 -6,0 -10,-3 -13,-7 -4,-5 -5,-13 -5,-23 0,-11 1,-18 4,-22 3,-4 9,-8 18,-11 6,-3 10,-5 14,-6zm0 9c-5,2 -8,5 -9,8 -1,3 -2,9 -2,19 0,8 0,13 1,15 1,2 3,3 5,3 3,0 5,-3 5,-9l0 -36z"
                                />
                                <rect class="fil21 str1" x="6114" y="6333" width="985" height="419" />
                                <path
                                class="fil4"
                                d="M6318 6444c-4,1 -7,2 -10,2 -1,0 -2,-1 -2,-2l0 -3c0,0 0,-1 1,-2 0,0 1,-1 3,-1 2,-1 4,-3 8,-5 3,-3 6,-6 10,-10 2,-3 4,-5 4,-5 0,-1 1,-1 2,-1l5 0 0 89c0,1 1,1 3,2 1,1 2,1 2,2 0,1 0,2 0,5 0,1 -1,2 -2,2l-28 0c-1,0 -2,-1 -2,-1 -1,0 -1,-1 -1,-3 0,-2 0,-3 1,-3 0,-1 1,-1 2,-2 2,-1 4,-2 4,-3l0 -61z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6368 6445c3,0 5,1 7,3 2,3 3,6 3,9 0,3 -1,6 -3,9 -2,3 -4,4 -7,4 -3,0 -5,-1 -7,-4 -2,-2 -3,-5 -3,-8 0,-4 1,-7 3,-9 1,-3 4,-4 7,-4zm0 47c3,0 5,2 7,4 2,2 3,5 3,9 0,3 -1,6 -3,9 -2,2 -4,4 -7,4 -3,0 -5,-2 -7,-4 -2,-2 -3,-5 -3,-9 0,-3 1,-6 3,-9 1,-2 4,-4 7,-4z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6397 6444c-3,1 -7,2 -9,2 -1,0 -2,-1 -2,-2l0 -3c0,0 0,-1 1,-2 0,0 1,-1 2,-1 2,-1 5,-3 8,-5 4,-3 7,-6 10,-10 3,-3 4,-5 5,-5 0,-1 1,-1 2,-1l5 0 0 89c0,1 1,1 2,2 2,1 2,1 3,2 0,1 0,2 0,5 0,1 -1,2 -2,2l-28 0c-2,0 -2,-1 -3,-1 0,0 0,-1 0,-3 0,-2 0,-3 0,-3 1,-1 1,-1 3,-2 2,-1 3,-2 3,-3l0 -61z"
                                />
                                <path
                                id="3"
                                class="fil4"
                                d="M6509 6418l22 0c2,0 3,0 3,0 0,1 1,2 1,4 0,1 0,2 -1,3 0,1 -1,1 -2,2 -1,0 -2,1 -2,1 0,1 -1,2 -1,3l0 73c0,1 1,2 1,2 0,1 1,1 2,2 1,1 2,2 2,3 0,3 0,5 0,5 0,0 -1,1 -2,1l-28 0c-1,0 -1,-1 -1,-3 0,-2 0,-3 0,-4 0,-1 1,-2 2,-2 2,-1 2,-2 2,-3l0 -52 -11 42 -6 0 -11 -41 0 50c0,2 0,3 2,4 2,1 3,2 3,5 0,2 -1,4 -3,4l-13 0c-2,0 -3,-2 -3,-4 0,-2 1,-3 2,-4 1,-1 2,-2 2,-2 0,0 0,-1 0,-2l0 -71c0,-2 0,-4 0,-5 -1,-1 -1,-2 -2,-2 -2,-1 -2,-2 -2,-2l0 -3c0,-2 0,-3 0,-4 0,0 1,0 2,0l23 0 9 38 10 -38z"
                                />
                                <path
                                id="4"
                                class="fil4"
                                d="M6561 6474l0 25c0,3 1,6 2,7 1,2 3,3 5,3 3,0 6,-1 8,-4 1,-2 2,-6 3,-11 0,-2 0,-3 0,-4 1,0 2,-1 5,-1 2,0 3,1 4,1 1,0 1,2 1,3 0,7 -2,12 -6,17 -4,5 -10,8 -17,8 -7,0 -14,-4 -19,-11 -6,-7 -8,-18 -8,-32 0,-14 2,-25 7,-32 5,-7 12,-11 20,-11 7,0 12,3 17,9 4,7 6,15 6,27l0 6 -28 0zm9 -8l0 -20c0,-4 -2,-6 -4,-6 -3,0 -5,2 -5,6l0 20 9 0z"
                                />
                                <path
                                id="5"
                                class="fil4"
                                d="M6617 6474l0 25c0,3 1,6 2,7 2,2 3,3 5,3 3,0 6,-1 8,-4 2,-2 3,-6 3,-11 0,-2 0,-3 1,-4 0,0 1,-1 4,-1 2,0 4,1 4,1 1,0 1,2 1,3 0,7 -2,12 -6,17 -4,5 -10,8 -16,8 -8,0 -15,-4 -20,-11 -5,-7 -8,-18 -8,-32 0,-14 2,-25 7,-32 5,-7 12,-11 20,-11 7,0 13,3 17,9 4,7 6,15 6,27l0 6 -28 0zm9 -8l0 -20c0,-4 -1,-6 -4,-6 -3,0 -5,2 -5,6l0 20 9 0z"
                                />
                                <path
                                id="6"
                                class="fil4"
                                d="M6654 6441l-3 0c0,0 -1,0 -1,0 0,0 0,-1 0,-1l0 -5c0,0 0,-1 0,-1 0,-1 1,-1 2,-1 3,0 6,-2 9,-5 3,-3 4,-6 5,-9 0,-1 0,-2 1,-2 0,0 1,0 2,0l4 0c1,0 1,0 1,2l0 14 4 0c1,0 2,1 2,2l0 4c0,2 -1,2 -2,2l-4 0 0 64c0,2 1,4 3,4 1,1 2,1 2,2 0,1 0,2 0,4 0,1 0,1 0,1 0,1 -1,1 -1,1l-20 0c-3,-3 -4,-7 -4,-12l0 -64z"
                                />
                                <path
                                id="7"
                                class="fil4"
                                d="M6702 6415c5,0 7,2 7,5 0,3 -2,5 -5,6 -3,2 -6,3 -10,3 -5,0 -8,-2 -8,-5 0,-3 2,-5 6,-6 3,-2 7,-3 10,-3zm-17 24l0 -4c0,-1 1,-2 3,-2l19 0c1,0 2,1 2,2l0 70c0,1 0,2 0,2 0,1 1,1 1,1 2,1 2,2 2,4 0,2 0,4 0,4 0,0 -1,1 -2,1l-23 0c-1,0 -1,-1 -2,-1 0,-1 0,-2 0,-4 0,-2 1,-3 2,-3 1,-1 2,-2 2,-3l0 -61c0,-2 -1,-4 -3,-4 -1,0 -1,-1 -1,-2z"
                                />
                                <path
                                id="8"
                                class="fil4"
                                d="M6741 6441c5,-6 10,-9 17,-9 4,0 7,1 10,4 2,3 3,6 3,11l0 58c0,2 1,3 2,3 0,1 1,2 1,5 0,2 0,3 -1,3 0,0 -1,1 -1,1l-18 0c-2,-2 -3,-5 -3,-9l0 -58c0,-3 -2,-5 -4,-5 -2,0 -4,1 -6,3l0 57c0,2 1,3 2,4 1,0 1,1 1,2l0 4c0,1 -1,2 -3,2l-21 0c-1,0 -2,0 -2,-1 -1,0 -1,-1 -1,-2l0 -2c0,-2 1,-2 1,-3 1,-1 2,-1 2,-2 1,0 1,-2 1,-4l0 -60c0,-1 -1,-2 -2,-3 -1,0 -2,-1 -2,-2l0 -3c0,-1 1,-2 2,-2l20 0c1,0 2,0 2,0 0,1 0,1 0,2l0 6z"
                                />
                                <path
                                id="9"
                                class="fil4"
                                d="M6814 6433c1,-1 2,-2 2,-3 0,-1 -1,-2 -2,-3 -3,-2 -4,-3 -4,-5 0,-4 3,-6 8,-6 3,0 6,1 7,2 2,2 2,3 2,5 0,4 -2,8 -8,13 9,6 14,15 14,26 0,10 -3,17 -8,23 -5,5 -11,8 -18,8 -2,0 -5,0 -7,-1 -1,0 -2,-1 -3,-1 -1,0 -3,1 -4,2 -2,1 -2,2 -2,3 0,2 2,3 6,3l17 0c6,0 11,1 15,4 3,2 5,6 5,12 0,11 -9,17 -29,17 -8,0 -14,-1 -18,-2 -5,-2 -7,-4 -7,-8 0,-1 0,-3 1,-4 1,-1 3,-2 5,-3 0,0 1,0 2,-1 -6,-2 -9,-6 -9,-12 0,-6 4,-11 12,-14 -7,-6 -11,-14 -11,-25 0,-9 2,-16 8,-22 5,-6 11,-9 18,-9 2,0 5,0 8,1zm-3 15c0,-5 -2,-8 -5,-8 -1,0 -2,1 -3,3 -1,2 -1,4 -1,5l0 31c0,2 0,3 1,4 1,1 2,2 3,2 2,0 3,-1 4,-2 0,-1 1,-3 1,-5l0 -30zm-15 68c-3,1 -4,3 -4,4 0,2 1,3 2,4 2,1 6,1 12,1 11,0 16,-2 16,-5 0,-2 -2,-3 -5,-3l-17 0c-2,0 -3,-1 -4,-1z"
                                />
                                <path
                                id="10"
                                class="fil4"
                                d="M6488 6632l0 20c0,3 1,4 3,5 1,0 2,1 2,2 1,0 1,1 1,3 0,2 0,3 -1,3 0,1 -1,1 -2,1l-28 0c-2,0 -2,-2 -2,-4 0,-2 0,-3 0,-4 0,0 1,-1 2,-1 1,-1 2,-1 2,-1 0,-1 0,-1 0,-2l0 -74c0,-2 -1,-4 -3,-5 -1,0 -1,-1 -1,-2l-1 -3c0,-1 1,-2 1,-3 0,0 1,0 2,0l31 0c9,0 17,3 22,8 5,6 8,14 8,24 0,6 -1,11 -3,16 -1,4 -3,8 -6,10 -2,2 -5,4 -8,5 -4,1 -7,2 -11,2l-8 0zm0 -58l0 51 5 0c1,0 2,-1 4,-3 1,-1 1,-4 1,-8l0 -30c0,-7 -2,-10 -7,-10l-3 0z"
                                />
                                <path
                                id="11"
                                class="fil4"
                                d="M6556 6581c8,0 14,4 20,10 5,7 7,18 7,31 0,15 -2,26 -8,33 -5,8 -11,12 -19,12 -6,0 -10,-2 -14,-6 -4,-3 -7,-8 -9,-13 -3,-6 -4,-14 -4,-24 0,-14 3,-25 8,-32 5,-7 11,-11 19,-11zm5 15c0,-5 -2,-7 -5,-7 -3,0 -4,3 -4,9l0 51c0,6 1,9 4,9 3,0 5,-3 5,-9l0 -53z"
                                />
                                <path
                                id="12"
                                class="fil4"
                                d="M6606 6565c5,0 7,1 7,4 0,3 -1,5 -4,6 -3,2 -7,3 -11,3 -5,0 -7,-2 -7,-5 0,-3 1,-5 5,-6 4,-2 7,-2 10,-2zm-16 23l0 -4c0,-1 0,-2 2,-2l19 0c2,0 2,1 2,2l0 70c0,1 0,2 1,2 0,1 0,1 1,1 1,1 2,2 2,4 0,2 0,4 -1,4 0,0 0,1 -1,1l-24 0c-1,0 -1,-1 -1,-1 0,0 0,-2 0,-3 0,-3 0,-4 1,-4 1,-1 2,-2 2,-3l0 -61c0,-2 -1,-4 -2,-4 -1,0 -1,-1 -1,-2z"
                                />
                                <path
                                id="13"
                                class="fil4"
                                d="M6645 6590c5,-6 11,-9 17,-9 4,0 8,1 10,4 2,3 3,6 3,11l0 58c0,2 1,3 2,3 1,1 1,2 1,5 0,2 0,3 0,3 0,1 -1,1 -2,1l-17 0c-3,-2 -4,-5 -4,-8l0 -59c0,-3 -1,-5 -4,-5 -2,0 -4,1 -6,3l0 57c0,2 1,3 3,4 0,0 1,1 1,2l0 4c0,1 -1,2 -3,2l-22 0c-1,0 -2,0 -2,-1 0,0 0,-1 0,-2l0 -2c0,-2 0,-2 1,-3 1,-1 1,-1 2,-2 0,0 0,-2 0,-4l0 -60c0,-1 -1,-2 -2,-3 -1,0 -1,-1 -1,-2l0 -3c0,-1 0,-2 2,-2l20 0c0,0 1,0 1,0 0,1 0,1 0,2l0 6z"
                                />
                                <path
                                id="14"
                                class="fil4"
                                d="M6686 6590l-2 0c-1,0 -1,0 -1,0 0,0 -1,0 -1,-1l0 -5c0,0 1,-1 1,-1 0,0 0,-1 1,-1 3,0 6,-2 9,-5 3,-2 5,-5 6,-9 0,-1 0,-2 0,-2 1,0 1,0 2,0l4 0c1,0 2,1 2,2l0 14 4 0c1,0 2,1 2,2l0 4c0,2 -1,2 -2,2l-4 0 0 64c0,2 1,4 3,5 1,0 1,1 1,1 1,1 1,2 1,4 0,1 0,1 0,2 0,0 -1,0 -2,0l-19 0c-3,-3 -5,-7 -5,-12l0 -64z"
                                />
                                <g id="_1585383506272">
                                <g>
                                    <path
                                    class="fil14"
                                    d="M7343 5259c2,-6 -4,-21 -4,-29 0,3 3,7 4,10 6,12 15,7 14,-1 -1,-3 -4,-8 -5,-11 -3,-6 -16,-36 -20,-38 -3,-2 -24,-1 -29,-1 -4,0 -6,3 -8,6l-14 30c-3,8 -9,14 -4,21 2,1 4,1 7,0 5,-2 5,-9 9,-14 0,6 -7,22 -4,26 2,2 5,2 8,2 4,17 -6,46 8,47 10,0 8,-11 8,-20 0,-8 -1,-20 0,-27 8,0 6,-1 6,8l0 29c0,6 1,8 5,9 18,5 7,-29 11,-46 3,0 5,0 8,-1z"
                                    />
                                    <path
                                    class="fil14"
                                    d="M7424 5255c0,13 0,25 0,38 0,7 -1,12 6,13 6,2 9,-2 9,-8 1,-16 -1,-67 1,-76 0,2 9,21 11,23 3,3 9,3 10,-2 2,-4 -1,-9 -3,-12 -4,-8 -7,-15 -11,-23 -5,-12 -7,-19 -15,-19 -31,0 -28,-2 -34,11l-14 31c-1,1 -11,18 3,16 5,-1 6,-5 8,-10 1,-3 5,-13 7,-15 2,24 -1,52 0,76 1,6 4,10 10,8 7,-1 6,-6 6,-14 0,-12 0,-25 0,-37l6 0z"
                                    />
                                    <path
                                    class="fil14"
                                    d="M7363 5289c0,10 11,9 11,1l0 -116c0,-9 -11,-8 -11,0l0 115z"
                                    />
                                    <path
                                    class="fil14"
                                    d="M7421 5186c20,0 19,-29 0,-29 -20,0 -20,29 0,29z"
                                    />
                                    <path
                                    class="fil14"
                                    d="M7316 5186c19,0 20,-28 1,-29 -20,-1 -22,29 -1,29z"
                                    />
                                </g>
                                <path
                                    class="fil4"
                                    d="M7290 5136l0 -24 11 0c2,0 4,0 5,1 2,0 2,1 3,2 1,1 1,2 1,4 0,2 0,3 -1,4 -1,2 -3,2 -5,3 1,0 2,1 2,2 1,0 2,2 3,4l3 4 -6 0 -3 -5c-2,-2 -2,-3 -3,-3 0,-1 -1,-1 -1,-1 -1,-1 -2,-1 -3,-1l-1 0 0 10 -5 0zm5 -14l4 0c2,0 4,0 4,0 1,0 1,-1 2,-1 0,-1 0,-1 0,-2 0,-1 0,-1 -1,-2 0,0 -1,-1 -1,-1 -1,0 -2,0 -4,0l-4 0 0 6z"
                                />
                                <polygon
                                    id="1"
                                    class="fil4"
                                    points="7315,5136 7315,5112 7333,5112 7333,5116 7320,5116 7320,5122 7332,5122 7332,5126 7320,5126 7320,5132 7334,5132 7334,5136 "
                                />
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M7337 5129l4 -1c1,2 1,3 2,4 1,0 2,1 4,1 1,0 2,-1 3,-1 1,-1 2,-2 2,-3 0,0 -1,-1 -1,-1 0,-1 -1,-1 -2,-1 0,0 -2,-1 -4,-1 -2,-1 -4,-2 -5,-3 -2,-1 -3,-3 -3,-5 0,-1 1,-2 1,-3 1,-1 2,-2 4,-3 1,0 2,-1 4,-1 3,0 6,1 7,3 2,1 3,3 3,5l-5 0c0,-1 -1,-2 -2,-3 0,0 -1,0 -3,0 -1,0 -2,0 -3,1 -1,0 -1,0 -1,1 0,1 0,1 1,2 1,0 2,1 4,1 3,1 5,1 6,2 1,1 2,1 2,2 1,1 1,3 1,4 0,2 0,3 -1,4 0,2 -2,2 -3,3 -1,1 -3,1 -5,1 -3,0 -6,-1 -8,-2 -1,-2 -2,-4 -2,-6z"
                                />
                                <polygon
                                    id="3"
                                    class="fil4"
                                    points="7366,5136 7366,5116 7359,5116 7359,5112 7378,5112 7378,5116 7371,5116 7371,5136 "
                                />
                                <path
                                    id="4"
                                    class="fil4"
                                    d="M7382 5136l0 -24 10 0c3,0 5,0 6,1 1,0 2,1 3,2 0,1 1,2 1,4 0,2 -1,3 -2,4 -1,2 -3,2 -5,3 1,0 2,1 3,2 1,0 2,2 3,4l3 4 -6 0 -4 -5c-1,-2 -2,-3 -2,-3 -1,-1 -1,-1 -2,-1 0,-1 -1,-1 -2,-1l-1 0 0 10 -5 0zm5 -14l3 0c3,0 4,0 5,0 0,0 1,-1 1,-1 0,-1 1,-1 1,-2 0,-1 -1,-1 -1,-2 0,0 -1,-1 -2,-1 0,0 -2,0 -4,0l-3 0 0 6z"
                                />
                                <path
                                    id="5"
                                    class="fil4"
                                    d="M7405 5124c0,-2 1,-4 2,-6 0,-1 1,-2 2,-3 1,-1 2,-2 3,-3 2,0 3,-1 5,-1 4,0 7,2 9,4 2,2 3,5 3,9 0,4 -1,7 -3,10 -2,2 -5,3 -9,3 -3,0 -6,-1 -8,-3 -3,-3 -4,-6 -4,-10zm6 0c0,3 0,5 1,7 2,1 3,2 5,2 2,0 4,-1 5,-2 1,-2 2,-4 2,-7 0,-3 0,-5 -2,-6 -1,-2 -3,-2 -5,-2 -2,0 -3,0 -5,2 -1,1 -1,3 -1,6z"
                                />
                                <path
                                    id="6"
                                    class="fil4"
                                    d="M7432 5124c0,-2 0,-4 1,-6 1,-1 2,-2 2,-3 1,-1 3,-2 4,-3 1,0 3,-1 5,-1 4,0 6,2 9,4 2,2 3,5 3,9 0,4 -1,7 -3,10 -2,2 -5,3 -9,3 -4,0 -7,-1 -9,-3 -2,-3 -3,-6 -3,-10zm5 0c0,3 1,5 2,7 1,1 3,2 5,2 2,0 4,-1 5,-2 1,-2 2,-4 2,-7 0,-3 -1,-5 -2,-6 -1,-2 -3,-2 -5,-2 -2,0 -4,0 -5,2 -1,1 -2,3 -2,6z"
                                />
                                <polygon
                                    id="7"
                                    class="fil4"
                                    points="7460,5136 7460,5112 7467,5112 7472,5129 7476,5112 7483,5112 7483,5136 7479,5136 7479,5117 7474,5136 7469,5136 7464,5117 7464,5136 "
                                />
                                </g>
                                <g id="_1585383503104">
                                <g>
                                    <path
                                    class="fil14"
                                    d="M7344 6498c2,-7 -4,-21 -4,-29 0,3 3,7 4,10 6,12 16,7 14,-2 -1,-2 -4,-7 -5,-10 -3,-6 -16,-36 -20,-38 -3,-2 -23,-1 -28,-1 -5,0 -7,2 -9,6l-14 30c-3,8 -9,14 -4,21 2,1 4,1 7,0 5,-2 5,-9 9,-14 0,6 -7,22 -4,26 3,2 5,1 8,1 4,17 -6,47 8,48 10,0 8,-11 8,-20 0,-8 -1,-20 0,-28 8,0 6,0 6,8l0 30c0,5 1,8 5,9 18,5 7,-29 11,-47 3,0 5,1 8,0z"
                                    />
                                    <path
                                    class="fil14"
                                    d="M7425 6494c0,12 0,25 0,38 0,7 -1,12 6,13 6,2 9,-3 9,-8 1,-16 -1,-67 1,-76 0,2 9,21 11,23 3,3 9,3 10,-2 2,-4 -1,-9 -3,-12 -4,-8 -7,-16 -11,-24 -5,-11 -7,-18 -15,-18 -31,0 -28,-3 -34,11l-14 30c-1,2 -11,19 3,16 5,-1 6,-4 8,-9 1,-3 6,-13 7,-15 2,24 -1,52 0,76 1,6 4,10 10,8 7,-1 6,-7 6,-14 0,-12 0,-25 0,-38l6 1z"
                                    />
                                    <path
                                    class="fil14"
                                    d="M7365 6528c0,10 10,9 10,1l0 -116c0,-9 -10,-8 -10,0l0 115z"
                                    />
                                    <path
                                    class="fil14"
                                    d="M7422 6425c20,0 19,-29 0,-29 -20,0 -20,29 0,29z"
                                    />
                                    <path
                                    class="fil14"
                                    d="M7317 6425c20,0 20,-28 1,-29 -20,-1 -21,29 -1,29z"
                                    />
                                </g>
                                <path
                                    class="fil4"
                                    d="M7291 6375l0 -24 11 0c2,0 4,0 5,0 2,1 3,2 3,3 1,1 1,2 1,4 0,1 0,3 -1,4 -1,1 -3,2 -5,2 1,1 2,2 3,3 0,0 1,2 2,4l3 4 -6 0 -3 -5c-1,-2 -2,-3 -3,-4 0,0 -1,0 -1,-1 -1,0 -2,0 -3,0l-1 0 0 10 -5 0zm5 -14l4 0c2,0 4,0 4,0 1,0 1,-1 2,-1 0,-1 0,-1 0,-2 0,-1 0,-2 0,-2 -1,-1 -1,-1 -2,-1 -1,0 -2,0 -4,0l-4 0 0 6z"
                                />
                                <polygon
                                    id="1"
                                    class="fil4"
                                    points="7316,6375 7316,6351 7334,6351 7334,6355 7321,6355 7321,6360 7333,6360 7333,6365 7321,6365 7321,6371 7335,6371 7335,6375 "
                                />
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M7338 6367l4 0c1,1 1,3 2,3 1,1 2,2 4,2 1,0 3,-1 3,-1 1,-1 2,-2 2,-3 0,0 -1,-1 -1,-1 0,-1 -1,-1 -2,-1 0,-1 -2,-1 -4,-1 -2,-1 -4,-2 -5,-3 -2,-1 -2,-3 -2,-5 0,-1 0,-2 1,-3 0,-1 1,-2 3,-3 1,0 3,-1 4,-1 4,0 6,1 7,2 2,2 3,4 3,6l-5 0c0,-1 -1,-2 -2,-3 0,0 -1,-1 -3,-1 -1,0 -2,1 -3,1 0,1 -1,1 -1,2 0,0 0,1 1,1 1,1 2,1 5,2 2,1 4,1 5,2 1,0 2,1 3,2 0,1 1,3 1,4 0,2 -1,3 -2,4 0,1 -2,2 -3,3 -1,0 -3,1 -5,1 -3,0 -6,-1 -7,-2 -2,-2 -3,-4 -3,-7z"
                                />
                                <polygon
                                    id="3"
                                    class="fil4"
                                    points="7367,6375 7367,6355 7360,6355 7360,6351 7379,6351 7379,6355 7372,6355 7372,6375 "
                                />
                                <path
                                    id="4"
                                    class="fil4"
                                    d="M7383 6375l0 -24 10 0c3,0 5,0 6,0 1,1 2,2 3,3 0,1 1,2 1,4 0,1 -1,3 -2,4 -1,1 -2,2 -5,2 1,1 2,2 3,3 1,0 2,2 3,4l3 4 -6 0 -4 -5c-1,-2 -2,-3 -2,-4 -1,0 -1,0 -2,-1 0,0 -1,0 -2,0l-1 0 0 10 -5 0zm5 -14l3 0c3,0 4,0 5,0 0,0 1,-1 1,-1 1,-1 1,-1 1,-2 0,-1 -1,-2 -1,-2 0,-1 -1,-1 -2,-1 0,0 -1,0 -3,0l-4 0 0 6z"
                                />
                                <path
                                    id="5"
                                    class="fil4"
                                    d="M7406 6363c0,-2 1,-4 2,-6 0,-1 1,-3 2,-4 1,0 2,-1 3,-2 2,0 3,-1 5,-1 4,0 7,1 9,4 2,2 3,5 3,9 0,4 -1,7 -3,9 -2,3 -5,4 -9,4 -3,0 -6,-1 -8,-4 -2,-2 -4,-5 -4,-9zm6 0c0,3 0,5 2,6 1,2 2,3 4,3 2,0 4,-1 5,-3 2,-1 2,-3 2,-6 0,-3 0,-5 -2,-6 -1,-2 -3,-2 -5,-2 -2,0 -3,0 -5,2 -1,1 -1,3 -1,6z"
                                />
                                <path
                                    id="6"
                                    class="fil4"
                                    d="M7433 6363c0,-2 1,-4 1,-6 1,-1 2,-3 3,-4 1,0 2,-1 3,-2 1,0 3,-1 5,-1 4,0 7,1 9,4 2,2 3,5 3,9 0,4 -1,7 -3,9 -2,3 -5,4 -9,4 -4,0 -6,-1 -9,-4 -2,-2 -3,-5 -3,-9zm5 0c0,3 1,5 2,6 1,2 3,3 5,3 2,0 4,-1 5,-3 1,-1 2,-3 2,-6 0,-3 -1,-5 -2,-6 -1,-2 -3,-2 -5,-2 -2,0 -4,0 -5,2 -1,1 -2,3 -2,6z"
                                />
                                <polygon
                                    id="7"
                                    class="fil4"
                                    points="7461,6375 7461,6351 7468,6351 7473,6368 7477,6351 7484,6351 7484,6375 7480,6375 7480,6356 7475,6375 7470,6375 7465,6356 7465,6375 "
                                />
                                </g>
                                <path
                                class="fil3"
                                d="M7481 6937c0,-27 16,-49 31,-59 25,-16 48,-4 62,13 29,37 20,104 -29,117l6 105c14,4 29,5 45,4 17,-1 28,-4 42,-7l5 -94c-8,-4 -20,-6 -29,-19 -6,-9 -4,-28 -3,-42 1,-28 6,-57 8,-85l10 0 0 105 10 0 0 -105 10 0 0 102c0,3 0,3 3,3 7,0 7,1 7,-3l0 -102 11 0 0 102c0,5 3,3 9,3 2,-25 1,-77 1,-105 9,0 7,-1 8,12l4 39c2,19 4,37 4,56 0,24 -11,31 -33,39l4 80c11,-3 30,-22 37,-29 11,-10 19,-25 27,-41 32,-64 8,-148 -48,-190 -95,-70 -226,-15 -248,91 -10,53 3,101 38,140 12,14 30,26 48,35l5 -94c-7,-3 -14,-5 -19,-9 -18,-14 -26,-39 -26,-62z"
                                />
                                <path
                                class="fil3"
                                d="M7489 4679c0,-25 15,-46 29,-55 23,-15 44,-3 57,12 27,34 18,96 -26,108l5 98c13,3 27,4 41,3 16,0 26,-3 40,-6l4 -87c-7,-4 -18,-6 -27,-18 -5,-8 -3,-26 -3,-38 1,-27 5,-53 8,-80l9 1 0 97 9 0 0 -97 9 0 0 94c0,3 0,3 4,3 6,0 5,0 5,-3l0 -94 11 0 0 94c0,5 3,3 9,3 1,-23 0,-72 0,-97 8,0 7,-1 8,11l4 36c1,17 3,34 3,51 0,23 -11,29 -31,37l4 74c10,-3 28,-20 35,-27 10,-10 17,-23 24,-38 30,-59 8,-136 -45,-175 -87,-65 -208,-14 -228,84 -10,48 2,93 35,129 11,13 28,24 44,33l5 -88c-7,-2 -13,-4 -18,-8 -17,-13 -24,-36 -24,-57z"
                                />
                                <g id="_1585383499936">
                                <rect class="d_block block_svg_5" data-set="false" id="b43" x="3963" y="6306" width="522" height="639" />
                                <rect class="d_block block_svg_5" data-set="false" id="b44" x="4485" y="6306" width="235" height="210" />
                                <rect class="d_block block_svg_5" data-set="false" id="b45" x="4485" y="6519" width="235" height="210" />
                                <rect class="d_block block_svg_5" data-set="false" id="b46" x="4485" y="6732" width="235" height="210" />
                                <path
                                    class="fil4"
                                    d="M4154 6595c11,4 19,9 23,15 5,6 7,14 7,24 0,16 -4,28 -12,35 -8,8 -20,12 -37,12l-46 0c-2,0 -3,-1 -3,-3l0 -5c0,-2 1,-3 3,-4 3,-2 5,-4 5,-7l0 -113c0,-2 0,-3 -1,-4 0,0 -2,-1 -4,-2 -1,-1 -2,-1 -2,-2 -1,-1 -1,-3 -1,-5 0,-3 1,-4 1,-5 1,-1 2,-1 4,-1l51 0c13,0 22,3 29,9 6,6 10,14 10,24 0,8 -3,15 -8,21 -5,5 -12,9 -19,11zm-25 -55l0 49 5 0c3,0 6,0 7,-2 2,-2 3,-5 3,-9 1,-5 1,-10 1,-16 0,-9 -1,-15 -3,-18 -1,-2 -4,-4 -8,-4l-5 0zm0 60l0 70c6,0 10,0 12,-2 2,-2 3,-5 3,-9 0,-5 0,-13 0,-24 0,-2 0,-7 0,-15 0,-8 0,-13 -1,-15 0,-1 -1,-2 -3,-3 -1,-1 -3,-2 -6,-2l-5 0z"
                                />
                                <path id="1" class="fil4" d="M4266 6627l8 0c2,0 4,0 4,1 1,1 1,2 1,4l0 6c0,1 0,2 0,3 -1,0 -2,1 -4,1l-9 0 0 17c0,5 2,8 6,10 2,1 3,2 3,5l0 4c0,1 -1,2 -1,3 -1,0 -2,0 -4,0l-39 0c-2,0 -3,0 -4,-1 0,-1 0,-3 0,-6 0,-3 1,-4 3,-5 2,-2 3,-4 3,-6l0 -21 -37 0c-2,0 -3,-1 -4,-1 0,0 0,-2 0,-3l0 -11c0,-1 0,-2 0,-3 0,0 2,-3 4,-7l53 -84c1,-2 2,-3 3,-3 2,-1 4,-1 8,-1 3,0 5,0 6,0 0,1 0,2 0,4l0 94zm-33 -46l-29 46 29 0 0 -46z"/>
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M4338 6600c23,6 34,19 34,39 0,9 -2,16 -6,23 -5,7 -10,12 -17,15 -8,4 -15,6 -24,6 -10,0 -19,-4 -26,-10 -7,-7 -10,-15 -10,-24 0,-4 1,-8 4,-12 2,-3 5,-4 10,-4 4,0 7,1 9,4 2,3 4,6 4,10 0,2 -1,5 -2,9 0,2 0,3 0,5 0,2 1,5 2,7 2,2 5,3 8,3 4,0 7,-2 8,-5 2,-4 3,-9 3,-16 0,-2 0,-4 0,-6l-1 -23c-1,-5 -2,-8 -5,-10 -2,-2 -4,-3 -6,-4 -3,0 -6,-1 -12,-1l-2 0c-2,0 -3,0 -3,-2l-1 -4c0,-1 0,-1 0,-2 0,-3 2,-4 5,-4 7,0 12,-1 15,-2 3,-1 5,-3 6,-5 1,-3 2,-8 2,-17 0,-12 -1,-20 -2,-24 -1,-4 -4,-6 -8,-6 -2,0 -4,1 -6,3 -2,1 -3,3 -3,6 0,1 0,4 1,7 1,4 1,7 1,10 0,3 -1,6 -3,8 -3,2 -6,3 -9,3 -4,0 -8,-1 -10,-5 -2,-3 -3,-7 -3,-12 0,-9 3,-16 10,-23 6,-6 15,-9 27,-9 13,0 23,4 30,12 7,8 10,16 10,26 0,8 -2,14 -7,20 -4,6 -11,10 -20,13l-3 1z"
                                />
                                <path
                                    class="fil4"
                                    d="M4571 6403c5,1 9,4 11,7 2,2 3,6 3,11 0,7 -2,13 -6,17 -3,3 -9,5 -17,5l-21 0c-1,0 -2,0 -2,-1l0 -3c0,-1 1,-1 2,-2 1,0 2,-2 2,-3l0 -53c0,-1 0,-1 0,-2 -1,0 -1,0 -2,-1 -1,0 -1,0 -1,-1 -1,0 -1,-1 -1,-2 0,-1 1,-2 1,-2 0,-1 1,-1 1,-1l25 0c5,0 10,2 13,5 3,3 5,6 5,11 0,4 -2,7 -4,9 -3,3 -6,5 -9,6zm-12 -26l0 23 3 0c1,0 2,0 3,-1 1,-1 1,-2 2,-4 0,-2 0,-5 0,-8 0,-4 -1,-7 -1,-8 -1,-1 -2,-2 -4,-2l-3 0zm0 28l0 33c3,0 5,0 6,-1 1,-1 1,-2 1,-5 1,-2 1,-5 1,-11 0,-1 0,-3 0,-7 -1,-3 -1,-6 -1,-6 0,-1 -1,-2 -1,-2 -1,-1 -2,-1 -3,-1l-3 0z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M4624 6418l3 0c1,0 2,0 2,0 0,0 1,1 1,2l0 3c0,0 0,1 -1,1 0,0 0,1 -1,1l-4 0 0 8c0,2 0,3 2,4 1,1 1,1 1,3l0 1c0,1 0,2 0,2 0,0 -1,0 -1,0l-19 0c-1,0 -1,0 -2,0 0,-1 0,-2 0,-4 0,-1 1,-1 1,-2 2,-1 2,-1 2,-3l0 -9 -17 0c-1,0 -2,-1 -2,-1 0,0 0,-1 0,-1l0 -5c0,-1 0,-1 0,-2 0,0 1,-1 2,-3l24 -39c1,-1 1,-2 2,-2 1,0 2,0 4,0 1,0 2,0 2,0 1,0 1,1 1,2l0 44zm-16 -22l-13 22 13 0 0 -22z"
                                />
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M4668 6418l3 0c1,0 2,0 2,0 1,0 1,1 1,2l0 3c0,0 0,1 -1,1 0,0 0,1 -1,1l-4 0 0 8c0,2 0,3 2,4 1,1 2,1 2,3l0 1c0,1 -1,2 -1,2 0,0 -1,0 -1,0l-19 0c-1,0 -1,0 -2,0 0,-1 0,-2 0,-4 0,-1 1,-1 1,-2 2,-1 2,-1 2,-3l0 -9 -17 0c-1,0 -2,-1 -2,-1 0,0 0,-1 0,-1l0 -5c0,-1 0,-1 0,-2 0,0 1,-1 2,-3l24 -39c1,-1 1,-2 2,-2 1,0 2,0 4,0 1,0 2,0 2,0 1,0 1,1 1,2l0 44zm-16 -22l-13 22 13 0 0 -22z"
                                />
                                <path
                                    class="fil4"
                                    d="M4571 6616c5,2 9,4 11,7 2,3 3,7 3,11 0,8 -2,13 -6,17 -3,4 -9,5 -17,5l-21 0c-1,0 -2,0 -2,-1l0 -3c0,0 1,-1 2,-1 1,-1 2,-2 2,-4l0 -53c0,0 0,-1 0,-1 -1,0 -1,-1 -2,-1 -1,-1 -1,-1 -1,-1 -1,-1 -1,-1 -1,-3 0,-1 1,-1 1,-2 0,0 1,0 1,0l25 0c5,0 10,1 13,4 3,3 5,7 5,11 0,4 -2,7 -4,10 -3,2 -6,4 -9,5zm-12 -25l0 23 3 0c1,0 2,-1 3,-2 1,-1 1,-2 2,-4 0,-2 0,-4 0,-7 0,-5 -1,-7 -1,-9 -1,-1 -2,-1 -4,-1l-3 0zm0 28l0 32c3,0 5,0 6,-1 1,0 1,-2 1,-4 1,-2 1,-6 1,-11 0,-1 0,-3 0,-7 -1,-4 -1,-6 -1,-7 0,-1 -1,-1 -1,-2 -1,0 -2,0 -3,0l-3 0z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M4624 6631l3 0c1,0 2,0 2,1 0,0 1,1 1,1l0 3c0,1 0,1 -1,2 0,0 0,0 -1,0l-4 0 0 8c0,2 0,4 2,5 1,0 1,1 1,2l0 2c0,1 0,1 0,1 0,0 -1,0 -1,0l-19 0c-1,0 -1,0 -2,0 0,0 0,-1 0,-3 0,-1 1,-2 1,-2 2,-1 2,-2 2,-3l0 -10 -17 0c-1,0 -2,0 -2,0 0,-1 0,-1 0,-2l0 -5c0,0 0,-1 0,-1 0,0 1,-2 2,-3l24 -40c1,-1 1,-1 2,-1 1,-1 2,-1 4,-1 1,0 2,0 2,1 1,0 1,0 1,1l0 44zm-16 -21l-13 21 13 0 0 -21z"
                                />
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M4639 6586l21 0c1,0 2,0 2,0 1,-1 1,-1 1,-1 0,0 1,0 2,0 1,0 2,0 2,0 0,0 0,0 0,1 0,0 0,1 0,2l0 9c-1,1 -1,1 -1,2 0,0 -1,0 -2,0l-20 0 -1 13c3,-1 6,-2 10,-2 6,0 10,2 14,6 4,4 5,10 5,17 0,7 -2,13 -6,17 -4,5 -9,7 -16,7 -5,0 -9,-2 -12,-5 -3,-3 -4,-7 -4,-10 0,-2 0,-4 1,-6 2,-1 3,-2 5,-2 2,0 3,1 4,2 1,1 2,3 2,5 0,1 0,2 0,3 -1,1 -1,3 -1,3 0,1 0,2 1,3 1,1 2,1 4,1 1,0 2,0 3,-1 1,0 2,-1 2,-3 0,-1 1,-4 1,-8l-1 -7c0,-7 0,-11 -1,-13 -1,-2 -2,-3 -5,-3 -3,0 -5,2 -6,6 -1,1 -1,1 -1,2 0,0 -1,0 -2,0l-2 0c-1,0 -1,0 -1,-1 0,0 0,-1 0,-1l2 -36z"
                                />
                                <path
                                    class="fil4"
                                    d="M4571 6829c5,2 9,5 11,7 2,3 3,7 3,12 0,7 -2,13 -6,16 -3,4 -9,6 -17,6l-21 0c-1,0 -2,-1 -2,-2l0 -2c0,-1 1,-1 2,-2 1,-1 2,-2 2,-3l0 -53c0,-1 0,-1 0,-2 -1,0 -1,0 -2,-1 -1,0 -1,0 -1,-1 -1,0 -1,-1 -1,-2 0,-1 1,-2 1,-2 0,-1 1,-1 1,-1l25 0c5,0 10,2 13,4 3,3 5,7 5,12 0,4 -2,7 -4,9 -3,3 -6,5 -9,5zm-12 -25l0 23 3 0c1,0 2,0 3,-1 1,-1 1,-3 2,-5 0,-1 0,-4 0,-7 0,-4 -1,-7 -1,-8 -1,-1 -2,-2 -4,-2l-3 0zm0 28l0 33c3,0 5,-1 6,-1 1,-1 1,-2 1,-5 1,-2 1,-5 1,-11 0,-1 0,-3 0,-7 -1,-4 -1,-6 -1,-7 0,0 -1,-1 -1,-1 -1,-1 -2,-1 -3,-1l-3 0z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M4624 6845l3 0c1,0 2,0 2,0 0,0 1,1 1,2l0 3c0,0 0,1 -1,1 0,0 0,0 -1,0l-4 0 0 9c0,2 0,3 2,4 1,0 1,1 1,2l0 2c0,1 0,1 0,2 0,0 -1,0 -1,0l-19 0c-1,0 -1,0 -2,-1 0,0 0,-1 0,-3 0,-1 1,-1 1,-2 2,-1 2,-2 2,-3l0 -10 -17 0c-1,0 -2,0 -2,0 0,0 0,-1 0,-1l0 -5c0,-1 0,-1 0,-2 0,0 1,-1 2,-3l24 -39c1,-1 1,-2 2,-2 1,0 2,0 4,0 1,0 2,0 2,0 1,0 1,1 1,2l0 44zm-16 -22l-13 22 13 0 0 -22z"
                                />
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M4650 6823c2,-3 5,-5 8,-5 4,0 8,2 11,6 3,4 4,10 4,18 0,8 -1,15 -5,21 -4,5 -9,8 -15,8 -4,0 -7,-2 -10,-4 -3,-2 -6,-5 -7,-10 -2,-5 -3,-12 -3,-19 0,-10 1,-17 4,-23 3,-6 6,-10 11,-13 5,-2 11,-3 16,-3 2,0 3,0 3,0 1,0 1,1 1,1 0,2 0,4 0,4 0,0 -1,1 -2,1 -3,0 -6,0 -9,2 -2,1 -5,3 -6,5 -1,2 -1,6 -1,11zm6 6c0,-1 0,-2 0,-2 -1,-1 -2,-1 -3,-1 -2,0 -3,1 -3,5l0 31c0,1 0,1 1,2 1,1 1,1 2,1 1,0 2,-1 3,-1 0,-1 0,-3 0,-6l0 -29z"
                                />
                                </g>
                                <g id="_1585383496608">
                                <rect class="d_block block_svg_5" data-set="false" id="b47" x="4911" y="6304" width="544" height="471" />
                                <path
                                    class="fil4"
                                    d="M5110 6535c11,4 18,8 23,13 4,6 6,13 6,22 0,14 -4,25 -12,32 -7,7 -19,10 -35,10l-43 0c-2,0 -3,-1 -3,-2l0 -5c0,-2 1,-3 2,-4 4,-1 5,-3 5,-6l0 -101c0,-2 0,-3 0,-3 -1,-1 -2,-1 -5,-2 -1,-1 -2,-2 -2,-2 0,-1 0,-2 0,-5 0,-2 0,-3 1,-4 0,-1 2,-1 3,-1l49 0c12,0 21,3 27,8 7,6 10,13 10,22 0,7 -3,13 -8,18 -5,5 -11,8 -18,10zm-23 -49l0 44 4 0c3,0 6,-1 7,-2 2,-2 3,-4 3,-8 1,-4 1,-9 1,-15 0,-8 -1,-13 -3,-15 -1,-3 -4,-4 -8,-4l-4 0zm0 54l0 63c5,0 9,-1 11,-3 1,-1 3,-4 3,-8 0,-4 0,-11 0,-21 0,-2 0,-6 0,-14 0,-7 0,-11 -1,-12 0,-2 -1,-3 -3,-4 -1,-1 -3,-1 -6,-1l-4 0z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M5217 6564l8 0c2,0 3,0 4,1 0,0 1,2 1,3l0 5c0,2 -1,3 -1,3 0,1 -2,1 -3,1l-9 0 0 16c0,4 2,6 6,8 1,1 2,2 2,5l0 3c0,2 0,2 0,3 -1,0 -2,0 -4,0l-37 0c-2,0 -3,0 -4,-1 0,0 0,-2 0,-6 0,-2 1,-3 2,-4 3,-1 4,-3 4,-5l0 -19 -36 0c-2,0 -3,0 -3,-1 0,0 -1,-1 -1,-3l0 -9c0,-1 0,-2 1,-3 0,0 1,-2 4,-6l50 -75c1,-2 2,-3 3,-3 1,-1 4,-1 7,-1 3,0 5,0 6,1 0,0 0,1 0,3l0 84zm-31 -41l-28 41 28 0 0 -41z"
                                />
                                <path id="2" class="fil4" d="M5296 6504l-37 0c-3,0 -5,2 -7,5 0,2 -1,3 -2,4 0,1 -3,2 -9,2 -1,0 -2,-1 -2,-2l0 -1 2 -29c0,-2 1,-3 2,-4 0,-1 2,-1 5,-1l68 0c1,0 2,0 2,0 1,1 1,1 1,2l0 4c0,1 -1,4 -3,7 -4,7 -9,20 -14,37 -6,17 -9,35 -9,55 0,8 1,13 1,15 1,1 2,3 4,4 2,0 2,2 2,4 0,3 0,5 0,6 0,0 -1,0 -3,0l-38 0c-2,0 -3,0 -3,0 0,-1 -1,-2 -1,-5 0,-2 0,-4 1,-4 0,-1 1,-2 3,-2 1,-1 1,-2 2,-3 0,-1 0,-2 0,-5 0,-7 2,-17 6,-29 3,-12 8,-24 15,-36l14 -24z"/>
                                </g>
                                <rect class="d_block block_svg_5" data-set="false" id="b49" x="4911" y="6775" width="544" height="165" />
                                <path
                                class="fil4"
                                d="M5146 6864c5,2 9,4 11,7 2,2 4,6 4,11 0,7 -2,13 -6,16 -4,4 -10,6 -18,6l-23 0c-1,0 -1,-1 -1,-2l0 -2c0,-1 0,-2 1,-2 2,-1 2,-2 2,-3l0 -53c0,0 0,-1 0,-1 0,0 -1,-1 -2,-1 -1,-1 -1,-1 -1,-1 0,-1 0,-1 0,-3 0,-1 0,-1 0,-2 0,0 1,0 2,0l25 0c6,0 11,1 14,4 3,3 5,7 5,11 0,4 -1,7 -4,10 -2,2 -6,4 -9,5zm-12 -26l0 23 2 0c2,0 3,0 4,-1 1,-1 1,-2 1,-4 0,-2 0,-5 0,-8 0,-4 0,-6 -1,-8 -1,-1 -2,-2 -4,-2l-2 0zm0 28l0 33c2,0 4,-1 5,-1 1,-1 2,-3 2,-5 0,-2 0,-6 0,-11 0,-1 0,-3 0,-7 0,-3 0,-6 0,-6 -1,-1 -1,-2 -2,-2 -1,-1 -2,-1 -3,-1l-2 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5201 6879l4 0c1,0 2,0 2,0 0,0 1,1 1,2l0 2c0,1 -1,2 -1,2 0,0 -1,0 -2,0l-4 0 0 9c0,2 1,3 3,4 1,0 1,1 1,2l0 2c0,1 0,1 0,1 0,1 -1,1 -2,1l-19 0c-1,0 -2,-1 -2,-1 0,0 0,-1 0,-3 0,-1 0,-2 1,-2 1,-1 2,-2 2,-3l0 -10 -18 0c-1,0 -2,0 -2,0 0,0 0,-1 0,-1l-1 -5c0,-1 1,-1 1,-2 0,0 0,-1 2,-3l26 -39c0,-1 1,-1 1,-1 1,-1 2,-1 4,-1 2,0 3,0 3,1 0,0 0,0 0,1l0 44zm-16 -22l-14 22 14 0 0 -22z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M5235 6881c-2,2 -5,4 -9,4 -4,0 -7,-2 -10,-6 -4,-4 -5,-10 -5,-18 0,-4 1,-8 2,-12 1,-5 4,-8 7,-11 3,-3 7,-5 12,-5 7,0 12,3 16,8 4,5 6,13 6,25 0,14 -4,24 -10,30 -6,5 -14,8 -24,8 -2,0 -3,0 -3,0 -1,0 -1,-1 -1,-2 0,-1 0,-2 0,-3 1,0 1,0 2,-1 4,0 8,-1 10,-2 2,-1 4,-2 6,-4 1,-2 2,-5 2,-9 0,0 0,-1 -1,-2zm0 -39c0,-2 -1,-3 -3,-3 -2,0 -3,1 -3,4l0 31c0,1 0,2 1,3 0,0 1,1 2,1 1,0 2,-1 3,-2 0,-1 0,-2 0,-3l0 -31z"
                                />
                                <g id="_1585383494528">
                                <rect class="c_block block_svg_4" data-set="false" id="b33" x="4465" y="5456" width="273" height="229" />
                                <rect class="c_block block_svg_4 large" data-set="false" id="b34" x="4193" y="5688" width="546" height="466" />
                                <g>
                                    <rect
                                    class="c_block block_svg_4"
                                    data-set="false"
                                    id="b32"
                                    x="4188"
                                    y="5456"
                                    width="273"
                                    height="229"
                                    />
                                    <path
                                    class="fil4"
                                    d="M4288 5562c6,2 11,5 13,8 2,3 3,7 3,12 0,8 -2,14 -6,18 -4,4 -11,6 -20,6l-25 0c-1,0 -2,0 -2,-1l0 -3c0,-1 1,-1 2,-2 2,-1 3,-2 3,-4l0 -57c0,-1 0,-2 -1,-2 0,0 -1,-1 -2,-1 -1,-1 -1,-1 -1,-1 -1,-1 -1,-2 -1,-3 0,-1 1,-2 1,-2 0,-1 1,-1 2,-1l28 0c7,0 12,2 15,5 4,3 6,7 6,12 0,4 -2,8 -5,11 -2,2 -6,4 -10,5zm-13 -28l0 26 2 0c2,0 3,-1 4,-2 1,-1 2,-2 2,-4 0,-3 0,-5 0,-9 0,-4 0,-7 -1,-9 -1,-1 -3,-2 -5,-2l-2 0zm0 31l0 36c3,0 5,0 6,-1 1,-1 2,-3 2,-5 0,-2 0,-6 0,-12 0,-1 0,-4 0,-8 0,-4 0,-6 -1,-7 0,-1 -1,-2 -1,-2 -1,-1 -2,-1 -4,-1l-2 0z"
                                    />
                                    <path
                                    id="1"
                                    class="fil4"
                                    d="M4337 5565c12,3 19,10 19,20 0,4 -2,8 -4,12 -2,3 -5,6 -9,7 -4,2 -8,3 -13,3 -6,0 -10,-2 -14,-5 -4,-3 -5,-7 -5,-12 0,-2 0,-4 1,-6 2,-2 4,-2 6,-2 2,0 4,0 5,2 1,1 2,3 2,5 0,1 0,2 -1,5 0,0 0,1 0,2 0,1 0,3 1,4 1,1 3,1 4,1 2,0 4,-1 5,-3 1,-1 2,-4 2,-8 0,-1 0,-2 0,-2l-1 -12c-1,-3 -1,-4 -3,-5 -1,-2 -2,-2 -3,-2 -2,-1 -4,-1 -6,-1l-2 0c-1,0 -1,0 -2,-1l0 -2c0,0 0,-1 0,-1 0,-1 1,-2 3,-2 4,0 6,0 8,-1 2,-1 3,-2 3,-3 1,-1 1,-4 1,-8 0,-6 0,-10 -1,-12 0,-2 -2,-4 -4,-4 -1,0 -2,1 -3,2 -1,0 -2,2 -2,3 0,1 0,2 1,3 0,3 0,4 0,5 0,2 0,4 -2,5 -1,1 -3,1 -4,1 -3,0 -5,0 -6,-2 -1,-2 -2,-4 -2,-7 0,-4 2,-8 6,-11 3,-3 8,-5 15,-5 7,0 12,2 16,6 4,4 6,9 6,14 0,3 -2,7 -4,10 -3,3 -6,5 -11,6l-2 1z"
                                    />
                                    <path
                                    id="2"
                                    class="fil4"
                                    d="M4371 5592l25 0c1,0 2,0 3,-1 1,-1 1,-3 2,-5 0,-1 0,-1 1,-2 0,0 1,0 2,0 3,0 4,0 4,1 0,0 0,1 -1,1 0,1 0,3 -1,6 0,4 -1,7 -1,10 -1,2 -1,4 -2,4 0,0 -1,0 -2,0l-40 0 0 -11c0,-1 1,-3 4,-6 1,-1 5,-5 10,-11 5,-6 8,-11 10,-15 1,-4 2,-9 2,-15 0,-6 0,-9 -1,-11 -2,-1 -3,-2 -5,-2 -2,0 -3,0 -4,1 -1,1 -1,2 -1,3 0,1 0,2 0,3 0,2 0,3 0,4 0,3 0,6 -2,7 -1,2 -3,3 -5,3 -3,0 -4,-1 -6,-3 -1,-2 -2,-4 -2,-6 0,-5 2,-10 6,-13 4,-4 10,-5 16,-5 7,0 13,2 17,6 5,4 7,9 7,16 0,3 -1,7 -2,10 -2,3 -4,6 -7,9 -3,2 -7,5 -12,9 -7,5 -12,10 -15,13z"
                                    />
                                </g>
                                <path
                                    class="fil4"
                                    d="M4565 5563c7,2 11,4 13,7 3,3 4,7 4,13 0,8 -2,14 -7,18 -4,4 -11,6 -20,6l-25 0c-1,0 -1,-1 -1,-2l0 -3c0,-1 0,-1 1,-2 2,0 3,-2 3,-3l0 -58c0,-1 0,-1 0,-2 -1,0 -1,0 -3,-1 0,0 -1,-1 -1,-1 0,0 0,-1 0,-3 0,-1 0,-2 0,-2 1,-1 1,-1 2,-1l28 0c7,0 12,2 16,5 3,3 5,7 5,12 0,5 -1,8 -4,11 -3,3 -6,5 -11,6zm-13 -28l0 25 3 0c1,0 3,-1 4,-2 1,-1 1,-2 1,-4 1,-2 1,-5 1,-8 0,-5 -1,-8 -2,-9 -1,-2 -2,-2 -4,-2l-3 0zm0 30l0 36c3,0 5,0 6,-1 1,-1 2,-2 2,-5 0,-2 0,-6 0,-12 0,-1 0,-4 0,-8 0,-4 0,-6 0,-7 -1,-1 -1,-2 -2,-2 -1,0 -2,-1 -3,-1l-3 0z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M4615 5565c12,3 18,10 18,20 0,5 -1,9 -3,12 -3,3 -6,6 -10,8 -4,2 -8,2 -12,2 -6,0 -11,-1 -15,-5 -3,-3 -5,-7 -5,-12 0,-2 1,-4 2,-6 1,-1 3,-2 5,-2 3,0 4,1 5,2 2,2 2,3 2,5 0,1 0,3 0,5 0,1 -1,2 -1,2 0,2 1,3 2,4 1,1 2,1 4,1 2,0 3,-1 5,-2 1,-2 1,-5 1,-8 0,-1 0,-2 0,-3l-1 -12c0,-2 -1,-4 -2,-5 -1,-1 -3,-2 -4,-2 -1,0 -3,-1 -6,-1l-1 0c-1,0 -2,0 -2,-1l0 -2c0,0 0,0 0,-1 0,-1 1,-2 2,-2 4,0 7,0 8,-1 2,0 3,-1 4,-3 0,-1 1,-4 1,-8 0,-6 -1,-10 -1,-12 -1,-2 -2,-3 -5,-3 -1,0 -2,0 -3,1 -1,1 -1,2 -1,3 0,1 0,2 0,4 1,2 1,3 1,5 0,1 -1,3 -2,4 -2,1 -3,2 -5,2 -2,0 -4,-1 -5,-3 -2,-2 -2,-4 -2,-6 0,-5 2,-9 5,-12 4,-3 9,-5 15,-5 7,0 13,2 16,6 4,4 6,9 6,14 0,4 -1,7 -4,10 -2,3 -6,5 -11,7l-1 0z"
                                />
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M4666 5565c12,3 18,10 18,20 0,5 -1,9 -3,12 -2,3 -6,6 -9,8 -4,2 -9,2 -13,2 -6,0 -11,-1 -14,-5 -4,-3 -6,-7 -6,-12 0,-2 1,-4 2,-6 1,-1 3,-2 5,-2 3,0 4,1 6,2 1,2 2,3 2,5 0,1 -1,3 -1,5 0,1 0,2 0,2 0,2 0,3 1,4 1,1 2,1 4,1 2,0 4,-1 5,-2 1,-2 1,-5 1,-8 0,-1 0,-2 0,-3l0 -12c-1,-2 -2,-4 -3,-5 -1,-1 -2,-2 -4,-2 -1,0 -3,-1 -6,-1l-1 0c-1,0 -2,0 -2,-1l0 -2c0,0 0,0 0,-1 0,-1 1,-2 2,-2 4,0 7,0 9,-1 1,0 3,-1 3,-3 1,-1 1,-4 1,-8 0,-6 0,-10 -1,-12 -1,-2 -2,-3 -4,-3 -2,0 -3,0 -4,1 -1,1 -1,2 -1,3 0,1 0,2 0,4 1,2 1,3 1,5 0,1 -1,3 -2,4 -1,1 -3,2 -5,2 -2,0 -4,-1 -5,-3 -1,-2 -2,-4 -2,-6 0,-5 2,-9 5,-12 4,-3 9,-5 15,-5 7,0 13,2 17,6 3,4 5,9 5,14 0,4 -1,7 -4,10 -2,3 -6,5 -11,7l-1 0z"
                                />
                                <path
                                    class="fil4"
                                    d="M4400 5896c9,4 16,8 20,12 4,5 6,12 6,20 0,13 -4,23 -11,29 -7,6 -17,9 -32,9l-39 0c-2,0 -3,0 -3,-2l0 -5c0,-1 1,-2 2,-2 4,-2 5,-4 5,-6l0 -92c0,-2 0,-2 -1,-3 0,0 -1,-1 -4,-2 -1,0 -1,-1 -1,-2 -1,0 -1,-1 -1,-4 0,-2 1,-3 1,-4 1,0 2,-1 3,-1l45 0c10,0 19,3 24,8 6,5 9,12 9,20 0,6 -2,12 -7,16 -4,5 -10,8 -16,9zm-22 -44l0 40 5 0c2,0 4,-1 6,-2 1,-2 2,-4 3,-8 0,-3 0,-7 0,-13 0,-7 -1,-12 -2,-14 -2,-2 -4,-3 -7,-3l-5 0zm0 49l0 57c5,0 9,-1 10,-2 2,-1 3,-4 3,-8 1,-3 1,-10 1,-19 0,-2 0,-6 -1,-12 0,-7 0,-11 -1,-12 0,-1 -1,-2 -2,-3 -1,-1 -3,-1 -5,-1l-5 0z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M4478 5900c19,5 29,16 29,32 0,7 -2,14 -5,19 -4,5 -9,9 -15,12 -6,3 -13,5 -20,5 -10,0 -17,-3 -23,-8 -6,-6 -9,-12 -9,-20 0,-3 1,-6 3,-9 2,-3 5,-4 9,-4 4,0 6,1 8,4 2,2 3,5 3,8 0,1 0,4 -1,7 0,1 0,3 0,4 0,2 1,4 2,6 1,1 4,2 6,2 4,0 6,-1 8,-4 1,-3 2,-7 2,-13 0,-1 0,-3 0,-5l-1 -18c-1,-4 -2,-7 -4,-9 -2,-1 -4,-2 -6,-3 -2,0 -5,0 -9,0l-3 0c-1,0 -2,-1 -2,-2l-1 -4c0,0 0,0 0,-1 0,-2 2,-3 4,-3 6,0 11,-1 13,-2 3,-1 5,-2 6,-4 1,-2 1,-7 1,-14 0,-9 0,-16 -1,-19 -2,-3 -4,-5 -7,-5 -2,0 -4,1 -6,2 -1,1 -2,3 -2,5 0,1 0,3 1,6 0,3 1,6 1,8 0,3 -1,5 -3,7 -2,1 -5,2 -8,2 -4,0 -6,-1 -8,-4 -2,-3 -3,-6 -3,-10 0,-7 2,-13 8,-18 6,-6 14,-8 24,-8 11,0 20,3 26,9 6,7 9,14 9,22 0,6 -2,12 -6,16 -4,5 -10,9 -18,11l-2 0z"
                                />
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M4579 5922l6 0c2,0 3,1 4,1 0,1 1,2 1,4l0 4c0,1 -1,2 -1,3 0,0 -1,0 -3,0l-7 0 0 15c0,3 1,6 4,7 2,1 3,2 3,5l0 3c0,1 -1,2 -1,2 0,0 -1,0 -3,0l-34 0c-2,0 -3,0 -3,0 -1,-1 -1,-3 -1,-6 0,-1 1,-3 3,-4 2,-1 3,-2 3,-4l0 -18 -32 0c-2,0 -3,0 -4,0 0,0 0,-1 0,-3l0 -9c0,0 0,-1 0,-2 0,0 2,-2 4,-5l45 -69c1,-1 2,-2 3,-3 2,0 4,0 7,0 3,0 4,0 5,0 0,1 1,2 1,3l0 76zm-29 -37l-25 37 25 0 0 -37z"
                                />
                                <rect class="c_block block_svg_4 large" data-set="false" id="b31" x="3860" y="5457" width="327" height="696" />
                                <path
                                    class="fil4"
                                    d="M3966 5781c10,3 16,7 20,11 3,5 5,11 5,19 0,12 -3,22 -10,28 -6,6 -16,9 -30,9l-38 0c-1,0 -2,-1 -2,-3l0 -4c0,-1 1,-2 2,-3 3,-1 4,-3 4,-6l0 -87c0,-1 0,-2 0,-2 -1,-1 -2,-1 -4,-2 -1,-1 -2,-1 -2,-2 0,0 0,-1 0,-4 0,-1 0,-3 1,-3 0,-1 1,-1 3,-1l42 0c10,0 18,2 23,7 6,5 8,11 8,19 0,6 -2,11 -6,15 -4,5 -10,8 -16,9zm-20 -42l0 38 4 0c3,0 5,-1 6,-2 2,-2 2,-4 3,-7 0,-3 0,-8 0,-12 0,-7 -1,-12 -2,-14 -2,-2 -4,-3 -7,-3l-4 0zm0 46l0 54c5,0 8,0 9,-2 2,-1 3,-3 3,-7 1,-3 1,-9 1,-18 0,-2 0,-6 -1,-12 0,-6 0,-10 0,-11 -1,-1 -2,-2 -3,-3 -1,0 -3,-1 -5,-1l-4 0z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M4040 5785c19,4 28,14 28,30 0,7 -2,13 -5,18 -4,5 -8,9 -14,12 -6,2 -12,4 -19,4 -9,0 -16,-3 -22,-8 -5,-5 -8,-11 -8,-18 0,-4 1,-7 3,-9 2,-3 5,-4 8,-4 4,0 6,1 8,3 2,3 3,5 3,9 0,1 -1,3 -1,6 0,1 -1,3 -1,4 0,2 1,4 3,5 1,2 3,2 5,2 4,0 6,-1 8,-3 1,-3 2,-7 2,-13 0,-1 0,-3 0,-4l-1 -18c-1,-3 -2,-6 -4,-8 -2,-1 -3,-2 -5,-3 -2,0 -5,0 -10,0l-2 0c-1,0 -2,-1 -2,-2l-1 -3c0,-1 0,-1 0,-1 0,-2 2,-4 4,-4 6,0 10,0 13,-1 2,-1 4,-2 5,-4 1,-2 1,-6 1,-13 0,-9 -1,-15 -2,-18 -1,-3 -3,-5 -6,-5 -2,0 -4,1 -5,2 -2,1 -2,3 -2,5 0,1 0,3 0,5 1,3 1,6 1,7 0,3 -1,5 -3,7 -2,2 -4,3 -7,3 -3,0 -6,-2 -8,-4 -2,-3 -3,-6 -3,-10 0,-6 3,-12 9,-17 5,-5 12,-8 22,-8 11,0 19,3 24,9 6,7 9,13 9,21 0,6 -2,11 -6,15 -4,5 -9,8 -16,10l-3 1z"
                                />
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M4088 5762c-5,1 -9,2 -12,2 -1,0 -2,-1 -2,-2l0 -3c0,-1 0,-2 0,-3 1,0 2,-1 4,-1 2,-1 6,-3 10,-6 4,-3 8,-7 12,-12 4,-4 5,-6 6,-6 1,-1 2,-1 3,-1l6 0 0 105c0,1 1,2 3,3 2,0 3,1 3,2 0,0 0,2 0,6 0,1 -1,2 -2,2l-36 0c-1,0 -2,-1 -2,-1 -1,-1 -1,-2 -1,-3 0,-3 0,-4 0,-5 1,0 2,-1 4,-2 3,0 4,-2 4,-3l0 -72z"
                                />
                                </g>
                                <g id="_1585383492768">
                                <path
                                    class="fil24"
                                    d="M7069 4695c5,-3 16,-9 24,-4 12,7 5,21 -1,31 -4,7 -17,17 -25,20 3,-12 2,-34 2,-47zm-196 32c0,20 7,37 18,51 3,3 4,4 7,7 1,1 13,12 16,12l113 0c6,0 22,-17 25,-21 2,-3 3,-5 5,-7 2,-4 2,-5 4,-7 3,-1 6,-1 9,-2 2,-2 6,-3 8,-4 16,-9 27,-17 36,-33 5,-11 7,-26 0,-37 -1,-2 -3,-4 -5,-5 -2,-2 -4,-4 -6,-5 -17,-8 -29,-1 -34,-1l0 -18 -196 0 0 70z"
                                />
                                <path
                                    class="fil24"
                                    d="M6875 4847l187 0c4,0 7,-7 9,-10 8,-12 7,-6 7,-23 -10,0 -214,-1 -218,1 0,19 -1,10 12,29 2,3 1,2 3,3z"
                                />
                                <path
                                    class="fil24"
                                    d="M6954 4577c0,18 17,22 7,39 2,2 13,9 16,10 4,-6 8,-17 6,-25 -3,-17 -15,-15 -7,-35l-15 -9c-3,3 -7,13 -7,20z"
                                />
                                <path
                                    class="fil24"
                                    d="M6925 4617c2,1 5,3 7,4 3,2 6,4 8,5 6,-8 7,-19 2,-28 -4,-8 -5,-5 -2,-17 -5,-3 -11,-6 -16,-9 -4,4 -6,16 -4,23 2,5 4,6 5,10 3,6 1,7 0,12z"
                                />
                                <path
                                    class="fil24"
                                    d="M6996 4585c0,22 11,16 6,31 1,2 13,9 16,10 2,-8 4,-5 4,-18 0,-5 -3,-10 -5,-13 -3,-6 -2,-8 0,-14l-16 -9c-2,3 -5,9 -5,13z"
                                />
                                </g>
                                <g id="_1585383489920">
                                <path
                                    class="fil24"
                                    d="M7069 5068c5,-4 16,-9 24,-5 12,8 5,22 -1,31 -4,8 -17,18 -25,20 3,-11 2,-33 2,-46zm-196 31c0,20 7,37 18,51 3,3 4,5 7,8 1,1 13,12 16,12l113 0c6,0 22,-17 25,-22 2,-2 3,-4 5,-6 2,-4 2,-6 4,-7 3,-1 6,-2 9,-3 2,-1 6,-2 8,-3 16,-9 27,-18 36,-34 5,-11 7,-26 0,-36 -1,-2 -3,-5 -5,-6 -2,-1 -4,-3 -6,-4 -17,-8 -29,-2 -34,-2l0 -18 -196 0 0 70z"
                                />
                                <path
                                    class="fil24"
                                    d="M6875 5220l187 0c4,0 7,-8 9,-10 8,-12 7,-7 7,-23 -10,0 -214,-1 -218,0 0,19 -1,10 12,29 2,3 1,3 3,4z"
                                />
                                <path
                                    class="fil24"
                                    d="M6954 4949c0,18 17,23 7,40 2,1 13,8 16,9 4,-5 8,-17 6,-25 -3,-16 -15,-15 -7,-35l-15 -9c-3,4 -7,14 -7,20z"
                                />
                                <path
                                    class="fil24"
                                    d="M6925 4989c2,2 5,3 7,5 3,1 6,3 8,4 6,-7 7,-18 2,-28 -4,-8 -5,-4 -2,-16 -5,-3 -11,-6 -16,-9 -4,4 -6,16 -4,23 2,5 4,6 5,10 3,5 1,7 0,11z"
                                />
                                <path
                                    class="fil24"
                                    d="M6996 4958c0,21 11,15 6,31 1,2 13,8 16,9 2,-7 4,-4 4,-18 0,-4 -3,-9 -5,-12 -3,-6 -2,-8 0,-14l-16 -9c-2,2 -5,8 -5,13z"
                                />
                                </g>
                                <g id="_1585383489632">
                                <path
                                    class="fil24"
                                    d="M7069 5450c5,-3 16,-9 24,-4 12,7 5,21 -1,31 -4,8 -17,17 -25,20 3,-12 2,-34 2,-47zm-196 32c0,20 7,37 18,51 3,3 4,4 7,7 1,2 13,12 16,12l113 0c6,0 22,-17 25,-21 2,-3 3,-5 5,-7 2,-4 2,-5 4,-6 3,-2 6,-2 9,-3 2,-1 6,-3 8,-4 16,-9 27,-17 36,-33 5,-11 7,-26 0,-37 -1,-1 -3,-4 -5,-5 -2,-2 -4,-4 -6,-5 -17,-8 -29,-1 -34,-1l0 -18 -196 0 0 70z"
                                />
                                <path
                                    class="fil24"
                                    d="M6875 5602l187 0c4,0 7,-7 9,-10 8,-12 7,-6 7,-23 -10,0 -214,-1 -218,1 0,19 -1,10 12,29 2,3 1,2 3,3z"
                                />
                                <path
                                    class="fil24"
                                    d="M6954 5332c0,18 17,22 7,40 2,1 13,8 16,9 4,-6 8,-17 6,-25 -3,-17 -15,-15 -7,-35l-15 -9c-3,3 -7,13 -7,20z"
                                />
                                <path
                                    class="fil24"
                                    d="M6925 5372c2,1 5,3 7,4 3,2 6,4 8,5 6,-7 7,-19 2,-28 -4,-8 -5,-4 -2,-17 -5,-3 -11,-6 -16,-9 -4,5 -6,16 -4,23 2,6 4,7 5,10 3,6 1,8 0,12z"
                                />
                                <path
                                    class="fil24"
                                    d="M6996 5340c0,22 11,16 6,32 1,1 13,8 16,9 2,-8 4,-4 4,-18 0,-5 -3,-10 -5,-13 -3,-6 -2,-7 0,-14l-16 -9c-2,3 -5,9 -5,13z"
                                />
                                </g>
                                <rect class="b_block block_svg_2 str1" id="b4" data-set="false" x="3630" y="4293" width="691" height="204" />
                                <path
                                class="fil4"
                                d="M3929 4362l23 0c5,0 8,0 10,0 3,1 5,1 6,3 2,1 4,3 5,5 1,2 2,5 2,8 0,3 -1,5 -3,8 -1,2 -3,4 -5,6 3,1 6,3 8,5 1,3 2,6 2,10 0,3 0,6 -1,9 -2,2 -3,5 -5,6 -3,2 -5,3 -8,3 -2,1 -7,1 -14,1l-20 0 0 -64zm12 10l0 15 7 0c5,0 8,0 9,0 2,0 3,-1 5,-2 1,-2 1,-3 1,-5 0,-2 0,-4 -1,-5 -1,-2 -3,-2 -5,-3 -1,0 -4,0 -10,0l-6 0zm0 26l0 17 11 0c4,0 6,0 8,0 1,-1 3,-2 4,-3 1,-1 1,-3 1,-6 0,-1 0,-3 -1,-4 -1,-2 -2,-3 -3,-3 -2,-1 -5,-1 -11,-1l-9 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M4006 4426l0 -13 -23 0 0 -11 25 -41 9 0 0 41 7 0 0 11 -7 0 0 13 -11 0zm0 -24l0 -22 -13 22 13 0z"
                                />
                                <rect class="b_block block_svg_2 str1" data-set="false" id="b5" x="4340" y="4307" width="218" height="187" />
                                <path
                                class="fil4"
                                d="M4405 4372l24 0c5,0 8,0 10,0 3,1 5,1 7,3 1,1 3,2 4,4 1,2 2,5 2,7 0,3 -1,5 -2,7 -2,3 -4,4 -6,5 3,1 6,3 8,6 2,2 3,5 3,8 0,3 -1,5 -2,8 -1,2 -3,4 -5,6 -2,1 -5,2 -8,2 -2,0 -7,1 -15,1l-20 0 0 -57zm12 9l0 13 8 0c5,0 8,0 9,0 2,0 3,-1 5,-2 1,-1 1,-3 1,-4 0,-2 0,-4 -1,-5 -1,-1 -3,-1 -5,-2 -1,0 -4,0 -10,0l-7 0zm0 23l0 15 11 0c5,0 7,0 8,0 2,-1 4,-1 5,-3 1,-1 2,-2 2,-4 0,-2 -1,-4 -2,-5 -1,-1 -2,-2 -4,-2 -1,-1 -5,-1 -10,-1l-10 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M4463 4414l11 -1c0,2 1,4 3,6 1,1 3,2 5,2 3,0 5,-1 6,-3 2,-2 3,-5 3,-8 0,-4 -1,-6 -3,-8 -1,-2 -3,-3 -6,-3 -3,0 -6,2 -9,4l-9 -1 6 -30 30 0 0 11 -22 0 -1 9c2,-1 5,-2 7,-2 5,0 10,2 13,6 4,3 6,8 6,14 0,4 -2,8 -5,12 -4,5 -9,8 -16,8 -5,0 -10,-2 -13,-5 -4,-2 -6,-6 -6,-11z"
                                />
                                <g id="_1585383486304">
                                <rect class="b_block block_svg_2 str1" data-set="false" id="b6" x="4608" y="4308" width="218" height="187" />
                                <path
                                    class="fil4"
                                    d="M4673 4373l24 0c5,0 8,0 11,1 2,0 4,1 6,2 2,1 3,3 4,5 2,2 2,4 2,7 0,2 -1,5 -2,7 -2,2 -4,4 -6,5 3,1 6,3 8,5 2,3 3,5 3,9 0,2 -1,5 -2,7 -1,3 -3,5 -5,6 -2,2 -5,3 -8,3 -2,0 -7,0 -14,0l-21 0 0 -57zm12 10l0 13 8 0c5,0 8,0 9,0 2,-1 4,-1 5,-2 1,-1 1,-3 1,-5 0,-2 0,-3 -1,-4 -1,-1 -3,-2 -5,-2 -1,0 -4,0 -10,0l-7 0zm0 22l0 16 11 0c5,0 8,0 9,-1 1,0 3,-1 4,-2 1,-1 2,-3 2,-5 0,-2 -1,-3 -2,-4 0,-1 -2,-2 -3,-3 -2,0 -6,-1 -11,-1l-10 0z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M4769 4387l-11 1c0,-2 -1,-3 -2,-4 -1,-1 -3,-2 -4,-2 -3,0 -5,1 -6,3 -2,2 -3,7 -4,13 3,-3 7,-5 11,-5 5,0 9,2 12,5 4,4 5,8 5,14 0,6 -2,10 -5,14 -4,4 -8,5 -14,5 -6,0 -11,-2 -15,-6 -3,-5 -5,-12 -5,-22 0,-11 2,-18 6,-23 4,-5 9,-7 15,-7 5,0 9,1 12,4 2,2 4,6 5,10zm-26 24c0,4 1,6 3,8 2,2 4,3 6,3 2,0 4,-1 5,-2 1,-2 2,-4 2,-8 0,-4 -1,-6 -2,-8 -2,-2 -4,-3 -6,-3 -2,0 -4,1 -5,3 -2,1 -3,4 -3,7z"
                                />
                                </g>
                                <rect class="b_block block_svg_2 str1" id="b9" data-set="false" x="6100" y="4307" width="218" height="187" />
                                <path
                                class="fil4"
                                d="M6165 4372l24 0c5,0 8,0 11,0 2,1 4,1 6,3 2,1 3,2 4,4 2,2 2,5 2,7 0,3 -1,5 -2,7 -1,3 -4,4 -6,5 4,1 6,3 8,6 2,2 3,5 3,8 0,3 0,5 -2,8 -1,2 -3,4 -5,6 -2,1 -5,2 -8,2 -2,0 -7,1 -14,1l-21 0 0 -57zm12 9l0 13 8 0c5,0 8,0 9,0 2,0 4,-1 5,-2 1,-1 2,-3 2,-4 0,-2 -1,-4 -2,-5 -1,-1 -2,-1 -4,-2 -2,0 -5,0 -11,0l-7 0zm0 23l0 15 12 0c4,0 7,0 8,0 2,-1 3,-1 4,-3 1,-1 2,-2 2,-4 0,-2 -1,-4 -2,-5 0,-1 -2,-2 -3,-2 -2,-1 -5,-1 -11,-1l-10 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6223 4415l11 -1c0,2 1,4 2,5 1,1 3,2 5,2 2,0 4,-1 6,-3 1,-3 2,-7 3,-13 -3,3 -7,4 -11,4 -5,0 -9,-1 -12,-5 -3,-3 -5,-8 -5,-13 0,-6 2,-11 5,-14 4,-4 8,-6 14,-6 6,0 11,3 15,7 4,5 5,12 5,22 0,11 -2,18 -6,23 -4,4 -9,7 -15,7 -5,0 -9,-1 -11,-4 -3,-2 -5,-6 -6,-11zm26 -23c0,-4 -1,-7 -3,-9 -1,-2 -3,-3 -6,-3 -2,0 -3,1 -5,3 -1,1 -2,4 -2,8 0,3 1,6 2,8 2,1 4,2 6,2 2,0 4,-1 5,-2 2,-2 3,-4 3,-7z"
                                />
                                <g id="_1585383483968">
                                <rect class="b_block block_svg_2 str1" id="b10" data-set="false" x="6409" y="4308" width="218" height="187" />
                                <path
                                    class="fil4"
                                    d="M6446 4373l24 0c5,0 8,0 11,1 2,0 4,1 6,2 2,1 3,3 4,5 2,2 2,4 2,6 0,3 0,5 -2,8 -1,2 -4,3 -6,5 4,1 6,2 8,5 2,2 3,5 3,8 0,3 0,6 -2,8 -1,2 -3,4 -5,6 -2,1 -5,2 -8,3 -2,0 -7,0 -14,0l-21 0 0 -57zm12 9l0 14 8 0c5,0 8,-1 9,-1 2,0 4,-1 5,-2 1,-1 2,-2 2,-4 0,-2 -1,-3 -2,-4 -1,-1 -2,-2 -4,-2 -2,-1 -5,-1 -11,-1l-7 0zm0 23l0 15 12 0c4,0 7,0 8,0 2,0 3,-1 4,-2 1,-2 2,-3 2,-5 0,-2 -1,-3 -1,-5 -1,-1 -3,-2 -4,-2 -2,-1 -5,-1 -11,-1l-10 0z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M6533 4430l-12 0 0 -41c-4,3 -9,6 -14,8l0 -10c3,-1 6,-3 9,-5 4,-3 6,-6 8,-9l9 0 0 57z"
                                />
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M6569 4373c6,0 10,2 14,6 3,4 5,12 5,23 0,11 -2,18 -5,23 -4,4 -8,6 -14,6 -6,0 -10,-2 -14,-6 -3,-5 -5,-12 -5,-23 0,-11 2,-19 6,-24 3,-3 7,-5 13,-5zm0 9c-1,0 -2,0 -4,1 -1,1 -1,2 -2,5 -1,2 -1,7 -1,14 0,7 0,11 1,14 1,2 1,4 2,5 2,0 3,1 4,1 1,0 3,-1 4,-1 1,-1 2,-3 2,-5 1,-3 1,-7 1,-14 0,-7 0,-11 -1,-14 0,-3 -1,-4 -2,-5 -1,-1 -3,-1 -4,-1z"
                                />
                                </g>
                                <g id="_1585383485600">
                                <rect class="b_block block_svg_2 str1" data-set="false" id="b8" x="5768" y="4308" width="218" height="187" />
                                <path
                                    class="fil4"
                                    d="M5833 4373l24 0c5,0 8,0 11,1 2,0 4,1 6,2 2,1 3,3 5,5 1,2 1,4 1,7 0,2 0,5 -2,7 -1,2 -3,4 -6,5 4,1 6,3 8,5 2,3 3,5 3,9 0,2 0,5 -2,7 -1,3 -3,5 -5,6 -2,2 -5,3 -8,3 -2,0 -7,0 -14,0l-21 0 0 -57zm13 10l0 13 7 0c5,0 8,0 9,0 2,-1 4,-1 5,-2 1,-1 2,-3 2,-5 0,-2 -1,-3 -2,-4 -1,-1 -2,-2 -4,-2 -2,0 -5,0 -11,0l-6 0zm0 22l0 16 11 0c4,0 7,0 8,-1 2,0 3,-1 4,-2 1,-1 2,-3 2,-5 0,-2 -1,-3 -1,-4 -1,-1 -3,-2 -4,-3 -2,0 -5,-1 -11,-1l-9 0z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M5901 4399c-3,-1 -5,-2 -7,-4 -1,-3 -2,-5 -2,-7 0,-5 2,-8 5,-11 3,-3 7,-4 13,-4 6,0 10,1 13,4 3,3 5,6 5,11 0,2 -1,5 -2,7 -2,2 -4,3 -6,4 3,2 5,4 7,6 2,2 3,5 3,8 0,6 -2,10 -6,13 -3,4 -8,5 -13,5 -6,0 -10,-1 -14,-4 -4,-3 -6,-7 -6,-13 0,-3 1,-6 2,-9 2,-2 4,-4 8,-6zm2 -11c0,3 1,4 2,6 1,1 3,1 5,1 2,0 4,0 5,-1 1,-2 2,-3 2,-6 0,-2 -1,-3 -2,-5 -1,-1 -3,-1 -5,-1 -2,0 -4,0 -5,1 -1,2 -2,3 -2,5zm-1 25c0,3 1,5 2,7 2,2 4,3 6,3 3,0 5,-1 6,-3 2,-2 2,-4 2,-7 0,-3 0,-5 -2,-6 -2,-2 -3,-3 -6,-3 -3,0 -5,1 -6,3 -1,2 -2,4 -2,6z"
                                />
                                </g>
                                <rect class="b_block block_svg_2 str1" data-set="false" id="b7" x="5448" y="4308" width="218" height="187" />
                                <path
                                class="fil4"
                                d="M5513 4373l24 0c5,0 8,0 11,1 2,0 4,1 6,2 2,1 3,3 4,5 2,2 2,4 2,7 0,2 0,5 -2,7 -1,2 -3,4 -6,5 4,1 6,3 8,5 2,3 3,5 3,9 0,2 0,5 -2,7 -1,3 -3,5 -5,6 -2,2 -5,3 -8,3 -2,0 -7,0 -14,0l-21 0 0 -57zm12 10l0 13 8 0c5,0 8,0 9,0 2,-1 4,-1 5,-2 1,-1 2,-3 2,-5 0,-2 -1,-3 -2,-4 -1,-1 -2,-2 -4,-2 -2,0 -5,0 -11,0l-7 0zm0 22l0 16 12 0c4,0 7,0 8,-1 2,0 3,-1 4,-2 1,-1 2,-3 2,-5 0,-2 -1,-3 -1,-4 -1,-1 -3,-2 -4,-3 -2,0 -5,-1 -11,-1l-10 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5571 4384l0 -10 39 0 0 8c-4,3 -7,7 -10,13 -3,6 -6,12 -8,18 -1,7 -2,12 -2,17l-11 0c0,-8 2,-16 5,-24 3,-8 7,-15 13,-22l-26 0z"
                                />
                                <g id="_1585334562480">
                                <rect class="d_block block_svg_5" data-set="false" id="b53" x="5619" y="6311" width="305" height="213" />
                                <rect class="d_block block_svg_5" data-set="false" id="b54" x="5619" y="6523" width="305" height="203" />
                                <rect class="d_block block_svg_5" data-set="false" id="b55" x="5619" y="6727" width="305" height="210" />
                                <path
                                    class="fil4"
                                    d="M5744 6433c0,7 -2,14 -6,19 -5,5 -11,8 -18,8 -3,0 -7,0 -12,0 -5,0 -9,0 -12,0 -2,0 -5,0 -9,0 -4,0 -7,0 -9,0 -1,0 -1,0 -1,-1 0,-5 0,-12 0,-21 1,-9 1,-16 1,-21 0,-4 0,-12 -1,-21 0,-10 0,-17 0,-22 0,-1 0,-2 1,-2 4,0 9,0 17,0 7,1 13,1 17,1 8,0 15,1 21,4 6,4 9,11 9,19 0,3 -1,6 -2,9 -2,3 -4,5 -6,7 -2,1 -2,1 -2,1 0,1 0,1 2,2 3,2 5,4 7,7 2,4 3,7 3,11zm-17 -36c0,-6 -3,-10 -8,-12 -3,-1 -9,-1 -16,-1 -7,0 -10,0 -10,1 0,1 0,4 -1,6 0,3 0,5 0,7 0,0 0,2 0,4 0,2 0,3 0,4 0,2 5,2 14,2 14,0 21,-3 21,-11zm1 36c0,-6 -2,-9 -7,-11 -2,-1 -7,-2 -13,-2 -11,0 -16,1 -16,2l0 10c0,2 0,4 0,7 0,3 0,6 0,7 0,1 2,1 4,1 3,0 7,0 12,0 7,0 12,0 15,-2 3,-2 5,-6 5,-12z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M5804 6435c0,9 -3,16 -9,20 -5,5 -12,7 -21,7 -3,0 -8,-1 -14,-2 -7,-1 -11,-3 -11,-4 0,-2 1,-4 1,-7 1,-4 2,-6 2,-6 0,0 2,1 6,3 4,3 8,4 12,4 5,0 10,-1 13,-3 4,-3 6,-7 6,-11 0,-9 -6,-13 -18,-13 -2,0 -4,0 -7,1 -3,0 -6,1 -7,1 -1,0 -1,-1 -2,-1 0,0 0,-1 0,-1 0,-1 0,-2 0,-4 0,-2 0,-3 0,-4 0,-3 0,-7 0,-13 0,-6 0,-11 0,-14 0,-1 1,-1 2,-2 1,-1 1,-1 2,-1 2,0 5,0 10,0 4,0 7,0 10,0 2,0 5,0 9,0 4,0 7,0 10,0 1,0 1,0 1,1 0,1 0,2 -1,4 0,3 0,5 0,6 0,0 0,1 -1,1 -1,1 -1,1 -2,1 -2,0 -5,0 -10,0 -4,-1 -7,-1 -9,-1 -3,0 -6,0 -8,0 0,4 -1,9 -1,16 1,0 3,0 6,0 2,-1 4,-1 5,-1 8,0 14,2 19,6 5,3 7,9 7,17z"
                                />
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M5866 6439c0,7 -3,13 -8,17 -5,4 -12,6 -20,6 -9,0 -18,-2 -25,-6 -1,0 -2,0 -2,-1 0,0 1,-3 3,-9 1,-1 1,-2 2,-2 7,4 13,6 18,6 11,0 17,-4 17,-13 0,-5 -2,-8 -6,-10 -3,-2 -7,-2 -13,-2 -1,0 -2,0 -4,0 -3,0 -4,0 -5,0 -2,0 -4,-1 -4,-2 0,-5 1,-8 2,-8 2,0 5,0 9,0 3,1 6,1 8,1 3,0 5,-1 7,-3 1,-2 2,-4 2,-7 0,-7 -5,-11 -15,-11 -6,0 -11,1 -15,4 -1,0 -1,0 -1,0 -1,0 -2,-3 -2,-10 0,-2 4,-3 10,-4 5,-1 9,-2 13,-2 7,0 13,2 18,5 6,4 9,9 9,15 0,4 -1,7 -3,10 -2,4 -5,6 -8,7 9,3 13,9 13,19z"
                                />
                                <path
                                    class="fil4"
                                    d="M5744 6643c0,7 -2,14 -6,19 -5,5 -11,8 -18,8 -3,0 -7,0 -12,0 -5,0 -9,0 -12,0 -2,0 -5,0 -9,0 -4,0 -7,0 -9,0 -1,0 -1,0 -1,-1 0,-5 0,-12 0,-21 1,-9 1,-16 1,-21 0,-4 0,-12 -1,-21 0,-10 0,-17 0,-22 0,-1 0,-2 1,-2 4,0 9,0 17,0 7,1 13,1 17,1 8,0 15,1 21,4 6,4 9,11 9,19 0,3 -1,6 -2,9 -2,3 -4,5 -6,7 -2,1 -2,1 -2,1 0,1 0,1 2,2 3,2 5,4 7,7 2,4 3,7 3,11zm-17 -36c0,-6 -3,-10 -8,-12 -3,-1 -9,-1 -16,-1 -7,0 -10,0 -10,1 0,1 0,4 -1,6 0,3 0,5 0,7 0,0 0,2 0,4 0,2 0,3 0,4 0,2 5,2 14,2 14,0 21,-3 21,-11zm1 36c0,-6 -2,-9 -7,-11 -2,-1 -7,-2 -13,-2 -11,0 -16,1 -16,2l0 10c0,2 0,4 0,7 0,3 0,6 0,7 0,1 2,1 4,1 3,0 7,0 12,0 7,0 12,0 15,-2 3,-2 5,-6 5,-12z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M5804 6645c0,9 -3,16 -9,20 -5,5 -12,7 -21,7 -3,0 -8,-1 -14,-2 -7,-1 -11,-3 -11,-4 0,-2 1,-4 1,-7 1,-4 2,-6 2,-6 0,0 2,1 6,3 4,3 8,4 12,4 5,0 10,-1 13,-3 4,-3 6,-7 6,-11 0,-9 -6,-13 -18,-13 -2,0 -4,0 -7,1 -3,0 -6,1 -7,1 -1,0 -1,-1 -2,-1 0,0 0,-1 0,-1 0,-1 0,-2 0,-4 0,-2 0,-3 0,-4 0,-3 0,-7 0,-13 0,-6 0,-11 0,-14 0,-1 1,-1 2,-2 1,-1 1,-1 2,-1 2,0 5,0 10,0 4,0 7,0 10,0 2,0 5,0 9,0 4,0 7,0 10,0 1,0 1,0 1,1 0,1 0,2 -1,4 0,3 0,5 0,6 0,0 0,1 -1,1 -1,1 -1,1 -2,1 -2,0 -5,0 -10,0 -4,-1 -7,-1 -9,-1 -3,0 -6,0 -8,0 0,4 -1,9 -1,16 1,0 3,0 6,0 2,-1 4,-1 5,-1 8,0 14,2 19,6 5,3 7,9 7,17z"
                                />
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M5871 6653c0,1 0,1 -1,1 -2,0 -4,0 -7,0 -1,0 -1,0 -2,0 0,1 0,1 0,2 0,2 0,4 0,7 1,3 1,5 1,6 0,1 -1,2 -2,2 -1,0 -4,0 -7,0 -6,0 -9,0 -9,-1 0,-1 0,-4 1,-7 0,-3 0,-6 0,-7 0,-1 0,-2 -1,-2 -3,0 -8,0 -15,0 -7,1 -12,1 -15,1 -2,0 -4,-3 -4,-8 0,-4 1,-6 1,-7 3,-4 7,-9 13,-16 7,-9 12,-16 15,-22 2,-2 3,-5 6,-8 0,-1 1,-2 2,-2 3,0 7,1 13,4 1,0 2,1 2,2 0,2 0,5 -1,10 0,4 0,7 0,9 0,2 0,5 0,10 0,4 0,8 0,10l0 5c1,0 3,0 5,0 2,0 3,-1 4,-1 1,0 1,1 1,2 0,1 0,2 0,5 0,2 0,4 0,5zm-23 -44c0,-1 0,-1 -1,-1 0,0 -1,1 -1,2 -1,1 -1,2 -2,3 -7,9 -14,19 -21,29 0,0 2,1 5,1l2 0c7,0 12,-1 16,-1 0,-5 0,-10 0,-15 0,-7 1,-12 1,-15 0,-2 1,-3 1,-3z"
                                />
                                <path
                                    class="fil4"
                                    d="M5744 6843c0,7 -2,14 -6,19 -5,5 -11,8 -18,8 -3,0 -7,0 -12,0 -5,0 -9,0 -12,0 -2,0 -5,0 -9,0 -4,0 -7,0 -9,0 -1,0 -1,0 -1,-1 0,-5 0,-12 0,-21 1,-9 1,-16 1,-21 0,-4 0,-12 -1,-21 0,-10 0,-17 0,-22 0,-1 0,-2 1,-2 4,0 9,0 17,0 7,1 13,1 17,1 8,0 15,1 21,4 6,4 9,11 9,19 0,3 -1,6 -2,9 -2,3 -4,5 -6,7 -2,1 -2,1 -2,1 0,1 0,1 2,2 3,2 5,4 7,7 2,4 3,7 3,11zm-17 -36c0,-6 -3,-10 -8,-12 -3,-1 -9,-1 -16,-1 -7,0 -10,0 -10,1 0,1 0,4 -1,6 0,3 0,5 0,7 0,0 0,2 0,4 0,2 0,3 0,4 0,2 5,2 14,2 14,0 21,-3 21,-11zm1 36c0,-6 -2,-9 -7,-11 -2,-1 -7,-2 -13,-2 -11,0 -16,1 -16,2l0 10c0,2 0,4 0,7 0,3 0,6 0,7 0,1 2,1 4,1 3,0 7,0 12,0 7,0 12,0 15,-2 3,-2 5,-6 5,-12z"
                                />
                                <path
                                    id="1"
                                    class="fil4"
                                    d="M5804 6845c0,9 -3,16 -9,20 -5,5 -12,7 -21,7 -3,0 -8,-1 -14,-2 -7,-1 -11,-3 -11,-4 0,-2 1,-4 1,-7 1,-4 2,-6 2,-6 0,0 2,1 6,3 4,3 8,4 12,4 5,0 10,-1 13,-3 4,-3 6,-7 6,-11 0,-9 -6,-13 -18,-13 -2,0 -4,0 -7,1 -3,0 -6,1 -7,1 -1,0 -1,-1 -2,-1 0,0 0,-1 0,-1 0,-1 0,-2 0,-4 0,-2 0,-3 0,-4 0,-3 0,-7 0,-13 0,-6 0,-11 0,-14 0,-1 1,-1 2,-2 1,-1 1,-1 2,-1 2,0 5,0 10,0 4,0 7,0 10,0 2,0 5,0 9,0 4,0 7,0 10,0 1,0 1,0 1,1 0,1 0,2 -1,4 0,3 0,5 0,6 0,0 0,1 -1,1 -1,1 -1,1 -2,1 -2,0 -5,0 -10,0 -4,-1 -7,-1 -9,-1 -3,0 -6,0 -8,0 0,4 -1,9 -1,16 1,0 3,0 6,0 2,-1 4,-1 5,-1 8,0 14,2 19,6 5,3 7,9 7,17z"
                                />
                                <path
                                    id="2"
                                    class="fil4"
                                    d="M5865 6845c0,9 -3,16 -9,20 -5,5 -12,7 -22,7 -2,0 -7,-1 -13,-2 -7,-1 -11,-3 -11,-4 0,-2 1,-4 1,-7 1,-4 2,-6 2,-6 0,0 2,1 6,3 4,3 8,4 12,4 5,0 10,-1 13,-3 4,-3 6,-7 6,-11 0,-9 -6,-13 -18,-13 -2,0 -4,0 -7,1 -3,0 -6,1 -7,1 -1,0 -1,-1 -2,-1 0,0 0,-1 0,-1 0,-1 0,-2 0,-4 0,-2 0,-3 0,-4 0,-3 0,-7 0,-13 0,-6 0,-11 0,-14 0,-1 1,-1 2,-2 1,-1 1,-1 2,-1 2,0 5,0 10,0 4,0 7,0 10,0 2,0 5,0 9,0 4,0 7,0 10,0 0,0 1,0 1,1 0,1 0,2 -1,4 0,3 0,5 0,6 0,0 -1,1 -1,1 -1,1 -1,1 -2,1 -2,0 -5,0 -10,0 -4,-1 -7,-1 -9,-1 -3,0 -6,0 -8,0 0,4 -1,9 -1,16 1,0 3,0 6,0 2,-1 4,-1 5,-1 8,0 14,2 19,6 5,3 7,9 7,17z"
                                />
                                </g>
                                <rect class="fil25 str1" x="4910" y="5457" width="717" height="697" />
                                <rect class="c_block block_svg_4 large" data-set="false" id="b35" x="4910" y="5457" width="717" height="467" />
                                <rect class="c_block block_svg_4 large" data-set="false" id="b36" x="4910" y="5924" width="717" height="233" />
                                <path
                                class="fil4"
                                d="M5181 5675c14,4 24,10 29,17 5,7 7,17 7,30 0,19 -4,33 -14,42 -9,9 -24,14 -44,14l-55 0c-2,0 -3,-1 -3,-4l0 -6c0,-2 1,-4 3,-5 4,-2 6,-5 6,-8l0 -136c0,-2 0,-3 -1,-4 0,0 -2,-1 -5,-3 -2,0 -3,-1 -3,-2 0,-1 0,-3 0,-6 0,-3 0,-5 1,-6 1,-1 2,-1 4,-1l62 0c15,0 26,3 34,11 8,8 12,17 12,29 0,10 -3,18 -10,24 -6,7 -14,11 -23,14zm-29 -66l0 59 6 0c4,0 7,-1 9,-3 2,-2 3,-6 3,-11 1,-5 1,-11 1,-19 0,-11 -1,-18 -3,-21 -2,-3 -6,-5 -10,-5l-6 0zm0 72l0 84c7,0 11,-1 14,-3 2,-2 4,-5 4,-11 0,-5 1,-15 1,-28 0,-3 -1,-9 -1,-18 0,-10 0,-16 -1,-18 -1,-2 -2,-3 -4,-4 -1,-1 -4,-2 -7,-2l-6 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5290 5681c27,7 40,22 40,47 0,10 -3,19 -7,27 -5,8 -12,14 -21,18 -9,5 -18,7 -28,7 -13,0 -23,-4 -31,-12 -8,-8 -12,-18 -12,-28 0,-6 1,-10 4,-14 3,-4 7,-6 12,-6 5,0 9,2 11,5 3,3 5,8 5,13 0,2 -1,5 -2,10 0,2 0,4 0,6 0,3 1,6 3,8 2,2 5,3 8,3 5,0 8,-2 11,-6 2,-4 3,-10 3,-19 0,-2 0,-4 0,-6l-1 -28c-1,-6 -3,-10 -6,-12 -2,-3 -5,-4 -8,-5 -3,0 -7,-1 -13,-1l-4 1c-2,0 -3,-2 -3,-4l-1 -5c0,0 0,-1 0,-1 0,-4 2,-5 5,-5 9,0 15,-1 19,-2 4,-2 6,-4 7,-7 2,-3 2,-10 2,-20 0,-14 -1,-24 -2,-28 -2,-5 -5,-7 -9,-7 -3,0 -6,0 -8,2 -2,2 -3,5 -3,7 0,2 0,5 1,9 1,5 1,9 1,12 0,4 -1,7 -4,10 -3,2 -6,4 -10,4 -5,0 -9,-2 -12,-6 -3,-4 -4,-9 -4,-15 0,-10 4,-19 12,-27 8,-8 19,-12 32,-12 16,0 28,5 36,14 8,10 13,21 13,32 0,9 -3,17 -9,24 -5,7 -13,12 -24,16l-3 1z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M5356 5598l54 0c2,0 4,0 5,-1 1,-2 2,-2 3,-3 0,0 2,0 4,0 3,0 5,0 5,1 1,0 2,1 2,3 0,0 0,1 -1,4l-2 24c0,2 0,3 -1,4 0,1 -2,1 -4,1l-53 0 -2 34c8,-4 16,-7 25,-7 15,0 27,6 36,17 10,11 14,25 14,42 0,19 -5,34 -16,45 -11,12 -24,18 -41,18 -13,0 -23,-4 -31,-13 -7,-8 -10,-17 -10,-26 0,-6 1,-10 4,-14 2,-4 6,-6 12,-6 4,0 8,1 11,5 2,3 4,7 4,12 0,2 -1,5 -1,8 -1,4 -2,7 -2,8 0,3 1,5 3,8 2,2 5,3 9,3 4,0 7,-1 9,-2 3,-2 4,-5 5,-8 1,-4 1,-10 1,-21l0 -20c0,-15 -1,-26 -4,-32 -2,-5 -6,-8 -12,-8 -8,0 -13,5 -17,15 0,3 -1,4 -2,5 -1,1 -2,1 -4,1l-5 0c-3,0 -4,-1 -4,-3 0,-1 0,-2 0,-3l6 -91z"
                                />
                                <path
                                class="fil4"
                                d="M5211 6031c9,4 15,7 18,12 4,5 5,11 5,19 0,12 -3,22 -9,28 -6,6 -16,9 -29,9l-36 0c-1,0 -2,-1 -2,-2l0 -5c0,-1 1,-2 2,-3 3,-1 4,-3 4,-5l0 -89c0,-1 0,-2 0,-2 -1,-1 -2,-1 -4,-2 -1,-1 -1,-1 -1,-2 -1,0 -1,-2 -1,-4 0,-2 1,-3 1,-3 1,-1 1,-1 3,-1l40 0c10,0 17,2 22,7 5,5 8,11 8,19 0,6 -2,12 -6,16 -4,4 -9,7 -15,8zm-19 -42l0 38 4 0c2,0 4,0 5,-2 2,-1 2,-4 3,-7 0,-3 0,-7 0,-12 0,-7 -1,-12 -2,-14 -1,-2 -4,-3 -6,-3l-4 0zm0 47l0 54c4,0 7,0 9,-1 1,-2 2,-4 2,-8 1,-3 1,-9 1,-18 0,-2 0,-6 -1,-12 0,-6 0,-10 0,-11 -1,-1 -2,-2 -3,-3 -1,-1 -2,-1 -4,-1l-4 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5281 6035c18,5 27,15 27,31 0,7 -2,13 -5,18 -3,5 -8,9 -13,12 -6,3 -12,4 -19,4 -8,0 -15,-3 -20,-8 -5,-5 -8,-11 -8,-18 0,-4 1,-7 3,-9 2,-3 4,-4 8,-4 3,0 5,1 7,3 2,3 3,5 3,9 0,1 -1,3 -1,6 0,2 -1,3 -1,4 0,2 1,4 2,5 2,2 4,3 6,3 3,0 5,-2 7,-4 1,-3 2,-7 2,-13 0,-1 0,-3 0,-4l-1 -18c-1,-4 -2,-6 -3,-8 -2,-2 -4,-3 -6,-3 -2,0 -5,-1 -9,-1l-2 1c-1,0 -2,-1 -2,-3l0 -3c0,0 0,0 0,-1 0,-2 1,-3 3,-3 6,0 10,-1 12,-2 3,0 4,-2 5,-4 1,-2 1,-6 1,-13 0,-9 0,-15 -1,-18 -1,-3 -3,-5 -6,-5 -2,0 -4,1 -5,2 -2,1 -2,3 -2,5 0,1 0,3 0,5 1,3 1,6 1,8 0,2 -1,5 -3,6 -1,2 -4,3 -6,3 -4,0 -6,-1 -8,-4 -2,-3 -3,-6 -3,-10 0,-6 3,-12 8,-17 5,-5 12,-8 21,-8 11,0 18,3 24,9 5,7 8,14 8,21 0,6 -2,11 -6,16 -3,4 -8,8 -15,10l-3 0z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M5342 6020c5,-5 9,-8 15,-8 7,0 12,4 17,11 5,7 8,17 8,30 0,13 -3,25 -9,34 -7,9 -15,13 -25,13 -7,0 -13,-2 -18,-5 -4,-4 -8,-10 -11,-18 -3,-8 -5,-19 -5,-32 0,-16 2,-28 7,-38 4,-9 11,-16 19,-21 8,-4 17,-6 27,-6 2,0 4,0 5,1 1,0 1,1 1,2 0,3 0,5 0,6 -1,1 -2,1 -4,1 -4,0 -9,1 -14,3 -5,2 -8,5 -10,9 -2,4 -3,10 -3,18zm12 11c0,-2 -1,-3 -2,-4 -1,-2 -2,-2 -3,-2 -4,0 -6,3 -6,8l0 52c0,2 0,3 1,4 1,1 3,2 4,2 2,0 3,-1 4,-3 1,-1 2,-4 2,-9l0 -48z"
                                />
                                <rect class="fil25 str1" x="5790" y="5457" width="607" height="697" />
                                <rect class="fil25 str1" x="6090" y="4647" width="607" height="697" />
                                <rect class="c_block block_svg_4" data-set="false" id="b37" x="5790" y="5457" width="312" height="222" />
                                <rect class="b_block block_svg_3" data-set="false" id="b12" x="6090" y="4647" width="312" height="222" />
                                <rect class="c_block block_svg_4" data-set="false" id="b42" x="6102" y="5457" width="295" height="222" />
                                <rect class="b_block block_svg_3" data-set="false" id="b11" x="6402" y="4647" width="295" height="222" />
                                <rect class="c_block block_svg_4" id="b39" data-set="false" x="5790" y="5922" width="451" height="230" />
                                <rect class="b_block block_svg_3" data-set="false" id="b27" x="6090" y="5112" width="451" height="230" />
                                <rect class="c_block block_svg_4" data-set="false" id="b40" x="6102" y="5922" width="295" height="230" />
                                <rect class="b_block block_svg_4" data-set="false" id="b26" x="6402" y="5112" width="295" height="230" />
                                <rect class="c_block block_svg_4" data-set="false" id="b38" x="5790" y="5679" width="451" height="243" />
                                <rect class="b_block block_svg_3" data-set="false" id="b24" x="6090" y="4869" width="451" height="243" />
                                <rect class="c_block block_svg_4" data-set="false" id="b41" x="6102" y="5679" width="295" height="243" />
                                <rect class="b_block block_svg_3" data-set="false" id="b25" x="6402" y="4869" width="295" height="243" />
                                <path
                                class="fil4"
                                d="M5905 5559c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5961 5562c14,4 21,12 21,24 0,6 -1,10 -4,15 -3,4 -6,7 -11,9 -4,2 -9,3 -14,3 -7,0 -12,-2 -16,-6 -4,-4 -6,-9 -6,-15 0,-2 0,-5 2,-7 1,-2 3,-3 6,-3 2,0 4,1 6,3 1,2 2,4 2,6 0,2 0,3 -1,6 0,1 0,2 0,3 0,1 0,3 2,4 1,1 2,2 4,2 2,0 4,-1 5,-3 2,-2 2,-6 2,-10 0,-1 0,-2 0,-4l-1 -14c0,-3 -1,-5 -2,-6 -2,-1 -3,-2 -5,-3 -1,0 -3,0 -7,0l-1 0c-2,0 -2,0 -2,-2l0 -2c0,0 0,-1 0,-1 0,-2 0,-3 2,-3 5,0 8,0 10,-1 2,0 3,-2 4,-3 0,-2 1,-5 1,-10 0,-8 -1,-13 -2,-15 0,-3 -2,-4 -4,-4 -2,0 -3,1 -4,2 -1,1 -2,2 -2,3 0,1 0,3 1,5 0,2 0,4 0,6 0,2 0,4 -2,5 -1,1 -3,2 -5,2 -3,0 -5,-1 -6,-3 -2,-2 -3,-5 -3,-8 0,-5 3,-10 7,-14 4,-4 9,-6 17,-6 8,0 14,3 18,8 4,5 7,10 7,16 0,5 -2,9 -5,13 -3,3 -7,6 -12,7l-2 1z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6026 5537l-24 0c-2,0 -3,1 -5,4 0,1 -1,2 -1,3 0,0 -2,1 -6,1 -1,0 -1,-1 -1,-2l0 0 1 -20c0,-2 1,-3 1,-3 1,0 2,-1 3,-1l45 0c1,0 1,1 1,1 1,0 1,0 1,1l0 2c0,1 -1,3 -2,5 -3,5 -6,14 -9,26 -4,12 -6,24 -6,38 0,6 0,9 1,10 0,1 1,2 2,3 1,0 2,2 2,3 0,2 0,4 -1,4 0,0 0,0 -2,0l-24 0c-1,0 -2,0 -2,0 0,0 -1,-1 -1,-3 0,-2 1,-3 1,-3 0,-1 1,-1 2,-2 0,0 1,-1 1,-1 0,-1 0,-2 0,-4 0,-5 1,-12 4,-20 2,-9 6,-17 10,-25l9 -17z"
                                />
                                <path
                                class="fil4"
                                d="M5905 5559c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5961 5562c14,4 21,12 21,24 0,6 -1,10 -4,15 -3,4 -6,7 -11,9 -4,2 -9,3 -14,3 -7,0 -12,-2 -16,-6 -4,-4 -6,-9 -6,-15 0,-2 0,-5 2,-7 1,-2 3,-3 6,-3 2,0 4,1 6,3 1,2 2,4 2,6 0,2 0,3 -1,6 0,1 0,2 0,3 0,1 0,3 2,4 1,1 2,2 4,2 2,0 4,-1 5,-3 2,-2 2,-6 2,-10 0,-1 0,-2 0,-4l-1 -14c0,-3 -1,-5 -2,-6 -2,-1 -3,-2 -5,-3 -1,0 -3,0 -7,0l-1 0c-2,0 -2,0 -2,-2l0 -2c0,0 0,-1 0,-1 0,-2 0,-3 2,-3 5,0 8,0 10,-1 2,0 3,-2 4,-3 0,-2 1,-5 1,-10 0,-8 -1,-13 -2,-15 0,-3 -2,-4 -4,-4 -2,0 -3,1 -4,2 -1,1 -2,2 -2,3 0,1 0,3 1,5 0,2 0,4 0,6 0,2 0,4 -2,5 -1,1 -3,2 -5,2 -3,0 -5,-1 -6,-3 -2,-2 -3,-5 -3,-8 0,-5 3,-10 7,-14 4,-4 9,-6 17,-6 8,0 14,3 18,8 4,5 7,10 7,16 0,5 -2,9 -5,13 -3,3 -7,6 -12,7l-2 1z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6026 5537l-24 0c-2,0 -3,1 -5,4 0,1 -1,2 -1,3 0,0 -2,1 -6,1 -1,0 -1,-1 -1,-2l0 0 1 -20c0,-2 1,-3 1,-3 1,0 2,-1 3,-1l45 0c1,0 1,1 1,1 1,0 1,0 1,1l0 2c0,1 -1,3 -2,5 -3,5 -6,14 -9,26 -4,12 -6,24 -6,38 0,6 0,9 1,10 0,1 1,2 2,3 1,0 2,2 2,3 0,2 0,4 -1,4 0,0 0,0 -2,0l-24 0c-1,0 -2,0 -2,0 0,0 -1,-1 -1,-3 0,-2 1,-3 1,-3 0,-1 1,-1 2,-2 0,0 1,-1 1,-1 0,-1 0,-2 0,-4 0,-5 1,-12 4,-20 2,-9 6,-17 10,-25l9 -17z"
                                />
                                <path
                                class="fil4"
                                d="M5905 5559c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5961 5562c14,4 21,12 21,24 0,6 -1,10 -4,15 -3,4 -6,7 -11,9 -4,2 -9,3 -14,3 -7,0 -12,-2 -16,-6 -4,-4 -6,-9 -6,-15 0,-2 0,-5 2,-7 1,-2 3,-3 6,-3 2,0 4,1 6,3 1,2 2,4 2,6 0,2 0,3 -1,6 0,1 0,2 0,3 0,1 0,3 2,4 1,1 2,2 4,2 2,0 4,-1 5,-3 2,-2 2,-6 2,-10 0,-1 0,-2 0,-4l-1 -14c0,-3 -1,-5 -2,-6 -2,-1 -3,-2 -5,-3 -1,0 -3,0 -7,0l-1 0c-2,0 -2,0 -2,-2l0 -2c0,0 0,-1 0,-1 0,-2 0,-3 2,-3 5,0 8,0 10,-1 2,0 3,-2 4,-3 0,-2 1,-5 1,-10 0,-8 -1,-13 -2,-15 0,-3 -2,-4 -4,-4 -2,0 -3,1 -4,2 -1,1 -2,2 -2,3 0,1 0,3 1,5 0,2 0,4 0,6 0,2 0,4 -2,5 -1,1 -3,2 -5,2 -3,0 -5,-1 -6,-3 -2,-2 -3,-5 -3,-8 0,-5 3,-10 7,-14 4,-4 9,-6 17,-6 8,0 14,3 18,8 4,5 7,10 7,16 0,5 -2,9 -5,13 -3,3 -7,6 -12,7l-2 1z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6026 5537l-24 0c-2,0 -3,1 -5,4 0,1 -1,2 -1,3 0,0 -2,1 -6,1 -1,0 -1,-1 -1,-2l0 0 1 -20c0,-2 1,-3 1,-3 1,0 2,-1 3,-1l45 0c1,0 1,1 1,1 1,0 1,0 1,1l0 2c0,1 -1,3 -2,5 -3,5 -6,14 -9,26 -4,12 -6,24 -6,38 0,6 0,9 1,10 0,1 1,2 2,3 1,0 2,2 2,3 0,2 0,4 -1,4 0,0 0,0 -2,0l-24 0c-1,0 -2,0 -2,0 0,0 -1,-1 -1,-3 0,-2 1,-3 1,-3 0,-1 1,-1 2,-2 0,0 1,-1 1,-1 0,-1 0,-2 0,-4 0,-5 1,-12 4,-20 2,-9 6,-17 10,-25l9 -17z"
                                />
                                <path
                                class="fil4"
                                d="M5905 5559c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5961 5562c14,4 21,12 21,24 0,6 -1,10 -4,15 -3,4 -6,7 -11,9 -4,2 -9,3 -14,3 -7,0 -12,-2 -16,-6 -4,-4 -6,-9 -6,-15 0,-2 0,-5 2,-7 1,-2 3,-3 6,-3 2,0 4,1 6,3 1,2 2,4 2,6 0,2 0,3 -1,6 0,1 0,2 0,3 0,1 0,3 2,4 1,1 2,2 4,2 2,0 4,-1 5,-3 2,-2 2,-6 2,-10 0,-1 0,-2 0,-4l-1 -14c0,-3 -1,-5 -2,-6 -2,-1 -3,-2 -5,-3 -1,0 -3,0 -7,0l-1 0c-2,0 -2,0 -2,-2l0 -2c0,0 0,-1 0,-1 0,-2 0,-3 2,-3 5,0 8,0 10,-1 2,0 3,-2 4,-3 0,-2 1,-5 1,-10 0,-8 -1,-13 -2,-15 0,-3 -2,-4 -4,-4 -2,0 -3,1 -4,2 -1,1 -2,2 -2,3 0,1 0,3 1,5 0,2 0,4 0,6 0,2 0,4 -2,5 -1,1 -3,2 -5,2 -3,0 -5,-1 -6,-3 -2,-2 -3,-5 -3,-8 0,-5 3,-10 7,-14 4,-4 9,-6 17,-6 8,0 14,3 18,8 4,5 7,10 7,16 0,5 -2,9 -5,13 -3,3 -7,6 -12,7l-2 1z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6026 5537l-24 0c-2,0 -3,1 -5,4 0,1 -1,2 -1,3 0,0 -2,1 -6,1 -1,0 -1,-1 -1,-2l0 0 1 -20c0,-2 1,-3 1,-3 1,0 2,-1 3,-1l45 0c1,0 1,1 1,1 1,0 1,0 1,1l0 2c0,1 -1,3 -2,5 -3,5 -6,14 -9,26 -4,12 -6,24 -6,38 0,6 0,9 1,10 0,1 1,2 2,3 1,0 2,2 2,3 0,2 0,4 -1,4 0,0 0,0 -2,0l-24 0c-1,0 -2,0 -2,0 0,0 -1,-1 -1,-3 0,-2 1,-3 1,-3 0,-1 1,-1 2,-2 0,0 1,-1 1,-1 0,-1 0,-2 0,-4 0,-5 1,-12 4,-20 2,-9 6,-17 10,-25l9 -17z"
                                />
                                <path
                                class="fil4"
                                d="M6205 4749c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6239 4734c-4,1 -7,1 -9,1 -2,0 -2,0 -2,-2l0 -2c0,-1 0,-1 0,-2 1,0 2,-1 3,-1 2,-1 4,-3 8,-5 3,-2 6,-6 9,-10 2,-3 4,-4 4,-5 1,0 1,0 2,0l5 0 0 84c0,1 1,2 2,2 1,1 2,1 2,2 1,1 1,2 1,5 0,1 -1,1 -2,1l-27 0c-1,0 -2,0 -2,0 0,-1 0,-1 0,-3 0,-2 0,-3 0,-3 0,-1 1,-1 2,-2 3,0 4,-1 4,-3l0 -57z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6285 4785l30 0c1,0 2,-1 3,-2 0,0 1,-2 2,-5 0,-1 0,-2 1,-2 0,-1 1,-1 3,-1 2,0 3,1 3,2 0,0 0,0 0,1 0,1 0,3 -1,7 -1,5 -1,8 -2,12 -1,3 -1,5 -2,5 0,0 -1,0 -2,0l-46 0 0 -13c0,-2 1,-5 5,-7 1,-2 5,-6 11,-14 6,-7 10,-13 12,-18 1,-5 2,-11 2,-19 0,-6 0,-11 -2,-12 -1,-2 -3,-3 -5,-3 -2,0 -3,0 -4,1 -1,1 -2,3 -2,4 0,1 0,2 0,4 1,1 1,3 1,5 0,3 -1,6 -3,8 -1,2 -3,3 -6,3 -2,0 -5,-1 -6,-3 -2,-2 -2,-5 -2,-8 0,-6 2,-11 6,-16 5,-4 11,-6 19,-6 8,0 14,3 19,7 5,5 8,12 8,20 0,4 -1,8 -3,12 -2,4 -4,8 -7,11 -3,3 -8,7 -14,11 -8,7 -14,12 -18,16z"
                                />
                                <path
                                class="fil4"
                                d="M6205 5559c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6275 5579l5 0c1,0 2,0 2,0 1,1 1,2 1,3l0 3c0,1 0,2 -1,2 0,1 -1,1 -2,1l-5 0 0 11c0,3 1,4 3,6 1,0 2,1 2,3l0 2c0,1 0,2 -1,2 0,0 -1,0 -2,0l-24 0c-1,0 -2,0 -2,0 -1,-1 -1,-2 -1,-4 0,-2 1,-3 2,-3 1,-1 2,-2 2,-4l0 -13 -23 0c-1,0 -2,0 -2,0 0,-1 0,-1 0,-2l0 -7c0,-1 0,-1 0,-2 0,0 1,-2 2,-4l33 -52c1,-1 1,-2 2,-2 1,-1 2,-1 5,-1 2,0 3,0 3,0 1,1 1,1 1,2l0 59zm-21 -29l-18 29 18 0 0 -29z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6299 5595l29 0c1,0 3,-1 3,-2 1,0 2,-2 2,-5 0,-1 1,-2 1,-2 1,-1 2,-1 4,-1 2,0 3,1 3,2 0,0 0,0 0,1 0,1 -1,3 -1,7 -1,5 -2,8 -2,12 -1,3 -2,5 -2,5 0,0 -1,0 -3,0l-45 0 0 -13c0,-2 1,-5 4,-7 2,-2 6,-6 12,-14 6,-7 10,-13 11,-18 2,-5 3,-11 3,-19 0,-6 -1,-11 -2,-12 -1,-2 -3,-3 -5,-3 -2,0 -4,0 -5,1 -1,1 -1,3 -1,4 0,1 0,2 0,4 0,1 0,3 0,5 0,3 0,6 -2,8 -2,2 -4,3 -6,3 -3,0 -5,-1 -6,-3 -2,-2 -3,-5 -3,-8 0,-6 3,-11 7,-16 5,-4 11,-6 18,-6 8,0 15,3 20,7 5,5 7,12 7,20 0,4 -1,8 -2,12 -2,4 -5,8 -8,11 -3,3 -7,7 -13,11 -8,7 -14,12 -18,16z"
                                />
                                <path
                                class="fil4"
                                d="M6205 5559c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6275 5579l5 0c1,0 2,0 2,0 1,1 1,2 1,3l0 3c0,1 0,2 -1,2 0,1 -1,1 -2,1l-5 0 0 11c0,3 1,4 3,6 1,0 2,1 2,3l0 2c0,1 0,2 -1,2 0,0 -1,0 -2,0l-24 0c-1,0 -2,0 -2,0 -1,-1 -1,-2 -1,-4 0,-2 1,-3 2,-3 1,-1 2,-2 2,-4l0 -13 -23 0c-1,0 -2,0 -2,0 0,-1 0,-1 0,-2l0 -7c0,-1 0,-1 0,-2 0,0 1,-2 2,-4l33 -52c1,-1 1,-2 2,-2 1,-1 2,-1 5,-1 2,0 3,0 3,0 1,1 1,1 1,2l0 59zm-21 -29l-18 29 18 0 0 -29z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6299 5595l29 0c1,0 3,-1 3,-2 1,0 2,-2 2,-5 0,-1 1,-2 1,-2 1,-1 2,-1 4,-1 2,0 3,1 3,2 0,0 0,0 0,1 0,1 -1,3 -1,7 -1,5 -2,8 -2,12 -1,3 -2,5 -2,5 0,0 -1,0 -3,0l-45 0 0 -13c0,-2 1,-5 4,-7 2,-2 6,-6 12,-14 6,-7 10,-13 11,-18 2,-5 3,-11 3,-19 0,-6 -1,-11 -2,-12 -1,-2 -3,-3 -5,-3 -2,0 -4,0 -5,1 -1,1 -1,3 -1,4 0,1 0,2 0,4 0,1 0,3 0,5 0,3 0,6 -2,8 -2,2 -4,3 -6,3 -3,0 -5,-1 -6,-3 -2,-2 -3,-5 -3,-8 0,-6 3,-11 7,-16 5,-4 11,-6 18,-6 8,0 15,3 20,7 5,5 7,12 7,20 0,4 -1,8 -2,12 -2,4 -5,8 -8,11 -3,3 -7,7 -13,11 -8,7 -14,12 -18,16z"
                                />
                                <path
                                class="fil4"
                                d="M6205 5559c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6275 5579l5 0c1,0 2,0 2,0 1,1 1,2 1,3l0 3c0,1 0,2 -1,2 0,1 -1,1 -2,1l-5 0 0 11c0,3 1,4 3,6 1,0 2,1 2,3l0 2c0,1 0,2 -1,2 0,0 -1,0 -2,0l-24 0c-1,0 -2,0 -2,0 -1,-1 -1,-2 -1,-4 0,-2 1,-3 2,-3 1,-1 2,-2 2,-4l0 -13 -23 0c-1,0 -2,0 -2,0 0,-1 0,-1 0,-2l0 -7c0,-1 0,-1 0,-2 0,0 1,-2 2,-4l33 -52c1,-1 1,-2 2,-2 1,-1 2,-1 5,-1 2,0 3,0 3,0 1,1 1,1 1,2l0 59zm-21 -29l-18 29 18 0 0 -29z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6299 5595l29 0c1,0 3,-1 3,-2 1,0 2,-2 2,-5 0,-1 1,-2 1,-2 1,-1 2,-1 4,-1 2,0 3,1 3,2 0,0 0,0 0,1 0,1 -1,3 -1,7 -1,5 -2,8 -2,12 -1,3 -2,5 -2,5 0,0 -1,0 -3,0l-45 0 0 -13c0,-2 1,-5 4,-7 2,-2 6,-6 12,-14 6,-7 10,-13 11,-18 2,-5 3,-11 3,-19 0,-6 -1,-11 -2,-12 -1,-2 -3,-3 -5,-3 -2,0 -4,0 -5,1 -1,1 -1,3 -1,4 0,1 0,2 0,4 0,1 0,3 0,5 0,3 0,6 -2,8 -2,2 -4,3 -6,3 -3,0 -5,-1 -6,-3 -2,-2 -3,-5 -3,-8 0,-6 3,-11 7,-16 5,-4 11,-6 18,-6 8,0 15,3 20,7 5,5 7,12 7,20 0,4 -1,8 -2,12 -2,4 -5,8 -8,11 -3,3 -7,7 -13,11 -8,7 -14,12 -18,16z"
                                />
                                <path
                                class="fil4"
                                d="M6505 4749c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6539 4734c-4,1 -7,1 -9,1 -2,0 -2,0 -2,-2l0 -2c0,-1 0,-1 0,-2 1,0 2,-1 3,-1 2,-1 4,-3 8,-5 3,-2 6,-6 9,-10 2,-3 4,-4 4,-5 1,0 1,0 2,0l5 0 0 84c0,1 1,2 2,2 1,1 2,1 2,2 1,1 1,2 1,5 0,1 -1,1 -2,1l-27 0c-1,0 -2,0 -2,0 0,-1 0,-1 0,-3 0,-2 0,-3 0,-3 0,-1 1,-1 2,-2 3,0 4,-1 4,-3l0 -57z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6583 4734c-3,1 -6,1 -9,1 -1,0 -1,0 -1,-2l0 -2c0,-1 0,-1 0,-2 0,0 1,-1 3,-1 2,-1 4,-3 7,-5 4,-2 7,-6 10,-10 2,-3 4,-4 4,-5 0,0 1,0 2,0l5 0 0 84c0,1 1,2 2,2 1,1 2,1 2,2 0,1 1,2 1,5 0,1 -1,1 -3,1l-26 0c-1,0 -2,0 -2,0 -1,-1 -1,-1 -1,-3 0,-2 0,-3 1,-3 0,-1 1,-1 2,-2 2,0 3,-1 3,-3l0 -57z"
                                />
                                <path
                                class="fil4"
                                d="M6205 5789c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6275 5809l5 0c1,0 2,0 2,0 1,1 1,2 1,3l0 3c0,1 0,2 -1,2 0,1 -1,1 -2,1l-5 0 0 11c0,3 1,4 3,6 1,0 2,1 2,3l0 2c0,1 0,2 -1,2 0,0 -1,0 -2,0l-24 0c-1,0 -2,0 -2,0 -1,-1 -1,-2 -1,-4 0,-2 1,-3 2,-3 1,-1 2,-2 2,-4l0 -13 -23 0c-1,0 -2,0 -2,0 0,-1 0,-1 0,-2l0 -7c0,-1 0,-1 0,-2 0,0 1,-2 2,-4l33 -52c1,-1 1,-2 2,-2 1,-1 2,-1 5,-1 2,0 3,0 3,0 1,1 1,1 1,2l0 59zm-21 -29l-18 29 18 0 0 -29z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6297 5774c-4,1 -7,1 -9,1 -1,0 -2,0 -2,-2l0 -2c0,-1 0,-1 1,-2 0,0 1,-1 2,-1 2,-1 5,-3 8,-5 3,-2 6,-6 9,-10 3,-3 4,-4 5,-5 0,0 1,0 2,0l5 0 0 84c0,1 0,2 2,2 1,1 2,1 2,2 0,1 0,2 0,5 0,1 -1,1 -2,1l-27 0c-1,0 -1,0 -2,0 0,-1 0,-1 0,-3 0,-2 0,-3 0,-3 0,-1 1,-1 3,-2 2,0 3,-1 3,-3l0 -57z"
                                />
                                <path
                                class="fil4"
                                d="M6205 5789c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6275 5809l5 0c1,0 2,0 2,0 1,1 1,2 1,3l0 3c0,1 0,2 -1,2 0,1 -1,1 -2,1l-5 0 0 11c0,3 1,4 3,6 1,0 2,1 2,3l0 2c0,1 0,2 -1,2 0,0 -1,0 -2,0l-24 0c-1,0 -2,0 -2,0 -1,-1 -1,-2 -1,-4 0,-2 1,-3 2,-3 1,-1 2,-2 2,-4l0 -13 -23 0c-1,0 -2,0 -2,0 0,-1 0,-1 0,-2l0 -7c0,-1 0,-1 0,-2 0,0 1,-2 2,-4l33 -52c1,-1 1,-2 2,-2 1,-1 2,-1 5,-1 2,0 3,0 3,0 1,1 1,1 1,2l0 59zm-21 -29l-18 29 18 0 0 -29z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6297 5774c-4,1 -7,1 -9,1 -1,0 -2,0 -2,-2l0 -2c0,-1 0,-1 1,-2 0,0 1,-1 2,-1 2,-1 5,-3 8,-5 3,-2 6,-6 9,-10 3,-3 4,-4 5,-5 0,0 1,0 2,0l5 0 0 84c0,1 0,2 2,2 1,1 2,1 2,2 0,1 0,2 0,5 0,1 -1,1 -2,1l-27 0c-1,0 -1,0 -2,0 0,-1 0,-1 0,-3 0,-2 0,-3 0,-3 0,-1 1,-1 3,-2 2,0 3,-1 3,-3l0 -57z"
                                />
                                <path
                                class="fil4"
                                d="M6205 5789c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6275 5809l5 0c1,0 2,0 2,0 1,1 1,2 1,3l0 3c0,1 0,2 -1,2 0,1 -1,1 -2,1l-5 0 0 11c0,3 1,4 3,6 1,0 2,1 2,3l0 2c0,1 0,2 -1,2 0,0 -1,0 -2,0l-24 0c-1,0 -2,0 -2,0 -1,-1 -1,-2 -1,-4 0,-2 1,-3 2,-3 1,-1 2,-2 2,-4l0 -13 -23 0c-1,0 -2,0 -2,0 0,-1 0,-1 0,-2l0 -7c0,-1 0,-1 0,-2 0,0 1,-2 2,-4l33 -52c1,-1 1,-2 2,-2 1,-1 2,-1 5,-1 2,0 3,0 3,0 1,1 1,1 1,2l0 59zm-21 -29l-18 29 18 0 0 -29z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6297 5774c-4,1 -7,1 -9,1 -1,0 -2,0 -2,-2l0 -2c0,-1 0,-1 1,-2 0,0 1,-1 2,-1 2,-1 5,-3 8,-5 3,-2 6,-6 9,-10 3,-3 4,-4 5,-5 0,0 1,0 2,0l5 0 0 84c0,1 0,2 2,2 1,1 2,1 2,2 0,1 0,2 0,5 0,1 -1,1 -2,1l-27 0c-1,0 -1,0 -2,0 0,-1 0,-1 0,-3 0,-2 0,-3 0,-3 0,-1 1,-1 3,-2 2,0 3,-1 3,-3l0 -57z"
                                />
                                <path
                                class="fil4"
                                d="M6205 5789c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6275 5809l5 0c1,0 2,0 2,0 1,1 1,2 1,3l0 3c0,1 0,2 -1,2 0,1 -1,1 -2,1l-5 0 0 11c0,3 1,4 3,6 1,0 2,1 2,3l0 2c0,1 0,2 -1,2 0,0 -1,0 -2,0l-24 0c-1,0 -2,0 -2,0 -1,-1 -1,-2 -1,-4 0,-2 1,-3 2,-3 1,-1 2,-2 2,-4l0 -13 -23 0c-1,0 -2,0 -2,0 0,-1 0,-1 0,-2l0 -7c0,-1 0,-1 0,-2 0,0 1,-2 2,-4l33 -52c1,-1 1,-2 2,-2 1,-1 2,-1 5,-1 2,0 3,0 3,0 1,1 1,1 1,2l0 59zm-21 -29l-18 29 18 0 0 -29z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6297 5774c-4,1 -7,1 -9,1 -1,0 -2,0 -2,-2l0 -2c0,-1 0,-1 1,-2 0,0 1,-1 2,-1 2,-1 5,-3 8,-5 3,-2 6,-6 9,-10 3,-3 4,-4 5,-5 0,0 1,0 2,0l5 0 0 84c0,1 0,2 2,2 1,1 2,1 2,2 0,1 0,2 0,5 0,1 -1,1 -2,1l-27 0c-1,0 -1,0 -2,0 0,-1 0,-1 0,-3 0,-2 0,-3 0,-3 0,-1 1,-1 3,-2 2,0 3,-1 3,-3l0 -57z"
                                />
                                <path
                                class="fil4"
                                d="M6505 4979c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6541 5015l29 0c1,0 2,-1 3,-2 1,0 1,-2 2,-5 0,-1 1,-2 1,-2 1,-1 2,-1 3,-1 3,0 4,1 4,2 0,0 0,0 0,1 -1,1 -1,3 -2,7 0,5 -1,8 -2,12 0,3 -1,5 -1,5 -1,0 -1,0 -3,0l-46 0 0 -13c0,-2 2,-5 5,-7 2,-2 5,-6 11,-14 6,-7 10,-13 12,-18 2,-5 3,-11 3,-19 0,-6 -1,-11 -2,-12 -2,-2 -3,-3 -6,-3 -2,0 -3,0 -4,1 -1,1 -2,3 -2,4 0,1 1,2 1,4 0,1 0,3 0,5 0,3 -1,6 -2,8 -2,2 -4,3 -6,3 -3,0 -5,-1 -7,-3 -1,-2 -2,-5 -2,-8 0,-6 2,-11 7,-16 4,-4 10,-6 18,-6 8,0 14,3 19,7 5,5 8,12 8,20 0,4 -1,8 -3,12 -2,4 -4,8 -7,11 -3,3 -8,7 -14,11 -8,7 -14,12 -17,16z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6595 4939l28 0c1,0 2,0 3,0 0,-1 1,-2 1,-2 1,0 1,0 2,0 2,0 3,0 3,1 1,0 1,0 1,1 0,0 0,1 0,2l-1 13c0,1 -1,1 -1,2 0,0 -1,0 -2,0l-27 0 -1 18c3,-2 8,-4 12,-4 8,0 14,3 19,9 5,6 8,13 8,22 0,10 -3,17 -9,23 -6,6 -13,9 -21,9 -7,0 -12,-2 -16,-6 -4,-5 -6,-9 -6,-14 0,-3 1,-5 3,-7 1,-2 3,-3 6,-3 2,0 4,1 5,2 2,2 2,4 2,7 0,1 0,2 0,4 -1,2 -1,3 -1,4 0,1 1,3 2,4 1,1 2,2 4,2 2,0 4,-1 5,-2 1,-1 2,-2 2,-4 1,-1 1,-5 1,-10l0 -11c0,-8 -1,-13 -2,-16 -1,-3 -3,-4 -6,-4 -4,0 -7,2 -9,8 0,1 -1,2 -1,2 0,0 -1,0 -2,0l-3 1c-1,0 -2,-1 -2,-2 0,0 0,-1 0,-2l3 -47z"
                                />
                                <path
                                class="fil4"
                                d="M5905 5789c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5961 5792c14,4 21,12 21,24 0,6 -1,10 -4,15 -3,4 -6,7 -11,9 -4,2 -9,3 -14,3 -7,0 -12,-2 -16,-6 -4,-4 -6,-9 -6,-15 0,-2 0,-5 2,-7 1,-2 3,-3 6,-3 2,0 4,1 6,3 1,2 2,4 2,6 0,2 0,3 -1,6 0,1 0,2 0,3 0,1 0,3 2,4 1,1 2,2 4,2 2,0 4,-1 5,-3 2,-2 2,-6 2,-10 0,-1 0,-2 0,-4l-1 -14c0,-3 -1,-5 -2,-6 -2,-1 -3,-2 -5,-3 -1,0 -3,0 -7,0l-1 0c-2,0 -2,0 -2,-2l0 -2c0,0 0,-1 0,-1 0,-2 0,-3 2,-3 5,0 8,0 10,-1 2,0 3,-2 4,-3 0,-2 1,-5 1,-10 0,-8 -1,-13 -2,-15 0,-3 -2,-4 -4,-4 -2,0 -3,1 -4,2 -1,1 -2,2 -2,3 0,1 0,3 1,5 0,2 0,4 0,6 0,2 0,4 -2,5 -1,1 -3,2 -5,2 -3,0 -5,-1 -6,-3 -2,-2 -3,-5 -3,-8 0,-5 3,-10 7,-14 4,-4 9,-6 17,-6 8,0 14,3 18,8 4,5 7,10 7,16 0,5 -2,9 -5,13 -3,3 -7,6 -12,7l-2 1z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6000 5795c-7,-6 -11,-14 -11,-23 0,-7 2,-13 7,-17 4,-5 10,-7 18,-7 8,0 14,2 18,6 4,5 7,10 7,15 0,8 -4,14 -12,19 5,4 8,8 10,12 2,4 3,8 3,13 0,10 -3,17 -8,22 -5,6 -12,8 -19,8 -8,0 -14,-2 -19,-7 -5,-5 -7,-11 -7,-19 0,-9 4,-17 13,-22zm21 -12c3,-3 5,-7 5,-13 0,-10 -4,-14 -11,-14 -3,0 -5,1 -7,3 -2,2 -3,4 -3,7 0,2 1,5 4,8 2,2 6,6 12,9zm-15 17c-2,1 -3,3 -4,6 -1,2 -1,5 -1,10 0,6 1,11 3,14 2,3 5,5 9,5 3,0 6,-1 9,-3 2,-2 3,-5 3,-9 0,-3 -1,-6 -3,-9 -1,-2 -4,-5 -8,-8l-8 -6z"
                                />
                                <path
                                class="fil4"
                                d="M5905 5789c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5961 5792c14,4 21,12 21,24 0,6 -1,10 -4,15 -3,4 -6,7 -11,9 -4,2 -9,3 -14,3 -7,0 -12,-2 -16,-6 -4,-4 -6,-9 -6,-15 0,-2 0,-5 2,-7 1,-2 3,-3 6,-3 2,0 4,1 6,3 1,2 2,4 2,6 0,2 0,3 -1,6 0,1 0,2 0,3 0,1 0,3 2,4 1,1 2,2 4,2 2,0 4,-1 5,-3 2,-2 2,-6 2,-10 0,-1 0,-2 0,-4l-1 -14c0,-3 -1,-5 -2,-6 -2,-1 -3,-2 -5,-3 -1,0 -3,0 -7,0l-1 0c-2,0 -2,0 -2,-2l0 -2c0,0 0,-1 0,-1 0,-2 0,-3 2,-3 5,0 8,0 10,-1 2,0 3,-2 4,-3 0,-2 1,-5 1,-10 0,-8 -1,-13 -2,-15 0,-3 -2,-4 -4,-4 -2,0 -3,1 -4,2 -1,1 -2,2 -2,3 0,1 0,3 1,5 0,2 0,4 0,6 0,2 0,4 -2,5 -1,1 -3,2 -5,2 -3,0 -5,-1 -6,-3 -2,-2 -3,-5 -3,-8 0,-5 3,-10 7,-14 4,-4 9,-6 17,-6 8,0 14,3 18,8 4,5 7,10 7,16 0,5 -2,9 -5,13 -3,3 -7,6 -12,7l-2 1z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6000 5795c-7,-6 -11,-14 -11,-23 0,-7 2,-13 7,-17 4,-5 10,-7 18,-7 8,0 14,2 18,6 4,5 7,10 7,15 0,8 -4,14 -12,19 5,4 8,8 10,12 2,4 3,8 3,13 0,10 -3,17 -8,22 -5,6 -12,8 -19,8 -8,0 -14,-2 -19,-7 -5,-5 -7,-11 -7,-19 0,-9 4,-17 13,-22zm21 -12c3,-3 5,-7 5,-13 0,-10 -4,-14 -11,-14 -3,0 -5,1 -7,3 -2,2 -3,4 -3,7 0,2 1,5 4,8 2,2 6,6 12,9zm-15 17c-2,1 -3,3 -4,6 -1,2 -1,5 -1,10 0,6 1,11 3,14 2,3 5,5 9,5 3,0 6,-1 9,-3 2,-2 3,-5 3,-9 0,-3 -1,-6 -3,-9 -1,-2 -4,-5 -8,-8l-8 -6z"
                                />
                                <path
                                class="fil4"
                                d="M5905 5789c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5961 5792c14,4 21,12 21,24 0,6 -1,10 -4,15 -3,4 -6,7 -11,9 -4,2 -9,3 -14,3 -7,0 -12,-2 -16,-6 -4,-4 -6,-9 -6,-15 0,-2 0,-5 2,-7 1,-2 3,-3 6,-3 2,0 4,1 6,3 1,2 2,4 2,6 0,2 0,3 -1,6 0,1 0,2 0,3 0,1 0,3 2,4 1,1 2,2 4,2 2,0 4,-1 5,-3 2,-2 2,-6 2,-10 0,-1 0,-2 0,-4l-1 -14c0,-3 -1,-5 -2,-6 -2,-1 -3,-2 -5,-3 -1,0 -3,0 -7,0l-1 0c-2,0 -2,0 -2,-2l0 -2c0,0 0,-1 0,-1 0,-2 0,-3 2,-3 5,0 8,0 10,-1 2,0 3,-2 4,-3 0,-2 1,-5 1,-10 0,-8 -1,-13 -2,-15 0,-3 -2,-4 -4,-4 -2,0 -3,1 -4,2 -1,1 -2,2 -2,3 0,1 0,3 1,5 0,2 0,4 0,6 0,2 0,4 -2,5 -1,1 -3,2 -5,2 -3,0 -5,-1 -6,-3 -2,-2 -3,-5 -3,-8 0,-5 3,-10 7,-14 4,-4 9,-6 17,-6 8,0 14,3 18,8 4,5 7,10 7,16 0,5 -2,9 -5,13 -3,3 -7,6 -12,7l-2 1z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6000 5795c-7,-6 -11,-14 -11,-23 0,-7 2,-13 7,-17 4,-5 10,-7 18,-7 8,0 14,2 18,6 4,5 7,10 7,15 0,8 -4,14 -12,19 5,4 8,8 10,12 2,4 3,8 3,13 0,10 -3,17 -8,22 -5,6 -12,8 -19,8 -8,0 -14,-2 -19,-7 -5,-5 -7,-11 -7,-19 0,-9 4,-17 13,-22zm21 -12c3,-3 5,-7 5,-13 0,-10 -4,-14 -11,-14 -3,0 -5,1 -7,3 -2,2 -3,4 -3,7 0,2 1,5 4,8 2,2 6,6 12,9zm-15 17c-2,1 -3,3 -4,6 -1,2 -1,5 -1,10 0,6 1,11 3,14 2,3 5,5 9,5 3,0 6,-1 9,-3 2,-2 3,-5 3,-9 0,-3 -1,-6 -3,-9 -1,-2 -4,-5 -8,-8l-8 -6z"
                                />
                                <path
                                class="fil4"
                                d="M5905 5789c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5961 5792c14,4 21,12 21,24 0,6 -1,10 -4,15 -3,4 -6,7 -11,9 -4,2 -9,3 -14,3 -7,0 -12,-2 -16,-6 -4,-4 -6,-9 -6,-15 0,-2 0,-5 2,-7 1,-2 3,-3 6,-3 2,0 4,1 6,3 1,2 2,4 2,6 0,2 0,3 -1,6 0,1 0,2 0,3 0,1 0,3 2,4 1,1 2,2 4,2 2,0 4,-1 5,-3 2,-2 2,-6 2,-10 0,-1 0,-2 0,-4l-1 -14c0,-3 -1,-5 -2,-6 -2,-1 -3,-2 -5,-3 -1,0 -3,0 -7,0l-1 0c-2,0 -2,0 -2,-2l0 -2c0,0 0,-1 0,-1 0,-2 0,-3 2,-3 5,0 8,0 10,-1 2,0 3,-2 4,-3 0,-2 1,-5 1,-10 0,-8 -1,-13 -2,-15 0,-3 -2,-4 -4,-4 -2,0 -3,1 -4,2 -1,1 -2,2 -2,3 0,1 0,3 1,5 0,2 0,4 0,6 0,2 0,4 -2,5 -1,1 -3,2 -5,2 -3,0 -5,-1 -6,-3 -2,-2 -3,-5 -3,-8 0,-5 3,-10 7,-14 4,-4 9,-6 17,-6 8,0 14,3 18,8 4,5 7,10 7,16 0,5 -2,9 -5,13 -3,3 -7,6 -12,7l-2 1z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6000 5795c-7,-6 -11,-14 -11,-23 0,-7 2,-13 7,-17 4,-5 10,-7 18,-7 8,0 14,2 18,6 4,5 7,10 7,15 0,8 -4,14 -12,19 5,4 8,8 10,12 2,4 3,8 3,13 0,10 -3,17 -8,22 -5,6 -12,8 -19,8 -8,0 -14,-2 -19,-7 -5,-5 -7,-11 -7,-19 0,-9 4,-17 13,-22zm21 -12c3,-3 5,-7 5,-13 0,-10 -4,-14 -11,-14 -3,0 -5,1 -7,3 -2,2 -3,4 -3,7 0,2 1,5 4,8 2,2 6,6 12,9zm-15 17c-2,1 -3,3 -4,6 -1,2 -1,5 -1,10 0,6 1,11 3,14 2,3 5,5 9,5 3,0 6,-1 9,-3 2,-2 3,-5 3,-9 0,-3 -1,-6 -3,-9 -1,-2 -4,-5 -8,-8l-8 -6z"
                                />
                                <path
                                class="fil4"
                                d="M6205 4979c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6241 5015l29 0c1,0 2,-1 3,-2 1,0 1,-2 2,-5 0,-1 1,-2 1,-2 1,-1 2,-1 3,-1 3,0 4,1 4,2 0,0 0,0 0,1 -1,1 -1,3 -2,7 0,5 -1,8 -2,12 0,3 -1,5 -1,5 -1,0 -1,0 -3,0l-46 0 0 -13c0,-2 2,-5 5,-7 2,-2 5,-6 11,-14 6,-7 10,-13 12,-18 2,-5 3,-11 3,-19 0,-6 -1,-11 -2,-12 -2,-2 -3,-3 -6,-3 -2,0 -3,0 -4,1 -1,1 -2,3 -2,4 0,1 1,2 1,4 0,1 0,3 0,5 0,3 -1,6 -2,8 -2,2 -4,3 -6,3 -3,0 -5,-1 -7,-3 -1,-2 -2,-5 -2,-8 0,-6 2,-11 7,-16 4,-4 10,-6 18,-6 8,0 14,3 19,7 5,5 8,12 8,20 0,4 -1,8 -3,12 -2,4 -4,8 -7,11 -3,3 -8,7 -14,11 -8,7 -14,12 -17,16z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6333 4999l5 0c1,0 2,0 3,0 0,1 0,2 0,3l0 3c0,1 0,2 0,2 -1,1 -1,1 -3,1l-5 0 0 11c0,3 1,4 3,6 2,0 2,1 2,3l0 2c0,1 0,2 0,2 -1,0 -1,0 -2,0l-25 0c-1,0 -2,0 -2,0 0,-1 0,-2 0,-4 0,-2 0,-3 1,-3 2,-1 3,-2 3,-4l0 -13 -24 0c-1,0 -2,0 -2,0 0,-1 0,-1 0,-2l0 -7c0,-1 0,-1 0,-2 0,0 1,-2 3,-4l32 -52c1,-1 2,-2 2,-2 1,-1 3,-1 5,-1 2,0 3,0 4,0 0,1 0,1 0,2l0 59zm-20 -29l-18 29 18 0 0 -29z"
                                />
                                <path
                                class="fil4"
                                d="M5905 6029c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5961 6032c14,4 21,12 21,24 0,6 -1,10 -4,15 -3,4 -6,7 -11,9 -4,2 -9,3 -14,3 -7,0 -12,-2 -16,-6 -4,-4 -6,-9 -6,-15 0,-2 0,-5 2,-7 1,-2 3,-3 6,-3 2,0 4,1 6,3 1,2 2,4 2,6 0,2 0,3 -1,6 0,1 0,2 0,3 0,1 0,3 2,4 1,1 2,2 4,2 2,0 4,-1 5,-3 2,-2 2,-6 2,-10 0,-1 0,-2 0,-4l-1 -14c0,-3 -1,-5 -2,-6 -2,-1 -3,-2 -5,-3 -1,0 -3,0 -7,0l-1 0c-2,0 -2,0 -2,-2l0 -2c0,0 0,-1 0,-1 0,-2 0,-3 2,-3 5,0 8,0 10,-1 2,0 3,-2 4,-3 0,-2 1,-5 1,-10 0,-8 -1,-13 -2,-15 0,-3 -2,-4 -4,-4 -2,0 -3,1 -4,2 -1,1 -2,2 -2,3 0,1 0,3 1,5 0,2 0,4 0,6 0,2 0,4 -2,5 -1,1 -3,2 -5,2 -3,0 -5,-1 -6,-3 -2,-2 -3,-5 -3,-8 0,-5 3,-10 7,-14 4,-4 9,-6 17,-6 8,0 14,3 18,8 4,5 7,10 7,16 0,5 -2,9 -5,13 -3,3 -7,6 -12,7l-2 1z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6018 6051c-4,4 -7,6 -12,6 -5,0 -9,-3 -13,-8 -4,-6 -6,-13 -6,-23 0,-6 1,-12 3,-17 1,-6 4,-11 8,-15 4,-4 9,-6 16,-6 8,0 15,3 19,10 5,7 8,18 8,34 0,19 -4,32 -12,40 -8,7 -18,11 -31,11 -2,0 -3,0 -4,0 0,0 0,-1 0,-3 0,-2 0,-3 0,-4 0,0 1,0 1,-1 6,0 10,-1 13,-2 3,-2 6,-4 8,-7 1,-2 2,-6 2,-11 0,-1 0,-2 0,-4zm0 -51c0,-3 -2,-5 -4,-5 -3,0 -4,2 -4,6l0 41c0,2 0,3 1,4 0,1 1,2 3,2 1,0 2,-1 3,-2 0,-1 1,-3 1,-5l0 -41z"
                                />
                                <path
                                class="fil4"
                                d="M5905 6029c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5961 6032c14,4 21,12 21,24 0,6 -1,10 -4,15 -3,4 -6,7 -11,9 -4,2 -9,3 -14,3 -7,0 -12,-2 -16,-6 -4,-4 -6,-9 -6,-15 0,-2 0,-5 2,-7 1,-2 3,-3 6,-3 2,0 4,1 6,3 1,2 2,4 2,6 0,2 0,3 -1,6 0,1 0,2 0,3 0,1 0,3 2,4 1,1 2,2 4,2 2,0 4,-1 5,-3 2,-2 2,-6 2,-10 0,-1 0,-2 0,-4l-1 -14c0,-3 -1,-5 -2,-6 -2,-1 -3,-2 -5,-3 -1,0 -3,0 -7,0l-1 0c-2,0 -2,0 -2,-2l0 -2c0,0 0,-1 0,-1 0,-2 0,-3 2,-3 5,0 8,0 10,-1 2,0 3,-2 4,-3 0,-2 1,-5 1,-10 0,-8 -1,-13 -2,-15 0,-3 -2,-4 -4,-4 -2,0 -3,1 -4,2 -1,1 -2,2 -2,3 0,1 0,3 1,5 0,2 0,4 0,6 0,2 0,4 -2,5 -1,1 -3,2 -5,2 -3,0 -5,-1 -6,-3 -2,-2 -3,-5 -3,-8 0,-5 3,-10 7,-14 4,-4 9,-6 17,-6 8,0 14,3 18,8 4,5 7,10 7,16 0,5 -2,9 -5,13 -3,3 -7,6 -12,7l-2 1z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6018 6051c-4,4 -7,6 -12,6 -5,0 -9,-3 -13,-8 -4,-6 -6,-13 -6,-23 0,-6 1,-12 3,-17 1,-6 4,-11 8,-15 4,-4 9,-6 16,-6 8,0 15,3 19,10 5,7 8,18 8,34 0,19 -4,32 -12,40 -8,7 -18,11 -31,11 -2,0 -3,0 -4,0 0,0 0,-1 0,-3 0,-2 0,-3 0,-4 0,0 1,0 1,-1 6,0 10,-1 13,-2 3,-2 6,-4 8,-7 1,-2 2,-6 2,-11 0,-1 0,-2 0,-4zm0 -51c0,-3 -2,-5 -4,-5 -3,0 -4,2 -4,6l0 41c0,2 0,3 1,4 0,1 1,2 3,2 1,0 2,-1 3,-2 0,-1 1,-3 1,-5l0 -41z"
                                />
                                <path
                                class="fil4"
                                d="M5905 6029c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5961 6032c14,4 21,12 21,24 0,6 -1,10 -4,15 -3,4 -6,7 -11,9 -4,2 -9,3 -14,3 -7,0 -12,-2 -16,-6 -4,-4 -6,-9 -6,-15 0,-2 0,-5 2,-7 1,-2 3,-3 6,-3 2,0 4,1 6,3 1,2 2,4 2,6 0,2 0,3 -1,6 0,1 0,2 0,3 0,1 0,3 2,4 1,1 2,2 4,2 2,0 4,-1 5,-3 2,-2 2,-6 2,-10 0,-1 0,-2 0,-4l-1 -14c0,-3 -1,-5 -2,-6 -2,-1 -3,-2 -5,-3 -1,0 -3,0 -7,0l-1 0c-2,0 -2,0 -2,-2l0 -2c0,0 0,-1 0,-1 0,-2 0,-3 2,-3 5,0 8,0 10,-1 2,0 3,-2 4,-3 0,-2 1,-5 1,-10 0,-8 -1,-13 -2,-15 0,-3 -2,-4 -4,-4 -2,0 -3,1 -4,2 -1,1 -2,2 -2,3 0,1 0,3 1,5 0,2 0,4 0,6 0,2 0,4 -2,5 -1,1 -3,2 -5,2 -3,0 -5,-1 -6,-3 -2,-2 -3,-5 -3,-8 0,-5 3,-10 7,-14 4,-4 9,-6 17,-6 8,0 14,3 18,8 4,5 7,10 7,16 0,5 -2,9 -5,13 -3,3 -7,6 -12,7l-2 1z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6018 6051c-4,4 -7,6 -12,6 -5,0 -9,-3 -13,-8 -4,-6 -6,-13 -6,-23 0,-6 1,-12 3,-17 1,-6 4,-11 8,-15 4,-4 9,-6 16,-6 8,0 15,3 19,10 5,7 8,18 8,34 0,19 -4,32 -12,40 -8,7 -18,11 -31,11 -2,0 -3,0 -4,0 0,0 0,-1 0,-3 0,-2 0,-3 0,-4 0,0 1,0 1,-1 6,0 10,-1 13,-2 3,-2 6,-4 8,-7 1,-2 2,-6 2,-11 0,-1 0,-2 0,-4zm0 -51c0,-3 -2,-5 -4,-5 -3,0 -4,2 -4,6l0 41c0,2 0,3 1,4 0,1 1,2 3,2 1,0 2,-1 3,-2 0,-1 1,-3 1,-5l0 -41z"
                                />
                                <path
                                class="fil4"
                                d="M5905 6029c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5961 6032c14,4 21,12 21,24 0,6 -1,10 -4,15 -3,4 -6,7 -11,9 -4,2 -9,3 -14,3 -7,0 -12,-2 -16,-6 -4,-4 -6,-9 -6,-15 0,-2 0,-5 2,-7 1,-2 3,-3 6,-3 2,0 4,1 6,3 1,2 2,4 2,6 0,2 0,3 -1,6 0,1 0,2 0,3 0,1 0,3 2,4 1,1 2,2 4,2 2,0 4,-1 5,-3 2,-2 2,-6 2,-10 0,-1 0,-2 0,-4l-1 -14c0,-3 -1,-5 -2,-6 -2,-1 -3,-2 -5,-3 -1,0 -3,0 -7,0l-1 0c-2,0 -2,0 -2,-2l0 -2c0,0 0,-1 0,-1 0,-2 0,-3 2,-3 5,0 8,0 10,-1 2,0 3,-2 4,-3 0,-2 1,-5 1,-10 0,-8 -1,-13 -2,-15 0,-3 -2,-4 -4,-4 -2,0 -3,1 -4,2 -1,1 -2,2 -2,3 0,1 0,3 1,5 0,2 0,4 0,6 0,2 0,4 -2,5 -1,1 -3,2 -5,2 -3,0 -5,-1 -6,-3 -2,-2 -3,-5 -3,-8 0,-5 3,-10 7,-14 4,-4 9,-6 17,-6 8,0 14,3 18,8 4,5 7,10 7,16 0,5 -2,9 -5,13 -3,3 -7,6 -12,7l-2 1z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6018 6051c-4,4 -7,6 -12,6 -5,0 -9,-3 -13,-8 -4,-6 -6,-13 -6,-23 0,-6 1,-12 3,-17 1,-6 4,-11 8,-15 4,-4 9,-6 16,-6 8,0 15,3 19,10 5,7 8,18 8,34 0,19 -4,32 -12,40 -8,7 -18,11 -31,11 -2,0 -3,0 -4,0 0,0 0,-1 0,-3 0,-2 0,-3 0,-4 0,0 1,0 1,-1 6,0 10,-1 13,-2 3,-2 6,-4 8,-7 1,-2 2,-6 2,-11 0,-1 0,-2 0,-4zm0 -51c0,-3 -2,-5 -4,-5 -3,0 -4,2 -4,6l0 41c0,2 0,3 1,4 0,1 1,2 3,2 1,0 2,-1 3,-2 0,-1 1,-3 1,-5l0 -41z"
                                />
                                <path
                                class="fil4"
                                d="M6205 5219c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6241 5255l29 0c1,0 2,-1 3,-2 1,0 1,-2 2,-5 0,-1 1,-2 1,-2 1,-1 2,-1 3,-1 3,0 4,1 4,2 0,0 0,0 0,1 -1,1 -1,3 -2,7 0,5 -1,8 -2,12 0,3 -1,5 -1,5 -1,0 -1,0 -3,0l-46 0 0 -13c0,-2 2,-5 5,-7 2,-2 5,-6 11,-14 6,-7 10,-13 12,-18 2,-5 3,-11 3,-19 0,-6 -1,-11 -2,-12 -2,-2 -3,-3 -6,-3 -2,0 -3,0 -4,1 -1,1 -2,3 -2,4 0,1 1,2 1,4 0,1 0,3 0,5 0,3 -1,6 -2,8 -2,2 -4,3 -6,3 -3,0 -5,-1 -7,-3 -1,-2 -2,-5 -2,-8 0,-6 2,-11 7,-16 4,-4 10,-6 18,-6 8,0 14,3 19,7 5,5 8,12 8,20 0,4 -1,8 -3,12 -2,4 -4,8 -7,11 -3,3 -8,7 -14,11 -8,7 -14,12 -17,16z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6326 5197l-24 0c-2,0 -3,1 -5,4 0,1 -1,2 -1,3 0,0 -2,1 -6,1 -1,0 -1,-1 -1,-2l0 0 1 -20c0,-2 1,-3 1,-3 1,0 2,-1 3,-1l45 0c1,0 1,1 1,1 1,0 1,0 1,1l0 2c0,1 -1,3 -2,5 -3,5 -6,14 -9,26 -4,12 -6,24 -6,38 0,6 0,9 1,10 0,1 1,2 2,3 1,0 2,2 2,3 0,2 0,4 -1,4 0,0 0,0 -2,0l-24 0c-1,0 -2,0 -2,0 0,0 -1,-1 -1,-3 0,-2 1,-3 1,-3 0,-1 1,-1 2,-2 0,0 1,-1 1,-1 0,-1 0,-2 0,-4 0,-5 1,-12 4,-20 2,-9 6,-17 10,-25l9 -17z"
                                />
                                <path
                                class="fil4"
                                d="M6205 6029c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6275 6049l5 0c1,0 2,0 2,0 1,1 1,2 1,3l0 3c0,1 0,2 -1,2 0,1 -1,1 -2,1l-5 0 0 11c0,3 1,4 3,6 1,0 2,1 2,3l0 2c0,1 0,2 -1,2 0,0 -1,0 -2,0l-24 0c-1,0 -2,0 -2,0 -1,-1 -1,-2 -1,-4 0,-2 1,-3 2,-3 1,-1 2,-2 2,-4l0 -13 -23 0c-1,0 -2,0 -2,0 0,-1 0,-1 0,-2l0 -7c0,-1 0,-1 0,-2 0,0 1,-2 2,-4l33 -52c1,-1 1,-2 2,-2 1,-1 2,-1 5,-1 2,0 3,0 3,0 1,1 1,1 1,2l0 59zm-21 -29l-18 29 18 0 0 -29z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6314 5988c5,0 10,2 14,6 4,4 7,10 9,17 3,6 4,15 4,24 0,16 -3,28 -8,36 -6,8 -12,12 -19,12 -8,0 -14,-4 -19,-11 -5,-8 -8,-20 -8,-36 0,-16 3,-28 8,-36 5,-8 11,-12 19,-12zm4 15c0,-3 0,-5 -1,-6 -1,-1 -2,-1 -3,-1 -3,0 -5,2 -5,7l0 67c0,4 2,6 5,6 1,0 2,-1 3,-2 1,-1 1,-2 1,-4l0 -67z"
                                />
                                <path
                                class="fil4"
                                d="M6205 6029c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6275 6049l5 0c1,0 2,0 2,0 1,1 1,2 1,3l0 3c0,1 0,2 -1,2 0,1 -1,1 -2,1l-5 0 0 11c0,3 1,4 3,6 1,0 2,1 2,3l0 2c0,1 0,2 -1,2 0,0 -1,0 -2,0l-24 0c-1,0 -2,0 -2,0 -1,-1 -1,-2 -1,-4 0,-2 1,-3 2,-3 1,-1 2,-2 2,-4l0 -13 -23 0c-1,0 -2,0 -2,0 0,-1 0,-1 0,-2l0 -7c0,-1 0,-1 0,-2 0,0 1,-2 2,-4l33 -52c1,-1 1,-2 2,-2 1,-1 2,-1 5,-1 2,0 3,0 3,0 1,1 1,1 1,2l0 59zm-21 -29l-18 29 18 0 0 -29z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6314 5988c5,0 10,2 14,6 4,4 7,10 9,17 3,6 4,15 4,24 0,16 -3,28 -8,36 -6,8 -12,12 -19,12 -8,0 -14,-4 -19,-11 -5,-8 -8,-20 -8,-36 0,-16 3,-28 8,-36 5,-8 11,-12 19,-12zm4 15c0,-3 0,-5 -1,-6 -1,-1 -2,-1 -3,-1 -3,0 -5,2 -5,7l0 67c0,4 2,6 5,6 1,0 2,-1 3,-2 1,-1 1,-2 1,-4l0 -67z"
                                />
                                <path
                                class="fil4"
                                d="M6205 6029c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6275 6049l5 0c1,0 2,0 2,0 1,1 1,2 1,3l0 3c0,1 0,2 -1,2 0,1 -1,1 -2,1l-5 0 0 11c0,3 1,4 3,6 1,0 2,1 2,3l0 2c0,1 0,2 -1,2 0,0 -1,0 -2,0l-24 0c-1,0 -2,0 -2,0 -1,-1 -1,-2 -1,-4 0,-2 1,-3 2,-3 1,-1 2,-2 2,-4l0 -13 -23 0c-1,0 -2,0 -2,0 0,-1 0,-1 0,-2l0 -7c0,-1 0,-1 0,-2 0,0 1,-2 2,-4l33 -52c1,-1 1,-2 2,-2 1,-1 2,-1 5,-1 2,0 3,0 3,0 1,1 1,1 1,2l0 59zm-21 -29l-18 29 18 0 0 -29z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6314 5988c5,0 10,2 14,6 4,4 7,10 9,17 3,6 4,15 4,24 0,16 -3,28 -8,36 -6,8 -12,12 -19,12 -8,0 -14,-4 -19,-11 -5,-8 -8,-20 -8,-36 0,-16 3,-28 8,-36 5,-8 11,-12 19,-12zm4 15c0,-3 0,-5 -1,-6 -1,-1 -2,-1 -3,-1 -3,0 -5,2 -5,7l0 67c0,4 2,6 5,6 1,0 2,-1 3,-2 1,-1 1,-2 1,-4l0 -67z"
                                />
                                <path
                                class="fil4"
                                d="M6205 6029c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6275 6049l5 0c1,0 2,0 2,0 1,1 1,2 1,3l0 3c0,1 0,2 -1,2 0,1 -1,1 -2,1l-5 0 0 11c0,3 1,4 3,6 1,0 2,1 2,3l0 2c0,1 0,2 -1,2 0,0 -1,0 -2,0l-24 0c-1,0 -2,0 -2,0 -1,-1 -1,-2 -1,-4 0,-2 1,-3 2,-3 1,-1 2,-2 2,-4l0 -13 -23 0c-1,0 -2,0 -2,0 0,-1 0,-1 0,-2l0 -7c0,-1 0,-1 0,-2 0,0 1,-2 2,-4l33 -52c1,-1 1,-2 2,-2 1,-1 2,-1 5,-1 2,0 3,0 3,0 1,1 1,1 1,2l0 59zm-21 -29l-18 29 18 0 0 -29z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6314 5988c5,0 10,2 14,6 4,4 7,10 9,17 3,6 4,15 4,24 0,16 -3,28 -8,36 -6,8 -12,12 -19,12 -8,0 -14,-4 -19,-11 -5,-8 -8,-20 -8,-36 0,-16 3,-28 8,-36 5,-8 11,-12 19,-12zm4 15c0,-3 0,-5 -1,-6 -1,-1 -2,-1 -3,-1 -3,0 -5,2 -5,7l0 67c0,4 2,6 5,6 1,0 2,-1 3,-2 1,-1 1,-2 1,-4l0 -67z"
                                />
                                <path
                                class="fil4"
                                d="M6505 5219c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M6541 5255l29 0c1,0 2,-1 3,-2 1,0 1,-2 2,-5 0,-1 1,-2 1,-2 1,-1 2,-1 3,-1 3,0 4,1 4,2 0,0 0,0 0,1 -1,1 -1,3 -2,7 0,5 -1,8 -2,12 0,3 -1,5 -1,5 -1,0 -1,0 -3,0l-46 0 0 -13c0,-2 2,-5 5,-7 2,-2 5,-6 11,-14 6,-7 10,-13 12,-18 2,-5 3,-11 3,-19 0,-6 -1,-11 -2,-12 -2,-2 -3,-3 -6,-3 -2,0 -3,0 -4,1 -1,1 -2,3 -2,4 0,1 1,2 1,4 0,1 0,3 0,5 0,3 -1,6 -2,8 -2,2 -4,3 -6,3 -3,0 -5,-1 -7,-3 -1,-2 -2,-5 -2,-8 0,-6 2,-11 7,-16 4,-4 10,-6 18,-6 8,0 14,3 19,7 5,5 8,12 8,20 0,4 -1,8 -3,12 -2,4 -4,8 -7,11 -3,3 -8,7 -14,11 -8,7 -14,12 -17,16z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M6609 5210c4,-4 8,-6 12,-6 5,0 10,3 14,8 4,5 6,13 6,24 0,11 -3,20 -8,27 -5,7 -11,10 -19,10 -6,0 -10,-1 -14,-4 -4,-3 -7,-8 -9,-14 -3,-7 -4,-15 -4,-25 0,-13 2,-23 5,-30 4,-8 9,-14 16,-17 6,-3 13,-5 21,-5 2,0 3,0 4,0 1,1 1,1 1,2 0,3 0,5 0,5 -1,1 -2,1 -3,1 -4,0 -8,1 -11,3 -4,1 -7,4 -8,7 -2,3 -3,8 -3,14zm9 8c0,-1 0,-2 -1,-3 -1,-1 -1,-1 -3,-1 -3,0 -4,2 -4,6l0 42c0,1 0,2 1,3 1,0 2,1 3,1 1,0 2,-1 3,-2 1,-1 1,-3 1,-7l0 -39z"
                                />
                                <rect class="b_block block_svg_3 str1" data-set="false" id="b13" x="5602" y="4647" width="295" height="222" />
                                <rect class="b_block block_svg_3 str1" data-set="false" id="b28" x="5602" y="5112" width="295" height="230" />
                                <rect class="b_block block_svg_3 str1" data-set="false" id="b23" x="5602" y="4869" width="295" height="243" />
                                <path
                                class="fil4"
                                d="M5705 4749c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5739 4734c-4,1 -7,1 -9,1 -2,0 -2,0 -2,-2l0 -2c0,-1 0,-1 0,-2 1,0 2,-1 3,-1 2,-1 4,-3 8,-5 3,-2 6,-6 9,-10 2,-3 4,-4 4,-5 1,0 1,0 2,0l5 0 0 84c0,1 1,2 2,2 1,1 2,1 2,2 1,1 1,2 1,5 0,1 -1,1 -2,1l-27 0c-1,0 -2,0 -2,0 0,-1 0,-1 0,-3 0,-2 0,-3 0,-3 0,-1 1,-1 2,-2 3,0 4,-1 4,-3l0 -57z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M5806 4752c14,4 20,12 20,24 0,6 -1,10 -3,15 -3,4 -6,7 -11,9 -4,2 -9,3 -14,3 -7,0 -12,-2 -17,-6 -4,-4 -6,-9 -6,-15 0,-2 1,-5 2,-7 2,-2 4,-3 7,-3 2,0 4,1 5,3 2,2 3,4 3,6 0,2 -1,3 -1,6 0,1 0,2 0,3 0,1 0,3 1,4 1,1 3,2 5,2 2,0 4,-1 5,-3 1,-2 2,-6 2,-10 0,-1 0,-2 0,-4l-1 -14c-1,-3 -1,-5 -3,-6 -1,-1 -3,-2 -4,-3 -1,0 -4,0 -7,0l-2 0c-1,0 -1,0 -2,-2l0 -2c0,0 0,-1 0,-1 0,-2 1,-3 3,-3 4,0 8,0 9,-1 2,0 4,-2 4,-3 1,-2 1,-5 1,-10 0,-8 0,-13 -1,-15 -1,-3 -2,-4 -5,-4 -1,0 -2,1 -4,2 -1,1 -1,2 -1,3 0,1 0,3 0,5 1,2 1,4 1,6 0,2 -1,4 -2,5 -2,1 -4,2 -6,2 -2,0 -4,-1 -6,-3 -1,-2 -2,-5 -2,-8 0,-5 2,-10 6,-14 5,-4 10,-6 17,-6 8,0 15,3 19,8 4,5 6,10 6,16 0,5 -1,9 -4,13 -3,3 -7,6 -13,7l-1 1z"
                                />
                                <path
                                class="fil4"
                                d="M5705 4979c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5741 5015l29 0c1,0 2,-1 3,-2 1,0 1,-2 2,-5 0,-1 1,-2 1,-2 1,-1 2,-1 3,-1 3,0 4,1 4,2 0,0 0,0 0,1 -1,1 -1,3 -2,7 0,5 -1,8 -2,12 0,3 -1,5 -1,5 -1,0 -1,0 -3,0l-46 0 0 -13c0,-2 2,-5 5,-7 2,-2 5,-6 11,-14 6,-7 10,-13 12,-18 2,-5 3,-11 3,-19 0,-6 -1,-11 -2,-12 -2,-2 -3,-3 -6,-3 -2,0 -3,0 -4,1 -1,1 -2,3 -2,4 0,1 1,2 1,4 0,1 0,3 0,5 0,3 -1,6 -2,8 -2,2 -4,3 -6,3 -3,0 -5,-1 -7,-3 -1,-2 -2,-5 -2,-8 0,-6 2,-11 7,-16 4,-4 10,-6 18,-6 8,0 14,3 19,7 5,5 8,12 8,20 0,4 -1,8 -3,12 -2,4 -4,8 -7,11 -3,3 -8,7 -14,11 -8,7 -14,12 -17,16z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M5819 4982c14,4 21,12 21,24 0,6 -1,10 -4,15 -2,4 -6,7 -10,9 -5,2 -10,3 -15,3 -6,0 -12,-2 -16,-6 -4,-4 -6,-9 -6,-15 0,-2 1,-5 2,-7 2,-2 4,-3 6,-3 3,0 5,1 6,3 2,2 2,4 2,6 0,2 0,3 0,6 -1,1 -1,2 -1,3 0,1 1,3 2,4 1,1 2,2 4,2 3,0 5,-1 6,-3 1,-2 2,-6 2,-10 0,-1 -1,-2 -1,-4l0 -14c-1,-3 -2,-5 -3,-6 -1,-1 -3,-2 -4,-3 -2,0 -4,0 -7,0l-2 0c-1,0 -2,0 -2,-2l0 -2c0,0 0,-1 0,-1 0,-2 1,-3 3,-3 4,0 7,0 9,-1 2,0 3,-2 4,-3 1,-2 1,-5 1,-10 0,-8 0,-13 -1,-15 -1,-3 -3,-4 -5,-4 -1,0 -3,1 -4,2 -1,1 -2,2 -2,3 0,1 1,3 1,5 0,2 1,4 1,6 0,2 -1,4 -3,5 -1,1 -3,2 -5,2 -3,0 -5,-1 -6,-3 -1,-2 -2,-5 -2,-8 0,-5 2,-10 6,-14 4,-4 10,-6 17,-6 8,0 14,3 18,8 5,5 7,10 7,16 0,5 -2,9 -4,13 -3,3 -7,6 -13,7l-2 1z"
                                />
                                <path
                                class="fil4"
                                d="M5705 5219c7,2 12,5 15,9 2,4 4,9 4,15 0,10 -3,17 -8,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-1 0,-2 -1,0 -2,-1 -3,-1 -1,-1 -1,-1 -2,-2 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,0 2,0l32 0c8,0 13,1 18,5 4,4 6,9 6,15 0,5 -2,10 -5,13 -3,3 -7,6 -12,7zm-15 -34l0 31 3 0c2,0 3,-1 4,-2 1,-1 2,-3 2,-6 0,-2 0,-6 0,-10 0,-5 0,-9 -1,-10 -1,-2 -3,-3 -5,-3l-3 0zm0 37l0 44c3,0 6,-1 7,-2 1,-1 2,-3 2,-6 0,-2 0,-7 0,-14 0,-1 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-1 -1,-2 -1,0 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5741 5255l29 0c1,0 2,-1 3,-2 1,0 1,-2 2,-5 0,-1 1,-2 1,-2 1,-1 2,-1 3,-1 3,0 4,1 4,2 0,0 0,0 0,1 -1,1 -1,3 -2,7 0,5 -1,8 -2,12 0,3 -1,5 -1,5 -1,0 -1,0 -3,0l-46 0 0 -13c0,-2 2,-5 5,-7 2,-2 5,-6 11,-14 6,-7 10,-13 12,-18 2,-5 3,-11 3,-19 0,-6 -1,-11 -2,-12 -2,-2 -3,-3 -6,-3 -2,0 -3,0 -4,1 -1,1 -2,3 -2,4 0,1 1,2 1,4 0,1 0,3 0,5 0,3 -1,6 -2,8 -2,2 -4,3 -6,3 -3,0 -5,-1 -7,-3 -1,-2 -2,-5 -2,-8 0,-6 2,-11 7,-16 4,-4 10,-6 18,-6 8,0 14,3 19,7 5,5 8,12 8,20 0,4 -1,8 -3,12 -2,4 -4,8 -7,11 -3,3 -8,7 -14,11 -8,7 -14,12 -17,16z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M5800 5225c-7,-6 -11,-14 -11,-23 0,-7 2,-13 7,-17 4,-5 10,-7 18,-7 8,0 14,2 18,6 4,5 7,10 7,15 0,8 -4,14 -12,19 5,4 8,8 10,12 2,4 3,8 3,13 0,10 -3,17 -8,22 -5,6 -12,8 -19,8 -8,0 -14,-2 -19,-7 -5,-5 -7,-11 -7,-19 0,-9 4,-17 13,-22zm21 -12c3,-3 5,-7 5,-13 0,-10 -4,-14 -11,-14 -3,0 -5,1 -7,3 -2,2 -3,4 -3,7 0,2 1,5 4,8 2,2 6,6 12,9zm-15 17c-2,1 -3,3 -4,6 -1,2 -1,5 -1,10 0,6 1,11 3,14 2,3 5,5 9,5 3,0 6,-1 9,-3 2,-2 3,-5 3,-9 0,-3 -1,-6 -3,-9 -1,-2 -4,-5 -8,-8l-8 -6z"
                                />
                                <rect class="fil25 str1" x="4818" y="4636" width="607" height="697" />
                                <rect class="b_block block_svg_3 str1" data-set="false" id="b15" x="4818" y="4636" width="312" height="222" />
                                <rect class="b_block block_svg_3 str1" data-set="false" id="b14" x="5130" y="4636" width="295" height="222" />
                                <rect class="b_block block_svg_3 str1" data-set="false" id="b30" x="4818" y="5101" width="451" height="230" />
                                <rect class="b_block block_svg_3 str1" data-set="false" id="b29" x="5130" y="5101" width="295" height="230" />
                                <rect class="b_block block_svg_3 str1" data-set="false" id="b21" x="4818" y="4858" width="451" height="243" />
                                <rect class="b_block block_svg_3 str1" data-set="false" id="b22" x="5130" y="4858" width="295" height="243" />
                                <path
                                class="fil4"
                                d="M4933 4738c7,2 12,5 14,9 3,4 4,9 4,15 0,10 -2,17 -7,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-2l0 -3c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-2 0,-2 -1,0 -2,-1 -3,-2 -1,0 -2,0 -2,-1 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,-1 2,-1l32 0c7,0 13,2 17,6 5,4 7,9 7,15 0,5 -2,9 -5,13 -4,3 -7,5 -12,7zm-15 -34l0 30 3 0c2,0 3,0 4,-1 1,-1 2,-3 2,-6 0,-3 0,-6 0,-10 0,-5 0,-9 -1,-11 -1,-1 -3,-2 -5,-2l-3 0zm0 37l0 43c3,0 6,0 7,-1 1,-1 2,-3 2,-6 0,-3 0,-7 0,-14 0,-2 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-2 -1,-2 -1,-1 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M4967 4722c-4,2 -7,2 -9,2 -2,0 -2,-1 -2,-2l0 -2c0,-1 0,-2 0,-2 1,-1 2,-1 3,-2 2,0 4,-2 8,-4 3,-3 6,-6 9,-10 2,-3 4,-5 4,-5 1,0 1,0 2,0l5 0 0 84c0,1 1,1 2,2 1,1 2,1 2,2 1,0 1,2 1,5 0,1 -1,1 -2,1l-27 0c-1,0 -2,0 -2,0 0,-1 0,-2 0,-3 0,-2 0,-3 0,-4 0,0 1,-1 2,-1 2,-1 4,-2 4,-3l0 -58z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M5009 4698l28 0c2,0 2,0 3,-1 1,0 1,-1 1,-1 1,0 1,0 3,0 1,0 2,0 3,0 0,1 0,1 0,2 0,0 0,1 0,2l-1 12c0,2 0,2 -1,3 0,0 -1,0 -2,0l-27 0 -1 18c4,-3 8,-4 13,-4 7,0 14,3 18,9 5,5 8,13 8,22 0,9 -3,17 -9,23 -5,6 -12,9 -21,9 -7,0 -12,-2 -16,-6 -4,-5 -5,-9 -5,-14 0,-3 0,-5 2,-7 1,-2 3,-3 6,-3 2,0 4,0 6,2 1,2 2,4 2,6 0,2 0,3 -1,4 0,3 -1,4 -1,5 0,1 1,2 2,4 1,1 3,2 5,2 1,0 3,-1 4,-2 2,-1 2,-2 3,-4 0,-2 0,-5 0,-10l0 -11c0,-8 0,-13 -2,-16 -1,-3 -3,-5 -6,-5 -4,0 -7,3 -9,8 0,2 0,2 -1,3 0,0 -1,0 -2,0l-3 0c-1,0 -2,0 -2,-1 0,-1 0,-1 0,-2l3 -47z"
                                />
                                <path
                                class="fil4"
                                d="M5233 4738c7,2 12,5 14,9 3,4 4,9 4,15 0,10 -2,17 -7,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-2l0 -3c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-2 0,-2 -1,0 -2,-1 -3,-2 -1,0 -2,0 -2,-1 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,-1 2,-1l32 0c7,0 13,2 17,6 5,4 7,9 7,15 0,5 -2,9 -5,13 -4,3 -7,5 -12,7zm-15 -34l0 30 3 0c2,0 3,0 4,-1 1,-1 2,-3 2,-6 0,-3 0,-6 0,-10 0,-5 0,-9 -1,-11 -1,-1 -3,-2 -5,-2l-3 0zm0 37l0 43c3,0 6,0 7,-1 1,-1 2,-3 2,-6 0,-3 0,-7 0,-14 0,-2 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-2 -1,-2 -1,-1 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5267 4722c-4,2 -7,2 -9,2 -2,0 -2,-1 -2,-2l0 -2c0,-1 0,-2 0,-2 1,-1 2,-1 3,-2 2,0 4,-2 8,-4 3,-3 6,-6 9,-10 2,-3 4,-5 4,-5 1,0 1,0 2,0l5 0 0 84c0,1 1,1 2,2 1,1 2,1 2,2 1,0 1,2 1,5 0,1 -1,1 -2,1l-27 0c-1,0 -2,0 -2,0 0,-1 0,-2 0,-3 0,-2 0,-3 0,-4 0,0 1,-1 2,-1 2,-1 4,-2 4,-3l0 -58z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M5347 4758l5 0c2,0 2,0 3,0 0,1 0,1 0,3l0 3c0,1 0,2 0,2 0,1 -1,1 -2,1l-6 0 0 11c0,2 1,4 4,5 1,1 1,2 1,4l0 2c0,1 0,2 0,2 0,0 -1,0 -2,0l-25 0c-1,0 -1,0 -2,0 0,-1 0,-2 0,-5 0,-1 0,-2 2,-3 1,0 2,-2 2,-3l0 -13 -23 0c-2,0 -2,0 -2,-1 -1,0 -1,-1 -1,-2l0 -6c0,-1 0,-2 0,-2 0,0 1,-2 3,-4l33 -53c0,-1 1,-1 2,-2 1,0 2,0 4,0 2,0 4,0 4,0 0,0 0,1 0,2l0 59zm-20 -29l-18 29 18 0 0 -29z"
                                />
                                <path
                                class="fil4"
                                d="M5233 4968c7,2 12,5 14,9 3,4 4,9 4,15 0,10 -2,17 -7,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-2l0 -3c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-2 0,-2 -1,0 -2,-1 -3,-2 -1,0 -2,0 -2,-1 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,-1 2,-1l32 0c7,0 13,2 17,6 5,4 7,9 7,15 0,5 -2,9 -5,13 -4,3 -7,5 -12,7zm-15 -34l0 30 3 0c2,0 3,0 4,-1 1,-1 2,-3 2,-6 0,-3 0,-6 0,-10 0,-5 0,-9 -1,-11 -1,-1 -3,-2 -5,-2l-3 0zm0 37l0 43c3,0 6,0 7,-1 1,-1 2,-3 2,-6 0,-3 0,-7 0,-14 0,-2 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-2 -1,-2 -1,-1 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5269 5004l29 0c1,0 2,-1 3,-2 1,-1 1,-3 2,-5 0,-1 0,-2 1,-3 0,0 1,0 3,0 2,0 4,0 4,1 0,1 0,1 0,2 -1,1 -1,3 -2,7 0,4 -1,8 -2,11 0,4 -1,5 -1,6 -1,0 -2,0 -3,0l-46 0 0 -13c0,-2 2,-5 5,-8 2,-1 5,-6 11,-13 6,-7 10,-13 12,-18 2,-5 2,-11 2,-19 0,-7 0,-11 -1,-13 -2,-1 -4,-2 -6,-2 -2,0 -3,0 -4,1 -1,1 -2,2 -2,4 0,1 0,2 1,3 0,2 0,4 0,5 0,4 -1,7 -2,9 -2,2 -4,3 -7,3 -2,0 -4,-1 -6,-4 -1,-2 -2,-4 -2,-7 0,-6 2,-11 7,-16 4,-4 10,-6 18,-6 8,0 14,2 19,7 5,5 8,12 8,19 0,5 -1,9 -3,13 -2,4 -4,7 -7,10 -3,4 -8,7 -14,12 -8,6 -14,12 -17,16z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M5327 5004l29 0c1,0 2,-1 3,-2 1,-1 2,-3 2,-5 0,-1 1,-2 1,-3 1,0 2,0 3,0 3,0 4,0 4,1 0,1 0,1 0,2 0,1 -1,3 -1,7 -1,4 -2,8 -2,11 -1,4 -2,5 -2,6 0,0 -1,0 -3,0l-46 0 0 -13c0,-2 2,-5 5,-8 2,-1 6,-6 12,-13 6,-7 9,-13 11,-18 2,-5 3,-11 3,-19 0,-7 -1,-11 -2,-13 -1,-1 -3,-2 -6,-2 -1,0 -3,0 -4,1 -1,1 -1,2 -1,4 0,1 0,2 0,3 0,2 0,4 0,5 0,4 0,7 -2,9 -2,2 -4,3 -6,3 -3,0 -5,-1 -7,-4 -1,-2 -2,-4 -2,-7 0,-6 2,-11 7,-16 5,-4 11,-6 18,-6 8,0 15,2 20,7 5,5 7,12 7,19 0,5 -1,9 -3,13 -1,4 -4,7 -7,10 -3,4 -7,7 -13,12 -9,6 -14,12 -18,16z"
                                />
                                <path
                                class="fil4"
                                d="M4933 4968c7,2 12,5 14,9 3,4 4,9 4,15 0,10 -2,17 -7,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-2l0 -3c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-2 0,-2 -1,0 -2,-1 -3,-2 -1,0 -2,0 -2,-1 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,-1 2,-1l32 0c7,0 13,2 17,6 5,4 7,9 7,15 0,5 -2,9 -5,13 -4,3 -7,5 -12,7zm-15 -34l0 30 3 0c2,0 3,0 4,-1 1,-1 2,-3 2,-6 0,-3 0,-6 0,-10 0,-5 0,-9 -1,-11 -1,-1 -3,-2 -5,-2l-3 0zm0 37l0 43c3,0 6,0 7,-1 1,-1 2,-3 2,-6 0,-3 0,-7 0,-14 0,-2 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-2 -1,-2 -1,-1 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M4969 5004l29 0c1,0 2,-1 3,-2 1,-1 1,-3 2,-5 0,-1 0,-2 1,-3 0,0 1,0 3,0 2,0 4,0 4,1 0,1 0,1 0,2 -1,1 -1,3 -2,7 0,4 -1,8 -2,11 0,4 -1,5 -1,6 -1,0 -2,0 -3,0l-46 0 0 -13c0,-2 2,-5 5,-8 2,-1 5,-6 11,-13 6,-7 10,-13 12,-18 2,-5 2,-11 2,-19 0,-7 0,-11 -1,-13 -2,-1 -4,-2 -6,-2 -2,0 -3,0 -4,1 -1,1 -2,2 -2,4 0,1 0,2 1,3 0,2 0,4 0,5 0,4 -1,7 -2,9 -2,2 -4,3 -7,3 -2,0 -4,-1 -6,-4 -1,-2 -2,-4 -2,-7 0,-6 2,-11 7,-16 4,-4 10,-6 18,-6 8,0 14,2 19,7 5,5 8,12 8,19 0,5 -1,9 -3,13 -2,4 -4,7 -7,10 -3,4 -8,7 -14,12 -8,6 -14,12 -17,16z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M5025 4952c-4,2 -7,2 -9,2 -1,0 -2,-1 -2,-2l0 -2c0,-1 0,-2 1,-2 0,-1 1,-1 2,-2 2,0 5,-2 8,-4 3,-3 6,-6 9,-10 3,-3 4,-5 4,-5 1,0 2,0 3,0l5 0 0 84c0,1 0,1 2,2 1,1 1,1 2,2 0,0 0,2 0,5 0,1 -1,1 -2,1l-27 0c-1,0 -2,0 -2,0 0,-1 0,-2 0,-3 0,-2 0,-3 0,-4 0,0 1,-1 3,-1 2,-1 3,-2 3,-3l0 -58z"
                                />
                                <path
                                class="fil4"
                                d="M4933 5208c7,2 12,5 14,9 3,4 4,9 4,15 0,10 -2,17 -7,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-2l0 -3c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-2 0,-2 -1,0 -2,-1 -3,-2 -1,0 -2,0 -2,-1 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,-1 2,-1l32 0c7,0 13,2 17,6 5,4 7,9 7,15 0,5 -2,9 -5,13 -4,3 -7,5 -12,7zm-15 -34l0 30 3 0c2,0 3,0 4,-1 1,-1 2,-3 2,-6 0,-3 0,-6 0,-10 0,-5 0,-9 -1,-11 -1,-1 -3,-2 -5,-2l-3 0zm0 37l0 43c3,0 6,0 7,-1 1,-1 2,-3 2,-6 0,-3 0,-7 0,-14 0,-2 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-2 -1,-2 -1,-1 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M4989 5211c14,3 21,11 21,24 0,6 -2,10 -4,14 -3,4 -6,8 -11,10 -4,2 -9,3 -14,3 -7,0 -12,-2 -16,-6 -4,-4 -6,-9 -6,-15 0,-3 0,-5 2,-7 1,-2 3,-3 6,-3 2,0 4,1 6,3 1,2 2,4 2,6 0,1 0,3 -1,6 0,1 0,2 0,3 0,1 0,3 1,4 1,1 3,2 5,2 2,0 4,-1 5,-3 2,-2 2,-6 2,-10 0,-1 0,-3 0,-4l-1 -14c0,-3 -1,-5 -3,-6 -1,-2 -2,-2 -4,-3 -1,0 -4,0 -7,0l-1 0c-2,0 -2,-1 -2,-2l0 -2c0,-1 0,-1 0,-1 0,-2 0,-3 2,-3 5,0 8,0 10,-1 2,-1 3,-2 4,-3 0,-2 1,-5 1,-11 0,-7 -1,-12 -2,-14 0,-3 -2,-4 -4,-4 -2,0 -3,0 -4,1 -1,1 -2,3 -2,4 0,1 0,3 1,5 0,2 0,4 0,6 0,2 0,4 -2,5 -1,1 -3,2 -5,2 -3,0 -5,-1 -6,-3 -2,-2 -3,-5 -3,-8 0,-5 2,-10 7,-14 4,-4 9,-6 16,-6 9,0 15,2 19,7 4,5 6,11 6,17 0,5 -1,9 -4,12 -3,4 -7,7 -12,8l-2 1z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M5042 5167c5,0 10,2 14,6 4,4 7,9 9,16 2,7 4,15 4,25 0,16 -3,28 -8,36 -6,8 -12,12 -20,12 -7,0 -13,-4 -18,-12 -5,-7 -8,-19 -8,-35 0,-16 3,-28 8,-36 5,-8 11,-12 19,-12zm4 15c0,-3 0,-5 -1,-6 -1,-1 -2,-2 -3,-2 -3,0 -5,3 -5,8l0 67c0,4 2,6 4,6 2,0 3,-1 4,-2 1,-1 1,-2 1,-4l0 -67z"
                                />
                                <path
                                class="fil4"
                                d="M5233 5208c7,2 12,5 14,9 3,4 4,9 4,15 0,10 -2,17 -7,22 -5,5 -12,7 -23,7l-28 0c-1,0 -2,0 -2,-2l0 -3c0,-1 1,-2 2,-2 2,-1 3,-3 3,-5l0 -70c0,-1 0,-2 0,-2 -1,0 -2,-1 -3,-2 -1,0 -2,0 -2,-1 0,0 0,-1 0,-3 0,-1 0,-2 1,-3 0,0 1,-1 2,-1l32 0c7,0 13,2 17,6 5,4 7,9 7,15 0,5 -2,9 -5,13 -4,3 -7,5 -12,7zm-15 -34l0 30 3 0c2,0 3,0 4,-1 1,-1 2,-3 2,-6 0,-3 0,-6 0,-10 0,-5 0,-9 -1,-11 -1,-1 -3,-2 -5,-2l-3 0zm0 37l0 43c3,0 6,0 7,-1 1,-1 2,-3 2,-6 0,-3 0,-7 0,-14 0,-2 0,-5 0,-10 0,-5 0,-8 -1,-9 0,-1 -1,-2 -1,-2 -1,-1 -3,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M5269 5244l29 0c1,0 2,-1 3,-2 1,-1 1,-3 2,-5 0,-1 0,-2 1,-3 0,0 1,0 3,0 2,0 4,0 4,1 0,1 0,1 0,2 -1,1 -1,3 -2,7 0,4 -1,8 -2,11 0,4 -1,5 -1,6 -1,0 -2,0 -3,0l-46 0 0 -13c0,-2 2,-5 5,-8 2,-1 5,-6 11,-13 6,-7 10,-13 12,-18 2,-5 2,-11 2,-19 0,-7 0,-11 -1,-13 -2,-1 -4,-2 -6,-2 -2,0 -3,0 -4,1 -1,1 -2,2 -2,4 0,1 0,2 1,3 0,2 0,4 0,5 0,4 -1,7 -2,9 -2,2 -4,3 -7,3 -2,0 -4,-1 -6,-4 -1,-2 -2,-4 -2,-7 0,-6 2,-11 7,-16 4,-4 10,-6 18,-6 8,0 14,2 19,7 5,5 8,12 8,19 0,5 -1,9 -3,13 -2,4 -4,7 -7,10 -3,4 -8,7 -14,12 -8,6 -14,12 -17,16z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M5346 5230c-4,4 -8,6 -12,6 -5,0 -10,-3 -13,-8 -4,-6 -6,-14 -6,-23 0,-6 1,-12 3,-18 1,-5 4,-10 8,-14 4,-4 9,-6 16,-6 8,0 15,3 19,10 5,7 8,18 8,34 0,18 -4,31 -12,39 -8,8 -18,12 -31,12 -2,0 -3,0 -4,0 0,-1 -1,-1 -1,-3 0,-2 1,-3 1,-4 0,0 1,-1 1,-1 6,0 10,-1 13,-3 3,-1 6,-3 7,-6 2,-3 3,-6 3,-11 0,-1 0,-2 0,-4zm0 -51c0,-3 -2,-5 -4,-5 -3,0 -5,2 -5,6l0 41c0,2 1,3 2,4 0,1 1,2 2,2 2,0 3,-1 4,-2 0,-2 1,-3 1,-5l0 -41z"
                                />
                                <rect class="b_block block_svg_3 str1" data-set="false" id="b16" x="4098" y="4637" width="611" height="451" />
                                <rect class="b_block block_svg_3 str1" data-set="false" id="b17" x="3830" y="4636" width="268" height="229" />
                                <rect class="b_block block_svg_3 str1" data-set="false" id="b18" x="3830" y="4865" width="268" height="469" />
                                <rect class="b_block block_svg_3 str1" data-set="false" id="b19" x="4098" y="5088" width="310" height="246" />
                                <rect class="b_block block_svg_3 str1" data-set="false" id="b20" x="4408" y="5088" width="301" height="246" />
                                <path
                                class="fil4"
                                d="M4340 4852c11,4 19,9 23,15 5,6 7,14 7,24 0,16 -4,28 -12,36 -8,7 -20,11 -37,11l-45 0c-2,0 -3,-1 -3,-3l0 -5c0,-2 1,-3 2,-4 4,-2 6,-4 6,-7l0 -113c0,-1 -1,-3 -1,-3 -1,-1 -2,-1 -5,-3 -1,0 -2,-1 -2,-2 0,0 0,-2 0,-5 0,-2 0,-4 1,-4 1,-1 2,-2 3,-2l51 0c13,0 22,3 29,10 7,6 10,14 10,24 0,8 -3,15 -8,20 -5,6 -12,9 -19,11zm-24 -54l0 49 4 0c4,0 6,-1 8,-3 1,-2 2,-5 3,-9 0,-4 0,-9 0,-16 0,-9 -1,-15 -2,-17 -2,-3 -5,-4 -9,-4l-4 0zm0 60l0 69c5,0 9,0 11,-2 2,-2 3,-5 3,-9 1,-5 1,-13 1,-24 0,-2 0,-7 0,-15 -1,-8 -1,-13 -2,-14 0,-2 -1,-3 -2,-4 -2,-1 -4,-1 -7,-1l-4 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M4394 4827c-6,2 -10,3 -14,3 -2,0 -3,-1 -3,-3l0 -3c0,-2 0,-3 1,-4 0,0 2,-1 4,-2 3,-1 7,-4 12,-8 5,-3 10,-8 15,-15 4,-5 6,-7 7,-8 1,0 2,0 4,0l7 0 0 135c0,1 1,2 4,3 1,1 3,2 3,3 0,1 1,3 1,8 0,1 -2,2 -4,2l-43 0c-1,0 -3,0 -3,-1 0,0 -1,-2 -1,-4 0,-3 1,-5 1,-6 0,-1 2,-1 4,-2 3,-1 5,-3 5,-4l0 -94z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M4486 4838c5,-7 11,-10 18,-10 9,0 16,4 23,13 6,9 9,22 9,38 0,18 -4,32 -12,44 -8,11 -18,17 -31,17 -9,0 -16,-3 -22,-7 -7,-5 -12,-13 -15,-23 -4,-10 -6,-24 -6,-40 0,-20 3,-37 8,-49 6,-12 14,-21 25,-26 10,-6 22,-8 34,-8 3,0 5,0 6,0 2,1 2,1 2,3 0,4 0,7 0,8 -1,1 -2,1 -5,1 -6,0 -12,2 -18,4 -6,3 -10,7 -13,12 -2,5 -3,12 -3,23zm14 13c0,-2 -1,-4 -2,-5 -1,-2 -2,-2 -4,-2 -5,0 -8,3 -8,10l0 67c0,2 1,3 2,5 2,1 3,2 5,2 2,0 4,-1 5,-3 1,-2 2,-6 2,-12l0 -62z"
                                />
                                <path
                                class="fil4"
                                d="M3925 5093c7,2 11,5 14,8 3,4 4,9 4,15 0,10 -3,17 -7,21 -5,5 -12,7 -22,7l-28 0c-1,0 -2,0 -2,-1l0 -4c0,-1 1,-1 2,-2 2,-1 3,-2 3,-4l0 -68c0,-1 0,-2 0,-2 -1,0 -2,-1 -3,-2 -1,0 -1,0 -1,-1 -1,0 -1,-1 -1,-3 0,-1 1,-2 1,-3 0,0 1,-1 2,-1l31 0c7,0 13,2 17,6 4,4 6,9 6,15 0,5 -2,9 -5,12 -3,3 -7,5 -11,7zm-15 -33l0 29 3 0c2,0 3,0 4,-1 1,-1 2,-3 2,-6 0,-2 0,-5 0,-9 0,-6 0,-9 -1,-11 -1,-1 -3,-2 -5,-2l-3 0zm0 36l0 42c3,0 6,-1 7,-1 1,-1 2,-3 2,-6 0,-3 0,-8 0,-14 0,-2 0,-5 0,-9 0,-5 0,-8 -1,-9 0,-1 0,-2 -1,-2 -1,-1 -2,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M3957 5078c-3,1 -6,1 -8,1 -1,0 -2,0 -2,-1l0 -3c0,-1 0,-1 0,-2 1,0 2,-1 3,-1 2,-1 4,-2 7,-5 4,-2 7,-5 10,-9 2,-3 3,-4 4,-5 0,0 1,0 2,0l4 0 0 81c0,1 1,2 2,3 2,0 2,1 2,1 1,1 1,2 1,5 0,1 -1,1 -2,1l-26 0c-1,0 -2,0 -2,0 0,0 0,-1 0,-3 0,-2 0,-3 0,-3 0,-1 1,-1 2,-1 2,-1 3,-2 3,-3l0 -56z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M4004 5098c-7,-5 -11,-13 -11,-22 0,-7 2,-12 7,-17 4,-4 10,-6 17,-6 8,0 13,2 18,6 4,4 6,9 6,15 0,7 -4,13 -11,18 4,4 8,7 10,11 2,4 3,8 3,13 0,9 -3,16 -8,21 -5,6 -12,8 -19,8 -7,0 -13,-2 -18,-7 -5,-5 -7,-11 -7,-18 0,-9 4,-16 13,-22zm20 -11c3,-3 4,-7 4,-13 0,-9 -3,-14 -9,-14 -3,0 -6,1 -8,3 -1,2 -2,5 -2,7 0,3 1,5 3,8 2,2 6,6 12,9zm-15 16c-2,2 -3,4 -4,6 0,2 -1,5 -1,10 0,6 1,11 3,14 2,3 5,4 9,4 4,0 6,-1 9,-3 2,-2 3,-5 3,-8 0,-4 -1,-6 -3,-9 -1,-2 -4,-5 -8,-8l-8 -6z"
                                />
                                <path
                                class="fil4"
                                d="M4214 5204c7,3 12,5 14,9 3,4 4,8 4,15 0,9 -2,16 -7,21 -5,5 -12,7 -22,7l-28 0c-1,0 -1,-1 -1,-2l0 -3c0,-1 0,-2 1,-2 2,-1 3,-3 3,-5l0 -68c0,-1 0,-1 0,-2 0,0 -1,0 -3,-1 -1,-1 -1,-1 -1,-1 0,-1 0,-2 0,-3 0,-2 0,-3 0,-3 1,-1 1,-1 2,-1l31 0c8,0 13,2 17,6 4,3 6,8 6,14 0,5 -1,9 -4,12 -3,4 -7,6 -12,7zm-15 -33l0 30 3 0c2,0 4,-1 5,-2 1,-1 1,-3 2,-5 0,-3 0,-6 0,-10 0,-5 -1,-9 -2,-10 -1,-2 -2,-3 -5,-3l-3 0zm0 36l0 42c4,0 6,0 7,-1 1,-1 2,-3 2,-6 1,-2 1,-7 1,-14 0,-1 0,-4 -1,-9 0,-5 0,-8 0,-8 -1,-1 -1,-2 -2,-3 -1,0 -2,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M4247 5189c-4,1 -7,2 -9,2 -1,0 -2,-1 -2,-2l0 -2c0,-1 1,-2 1,-2 0,-1 1,-1 2,-2 2,0 5,-2 8,-4 3,-2 6,-5 9,-9 2,-3 4,-5 4,-5 0,0 1,0 2,0l5 0 0 81c0,1 0,2 2,2 1,1 2,1 2,2 0,0 0,2 0,4 0,1 0,2 -2,2l-26 0c-1,0 -1,0 -2,-1 0,0 0,-1 0,-2 0,-2 0,-3 0,-4 0,0 1,0 3,-1 2,-1 3,-1 3,-3l0 -56z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M4310 5226c-3,4 -7,6 -11,6 -5,0 -9,-3 -13,-8 -4,-6 -6,-13 -6,-23 0,-5 1,-11 3,-17 2,-5 4,-10 8,-14 4,-4 9,-5 15,-5 8,0 15,3 19,9 5,7 7,18 7,33 0,18 -3,31 -11,38 -7,8 -17,12 -30,12 -2,0 -3,0 -4,-1 0,0 0,-1 0,-2 0,-2 0,-3 0,-4 0,0 1,-1 1,-1 6,0 10,-1 13,-3 3,-1 5,-3 7,-6 2,-2 2,-6 2,-10 0,-1 0,-2 0,-4zm0 -50c0,-3 -1,-5 -4,-5 -2,0 -4,2 -4,6l0 40c0,2 1,3 1,4 1,1 2,1 3,1 1,0 2,0 3,-2 1,-1 1,-2 1,-4l0 -40z"
                                />
                                <path
                                class="fil4"
                                d="M4514 5204c7,3 12,5 14,9 3,4 4,8 4,15 0,9 -2,16 -7,21 -5,5 -12,7 -22,7l-28 0c-1,0 -1,-1 -1,-2l0 -3c0,-1 0,-2 1,-2 2,-1 3,-3 3,-5l0 -68c0,-1 0,-1 0,-2 0,0 -1,0 -3,-1 -1,-1 -1,-1 -1,-1 0,-1 0,-2 0,-3 0,-2 0,-3 0,-3 1,-1 1,-1 2,-1l31 0c8,0 13,2 17,6 4,3 6,8 6,14 0,5 -1,9 -4,12 -3,4 -7,6 -12,7zm-15 -33l0 30 3 0c2,0 4,-1 5,-2 1,-1 1,-3 2,-5 0,-3 0,-6 0,-10 0,-5 -1,-9 -2,-10 -1,-2 -2,-3 -5,-3l-3 0zm0 36l0 42c4,0 6,0 7,-1 1,-1 2,-3 2,-6 1,-2 1,-7 1,-14 0,-1 0,-4 -1,-9 0,-5 0,-8 0,-8 -1,-1 -1,-2 -2,-3 -1,0 -2,-1 -4,-1l-3 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M4549 5239l28 0c1,0 2,0 3,-1 1,-1 1,-3 2,-6 0,-1 1,-2 1,-2 0,0 2,0 3,0 2,0 4,0 4,1 0,0 -1,1 -1,1 0,1 0,4 -1,7 0,5 -1,8 -2,11 0,3 -1,5 -1,5 -1,1 -1,1 -3,1l-44 0 0 -13c0,-2 1,-4 4,-7 2,-2 6,-6 11,-13 6,-7 10,-13 12,-18 1,-4 2,-10 2,-18 0,-6 -1,-10 -2,-12 -1,-2 -3,-3 -5,-3 -2,0 -3,1 -4,1 -1,1 -2,3 -2,4 0,1 0,2 1,4 0,1 0,3 0,5 0,3 -1,6 -2,7 -2,2 -4,3 -6,3 -3,0 -5,-1 -6,-3 -2,-2 -3,-4 -3,-7 0,-6 3,-11 7,-15 4,-4 10,-6 18,-6 7,0 14,2 18,7 5,4 8,11 8,18 0,4 -1,9 -3,12 -2,4 -4,8 -7,11 -3,3 -7,6 -13,11 -8,6 -14,11 -17,15z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M4620 5165c5,0 9,1 13,5 4,4 8,10 10,16 2,7 3,15 3,24 0,16 -3,27 -8,35 -5,8 -11,12 -19,12 -7,0 -13,-4 -18,-11 -5,-8 -7,-19 -7,-35 0,-15 2,-27 7,-35 5,-8 12,-11 19,-11zm4 14c0,-3 -1,-5 -1,-6 -1,-1 -2,-1 -3,-1 -3,0 -5,2 -5,7l0 65c0,4 2,6 4,6 2,0 3,-1 4,-2 0,-1 1,-2 1,-4l0 -65z"
                                />
                                <path
                                class="fil4"
                                d="M3933 4745c6,2 9,4 11,7 2,3 3,7 3,12 0,7 -1,12 -5,16 -4,4 -10,6 -17,6l-22 0c-1,0 -1,-1 -1,-2l0 -2c0,-1 0,-2 1,-2 2,-1 2,-2 2,-4l0 -53c0,0 0,-1 0,-1 0,0 -1,-1 -2,-1 -1,-1 -1,-1 -1,-1 0,-1 0,-1 0,-3 0,-1 0,-2 0,-2 0,0 1,0 2,0l24 0c6,0 10,1 13,4 3,3 5,7 5,11 0,4 -1,7 -4,10 -2,2 -5,4 -9,5zm-11 -26l0 24 2 0c2,0 3,-1 4,-2 0,-1 1,-2 1,-4 0,-2 0,-4 0,-7 0,-5 0,-7 -1,-9 -1,-1 -2,-2 -4,-2l-2 0zm0 29l0 33c2,0 4,-1 5,-2 1,0 2,-2 2,-4 0,-2 0,-6 0,-11 0,-1 0,-3 0,-7 0,-4 0,-6 -1,-7 0,-1 0,-1 -1,-2 -1,0 -2,0 -3,0l-2 0z"
                                />
                                <path
                                id="1"
                                class="fil4"
                                d="M3959 4733c-3,1 -5,2 -7,2 -1,0 -1,-1 -1,-2l0 -1c0,-1 0,-2 0,-2 0,0 1,-1 2,-1 1,-1 3,-2 6,-4 2,-1 5,-4 7,-7 2,-2 3,-3 3,-4 0,0 1,0 2,0l3 0 0 64c0,0 1,1 2,1 1,1 1,1 2,2 0,0 0,1 0,3 0,1 -1,2 -2,2l-20 0c-1,0 -1,-1 -1,-1 -1,0 -1,-1 -1,-2 0,-1 0,-2 0,-3 1,0 1,0 2,-1 2,0 3,-1 3,-2l0 -44z"
                                />
                                <path
                                id="2"
                                class="fil4"
                                d="M4015 4729l-19 0c-1,0 -2,1 -3,3 0,1 -1,1 -1,2 0,0 -2,0 -4,0 -1,0 -2,0 -2,-1l0 0 2 -15c0,-1 0,-2 0,-2 1,-1 1,-1 3,-1l33 0c1,0 1,0 2,0 0,0 0,1 0,1l0 2c0,1 -1,2 -1,4 -2,4 -5,10 -8,19 -2,9 -4,19 -4,29 0,5 0,7 1,8 0,1 1,1 2,2 0,0 1,1 1,2 0,2 0,3 -1,3 0,0 0,1 -1,1l-19 0c-1,0 -1,-1 -1,-1 0,0 -1,-1 -1,-2 0,-1 1,-2 1,-2 0,-1 0,-1 1,-2 1,0 1,0 1,-1 0,0 0,-1 0,-2 0,-4 1,-9 3,-16 2,-6 4,-13 8,-19l7 -12z"
                                />
                                <circle class="fil33" cx="5505" cy="4599" r="24" />
                                <circle class="fil33" cx="4768" cy="4546" r="24" />
                                <circle class="fil33" cx="3682" cy="4606" r="24" />
                                <circle class="fil33" cx="3779" cy="5325" r="24" />
                                <circle class="fil33" cx="3626" cy="5620" r="24" />
                                <circle class="fil33" cx="3726" cy="5943" r="24" />
                                <circle class="fil33" cx="3750" cy="6419" r="24" />
                                <circle class="fil33" cx="3631" cy="6852" r="24" />
                                <circle class="fil33" cx="5165" cy="7030" r="24" />
                                <circle class="fil33" cx="5769" cy="7036" r="24" />
                                <circle class="fil33" cx="6000" cy="6669" r="24" />
                                <circle class="fil33" cx="5976" cy="4919" r="24" />
                            </g>
                            </svg>
                        </section>
                    </form>
                </section>
            </div>
        </div>
    </body>
    <script src="assets2/js/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-mousewheel/3.1.13/jquery.mousewheel.min.js"></script>
    <script src="assets2/js/jquery.zoom-svg.min.js"></script>
    <script>
        // $("svg").zoomSvg();
        // $("svg").zoomSvg({
        //     step :  5
        // });
        function showDescription(block_id){
            $.ajax({
                // php url
                url:"fetchDescription.php",
                type : 'POST',
                data : {id: block_id},
                dataType: 'html',
                success : function(data){
                    $('#side_desc').html(data);
                }
            });
        }
        $('.close-desc').click(function(){
            $('#room_desc').removeClass('active');
        })

        function PerformOccupy(svgClass){
            $('body').on('click',svgClass,function(){
                // get the former class then append a new one
                var oldClass = $(this).attr('class');
                // check if class active is present
                var activeClass = $(this).attr('data-set');
                var tId = $(this).attr('id');
                if(activeClass == 'false'){
                    $(this).attr('style','fill: red');
                    var newId = 'block_'+tId;
                    $(this).attr('data-set','true');
                    $('#'+newId).val('occupied');
                    $('#room_desc').addClass('active');
                }else{
                    $('#'+tId).removeAttr('style','fill: red');
                    $(this).attr('data-set','false');
                    var newId = 'block_'+tId;
                    $('#'+newId).val('');
                    $('#room_desc').removeClass('active');
                }
                $.ajax({
                    // php url
                    url:"updateOccupy.php",
                    type : 'POST',
                    data : $('#svgForm').serialize(),
                    dataType: 'html',
                    success : function(data){
                        showDescription(tId);
                    }
                });
            });
        }
        PerformOccupy('.block_svg_1');
        PerformOccupy('.block_svg_2');
        PerformOccupy('.block_svg_3');
        PerformOccupy('.block_svg_4');
        PerformOccupy('.block_svg_5');
        PerformOccupy('.block_svg_6');
        

        // selecting all A blocks
        $('body').on('click','.select_block',function(e){
            e.preventDefault();
            var block_type = $(this).attr('data-selected');
            if(block_type == 'false'){
                $('.glow').removeClass('glow');
                var selector = $('.a_block').attr('class','a_block block_svg_1 glow');
                $(this).attr('data-selected','true');
                $(this).attr('class','select_block selected');
            }else{
                var selector = $('.a_block').attr('class','a_block block_svg_1');
                $(this).attr('data-selected','false');
                $(this).attr('class','select_block');
            }
        });

        $('body').on('click','.select_blockb',function(e){
            e.preventDefault();
            var block_type = $(this).attr('data-selected');
            if(block_type == 'false'){
                var selector = $('.b_block').attr('class','b_block block_svg_2 glow');
                $(this).attr('data-selected','true');
                $(this).attr('class','select_blockb selected');
            }else{
                var selector = $('.b_block').attr('class','b_block block_svg_2');
                $(this).attr('data-selected','false');
                $(this).attr('class','select_blockb');
            }
        });

        $('body').on('click','.select_blockc',function(e){
            e.preventDefault();
            var block_type = $(this).attr('data-selected');
            if(block_type == 'false'){
                var selector = $('.c_block').attr('class','c_block block_svg_4 glow');
                $(this).attr('data-selected','true');
                $(this).attr('class','select_blockc selected');
            }else{
                var selector = $('.c_block').attr('class','c_block block_svg_4');
                $(this).attr('data-selected','false');
                $(this).attr('class','select_blockc');
            }
        });
        
        $('body').on('click','.select_blockd',function(e){
            e.preventDefault();
            var block_type = $(this).attr('data-selected');
            if(block_type == 'false'){
                var selector = $('.d_block').attr('class','d_block block_svg_5 glow');
                $(this).attr('data-selected','true');
                $(this).attr('class','select_blockd selected');
            }else{
                var selector = $('.d_block').attr('class','d_block block_svg_5');
                $(this).attr('data-selected','false');
                $(this).attr('class','select_blockd');
            }
        });

        $('body').on('click','.select_blocke',function(e){
            e.preventDefault();
            var block_type = $(this).attr('data-selected');
            if(block_type == 'false'){
                var selector = $('.e_block').attr('class','e_block block_svg_6 glow');
                $(this).attr('data-selected','true');
                $(this).attr('class','select_blocke selected');
            }else{
                var selector = $('.e_block').attr('class','e_block block_svg_6');
                $(this).attr('data-selected','false');
                $(this).attr('class','select_blocke');
            }
        });
        // glow available rooms
        $('body').on('click','.select_ava',function(e){
            e.preventDefault();
            var select = $(this).attr('data-selected');
            if(select == 'false'){
                // check all the inputs that are occupied
                var bt = $("input[value='occupied']").attr('name');
                $(this).attr('data-selected','true');
            }else{
                alert('unhello');
                $(this).attr('data-selected','false');
            }
        });
        //22A8BD
        // select large rooms
        $('.select_large').click(function(e){
            e.preventDefault();
            var select = $(this).attr('data-selected');
            if(select == 'false'){
                var oldClass = $('.large').attr('class');
                $('.large').attr('class',oldClass+' glow');
                $(this).attr('data-selected','true');
            }else{
                var oldClass = $('.large').attr('class');
                $(this).attr('data-selected','false');
                $('.large').removeClass('glow');
            }
        });
    </script>
</html>
