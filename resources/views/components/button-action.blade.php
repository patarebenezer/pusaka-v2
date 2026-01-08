@if ($type == 'delete')
    <button type="button" class="btn btn-icon btn-danger" onclick="deleteData(`{{ $route }}`)">
        <i class="fa fa-fw fa-trash"></i>
    </button>
@elseif($type == 'edit')
    <a type="button" class="btn btn-icon btn-primary" href="{{ $route }}">
        <i class="fa fa-fw fa-edit"></i>
    </a>
@endif
