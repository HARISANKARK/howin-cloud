@extends('layouts.app')

@section('content')

<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Update Task</h3>
    </div>
    <form action="{{ route('tasks.update',$task->id) }}" method="POST" id="formId">
        @csrf
        @method('patch')
        <div class="card-body">
            <div class="row">
                <div class="form-group col-md-4">
                    <label>Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="title" value="{{$task->title}}" placeholder="Enter Titile" required>
                    @error('title')
                        <span style="color: red;">{{ $message }}</span><br>
                    @enderror	
                </div>
                <div class="form-group col-md-4">
                    <label for="status">Satus <span class="text-danger">*</span> </label>
                    <select  class="form-control" name="status" required>
                        <option value="1" {{$task->status == 1 ? 'selected' : '' }}>Pending</option>
                        <option value="2" {{$task->status == 2 ? 'selected' : '' }}>Completed</option>
                    </select>
                    @error('status')
                        <span style="color: red;">{{ $message }}</span><br>
                    @enderror	
                </div>
                <div class="form-group col-md-4">
                    <label>Due Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" name="due_date" value="{{$task->due_date}}" required>
                    @error('due_date')
                        <span style="color: red;">{{ $message }}</span><br>
                    @enderror	
                </div>
                <div class="form-group col-md-12">
                    <label>Description</label>
                    <textarea class="form-control" name="description" placeholder="Enter Description">{{$task->description}}</textarea>
                    @error('description')
                        <span style="color: red;">{{ $message }}</span><br>
                    @enderror	                
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" id="submitBtn" class="btn btn-primary">Submit</button>
        </div>
    </form>
</div>

@endsection
