@extends('layouts.app')

@section('content')

<style>
    pre.json-box {
        background: #f8f9fa;
        padding: 12px;
        border-radius: 8px;
        border: 1px solid #ddd;
        max-height: 300px;
        overflow: auto;
        font-size: 13px;
        line-height: 1.3;
    }

    .change-box {
        background: #eef7ff;
        border-left: 4px solid #0d6efd;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 5px;
    }
</style>
<div>
    <div class="container-fluid">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6">
                <h1>Activity Logs</h1>
              </div>
            </div>
          </div><!-- /.container-fluid -->
        </section>
        
        <div class="row">
            <div class="col-12">
            <div class="card">
                <!-- /.card-header -->
                <div class="card-body">
                    <form >
                    @csrf
                    <div class="row">
                      <div class="form-group  col-md-2">
                        <label>From </label>
                        <div class="input-group">                   
                          <input type="date" class="form-control" name="from" value="{{date('Y-m-d')}}">
                        </div>
                      </div>
                      <div class="form-group col-md-2">
                        <label>To</label>
                        <div class="input-group">                   
                          <input type="date" class="form-control" name="to" value="{{date('Y-m-d')}}">
                        </div>
                      </div>
                      <div class="col" style="padding-top:30px;">
                        <button type="submit" class="btn btn-primary">Submit</button>
                      </div>
                    </div>
                  </form>
                    <table id="example1" class="table table-bordered table-striped">
                        <caption style="caption-side:top"><b>Details from the period of {{ date('d-m-Y', strtotime($from))}} to {{ date('d-m-Y', strtotime($to))}}</b></caption>
                        <thead>
                          <tr>
                            <th>Sl No</th>
                            <th>Action</th>
                            <th>Model</th>
                            <th>Message</th>
                            <th>Data</th>
                            <th>Created By</th>
                            <th>Date</th>
                          </tr>
                        </thead>
                        <tbody>
                          @php($i=1)
                          @foreach($logs as $log)
                              <?php
                                    $data = json_decode($log->data, true);
                              ?>
                          <tr class="odd">
                            <th scope="row">{{$i++}}</th>
                            <td>
                                @if($log->action == 'Create')
                                <span class="badge bg-sucess">{{ $log->action }}</span></td>
                                @elseif($log->action == 'Delete')
                                <span class="badge bg-danger">{{ $log->action }}</span></td>
                                @else
                                <span class="badge bg-info">{{ $log->action }}</span></td>
                                @endif
                            <td>{{ $log->model }}</td>
                            <td>{{ $log->message }}</td>

                            <td>
                                <button class="btn btn-sm btn-info"
                                    onclick='showDetails(@json($data), "{{ $log->action }}")'>
                                    Details
                                </button>
                            </td>

                            <td>{{ $log->user->name}}</td>

                            <td>{{ $log->created_at->format('d-m-Y h:i A') }}</td>
                           
                          </tr>
                          
                          @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
            </div>
            <!-- /.col -->
        </div>
    </div>
</div>  

<!-- Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Updated Values</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="detailsBody">
                <!-- Dynamic content will load here -->
            </div>
        </div>
    </div>
</div>

<script>
function showDetails(data, action = 'Update') {
    let body = document.getElementById('detailsBody');
    
    // 1. Handle Delete Action (Display all existing data)
    if (action === 'Delete') {
        let displayData = data.old || data; // Use .old if it exists, otherwise the root object
        let html = "<div class='change-box'><b>Deleted Record Details:</b><br><br>";
        
        Object.keys(displayData).forEach(key => {
            if(displayData[key]){
            html += `
                <div style="margin-bottom:8px;">
                    <b>${key}:</b> <span>${displayData[key] ?? ''}</span>
                </div>`;
            }
        });
        
        html += "</div>";
        body.innerHTML = html;
        $('#detailsModal').modal('show');
        return;
    }

    // 2. Handle Update Action (Comparison logic)
    if (!data || !data.old || !data.new) {
        body.innerHTML = "<i>No data available</i>";
        $('#detailsModal').modal('show');
        return;
    }

    let oldData = data.old;
    let newData = data.new;
    let html = "<div class='change-box'><b>Updated Fields:</b><br><br>";

    Object.keys(newData).forEach(key => {
        if (oldData[key] != newData[key]) {
            html += `
                <div style="margin-bottom:8px;">
                    <b>${key}</b><br>
                    <span style="color:#dc3545;">Old: ${oldData[key] ?? ''}</span><br>
                    <span style="color:#198754;">New: ${newData[key] ?? ''}</span>
                </div>`;
        }
    });

    html += "</div>";
    body.innerHTML = html;
    $('#detailsModal').modal('show');
}
</script>


@endsection