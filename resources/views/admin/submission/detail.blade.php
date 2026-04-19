@extends('admin.master')
@section('body')

  

                            <div class="row mt-3">
                            <div class="col-12">
                                   <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Order Basic Information</h4>
                                
                                <div class="table-responsive m-t-40">
                                   
                                    <table  class="table table-striped border">
                                      <tr>
                                        <th>Submission ID </th>
                                        <td>{{ $submission->id }}</td>
                                      </tr> 
                                      <tr>
                                        <th>Submission Date </th>
                                        <td>{{ $submission->created_at }}</td>
                                      </tr> 
                                     
                                        <th>Submission Status </th>
                                        <td>{{ $submission->status }}</td>
                                      </tr> 
                                      

                                    </table>
                                </div>
                            </div>
                        </div>
                        

                                   <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Candidate Information</h4>
                                
                                <div class="table-responsive m-t-40">
                                    
                                    <table  class="table table-striped border">

                                    <thead>
                                      <tr>
                                        <th>Candidate Name </th>
                                        <th>Mobile Number </th>
                                        <th>Candidate Email </th>
                                        
                                        
                                      </tr> 
                                      
                                    </thead>
                                    <tbody>
                                        <tr>
                                        <td>{{ $submission->candidate->name }}</td>
                                        <td>{{ $submission->candidate->mobile }}</td>
                                        <td>{{ $submission->candidate->email }}</td>
                                        
                                       </tr>
                                    </tbody>

                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Task Information</h4>
                                
                                <div class="table-responsive m-t-40">
                                    
                                    <table class="table table-striped border">
                                        <thead>
                                           
                                            
                                            
                                            <tr>
                                                <th>SL No</th>
                                                <th>Task Name</th>
                                                <th>Task Category</th>
                                                <th>Task Description</th>
                                                <th>Remaining Time</th>
                                                
                                            </tr>

                                           
                                        </thead>
                                 <tbody>
                            <tr>
                                <td>1</td>
                                <td>{{ $submission->task->name ?? 'N/A' }}</td>
                                <td>{{ $submission->task->category->name ?? 'N/A' }}</td>
                                <td>{{ $submission->task->short_description ?? 'N/A' }}</td>
                                <td>{{ $submission->task->due_date ?? 'N/A' }}</td>
                            </tr>
                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        </div>
                        </div>

@endsection