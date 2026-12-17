<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Brevity Anderson</title>
  <link rel="stylesheet" href="{{asset('pass.css')}}">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Pinyon+Script&display=swap" rel="stylesheet">
  <?php
  function sentenceCase($string) { 
      $sentences = preg_split('/([.?!]+)/', $string, -1, PREG_SPLIT_NO_EMPTY | PREG_SPLIT_DELIM_CAPTURE); 
      $newString = ''; 
      foreach ($sentences as $key => $sentence) { 
          $newString .= ($key & 1) == 0 ? 
              ucfirst(strtolower(trim($sentence))) : 
              $sentence.' '; 
      } 
      return trim($newString); 
  }
  ?>
  <style>
    /* Disable text selection */
    body {
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
      font-family: 'Pinyon Script', cursive;
      font-size: 22px;
    }
    
    .fontcurlyname {
      font-size: 61px;
      text-transform: capitalize;
      font-family: 'Pinyon Script', cursive;
      text-align: center;
      margin-top: 30px;
    }
    .parent-certify {
      background-repeat: no-repeat !important;
      background-position: center;
      background-size: contain !important;
      height: 210mm;
      width: 297mm;
      margin-bottom: 80px;
      position: relative;
      padding-top: 308px;
      background: url("{{asset('NIES2022/nies2025.jpg')}}");
    }
    .textbox {
      height: 100px;
      background: transparent;
      width: 600px;
      text-align: center;
      margin-left: 32%;
    }
    .bottom-box {
      height: 50px;
      width: 500px;
      margin-top: 188px;
      margin-left: 400px;
      display: flex;
    }
    .min_state {
      position: absolute;
      height: 60px;
      left: 40%;
      bottom: 46%;
    }
    .min2_state {
      position: absolute;
      height: 60px;
      bottom: 47%;
      right: 28%
    }
    .min3_state {
      position: absolute;
      height: 90px;
      bottom: 35%;
      left: 55%
    }
    /* Control panel styling */
    #editPanel {
      position: fixed;
      top: 50%;
      right: 20px;
      background: #f1f1f1;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      display: none;
      z-index: 1000;
    }
    #editPanel button {
      margin: 3px;
      padding: 5px 10px;
    }
  </style>
</head>
<body>
  <div id="printpage" class="parent-certify">  
    <div style="fontcurlyparent">
      <div class="textbox">
        <h2 class="fontcurlyname">
          {{ sentenceCase($profile->lastname.' '.$profile->firstname) }}
        </h2>
      </div>
      <div class="bottom-box">
        <img class="min_state" src="{{asset('NIES2022/lok.png')}}"  />
        <img class="min2_state" src="{{asset('NIES2022/ekpo.jpg')}}"  />
        <img class="min3_state" src="{{asset('NIES2022/permanent_sec.png')}}"  />
      </div>
    </div>
  </div>

  <!-- Control Panel for editing .fontcurlyname -->
  <div id="editPanel">
    <button id="increaseBtn">Increase</button>
    <button id="decreaseBtn">Decrease</button>
    <button id="cancelBtn">Cancel</button>
  </div>

  <script>
    function printdiv() {
      var newstr = document.getElementById("printpage").innerHTML;
      var popupWin = window.open('', '_blank', 'width=1100,height=600');
      popupWin.document.open();
      popupWin.document.write('<html><body onload="window.print()">' + newstr + '</body></html>');
      popupWin.document.close(); 
      return false;
    }
  </script>
  <script src="{{asset('jquery.min.js')}}"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.5/jspdf.min.js"></script>
  
  <!-- Script to adjust font size and margin dynamically -->
  <script>
    $(document).ready(function() {
      var $fontElement = $('.fontcurlyname');
      var originalFontSize = parseInt($fontElement.css('font-size'));
      var originalMarginTop = parseInt($fontElement.css('margin-top'));
      var editing = false;
      
      // Activate edit mode on double-click of .fontcurlyname
      $fontElement.dblclick(function() {
        if (!editing) {
          originalFontSize = parseInt($fontElement.css('font-size'));
          originalMarginTop = parseInt($fontElement.css('margin-top'));
          editing = true;
          $('#editPanel').fadeIn();
        }
      });
      
      // Increase font size and adjust margin-top accordingly
      $('#increaseBtn').click(function() {
        var currentSize = parseInt($fontElement.css('font-size'));
        var newSize = currentSize + 2;
        $fontElement.css('font-size', newSize + 'px');
        // Adjust margin: new margin-top = originalMarginTop - (newSize - originalFontSize)
        $fontElement.css('margin-top', (originalMarginTop - (newSize - originalFontSize)) + 'px');
      });
      
      // Decrease font size and adjust margin-top accordingly
      $('#decreaseBtn').click(function() {
        var currentSize = parseInt($fontElement.css('font-size'));
        if (currentSize > 10) {
          var newSize = currentSize - 2;
          $fontElement.css('font-size', newSize + 'px');
          $fontElement.css('margin-top', (originalMarginTop - (newSize - originalFontSize)) + 'px');
        }
      });
      
      // Cancel button: just close the edit panel without reverting changes
      $('#cancelBtn').click(function() {
        $('#editPanel').fadeOut();
        editing = false;
      });
    });
  </script>
</body>
</html>
