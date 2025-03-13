
<!-- CSV Download Model -->
<div class="modal fade" id="downloadCsv" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Download CSV</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="{{route('admin.withdrawal.download')}}" method="POST">
       @csrf
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="">From</label>
                    <input type="date" class="form-control" name="from" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="">To</label>
                    <input type="date" class="form-control" name="to" required>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label for="">Status</label>
            <select name="status" id="" required class="form-select">
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="cancel">Rejected</option>
                <option value="proccess">Verified</option>
                <option value="paid">Paid</option>
            </select>
        </div>
      </div>
      <div class="modal-footer">
      <button class="btn btn-outline-primary" type="submit" >Submit</button>  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
      </form>
    </div>
  </div>
</div>