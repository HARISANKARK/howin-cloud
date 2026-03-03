@extends('layouts.app')

@section('content')
<section class="content-header">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Roles</h1>
        </div>
        
    </div>
</section>

<div class="card card-outline card-primary">
    <div class="card-header">
        <div class="col-sm-6">
            <a href="{{route('settings.roles.create')}}" class="btn btn-primary float-end" ><i class="fas fa-plus" ></i> Add Role</a>
        </div>
    </div>
    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th scope="col">Sl No</th>
                    <th scope="col">Role</th>
                    <th scope="col">#</th>
                </tr>
            </thead>
            <tbody>
                @php($i=1)
                @foreach($roles as $x)
                <tr class="odd">
                    <th scope="row">{{$i++}}</th>
                    <td>{{$x->name}}</td>
                    <td>
                        <!--<a href="{{route('settings.roles.edit',$x->id)}}" class="btn btn-warning btn-sm" onclick="return confirm('Do you want to Edit this Role ?')"><i class="fa fa-pencil"></i></a>-->
                    
                            <a href="{{route('settings.roles.add_permission_to_role',$x->id)}}" class="btn btn-info btn-sm" role="button">Add/Edit Role Permission</a>
                    
                            <!--<a href="{{route('settings.roles.destroy',$x->id)}}" class="btn btn-danger btn-sm" onclick="return confirm('Do you want to delete this Role ?')"><i class="fa fa-trash"></i></a>-->
                    </td>
                </tr>
                @endforeach
            </tfoot>
        </table>
            
    </div>
</div>


@endsection
