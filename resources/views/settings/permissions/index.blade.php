@extends('layouts.app')

@section('content')
<section class="content-header">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Permissions</h1>
            </div>
            
        </div>
    </section>

    <div class="card card-outline card-primary">
         <div class="card-header">
            <div class="col-sm-6">
                <a href="{{route('settings.permissions.create')}}" class="btn btn-primary float-end" ><i class="fas fa-plus" ></i> Add Permission</a>
            </div>
        </div>
        <div class="card-body">
            <table id="example1" class="table table-bordered table-striped" >
                <thead>
                    <tr>
                        <th scope="col-1" style="width:20%">Sl No</th>
                        <th scope="col">Permissions</th>
                        <th scope="col">#</th>
                    </tr>
                </thead>
                <tbody>
                    @php($i=1)
                    @foreach($permissions as $x)
                    <tr class="odd">
                        <th scope="row">{{$i++}}</th>
                        <td>{{$x->name}}</td>
                        <td>
                                <a href="{{route('settings.permissions.edit',$x->id)}}" class="btn btn-info btn-sm" onclick="return confirm('Do you want to delete this Permission ?')"><i class="fas fa-edit" ></i></a>
                                <!--<a href="{{route('settings.permissions.destroy',$x->id)}}" class="btn btn-danger btn-sm" onclick="return confirm('Do you want to delete this Permission ?')"><i class="fa fa-trash"></i></a>-->
                        </td>
                    </tr>
                    @endforeach
                </tfoot>
            </table>
            <!-- /.card-body -->
        </div>
   </div>


@endsection
