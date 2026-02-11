<div class="dropdown">
    <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton{{$data->id}}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fa fa-cog"></i> Actions
    </button>
    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton{{$data->id}}">
        <a class="dropdown-item" href="javascript:void(0)" onclick="openModalViewDetails({{$data}})">
            <i class="fa fa-eye"></i> View details
        </a>
        <a class="dropdown-item" href="javascript:void(0)" onclick="openModalViewImages({{$data->images}})">
            <i class="fa fa-picture-o"></i> View images
        </a>
        
        @can('update', \App\Models\Advertisement::class)
        <a class="dropdown-item" href="javascript:void(0)" onclick="openModalEdit({{$data}})">
            <i class="fa fa-edit"></i> Edit
        </a>
        @endcan
        
        <div class="dropdown-divider"></div>
        
        <a class="dropdown-item" href="javascript:void(0)" onclick="openModalNotes({{$data}})">
            <i class="fa fa-sticky-note-o"></i> Add comment
        </a>
        
        <div class="dropdown-divider"></div>
        
        <div id="changeStatus{{$data->id}}">
            @if($data->visible == 1)
                <a class="dropdown-item text-danger" href="javascript:void(0)" onclick="changeStatus({{$data->id}})">
                    <i class="fa fa-eye-slash"></i> Unpublish
                </a>
            @else
                <a class="dropdown-item text-success" href="javascript:void(0)" onclick="changeStatus({{$data->id}})">
                    <i class="fa fa-check"></i> Publish
                </a>
            @endif
        </div>
        
        <div id="changeSpecial{{$data->id}}">
            @if($data->special == 1)
                <a class="dropdown-item text-warning" href="javascript:void(0)" onclick="changeSpecial({{$data->id}})">
                    <i class="fa fa-star-o"></i> Remove VIP
                </a>
            @else
                <a class="dropdown-item text-warning" href="javascript:void(0)" onclick="changeSpecial({{$data->id}})">
                    <i class="fa fa-star"></i> Make VIP
                </a>
            @endif
        </div>
        
        <div id="changeStatusReject">
            @if($data->visible == 2)
                <a class="dropdown-item text-info" href="javascript:void(0)" onclick="openModalChangeStatus({{$data->id}})">
                    <i class="fa fa-undo"></i> Unreject
                </a>
            @else
                <a class="dropdown-item text-danger" href="javascript:void(0)" onclick="openModalChangeStatus({{$data->id}})">
                    <i class="fa fa-window-close"></i> Reject
                </a>
            @endif
        </div>
        
        @can('delete', \App\Models\Advertisement::class)
        <div class="dropdown-divider"></div>
        <a class="dropdown-item text-danger" href="javascript:void(0)" onclick="event.preventDefault(); if (confirm('Are you sure? It will delete the data permanently!')) { MakeAction({{$data->id}}) }">
            <i class="fa fa-trash"></i> Delete
            <form id="destroy{{ $data->id }}" class="d-none" action="{{ route('admin.advertisements.destroy', $data->id) }}" method="POST">
                @csrf
                @method('delete')
            </form>
        </a>
        @endcan
    </div>
</div>
