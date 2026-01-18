@extends('layouts.app')

@push('page-css')
	<!-- Select2 CSS -->
	<link rel="stylesheet" href="{{asset('assets/plugins/select2/css/select2.min.css')}}">
@endpush

@push('page-header')
<div class="col-sm-12">
	<h3 class="page-title">Додати товар</h3>
	<ul class="breadcrumb">
		<li class="breadcrumb-item"><a href="{{route('dashboard')}}">Панель управління</a></li>
		<li class="breadcrumb-item active">Додати товар</li>
	</ul>
</div>
@endpush


@section('content')
<div class="row">
	<div class="col-sm-12">
		<div class="card">
			<div class="card-body custom-edit-service">
				
		
			<!-- Add Product -->
			<form method="post" enctype="multipart/form-data" id="update_service" action="{{route('add-product')}}">
				@csrf
				<div class="service-fields mb-3">
					<div class="row">
						
						<div class="col-lg-12">
							<div class="form-group">
								<label>Товар <span class="text-danger">*</span></label>
								<select class="select2 form-select form-control" name="product"> 
									@foreach ($products as $product)
										<option value="{{$product->id}}">{{$product->name}}</option>
									@endforeach
								</select>
							</div>
						</div>
					</div>
				</div>
				
				<div class="service-fields mb-3">
					<div class="row">
						<div class="col-lg-6">
							<div class="form-group">
								<label>Ціна продажу<span class="text-danger">*</span></label>
								<input class="form-control" type="text" name="price" value="{{old('price')}}">
							</div>
						</div>

						<div class="col-lg-6">
							<div class="form-group">
								<label>Знижка (%)<span class="text-danger">*</span></label>
								<input class="form-control" type="text" name="discount" value="0">
							</div>
						</div>
						
					</div>
				</div>

								
				
				<div class="service-fields mb-3">
					<div class="row">
						<div class="col-lg-12">
							<div class="form-group">
								<label>Опис <span class="text-danger">*</span></label>
								<textarea class="form-control service-desc" name="description"></textarea>
							</div>
						</div>
						
					</div>
				</div>
				
				
				<div class="submit-section">
					<button class="btn btn-primary submit-btn" type="submit" name="form_submit" value="submit">Зберегти</button>
				</div>
			</form>
			<!-- /Add Product -->


			</div>
		</div>
	</div>			
</div>
@endsection

@push('page-js')
	<!-- Select2 JS -->
	<script src="{{asset('assets/plugins/select2/js/select2.min.js')}}"></script>
@endpush

