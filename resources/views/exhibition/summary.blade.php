@extends('layouts.master')

@section('content')
<div class="page-content">
    <table class="table table-bordered table-striped">
      <tbody>
        <thead>
          <th>#</th>
          <th>Booths</th>
          <th>Abbreviation</th>
          <th>Occupants</th>
          <th>Status</th>
          <th>Action</th>
        </thead>
        <?php $i = 1;?>
        
            @foreach($exhibit as $exhibits)
            <tr>
                <td>{{$i++}}</td>
                <td><b>{{strtoupper($exhibits->block_no)}}</b></td>
                <td>
                    {{strtoupper($exhibits->abbr)}}
                </td>
                <td>{{strtoupper($exhibits->occupant)}}</td>
                @if($exhibits->status == 'pending_reserve' || $exhibits->status == 'pending_book')
                
                <td style="display:flex;justify-content: center">
                    <form action="approveExhibition" method="POST">
                        @csrf
                        <input name="block_id" value="{{$exhibits->block_no}}" hidden />
                        <input name="update_type" value="{{$exhibits->status}}" hidden />
                        @if($exhibits->status == 'pending_reserve')
                        <button class="btn btn-danger btn-sm" name="approve">Approve</button>
                        @else
                        <button class="btn btn-success btn-sm" name="approve">Approve</button>
                        @endif
                    </form>
                </td>
                @elseif($exhibits->status == '' || $exhibits->status == null)
                <td style="display:flex;justify-content: center"><h5 style="color: red">Empty</h5></td>
                @elseif($exhibits->status == 'reserved')
                <td style="display:flex;justify-content: center"><h5 style="color: green">Reserved</h5></td>
                @elseif($exhibits->status == 'booked')
                <td style="display:flex;justify-content: center"><h5 style="color: green">Occupied</h5></td>
                @else
                <td style="display:flex;justify-content: center">Approved</td>
                @endif
                <td>
                    <a href="updateblockform/{{$exhibits->block_no}}" class="btn btn-primary btn-xs">Update</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {!! $exhibit->render() !!}
</div>
@endsection