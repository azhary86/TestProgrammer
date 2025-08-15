@extends('layouts.main')

@section('content')
	<main id="main-container">
		<div class="content" style="padding: 20px">
			<!-- Table -->
			<div class="block">
				<div class="block-header block-header-default">
					<h3>Datasets</h3>			
				</div>
				<div class="block-content">
					<div class="row mb-3">
						@include('layouts.alert')
						<div class="col-lg-12 float-end dropdown">
							<a class="btn btn-secondary" role="button" href="{{ route('create') }}">
								<i class="bi bi-database-fill-add"></i>Add Data
							</a>
						</div>
					</div>
					<div class="card border-0 shadow-sm">
					<div class="card-body">
						<table id="datatables" class="table table-hover table-striped align-middle nowrap" style="width:100%">
							<thead class="table-dark">
								<tr>
									<th width="50px">No</th>
									<th><i class="bi bi-bookmark"></i> Topic</th>
									<th><i class="bi bi-file-earmark-text"></i> Dataset</th>
									<th><i class="bi bi-code-square"></i> JSON Preview</th>
									<th><i class="bi bi-info-circle"></i> Info</th>
									<th><i class="bi bi-file-arrow-down"></i> File</th>
									<th width="120px"><i class="bi bi-lightning"></i> Actions</th>
								</tr>
							</thead>
							<tbody>
								@foreach($dataset as $item)
									<tr>
										<td class="fw-bold">{{ $loop->iteration }}</td>
										<td>
											<span class="badge bg-primary">
												{{ $item->topik->nama_topik ?? 'N/A' }}
											</span>
										</td>
										<td>{{ Str::limit($item->nama_dataset, 30) }}</td>
										<td>
											<button class="btn btn-sm btn-outline-info preview-json" data-json="{{ htmlspecialchars($item->meta_data_json) }}">
												<i class="bi bi-eye"></i> Preview
											</button>
										</td>
										<td>{{ Str::limit($item->meta_data_info, 40) }}</td>
										<td>
											<a href="{{ Storage::url($item->files) }}" class="btn btn-sm btn-success">
												<i class="bi bi-download"></i>
											</a>
										</td>
										<td>
											<div class="btn-group btn-group-sm">
												<a href="#" class="btn btn-warning"><i class="bi bi-pencil"></i></a>
												<button class="btn btn-danger delete-btn" data-id="{{ $item->id }}" onclick="deleteData({{ $item->id }})">
													<i class="bi bi-trash"></i>
												</button>
											</div>
										</td>
									</tr>
								@endforeach
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</main>
@endsection

@section('additional_script')
	{{-- <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script> --}}

<script>
	$(document).ready(function() {
		$('#eye-catching-datatables').DataTable({
			dom: '<"top"Bf>rt<"bottom"lip><"clear">',
			buttons: [
				{
					extend: 'excel',
					className: 'btn btn-sm btn-success',
					text: '<i class="bi bi-file-excel"></i> Export'
				},
				{
					extend: 'print',
					className: 'btn btn-sm btn-secondary',
					text: '<i class="bi bi-printer"></i> Print'
				}
			],
			responsive: true,
			language: {
				search: "_INPUT_",
				searchPlaceholder: "Search...",
			},
			columnDefs: [
				{ orderable: false, targets: [3,5,6] },
				{ searchable: false, targets: [0,5,6] }
			]
		});

		// JSON Preview Modal
		$('.preview-json').click(function() {
			const json = JSON.parse($(this).data('json'));
			const prettyJson = JSON.stringify(json, null, 2);
			$('#json-preview-content').html(`<pre>${prettyJson}</pre>`);
			new bootstrap.Modal('#jsonPreviewModal').show();
		});
	});
	function deleteData(id){
		if(confirm("are you sure delete this data?")){
			$.ajax({
				type: 'DELETE',
				url: '/dataset/destroy/'+ id,
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				success: function(response){
					alert(response.message);
					location.reload();
				}, 
				error: function(xhr){
					var errors = xhr.responseJSON;
					alert(errors.message);
				}
			});
		}
	}

</script>
@endsection
