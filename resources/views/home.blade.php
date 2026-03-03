@extends('layouts.app')

@section('content')

<section class="content-header">
    <div class="row mb-2">
        <div class="col-sm-6">
            <h1>Dashboard</h1>
        </div>
    </div>
</section>


<section class="content">
    <div class="container-fluid">
        <form>
            @csrf
            <div class="row">
                <div class="form-group col-md-2">
                    <label for="exampleInputEmail1">From</label>
                    <input type="date" class="form-control shadow" name="from" value="{{date('Y-m-d')}}"  required>
                </div>

                <div class="form-group col-md-2">
                    <label for="exampleInputEmail1">To</label>
                    <input type="date" class="form-control shadow" name="to" value="{{date('Y-m-d')}}" required>
                </div>

                <div class="form-group col-md-2 py-2">
                    <br>
                    <button type="submit" id='reload' class="btn btn-primary shadow">Go</button>
                </div>    
            </div>
        </form>    
        <caption style="margin:20px;"><b>Details from the period of {{ formatDate($from)}} to {{ formatDate($to)}}</b></caption><br>
        
        <!-- boxes -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <!-- small card -->
                <div class="small-box bg-info shadow">
                    <div class="inner">
                        <h3 >{{$totalNoOfTaks}}</h3>
                        <p>Total No.Of Tasks</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-road"></i>
                    </div>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-6">
                <!-- small card -->
                <div class="small-box bg-success shadow">
                    <div class="inner">
                        <h3 >{{$totalPendingNoOfTaks}}</h3>
                        <p>Total No.Of Pending Tasks</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-rupee-sign"></i>
                    </div>
                </div>
            </div>
            <!-- ./col -->

            <div class="col-lg-3 col-6">
                <!-- small card -->
                <div class="small-box bg-danger shadow">
                    <div class="inner">
                        <h3 >{{$totalCompletedNoOfTaks}}</h3>
                        <p>Total No.Of Completed Tasks</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-coins"></i>
                    </div>
                </div>
            </div>
            <!-- ./col -->
        </div>
        <!-- ./boxes -->
        
        @unlessrole('worker')
        @if(count($workerDetails)>0)
        <div class="row">
            <div class="col-md-9 col-sm-6">
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Workers</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive pt-1">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Total No.Of Tasks</th>
                                        <th>Total No.Of Pending Tasks</th>
                                        <th>Total No.Of Completed Tasks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($workerDetails as $workerDetail)
                                    <tr>
                                        <td>{{$workerDetail['name']}}</td>
                                        <td>{{$workerDetail['email']}}</td>
                                        <td>{{$workerDetail['total_no_of_tasks']}}</td>
                                        <td>{{$workerDetail['total_pending_no_of_tasks']}}</td>
                                        <td>{{$workerDetail['total_completed_no_of_tasks']}}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
        </div>
        @endif
        @endunlessrole
    </div>
</section>


@endsection
