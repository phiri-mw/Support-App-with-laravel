@extends('tickets.home')

@section('content')

    <div class="bd-example">
        <table class="table table-striped">
          <thead>
          <tr>
            <th scope="col">Ticket ID</th>
            <th scope="col">Email</th>
            <th scope="col">Phone Number</th>
            <th scope="col">Status</th>
          </tr>
          </thead>
          @foreach($tickets as $ticket)
            <tbody>
                <tr>
                    <th scope="row">{{ $ticket->id }}</th>
                    <td>{{ $ticket->email }}</td>
                    <td>{{ $ticket->phone_number }}</td>
                    <td>
                        @if($ticket->status == 0)
                            <span class="text-danger">Open</span>
                        @else
                            <span class="text-success">Closed</span>
                        @endif
                    </td>
                </tr>
            </tbody>
          @endforeach
        </table>
        </div>
@endsection