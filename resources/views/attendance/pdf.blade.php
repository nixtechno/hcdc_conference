<style>

    body {
  font-family: Garamond, serif;
  /* font-family: Helvetica, Arial, sans-serif; */
}
#customers {
  /* font-family:  Helvetica, sans-serif; */
  border-collapse: collapse;
  width: 100%;
}


#customers td, #customers th {
  border: 1px solid #ddd;
  padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color:#387214;
  color: white;
}
</style>
<div class="container">
     {{-- <img src="{{asset('oilsummit2.jpeg')}}" alt="Paris" style="width:100%;height:30%;"> --}}
<center><h1>Summary of NIPS Registration<h1></center>
	<table id="customers">
                    <thead>
                      <tr>
                        <th style="width:65px" class="unseen text-center">#</th>
                        <th class="text-left">DESCRIPTION</th>
                        <th style="width:95px" class="text-right">TOTAL</th>
                      </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1;?>
                        @foreach ($data as $fe => $item)
                            <tr class="item-row">
                        <td class="delete-wpr">
                          <p class="qty text-center">{{$i++}}</p>
                        </td>
                        <td>
                          <div class="">
                            <p><strong>{{$item}}</strong></p>
                          </div>
                        </td>
                        <td class="text-right price">{{$fe}}</td>
                      </tr>
                        @endforeach
                      <tr>
                        <td></td>
                        <td class="text-right"><strong>Total</strong></td>
                        <td class="text-right"><strong>{{$count}}</strong></td>
                      </tr>
                    </tbody>
                  </table>

                  <br><br>
                  <a href="{{ route('pdfview',['download'=>'pdf']) }}">Download PDF</a>
</div>