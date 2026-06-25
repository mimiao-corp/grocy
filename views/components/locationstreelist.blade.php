@php $children = FindAllObjectsInArrayByPropertyValue($locations, 'parent_location_id', $parentId); @endphp
@foreach($children as $location)
@php $grandChildren = FindAllObjectsInArrayByPropertyValue($locations, 'parent_location_id', $location->id); @endphp
<li class="locations-tree-node">
	<div class="locations-tree-node-row @if($location->active == 0) text-muted @endif">
		@if(count($grandChildren) > 0)
		<a href="#"
			class="locations-tree-toggle"
			data-toggle="tooltip"
			title="{{ $__t('Collapse') }}">
			<i class="fa-solid fa-chevron-down"></i>
		</a>
		@else
		<span class="locations-tree-toggle-placeholder"></span>
		@endif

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

		<span class="locations-tree-node-name">{{ $location->name }}</span>
		@if(!empty($location->description))
		<span class="text-muted locations-tree-node-description">{{ $location->description }}</span>
		@endif
	</div>

	@if(count($grandChildren) > 0)
	<ul class="locations-tree-children">
		@include('components.locationstreelist', array(
		'locations' => $locations,
		'parentId' => $location->id
		))
	</ul>
	@endif
</li>
@endforeach
