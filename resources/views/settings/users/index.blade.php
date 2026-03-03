@extends('layouts.app')

@section('content')
<section class="content-header">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Users</h1>
        </div>
        
    </div>
</section>

<div class="card card-outline card-primary">
    <div class="card-header">
        <div class="col-sm-6">
            <a href="{{url('users/create')}}" class="btn btn-primary float-end" ><i class="fas fa-plus" ></i> Add Users</a>
        </div>
    </div>
    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr>
                <th scope="col">Sl No</th>
                <th scope="col">User name</th>
                <th scope="col">Email</th>
                <th scope="col">Roles</th>
                <th scope="col">#</th>
                </tr>
            </thead>
            <tbody>
                @php($i=1)
                @foreach($users as $user)
                <tr class="odd">
                    <th scope="row">{{$i++}}</th>
                    <td>{{$user->name}}</td>
                    <td>{{$user->email}}</td>
                    <td>
                        @if (!empty($user->getRoleNames()))
                            @foreach ($user->getRoleNames() as $role_name)
                                <label class="badge bg-warning mx-1">{{$role_name}}</label>
                            @endforeach
                        @endif
                    </td>
                    <td>
                        <a href="{{route('settings.users.edit',$user->id)}}" class="btn btn-info btn-sm"><i class="fas fa-edit"></i></a>
                        
                        <a href="{{route('settings.users.destroy',$user->id)}}" class="btn btn-danger btn-sm" onclick="return confirm('Do you want to delete this User ?')"><i class="fa fa-trash"></i></a>
                    </td>
                </tr>
                @endforeach
            </tfoot>
        </table>
    </div>
</div>


@endsection
