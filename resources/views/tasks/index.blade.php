@extends('layouts.app')

@section('content')

    <!-- Page Header -->
    <section class="content-header">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Tasks</h1>
            </div>
        </div>
    </section>

    <!-- Table Card -->
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title mb-0">Taks List</h3>
        </div>

        <div class="card-body">
            
            <form >
                @csrf
                <div class="row item-tr">
                    <div class="form-group  col-md-2">
                        <label>Due Date From </label>
                        <div class="input-group">
                            <input type="date" class="form-control" name="from" value="{{date('Y-m-d')}}">
                        </div>
                    </div>

                    <div class="form-group col-md-2">
                        <label>Due Date To</label>
                        <div class="input-group">
                          <input type="date" class="form-control" name="to" value="{{date('Y-m-d')}}">
                        </div>
                    </div>

                    <div class="form-group col-md-2">
                        <label for="exampleInputEmail1">Status</label>
                        <select  class="form-control select2bs4" name="status" >
                            <option value="" hidden></option>
                            <option value="1">Pending</option>
                            <option value="2">Completed</option>
                        </select>
                    </div>

                    <div class="col" style="padding-top:30px;">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
            <table id="example1" class="table table-bordered table-striped table-hover">
                <caption style="caption-side:top"><b>Details from the period of {{ formatDate($from)}} to {{ formatDate($to)}}</b></caption>
                <thead>
                    <tr>
                        <th width="5%">SL No</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th width="30%">Description</th>
                        <th width="15%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php($i=1)
                    @foreach($tasks as $task)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $task->title }}</td>
                        <td>
                            @if($task->status == 1)
                                <span class="text-danger">Pending</span>
                            @else
                                <span class="text-success">Completed</span>
                            @endif
                        </td>
                        <td>{{ formatDate($task->due_date) }}</td>
                        <td>{{ $task->description }}</td>
                        <td>
                            @can('edit')
                                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                            @endcan
                            @can('delete')
                                <a href="{{ route('tasks.destroy', $task->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this task?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            @endcan
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection
