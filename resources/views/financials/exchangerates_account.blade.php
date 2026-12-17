@extends('layouts.account')

@section('content')
        <div class="page-content">
          <div class="header">
            <h2><strong>Exchange Rates</strong>   </h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">Account</a></li>
                <li class="active">Exchange Rates</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
              <table class="table table-striped p-t-0 data-table" style="border: 1px solid #ccc;">
                <thead>
                  <tr>
                    <th  style="text-transform: capitalize;">S/N</th>
                    <th  style="text-transform: capitalize;">Currency</th>
                    <th  style="text-transform: capitalize;">Amount</th>
                    <th  style="text-transform: capitalize;">Date</th>
                    <th  style="text-transform: capitalize;">Added By</th>
                    <th  style="text-transform: capitalize;">Status</th>
                  </tr>
                </thead>
                <?php $i = 1; ?>
                <tbody>
                  @foreach($dats as $datt)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $datt->currency }}</td>
                    <td>{{ $datt->rate }}</td>
                    <td>{{ $datt->created_at }}</td>
                     <td>{{ $datt->user }}</td>
                      <td>{{ $datt->status }}</td>
                </tr>
                @endforeach
                </tbody>
              </table>
               <form class="form-horizontal" role="form" action="{{route('finance_exchangecreate')}}" method="POST"  enctype="multipart/form-data">
                               {{ csrf_field() }}
                               <div class="row">
                                    <div class="col-sm-6">
                                        <label for="website" class="h6">Type</label>
                                        <select name="type" class="form-control form-white" name="currency">
                                            <option selected="">USD</option>
                                            <option>EUR</option>
                                        </select>
                                    </div>
                                     <div class="col-sm-6">
                                <label for="title" class="h6">Amount Per Currency</label>
                                         <input type="text" id="title" class="form-control form-white" name="amount">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary m-t-20">Save</button>
                                </form>
                                </div>
                                
                                </div>
            </div>
          </div>
        </div>



        
       
@endsection