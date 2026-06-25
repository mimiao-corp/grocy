var locationsTable = $('#locations-table').DataTable({
	'order': [[1, 'asc']],
	'columnDefs': [
		{ 'orderable': false, 'targets': 0 },
		{ 'searchable': false, "targets": 0 }
	].concat($.fn.dataTable.defaults.columnDefs)
});
$('#locations-table tbody').removeClass("d-none");
locationsTable.columns.adjust().draw();

$("#search").on("keyup", Delay(function()
{
	var value = $(this).val();
	if (value === "all")
	{
		value = "";
	}

	locationsTable.search(value).draw();
}, Grocy.FormFocusDelay));

$("#clear-filter-button").on("click", function()
{
	$("#search").val("");
	locationsTable.search("").draw();
});

$(document).on('click', '.location-delete-button', function(e)
{
	var objectName = $(e.currentTarget).attr('data-location-name');
	var objectId = $(e.currentTarget).attr('data-location-id');

	bootbox.confirm({
		message: __t('Are you sure you want to delete location "%s"?', objectName),
		closeButton: false,
		buttons: {
			confirm: {
				label: __t('Yes'),
				className: 'btn-success'
			},
			cancel: {
				label: __t('No'),
				className: 'btn-danger'
			}
		},
		callback: function(result)
		{
			if (result === true)
			{
				Grocy.Api.Delete('objects/locations/' + objectId, {},
					function(result)
					{
						window.location.href = U('/locations');
					},
					function(xhr)
					{
						console.error(xhr);
					}
				);
			}
		}
	});
});

$("#show-disabled").change(function()
{
	if (this.checked)
	{
		window.location.href = U('/locations?include_disabled');
	}
	else
	{
		window.location.href = U('/locations');
	}
});

if (GetUriParam('include_disabled'))
{
	$("#show-disabled").prop('checked', true);
}

$("#locations-view-table-button").on('click', function()
{
	$("#locations-view-table-button").addClass('active');
	$("#locations-view-tree-button").removeClass('active');
	$("#locations-table-view").removeClass('d-none');
	$("#locations-tree-view").addClass('d-none');
});

$("#locations-view-tree-button").on('click', function()
{
	$("#locations-view-tree-button").addClass('active');
	$("#locations-view-table-button").removeClass('active');
	$("#locations-tree-view").removeClass('d-none');
	$("#locations-table-view").addClass('d-none');
});

$(document).on('click', '.locations-tree-toggle', function(e)
{
	e.preventDefault();

	var icon = $(this).find('i');
	var childList = $(this).closest('.locations-tree-node').children('.locations-tree-children');

	childList.toggleClass('d-none');

	if (childList.hasClass('d-none'))
	{
		icon.removeClass('fa-chevron-down').addClass('fa-chevron-right');
		$(this).attr('title', __t('Expand'));
	}
	else
	{
		icon.removeClass('fa-chevron-right').addClass('fa-chevron-down');
		$(this).attr('title', __t('Collapse'));
	}
});
