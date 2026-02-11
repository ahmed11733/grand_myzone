@if($data->file_type === 'video')
    <button type="button" class="btn btn-primary" onclick="openVideo('{{$data->id}}', '{{$data->file}}')" data-toggle="modal" data-target="#myModal">
        Watch video
    </button>

@else
    <a href="#" onclick="openImageModal('{{$data->file}}')">
        <img class="img-fluid" src="{{$data->file}}" width="120px">
    </a>
@endif
