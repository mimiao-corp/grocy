@php require_frontend_packages(['datatables']); @endphp

@extends('layout.default')

@section('title', $__t('Locations'))

@push('pageStyles')
<style>
	.locations-tree, .locations-tree-children {
		list-style-type: none;
		padding-left: 0;
	}
	.locations-tree-children {
		padding-left: 2rem;
	}
	.locations-tree-node-row {
		display: flex;
		align-items: center;
		gap: 0.4rem;
		padding: 0.25rem 0;
	}
	.locations-tree-toggle, .locations-tree-toggle-placeholder {
		display: inline-block;
		width: 1.2rem;
		text-align: center;
	}
	.locations-tree-node-name {
		font-weight: 500;
	}
	.locations-tree-node-description {
		font-size: 0.85rem;
	}
</style>
@endpush

@section('content')
<div class="row">
	<div class="col">
		<div class="title-related-links">
			<h2 class="title">@yield('title')</h2>
			<div class="float-right @if($embedded) pr-5 @endif">
				<button class="btn btn-outline-dark d-md-none mt-2 order-1 order-md-3"
					type="button"
					data-toggle="collapse"
					data-target="#table-filter-row">
					<i class="fa-solid fa-filter"></i>
				</button>
				<button class="btn btn-outline-dark d-md-none mt-2 order-1 order-md-3"
					type="button"
					data-toggle="collapse"
					data-target="#related-links">
					<i class="fa-solid fa-ellipsis-v"></i>
				</button>
			</div>
			<div class="related-links collapse d-md-flex order-2 width-xs-sm-100"
				id="related-links">
				<a class="btn btn-primary responsive-button m-1 mt-md-0 mb-md-0 float-right show-as-dialog-link"
					href="{{ $U('/location/new?embedded') }}">
					{{ $__t('Add') }}
				</a>
				<a class="btn btn-outline-secondary m-1 mt-md-0 mb-md-0 float-right"
					href="{{ $U('/userfields?entity=locations') }}">
					{{ $__t('Configure userfields') }}
				</a>
				<div class="btn-group m-1 mt-md-0 mb-md-0 float-right"
					role="group">
					<button id="locations-view-table-button"
						type="button"
						class="btn btn-outline-secondary active">
						<i class="fa-solid fa-table"></i>
						{{ $__t('Table view') }}
					</button>
					<button id="locations-view-tree-button"
						type="button"
						class="btn btn-outline-secondary">
						<i class="fa-solid fa-sitemap"></i>
						{{ $__t('Tree view') }}
					</button>
				</div>
			</div>
		</div>
	</div>
</div>

<hr class="my-2">

<div class="row collapse d-md-flex"
	id="table-filter-row">
	<div class="col-12 col-md-6 col-xl-3">
		<div class="input-group">
			<div class="input-group-prepend">
				<span class="input-group-text"><i class="fa-solid fa-search"></i></span>
			</div>
			<input type="text"
				id="search"
				class="form-control"
				placeholder="{{ $__t('Search') }}">
		</div>
	</div>
	<div class="col-12 col-md-6 col-xl-3">
		<div class="form-check custom-control custom-checkbox">
			<input class="form-check-input custom-control-input"
				type="checkbox"
				id="show-disabled">
			<label class="form-check-label custom-control-label"
				for="show-disabled">
				{{ $__t('Show disabled') }}
			</label>
		</div>
	</div>
	<div class="col">
		<div class="float-right">
			<button id="clear-filter-button"
				class="btn btn-sm btn-outline-info"
				data-toggle="tooltip"
				title="{{ $__t('Clear filter') }}">
				<i class="fa-solid fa-filter-circle-xmark"></i>
			</button>
		</div>
	</div>
</div>

<div class="row"
	id="locations-table-view">
	<div class="col">
		<table id="locations-table"
			class="table table-sm table-striped nowrap w-100">
			<thead>
				<tr>
					<th class="border-right"><a class="text-muted change-table-columns-visibility-button"
							data-toggle="tooltip"
							title="{{ $__t('Table options') }}"
							data-table-selector="#locations-table"
							href="#"><i class="fa-solid fa-eye"></i></a>
					</th>
					<th>{{ $__t('Name') }}</th>
					<th>{{ $__t('Description') }}</th>
					<th>{{ $__t('Parent location') }}</th>

					@include('components.userfields_thead', array(
					'userfields' => $userfields
					))

				</tr>
			</thead>
			<tbody class="d-none">
				@foreach($locations as $location)
				<tr class="@if($location->active == 0) text-muted @endif">
					<td class="fit-content border-right">
						<a class="btn btn-info btn-sm show-as-dialog-link"
							href="{{ $U('/location/') }}{{ $location->id }}?embedded"
							data-toggle="tooltip"
							title="{{ $__t('Edit this item') }}">
							<i class="fa-solid fa-edit"></i>
						</a>
						<a class="btn btn-danger btn-sm location-delete-button"
							href="#"
							data-location-id="{{ $location->id }}"
							data-location-name="{{ $location->name }}"
							data-toggle="tooltip"
							title="{{ $__t('Delete this item') }}">
							<i class="fa-solid fa-trash"></i>
						</a>
					</td>
					<td>
						{{ $location->name }}
					</td>
					<td>
						{{ $location->description }}
					</td>
					<td>
						@php $parentLocation = !empty($location->parent_location_id) ? FindObjectInArrayByPropertyValue($locations, 'id', $location->parent_location_id) : null; @endphp
						@if($parentLocation){{ $parentLocation->name }}@endif
					</td>

					@include('components.userfields_tbody', array(
					'userfields' => $userfields,
					'userfieldValues' => FindAllObjectsInArrayByPropertyValue($userfieldValues, 'object_id', $location->id)
					))

				</tr>
				@endforeach
			</tbody>
		</table>
	</div>
</div>

<div class="row d-none"
	id="locations-tree-view">
	<div class="col">
		<ul class="locations-tree">
			@include('components.locationstreelist', array(
			'locations' => $locations,
			'parentId' => null
			))
		</ul>
	</div>
</div>
@stop
